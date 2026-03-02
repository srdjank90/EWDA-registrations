<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Modules\PaytenCardPayment\PaytenCardPaymentService;
use App\Services\ModuleManager;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class PaytenCardPaymentModuleSettingsController extends Controller
{
    public function __construct(private readonly ModuleManager $moduleManager) {}

    public function index(): View
    {
        abort_unless(Auth::user()?->hasPermission('manage-modules'), 403);
        abort_unless($this->moduleManager->isActive('payten-card-payment'), 404);

        return view('payten-card-payment::backend.settings', [
            'paytenMode' => get_option('payten_mode', 'testing'),
            'live' => [
                'api_link' => get_option('payten_live_api_link', get_option('chipcard_api_link', '')),
                'hpp_link' => get_option('payten_live_hpp_link', get_option('chipcard_hpp_link', '')),
                'merchant_username' => get_option('payten_live_merchant_username', get_option('chipcard_merchant_username', '')),
                'merchant_password' => get_option('payten_live_merchant_password', get_option('chipcard_merchant_password', '')),
                'merchant_name' => get_option('payten_live_merchant_name', get_option('chipcard_merchant_name', '')),
                'return_url' => get_option('payten_live_return_url', get_option('chipcard_return_url', route('registration.payment.card.process.post'))),
                'language' => get_option('payten_live_language', get_option('chipcard_language', 'en')),
            ],
            'testing' => [
                'api_link' => get_option('payten_testing_api_link', ''),
                'hpp_link' => get_option('payten_testing_hpp_link', ''),
                'merchant_username' => get_option('payten_testing_merchant_username', ''),
                'merchant_password' => get_option('payten_testing_merchant_password', ''),
                'merchant_name' => get_option('payten_testing_merchant_name', ''),
                'return_url' => get_option('payten_testing_return_url', route('registration.payment.card.process.post')),
                'language' => get_option('payten_testing_language', 'en'),
            ],
        ]);
    }

    public function save(): RedirectResponse
    {
        abort_unless(Auth::user()?->hasPermission('manage-modules'), 403);
        abort_unless($this->moduleManager->isActive('payten-card-payment'), 404);

        $section = request('section', 'main');
        $redirectTab = 'main';

        if ($section === 'main') {
            $data = request()->validate([
                'payten_mode' => 'required|in:live,testing',
            ]);
            update_option('payten_mode', $data['payten_mode']);
            $redirectTab = 'main';
        } elseif ($section === 'live') {
            $data = request()->validate([
                'payten_live_api_link' => 'required|string|max:500',
                'payten_live_hpp_link' => 'required|string|max:500',
                'payten_live_merchant_username' => 'required|string|max:255',
                'payten_live_merchant_password' => 'required|string|max:255',
                'payten_live_merchant_name' => 'required|string|max:255',
                'payten_live_return_url' => 'required|string|max:500',
                'payten_live_language' => 'nullable|in:en,sr',
            ]);

            foreach ($data as $key => $value) {
                update_option($key, $value);
            }
            $redirectTab = 'live';
        } elseif ($section === 'testing') {
            $data = request()->validate([
                'payten_testing_api_link' => 'required|string|max:500',
                'payten_testing_hpp_link' => 'required|string|max:500',
                'payten_testing_merchant_username' => 'required|string|max:255',
                'payten_testing_merchant_password' => 'required|string|max:255',
                'payten_testing_merchant_name' => 'required|string|max:255',
                'payten_testing_return_url' => 'required|string|max:500',
                'payten_testing_language' => 'nullable|in:en,sr',
            ]);

            foreach ($data as $key => $value) {
                update_option($key, $value);
            }
            $redirectTab = 'testing';
        }

        return redirect()
            ->route('module.payten-card-payment.settings', ['tab' => $redirectTab])
            ->with('success', 'Payten card payment settings saved.');
    }

    public function startTestCheckout(PaytenCardPaymentService $paytenCardPaymentService): RedirectResponse
    {
        abort_unless(Auth::user()?->hasPermission('manage-modules'), 403);
        abort_unless($this->moduleManager->isActive('payten-card-payment'), 404);

        try {
            $checkoutUrl = $paytenCardPaymentService->createTestPaymentSessionUrl();
        } catch (\Throwable $e) {
            return redirect()
                ->route('module.payten-card-payment.settings', ['tab' => 'testing'])
                ->with('error', 'Unable to start test payment checkout.');
        }

        return redirect()->away($checkoutUrl);
    }
}
