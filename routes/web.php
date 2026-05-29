<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Site\SiteController;
use Illuminate\Foundation\Application;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CKEditorController;
use Inertia\Inertia;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/
require __DIR__.'/auth.php';
// OPTIONS
Route::post('ckeditor/upload-image', [CKEditorController::class, 'uploadImage']);

Route::get('/', [SiteController::class, 'home'])->name('home');
Route::get('/batyr-ana', [SiteController::class, 'batyrAna'])->name('batyr-ana.index');
Route::get('/batyr-ana/community', [SiteController::class, 'batyrAnaCommunity'])->name('batyr-ana.community');
Route::post('/batyr-ana/community', [SiteController::class, 'storeBatyrAnaCommunityPost'])->name('batyr-ana.community.store');
Route::get('/batyr-ana/community/{slug}', [SiteController::class, 'batyrAnaCommunityShow'])->name('batyr-ana.community.show');
Route::post('/batyr-ana/community/{slug}/comments', [SiteController::class, 'storeBatyrAnaCommunityComment'])->name('batyr-ana.community.comments.store');
Route::post('/batyr-ana/community/{slug}/thanks', [SiteController::class, 'thankBatyrAnaCommunityPost'])->name('batyr-ana.community.thanks');
Route::get('/batyr-ana/events', [SiteController::class, 'batyrAnaEvents'])->name('batyr-ana.events');
Route::get('/batyr-ana/events/{slug}', [SiteController::class, 'batyrAnaEventsShow'])->name('batyr-ana.events.show');
Route::get('/batyr-ana/specialists', [SiteController::class, 'batyrAnaSpecialists'])->name('batyr-ana.specialists');
Route::get('/batyr-ana/specialists/chat', [SiteController::class, 'batyrAnaSpecialistsChat'])->name('batyr-ana.specialists.chat');
Route::get('/batyr-ana/specialists/blog', [SiteController::class, 'batyrAnaSpecialistsBlog'])->name('batyr-ana.specialists.blog');
Route::get('/tourism', [SiteController::class, 'tourism'])->name('tourism.index');
Route::get('/tourism/{slug}', [SiteController::class, 'tourismShow'])->name('tourism.show');
Route::get('/volunteer', [SiteController::class, 'volunteer'])->name('volunteer.index');
Route::get('/volunteer/{slug}', [SiteController::class, 'volunteerShow'])->name('volunteer.show');
Route::get('/eco', [SiteController::class, 'eco'])->name('eco.index');

Route::get('/dashboard', function () {
    return Inertia::render('Dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});
