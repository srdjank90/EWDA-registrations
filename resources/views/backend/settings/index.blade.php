@extends('backend.layout.layout')

@section('page')
    <div class="container-fluid page-container">
        @php
            $backendUser = auth('backend')->user() ?: auth()->user();
            $isDeveloper = $backendUser && $backendUser->hasRole('developer');
        @endphp
        <form action="{{ route('backend.settings.save') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="page-header">
                <div>
                    <div class="page-title">Main Settings
                        <span class="count">settings</span>
                    </div>
                    <p class="page-desc">Here you can manage main settings of your portal</p>
                </div>
                <div>

                </div>
            </div>

            <ul class="nav nav-tabs" id="mainSettingsTab" role="tablist">
                <li class="nav-item" role="presentation">
                    <button class="nav-link active" id="main-tab" data-bs-toggle="tab" data-bs-target="#main"
                        type="button" role="tab" aria-controls="main" aria-selected="true">Main</button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="homepage-tab" data-bs-toggle="tab" data-bs-target="#homepage"
                        type="button" role="tab" aria-controls="homepage" aria-selected="false">Homepage</button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="currency-tab" data-bs-toggle="tab" data-bs-target="#currency"
                        type="button" role="tab" aria-controls="currency" aria-selected="false">Currency</button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="email-tab" data-bs-toggle="tab" data-bs-target="#email"
                        type="button" role="tab" aria-controls="email" aria-selected="false">Email</button>
                </li>
                @if ($isDeveloper)
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="dev-tab" data-bs-toggle="tab" data-bs-target="#dev"
                            type="button" role="tab" aria-controls="dev" aria-selected="false">Dev</button>
                    </li>
                @endif
            </ul>

            <div class="tab-content" id="mainSettingsTabContent">
                <div class="tab-pane fade show active" id="main" role="tabpanel" aria-labelledby="main-tab">
                    <div class="content-box">
                        <div class="row">
                            <div class="col-12 col-md-6">
                                <div class="form-group">
                                    <label class="form-label" for="">Event Name</label>
                                    <input type="text" class="form-control" name="app_name" value="{{ $settings['app_name'] }}">
                                </div>
                                <div class="form-group">
                                    <label class="form-label" for="">Event Key Prefix</label>
                                    <input type="text" class="form-control" name="registration_key_prefix"
                                        value="{{ $settings['registration_key_prefix'] }}">
                                </div>
                                <div class="form-group">
                                    <label class="form-label" for="">Event Full Name</label>
                                    <textarea class="form-control" name="app_full_name" rows="3">{{ $settings['app_full_name'] }}</textarea>
                                </div>
                                <div class="form-group">
                                    <label class="form-label" for="">Event Location</label>
                                    <textarea class="form-control" name="app_location" rows="3">{{ $settings['app_location'] }}</textarea>
                                </div>
                                <div class="form-group">
                                    <label class="form-label" for="">Event Date</label>
                                    <input type="date" class="form-control" name="event_date"
                                        value="{{ $settings['event_date'] }}">
                                </div>
                            </div>

                            <div class="col-12 col-md-6">
                                <div class="form-group">
                                    <label class="form-label" for="">Event return URL</label>
                                    <input type="text" class="form-control" name="app_return_url"
                                        value="{{ $settings['app_return_url'] }}">
                                </div>
                                <div class="form-group mt-3">
                                    <label class="form-label" for="app_logo">Event Logo</label>
                                    <input type="file" class="form-control" id="app_logo" name="app_logo"
                                        accept=".jpg,.jpeg,.png,.webp,.svg">
                                    <small class="text-muted">Recommended transparent PNG/SVG, max 2MB.</small>
                                </div>
                                <div class="card mt-3" style="max-width: 360px;">
                                    <div class="card-body">
                                        <div class="text-muted mb-2">Logo Preview</div>
                                        @php
                                            $logo = $settings['app_logo'] ?? '';
                                        @endphp
                                        <img id="appLogoPreview" src="{{ $logo ?: '/assets/images/all-logo.png' }}"
                                            alt="App logo preview"
                                            style="max-height: 120px; max-width: 100%; object-fit: contain;">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="tab-pane fade" id="homepage" role="tabpanel" aria-labelledby="homepage-tab">
                    <div class="content-box">
                        <div class="row">
                            <div class="col-12 col-md-10">
                                <div class="form-group">
                                    <label class="form-label" for="homepage_heading">Homepage Heading</label>
                                    <x-tinymce name="homepage_heading" :value="$settings['homepage_heading'] ?? ''" :config="[
                                        'plugins' => 'link fontsize code',
                                        'toolbar' => 'fontsize | bold italic underline | link | code',
                                        'height' => 180,
                                        'menubar' => false,
                                        'statusbar' => false,
                                        'content_style' => 'body { font-size: 14px; } p { line-height: 1.35; margin: 0 0 8px; }',
                                    ]" />
                                    <small class="text-muted">This content is displayed below ONLINE REGISTRATION FORM on frontend.</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="tab-pane fade" id="currency" role="tabpanel" aria-labelledby="currency-tab">
                    <div class="content-box">
                        <div class="row">
                            <div class="col-12 col-md-6">
                                <div class="form-group">
                                    <label class="form-label" for="">Main Currency</label>
                                    <input type="text" class="form-control" name="main_currency"
                                        value="{{ $settings['main_currency'] }}">
                                </div>
                                <div class="form-group">
                                    <label class="form-label" for="">EUR exchange rate</label>
                                    <input type="text" class="form-control" name="eur_exchange"
                                        value="{{ $settings['eur_exchange'] }}">
                                </div>
                                <div class="form-group">
                                    <label class="form-label" for="">Sign for RSD</label>
                                    <input type="text" class="form-control" name="price_rsd_sign"
                                        value="{{ $settings['price_rsd_sign'] }}">
                                </div>
                                <div class="form-group">
                                    <label class="form-label" for="">Sign for EUR</label>
                                    <input type="text" class="form-control" name="price_eur_sign"
                                        value="{{ $settings['price_eur_sign'] }}">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="tab-pane fade" id="email" role="tabpanel" aria-labelledby="email-tab">
                    <div class="content-box">
                        @php($activeMailMode = ($settings['mail_runtime_mode'] ?? 'live') === 'test' ? 'test' : 'live')
                        <input type="hidden" id="mail_runtime_mode" name="mail_runtime_mode" value="{{ $activeMailMode }}">

                        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-2 mb-2">
                            <label class="form-label mb-0">Active Email Mode</label>
                            <div class="btn-group email-mode-switch" role="group" aria-label="Email mode switch">
                                <button type="button" class="btn btn-sm btn-outline-secondary email-mode-btn"
                                    id="mail_mode_btn_test" data-mail-mode="test">Testing</button>
                                <button type="button" class="btn btn-sm btn-outline-secondary email-mode-btn"
                                    id="mail_mode_btn_live" data-mail-mode="live">Live</button>
                            </div>
                        </div>
                        <small class="text-muted d-block mb-3">Application will use selected mode config first, and fallback to .env when fields are empty.</small>

                        <div id="mail_panel_test" class="email-mode-panel email-mode-panel-test">
                            <div class="d-flex align-items-center justify-content-between mb-2">
                                <h6 class="mb-0">Testing Settings</h6>
                                <span class="badge text-bg-warning">Mailtrap / Sandbox</span>
                            </div>
                            <div class="row g-2">
                                <div class="col-12 col-lg-4">
                                    <label class="form-label mb-1" for="mail_test_mailer">Provider / Mailer</label>
                                    <select class="form-select form-select-sm" id="mail_test_mailer" name="mail_test_mailer">
                                        <option value="smtp" {{ ($settings['mail_test_mailer'] ?? 'smtp') === 'smtp' ? 'selected' : '' }}>SMTP (Mailtrap, SendGrid SMTP...)</option>
                                        <option value="log" {{ ($settings['mail_test_mailer'] ?? '') === 'log' ? 'selected' : '' }}>Log</option>
                                        <option value="sendmail" {{ ($settings['mail_test_mailer'] ?? '') === 'sendmail' ? 'selected' : '' }}>Sendmail</option>
                                        <option value="array" {{ ($settings['mail_test_mailer'] ?? '') === 'array' ? 'selected' : '' }}>Array (local testing)</option>
                                    </select>
                                </div>
                                <div class="col-12 col-lg-5">
                                    <label class="form-label mb-1" for="mail_test_host">SMTP Host</label>
                                    <input type="text" class="form-control form-control-sm" id="mail_test_host" name="mail_test_host"
                                        value="{{ $settings['mail_test_host'] ?? '' }}" placeholder="sandbox.smtp.mailtrap.io">
                                </div>
                                <div class="col-12 col-lg-3">
                                    <label class="form-label mb-1" for="mail_test_port">Port</label>
                                    <input type="number" class="form-control form-control-sm" id="mail_test_port" name="mail_test_port"
                                        value="{{ $settings['mail_test_port'] ?? '' }}" placeholder="2525">
                                </div>
                                <div class="col-12 col-lg-4">
                                    <label class="form-label mb-1" for="mail_test_encryption">Encryption</label>
                                    <input type="text" class="form-control form-control-sm" id="mail_test_encryption" name="mail_test_encryption"
                                        value="{{ $settings['mail_test_encryption'] ?? '' }}" placeholder="tls / ssl / null">
                                </div>
                                <div class="col-12 col-lg-4">
                                    <label class="form-label mb-1" for="mail_test_username">Username</label>
                                    <input type="text" class="form-control form-control-sm" id="mail_test_username" name="mail_test_username"
                                        value="{{ $settings['mail_test_username'] ?? '' }}">
                                </div>
                                <div class="col-12 col-lg-4">
                                    <label class="form-label mb-1" for="mail_test_password">Password</label>
                                    <input type="text" class="form-control form-control-sm" id="mail_test_password" name="mail_test_password"
                                        value="{{ $settings['mail_test_password'] ?? '' }}">
                                </div>
                                <div class="col-12 col-lg-6">
                                    <label class="form-label mb-1" for="mail_test_from_address">From Address</label>
                                    <input type="email" class="form-control form-control-sm" id="mail_test_from_address" name="mail_test_from_address"
                                        value="{{ $settings['mail_test_from_address'] ?? '' }}">
                                </div>
                                <div class="col-12 col-lg-6">
                                    <label class="form-label mb-1" for="mail_test_from_name">From Name</label>
                                    <input type="text" class="form-control form-control-sm" id="mail_test_from_name" name="mail_test_from_name"
                                        value="{{ $settings['mail_test_from_name'] ?? '' }}">
                                </div>
                            </div>
                        </div>

                        <div id="mail_panel_live" class="email-mode-panel email-mode-panel-live">
                            <div class="d-flex align-items-center justify-content-between mb-2">
                                <h6 class="mb-0">Live Settings</h6>
                                <span class="badge text-bg-success">Production</span>
                            </div>
                            <div class="row g-2">
                                <div class="col-12 col-lg-4">
                                    <label class="form-label mb-1" for="mail_live_mailer">Provider / Mailer</label>
                                    <select class="form-select form-select-sm" id="mail_live_mailer" name="mail_live_mailer">
                                        <option value="smtp" {{ ($settings['mail_live_mailer'] ?? 'smtp') === 'smtp' ? 'selected' : '' }}>SMTP</option>
                                        <option value="log" {{ ($settings['mail_live_mailer'] ?? '') === 'log' ? 'selected' : '' }}>Log</option>
                                        <option value="sendmail" {{ ($settings['mail_live_mailer'] ?? '') === 'sendmail' ? 'selected' : '' }}>Sendmail</option>
                                        <option value="array" {{ ($settings['mail_live_mailer'] ?? '') === 'array' ? 'selected' : '' }}>Array</option>
                                    </select>
                                </div>
                                <div class="col-12 col-lg-5">
                                    <label class="form-label mb-1" for="mail_live_host">SMTP Host</label>
                                    <input type="text" class="form-control form-control-sm" id="mail_live_host" name="mail_live_host"
                                        value="{{ $settings['mail_live_host'] ?? '' }}">
                                </div>
                                <div class="col-12 col-lg-3">
                                    <label class="form-label mb-1" for="mail_live_port">Port</label>
                                    <input type="number" class="form-control form-control-sm" id="mail_live_port" name="mail_live_port"
                                        value="{{ $settings['mail_live_port'] ?? '' }}">
                                </div>
                                <div class="col-12 col-lg-4">
                                    <label class="form-label mb-1" for="mail_live_encryption">Encryption</label>
                                    <input type="text" class="form-control form-control-sm" id="mail_live_encryption" name="mail_live_encryption"
                                        value="{{ $settings['mail_live_encryption'] ?? '' }}">
                                </div>
                                <div class="col-12 col-lg-4">
                                    <label class="form-label mb-1" for="mail_live_username">Username</label>
                                    <input type="text" class="form-control form-control-sm" id="mail_live_username" name="mail_live_username"
                                        value="{{ $settings['mail_live_username'] ?? '' }}">
                                </div>
                                <div class="col-12 col-lg-4">
                                    <label class="form-label mb-1" for="mail_live_password">Password</label>
                                    <input type="text" class="form-control form-control-sm" id="mail_live_password" name="mail_live_password"
                                        value="{{ $settings['mail_live_password'] ?? '' }}">
                                </div>
                                <div class="col-12 col-lg-6">
                                    <label class="form-label mb-1" for="mail_live_from_address">From Address</label>
                                    <input type="email" class="form-control form-control-sm" id="mail_live_from_address" name="mail_live_from_address"
                                        value="{{ $settings['mail_live_from_address'] ?? '' }}">
                                </div>
                                <div class="col-12 col-lg-6">
                                    <label class="form-label mb-1" for="mail_live_from_name">From Name</label>
                                    <input type="text" class="form-control form-control-sm" id="mail_live_from_name" name="mail_live_from_name"
                                        value="{{ $settings['mail_live_from_name'] ?? '' }}">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                @if ($isDeveloper)
                    <div class="tab-pane fade" id="dev" role="tabpanel" aria-labelledby="dev-tab">
                        <div class="content-box">
                            <div class="row">
                                <div class="col-12">
                                    <div class="form-group">
                                        <label class="form-label" for="dev_artisan_command">Artisan Command</label>
                                        <small class="text-muted d-block mb-2">Run Laravel Artisan commands directly from this tab (developer role only).</small>
                                        <div class="input-group">
                                            <span class="input-group-text">php artisan</span>
                                            <input type="text" class="form-control" id="dev_artisan_command"
                                                placeholder="cache:clear">
                                            <button type="button" class="btn btn-primary" id="dev_artisan_run_btn">
                                                <i class="fa-solid fa-terminal"></i> Run
                                            </button>
                                        </div>
                                    </div>
                                    <div class="form-group mt-3 mb-0">
                                        <label class="form-label" for="dev_artisan_output">Output</label>
                                        <pre id="dev_artisan_output"
                                            style="min-height: 260px; max-height: 460px; overflow:auto; background:#111827; color:#e5e7eb; border-radius:8px; padding:14px; margin:0;"></pre>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                @endif
            </div>

            <button type="submit" class="btn btn-default float-end"><i class="fa-regular fa-floppy-disk"></i> Save
                Changes</button>
        </form>
    </div>

    <style>
        .email-mode-switch .email-mode-btn {
            min-width: 110px;
        }

        .email-mode-switch .email-mode-btn.is-active {
            color: #fff;
            border-color: transparent;
        }

        .email-mode-switch .email-mode-btn[data-mail-mode="test"].is-active {
            background: #f59f00;
        }

        .email-mode-switch .email-mode-btn[data-mail-mode="live"].is-active {
            background: #198754;
        }

        .email-mode-panel {
            border: 1px solid #e7e7e7;
            border-radius: .5rem;
            padding: .8rem;
        }

        .email-mode-panel-test {
            background: linear-gradient(180deg, #fff5e8 0%, #ffffff 100%);
            border-color: #ffd8a8;
        }

        .email-mode-panel-live {
            background: linear-gradient(180deg, #f5fff8 0%, #ffffff 100%);
            border-color: #ccead8;
        }
    </style>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const tabElements = document.querySelectorAll('button[data-bs-toggle="tab"]');

            tabElements.forEach(tab => {
                tab.addEventListener('shown.bs.tab', function(event) {
                    const targetId = event.target.getAttribute('data-bs-target').substring(1);
                    const newUrl = `${window.location.pathname}?tab=${targetId}`;
                    history.pushState(null, '', newUrl);
                });
            });

            const urlParams = new URLSearchParams(window.location.search);
            const activeTabId = urlParams.get('tab');
            if (activeTabId && window.bootstrap) {
                const targetTab = document.querySelector(`button[data-bs-target="#${activeTabId}"]`);
                if (targetTab) {
                    new bootstrap.Tab(targetTab).show();
                }
            }

            const logoInput = document.getElementById('app_logo');
            const logoPreview = document.getElementById('appLogoPreview');
            if (logoInput && logoPreview) {
                logoInput.addEventListener('change', function(e) {
                    const file = e.target.files && e.target.files[0];
                    if (!file) return;
                    const previewUrl = URL.createObjectURL(file);
                    logoPreview.src = previewUrl;
                    logoPreview.onload = function() {
                        URL.revokeObjectURL(previewUrl);
                    };
                });
            }

            const devCommandInput = document.getElementById('dev_artisan_command');
            const devRunBtn = document.getElementById('dev_artisan_run_btn');
            const devOutput = document.getElementById('dev_artisan_output');
            const mailModeInput = document.getElementById('mail_runtime_mode');
            const mailModeButtons = document.querySelectorAll('.email-mode-btn[data-mail-mode]');
            const mailPanelTest = document.getElementById('mail_panel_test');
            const mailPanelLive = document.getElementById('mail_panel_live');

            const setMailMode = (mode) => {
                const normalizedMode = mode === 'test' ? 'test' : 'live';

                if (mailModeInput) {
                    mailModeInput.value = normalizedMode;
                }

                mailModeButtons.forEach((button) => {
                    const isActive = button.dataset.mailMode === normalizedMode;
                    button.classList.toggle('is-active', isActive);
                });

                if (mailPanelTest && mailPanelLive) {
                    mailPanelTest.classList.toggle('d-none', normalizedMode !== 'test');
                    mailPanelLive.classList.toggle('d-none', normalizedMode !== 'live');
                }
            };

            setMailMode(mailModeInput ? mailModeInput.value : 'live');
            mailModeButtons.forEach((button) => {
                button.addEventListener('click', () => setMailMode(button.dataset.mailMode));
            });

            if (devCommandInput && devRunBtn && devOutput) {
                const runCommand = async () => {
                    const command = (devCommandInput.value || '').trim();
                    if (!command) {
                        devOutput.textContent = 'Please enter an Artisan command.';
                        return;
                    }

                    devRunBtn.disabled = true;
                    devOutput.textContent = `> php artisan ${command}\n\nRunning...`;

                    try {
                        const response = await fetch('{{ route('backend.settings.dev.artisan') }}', {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'Accept': 'application/json',
                                'X-CSRF-TOKEN': '{{ csrf_token() }}'
                            },
                            body: JSON.stringify({
                                command
                            })
                        });

                        const data = await response.json();
                        const commandLine = `> php artisan ${data.command || command}`;
                        const outputText = (data.output || '').trim();
                        const exitLine = `\n\nExit code: ${typeof data.exit_code === 'number' ? data.exit_code : response.status}`;
                        devOutput.textContent = `${commandLine}\n\n${outputText || '[no output]'}${exitLine}`;
                    } catch (error) {
                        devOutput.textContent = `> php artisan ${command}\n\nRequest failed: ${error.message}`;
                    } finally {
                        devRunBtn.disabled = false;
                    }
                };

                devRunBtn.addEventListener('click', runCommand);
                devCommandInput.addEventListener('keydown', function(e) {
                    if (e.key === 'Enter') {
                        e.preventDefault();
                        runCommand();
                    }
                });
            }
        });
    </script>
@endsection
