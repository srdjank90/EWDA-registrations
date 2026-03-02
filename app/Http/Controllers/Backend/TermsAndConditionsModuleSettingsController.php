<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Services\ModuleManager;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class TermsAndConditionsModuleSettingsController extends Controller
{
    public function __construct(private readonly ModuleManager $moduleManager) {}

    public function index(): View
    {
        abort_unless(Auth::user()?->hasPermission('manage-modules'), 403);
        abort_unless($this->moduleManager->isActive('terms-and-conditions'), 404);

        return view('terms-and-conditions::backend.settings', [
            'termsAndConditionsContent' => (string) get_option('terms_and_conditions_content', ''),
        ]);
    }

    public function save(): RedirectResponse
    {
        abort_unless(Auth::user()?->hasPermission('manage-modules'), 403);
        abort_unless($this->moduleManager->isActive('terms-and-conditions'), 404);

        $data = request()->validate([
            'terms_and_conditions_content' => 'nullable|string',
        ]);

        update_option('terms_and_conditions_content', $data['terms_and_conditions_content'] ?? '');

        return redirect()
            ->route('module.terms-and-conditions.settings')
            ->with('success', 'Terms and conditions settings saved.');
    }
}
