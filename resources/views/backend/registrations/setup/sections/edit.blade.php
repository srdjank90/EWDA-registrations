@extends('backend.layout.layout')

@section('page')
    <div class="container-fluid page-container">

        <div class="page-header">
            <div class="page-header-content">
                <div class="page-title">Edit section <span class="count">{{ $section->name }}</span>
                </div>
                <p class="page-desc">Edit section details in this section</p>
            </div>
            <div class="page-header-actions">

            </div>
        </div>

        <form action="{{ route('backend.registrations.setup.sections.update', $section->id) }}" class="row" method="POST">
            <div class="col-12 col-md-6">
                @csrf
                @method('PUT')
                <!-- Name -->
                <div class="form-group">
                    <label class="form-label" for="name">Name</label>
                    <input type="text" name="name" class="form-control" id="name" required
                        value="{{ $section->name }}">
                </div>
                <!-- Selector -->
                <div class="form-group">
                    <label class="form-label" for="selector">Selector</label>
                    <input type="text" class="form-control" name="selector" class="" id="selector"
                        value="{{ $section->selector }}">
                </div>
                <!-- Description -->
                <div class="form-group">
                    <label class="form-label" for="name">Description</label>
                    <textarea name="description" class="form-control" id="description">{{ $section->description }}</textarea>
                </div>
                <!-- Position -->
                <div class="form-group">
                    <label class="form-label" for="position">Position</label>
                    <input type="number" class="form-control" min="0" max="100" name="position"
                        value="{{ $section->position }}" class="" id="position" required>
                </div>
                <!-- Is Initial Visible -->
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" name="is_initial_visible" value="1"
                        id="is_initial_visible"
                        {{ old('is_initial_visible', $section->is_initial_visible) ? 'checked' : '' }} />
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
                    <textarea name="conditions_js" id="conditions_js">{{ $section->conditions_js }}</textarea>
                </div>
                <button type="submit" class="btn btn-default float-end"><i class="fa-regular fa-floppy-disk"></i> Update
                    Section</button>
            </div>
        </form>

        @if ($errors->any())
            <div class="response-errors">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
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
