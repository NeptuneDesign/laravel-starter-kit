<?php

namespace App\Providers;

use Livewire\Blaze\Blaze;
use Carbon\CarbonImmutable;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Date;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\ServiceProvider;
use Opcodes\LogViewer\Facades\LogViewer;
use Illuminate\Validation\Rules\Password;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        $this->configureAutomaticEagerLoading();
        $this->configureBlaze();
        $this->configureDate();
        $this->configureDatabase();
        $this->configureLogViewer();
        $this->configurePassword();
        $this->configureUnguardModels();
    }

    private function configureAutomaticEagerLoading(): void
    {
        Model::automaticallyEagerLoadRelationships();
    }

    private function configureBlaze(): void
    {
        Blaze::optimize()->in(resource_path('views/components'));
    }

    private function configureDate(): void
    {
        Date::use(CarbonImmutable::class);
    }

    private function configureDatabase(): void
    {
        DB::prohibitDestructiveCommands(app()->isProduction());
    }

    private function configureLogViewer(): void
    {
        LogViewer::auth(function ($request) {
            // return true to allow viewing the Log Viewer.
        });
    }

    private function configurePassword(): void
    {
        Password::defaults(fn (): ?Password => app()->isProduction() ? Password::min(12)->mixedCase()->letters()->numbers()->symbols()->uncompromised() : null);
    }

    private function configureUnguardModels(): void
    {
        Model::unguard();
    }
}
