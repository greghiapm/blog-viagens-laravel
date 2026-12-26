<?php

namespace Database\Seeders;

use App\Enums\CommentStatus;
use App\Enums\PostStatus;
use App\Enums\Role;
use App\Models\Category;
use App\Models\Comment;
use App\Models\ContactMessage;
use App\Models\Post;
use App\Models\PostView;
use App\Models\Subscriber;
use App\Models\Tag;
use App\Models\User;
use App\Services\HtmlCleaner;
use App\Services\ImageStore;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

/** Conteúdo de exemplo. Todos os e-mails são @example.com e as senhas são aleatórias. */
class DatabaseSeeder extends Seeder
{
    public function run(ImageStore $images, HtmlCleaner $cleaner): void
    {
        $data = require __DIR__.'/data.php';

        $user = function (string $name, string $email, Role $role, ?string $bio = null) {
            $user = new User(['name' => $name, 'email' => $email, 'password' => Str::random(40), 'bio' => $bio]);
            $user->role = $role;
            $user->save();

            return $user;
        };
        $authors = [
            $user('Autora de exemplo', 'autora@example.com', Role::Author, 'Conta de exemplo com o papel de autor.'),
            $user('Editor de exemplo', 'editor@example.com', Role::Editor, 'Conta de exemplo com o papel de editor.'),
        ];
        $user('Visitante', config('blog.demo_email'), Role::Demo);

        $categories = collect($data['categorias'])->map(fn ($description, $name) => Category::create([
            'name' => $name, 'slug' => Str::slug($name), 'description' => $description,
        ]));

        mt_srand(807);
        $file = fn (string $name, int $i) => __DIR__."/images/$name-$i.jpg";

        foreach ($data['posts'] as $item) {
            $published = $item['dias'] === null ? null : now()->subDays($item['dias'])->setTime(9, 30);
            $post = new Post([
                'category_id' => $categories[$item['categoria']]->id,
                'title' => $item['titulo'], 'slug' => Post::uniqueSlug($item['titulo']), 'excerpt' => $item['resumo'],
                'body' => $cleaner->clean($item['texto']),
                'status' => $published ? PostStatus::Published : PostStatus::Draft, 'published_at' => $published,
                'is_featured' => $item['destaque'], 'location_name' => $item['lugar'], 'state' => $item['uf'],
                'latitude' => $item['lat'], 'longitude' => $item['lng'], 'cover_alt' => $item['alt'],
            ]);
            $post->user_id = $authors[$item['autor']]->id;
            $post->cover_path = $images->store($file($item['imagem'], 0), 'posts');
            $post->save();
            $post->tags()->sync(Tag::idsFromList(implode(',', $item['tags'])));

            foreach ($item['legendas'] as $i => $caption) {
                $post->images()->create(['path' => $images->store($file($item['imagem'], $i + 1), 'galeria'), 'caption' => $caption, 'position' => $i]);
            }

            // Visitas de exemplo para o gráfico do painel ter o que mostrar.
            for ($day = 0; $published && $day <= min(29, $item['dias']); $day++) {
                $date = today()->subDays($day);
                $views = (int) round(mt_rand(4, 16) * ($date->isWeekend() ? 1.6 : 1) * ($item['destaque'] ? 1.7 : 1));
                PostView::create(['post_id' => $post->id, 'viewed_on' => $date->toDateString(), 'views' => $views]);
            }
        }

        $comment = function (int $postIndex, string $body, CommentStatus $status, int $hours) use ($data) {
            $comment = new Comment(['name' => 'Leitor de exemplo', 'email' => 'leitor@example.com', 'body' => $body]);
            $comment->post_id = Post::where('title', $data['posts'][$postIndex]['titulo'])->value('id');
            $comment->status = $status;
            $comment->created_at = now()->subHours($hours);
            $comment->save();
        };
        $comment(0, 'Dá para fazer com criança pequena, ou a caminhada na areia é longa?', CommentStatus::Approved, 50);
        $comment(1, 'Boa ideia deixar o último dia livre. Na minha viagem choveu justamente no dia da trilha.', CommentStatus::Approved, 120);
        $comment(2, 'As igrejas cobram entrada separada ou existe um ingresso só?', CommentStatus::Pending, 5);
        $comment(4, 'Quem não sabe nadar consegue fazer a flutuação?', CommentStatus::Pending, 20);
        $comment(0, 'GANHE DINHEIRO SEM SAIR DE CASA, clique no meu perfil', CommentStatus::Rejected, 30);

        foreach (['leitor@example.com', 'viajante@example.com', 'mapa@example.com'] as $email) {
            Subscriber::create(['email' => $email]);
        }
        ContactMessage::create([
            'name' => 'Leitor de exemplo', 'email' => 'leitor@example.com', 'subject' => 'Sugestão de destino',
            'message' => 'Que tal um roteiro pela Serra da Canastra? As cachoeiras ficam longe umas das outras, e um mapa ajudaria bastante.',
        ]);
    }
}
