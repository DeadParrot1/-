<?php

namespace App\Http\Controllers;

use App\Support\SeoData;
use Inertia\Inertia;
use Inertia\Response;

class DashboardController extends Controller
{
    public function __invoke(): Response
    {
        return Inertia::render('Dashboard', [
            'seo' => [
                'title' => 'Личный кабинет — Территория Силы',
                'description' => 'Личный кабинет клиента.',
                'keywords' => 'кабинет',
            ],
        ]);
    }
}
