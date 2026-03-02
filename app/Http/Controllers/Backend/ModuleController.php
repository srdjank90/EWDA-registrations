<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Services\ModuleManager;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ModuleController extends Controller
{
    public function __construct(private readonly ModuleManager $moduleManager) {}

    public function index(): View
    {
        abort_unless(Auth::user()?->hasPermission('manage-modules'), 403);

        $modules = $this->moduleManager->getModulesForUi();
        $databaseReady = $this->moduleManager->isDatabaseReady();

        return view('backend.modules.index', compact('modules', 'databaseReady'));
    }

    public function activate(string $slug): RedirectResponse
    {
        abort_unless(Auth::user()?->hasPermission('manage-modules'), 403);
        if (!$this->moduleManager->isDatabaseReady()) {
            return redirect()
                ->route('backend.modules.index')
                ->with('error', 'Run migrations first to enable module activation.');
        }

        try {
            $this->moduleManager->activate($slug);
        } catch (\Throwable $e) {
            return redirect()
                ->route('backend.modules.index')
                ->with('error', 'Module activation failed. Check logs and module migrations.');
        }

        return redirect()
            ->route('backend.modules.index')
            ->with('success', 'Module activated successfully.');
    }

    public function deactivate(string $slug): RedirectResponse
    {
        abort_unless(Auth::user()?->hasPermission('manage-modules'), 403);
        if (!$this->moduleManager->isDatabaseReady()) {
            return redirect()
                ->route('backend.modules.index')
                ->with('error', 'Run migrations first to manage module state.');
        }

        $this->moduleManager->deactivate($slug);

        return redirect()
            ->route('backend.modules.index')
            ->with('success', 'Module deactivated successfully.');
    }
}
