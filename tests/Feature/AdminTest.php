<?php

namespace Tests\Feature;

use App\Enums\Role;
use App\Models\Category;
use App\Models\Comment;
use App\Models\ContactMessage;
use App\Models\Post;
use App\Models\Subscriber;
use App\Models\User;
use App\Services\ImageStore;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminTest extends TestCase
{
    use RefreshDatabase;

    private function as(Role $role): User
    {
        $this->actingAs($user = User::factory()->role($role)->create());

        return $user;
    }

    private function payload(array $extra = []): array
    {
        return ['title' => 'Novo roteiro', 'excerpt' => 'Resumo', 'body' => '<p>Texto</p>', 'status' => 'draft',
            'category_id' => Category::factory()->create()->id, ...$extra];
    }

    public function test_guests_are_sent_to_login(): void
    {
        $this->get('/painel')->assertRedirect('/entrar');
    }

    public function test_publishing_resizes_images_creates_tags_and_cleans_html(): void
    {
        Storage::fake('public');
        $this->as(Role::Author);

        $this->post('/painel/posts', $this->payload([
            'status' => 'published', 'tags' => 'Praia, praia, trilha', 'is_featured' => 1,
            'body' => '<h1>Subtítulo</h1><p onclick="x()">Oi<script>alert(1)</script></p><a href="javascript:x()">link</a>',
            'cover' => UploadedFile::fake()->image('capa.jpg', 2000, 1500),
            'gallery' => [UploadedFile::fake()->image('a.png', 800, 600)],
        ]))->assertSessionHasNoErrors();

        $post = Post::sole();
        $this->assertTrue($post->isLive());
        $this->assertFalse($post->is_featured, 'autor não escolhe destaque');
        $this->assertSame(2, $post->tags()->count());
        $this->assertStringContainsString('<h2>Subtítulo</h2>', $post->body);
        $this->assertStringNotContainsString('script', $post->body);
        $this->assertStringNotContainsString('onclick', $post->body);

        foreach (ImageStore::WIDTHS as $width) {
            [$w] = getimagesizefromstring(Storage::disk('public')->get("{$post->cover_path}-$width.webp"));
            $this->assertSame($width, $w);
        }
        $this->assertSame(1, $post->images()->count());
        $this->get(route('posts.show', $post))->assertOk()->assertSee('-social.jpg')->assertSee('Galeria');

        $this->delete(route('admin.posts.destroy', $post));
        $this->assertSame([], Storage::disk('public')->allFiles());
    }

    public function test_future_date_schedules_the_post_and_slugs_do_not_collide(): void
    {
        $this->as(Role::Editor);
        $this->post('/painel/posts', $this->payload(['status' => 'published', 'published_at' => now()->addWeek()->format('Y-m-d\TH:i')]));
        $this->post('/painel/posts', $this->payload());

        $this->assertSame(['novo-roteiro', 'novo-roteiro-2'], Post::orderBy('id')->pluck('slug')->all());
        $this->assertSame('Agendado', Post::first()->statusLabel());
    }

    public function test_author_only_touches_own_posts(): void
    {
        $other = Post::factory()->draft()->create();
        $own = Post::factory()->draft()->for($this->as(Role::Author), 'author')->create();

        $this->get('/painel/posts')->assertSee($own->title)->assertDontSee($other->title);
        $this->get(route('admin.posts.edit', $own))->assertOk();
        $this->get(route('posts.show', $own))->assertOk()->assertSee('Prévia');
        $this->get(route('admin.posts.edit', $other))->assertForbidden();
        $this->put(route('admin.posts.update', $other), $this->payload())->assertForbidden();
        $this->delete(route('admin.posts.destroy', $other))->assertForbidden();
        $this->get(route('posts.show', $other))->assertNotFound();
    }

    public function test_each_role_reaches_only_its_pages(): void
    {
        $editorPages = ['/painel/comentarios', '/painel/categorias', '/painel/tags'];
        $adminPages = ['/painel/usuarios', '/painel/usuarios/create', '/painel/mensagens', '/painel/newsletter', '/painel/newsletter/exportar'];

        $this->as(Role::Author);
        $this->get('/painel')->assertOk();
        foreach ([...$editorPages, ...$adminPages] as $url) {
            $this->get($url)->assertForbidden();
        }
        $this->as(Role::Editor);
        foreach ($editorPages as $url) {
            $this->get($url)->assertOk();
        }
        foreach ($adminPages as $url) {
            $this->get($url)->assertForbidden();
        }
        $this->as(Role::Admin);
        foreach ([...$editorPages, ...$adminPages, '/painel', '/painel/posts/create', '/painel/perfil'] as $url) {
            $this->get($url)->assertOk();
        }
    }

    public function test_admin_manages_users_but_cannot_lock_themselves_out(): void
    {
        $admin = $this->as(Role::Admin);
        $data = ['name' => 'Bia', 'email' => 'bia@site.test', 'password' => 'segredo-forte', 'role' => 'editor'];

        $this->post('/painel/usuarios', $data)->assertSessionHasNoErrors();
        $this->assertSame(Role::Editor, User::firstWhere('email', 'bia@site.test')->role);
        $this->post('/painel/usuarios', [...$data, 'email' => 'c@site.test', 'role' => 'demo'])->assertSessionHasErrors('role');

        $this->put(route('admin.users.update', $admin), ['name' => 'Eu', 'email' => $admin->email, 'role' => 'author'])->assertSessionHas('warning');
        $this->delete(route('admin.users.destroy', $admin))->assertSessionHas('warning');
        $this->assertSame(Role::Admin, $admin->refresh()->role);
    }

    public function test_editor_moderates_comments(): void
    {
        $this->as(Role::Editor);
        $comment = Post::factory()->create()->comments()->create(['name' => 'Lia', 'email' => 'l@site.test', 'body' => 'Oi']);

        $this->patch(route('admin.comments.update', $comment), ['status' => 'approved'])->assertSessionHas('status');
        $this->assertSame('approved', $comment->refresh()->status->value);
    }

    public function test_category_with_posts_is_not_deleted(): void
    {
        $this->as(Role::Editor);
        $post = Post::factory()->create();
        $this->delete(route('admin.categories.destroy', $post->category))->assertSessionHas('warning');
        $this->assertModelExists($post->category);
    }

    public function test_demo_account_sees_the_panel_but_changes_nothing_and_sees_no_real_people(): void
    {
        config(['blog.demo' => true]);
        User::factory()->role(Role::Demo)->create(['email' => config('blog.demo_email')]);
        $real = User::factory()->role(Role::Admin)->create(['email' => 'real@site.test']);
        $post = Post::factory()->create();
        $post->comments()->create(['name' => 'Pessoa', 'email' => 'real@site.test', 'body' => 'Comentário real']);
        Subscriber::create(['email' => 'real@site.test']);
        ContactMessage::create(['name' => 'Pessoa', 'email' => 'real@site.test', 'subject' => 'Assunto real', 'message' => 'Mensagem real']);

        $this->post('/entrar/demonstracao')->assertRedirect('/painel');

        foreach (['/painel', '/painel/comentarios', '/painel/mensagens', '/painel/newsletter', '/painel/usuarios'] as $url) {
            $this->get($url)->assertOk()->assertDontSee('real@site.test');
        }
        $this->assertStringNotContainsString('real@site.test', $this->get('/painel/newsletter/exportar')->streamedContent());
        $this->get(route('admin.users.edit', $real))->assertNotFound();

        $this->post('/painel/posts', $this->payload())->assertSessionHas('warning');
        $this->put('/senha', ['current_password' => 'password', 'password' => 'nova-senha-1', 'password_confirmation' => 'nova-senha-1'])->assertSessionHas('warning');
        $this->delete(route('admin.comments.destroy', Comment::first()))->assertSessionHas('warning');
        $this->patch('/painel/perfil', ['name' => 'X', 'email' => 'x@site.test'])->assertSessionHas('warning');
        $this->assertDatabaseCount('posts', 1);
        $this->assertDatabaseCount('comments', 1);
        $this->post('/sair')->assertRedirect('/');
        $this->assertGuest();
    }

    public function test_demo_login_is_off_by_default(): void
    {
        config(['blog.demo' => false]);
        $this->post('/entrar/demonstracao')->assertNotFound();
    }
}
