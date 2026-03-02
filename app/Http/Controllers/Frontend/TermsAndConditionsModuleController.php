<?php

namespace App\Http\Controllers\Frontend;

class TermsAndConditionsModuleController extends FrontendController
{
    public function index()
    {
        return view('terms-and-conditions::frontend.index', [
            'termsAndConditionsContent' => (string) get_option('terms_and_conditions_content', ''),
        ]);
    }
}
