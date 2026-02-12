@extends('frontend.layout.layout')
@section('page')
    <div class="container d-flex justify-content-center align-items-center flex-column">
        <img src="/assets/images/banner.png" alt="">
        <h2 class="text-center mt-3">{!! get_option('app_full_name') !!}</h2>
        <h2 class="text-center mt-3">ENDOCRINOLOGY / ENDOKRINOLOGIJA</h2>
        <p class="text-center">{!! get_option('app_location') !!}</p>
        <br>
        <h4 class="text-center">ONLINE REGISTRATION FORM/ONLINE REGISTRACIONA FORMA</h4>
        <p class="text-center"></p>
        <p class="text-end"></p>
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
    </div>
    <form id="clickAttendForm" action="{{ route('registration.submit') }}" class="mt-3" enctype="multipart/form-data"
        method="POST" style="min-height: 800px">
        @csrf
        <div class="container">
            <div class="row">
                @foreach ($sections as $section)
                    <section class="{{ !$section->is_initial_visible ? 'd-none' : '' }}" id="{{ $section->selector }}">
                        <div class="card">
                            <div class="card-body">
                                <h3>{{ $section->name }}</h3>
                                @if ($section->description)
                                    <p>{{ $section->description }}</p>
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
            <div class="row d-flex justify-content-center align-items-center">

                <div class="col-12 col-lg-12 col-md-12 mb-2 captcha-wrapper">
                    <div class="gap-3">
                        <label for="captcha">Match the characters/Upiši karaktere: </label>
                        <span id="captcha" class="fw-bold fs-4"></span>
                        <input type="text" id="userInput" required>
                    </div>
                </div>
                <div class="col-12 col-lg-2 col-md-2 mb-3 form-submit-wrapper">
                    <input type="hidden" name="total_price_reg" id="total_price">
                    <input type="hidden" name="price_text_reg" id="price_text">
                    <input type="submit" value="Continue/Nastavi" class="btn btn-primary submit-btn float-end"
                        id="formSubmit">
                </div>

            </div>
        </div>

    </form>

@endsection

@section('scripts')
    <script>
        const formData = {};
        @foreach ($sections as $section)
            let {{ $section->selector }} = document.getElementById('{{ $section->selector }}');
        @endforeach

        // Remove required attribute from hidden fields on submit
        const form = document.querySelector('form');
        form.addEventListener('submit', function(event) {
            syncHiddenFieldState();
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
                    formData.price_text += `${label} + `;
                } else if (element.tagName === 'OPTION' && element.selected) {
                    formData.total_price += price;
                    formData.price_text += `${label} + `;
                }
                // Za elemente koji nisu checkbox, radio, ili <option>
                else if (!element.type) {
                    formData.total_price += price;
                    formData.price_text += `${label} + `;
                }
            });

            formData.price_text = formData.price_text.slice(0, -3);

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

            console.log(formData)
            syncHiddenFieldState();

            conditionsJS();
        }

        // Conditions from Registration Fees, Sections, and Fields
        function conditionsJS() {
            // Here add all js from sections and fields
            @foreach ($sections as $section)
                @if ($section->conditions_js)
                    {!! $section->conditions_js !!}
                @endif
                @foreach ($section->fields as $field)
                    @if ($field->conditions_js)
                        {!! $field->conditions_js !!}
                    @endif
                @endforeach
            @endforeach

            @foreach ($registrationFees as $registrationFee)
                @if ($registrationFee->conditions_js)
                    {!! $registrationFee->conditions_js !!}
                @endif
            @endforeach

            @foreach ($registrationFees as $registrationFee)
                @foreach ($registrationFee->sectionFields as $rField)
                    @if ($rField->conditions_js)
                        {!! $rField->conditions_js !!}
                    @endif
                @endforeach
            @endforeach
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
        syncHiddenFieldState();

        // Add event listener for form submit button
        document.getElementById('formSubmit').addEventListener('click', function(event) {
            event.preventDefault();

            // Prvo uklonimo required sa skrivenih polja
            hiddenFieldsRemoveRequired();

            // Validiramo captcha pre nego što idemo na form submit
            if (validateCaptcha()) {
                setTimeout(function() {
                    if (document.getElementById('clickAttendForm').reportValidity()) {
                        document.getElementById('clickAttendForm').submit();
                    }
                }, 1000);
            } else {
                alert('Captcha does not match! Please try again.');
            }
        });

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

        generateCaptcha();

        // Registration Fee Global JS
        {!! get_option('registrations_fee_global_js') !!}

        window.addEventListener('DOMContentLoaded', function () {
            let entries = performance.getEntriesByType("navigation");
            if (entries.length > 0 && entries[0].type === "back_forward") {
                location.reload();
            }
        });
    </script>
@endsection
