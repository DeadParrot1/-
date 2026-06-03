<?php

namespace App\Providers;

use App\Models\CaseStudy;
use App\Models\Trainer;
use App\Policies\CaseStudyPolicy;
use App\Policies\TrainerPolicy;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        Gate::policy(CaseStudy::class, CaseStudyPolicy::class);
        Gate::policy(Trainer::class, TrainerPolicy::class);

        Route::bind('case', fn (string $value) => CaseStudy::where('slug', $value)->firstOrFail());
    }
}
