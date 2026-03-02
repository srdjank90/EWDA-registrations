@extends('backend.layout.layout')

@section('page')
    <div class="container-fluid page-container">
        <div class="page-header">
            <div class="d-flex align-items-center gap-1">
                <a href="javascript:void(0)" class="btn btn-default btn-icon back-circle-btn history-back-btn"
                    data-fallback="{{ route('backend.modules.index') }}" aria-label="Back">
                    <i class="fa-solid fa-arrow-left"></i>
                </a>
                <div class="page-header-content">
                    <div class="page-title">Payten Card Payment <span class="count">settings</span></div>
                    <p class="page-desc">Configure Payten mode and API parameters.</p>
                </div>
            </div>
        </div>

        <ul class="nav nav-tabs mb-3" id="paytenSettingsTabs" role="tablist">
            <li class="nav-item" role="presentation">
                <button class="nav-link active" id="payten-main-tab" data-bs-toggle="tab" data-bs-target="#payten-main"
                    type="button" role="tab" aria-controls="payten-main" aria-selected="true">Main</button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link" id="payten-live-tab" data-bs-toggle="tab" data-bs-target="#payten-live"
                    type="button" role="tab" aria-controls="payten-live" aria-selected="false">Live Parameters</button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link" id="payten-testing-tab" data-bs-toggle="tab" data-bs-target="#payten-testing"
                    type="button" role="tab" aria-controls="payten-testing" aria-selected="false">Testing Parameters</button>
            </li>
        </ul>

        <div class="tab-content" id="paytenSettingsTabsContent">
            <div class="tab-pane fade show active" id="payten-main" role="tabpanel" aria-labelledby="payten-main-tab">
                <div class="content-box">
                    <form action="{{ route('module.payten-card-payment.settings.save') }}" method="POST">
                        @csrf
                        <input type="hidden" name="section" value="main">

                        <div class="row">
                            <div class="col-12 col-lg-4">
                                <div class="form-group">
                                    <label class="form-label" for="payten_mode">Environment mode</label>
                                    <select class="form-select" name="payten_mode" id="payten_mode" required>
                                        <option value="live" {{ old('payten_mode', $paytenMode) === 'live' ? 'selected' : '' }}>live</option>
                                        <option value="testing" {{ old('payten_mode', $paytenMode) === 'testing' ? 'selected' : '' }}>testing</option>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <div class="text-end mt-3">
                            <button type="submit" class="btn btn-primary">
                                <i class="fa-regular fa-floppy-disk"></i> Save
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <div class="tab-pane fade" id="payten-live" role="tabpanel" aria-labelledby="payten-live-tab">
                <div class="content-box">
                    <form action="{{ route('module.payten-card-payment.settings.save') }}" method="POST">
                        @csrf
                        <input type="hidden" name="section" value="live">

                        <div class="row">
                            <div class="col-12 col-lg-6">
                                <div class="form-group">
                                    <label class="form-label" for="payten_live_api_link">API Link</label>
                                    <input class="form-control" type="text" name="payten_live_api_link" id="payten_live_api_link"
                                        value="{{ old('payten_live_api_link', $live['api_link']) }}" required>
                                </div>
                            </div>
                            <div class="col-12 col-lg-6">
                                <div class="form-group">
                                    <label class="form-label" for="payten_live_hpp_link">HPP Link</label>
                                    <input class="form-control" type="text" name="payten_live_hpp_link" id="payten_live_hpp_link"
                                        value="{{ old('payten_live_hpp_link', $live['hpp_link']) }}" required>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-12 col-lg-4">
                                <div class="form-group">
                                    <label class="form-label" for="payten_live_merchant_name">Merchant Name</label>
                                    <input class="form-control" type="text" name="payten_live_merchant_name"
                                        id="payten_live_merchant_name" value="{{ old('payten_live_merchant_name', $live['merchant_name']) }}" required>
                                </div>
                            </div>
                            <div class="col-12 col-lg-4">
                                <div class="form-group">
                                    <label class="form-label" for="payten_live_merchant_username">Merchant Username</label>
                                    <input class="form-control" type="text" name="payten_live_merchant_username"
                                        id="payten_live_merchant_username" value="{{ old('payten_live_merchant_username', $live['merchant_username']) }}" required>
                                </div>
                            </div>
                            <div class="col-12 col-lg-4">
                                <div class="form-group">
                                    <label class="form-label" for="payten_live_merchant_password">Merchant Password</label>
                                    <input class="form-control" type="text" name="payten_live_merchant_password"
                                        id="payten_live_merchant_password" value="{{ old('payten_live_merchant_password', $live['merchant_password']) }}" required>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-12 col-lg-8">
                                <div class="form-group">
                                    <label class="form-label" for="payten_live_return_url">Return URL</label>
                                    <input class="form-control" type="text" name="payten_live_return_url" id="payten_live_return_url"
                                        value="{{ old('payten_live_return_url', $live['return_url']) }}" required>
                                </div>
                            </div>
                            <div class="col-12 col-lg-4">
                                <div class="form-group">
                                    <label class="form-label" for="payten_live_language">Language</label>
                                    <select class="form-select" name="payten_live_language" id="payten_live_language">
                                        <option value="en" {{ old('payten_live_language', $live['language']) === 'en' ? 'selected' : '' }}>English</option>
                                        <option value="sr" {{ old('payten_live_language', $live['language']) === 'sr' ? 'selected' : '' }}>Serbian</option>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <div class="text-end mt-3">
                            <button type="submit" class="btn btn-primary">
                                <i class="fa-regular fa-floppy-disk"></i> Save
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <div class="tab-pane fade" id="payten-testing" role="tabpanel" aria-labelledby="payten-testing-tab">
                <div class="content-box">
                    <form action="{{ route('module.payten-card-payment.settings.save') }}" method="POST">
                        @csrf
                        <input type="hidden" name="section" value="testing">

                        <div class="row">
                            <div class="col-12 col-lg-6">
                                <div class="form-group">
                                    <label class="form-label" for="payten_testing_api_link">API Link</label>
                                    <input class="form-control" type="text" name="payten_testing_api_link" id="payten_testing_api_link"
                                        value="{{ old('payten_testing_api_link', $testing['api_link']) }}" required>
                                </div>
                            </div>
                            <div class="col-12 col-lg-6">
                                <div class="form-group">
                                    <label class="form-label" for="payten_testing_hpp_link">HPP Link</label>
                                    <input class="form-control" type="text" name="payten_testing_hpp_link" id="payten_testing_hpp_link"
                                        value="{{ old('payten_testing_hpp_link', $testing['hpp_link']) }}" required>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-12 col-lg-4">
                                <div class="form-group">
                                    <label class="form-label" for="payten_testing_merchant_name">Merchant Name</label>
                                    <input class="form-control" type="text" name="payten_testing_merchant_name"
                                        id="payten_testing_merchant_name" value="{{ old('payten_testing_merchant_name', $testing['merchant_name']) }}" required>
                                </div>
                            </div>
                            <div class="col-12 col-lg-4">
                                <div class="form-group">
                                    <label class="form-label" for="payten_testing_merchant_username">Merchant Username</label>
                                    <input class="form-control" type="text" name="payten_testing_merchant_username"
                                        id="payten_testing_merchant_username" value="{{ old('payten_testing_merchant_username', $testing['merchant_username']) }}" required>
                                </div>
                            </div>
                            <div class="col-12 col-lg-4">
                                <div class="form-group">
                                    <label class="form-label" for="payten_testing_merchant_password">Merchant Password</label>
                                    <input class="form-control" type="text" name="payten_testing_merchant_password"
                                        id="payten_testing_merchant_password" value="{{ old('payten_testing_merchant_password', $testing['merchant_password']) }}" required>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-12 col-lg-8">
                                <div class="form-group">
                                    <label class="form-label" for="payten_testing_return_url">Return URL</label>
                                    <input class="form-control" type="text" name="payten_testing_return_url" id="payten_testing_return_url"
                                        value="{{ old('payten_testing_return_url', $testing['return_url']) }}" required>
                                </div>
                            </div>
                            <div class="col-12 col-lg-4">
                                <div class="form-group">
                                    <label class="form-label" for="payten_testing_language">Language</label>
                                    <select class="form-select" name="payten_testing_language" id="payten_testing_language">
                                        <option value="en" {{ old('payten_testing_language', $testing['language']) === 'en' ? 'selected' : '' }}>English</option>
                                        <option value="sr" {{ old('payten_testing_language', $testing['language']) === 'sr' ? 'selected' : '' }}>Serbian</option>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <div class="mt-3">
                            <div class="d-flex align-items-center justify-content-between mb-2">
                                <h6 class="mb-0">Test cards</h6>
                                <small class="text-muted">Use these only for testing environment.</small>
                            </div>

                            <div class="row g-3">
                                <div class="col-12 col-lg-4">
                                    <div class="payten-test-card payten-test-card--mc">
                                        <div class="payten-test-card__brand">Mastercard</div>
                                        <div class="payten-test-card__pan">5218 4879 6245 9752</div>
                                        <div class="payten-test-card__meta">
                                            <div>
                                                <div class="payten-test-card__label">EXP</div>
                                                <div class="payten-test-card__value">12/2026</div>
                                            </div>
                                            <div>
                                                <div class="payten-test-card__label">CVV</div>
                                                <div class="payten-test-card__value">000</div>
                                            </div>
                                        </div>
                                        <div class="payten-test-card__scenario">
                                            <span class="badge text-bg-warning">CVV 051: insufficient funds</span>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-12 col-lg-4">
                                    <div class="payten-test-card payten-test-card--visa">
                                        <div class="payten-test-card__brand">Visa</div>
                                        <div class="payten-test-card__pan">4446 7631 2581 3623</div>
                                        <div class="payten-test-card__meta">
                                            <div>
                                                <div class="payten-test-card__label">EXP</div>
                                                <div class="payten-test-card__value">12/2026</div>
                                            </div>
                                            <div>
                                                <div class="payten-test-card__label">CVV</div>
                                                <div class="payten-test-card__value">000</div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-12 col-lg-4">
                                    <div class="payten-test-card payten-test-card--visa-alt">
                                        <div class="payten-test-card__brand">Visa</div>
                                        <div class="payten-test-card__pan">4508 0345 0803 4509</div>
                                        <div class="payten-test-card__meta">
                                            <div>
                                                <div class="payten-test-card__label">EXP</div>
                                                <div class="payten-test-card__value">12/2040</div>
                                            </div>
                                            <div>
                                                <div class="payten-test-card__label">CVV</div>
                                                <div class="payten-test-card__value">000</div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="d-flex justify-content-end mt-3">
                            <button type="submit" class="btn btn-default" form="payten-test-checkout-form">
                                <i class="fa-solid fa-flask-vial"></i> Test payment checkout
                            </button>
                        </div>

                        <div class="text-end mt-3">
                            <button type="submit" class="btn btn-primary">
                                <i class="fa-regular fa-floppy-disk"></i> Save
                            </button>
                        </div>
                    </form>
                    <form id="payten-test-checkout-form"
                        action="{{ route('module.payten-card-payment.settings.test-checkout') }}" method="POST"
                        class="d-none" target="_blank">
                        @csrf
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('script')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const urlParams = new URLSearchParams(window.location.search);
            const requestedTab = urlParams.get('tab');
            const tabMap = {
                main: 'payten-main-tab',
                live: 'payten-live-tab',
                testing: 'payten-testing-tab'
            };
            const targetTabId = tabMap[requestedTab] || 'payten-main-tab';
            const targetTab = document.getElementById(targetTabId);
            if (targetTab) {
                new bootstrap.Tab(targetTab).show();
            }
        });
    </script>
@endsection
