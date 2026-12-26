<?php

namespace App\Http\Controllers\Admin;

use App\Enums\CommentStatus;
use App\Enums\PostStatus;
use App\Http\Controllers\Controller;
use App\Models\Comment;
use App\Models\Post;
use App\Models\PostView;
use App\Models\Subscriber;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    private const DAYS = 30;

    public function __invoke(Request $request): View
    {
        $user = $request->user();
        $since = today()->subDays(self::DAYS - 1);
        // O autor vê os números dos próprios posts; os demais, do blog todo.
        $mine = fn ($query) => $query->unless($user->canEditEverything(), fn ($q) => $q->where('user_id', $user->id));

        $perDay = PostView::whereHas('post', $mine)->where('viewed_on', '>=', $since->toDateString())
            ->selectRaw('viewed_on, sum(views) as total')->groupBy('viewed_on')->pluck('total', 'viewed_on')
            ->mapWithKeys(fn ($total, $day) => [substr($day, 0, 10) => (int) $total]);

        return view('admin.dashboard', [
            'chart' => collect(range(0, self::DAYS - 1))->map(function (int $i) use ($since, $perDay) {
                $day = $since->copy()->addDays($i);

                return ['label' => $day->translatedFormat('j \d\e M'), 'views' => $perDay[$day->toDateString()] ?? 0];
            }),
            'topPosts' => $mine(Post::query())
                ->withSum(['views' => fn ($q) => $q->where('viewed_on', '>=', $since->toDateString())], 'views')
                ->where('status', PostStatus::Published)->orderByDesc('views_sum_views')->limit(5)->get(),
            'published' => $mine(Post::published())->count(),
            'drafts' => $mine(Post::where('status', PostStatus::Draft))->count(),
            'pendingComments' => $user->canEditEverything()
                ? Comment::visibleTo($user)->where('status', CommentStatus::Pending)->with('post')->latest()->get() : null,
            'subscribers' => $user->canManageSite() ? Subscriber::visibleTo($user)->active()->count() : null,
        ]);
    }
}
