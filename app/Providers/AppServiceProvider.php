<?php

namespace App\Providers;

use App\Services\PatientContextService;
use App\Services\TelehealthApiService;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->singleton(PatientContextService::class);
        $this->app->singleton(TelehealthApiService::class);
    }

    public function boot(): void
    {
        View::composer('*', function ($view) {
            /** @var PatientContextService $context */
            $context = app(PatientContextService::class);

            $view->with([
                'activePatientId' => $context->getActivePatientId(),
                'availablePatients' => $context->getAvailablePatients(),
                'studentContext' => $context->getStudent(),
                'isStudentConfigured' => $context->isStudentConfigured(),
                'hasActiveToken' => $context->hasActiveToken(),
                'cachedPatientProfile' => Session::get('telehealth.cached_profile'),
                'apiBaseUrl' => (string) config('telehealth.base_url'),
            ]);
        });
    }
}
