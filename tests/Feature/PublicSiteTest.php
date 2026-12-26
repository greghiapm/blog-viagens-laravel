<?php

namespace Tests\Feature;

use App\Enums\CommentStatus;
use App\Models\Post;
use App\Models\Subscriber;
use App\Models\Tag;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicSiteTest extends TestCase
{
    use RefreshDatabase;

    public function test_drafts_and_scheduled_posts_stay_hidden_everywhere(): void
    {
        $live = Post::factory()->create(['title' => 'Roteiro no ar']);
        $hidden = [Post::factory()->draft()->create(['title' => 'Rascunho oculto']), Post::factory()->scheduled()->create(['title' => 'Agendado oculto'])];

        foreach (['/', '/roteiros', '/busca?q=o', '/sitemap.xml', '/feed.xml'] as $url) {
            $response = $this->get($url)->assertOk()->assertSee($live->slug);
            foreach ($hidden as $post) {
                $response->assertDontSee($post->slug);
            }
        }
        foreach ($hidden as $post) {
            $this->get(route('posts.show', $post))->assertNotFound();
            $this->post(route('comments.store', $post), ['name' => 'A', 'email' => 'a@example.com', 'body' => 'Olá mundo'])->assertNotFound();
        }
        $this->get(route('posts.show', $live))->assertOk()->assertSee('og:title', false)->assertSee('application/ld+json', false);
    }

    public function test_search_finds_text_and_tags_and_treats_wildcards_literally(): void
    {
        $post = Post::factory()->create(['title' => 'Cânion no sul', 'body' => '<p>araucária</p>']);
        $post->tags()->attach(Tag::idsFromList('neblina'));

        $this->get('/busca?q=araucária')->assertSee($post->title);
        $this->get('/busca?q=neblina')->assertSee($post->title);
        $this->get('/busca?q=%25')->assertDontSee($post->title);
        $this->get('/busca')->assertOk()->assertDontSee($post->title);
        $this->get('/tag/neblina')->assertSee($post->title);
        $this->get('/categoria/'.$post->category->slug)->assertSee($post->title);
    }

    public function test_comment_waits_for_approval(): void
    {
        $post = Post::factory()->create();
        $this->post(route('comments.store', $post), ['name' => 'Lia', 'email' => 'lia@example.com', 'body' => 'Estive lá em julho', 'status' => 'approved'])
            ->assertSessionHas('comment_status');

        $this->assertSame(CommentStatus::Pending, $post->comments()->first()->status);
        $this->get(route('posts.show', $post))->assertDontSee('Estive lá em julho');

        $post->comments()->first()->forceFill(['status' => CommentStatus::Approved])->save();
        $this->get(route('posts.show', $post))->assertSee('Estive lá em julho')->assertDontSee('lia@example.com');
    }

    public function test_honeypot_discards_robots(): void
    {
        $post = Post::factory()->create();
        $this->post(route('comments.store', $post), ['name' => 'Bot', 'email' => 'b@example.com', 'body' => 'spam spam', 'website' => 'x'])->assertSessionHas('comment_status');

        $this->assertDatabaseCount('comments', 0);
    }

    public function test_newsletter_subscribe_and_unsubscribe(): void
    {
        $this->post('/newsletter', ['newsletter_email' => 'Lia@Example.com'])->assertSessionHas('newsletter_status');
        $this->post('/newsletter', ['newsletter_email' => 'lia@example.com'])->assertSessionHasNoErrors();
        $subscriber = Subscriber::sole();

        $this->get('/newsletter/sair/'.$subscriber->id)->assertForbidden();
        $this->get($subscriber->unsubscribeUrl())->assertOk();
        $this->assertNull($subscriber->refresh()->unsubscribed_at);
        $this->post($subscriber->unsubscribeUrl())->assertRedirect();
        $this->assertNotNull($subscriber->refresh()->unsubscribed_at);
    }

    public function test_contact_message_is_stored(): void
    {
        $this->post('/contato', ['name' => 'Lia', 'email' => 'lia@example.com', 'subject' => 'Oi', 'message' => 'Uma pergunta sobre o roteiro'])->assertSessionHas('status');
        $this->assertDatabaseHas('contact_messages', ['subject' => 'Oi']);
    }

    public function test_a_visitor_counts_once_per_session(): void
    {
        $post = Post::factory()->create();
        $this->get(route('posts.show', $post));
        $this->get(route('posts.show', $post));
        $this->assertSame(1, (int) $post->views()->sum('views'));

        $this->flushSession();
        $this->get(route('posts.show', $post));
        $this->assertSame(2, (int) $post->views()->sum('views'));
    }

    public function test_home_works_with_an_empty_blog(): void
    {
        $this->get('/')->assertOk();
        $this->get('/nao-existe')->assertNotFound()->assertSee('Este lugar não está no mapa');
    }
}
