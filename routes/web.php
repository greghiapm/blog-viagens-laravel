<?php

use App\Http\Controllers\Admin;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Site;
use Illuminate\Support\Facades\Route;

Route::get('/', Site\HomeController::class)->name('home');
Route::get('/roteiros', [Site\PostController::class, 'index'])->name('posts.index');
Route::get('/roteiros/{post}', [Site\PostController::class, 'show'])->name('posts.show');
Route::get('/categoria/{category}', [Site\PostController::class, 'category'])->name('categories.show');
Route::get('/tag/{tag}', [Site\PostController::class, 'tag'])->name('tags.show');
Route::get('/busca', [Site\PostController::class, 'search'])->name('search');
Route::view('/sobre', 'site.about')->name('about');
Route::view('/contato', 'site.contact')->name('contact');
Route::get('/sitemap.xml', [Site\FeedController::class, 'sitemap'])->name('sitemap');
Route::get('/feed.xml', [Site\FeedController::class, 'rss'])->name('feed');
Route::get('/robots.txt', [Site\FeedController::class, 'robots']);
Route::get('/newsletter/sair/{subscriber}', [Site\NewsletterController::class, 'confirmUnsubscribe'])
    ->middleware('signed')->name('newsletter.unsubscribe');
Route::post('/newsletter/sair/{subscriber}', [Site\NewsletterController::class, 'unsubscribe'])
    ->middleware('signed')->name('newsletter.unsubscribe.store');

Route::middleware('throttle:forms')->group(function () {
    Route::post('/roteiros/{post}/comentarios', Site\CommentController::class)->name('comments.store');
    Route::post('/contato', Site\ContactController::class)->name('contact.store');
    Route::post('/newsletter', [Site\NewsletterController::class, 'store'])->name('newsletter.store');
});

Route::middleware(['auth', 'demo.readonly'])->prefix('painel')->name('admin.')->group(function () {
    Route::get('/', Admin\DashboardController::class)->name('dashboard');
    Route::resource('posts', Admin\PostController::class)->except('show');
    Route::delete('imagens/{image}', Admin\PostImageController::class)->name('images.destroy');

    Route::get('perfil', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('perfil', [ProfileController::class, 'update'])->name('profile.update');

    Route::middleware('can:edit-everything')->group(function () {
        Route::resource('categorias', Admin\CategoryController::class)
            ->only(['index', 'store', 'update', 'destroy'])->parameters(['categorias' => 'category'])->names('categories');
        Route::resource('tags', Admin\TagController::class)->only(['index', 'update', 'destroy']);
        Route::get('comentarios', [Admin\CommentController::class, 'index'])->name('comments.index');
        Route::patch('comentarios/{comment}', [Admin\CommentController::class, 'update'])->name('comments.update');
        Route::delete('comentarios/{comment}', [Admin\CommentController::class, 'destroy'])->name('comments.destroy');
    });

    Route::middleware('can:manage-site')->group(function () {
        Route::resource('usuarios', Admin\UserController::class)
            ->except('show')->parameters(['usuarios' => 'user'])->names('users');
        Route::get('mensagens', [Admin\MessageController::class, 'index'])->name('messages.index');
        Route::patch('mensagens/{message}', [Admin\MessageController::class, 'update'])->name('messages.update');
        Route::delete('mensagens/{message}', [Admin\MessageController::class, 'destroy'])->name('messages.destroy');
        Route::get('newsletter', [Admin\SubscriberController::class, 'index'])->name('subscribers.index');
        Route::get('newsletter/exportar', [Admin\SubscriberController::class, 'export'])->name('subscribers.export');
    });
});

require __DIR__.'/auth.php';
