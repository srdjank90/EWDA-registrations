<?php

namespace App\Providers;

use App\Services\ModuleManager;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\ServiceProvider;
use Throwable;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void {}

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        require_once app_path('Helpers/registration.php');
        require_once app_path('Helpers/modules.php');

        $this->applyRuntimeMailSettings();

        # Change public/ to public_html/
        $this->app->bind('path.public', function () {
            return realpath(base_path() . '/public_html');
        });

        app(ModuleManager::class)->registerViewNamespaces();
    }

    private function applyRuntimeMailSettings(): void
    {
        try {
            if (!Schema::hasTable('options')) {
                return;
            }

            $mode = (string) get_option('mail_runtime_mode', 'live');
            $mode = $mode === 'test' ? 'test' : 'live';
            $prefix = $mode === 'test' ? 'mail_test_' : 'mail_live_';

            $defaultMailer = get_option($prefix . 'mailer', null);
            if ($defaultMailer !== null && $defaultMailer !== '') {
                config(['mail.default' => $defaultMailer]);
            }

            $smtpHost = get_option($prefix . 'host', null);
            $smtpPort = get_option($prefix . 'port', null);
            $smtpEncryption = get_option($prefix . 'encryption', null);
            $smtpUsername = get_option($prefix . 'username', null);
            $smtpPassword = get_option($prefix . 'password', null);
            if (is_string($smtpEncryption)) {
                $normalizedEncryption = strtolower(trim($smtpEncryption));
                if (in_array($normalizedEncryption, ['none', 'null', 'no'], true)) {
                    $smtpEncryption = null;
                }
            }

            if ($smtpHost !== null && $smtpHost !== '') {
                config(['mail.mailers.smtp.host' => $smtpHost]);
            }
            if ($smtpPort !== null && $smtpPort !== '') {
                config(['mail.mailers.smtp.port' => (int) $smtpPort]);
            }
            if ($smtpEncryption === null) {
                config(['mail.mailers.smtp.encryption' => null]);
            } elseif ($smtpEncryption !== '') {
                config(['mail.mailers.smtp.encryption' => $smtpEncryption]);
            }
            if ($smtpUsername !== null && $smtpUsername !== '') {
                config(['mail.mailers.smtp.username' => $smtpUsername]);
            }
            if ($smtpPassword !== null && $smtpPassword !== '') {
                config(['mail.mailers.smtp.password' => $smtpPassword]);
            }

            $fromAddress = get_option($prefix . 'from_address', null);
            $fromName = get_option($prefix . 'from_name', null);

            if ($fromAddress !== null && $fromAddress !== '') {
                config(['mail.from.address' => $fromAddress]);
            }
            if ($fromName !== null && $fromName !== '') {
                config(['mail.from.name' => $fromName]);
            }
        } catch (Throwable $e) {
            Log::warning('Runtime mail settings were not applied.', [
                'message' => $e->getMessage(),
            ]);
        }
    }
}
