<?php

namespace App\Http\Controllers;

use App\Models\CaseStudy;
use App\Models\Club;
use App\Models\News;
use App\Models\Service;
use App\Models\Trainer;
use App\Models\Vacancy;
use App\Support\SeoData;
use Illuminate\Support\Facades\Gate;
use Inertia\Inertia;
use Inertia\Response;

class PageController extends Controller
{
    public function home(): Response
    {
        return Inertia::render('Home', [
            'seo' => SeoData::for('home'),
            'clubs' => Club::where('is_active', true)->orderBy('sort_order')->get([
                'id', 'name', 'slug', 'city', 'address', 'image', 'area_sqm', 'working_hours',
            ]),
            'services' => Service::where('is_active', true)->orderBy('sort_order')->limit(4)->get(),
            'news' => News::where('is_published', true)->orderByDesc('published_at')->limit(3)->get(),
        ]);
    }

    public function about(): Response
    {
        return Inertia::render('About', [
            'seo' => SeoData::for('about'),
        ]);
    }

    public function services(): Response
    {
        return Inertia::render('Services/Index', [
            'seo' => SeoData::for('services'),
            'services' => Service::where('is_active', true)->orderBy('sort_order')->get(),
        ]);
    }

    public function serviceShow(Service $service): Response
    {
        abort_unless($service->is_active, 404);

        return Inertia::render('Services/Show', [
            'seo' => SeoData::for('services', [
                'title' => $service->title.' — Территория Силы',
                'description' => $service->short_description,
            ]),
            'service' => $service,
        ]);
    }

    public function clubs(): Response
    {
        return Inertia::render('Clubs/Index', [
            'seo' => SeoData::for('clubs'),
            'clubs' => Club::where('is_active', true)->orderBy('sort_order')->get(),
        ]);
    }

    public function clubShow(Club $club): Response
    {
        abort_unless($club->is_active, 404);

        $trainers = Trainer::where('club_id', $club->id)
            ->where('is_active', true)
            ->get()
            ->map(fn ($t) => [
                ...$t->toArray(),
                'can_view' => auth()->check() ? Gate::allows('view', $t) : false,
            ]);

        return Inertia::render('Clubs/Show', [
            'seo' => SeoData::for('clubs', [
                'title' => $club->name.' — Территория Силы',
                'description' => $club->description,
            ]),
            'club' => $club,
            'trainers' => $trainers,
            'userAuthenticated' => auth()->check(),
        ]);
    }

    public function cases(): Response
    {
        $cases = CaseStudy::where('is_published', true)
            ->orderByDesc('published_at')
            ->get()
            ->map(fn ($c) => [
                'id' => $c->id,
                'title' => $c->title,
                'slug' => $c->slug,
                'excerpt' => $c->excerpt,
                'result_metric' => $c->result_metric,
                'image_before' => $c->image_before,
                'members_only' => $c->members_only,
                'can_view' => Gate::allows('view', $c),
            ]);

        return Inertia::render('Cases/Index', [
            'seo' => SeoData::for('cases'),
            'cases' => $cases,
            'userAuthenticated' => auth()->check(),
        ]);
    }

    public function caseShow(CaseStudy $case): Response
    {
        abort_unless($case->is_published, 404);
        abort_unless(Gate::allows('view', $case), 403);

        return Inertia::render('Cases/Show', [
            'seo' => SeoData::for('cases', [
                'title' => $case->title.' — Кейсы — Территория Силы',
                'description' => $case->excerpt,
            ]),
            'caseStudy' => $case,
        ]);
    }

    public function news(): Response
    {
        return Inertia::render('News/Index', [
            'seo' => SeoData::for('news'),
            'items' => News::where('is_published', true)->orderByDesc('published_at')->get(),
        ]);
    }

    public function newsShow(News $news): Response
    {
        abort_unless($news->is_published, 404);

        return Inertia::render('News/Show', [
            'seo' => SeoData::for('news', [
                'title' => $news->title.' — Территория Силы',
                'description' => $news->excerpt,
            ]),
            'item' => $news,
        ]);
    }

    public function vacancies(): Response
    {
        return Inertia::render('Vacancies/Index', [
            'seo' => SeoData::for('vacancies'),
            'vacancies' => Vacancy::where('is_active', true)->with('club')->get(),
        ]);
    }

    public function becomeClient(): Response
    {
        return Inertia::render('BecomeClient', [
            'seo' => SeoData::for('become-client'),
            'clubs' => Club::where('is_active', true)->orderBy('sort_order')->get(['id', 'name', 'city']),
        ]);
    }

    public function franchise(): Response
    {
        return Inertia::render('Franchise', [
            'seo' => SeoData::for('franchise'),
        ]);
    }

    public function contacts(): Response
    {
        return Inertia::render('Contacts', [
            'seo' => SeoData::for('contacts'),
            'clubs' => Club::where('is_active', true)->orderBy('sort_order')->get(),
        ]);
    }
}
