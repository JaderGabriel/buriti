<?php

namespace App\Providers;

use App\Models\JirauCard;
use App\Models\Opportunity;
use App\Observers\OpportunityObserver;
use App\Policies\MailboxPolicy;
use App\Services\ImapMailboxStore;
use App\Services\MailboxStore;
use App\Services\SettingService;
use App\Support\RuntimeVersions;
use App\Support\SubdirectoryRouteCacheGuard;
use App\View\Composers\AdminLayoutComposer;
use App\View\Composers\SiteLayoutComposer;
use Illuminate\Console\Events\CommandFinished;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use Illuminate\Validation\Rules\Password;
use Throwable;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->lockProductionRuntime();

        $this->app->singleton(SettingService::class);
        $this->app->singleton(ImapMailboxStore::class);
        $this->app->singleton(MailboxStore::class, fn ($app) => $app->make(ImapMailboxStore::class));

        // Must run before routes boot — route:cache + APP_URL subpath breaks GET /.
        SubdirectoryRouteCacheGuard::clearIncompatibleCache();
    }

    public function boot(): void
    {
        $timezone = config('app.timezone', 'America/Sao_Paulo');
        date_default_timezone_set($timezone);
        Carbon::setLocale(config('app.locale', 'pt_BR'));

        Password::defaults(fn () => Password::min(8)->letters()->numbers());

        View::composer('*', function ($view): void {
            $view->with('product', RuntimeVersions::product());
        });
        View::composer(['layouts.site', 'site.*'], SiteLayoutComposer::class);
        View::composer(['layouts.admin', 'layouts.jirau'], AdminLayoutComposer::class);

        Opportunity::observe(OpportunityObserver::class);

        Gate::define('manageMail', [MailboxPolicy::class, 'manage']);

        try {
            $this->app->make(SettingService::class)->applyServiceOverlay();
        } catch (Throwable) {
            // migrate ainda não correu
        }

        Route::bind('item', function (string $value, $route) {
            $card = $route->parameter('card');
            if (! $card instanceof JirauCard) {
                $card = JirauCard::query()->find($card);
            }

            if ($card instanceof JirauCard) {
                return $card->checklistItems()->whereKey($value)->firstOrFail();
            }

            abort(404);
        });

        if ($this->app->runningInConsole()) {
            Event::listen(CommandFinished::class, function (CommandFinished $event): void {
                if (! in_array($event->command, ['route:cache', 'optimize', 'optimize:clear'], true)) {
                    return;
                }

                if (! SubdirectoryRouteCacheGuard::clearIncompatibleCache()) {
                    return;
                }

                $event->output->writeln(
                    '<comment>Route cache removido: incompatível com APP_URL em subpath (ex. /public). GET / voltaria a falhar com 405.</comment>'
                );
            });
        }
    }

    /**
     * Produção não pode voltar a mostrar stack traces nem enviar o cookie de sessão em claro,
     * mesmo que o .env (já exposto) ainda diga o contrário.
     */
    private function lockProductionRuntime(): void
    {
        if (! $this->app->environment('production')) {
            return;
        }

        config([
            'app.debug' => false,
            'session.encrypt' => true,
            'session.secure' => true,
            'session.http_only' => true,
            'session.same_site' => 'lax',
        ]);
    }
}
