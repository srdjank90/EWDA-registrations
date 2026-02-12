@extends('backend.layout.layout')
@section('page')
    <div class="container-fluid page-container">

        <div class="page-header">
            <div class="page-header-content">
                <div class="page-title">New registration section <span class="count">new</span>
                </div>
                <p class="page-desc">Create new registration section for your registration form</p>
            </div>
            <div class="page-header-actions">

            </div>
        </div>

        <form action="{{ route('backend.registrations.setup.sections.store') }}" class="row" method="POST">
            <div class="col-12 col-md-6">
                @csrf
                @method('PUT')
                <!-- Name -->
                <div class="form-group">
                    <label class="form-label" for="name">Name</label>
                    <input type="text" name="name" class="form-control" id="name" required value="">
                </div>
                <!-- Selector -->
                <div class="form-group">
                    <label class="form-label" for="selector">Selector</label>
                    <input type="text" class="form-control" name="selector" class="" id="selector">
                </div>
                <!-- Description -->
                <div class="form-group">
                    <label class="form-label" for="name">Description</label>
                    <textarea name="description" class="form-control" id="description"></textarea>
                </div>
                <!-- Position -->
                <div class="form-group">
                    <label class="form-label" for="position">Position</label>
                    <input type="number" class="form-control" min="0" max="100" name="position" value="0"
                        class="" id="position" required>
                </div>
                <!-- Is Initial Visible -->
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" name="is_initial_visible" value="1"
                        id="is_initial_visible" />
                    <label class="form-check-label" for="is_initial_visible" data-bs-toggle="tooltip"
                        data-bs-placement="top" title="If checked, this section will be visible when the form is loaded">
                        Initialy visible
                    </label>
                </div>
            </div>

            <div class="col-12 col-md-6">
                <!-- Conditions JS -->
                <div class="form-group">
                    <label class="form-label" for="conditions_js">Conditions JS</label>
                    <textarea name="conditions_js" id="conditions_js"></textarea>
                </div>
                <button type="submit" class="btn btn-default float-end"><i class="fa-regular fa-floppy-disk"></i> Create
                    Section</button>
            </div>
        </form>
    </div>
    <script>
        var conditionJsEditor = CodeMirror.fromTextArea(document.getElementById('conditions_js'), {
            lineNumbers: true,
            mode: 'javascript',
            tabSize: 2,
            indentUnit: 2,
            lineWrapping: true,
        });
    </script>
@endsection
