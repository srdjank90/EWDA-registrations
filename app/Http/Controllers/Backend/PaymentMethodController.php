<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\PaymentMethod;
use App\Services\ModuleManager;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Schema;
use Illuminate\View\View;

class PaymentMethodController extends Controller
{
    public function __construct(private readonly ModuleManager $moduleManager) {}

    /**
     * Display a listing of the resource.
     */
    public function index(): View
    {
        $this->ensureDefaultBankMethod();

        $paymentMethods = PaymentMethod::query()->orderBy('id')->get();
        return view('backend.payment-methods.index', compact('paymentMethods'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return redirect()->route('backend.paymentmethods.index');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        return redirect()->route('backend.paymentmethods.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id): View
    {
        $paymentMethod = PaymentMethod::findOrFail($id);
        $moduleSettingsRoute = null;

        if ($paymentMethod->module && $paymentMethod->module !== 'core' && Route::has('module.' . $paymentMethod->module . '.settings')) {
            $moduleSettingsRoute = route('module.' . $paymentMethod->module . '.settings');
        }

        return view('backend.payment-methods.edit', compact('paymentMethod', 'moduleSettingsRoute'));
    }

    public function moduleSettings(string $id): RedirectResponse
    {
        $paymentMethod = PaymentMethod::findOrFail($id);

        if (!$paymentMethod->module || $paymentMethod->module === 'core') {
            return redirect()->route('backend.paymentmethods.edit', $paymentMethod->id);
        }

        if (Route::has('module.' . $paymentMethod->module . '.settings')) {
            return redirect()->route('module.' . $paymentMethod->module . '.settings');
        }

        return redirect()
            ->route('backend.paymentmethods.edit', $paymentMethod->id)
            ->with('error', 'Settings route for this module is not available.');
    }

    public function legacyEditRedirect(string $id): RedirectResponse
    {
        return redirect()->route('backend.paymentmethods.edit', $id);
    }

    public function legacyEditSettingsRedirect(string $id): RedirectResponse
    {
        return redirect()->route('backend.paymentmethods.edit.settings', $id);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id): RedirectResponse
    {
        $paymentMethod = PaymentMethod::findOrFail($id);

        $data = $request->validate([
            'name' => 'required|string|max:255',
            'type' => 'required|in:bank-transfer,card-transfer',
            'info' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'mode' => 'required|in:live,testing',
        ]);

        $data['is_active'] = $request->has('is_active') ? 1 : 0;
        if (!Schema::hasColumn('payment_methods', 'is_active')) {
            unset($data['is_active']);
        }

        if (array_key_exists('is_active', $data) && (int) $data['is_active'] === 0 && !$this->canDeactivate($paymentMethod)) {
            return redirect()
                ->route('backend.paymentmethods.edit', $paymentMethod->id)
                ->with('error', 'Bank Payment (core) cannot be deactivated while it is the only active payment method.');
        }

        // Module-linked methods cannot be manually assigned to another module.
        if (!$paymentMethod->module || $paymentMethod->module === 'core') {
            $data['module'] = 'core';
        }

        $paymentMethod->update($data);

        return redirect()
            ->route('backend.paymentmethods.edit', $paymentMethod->id)
            ->with('success', 'Payment method updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        return redirect()->route('backend.paymentmethods.index');
    }

    public function settings(): RedirectResponse
    {
        $this->ensureDefaultBankMethod();

        $bankMethod = PaymentMethod::query()->where('type', 'bank-transfer')->firstOrFail();

        return redirect()->route('backend.paymentmethods.edit', $bankMethod->id);
    }

    public function activate(string $id): RedirectResponse
    {
        if (!Schema::hasColumn('payment_methods', 'is_active')) {
            return redirect()
                ->route('backend.paymentmethods.index')
                ->with('error', 'Run migrations first to manage payment method status.');
        }

        $paymentMethod = PaymentMethod::findOrFail($id);

        if ($paymentMethod->module && $paymentMethod->module !== 'core' && !$this->moduleManager->isActive($paymentMethod->module)) {
            return redirect()
                ->route('backend.paymentmethods.index')
                ->with('error', 'Activate module first to enable this payment method.');
        }

        $paymentMethod->update(['is_active' => true]);

        return redirect()
            ->route('backend.paymentmethods.index')
            ->with('success', 'Payment method activated.');
    }

    public function deactivate(string $id): RedirectResponse
    {
        if (!Schema::hasColumn('payment_methods', 'is_active')) {
            return redirect()
                ->route('backend.paymentmethods.index')
                ->with('error', 'Run migrations first to manage payment method status.');
        }

        $paymentMethod = PaymentMethod::findOrFail($id);

        if (!$this->canDeactivate($paymentMethod)) {
            return redirect()
                ->route('backend.paymentmethods.index')
                ->with('error', 'Bank Payment (core) cannot be deactivated while it is the only active payment method.');
        }

        $paymentMethod->update(['is_active' => false]);

        return redirect()
            ->route('backend.paymentmethods.index')
            ->with('success', 'Payment method deactivated.');
    }

    private function ensureDefaultBankMethod(): void
    {
        $hasTypeColumn = Schema::hasColumn('payment_methods', 'type');
        $hasModuleColumn = Schema::hasColumn('payment_methods', 'module');

        $lookup = $hasTypeColumn ? ['type' => 'bank-transfer'] : ['name' => 'Bank Payment'];
        if ($hasModuleColumn) {
            $lookup['module'] = 'core';
        }

        $createData = [
            'name' => 'Bank Payment',
            'info' => 'Payment via bank transfer',
            'description' => 'Bank transfer payment instructions.',
            'mode' => 'live',
        ];

        if (Schema::hasColumn('payment_methods', 'is_active')) {
            $createData['is_active'] = true;
        }

        if ($hasTypeColumn) {
            $createData['type'] = 'bank-transfer';
        }
        if ($hasModuleColumn) {
            $createData['module'] = 'core';
        }

        PaymentMethod::query()->firstOrCreate(
            $lookup,
            $createData
        );
    }

    private function canDeactivate(PaymentMethod $paymentMethod): bool
    {
        if (!Schema::hasColumn('payment_methods', 'is_active')) {
            return true;
        }

        $isCoreBank = $paymentMethod->module === 'core' && $paymentMethod->type === 'bank-transfer';
        if (!$isCoreBank) {
            return true;
        }

        $otherActivePaymentExists = PaymentMethod::query()
            ->where('id', '!=', $paymentMethod->id)
            ->where('is_active', true)
            ->exists();

        return $otherActivePaymentExists;
    }
}
