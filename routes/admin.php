<?php

use App\Http\Controllers\Admin\FATestController;
use App\Http\Controllers\Admin\RoleController;
use App\Http\Controllers\Admin\UserController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

/*
|--------------------------------------------------------------------------
| ADMIN Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

Route::get('/', fn (Request $request) => Inertia::render('Admin/Dashboard', adminDashboardProps()))->name('index');

Route::get('/dashboard', fn (Request $request) => Inertia::render('Admin/Dashboard', adminDashboardProps()))->name('dashboard');


Route::resource('users', UserController::class);
Route::resource('roles', RoleController::class);

Route::get('/fontawesome-test', [FATestController::class, 'index'])->name('fontawesome-test');
Route::get('/fontawesome-test-checkSweet', [FATestController::class, 'checkSweet'])->name('fontawesome-test-checkSweet');

function adminDashboardProps(): array
{
    return [
        'stats' => [
            'users' => DB::table('users')->count(),
            'volunteers' => DB::table('users')
                ->join('roles', 'roles.id', '=', 'users.role_id')
                ->whereIn('roles.name', ['volunteer', 'volunteer_guide'])
                ->count(),
            'destinations' => DB::table('tour_destinations')->count(),
            'events' => DB::table('volunteer_events')->count(),
            'ecoLocations' => DB::table('eco_locations')->count(),
            'certificates' => DB::table('volunteer_certificates')->count(),
            'batyrPosts' => DB::table('batyr_ana_posts')->count(),
            'partners' => DB::table('partners')->count(),
        ],
        'moderationQueue' => [
            ['label' => 'Batyr Ana посты', 'count' => DB::table('batyr_ana_posts')->where('status', 'pending')->count()],
            ['label' => 'Анонимные вопросы', 'count' => DB::table('anonymous_questions')->where('status', 'pending')->count()],
            ['label' => 'Eco-точки', 'count' => DB::table('eco_locations')->where('status', 'pending')->count()],
            ['label' => 'Отзывы', 'count' => DB::table('reviews')->where('status', 'pending')->count()],
        ],
    ];
}
