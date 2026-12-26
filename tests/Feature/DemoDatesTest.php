<?php

namespace Tests\Feature;

use App\Models\Post;
use App\Models\PostView;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DemoDatesTest extends TestCase
{
    use RefreshDatabase;

    public function test_example_dates_follow_the_calendar(): void
    {
        config(['blog.demo' => true]);
        $post = Post::factory()->create(['published_at' => now()->subDays(3)]);
        foreach ([0, 1, 2] as $day) {
            PostView::create(['post_id' => $post->id, 'viewed_on' => today()->subDays($day)->toDateString(), 'views' => 5]);
        }

        $this->travel(2)->days();
        $this->artisan('blog:demo-datas')->assertSuccessful();

        $this->assertSame(today()->toDateString(), substr(PostView::max('viewed_on'), 0, 10));
        $this->assertSame(3, (int) round($post->refresh()->published_at->diffInDays(now())));
    }
}
