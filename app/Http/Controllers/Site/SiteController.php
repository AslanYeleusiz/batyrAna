<?php

namespace App\Http\Controllers\Site;

use App\Models\AnonymousQuestion;
use App\Models\BatyrAnaComment;
use App\Models\BatyrAnaPost;
use App\Models\EcoEvent;
use App\Models\EcoLocation;
use App\Models\EcoReport;
use App\Models\TourDestination;
use App\Models\TourRoute;
use App\Models\Training;
use App\Models\VolunteerEvent;
use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Inertia\Inertia;

class SiteController extends Controller
{
    public function home()
    {
        return Inertia::render('Site/Home', [
            'stats' => [
                'destinations' => TourDestination::where('status', 'approved')->count(),
                'volunteerEvents' => VolunteerEvent::where('status', 'registration_open')->count(),
                'ecoLocations' => EcoLocation::count(),
                'batyrAnaPosts' => BatyrAnaPost::where('status', 'approved')->count(),
            ],
        ]);
    }

    public function batyrAna()
    {
        return Inertia::render('Site/BatyrAna', [
            'posts' => $this->batyrAnaPosts()->take(3)->get(),
            'questions' => AnonymousQuestion::where('status', 'approved')->latest()->take(3)->get(),
            'trainings' => Training::where('status', 'published')->orderBy('starts_at')->take(3)->get(),
        ]);
    }

    public function batyrAnaCommunity(Request $request)
    {
        $filters = $request->validate([
            'category' => ['nullable', 'string', 'max:80'],
            'search' => ['nullable', 'string', 'max:120'],
            'sort' => ['nullable', 'string', 'in:latest,popular,discussed'],
        ]);

        $postsQuery = BatyrAnaPost::query()
            ->where('status', 'approved')
            ->with('user:id,name');

        if (! empty($filters['category'])) {
            $postsQuery->where('category', $filters['category']);
        }

        if (! empty($filters['search'])) {
            $search = $filters['search'];

            $postsQuery->where(function ($query) use ($search) {
                $query
                    ->where('title', 'like', '%' . $search . '%')
                    ->orWhere('excerpt', 'like', '%' . $search . '%')
                    ->orWhere('body', 'like', '%' . $search . '%');
            });
        }

        match ($filters['sort'] ?? 'latest') {
            'popular' => $postsQuery->orderByDesc('thanks_count')->orderByDesc('comments_count'),
            'discussed' => $postsQuery->orderByDesc('comments_count')->orderByDesc('thanks_count'),
            default => $postsQuery->latest(),
        };

        $categories = BatyrAnaPost::where('status', 'approved')
            ->whereNotNull('category')
            ->selectRaw('category, count(*) as posts_count')
            ->groupBy('category')
            ->orderByDesc('posts_count')
            ->get();

        return Inertia::render('Site/BatyrAnaCommunity', [
            'posts' => $postsQuery->take(12)->get(),
            'questions' => AnonymousQuestion::where('status', 'approved')->latest()->take(5)->get(),
            'categories' => $categories,
            'filters' => [
                'category' => $filters['category'] ?? null,
                'search' => $filters['search'] ?? null,
                'sort' => $filters['sort'] ?? 'latest',
            ],
            'communityStats' => [
                'posts' => BatyrAnaPost::where('status', 'approved')->count(),
                'comments' => BatyrAnaComment::where('status', 'approved')->count(),
                'thanks' => BatyrAnaPost::where('status', 'approved')->sum('thanks_count'),
            ],
        ]);
    }

