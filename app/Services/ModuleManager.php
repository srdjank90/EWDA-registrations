<?php

namespace App\Services;

use App\Models\Module;
use App\Models\PaymentMethod;
use Carbon\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\View;

class ModuleManager
{
    public function getModulesDirectory(): string
    {
        return base_path('modules');
    }

    public function discoverModules(): array
    {
        $modulesDir = $this->getModulesDirectory();
        if (!is_dir($modulesDir)) {
            return [];
        }

        $modules = [];
        foreach (glob($modulesDir . '/*', GLOB_ONLYDIR) ?: [] as $modulePath) {
            $folder = basename($modulePath);
            $manifestPath = $modulePath . '/module.json';
            if (!file_exists($manifestPath)) {
                continue;
            }

            $manifest = json_decode(file_get_contents($manifestPath), true);
            if (!is_array($manifest)) {
                continue;
            }

            $slug = $manifest['slug'] ?? strtolower($folder);
            $routes = $manifest['routes'] ?? ['routes/web.php'];
            if (!is_array($routes)) {
                $routes = ['routes/web.php'];
            }

            $modules[$slug] = [
                'slug' => $slug,
                'name' => $manifest['name'] ?? $folder,
                'description' => $manifest['description'] ?? null,
                'version' => $manifest['version'] ?? null,
                'logo' => $manifest['logo'] ?? null,
                'folder' => $folder,
                'path' => $modulePath,
                'views_path' => $modulePath . '/' . ($manifest['views'] ?? 'resources/views'),
                'migrations_path' => $modulePath . '/' . ($manifest['migrations'] ?? 'database/migrations'),
                'routes' => $routes,
            ];
        }

        return $modules;
    }

    public function registerViewNamespaces(): void
    {
        foreach ($this->discoverModules() as $module) {
            if (is_dir($module['views_path'])) {
                View::addNamespace($module['slug'], $module['views_path']);
            }
        }
    }

    public function syncFromFilesystem(): array
    {
        $discovered = $this->discoverModules();

        if (!$this->hasModulesTable()) {
            return $discovered;
        }

        $slugs = array_keys($discovered);
        $now = Carbon::now();
        foreach ($discovered as $slug => $module) {
            Module::updateOrCreate(
                ['slug' => $slug],
                [
                    'name' => $module['name'],
                    'description' => $module['description'],
                    'version' => $module['version'],
                    'logo' => $module['logo'],
                    'folder' => $module['folder'],
                    'last_seen_at' => $now,
                ]
            );
        }

        if (!empty($slugs)) {
            Module::query()->whereNotIn('slug', $slugs)->delete();
            if (Schema::hasTable('payment_methods') && Schema::hasColumn('payment_methods', 'module')) {
                $query = PaymentMethod::query()
                    ->where('module', '!=', 'core')
                    ->whereNotIn('module', $slugs);

                if (Schema::hasColumn('payment_methods', 'is_active')) {
                    $query->update(['is_active' => false]);
                }
            }
        } else {
            Module::query()->delete();
            if (Schema::hasTable('payment_methods') && Schema::hasColumn('payment_methods', 'module')) {
                $query = PaymentMethod::query()->where('module', '!=', 'core');
                if (Schema::hasColumn('payment_methods', 'is_active')) {
                    $query->update(['is_active' => false]);
                }
            }
        }

        return $discovered;
    }

    public function isActive(string $slug): bool
    {
        if (!$this->hasModulesTable()) {
            return false;
        }

        return Module::query()
            ->where('slug', $slug)
            ->where('is_active', true)
            ->exists();
    }

    public function getDatabaseModules()
    {
        if (!$this->hasModulesTable()) {
            return collect();
        }

        return Module::query()->orderBy('name')->get();
    }

    public function isDatabaseReady(): bool
    {
        return $this->hasModulesTable();
    }

    public function getModulesForUi(): Collection
    {
        $discovered = $this->discoverModules();

        if (!$this->hasModulesTable()) {
            return collect($discovered)
                ->map(fn(array $module) => (object) [
                    'slug' => $module['slug'],
                    'name' => $module['name'],
                    'description' => $module['description'],
                    'version' => $module['version'],
                    'logo' => $module['logo'],
                    'folder' => $module['folder'],
                    'is_active' => false,
                    'installed_at' => null,
                    'last_seen_at' => null,
                ])
                ->values();
        }

        $this->syncFromFilesystem();
        return $this->getDatabaseModules();
    }

    public function activate(string $slug): void
    {
        $discovered = $this->syncFromFilesystem();
        if (!isset($discovered[$slug]) || !$this->hasModulesTable()) {
            return;
        }

        $module = Module::query()->where('slug', $slug)->first();
        if (!$module) {
            return;
        }

        if (!$module->is_active) {
            $this->runMigrations($slug, $discovered);
        }

        $module->is_active = true;
        $module->installed_at = $module->installed_at ?? now();
        $module->save();

        $this->syncPaymentMethodForModule($slug, true);
    }

