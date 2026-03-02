@extends('frontend.layout.layout')
@section('page')
    <style>
        .registration-logo {
            width: 700px;
        }

        .registration-fee-subfields {
            margin-top: 10px;
            margin-left: 20px;
            padding: 14px 16px;
            background: #f3f4f6;
            border-radius: 10px;
        }

        .floating-total-card {
            position: fixed;
            right: 20px;
            bottom: 20px;
            z-index: 1040;
            min-width: 240px;
            padding: 12px 14px;
            border-radius: 12px;
            background: #1f2937;
            color: #fff;
            box-shadow: 0 10px 25px rgba(0, 0, 0, .2);
        }

        .floating-total-card-label {
            font-size: 12px;
            opacity: .85;
            margin-bottom: 4px;
        }

        .floating-total-card-value {
            font-size: 24px;
            font-weight: 700;
            line-height: 1.1;
        }

        .confirm-row {
            align-items: flex-end;
        }

        .captcha-shell {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 10px;
            padding: 12px 14px;
            border: 1px solid #e5e7eb;
            border-radius: 12px;
            background: linear-gradient(180deg, #ffffff 0%, #f9fafb 100%);
        }

        .captcha-label {
            font-weight: 600;
            color: #1f2937;
            margin-bottom: 0;
        }

        .captcha-code {
            min-width: 96px;
            padding: 6px 10px;
            border-radius: 8px;
            background: #eef2ff;
            border: 1px solid #dbe4ff;
            letter-spacing: 2px;
            font-weight: 700;
            font-size: 20px;
            line-height: 1.2;
            text-align: center;
            color: #111827;
            user-select: none;
        }

        .captcha-refresh-btn {
            border-radius: 8px;
        }

        .captcha-input {
            max-width: 220px;
        }

        .continue-wrapper {
            text-align: right;
        }

        .submit-btn .btn-text {
            display: inline-block;
        }

        .submit-btn .btn-spinner {
            display: none;
        }

        .submit-btn.loading .btn-text {
            display: none;
        }

        .submit-btn.loading .btn-spinner {
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }

        .terms-consent-card {
            border: 1px solid #e5e7eb;
            border-radius: 12px;
            background: #fafafa;
            padding: 14px 16px;
            margin-bottom: 10px;
        }

        .terms-consent-link {
            color: #245b2a;
            font-weight: 700;
            text-decoration: underline;
        }

        @media (max-width: 768px) {
            .registration-logo {
                width: 100%;
            }

            .registration-fee-subfields {
                margin-left: 4px;
                padding: 12px;
            }

            .floating-total-card {
                right: 10px;
                bottom: 10px;
                left: auto;
                min-width: 220px;
            }

            .captcha-shell {
                padding: 10px;
            }

            .captcha-input {
                max-width: 100%;
                width: 100%;
            }

            .continue-wrapper {
                text-align: left;
            }

            .captcha-wrapper,
            .form-submit-wrapper {
                display: block !important;
            }
        }
    </style>
    @php
        $eventDateValue = get_option('event_date');
        $eventDate = $eventDateValue ? \Carbon\Carbon::parse($eventDateValue)->startOfDay() : null;
        $registrationClosed = $eventDate ? \Carbon\Carbon::today()->gt($eventDate) : false;
        $homepageHeadingHtml = (string) get_option('homepage_heading', '');
        $hasHomepageHeading = trim(strip_tags($homepageHeadingHtml)) !== '';
        $showFloatingTotalCard = (int) get_option('registrations_show_floating_total_card', 1) === 1;
    @endphp
    <div class="container d-flex justify-content-center align-items-center flex-column">
        <img class="registration-logo" src="{{ get_option('app_logo', '/assets/images/all-logo.png') }}" alt="Event logo">
        <h2 class="text-center mt-3 d-none">{!! get_option('app_full_name') !!}</h2>
        <h2 class="text-center mt-3 d-none">{{ get_option('app_short_name') }}</h2>
        <p class="text-center d-none">{!! get_option('app_location') !!}</p>
        <br>
        <h4 class="text-center">ONLINE REGISTRATION FORM</h4>
        @if ($hasHomepageHeading)
            <div class="mt-2">{!! $homepageHeadingHtml !!}</div>
        @endif
    </div>
    <div class="container">
        @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
        @if ($registrationClosed)
            <div class="alert alert-warning">
                Online registration is closed. Event date was {{ $eventDate?->format('Y-m-d') }}.
            </div>
        @endif
    </div>
    @if (!$registrationClosed)
    <form id="clickAttendForm" action="{{ route('registration.submit') }}" class="mt-3" enctype="multipart/form-data" method="POST" style="min-height: 800px">
        @csrf
        <div class="container">
            <div class="row">
                @foreach ($sections as $section)
                    <section class="{{ !$section->is_initial_visible ? 'd-none' : '' }}" id="{{ $section->selector }}">
                        <div class="card">
                            <div class="card-body">
                                <h3>{{ $section->name }}</h3>
                                @if ($section->description)
                                    <div>{!! $section->description !!}</div>
                                @endif
                                <p></p>
                                <div class="row">
                                    <!-- Parse element fields -->
                                    @foreach ($section->fields as $field)
                                        <div class="{{ $field->class ? $field->class : 'col-md-6' }}">
                                            {!! parseRegistrationFieldBootstrap($field->id) !!}
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    </section>
                @endforeach
            </div>
        </div>

        <div class="container" id="confirmSection">
            @php
                $termsModuleEnabled = module_active('terms-and-conditions') && \Illuminate\Support\Facades\Route::has('module.terms-and-conditions.page');
            @endphp
            @if ($termsModuleEnabled)
                <div class="row">
                    <div class="col-12 mb-2">
                        <div class="terms-consent-card">
                            <div class="form-check m-0">
                                <input class="form-check-input" type="checkbox" value="1" id="termsConsent">
                                <label class="form-check-label" for="termsConsent">
                                    I agree with
                                    <a class="terms-consent-link" href="{{ route('module.terms-and-conditions.page') }}" target="_blank" rel="noopener">
                                        terms and conditions
                                    </a>
                                    of payment.
                                </label>
                            </div>
                        </div>
                    </div>
                </div>
            @endif
            <div class="row confirm-row">

                <div class="col-12 col-lg-9 col-md-8 mb-2 captcha-wrapper">
                    <div class="captcha-shell">
                        <label class="captcha-label" for="userInput">Match the characters:</label>
                        <span id="captcha" class="captcha-code"></span>
                        <button type="button" class="btn btn-light btn-sm captcha-refresh-btn" id="captchaRefresh"
                            title="Refresh characters" aria-label="Refresh captcha">
                            <i class="fa-solid fa-rotate"></i>
                        </button>
                        <input type="text" id="userInput" class="form-control captcha-input"
                            placeholder="Enter characters" autocomplete="off" required>
                    </div>
                </div>
                <div class="col-12 col-lg-3 col-md-4 mb-2 form-submit-wrapper continue-wrapper">
                    <input type="hidden" name="total_price_reg" id="total_price">
                    <input type="hidden" name="price_text_reg" id="price_text">
                    <button type="submit" class="btn btn-primary submit-btn" id="formSubmit">
                        <span class="btn-text">Continue</span>
                        <span class="btn-spinner">
                            <span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>
                            <span>Loading...</span>
                        </span>
                    </button>
                </div>

            </div>
        </div>

    </form>
    @if ($showFloatingTotalCard)
        <div id="floatingTotalCard" class="floating-total-card">
            <div class="floating-total-card-label">Total price</div>
            <div class="floating-total-card-value" id="floatingTotalValue">0,00 EUR</div>
        </div>
    @endif
    @endif

@endsection

@section('scripts')
    @if (!$registrationClosed)
    @php
        $registrationActivityFieldNames = \App\Models\RegistrationSectionField::query()
            ->where('input_type', 'activities')
            ->where('active', 1)
            ->where('display_registration_view', 1)
            ->orderBy('id')
            ->pluck('name')
            ->values()
            ->all();
    @endphp
    <script src="https://unpkg.com/imask"></script>
    <script>
        const formData = {};
        const termsModuleEnabled = @json($termsModuleEnabled ?? false);
        const registrationActivityFieldNames = @json($registrationActivityFieldNames);
        const safeNullElement = {
            classList: {
                add() {},
                remove() {},
                toggle() { return false; },
                contains() { return false; },
            },
            style: {},
            value: '',
            checked: false,
            disabled: false,
            textContent: '',
            innerHTML: '',
            parentElement: null,
            setAttribute() {},
            removeAttribute() {},
            addEventListener() {},
            removeEventListener() {},
            querySelector() { return null; },
            querySelectorAll() { return []; },
            closest() { return null; },
        };

        function getElementByIdSafe(id) {
            return document.getElementById(id) || safeNullElement;
        }

        @foreach ($sections as $section)
            let {{ $section->selector }} = getElementByIdSafe('{{ $section->selector }}');
        @endforeach

        function parseFeePricesMap(rawValue) {
            if (!rawValue) {
                return {};
            }

            try {
                const decoded = JSON.parse(rawValue);
                return decoded && typeof decoded === 'object' ? decoded : {};
            } catch (error) {
                return {};
            }
        }

        function htmlToPlainText(html) {
            const tmp = document.createElement('div');
            tmp.innerHTML = String(html || '');
            return (tmp.textContent || tmp.innerText || '').trim();
        }

        function updateFloatingTotalCard() {
            const totalElement = document.getElementById('floatingTotalValue');
            if (!totalElement) {
                return;
            }

            const total = Number(formData.total_price || 0);
            const formatted = new Intl.NumberFormat('sr-RS', {
                minimumFractionDigits: 2,
                maximumFractionDigits: 2
            }).format(total);
            totalElement.textContent = `${formatted} EUR`;
        }

        function applyDynamicRegistrationFeeActivities() {
            const selectedFee = document.querySelector('input[name="registration_fee_id"]:checked');
            const selectedFeeId = selectedFee ? String(selectedFee.value) : null;
            const selectedFeeContainer = selectedFeeId ? document.getElementById(`registrationFeeFields-${selectedFeeId}`) : null;

            document.querySelectorAll('[id^="registrationFeeFields-"]').forEach((container) => {
                container.classList.add('d-none');
            });
            if (selectedFeeContainer) {
                selectedFeeContainer.classList.remove('d-none');
            }

            registrationActivityFieldNames.forEach((fieldName) => {
                const allFieldRoots = Array.from(document.querySelectorAll(`div[id="${fieldName}"]`));
                const allInputs = Array.from(document.querySelectorAll(
                    `input[type="radio"][name="${fieldName}"], input[type="checkbox"][name="${fieldName}"], input[type="radio"][name="${fieldName}[]"], input[type="checkbox"][name="${fieldName}[]"]`
                ));

                allFieldRoots.forEach((fieldRoot) => {
                    if (!selectedFeeContainer || !selectedFeeContainer.contains(fieldRoot)) {
                        fieldRoot.classList.add('d-none');
                    }
                });

                allInputs.forEach((input) => {
                    const wrapper = input.closest('.form-check');
                    const fieldRoot = input.closest(`div[id="${fieldName}"]`);
                    if (!selectedFeeContainer || !selectedFeeContainer.contains(input)) {
                        input.checked = false;
                        input.disabled = true;
                        input.removeAttribute('data-price');
                        input.removeAttribute('data-price-vat');
                        input.removeAttribute('data-text');
                        input.removeAttribute('data-text-vat');
                        if (wrapper) {
                            wrapper.classList.add('d-none');
                        }
                        if (fieldRoot) {
                            fieldRoot.classList.add('d-none');
                        }
                    }
                });

                if (!selectedFeeContainer) {
                    return;
                }

                const inputs = Array.from(selectedFeeContainer.querySelectorAll(
                    `input[type="radio"][name="${fieldName}"], input[type="checkbox"][name="${fieldName}"], input[type="radio"][name="${fieldName}[]"], input[type="checkbox"][name="${fieldName}[]"]`
                ));
                const selectedFeeFieldRoot = selectedFeeContainer.querySelector(`div[id="${fieldName}"]`);
                if (!inputs.length) {
                    if (selectedFeeFieldRoot) {
                        selectedFeeFieldRoot.classList.add('d-none');
                    }
                    return;
                }

                const fieldRoot = selectedFeeFieldRoot || inputs[0].closest(`div[id="${fieldName}"]`);
                let visibleOptionsCount = 0;

                inputs.forEach((input) => {
                    const wrapper = input.closest('.form-check');
                    const labelElement = wrapper ? wrapper.querySelector('label.form-check-label') : null;
                    const feePrices = parseFeePricesMap(input.getAttribute('data-fee-prices'));
                    const hasExplicitFeeMap = Object.keys(feePrices).length > 0;
                    const hasMappingForSelectedFee = !!selectedFeeId
                        && Object.prototype.hasOwnProperty.call(feePrices, selectedFeeId);
                    const configuredPrice = hasMappingForSelectedFee ? feePrices[selectedFeeId] : null;
                    const hasPriceForSelectedFee = hasExplicitFeeMap && hasMappingForSelectedFee;
                    const optionLabelHtml = input.getAttribute('data-option-label') || input.value || '';
                    const optionLabelPlain = input.getAttribute('data-option-label-plain') || htmlToPlainText(optionLabelHtml) || input.value || '';
                    const optionShortDesc = input.getAttribute('data-option-short-desc') || '';

                    if (!hasPriceForSelectedFee) {
                        input.checked = false;
                        input.disabled = true;
                        input.removeAttribute('data-price');
                        input.removeAttribute('data-price-vat');
                        input.removeAttribute('data-text');
                        input.removeAttribute('data-text-vat');
                        if (wrapper) {
                            wrapper.classList.add('d-none');
                        }
                        return;
                    }

                    visibleOptionsCount += 1;
                    const optionPrice = Number(configuredPrice || 0);
                    input.disabled = false;
                    input.setAttribute('data-price', String(optionPrice));
                    input.setAttribute('data-price-vat', String(optionPrice));
                    input.setAttribute('data-text', optionLabelPlain);
                    input.setAttribute('data-text-vat', optionLabelPlain);
                    if (labelElement) {
                        const labelText = labelElement.querySelector('.activity-option-label-text');
                        const shortDescElement = labelElement.querySelector('.activity-option-short-desc');
                        if (labelText) {
                            labelText.innerHTML = optionLabelHtml;
                        } else {
                            labelElement.innerHTML = optionLabelHtml;
                        }

                        if (optionShortDesc.trim() !== '') {
                            if (shortDescElement) {
                                shortDescElement.textContent = optionShortDesc;
                            } else {
                                const small = document.createElement('small');
                                small.className = 'd-block text-muted activity-option-short-desc';
                                small.textContent = optionShortDesc;
                                labelElement.appendChild(small);
                            }
                        } else if (shortDescElement) {
                            shortDescElement.remove();
                        }
                    }
                    if (wrapper) {
                        wrapper.classList.remove('d-none');
                    }
                });

                if (fieldRoot) {
                    const hasVisibleOptions = visibleOptionsCount > 0;
                    fieldRoot.classList.toggle('d-none', !hasVisibleOptions);
                }
            });

            if (selectedFeeContainer) {
                const hasVisibleRootChild = Array.from(selectedFeeContainer.children).some((child) => {
                    return !child.classList.contains('d-none');
                });
                selectedFeeContainer.classList.toggle('d-none', !hasVisibleRootChild);
            }
        }

        function updateRequiredActivitiesForSelectedFee() {
            const selectedFee = document.querySelector('input[name="registration_fee_id"]:checked');
            const selectedFeeId = selectedFee ? String(selectedFee.value) : null;
            const selectedFeeContainer = selectedFeeId ? document.getElementById(`registrationFeeFields-${selectedFeeId}`) : null;
            const selectorByFieldName = (fieldName) =>
                `input[type="checkbox"][name="${fieldName}[]"], input[type="checkbox"][name="${fieldName}"]`;

            registrationActivityFieldNames.forEach((fieldName) => {
                const allInputs = Array.from(document.querySelectorAll(selectorByFieldName(fieldName)));
                allInputs.forEach((input) => input.setCustomValidity(''));

                if (!selectedFeeContainer) {
                    return;
                }

                const requiredFieldRoot = selectedFeeContainer.querySelector(
                    `div[id="${fieldName}"][data-activity-required="1"]`
                );
                if (!requiredFieldRoot || requiredFieldRoot.classList.contains('d-none') || requiredFieldRoot.offsetParent === null) {
                    return;
                }

                const visibleInputs = Array.from(requiredFieldRoot.querySelectorAll(selectorByFieldName(fieldName)))
                    .filter((input) => !input.disabled && input.offsetParent !== null);

                if (!visibleInputs.length) {
                    return;
                }

                const hasSelectedOption = visibleInputs.some((input) => input.checked);
                if (!hasSelectedOption) {
                    visibleInputs[0].setCustomValidity('Please select at least one activity option.');
                }
            });
        }

        function initPhoneMasks(scope = document) {
            if (!window.IMask || !scope.querySelectorAll) {
                return;
            }

            scope.querySelectorAll('input[data-phone-mask="true"]').forEach(input => {
                if (input.dataset.maskBound === '1') {
                    return;
                }
                input.dataset.maskBound = '1';
                IMask(input, {
                    mask: '+{000} 00 000 0000[000]'
                });
            });
        }

        function getFieldWrapperByFieldKey(fieldKey) {
            const input = document.getElementById(fieldKey) || document.querySelector(`#clickAttendForm [name="${fieldKey}"]`);
            if (!input) {
                return null;
            }

            const innerWrapper = input.closest('.mb-3') || input.closest('.form-check') || input.parentElement;
            return innerWrapper?.closest('.col-12, .col-xl-12, .col-xl-6, .col-xl-4, .col-xl-3, .col-xl-2, .col-lg-12, .col-lg-6, .col-lg-4, .col-lg-3, .col-lg-2, .col-md-12, .col-md-6, .col-md-4, .col-md-3, .col-md-2, .col-sm-12, .col-sm-6, .col-sm-4, .col-sm-3, .col-sm-2') || innerWrapper;
        }

        function sanitizeOptionValue(value) {
            return String(value || '')
                .toLowerCase()
                .replaceAll('"', '')
                .replaceAll("'", '')
                .replaceAll('\\', '')
                .trim();
        }

        function shouldExcludeFromPaymentText(label) {
            const normalized = sanitizeOptionValue(label)
                .replaceAll('-', ' ')
                .replaceAll('_', ' ')
                .replace(/\s+/g, ' ');

            return normalized.includes('not interested')
                || normalized.includes('none of above')
                || normalized.includes('none of the above')
                || normalized.includes('not_interested')
                || normalized.includes('none_of_above');
        }

        function normalizeFeeToken(value) {
            return String(value || '')
                .toLowerCase()
                .replace(/\*/g, '')
                .replace(/[^\p{L}\p{N}\s]/gu, ' ')
                .replace(/\s+/g, ' ')
                .trim();
        }

        function getSelectedCountryValue() {
            const countryRadio = document.querySelector('#clickAttendForm input[name="country"]:checked');
            if (countryRadio && countryRadio.value) {
                return String(countryRadio.value);
            }

            const countrySelect = document.querySelector('#clickAttendForm select[name="country"]');
            if (countrySelect && countrySelect.value) {
                return String(countrySelect.value);
            }

            const countryInput = document.querySelector('#clickAttendForm input[name="country"]');
            if (countryInput && countryInput.value) {
                return String(countryInput.value);
            }

            return String(formData.country || '');
        }

        function isRegionalLowerIncomeCountry(countryValue) {
            const normalizedCountry = normalizeFeeToken(countryValue);
            const regionalCountries = new Set([
                'albania',
                'bosnia and herzegovina',
                'kosovo',
                'montenegro',
                'north macedonia',
                'serbia',
                'srbija',
            ]);

            return regionalCountries.has(normalizedCountry);
        }

        function isAllowedRegionalFee(feeBaseName) {
            const normalizedFee = normalizeFeeToken(feeBaseName);
            const allowedFeeNames = [
                'participant from regional lower income countries',
                'virtual participant',
                'virtual student',
                'accompanying person',
                'keynote speaker',
                'invited speaker',
                'official guest',
                'local organizing committee',
            ];

            return allowedFeeNames.some((allowedName) => normalizedFee.includes(allowedName));
        }

        function applyRegionalCountryFeeFilter() {
            const feeInputs = Array.from(document.querySelectorAll('#clickAttendForm input[type="radio"][name="registration_fee_id"]'));
            if (!feeInputs.length) {
                return;
            }

            const regionalCountrySelected = isRegionalLowerIncomeCountry(getSelectedCountryValue());

            feeInputs.forEach((input) => {
                const wrapper = input.closest('.form-check');
                const feeBaseName = input.getAttribute('data-fee-base-name') || '';
                const allowedForRegional = isAllowedRegionalFee(feeBaseName);
                const shouldShow = !regionalCountrySelected || allowedForRegional;

                input.disabled = !shouldShow;
                if (!shouldShow && input.checked) {
                    input.checked = false;
                }

                if (wrapper) {
                    wrapper.classList.toggle('d-none', !shouldShow);
                }

                const subfields = document.getElementById(`registrationFeeFields-${input.value}`);
                if (subfields) {
                    if (!shouldShow) {
                        subfields.classList.add('d-none');
                    } else {
                        subfields.classList.toggle('d-none', !input.checked);
                    }
                }
            });
        }

        function resolveSelectedValueByFieldNames(fieldNames) {
            for (const fieldName of fieldNames) {
                const checkedRadio = document.querySelector(`#clickAttendForm input[name="${fieldName}"]:checked`);
                if (checkedRadio) {
                    return sanitizeOptionValue(checkedRadio.value || checkedRadio.getAttribute('data-option-value') || '');
                }

                const selectInput = document.querySelector(`#clickAttendForm select[name="${fieldName}"]`);
                if (selectInput && selectInput.value) {
                    return sanitizeOptionValue(selectInput.value);
                }
            }

            return '';
        }

        function resolveDietaryConditionalWrapper(type) {
            if (type === 'allergy') {
                return getFieldWrapperByFieldKey('dietary_alergies') || getFieldWrapperByFieldKey('dietary_allergies');
            }

            return getFieldWrapperByFieldKey('dietary_other');
        }

        function toggleConditionalFieldWrapper(wrapper, shouldShow) {
            if (!wrapper) {
                return;
            }

            wrapper.classList.toggle('d-none', !shouldShow);

            if (!shouldShow) {
                wrapper.querySelectorAll('input, textarea, select').forEach((element) => {
                    if (element.type === 'checkbox' || element.type === 'radio') {
                        element.checked = false;
                    } else if (element.type !== 'hidden') {
                        element.value = '';
                    }
                });
            }
        }

        function applyDietaryConditionalInputs() {
            const selectedValue = resolveSelectedValueByFieldNames([
                'dietary_requirements',
                'dietary_requirement',
                'dietary',
            ]);

            const showAllergy = selectedValue.includes('allerg') || selectedValue.includes('alerg');
            const showOther = selectedValue.includes('other') || selectedValue.includes('drugo');

            const allergyWrapper = resolveDietaryConditionalWrapper('allergy');
            const otherWrapper = resolveDietaryConditionalWrapper('other');

            if (!selectedValue) {
                toggleConditionalFieldWrapper(allergyWrapper, false);
                toggleConditionalFieldWrapper(otherWrapper, false);
                return;
            }

            toggleConditionalFieldWrapper(allergyWrapper, showAllergy);
            toggleConditionalFieldWrapper(otherWrapper, showOther);
        }

        function bindDietaryConditionalListeners() {
            ['dietary_requirements', 'dietary_requirement', 'dietary'].forEach((fieldName) => {
                document.querySelectorAll(`#clickAttendForm input[name="${fieldName}"], #clickAttendForm select[name="${fieldName}"]`).forEach((element) => {
                    if (element.dataset.dietaryConditionalBound === '1') {
                        return;
                    }
                    element.dataset.dietaryConditionalBound = '1';
                    element.addEventListener('change', () => {
                        applyDietaryConditionalInputs();
                        syncHiddenFieldState();
                    });
                });
            });
        }

        function applyLetterInvitationConditionalInputs() {
            const letterValue = resolveSelectedValueByFieldNames([
                'letter_of_invitation',
                'letter_invitation',
                'invitation_letter',
            ]);

            const passportInput = document.getElementById('passport_no')
                || document.querySelector('#clickAttendForm [name="passport_no"]')
                || document.querySelector('#clickAttendForm [name="passport_number"]');
            if (!passportInput) {
                return;
            }

            const passportWrapper = getFieldWrapperByFieldKey('passport_no')
                || getFieldWrapperByFieldKey('passport_number')
                || (passportInput.closest('.mb-3') || passportInput.closest('.form-check') || passportInput.parentElement);

            const yesValues = ['yes', 'da', 'true', '1'];
            const showPassport = yesValues.includes(letterValue) ||
                letterValue.includes('yes') ||
                letterValue.includes('da') ||
                letterValue.startsWith('yes/') ||
                letterValue.startsWith('yes ') ||
                letterValue.startsWith('da/');
            if (passportWrapper) {
                passportWrapper.classList.toggle('d-none', !showPassport);
            }

            if (!showPassport && passportInput.type !== 'hidden') {
                passportInput.value = '';
            }
        }

        function bindLetterInvitationConditionalListeners() {
            ['letter_of_invitation', 'letter_invitation', 'invitation_letter'].forEach((fieldName) => {
                document.querySelectorAll(`#clickAttendForm input[name="${fieldName}"], #clickAttendForm select[name="${fieldName}"]`).forEach((element) => {
                    if (element.dataset.letterConditionalBound === '1') {
                        return;
                    }
                    element.dataset.letterConditionalBound = '1';
                    element.addEventListener('change', () => {
                        applyLetterInvitationConditionalInputs();
                        syncHiddenFieldState();
                    });
                });
            });
        }

        function applySponsorInformationConditionalSection() {
            const sponsorSection = document.getElementById('sponsorInformationSection');
            if (!sponsorSection) {
                return;
            }

            const paymentFieldCandidates = [
                'payment_type',
                'payment_option',
                'payment_options',
                'payment_method',
            ];

            let selectedRawValue = '';
            let selectedLabelValue = '';

            paymentFieldCandidates.forEach((fieldName) => {
                if (selectedRawValue || selectedLabelValue) {
                    return;
                }

                const checkedRadio = document.querySelector(`#clickAttendForm input[name="${fieldName}"]:checked`);
                if (checkedRadio) {
                    selectedRawValue = sanitizeOptionValue(checkedRadio.value || checkedRadio.getAttribute('data-option-value') || '');
                    const labelText = checkedRadio.closest('.form-check')?.querySelector('label.form-check-label')?.textContent || '';
                    selectedLabelValue = sanitizeOptionValue(labelText);
                    return;
                }

                const selectInput = document.querySelector(`#clickAttendForm select[name="${fieldName}"]`);
                if (selectInput) {
                    selectedRawValue = sanitizeOptionValue(selectInput.value || '');
                    const selectedOption = selectInput.options[selectInput.selectedIndex];
                    selectedLabelValue = sanitizeOptionValue(selectedOption?.textContent || '');
                }
            });

            const fallbackValue = sanitizeOptionValue(
                formData.payment_type ||
                formData.payment_option ||
                formData.payment_options ||
                formData.payment_method ||
                ''
            );

            const combined = `${selectedRawValue} ${selectedLabelValue} ${fallbackValue}`.trim();
            const shouldShowSponsor = combined.includes('sponsor') || combined.includes('sponzor');

            sponsorSection.classList.toggle('d-none', !shouldShowSponsor);
        }

        function bindSponsorInformationConditionalListeners() {
            ['payment_type', 'payment_option', 'payment_options', 'payment_method'].forEach((fieldName) => {
                document.querySelectorAll(`#clickAttendForm input[name="${fieldName}"], #clickAttendForm select[name="${fieldName}"]`).forEach((element) => {
                    if (element.dataset.sponsorConditionalBound === '1') {
                        return;
                    }
                    element.dataset.sponsorConditionalBound = '1';
                    element.addEventListener('change', () => {
                        applySponsorInformationConditionalSection();
                        syncHiddenFieldState();
                    });
                });
            });
        }

        // Remove required attribute from hidden fields on submit
        const form = document.querySelector('form');
        form.addEventListener('submit', function(event) {
            syncHiddenFieldState();
            updateRequiredActivitiesForSelectedFee();
            const requiredFields = form.querySelectorAll('[required]');
            let isValid = true;

            requiredFields.forEach(field => {
                const isVisible = field.offsetParent !== null;
                if (!isVisible) {
                    field.removeAttribute('required');
                } else if (!field.value) {
                    isValid = false;
                    field.focus();
                    alert(`The field "${field.name}" is required.`);
                }
            });
            if (!isValid) {
                event.preventDefault();
            }
        });

        function syncHiddenFieldState() {
            const fields = document.querySelectorAll(
                '#clickAttendForm input, #clickAttendForm select, #clickAttendForm textarea');
            fields.forEach(field => {
                if (field.type === 'hidden') {
                    return;
                }
                const isVisible = field.offsetParent !== null;
                if (!isVisible) {
                    field.removeAttribute('required');
                    field.setAttribute('disabled', 'disabled');
                } else {
                    field.removeAttribute('disabled');
                    if (field.hasAttribute('data-original-required')) {
                        field.setAttribute('required', '');
                    }
                }
            });
        }


        // Parse the conditions
        function parseConditions() {
            applyRegionalCountryFeeFilter();
            applyDynamicRegistrationFeeActivities();
            updateRequiredActivitiesForSelectedFee();
            formData.total_price = 0;
            formData.price_text = '';
            document.querySelectorAll('[data-price]').forEach(element => {
                let price = parseFloat(element.getAttribute('data-price')) || 0;
                /* if ((formData.payment_type == 'My Company' && formData.country == 'Serbia') || (formData
                        .payment_type == 'Sponsor' && formData.sponsor_country == 'Serbia')) {
                    price = parseFloat(element.getAttribute('data-price-vat')) || 0;
                } */

                // Inicijalno
                let label = element.textContent.trim();

                // Provera za radio dugmad
                if (element.type === 'radio') {
                    if (element?.hasAttribute('data-text')) {
                        label = element.getAttribute('data-text');
                    }
                    if (element?.hasAttribute('data-price-text')) {
                        label = element.getAttribute('data-price-text');
                    }
                }

                // Provera za checkbox
                else if (element.type === 'checkbox') {
                    if (element?.hasAttribute('data-text')) {
                        label = element.getAttribute('data-text');
                    }
                    if (element?.hasAttribute('data-price-text')) {
                        label = element.getAttribute('data-price-text');
                    }

                } else if (element.tagName === 'OPTION') {
                    label = element.textContent.trim();
                }

                // Dodavanje u total cenu i tekst ako je checkbox ili radio dugme selektovano
                if ((element.type === 'checkbox' || element.type === 'radio') && element.checked) {
                    if ((formData.payment_type == "My Company" && (formData.country == 'Serbia') || formData
                            .country == 'Srbija') || (formData
                            .payment_type == 'Sponsor/Sponzor' && (formData.sponsor_country == 'Serbia') || formData
                            .sponsor_country == 'Srbija')) {
                        if (element?.hasAttribute('data-text')) {
                            label = element.getAttribute('data-text-vat');
                        }
                        if (element?.hasAttribute('data-price-text')) {
                            label = element.getAttribute('data-price-text-vat');
                        }
                    } else {
                        if (element?.hasAttribute('data-text')) {
                            label = element.getAttribute('data-text');
                        }
                        if (element?.hasAttribute('data-price-text')) {
                            label = element.getAttribute('data-price-text');
                        }
                    }
                    formData.total_price += price;
                    if (!shouldExcludeFromPaymentText(label)) {
                        formData.price_text += `${label} + `;
                    }
                } else if (element.tagName === 'OPTION' && element.selected) {
                    formData.total_price += price;
                    if (!shouldExcludeFromPaymentText(label)) {
                        formData.price_text += `${label} + `;
                    }
                }
                // Za elemente koji nisu checkbox, radio, ili <option>
                else if (!element.type) {
                    formData.total_price += price;
                    if (!shouldExcludeFromPaymentText(label)) {
                        formData.price_text += `${label} + `;
                    }
                }
            });

            if (formData.price_text.endsWith(' + ')) {
                formData.price_text = formData.price_text.slice(0, -3);
            }

            let elements = document.querySelectorAll('input, textarea, select, button');
            elements.forEach(function(element) {
                if (element.name) {
                    if (element.type === 'radio') {
                        const selectedRadio = document.querySelector(`input[name="${element.name}"]:checked`);
                        if (selectedRadio) {
                            formData[element.name] = selectedRadio.value;
                        }
                    } else if (element.type === 'checkbox') {
                        formData[element.name] = element.checked ? element.value : '';
                    } else {
                        formData[element.name] = element.value;
                    }
                }
            });

            if (document.getElementById('total_price')) {
                document.getElementById('total_price').value = formData.total_price
            }

            if (document.getElementById('price_text')) {
                document.getElementById('price_text').value = formData.price_text
            }
            updateFloatingTotalCard();

            console.log(formData)
            syncHiddenFieldState();

            try {
                conditionsJS();
            } catch (error) {
                console.error('conditionsJS execution error:', error);
            }
            applyDynamicRegistrationFeeActivities();
            updateRequiredActivitiesForSelectedFee();
            applyDietaryConditionalInputs();
            applyLetterInvitationConditionalInputs();
            applySponsorInformationConditionalSection();
            syncHiddenFieldState();
        }

        // Conditions from Registration Fees, Sections, and Fields
        function conditionsJS() {
            const originalGetElementById = document.getElementById.bind(document);

            document.getElementById = function(id) {
                return originalGetElementById(id) || safeNullElement;
            };

            try {
            // Backward-compatible aliases for legacy custom Conditions JS snippets.
            const cancelationPolicy = document.getElementById('cancelationPolicy')
                || document.getElementById('cancellationPolicy')
                || document.querySelector('#clickAttendForm [name="cancelationPolicy"]')
                || document.querySelector('#clickAttendForm [name="cancellationPolicy"]')
                || document.querySelector('#clickAttendForm [name="cancelation_policy"]')
                || document.querySelector('#clickAttendForm [name="cancellation_policy"]');
            window.cancelationPolicy = cancelationPolicy;
            window.cancellationPolicy = cancelationPolicy;

            // Here add all js from sections and fields
            @foreach ($sections as $section)
                @if ($section->conditions_js)
                    try {
                        {!! $section->conditions_js !!}
                    } catch (error) {
                        console.error('Section conditions_js error (section_id={{ $section->id }})', error);
                    }
                @endif
                @foreach ($section->fields as $field)
                    @if ($field->conditions_js)
                        try {
                            {!! $field->conditions_js !!}
                        } catch (error) {
                            console.error('Field conditions_js error (field_id={{ $field->id }}, section_id={{ $section->id }})', error);
                        }
                    @endif
                @endforeach
            @endforeach

            @foreach ($registrationFees as $registrationFee)
                @if ($registrationFee->conditions_js)
                    try {
                        {!! $registrationFee->conditions_js !!}
                    } catch (error) {
                        console.error('Registration fee conditions_js error (fee_id={{ $registrationFee->id }})', error);
                    }
                @endif
            @endforeach

            @foreach ($registrationFees as $registrationFee)
                @foreach ($registrationFee->sectionFields as $rField)
                    @if ($rField->conditions_js)
                        try {
                            {!! $rField->conditions_js !!}
                        } catch (error) {
                            console.error('Registration fee field conditions_js error (fee_id={{ $registrationFee->id }}, field_id={{ $rField->id }})', error);
                        }
                    @endif
                @endforeach
            @endforeach
            } finally {
                document.getElementById = originalGetElementById;
            }
        }

        // Adding event listener on element
        function addEventListeners(element) {
            if (element.tagName === 'INPUT' || element.tagName === 'TEXTAREA') {
                element.addEventListener('input', function() {
                    if (element.name) {
                        parseConditions();
                    }
                });
            }

            if (element.type === 'checkbox' || element.type === 'radio') {
                element.addEventListener('change', function() {
                    if (element.name) {
                        setTimeout(() => {
                            parseConditions();
                        }, 0);
                    }
                });
            }

            if (element.tagName === 'SELECT') {
                element.addEventListener('change', function() {
                    if (element.name) {
                        parseConditions();
                    }
                });
            }

            if (element.tagName === 'BUTTON') {
                element.addEventListener('click', function() {
                    if (element.name) {
                        parseConditions();
                    }
                });
            }
        }

        // Adding initial event listeners to elements
        document.querySelectorAll('input, textarea, select, button').forEach(addEventListeners);

        // Koristimo MutationObserver za praćenje novih elemenata u DOM-u
        const observer = new MutationObserver(function(mutationsList) {
            mutationsList.forEach(function(mutation) {
                mutation.addedNodes.forEach(function(node) {
                    if (node.nodeType === Node.ELEMENT_NODE) {
                        // Ako je novododati element input, textarea, select, ili button, dodajemo event listener
                        if (node.matches('input, textarea, select, button')) {
                            addEventListeners(node);
                        }

                        // Takođe proveravamo sve child elemente, u slučaju da se doda više njih
                        node.querySelectorAll('input, textarea, select, button').forEach(
                            addEventListeners);
                        bindDietaryConditionalListeners();
                        bindLetterInvitationConditionalListeners();
                        bindSponsorInformationConditionalListeners();
                        initPhoneMasks(node);
                    }
                });
                syncHiddenFieldState();
            });
        });

        // Pokrećemo observer na glavnom DOM čvoru
        observer.observe(document.body, {
            childList: true,
            subtree: true
        });

        // Add data-origin-required attribute to all required fields
        document.querySelectorAll('input[required], select[required], textarea[required]').forEach(elementRequired => {
            elementRequired.setAttribute('data-original-required', 'true');
        });
        generateCaptcha();
        initPhoneMasks(document);
        bindDietaryConditionalListeners();
        bindLetterInvitationConditionalListeners();
        bindSponsorInformationConditionalListeners();
        applyDietaryConditionalInputs();
        applyLetterInvitationConditionalInputs();
        parseConditions();
        syncHiddenFieldState();

        // Add event listener for form submit button
        const formSubmitButton = document.getElementById('formSubmit');
        const captchaRefreshButton = document.getElementById('captchaRefresh');
        const captchaInput = document.getElementById('userInput');
        const termsConsentInput = document.getElementById('termsConsent');

        function setSubmitButtonLoading(isLoading) {
            if (!formSubmitButton) {
                return;
            }
            formSubmitButton.classList.toggle('loading', !!isLoading);
            formSubmitButton.disabled = !!isLoading;
        }

        function updateSubmitStateWithTerms() {
            if (!formSubmitButton) {
                return;
            }
            if (!termsModuleEnabled) {
                formSubmitButton.disabled = false;
                return;
            }
            const isAccepted = !!termsConsentInput?.checked;
            formSubmitButton.disabled = !isAccepted;
        }

        if (captchaRefreshButton) {
            captchaRefreshButton.addEventListener('click', function() {
                generateCaptcha();
                if (captchaInput) {
                    captchaInput.value = '';
                    captchaInput.focus();
                }
            });
        }

        if (termsConsentInput) {
            termsConsentInput.addEventListener('change', function() {
                updateSubmitStateWithTerms();
            });
        }
        updateSubmitStateWithTerms();

        if (formSubmitButton) {
            formSubmitButton.addEventListener('click', function(event) {
                event.preventDefault();

                if (termsModuleEnabled && !termsConsentInput?.checked) {
                    alert('Please accept terms and conditions.');
                    updateSubmitStateWithTerms();
                    return;
                }

                // Prvo uklonimo required sa skrivenih polja
                hiddenFieldsRemoveRequired();
                updateRequiredActivitiesForSelectedFee();

                // Validiramo captcha pre nego što idemo na form submit
                if (validateCaptcha()) {
                    const clickAttendForm = document.getElementById('clickAttendForm');
                    if (clickAttendForm && clickAttendForm.reportValidity()) {
                        setSubmitButtonLoading(true);
                        clickAttendForm.submit();
                    }
                } else {
                    alert('Captcha does not match! Please try again.');
                    setSubmitButtonLoading(false);
                }
            });
        }

        // Remove required attribute from hidden fields
        function hiddenFieldsRemoveRequired() {
            syncHiddenFieldState();
        }

        // Generate random characters -----------------------------------------------------------------------------
        function generateCaptcha() {
            const characters = 'ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz0123456789';
            let captcha = '';
            for (let i = 0; i < 5; i++) {
                captcha += characters.charAt(Math.floor(Math.random() * characters.length));
            }
            document.getElementById('captcha').textContent = captcha;
            return captcha;
        }

        // Check if the input matches the captcha
        function validateCaptcha() {
            const captcha = document.getElementById('captcha').textContent;
            const userInput = document.getElementById('userInput').value;

            return userInput === captcha;
        }

        // Fallback in case another script empties captcha text after initialization.
        setTimeout(() => {
            const captchaEl = document.getElementById('captcha');
            if (captchaEl && !captchaEl.textContent.trim()) {
                generateCaptcha();
            }
        }, 100);

        // Registration Fee Global JS
        ['daily_ticket_1-5', 'daily_ticket_2-5'].forEach((legacyId) => {
            if (!document.getElementById(legacyId)) {
                const legacyInput = document.createElement('input');
                legacyInput.type = 'checkbox';
                legacyInput.id = legacyId;
                legacyInput.style.display = 'none';
                legacyInput.disabled = true;
                document.body.appendChild(legacyInput);
            }
        });

        try {
            {!! get_option('registrations_fee_global_js') !!}
        } catch (error) {
            console.error('registrations_fee_global_js execution error:', error);
        }

        window.addEventListener('DOMContentLoaded', function () {
            let entries = performance.getEntriesByType("navigation");
            if (entries.length > 0 && entries[0].type === "back_forward") {
                location.reload();
            }
        });
    </script>
    @endif
@endsection
