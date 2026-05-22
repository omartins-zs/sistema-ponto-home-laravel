<?php

namespace App\Providers;

use App\Listeners\NotifyGoogleChatListener;
use App\Models\PointRecord;
use App\Policies\PointRecordPolicy;
use App\Policies\ReportPolicy;
use App\Repositories\Contracts\PointRecordRepositoryInterface;
use App\Repositories\Eloquent\EloquentPointRecordRepository;
use App\Services\Point\PointDaySummaryService;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(PointRecordRepositoryInterface::class, EloquentPointRecordRepository::class);
    }

    public function boot(): void
    {
        Gate::policy(PointRecord::class, PointRecordPolicy::class);

        Gate::define('report.viewAny', [ReportPolicy::class, 'viewAny']);
        Gate::define('report.filter', [ReportPolicy::class, 'filter']);

        Event::listen(
            \App\Events\PointRecordCreated::class,
            NotifyGoogleChatListener::class,
        );

        View::composer(['layouts.app', 'layouts.navigation'], function ($view) {
            if (! auth()->check()) {
                return;
            }

            $view->with('daySummary', app(PointDaySummaryService::class)->forUser(auth()->user()));
        });
    }
}