    public function deactivate(string $slug): void
    {
        if (!$this->hasModulesTable()) {
            return;
        }

        Module::query()
            ->where('slug', $slug)
            ->update(['is_active' => false]);

        $this->syncPaymentMethodForModule($slug, false);
    }

    public function registerActiveRoutes(): void
    {
        if (!$this->hasModulesTable()) {
            return;
        }

        $discovered = $this->discoverModules();
        $activeSlugs = Module::query()
            ->where('is_active', true)
            ->pluck('slug')
            ->all();

        foreach ($activeSlugs as $slug) {
            if (!isset($discovered[$slug])) {
                continue;
            }

            $module = $discovered[$slug];
            foreach ($module['routes'] as $routeFile) {
                $fullPath = $module['path'] . '/' . ltrim($routeFile, '/');
                if (file_exists($fullPath)) {
                    require $fullPath;
                }
            }
        }
    }

    private function runMigrations(string $slug, array $discovered): void
    {
        $module = $discovered[$slug] ?? null;
        if (!$module) {
            return;
        }

        $migrationsPath = $module['migrations_path'];
        if (!is_dir($migrationsPath)) {
            return;
        }

        $relativePath = str_replace(base_path() . DIRECTORY_SEPARATOR, '', $migrationsPath);
        $relativePath = str_replace(DIRECTORY_SEPARATOR, '/', $relativePath);

        $result = Artisan::call('migrate', [
            '--path' => $relativePath,
            '--force' => true,
        ]);

        if ($result !== 0) {
            throw new \RuntimeException('Module migrations failed for: ' . $slug);
        }
    }

    private function hasModulesTable(): bool
    {
        try {
            return Schema::hasTable('modules');
        } catch (\Throwable $e) {
            return false;
        }
    }

    private function syncPaymentMethodForModule(string $slug, bool $active): void
    {
        if ($slug !== 'payten-card-payment') {
            return;
        }

        if (!Schema::hasTable('payment_methods')) {
            return;
        }

        $hasModuleColumn = Schema::hasColumn('payment_methods', 'module');
        $hasIsActiveColumn = Schema::hasColumn('payment_methods', 'is_active');

        $lookup = $hasModuleColumn ? ['module' => $slug] : ['type' => 'card-transfer'];
        $paymentMethod = PaymentMethod::query()->firstOrNew($lookup);
        $paymentMethod->name = $paymentMethod->name ?: 'Payten Card Payment';
        $paymentMethod->type = 'card-transfer';
        $paymentMethod->info = $paymentMethod->info ?: 'Pay securely using credit/debit card.';
        $paymentMethod->description = $paymentMethod->description ?: 'Card payment via Payten gateway.';
        $paymentMethod->mode = $paymentMethod->mode ?: 'testing';
        if ($hasModuleColumn) {
            $paymentMethod->module = $slug;
        }
        if ($hasIsActiveColumn) {
            $paymentMethod->is_active = $active;
        }
        $paymentMethod->save();

        if ($active) {
            $this->ensurePaytenDefaultOptions();
        }
    }

    private function ensurePaytenDefaultOptions(): void
    {
        $defaults = [
            'payten_mode' => 'testing',
            'payten_testing_api_link' => 'https://entegrasyon.asseco-see.com.tr/msu/api/v2',
            'payten_testing_hpp_link' => 'https://entegrasyon.asseco-see.com.tr/chipcard/pay3d/',
            'payten_testing_merchant_name' => 'chipcardtest01',
            'payten_testing_merchant_username' => 'api.test@payten.com',
            'payten_testing_merchant_password' => 'Hephr=R4SKNycaLf',
            'payten_testing_return_url' => url('/registration/payment/card/process'),
            'payten_testing_language' => 'en',
            // Backward compatibility with existing chipcard_* fallback keys.
            'chipcard_api_link' => 'https://entegrasyon.asseco-see.com.tr/msu/api/v2',
            'chipcard_hpp_link' => 'https://entegrasyon.asseco-see.com.tr/chipcard/pay3d/',
            'chipcard_merchant_name' => 'chipcardtest01',
            'chipcard_merchant_username' => 'api.test@payten.com',
            'chipcard_merchant_password' => 'Hephr=R4SKNycaLf',
            'chipcard_return_url' => url('/registration/payment/card/process'),
            'chipcard_language' => 'en',
        ];

        foreach ($defaults as $key => $value) {
            $current = get_option($key, null);
            if ($current === null || $current === '') {
                update_option($key, $value);
            }
        }
    }
}
