<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\File;
use Illuminate\Validation\Rule;
use Throwable;

class SettingsController extends Controller
{
    public function index()
    {
        $settingsArray = [
            'app_name',
            'app_full_name',
            'app_location',
            'app_return_url',
            'app_logo',
            'event_date',
            'homepage_heading',
            'main_currency',
            'eur_exchange',
            'price_rsd_sign',
            'price_eur_sign',
            'registration_key_prefix',
            'mail_runtime_mode',
            'mail_test_mailer',
            'mail_test_host',
            'mail_test_port',
            'mail_test_encryption',
            'mail_test_username',
            'mail_test_password',
            'mail_test_from_address',
            'mail_test_from_name',
            'mail_live_mailer',
            'mail_live_host',
            'mail_live_port',
            'mail_live_encryption',
            'mail_live_username',
            'mail_live_password',
            'mail_live_from_address',
            'mail_live_from_name',
        ];
        $settings = array_combine($settingsArray, array_map('get_option', $settingsArray));

        $settings['mail_runtime_mode'] = $settings['mail_runtime_mode'] ?: 'live';
        $settings['mail_live_mailer'] = $settings['mail_live_mailer'] ?: env('MAIL_MAILER', 'log');
        $settings['mail_live_host'] = $settings['mail_live_host'] ?: env('MAIL_HOST', '127.0.0.1');
        $settings['mail_live_port'] = $settings['mail_live_port'] ?: env('MAIL_PORT', 2525);
        $settings['mail_live_encryption'] = $settings['mail_live_encryption'] ?: env('MAIL_ENCRYPTION', 'tls');
        $settings['mail_live_username'] = $settings['mail_live_username'] ?: env('MAIL_USERNAME', '');
        $settings['mail_live_password'] = $settings['mail_live_password'] ?: env('MAIL_PASSWORD', '');
        $settings['mail_live_from_address'] = $settings['mail_live_from_address'] ?: env('MAIL_FROM_ADDRESS', 'hello@example.com');
        $settings['mail_live_from_name'] = $settings['mail_live_from_name'] ?: env('MAIL_FROM_NAME', 'Example');

        $settings['mail_test_mailer'] = $settings['mail_test_mailer'] ?: env('MAIL_MAILER', 'smtp');
        $settings['mail_test_host'] = $settings['mail_test_host'] ?: env('MAIL_HOST', '127.0.0.1');
        $settings['mail_test_port'] = $settings['mail_test_port'] ?: env('MAIL_PORT', 2525);
        $settings['mail_test_encryption'] = $settings['mail_test_encryption'] ?: env('MAIL_ENCRYPTION', 'tls');
        $settings['mail_test_username'] = $settings['mail_test_username'] ?: env('MAIL_USERNAME', '');
        $settings['mail_test_password'] = $settings['mail_test_password'] ?: env('MAIL_PASSWORD', '');
        $settings['mail_test_from_address'] = $settings['mail_test_from_address'] ?: env('MAIL_FROM_ADDRESS', 'hello@example.com');
        $settings['mail_test_from_name'] = $settings['mail_test_from_name'] ?: env('MAIL_FROM_NAME', 'Example');

        return view('backend.settings.index', compact('settings'));
    }

    public function save(Request $request)
    {
        $request->validate([
            'mail_runtime_mode' => ['nullable', Rule::in(['test', 'live'])],
            'mail_test_mailer' => ['nullable', Rule::in(['smtp', 'sendmail', 'log', 'array'])],
            'mail_live_mailer' => ['nullable', Rule::in(['smtp', 'sendmail', 'log', 'array'])],
            'mail_test_port' => ['nullable', 'integer', 'between:1,65535'],
            'mail_live_port' => ['nullable', 'integer', 'between:1,65535'],
            'mail_test_from_address' => ['nullable', 'email'],
            'mail_live_from_address' => ['nullable', 'email'],
        ]);

        if ($request->hasFile('app_logo')) {
            $request->validate([
                'app_logo' => 'image|mimes:jpg,jpeg,png,webp,svg|max:2048',
            ]);

            $file = $request->file('app_logo');
            $extension = $file->getClientOriginalExtension();
            $fileName = 'app_logo_' . time() . '.' . $extension;

            $uploadDir = public_path('uploads/settings');
            if (!File::exists($uploadDir)) {
                File::makeDirectory($uploadDir, 0755, true);
            }

            $file->move($uploadDir, $fileName);
            update_option('app_logo', '/uploads/settings/' . $fileName);
        }

        foreach ($request->except(['_token', 'app_logo']) as $key => $value) {
            update_option($key, $value);
        }

        return redirect()->back()->with('success', 'Changes saved successfully.');
    }

    public function executeArtisan(Request $request): JsonResponse
    {
        $user = auth('backend')->user() ?: auth()->user();
        if (!$user || !$user->hasRole('developer')) {
            abort(403, 'Unauthorized.');
        }

        $validated = $request->validate([
            'command' => 'required|string|max:1000',
        ]);

        $command = trim((string) $validated['command']);
        $command = preg_replace('/^php\s+artisan\s+/i', '', $command) ?? $command;
        $command = preg_replace('/^artisan\s+/i', '', $command) ?? $command;
        $command = trim($command);

        if ($command === '') {
            return response()->json([
                'success' => false,
                'message' => 'Command is empty.',
            ], 422);
        }

        if (preg_match('/[;&|`$><]/', $command)) {
            return response()->json([
                'success' => false,
                'message' => 'Only Artisan command syntax is allowed.',
            ], 422);
        }

        try {
            $exitCode = Artisan::call($command);
            $output = Artisan::output();

            return response()->json([
                'success' => $exitCode === 0,
                'exit_code' => $exitCode,
                'command' => $command,
                'output' => $output,
            ]);
        } catch (Throwable $e) {
            return response()->json([
                'success' => false,
                'exit_code' => 1,
                'command' => $command,
                'output' => $e->getMessage(),
            ], 500);
        }
    }
}
