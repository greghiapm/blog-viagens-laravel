<?php

use App\Enums\Role;
use App\Models\Comment;
use App\Models\ContactMessage;
use App\Models\Post;
use App\Models\PostView;
use App\Models\User;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;

Artisan::command('blog:admin', function () {
    ['name' => $name, 'email' => $email, 'password' => $password] = config('blog.admin');

    if (! $email || ! $password) {
        $this->warn('Defina ADMIN_EMAIL e ADMIN_PASSWORD para criar a conta de administrador.');

        return;
    }
    $user = User::firstOrNew(['email' => $email]);
    $user->fill(['name' => $name, 'password' => $password]);
    $user->role = Role::Admin;
    $user->save();
    $this->info("Administrador pronto: $email");
})->purpose('Cria ou atualiza a conta de administrador a partir do ambiente');

Artisan::command('blog:demo-datas', function () {
    $last = PostView::max('viewed_on');
    $days = $last ? (int) Carbon::parse($last)->startOfDay()->diffInDays(today()) : 0;

    if (! config('blog.demo') || $days < 1) {
        return;
    }
    DB::transaction(function () use ($days) {
        // Da data mais nova para a mais antiga, para nunca repetir o par post e dia.
        PostView::orderByDesc('viewed_on')->get()->each(fn (PostView $view) => $view->update([
            'viewed_on' => Carbon::parse($view->viewed_on)->addDays($days)->toDateString(),
        ]));
        foreach ([[Post::class, 'published_at'], [Comment::class, 'created_at'], [ContactMessage::class, 'created_at']] as [$model, $column]) {
            $model::whereNotNull($column)->get()->each(fn ($row) => $row->forceFill([$column => $row->{$column}->addDays($days)])->save());
        }
    });
    $this->info("Datas de exemplo adiantadas em $days dias.");
})->purpose('Mantém recentes as datas do conteúdo de exemplo');
