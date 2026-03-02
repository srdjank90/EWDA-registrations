@extends('frontend.layout.layout')
@section('page')
<div class="container d-flex justify-content-center align-items-center flex-column">
    <img src="{{ get_option('app_logo', '/assets/images/all-logo.png') }}" alt="">
    <h2 class="text-center mt-3">{!! get_option('app_full_name') !!}</h2>
    <br>
    <h4 class="text-center">MEMBERSHIP FEE/ČLANARINA</h4>
    <p class="text-center"></p>
</div>
<form id="clickAttendForm" action="{{ route('membership.submit') }}" class="mt-3" enctype="multipart/form-data"
    method="POST" style="min-height: 800px">
    @csrf
    <div class="container">
        <div class="row">

            <section class="">
                <div class="card">
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-5 mb-3">
                                <div class="form-group">
                                    <label for="first_name" class="form-label">First Name/Ime</label>
                                    <input type="text" class="form-control" name="first_name" id="first_name"
                                        required>
                                </div>
                            </div>
                            <div class="col-md-4 mb-3">
                                <div class="form-group">
                                    <label for="last_name" class="form-label">Last Name/Prezime</label>
                                    <input type="text" class="form-control" name="last_name" id="last_name" required>
                                </div>
                            </div>
                            <div class="col-md-3 mb-3">
                                <div class="form-group">
                                    <label for="register_number" class="form-label">License number/Broj
                                        licence</label>
                                    <input type="text" class="form-control" name="register_number"
                                        id="register_number">
                                </div>
                            </div>
                            <div class="col-md-10 mb-3">
                                <div class="form-group">
                                    <label for="institution" class="form-label">Institution, Company/Institucija,
                                        Kompanija</label>
                                    <input type="text" class="form-control" name="institution" id="institution"
                                        required>
                                </div>
                            </div>
                            <div class="col-md-2 mb-3">
                                <div class="form-group">
                                    <label for="pib" class="form-label">VAT/PIB</label>
                                    <input type="text" class="form-control" name="pib" id="pib" required>
                                </div>
                            </div>

                            <div class="col-md-5 mb-3">
                                <div class="form-group">
                                    <label for="address" class="form-label">Address/Adresa</label>
                                    <input type="text" class="form-control" name="address" id="address" required>
                                </div>
                            </div>
                            <div class="col-md-2 mb-3">
                                <div class="form-group">
                                    <label for="city" class="form-label">City/Grad</label>
                                    <input type="text" class="form-control" name="city" id="city" required>
                                </div>
                            </div>
                            <div class="col-md-3 mb-3">
                                <div class="form-group">
                                    <label for="postal_code" class="form-label">Postal Code/Poštanski broj</label>
                                    <input type="text" class="form-control" name="postal_code" id="postal_code"
                                        required>
                                </div>
                            </div>
                            <div class="col-md-2 mb-3">
                                <label class="form-label" for="country">Country/Država</label>
                                <select class="form-select" required="" type="text" name="country" id="country"
                                    data-original-required="true">
                                    <option value="">Select/Izaberi</option>
                                    <option value="Afghanistan">Afghanistan</option>
                                    <option value="Albania">Albania</option>
                                    <option value="Algeria">Algeria</option>
                                    <option value="Andorra">Andorra</option>
                                    <option value="Angola">Angola</option>
                                    <option value="Antigua and Barbuda">Antigua and Barbuda</option>
                                    <option value="Argentina">Argentina</option>
                                    <option value="Armenia">Armenia</option>
                                    <option value="Australia">Australia</option>
                                    <option value="Austria">Austria</option>
                                    <option value="Azerbaijan">Azerbaijan</option>
                                    <option value="Bahamas">Bahamas</option>
                                    <option value="Bahrain">Bahrain</option>
                                    <option value="Bangladesh">Bangladesh</option>
                                    <option value="Barbados">Barbados</option>
                                    <option value="Belarus">Belarus</option>
                                    <option value="Belgium">Belgium</option>
                                    <option value="Belize">Belize</option>
                                    <option value="Benin">Benin</option>
                                    <option value="Bhutan">Bhutan</option>
                                    <option value="Bolivia">Bolivia</option>
                                    <option value="Bosnia and Herzegovina">Bosnia and Herzegovina</option>
                                    <option value="Botswana">Botswana</option>
                                    <option value="Brazil">Brazil</option>
                                    <option value="Brunei">Brunei</option>
                                    <option value="Bulgaria">Bulgaria</option>
                                    <option value="Burkina Faso">Burkina Faso</option>
                                    <option value="Burundi">Burundi</option>
                                    <option value="Cambodia">Cambodia</option>
                                    <option value="Cameroon">Cameroon</option>
                                    <option value="Canada">Canada</option>
                                    <option value="Cape Verde">Cape Verde</option>
                                    <option value="Central African Republic">Central African Republic</option>
                                    <option value="Chad">Chad</option>
                                    <option value="Chile">Chile</option>
                                    <option value="China">China</option>
                                    <option value="Colombia">Colombia</option>
                                    <option value="Comoros">Comoros</option>
                                    <option value="Congo-Brazzaville">Congo-Brazzaville</option>
                                    <option value="Congo-Kinshasa">Congo-Kinshasa</option>
                                    <option value="Costa Rica">Costa Rica</option>
                                    <option value="Croatia">Croatia</option>
                                    <option value="Cuba">Cuba</option>
                                    <option value="Cyprus">Cyprus</option>
                                    <option value="Czech Republic">Czech Republic</option>
                                    <option value="Côte d'Ivoire">Côte d'Ivoire</option>
                                    <option value="Democratic People's Republic of Korea">Democratic People's Republic
                                        of Korea</option>
                                    <option value="Democratic Republic of the Congo">Democratic Republic of the Congo
                                    </option>
                                    <option value="Denmark">Denmark</option>
                                    <option value="Djibouti">Djibouti</option>
                                    <option value="Dominica">Dominica</option>
                                    <option value="Dominican Republic">Dominican Republic</option>
                                    <option value="East Timor">East Timor</option>
                                    <option value="Ecuador">Ecuador</option>
                                    <option value="Egypt">Egypt</option>
                                    <option value="El Salvador">El Salvador</option>
                                    <option value="Equatorial Guinea">Equatorial Guinea</option>
                                    <option value="Eritrea">Eritrea</option>
                                    <option value="Estonia">Estonia</option>
                                    <option value="Eswatini">Eswatini</option>
                                    <option value="Ethiopia">Ethiopia</option>
                                    <option value="Fiji">Fiji</option>
                                    <option value="Finland">Finland</option>
                                    <option value="France">France</option>
                                    <option value="Gabon">Gabon</option>
                                    <option value="Gambia">Gambia</option>
                                    <option value="Georgia">Georgia</option>
                                    <option value="Germany">Germany</option>
                                    <option value="Ghana">Ghana</option>
                                    <option value="Greece">Greece</option>
                                    <option value="Grenada">Grenada</option>
                                    <option value="Guatemala">Guatemala</option>
                                    <option value="Guinea">Guinea</option>
                                    <option value="Guinea-Bissau">Guinea-Bissau</option>
                                    <option value="Guyana">Guyana</option>
                                    <option value="Haiti">Haiti</option>
                                    <option value="Honduras">Honduras</option>
                                    <option value="Hungary">Hungary</option>
                                    <option value="Iceland">Iceland</option>
                                    <option value="India">India</option>
                                    <option value="Indonesia">Indonesia</option>
                                    <option value="Iran">Iran</option>
                                    <option value="Iraq">Iraq</option>
                                    <option value="Ireland">Ireland</option>
                                    <option value="Israel">Israel</option>
                                    <option value="Italy">Italy</option>
                                    <option value="Jamaica">Jamaica</option>
                                    <option value="Japan">Japan</option>
                                    <option value="Jordan">Jordan</option>
                                    <option value="Kazakhstan">Kazakhstan</option>
                                    <option value="Kenya">Kenya</option>
                                    <option value="Kiribati">Kiribati</option>
                                    <option value="Kosovo*">Kosovo*</option>
                                    <option value="Kuwait">Kuwait</option>
                                    <option value="Kyrgyzstan">Kyrgyzstan</option>
                                    <option value="Laos">Laos</option>
                                    <option value="Latvia">Latvia</option>
                                    <option value="Lebanon">Lebanon</option>
                                    <option value="Lesotho">Lesotho</option>
                                    <option value="Liberia">Liberia</option>
                                    <option value="Libya">Libya</option>
                                    <option value="Liechtenstein">Liechtenstein</option>
                                    <option value="Lithuania">Lithuania</option>
                                    <option value="Luxembourg">Luxembourg</option>
                                    <option value="Madagascar">Madagascar</option>
                                    <option value="Malawi">Malawi</option>
                                    <option value="Malaysia">Malaysia</option>
                                    <option value="Maldives">Maldives</option>
                                    <option value="Mali">Mali</option>
                                    <option value="Malta">Malta</option>
                                    <option value="Marshall Islands">Marshall Islands</option>
                                    <option value="Mauritania">Mauritania</option>
                                    <option value="Mauritius">Mauritius</option>
                                    <option value="Mexico">Mexico</option>
                                    <option value="Micronesia">Micronesia</option>
                                    <option value="Moldova">Moldova</option>
                                    <option value="Monaco">Monaco</option>
                                    <option value="Mongolia">Mongolia</option>
                                    <option value="Montenegro">Montenegro</option>
                                    <option value="Morocco">Morocco</option>
                                    <option value="Mozambique">Mozambique</option>
                                    <option value="Myanmar">Myanmar</option>
                                    <option value="Namibia">Namibia</option>
                                    <option value="Nauru">Nauru</option>
                                    <option value="Nepal">Nepal</option>
                                    <option value="Netherlands">Netherlands</option>
                                    <option value="New Zealand">New Zealand</option>
                                    <option value="Nicaragua">Nicaragua</option>
                                    <option value="Niger">Niger</option>
                                    <option value="Nigeria">Nigeria</option>
                                    <option value="North Korea">North Korea</option>
                                    <option value="North Macedonia">North Macedonia</option>
                                    <option value="Norway">Norway</option>
                                    <option value="Oman">Oman</option>
                                    <option value="Pakistan">Pakistan</option>
                                    <option value="Palau">Palau</option>
                                    <option value="Palestine">Palestine</option>
                                    <option value="Panama">Panama</option>
                                    <option value="Papua New Guinea">Papua New Guinea</option>
                                    <option value="Paraguay">Paraguay</option>
                                    <option value="Peru">Peru</option>
                                    <option value="Philippines">Philippines</option>
                                    <option value="Poland">Poland</option>
                                    <option value="Portugal">Portugal</option>
                                    <option value="Qatar">Qatar</option>
                                    <option value="Romania">Romania</option>
                                    <option value="Russia">Russia</option>
                                    <option value="Rwanda">Rwanda</option>
                                    <option value="Samoa">Samoa</option>
                                    <option value="San Marino">San Marino</option>
                                    <option value="Sao Tome and Principe">Sao Tome and Principe</option>
                                    <option value="Saudi Arabia">Saudi Arabia</option>
                                    <option value="Senegal">Senegal</option>
                                    <option value="Srbija">Srbija</option>
                                    <option value="Seychelles">Seychelles</option>
                                    <option value="Sierra Leone">Sierra Leone</option>
                                    <option value="Singapore">Singapore</option>
                                    <option value="Slovakia">Slovakia</option>
                                    <option value="Slovenia">Slovenia</option>
                                    <option value="Solomon Islands">Solomon Islands</option>
                                    <option value="Somalia">Somalia</option>
                                    <option value="South Africa">South Africa</option>
                                    <option value="South Korea">South Korea</option>
                                    <option value="South Sudan">South Sudan</option>
                                    <option value="Spain">Spain</option>
                                    <option value="Sri Lanka">Sri Lanka</option>
                                    <option value="St. Kitts and Nevis">St. Kitts and Nevis</option>
                                    <option value="St. Lucia">St. Lucia</option>
                                    <option value="St. Vincent and the Grenadines">St. Vincent and the Grenadines
                                    </option>
                                    <option value="Sudan">Sudan</option>
                                    <option value="Suriname">Suriname</option>
                                    <option value="Sweden">Sweden</option>
                                    <option value="Switzerland">Switzerland</option>
                                    <option value="Syria">Syria</option>
                                    <option value="Tajikistan">Tajikistan</option>
                                    <option value="Tanzania">Tanzania</option>
                                    <option value="Timor-Leste">Timor-Leste</option>
                                    <option value="Thailand">Thailand</option>
                                    <option value="Togo">Togo</option>
                                    <option value="Tokelau">Tokelau</option>
                                    <option value="Tonga">Tonga</option>
                                    <option value="Trinidad and Tobago">Trinidad and Tobago</option>
                                    <option value="Tunisia">Tunisia</option>
                                    <option value="Turkey">Turkey</option>
                                    <option value="Turkmenistan">Turkmenistan</option>
                                    <option value="Tuvalu">Tuvalu</option>
                                    <option value="Uganda">Uganda</option>
                                    <option value="Ukraine">Ukraine</option>
                                    <option value="United Arab Emirates">United Arab Emirates</option>
                                    <option value="United Kingdom">United Kingdom</option>
                                    <option value="United States of America">United States of America</option>
                                    <option value="Uruguay">Uruguay</option>
                                    <option value="Uzbekistan">Uzbekistan</option>
                                    <option value="Vanuatu">Vanuatu</option>
                                    <option value="Vatican City">Vatican City</option>
                                    <option value="Venezuela">Venezuela</option>
                                    <option value="Vietnam">Vietnam</option>
                                    <option value="Yemen">Yemen</option>
                                    <option value="Zambia">Zambia</option>
                                    <option value="Zimbabwe">Zimbabwe</option>
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <div class="form-group">
                                    <label for="phone" class="form-label">Phone/Telefon (00123-45-67890)</label>
                                    <input type="text" class="form-control" name="phone" id="phone"
                                        required>
                                </div>
                            </div>
                            <div class="col-md-6 mb-3">
                                <div class="form-group">
                                    <label for="email" class="form-label">Email Address/Email adresa</label>
                                    <input type="email" class="form-control" name="email" id="email"
                                        required>
                                </div>
                            </div>
                            <div class="col-md-12 mt-4">
                                <h4>Membership fee 2026 - 50 € <br>
                                    Članarina za 2026. - 6000 rsd</h4> <br>
                                <p>
                                    Članarina važi za ovu godinu do 31.12.2026. <br>
                                    The membership is valid for this year until December 31, 2026
                                </p>
                                <input type="hidden" class="form-control" name="payment_method" id="payment_method"
                                    value="bank">
                                <input type="hidden" class="form-control" name="price" id="price"
                                    value="50">
                            </div>
                        </div>
                    </div>
                </div>
            </section>

        </div>
    </div>

    <div class="container" id="confirmSection">
        <div class="row d-flex justify-content-center align-items-center">
            {{-- <div class="col-12 col-lg-12 col-md-12 mb-2">
                    <div class="form-check">
                        <input class="form-check-input" id="confirmPrivacyPolicy" type="checkbox" value="">
                        <label class="form-check-label" for="confirmPrivacyPolicy">
                            I have read and I accept the <a target="_blank" href="{{ route('terms') }}"> terms and
            conditions/</a>
            Pročitao sam i slažem se sa <a target="_blank" href="{{ route('terms') }}"> odredbama i
                uslovima</a>*
            </label>
        </div>
    </div> --}}
    <div class="col-12 col-lg-12 col-md-12 mb-2">
        <div class="gap-3">
            <label for="captcha">Match the characters: </label>
            <span id="captcha" class="fw-bold fs-4"></span>
            <input type="text" id="userInput" required style="width: 100px;">
        </div>
    </div>
    <div class="col-12 col-lg-2 col-md-2 mb-3">
        <input type="submit" value="Continue" class="btn btn-primary submit-btn float-end"
            id="formSubmit">
    </div>
    </div>
    </div>

</form>
@endsection

@section('scripts')
<script>
    // Enable submit button when privacy policy is checked
    /* document.getElementById('confirmPrivacyPolicy').addEventListener('change', function() {
        document.getElementById('formSubmit').disabled = !this.checked;
    }); */

    // Add event listener for form submit button
    document.getElementById('formSubmit').addEventListener('click', function(event) {
        event.preventDefault();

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
</script>
@endsection