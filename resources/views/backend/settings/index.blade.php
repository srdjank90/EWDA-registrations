@extends('backend.layout.layout')

@section('page')
    <div class="container-fluid page-container">
        <form action="{{ route('backend.settings.save') }}" method="POST">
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

            <div class="content-box">
                <div class="row">
                    <div class="col-12 col-md-6">
                        <div class="form-group">
                            <label class="form-label" for="">APP Name</label>
                            <input type="text" class="form-control" name="app_name" value="{{ $settings['app_name'] }}">
                        </div>
                        <div class="form-group">
                            <label class="form-label" for="">APP return URL</label>
                            <input type="text" class="form-control" name="app_return_url"
                                value="{{ $settings['app_return_url'] }}">
                        </div>
                        <div class="form-group">
                            <label class="form-label" for="">APP Key Prefix</label>
                            <input type="text" class="form-control" name="registration_key_prefix"
                                value="{{ $settings['registration_key_prefix'] }}">
                        </div>
                        <div class="form-group">
                            <label class="form-label" for="">APP Full Name</label>
                            <input type="text" class="form-control" name="app_full_name"
                                value="{{ $settings['app_full_name'] }}">
                        </div>
                        <div class="form-group">
                            <label class="form-label" for="">APP Location</label>
                            <input type="text" class="form-control" name="app_location"
                                value="{{ $settings['app_location'] }}">
                        </div>
                    </div>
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

            <button type="submit" class="btn btn-default float-end"><i class="fa-regular fa-floppy-disk"></i> Save
                Changes</button>
        </form>
    </div>
@endsection
