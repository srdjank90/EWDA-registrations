@extends('backend.layout.layout')

@section('page')
    <div class="container-fluid page-container">

        <div class="page-header">
            <div>
                <div class="page-title">Registration Fees Settings
                    <span class="count">settings</span>
                </div>
                <p class="page-desc">Here you can manage registration fee settings</p>
            </div>
            <div>

            </div>
        </div>
        <form action="{{ route('backend.registrations.fees.settings.update') }}" method="POST">
            @csrf
            <div class="content-box">
                <div class="row">
                    <div class="col-12 col-md-3">
                        <div class="form-group">
                            <label class="form-label" for="">Registrations Late Start Date</label>
                            <input type="date" class="form-control" name="registrations_late_start_date"
                                value="{{ $settings['registrations_late_start_date'] }}">
                        </div>

                    </div>
                    <div class="col-12 col-md-9">
                        <!-- Conditions JS -->
                        <div class="form-group">
                            <label class="form-label" for="registrations_fee_global_js">Global JavaScript For
                                Registrations</label>
                            <textarea class="form-control" name="registrations_fee_global_js" id="registrations_fee_global_js" cols="30"
                                rows="3">{{ $settings['registrations_fee_global_js'] ?? '' }}</textarea>
                        </div>
                    </div>
                    <div class="col-12 text-end">
                        <button type="submit" class="btn btn-default"><i class="fa-regular fa-floppy-disk"></i> Update
                        </button>
                    </div>

                </div>
            </div>
        </form>
    </div>
    <script>
        var conditionJsEditor = CodeMirror.fromTextArea(document.getElementById('registrations_fee_global_js'), {
            lineNumbers: true,
            mode: 'javascript',
            theme: 'dracula',
            tabSize: 2,
            indentUnit: 2,
            lineWrapping: true
        });
    </script>
@endsection
