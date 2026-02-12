@extends('backend.layout.layout')

@section('page')
    <div class="container-fluid page-container">
        <form action="{{ route('backend.registrations.settings.save') }}" method="POST">
            @csrf

            <div class="page-header">
                <div>
                    <div class="page-title">Registrations Settings
                        <span class="count">settings</span>
                    </div>
                    <p class="page-desc">Here you can manage registrations</p>
                </div>
                <div>

                </div>
            </div>

            <ul class="nav nav-tabs" id="myTab" role="tablist">
                <li class="nav-item" role="presentation">
                    <button class="nav-link active" id="main-tab" data-bs-toggle="tab" data-bs-target="#main"
                        type="button" role="tab" aria-controls="main" aria-selected="true">Main</button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="export-tab" data-bs-toggle="tab" data-bs-target="#export" type="button"
                        role="tab" aria-controls="export" aria-selected="false">Export <span
                            class="status warning">Dev</span>
                    </button>
                </li>
            </ul>

            <div class="tab-content" id="registrationEmailsTabContent">

                <div class="tab-pane fade show active" id="main" role="tabpanel" aria-labelledby="main-tab">
                    <div class="content-box">
                        <div class="row">
                            <div class="col-6 col-md-2">
                                <div class="form-group">
                                    <label class="form-label">Registrations Per Page</label>
                                    <input type="number" min="5" max=100 class="form-control"
                                        name="registrations_per_page"
                                        value="{{ $registrationSettings['registrations_per_page'] }}">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="tab-pane fade" id="export" role="tabpanel" aria-labelledby="export-tab">
                    <div class="content-box">
                        Test
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-12 text-end">
                    <button type="submit" class="btn btn-default"><i class="fa-regular fa-floppy-disk"></i> Update
                    </button>
                </div>
            </div>

        </form>
    </div>

    <script>
        // Update the URL on tab change
        const tabElements = document.querySelectorAll('button[data-bs-toggle="tab"]');

        tabElements.forEach(tab => {
            tab.addEventListener('shown.bs.tab', function(event) {
                const targetId = event.target.getAttribute('data-bs-target').substring(1);
                const newUrl = `${window.location.pathname}?tab=${targetId}`;
                history.pushState(null, '', newUrl);
            });
        });

        // Activate tab based on URL parameter
        window.addEventListener('load', function() {
            const urlParams = new URLSearchParams(window.location.search);
            const activeTabId = urlParams.get('tab');
            if (activeTabId) {
                const targetTab = document.querySelector(`button[data-bs-target="#${activeTabId}"]`);
                if (targetTab) {
                    new bootstrap.Tab(targetTab).show();
                }
            }
        });
    </script>
@endsection
