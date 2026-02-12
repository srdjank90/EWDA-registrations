@extends('backend.layout.layout')

@section('page')
    <div class="container-fluid page-container">

        <div class="page-header">
            <div>
                <div class="page-title">Registration Setup
                    <span class="count">development</span>
                </div>
                <p class="page-desc">Here you manage all your sections, fields and field conditions for registration</p>
            </div>
            <div>
                <a href="{{ route('backend.registrations.setup.sections.create') }}" class="btn btn-default">
                    <i class="fa-solid fa-circle-plus"></i>
                    Add Section
                </a>
            </div>
        </div>

        @foreach ($sections as $section)
            <div class="content-box section-setup">
                <div class="section-setup-header">
                    <div class="section-setup-title">
                        <span class="position">{{ $section->position }}</span> {{ $section->name }}
                        @if ($section->conditions_js !== '' && $section->conditions_js !== null)
                            <div>
                                <i style="font-size: 16px;" class="fa-brands fa-js"></i>
                            </div>
                        @endif

                        <a href="{{ route('backend.registrations.setup.sections.fields.create', $section->id) }}"
                            class="btn btn-default">
                            <i class="fa-solid fa-circle-plus"></i>
                            Add Field
                        </a>
                    </div>
                    <div class="section-setup-actions">
                        <a class="btn btn-icon"
                            href="{{ route('backend.registrations.setup.sections.edit', $section->id) }}"><i
                                class="fa-solid fa-pencil"></i></a>
                        <form action="{{ route('backend.registrations.setup.sections.destroy', $section) }}" method="POST"
                            style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-icon"
                                onclick="return confirm('Are you sure you want to delete this section?');"><i
                                    class="fa-regular fa-trash-can"></i></button>
                        </form>
                    </div>
                </div>
                <div class="section-fields container-fluid">
                    <div class="row">
                        @foreach ($section->fields as $field)
                            <div class="{{ $field->class }}" style="display: block!important">
                                <div class="setup-field-item">
                                    <div class="setup-field-item-header">
                                        <div class="setup-field-item-position">{{ $field->position }}</div>
                                        <a
                                            href="{{ route('backend.registrations.setup.sections.fields.edit', [$section->id, $field->id]) }}">
                                            {{ $field->name }}</a>
                                        @if ($field->conditions_js !== '' && $field->conditions_js !== null)
                                            <div>
                                                <i style="font-size: 14px;" class="fa-brands fa-js"></i>
                                            </div>
                                        @endif

                                    </div>
                                    <div class="setup-field-item-actions">
                                        <a class="btn btn-icon"
                                            href="{{ route('backend.registrations.setup.sections.fields.edit', [$section->id, $field->id]) }}"><i
                                                class="fa-solid fa-pencil"></i></a>
                                        <form
                                            action="{{ route('backend.registrations.setup.sections.fields.destroy', [$section->id, $field->id]) }}"
                                            method="POST" style="display:inline;">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-icon"
                                                onclick="return confirm('Are you sure you want to delete this field?');"><i
                                                    class="fa-regular fa-trash-can"></i></button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        @endforeach
    </div>
@endsection