    public function storeBatyrAnaCommunityPost(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'body' => ['required', 'string', 'min:12', 'max:3000'],
        ]);

        $body = trim($validated['body']);

        BatyrAnaPost::create([
            'user_id' => $request->user()?->id,
            'title' => null,
            'slug' => $this->uniqueBatyrAnaPostSlug($body),
            'category' => null,
            'excerpt' => null,
            'body' => $body,
            'image' => null,
            'is_anonymous' => true,
            'status' => 'approved',
            'comments_count' => 0,
            'reading_time_minutes' => $this->estimateReadingTime($body),
            'views_count' => 0,
            'thanks_count' => 0,
        ]);

        return redirect()->route('batyr-ana.community')->with('success', 'Публикация добавлена в ленту.');
    }

    public function batyrAnaCommunityShow(string $slug)
    {
        $post = BatyrAnaPost::where('status', 'approved')
            ->where('slug', $slug)
            ->firstOrFail();

        $post->increment('views_count');

        $post->load([
            'user:id,name',
            'approvedComments.user:id,name',
        ]);

        return Inertia::render('Site/BatyrAnaCommunityShow', [
            'post' => $post,
            'comments' => $post->approvedComments,
            'relatedPosts' => $this->batyrAnaPosts()->where('slug', '!=', $slug)->take(2)->get(),
            'supportStats' => [
                'comments' => BatyrAnaComment::where('status', 'approved')->count(),
                'posts' => BatyrAnaPost::where('status', 'approved')->count(),
                'questions' => AnonymousQuestion::where('status', 'approved')->count(),
            ],
        ]);
    }

    public function storeBatyrAnaCommunityComment(Request $request, string $slug): RedirectResponse
    {
        $validated = $request->validate([
            'body' => ['required', 'string', 'min:4', 'max:1200'],
            'display_name' => ['nullable', 'string', 'max:80'],
            'is_anonymous' => ['boolean'],
        ]);

        $post = BatyrAnaPost::where('status', 'approved')->where('slug', $slug)->firstOrFail();
        $isAnonymous = $request->boolean('is_anonymous', true);

        $post->comments()->create([
            'user_id' => $request->user()?->id,
            'display_name' => $isAnonymous
                ? null
                : (($validated['display_name'] ?? null) ?: $request->user()?->name ?: 'Участница сообщества'),
            'body' => $validated['body'],
            'is_anonymous' => $isAnonymous,
            'status' => 'approved',
            'published_at' => now(),
        ]);

        $post->update([
            'comments_count' => $post->comments()->where('status', 'approved')->count(),
        ]);

        return back()->with('success', 'Комментарий опубликован.');
    }

    public function thankBatyrAnaCommunityPost(string $slug): RedirectResponse
    {
        BatyrAnaPost::where('status', 'approved')
            ->where('slug', $slug)
            ->firstOrFail()
            ->increment('thanks_count');

        return back()->with('success', 'Спасибо за поддержку.');
    }

    public function batyrAnaEvents()
    {
        return Inertia::render('Site/BatyrAnaEvents', [
            'trainings' => Training::where('status', 'published')->orderBy('starts_at')->take(12)->get(),
        ]);
    }

    public function batyrAnaEventsShow(string $slug)
    {
        $trainingQuery = Training::where('status', 'published');

        if (is_numeric($slug)) {
            $trainingQuery->whereKey((int) $slug);
        } else {
            $trainingQuery->where('title', 'like', '%' . str_replace('-', ' ', $slug) . '%');
        }

        return Inertia::render('Site/BatyrAnaEventsShow', [
            'training' => $trainingQuery->firstOrFail(),
        ]);
    }

    public function batyrAnaSpecialists()
    {
        return Inertia::render('Site/BatyrAnaSpecialists', [
            'questions' => AnonymousQuestion::where('status', 'approved')->latest()->take(6)->get(),
        ]);
    }

    public function batyrAnaSpecialistsChat()
    {
        return Inertia::render('Site/BatyrAnaSpecialistsChat', [
            'questions' => AnonymousQuestion::where('status', 'approved')->latest()->take(3)->get(),
        ]);
    }

    public function batyrAnaSpecialistsBlog()
    {
        return Inertia::render('Site/BatyrAnaSpecialistsBlog', [
            'posts' => $this->batyrAnaPosts()->take(12)->get(),
        ]);
    }

    public function tourism()
    {
        return Inertia::render('Site/Tourism', [
            'destinations' => TourDestination::where('status', 'approved')->latest()->take(12)->get(),
            'routes' => TourRoute::where('status', 'published')->latest()->take(6)->get(),
        ]);
    }

    public function tourismShow(string $slug)
    {
        return Inertia::render('Site/TourismShow', [
            'destination' => TourDestination::where('status', 'approved')->where('slug', $slug)->firstOrFail(),
            'destinations' => TourDestination::where('status', 'approved')->where('slug', '!=', $slug)->take(3)->get(),
        ]);
    }

    public function volunteer()
    {
        return Inertia::render('Site/Volunteer', [
            'events' => VolunteerEvent::where('status', 'registration_open')->orderBy('starts_at')->take(12)->get(),
        ]);
    }

    public function volunteerShow(string $slug)
    {
        return Inertia::render('Site/VolunteerShow', [
            'event' => VolunteerEvent::where('slug', $slug)->firstOrFail(),
            'events' => VolunteerEvent::where('slug', '!=', $slug)->orderBy('starts_at')->take(3)->get(),
        ]);
    }

    public function eco()
    {
        return Inertia::render('Site/Eco', [
            'locations' => EcoLocation::latest()->take(12)->get(),
            'events' => EcoEvent::where('status', 'registration_open')->orderBy('starts_at')->take(6)->get(),
            'reports' => EcoReport::where('status', 'approved')->latest()->take(3)->get(),
        ]);
    }

    private function batyrAnaPosts()
    {
        return BatyrAnaPost::where('status', 'approved')->latest();
    }

    private function uniqueBatyrAnaPostSlug(string $title): string
    {
        $baseSlug = Str::slug($title) ?: 'batyr-ana-post';
        $slug = $baseSlug;
        $counter = 2;

        while (BatyrAnaPost::where('slug', $slug)->exists()) {
            $slug = $baseSlug . '-' . $counter;
            $counter++;
        }

        return $slug;
    }

    private function estimateReadingTime(string $body): int
    {
        preg_match_all('/[\p{L}\p{N}]+/u', strip_tags($body), $matches);
        $wordCount = count($matches[0]);

        return max(1, (int) ceil($wordCount / 180));
    }
}
