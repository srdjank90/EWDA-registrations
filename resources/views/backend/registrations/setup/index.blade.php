@extends('backend.layout.layout')

@section('page')
    <div class="container-fluid page-container">
        <style>
            .setup-v2-layout {
                display: grid;
                grid-template-columns: 246px 1fr;
                gap: 16px;
                width: 100%;
            }

            .setup-v2-palette {
                position: sticky;
                top: 12px;
                align-self: start;
                width: 246px;
            }

            .setup-v2-palette-item {
                border: 1px solid #d8dde6;
                border-radius: 16px;
                padding: 10px 12px;
                background: #fff;
                display: flex;
                align-items: center;
                gap: 8px;
                cursor: grab;
                user-select: none;
            }

            .setup-v2-palette-item.palette-disabled {
                opacity: .5;
                cursor: not-allowed;
            }

            .setup-v2-section {
                border: 1px dashed #cfd5df;
                border-radius: 24px;
                background: #fff;
            }

            .setup-v2-section.sortable-ghost,
            .setup-v2-field-item.sortable-ghost {
                opacity: .45;
            }

            .setup-v2-section-header {
                display: flex;
                align-items: flex-start;
                justify-content: space-between;
                padding: 12px 14px;
                border-bottom: 1px solid #edf1f5;
            }

            .setup-v2-fields-grid {
                min-height: 76px;
                padding: 12px;
            }

            .setup-v2-field-item {
                margin-bottom: 12px;
            }

            .setup-v2-field-box {
                border: 1px solid #dde3ec;
                border-radius: 16px;
                background: #f8fafc;
                padding: 10px;
                min-height: 74px;
            }

            .setup-v2-empty {
                border: 1px dashed #d3d9e2;
                border-radius: 16px;
                padding: 14px;
                text-align: center;
                color: #6c7483;
                background: #fafbfd;
            }

            .setup-v2-action-btn {
                width: 22px;
                height: 22px;
                border-radius: 50% !important;
                display: inline-flex;
                align-items: center;
                justify-content: center;
                padding: 0;
                font-size: 11px;
            }

            .setup-v2-actions {
                display: inline-flex;
                align-items: center;
                gap: 4px;
            }

            .setup-v2-section-name {
                font-size: 1.2rem;
                line-height: 1.2;
            }

            .setup-v2-frontend-hidden-icon {
                font-size: .8em;
            }

            .setup-v2-required-circle {
                width: 18px;
                height: 18px;
                border-radius: 50%;
                background: #dc3545;
                color: #fff;
                display: inline-flex;
                align-items: center;
                justify-content: center;
                font-size: 11px;
                font-weight: 700;
                line-height: 1;
                text-transform: lowercase;
            }

            .setup-export-list {
                list-style: none;
                margin: 0;
                padding: 0;
            }

            .setup-export-item {
                border: 1px solid #d9dee8;
                border-radius: 14px;
                background: #fff;
                padding: 10px 12px;
                display: flex;
                align-items: center;
                justify-content: space-between;
                gap: 12px;
                margin-bottom: 10px;
            }

            .setup-export-handle {
                cursor: grab;
                color: #7b8494;
                padding: 2px 4px;
            }

            .setup-export-item.sortable-ghost {
                opacity: .5;
            }

            @media (max-width: 991.98px) {
                .setup-v2-layout {
                    grid-template-columns: 1fr;
                }

                .setup-v2-palette {
                    position: static;
                    width: 100%;
                }
            }
        </style>

        <div class="page-header">
            <div>
                <div class="page-title">Registration Setup <span class="count">v2</span></div>
                <p class="page-desc">Manage form structure and registrations export columns.</p>
            </div>
        </div>

        <ul class="nav nav-tabs mb-3" id="registrationSetupTabs" role="tablist">
            <li class="nav-item" role="presentation">
                <button class="nav-link active" id="tab-builder-btn" data-bs-toggle="tab"
                    data-bs-target="#tab-builder" type="button" role="tab" aria-controls="tab-builder"
                    aria-selected="true">
                    Form Builder
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link" id="tab-export-btn" data-bs-toggle="tab" data-bs-target="#tab-export"
                    type="button" role="tab" aria-controls="tab-export" aria-selected="false">
                    Export Columns
                </button>
            </li>
        </ul>

        <div class="tab-content">
            <div class="tab-pane fade show active" id="tab-builder" role="tabpanel" aria-labelledby="tab-builder-btn">
                <div class="setup-v2-layout">
                    <div class="content-box setup-v2-palette">
                        <h6 class="mb-2">Palette</h6>
                        <p class="text-muted small mb-3">Add section first, then add fields inside sections.</p>

                        <div class="d-flex flex-column gap-2 mb-3" id="setupSectionPalette">
                            <div class="setup-v2-palette-item" data-kind="section">
                                <i class="fa-solid fa-layer-group text-primary"></i>
                                <span>Section</span>
                            </div>
                        </div>

                        <div class="border-top pt-3">
                            <h6 class="mb-2">Fields</h6>
                            <div class="d-flex flex-column gap-2" id="setupFieldPalette">
                                <div class="setup-v2-palette-item" data-kind="field" data-field-type="text">
                                    <i class="fa-solid fa-i-cursor text-success"></i>
                                    <span>Input Field</span>
                                </div>
                                <div class="setup-v2-palette-item" data-kind="field" data-field-type="number">
                                    <i class="fa-solid fa-hashtag text-warning"></i>
                                    <span>Number Field</span>
                                </div>
                                <div class="setup-v2-palette-item" data-kind="field" data-field-type="phone">
                                    <i class="fa-solid fa-phone text-primary"></i>
                                    <span>Phone</span>
                                </div>
                                <div class="setup-v2-palette-item" data-kind="field" data-field-type="countries">
                                    <i class="fa-solid fa-earth-europe text-info"></i>
                                    <span>Countries</span>
                                </div>
                                <div class="setup-v2-palette-item" data-kind="field" data-field-type="email">
                                    <i class="fa-solid fa-envelope text-secondary"></i>
                                    <span>Email</span>
                                </div>
                                <div class="setup-v2-palette-item" data-kind="field" data-field-type="checkbox">
                                    <i class="fa-solid fa-square-check text-success"></i>
                                    <span>Checkbox</span>
                                </div>
                                <div class="setup-v2-palette-item" data-kind="field" data-field-type="radio">
                                    <i class="fa-regular fa-circle-dot text-primary"></i>
                                    <span>Radio Button</span>
                                </div>
                                <div class="setup-v2-palette-item" data-kind="field" data-field-type="activities">
                                    <i class="fa-solid fa-list-check text-info"></i>
                                    <span>Activities</span>
                                </div>
                                <div class="setup-v2-palette-item" data-kind="field" data-field-type="payment-options">
                                    <i class="fa-solid fa-money-check-dollar text-warning"></i>
                                    <span>Payment Method</span>
                                </div>
                                <div class="setup-v2-palette-item" data-kind="field" data-field-type="textarea">
                                    <i class="fa-solid fa-align-left text-dark"></i>
                                    <span>Textarea</span>
                                </div>
                                <div class="setup-v2-palette-item" data-kind="field" data-field-type="placeholder">
                                    <i class="fa-solid fa-paragraph text-primary"></i>
                                    <span>Placeholder</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="content-box">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <h5 class="mb-0">Setup Canvas</h5>
                            <small class="text-muted">Drop section, then drop fields into section.</small>
                        </div>

                        <div id="setupSectionsBoard" class="d-flex flex-column gap-3">
                            @forelse ($sections as $section)
                                <div class="setup-v2-section" data-section-id="{{ $section->id }}">
                                    <div class="setup-v2-section-header">
                                        <div class="d-flex align-items-start gap-2">
                                            <span class="text-muted"><i class="fa-solid fa-grip-vertical"></i></span>
                                            <div>
                                                <strong class="setup-v2-section-name">{{ $section->name }}</strong>
                                                @if ($section->description)
                                                    <div class="small text-muted">{{ $section->description }}</div>
                                                @endif
                                            </div>
                                        </div>
                                        <div class="setup-v2-actions">
                                            <a class="btn btn-default btn-icon setup-v2-action-btn"
                                                href="{{ route('backend.registrations.setup.sections.edit', $section->id) }}">
                                                <i class="fa-solid fa-gear"></i>
                                            </a>
                                            <form action="{{ route('backend.registrations.setup.sections.destroy', $section) }}"
                                                method="POST">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-default btn-icon setup-v2-action-btn"
                                                    onclick="return confirm('Delete this section and all fields?');">
                                                    <i class="fa-regular fa-trash-can"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </div>

                                    <div class="row setup-v2-fields-grid setup-v2-fields-dropzone"
                                        data-section-id="{{ $section->id }}">
                                        @foreach ($section->fields as $field)
                                            <div class="{{ $field->class ?: 'col-md-6' }} setup-v2-field-item"
                                                data-field-id="{{ $field->id }}"
                                                data-col-class="{{ $field->class ?: 'col-md-6' }}">
                                                <div class="setup-v2-field-box">
                                                    <div class="d-flex justify-content-between align-items-start gap-2">
                                                        <div>
                                                            <div class="fw-semibold d-flex align-items-center gap-1">
                                                                <span>{{ $field->label ?: $field->name }}</span>
                                                                @if (!$field->display_registration_view || !$field->active)
                                                                    <span class="text-muted setup-v2-frontend-hidden-icon"
                                                                        data-bs-toggle="tooltip"
                                                                        data-bs-title="Not visible on frontend"
                                                                        data-bs-placement="top">
                                                                        <i class="fa-regular fa-eye-slash"></i>
                                                                    </span>
                                                                @endif
                                                                @if ($field->required)
                                                                    <span class="setup-v2-required-circle"
                                                                        data-bs-toggle="tooltip" data-bs-title="Required"
                                                                        data-bs-placement="top">r</span>
                                                                @endif
                                                            </div>
                                                            <div class="small text-muted">
                                                                {{ $field->name }} | {{ $field->input_type }}
                                                            </div>
                                                        </div>
                                                        <div class="setup-v2-actions">
                                                            <a class="btn btn-default btn-icon setup-v2-action-btn"
                                                                href="{{ route('backend.registrations.setup.sections.fields.edit', [$section->id, $field->id]) }}">
                                                                <i class="fa-solid fa-gear"></i>
                                                            </a>
                                                            <form
                                                                action="{{ route('backend.registrations.setup.sections.fields.destroy', [$section->id, $field->id]) }}"
                                                                method="POST">
                                                                @csrf
                                                                @method('DELETE')
                                                                <button type="submit"
                                                                    class="btn btn-default btn-icon setup-v2-action-btn"
                                                                    onclick="return confirm('Delete this field?');">
                                                                    <i class="fa-regular fa-trash-can"></i>
                                                                </button>
                                                            </form>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            @empty
                                <div class="setup-v2-empty" id="setupEmptyCanvas">Drop a Section from the left palette to
                                    start.</div>
                            @endforelse
                        </div>
                    </div>
                </div>
            </div>

            <div class="tab-pane fade" id="tab-export" role="tabpanel" aria-labelledby="tab-export-btn">
                <div class="content-box">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <div>
                            <h5 class="mb-1">Export Columns</h5>
                            <p class="text-muted mb-0">Check columns to include in export and drag to change order.</p>
                        </div>
                        <div class="d-flex gap-2">
                            <button type="button" class="btn btn-default" id="exportColumnsSelectAll">Select all</button>
                            <button type="button" class="btn btn-default" id="exportColumnsResetDefault">Reset
                                default</button>
                            <button type="button" class="btn btn-primary" id="exportColumnsSave">Save</button>
                        </div>
                    </div>

                    <div class="alert alert-success d-none" id="exportColumnsSavedAlert">Export columns saved.</div>
                    <div class="alert alert-danger d-none" id="exportColumnsErrorAlert"></div>

                    <ul class="setup-export-list" id="exportColumnsList">
                        @foreach ($exportColumns as $column)
                            <li class="setup-export-item" data-key="{{ $column['key'] }}"
                                data-default-position="{{ $column['position'] }}"
                                data-default-selected="{{ $column['selected'] ? '1' : '0' }}">
                                <div class="d-flex align-items-center gap-2">
                                    <span class="setup-export-handle"><i class="fa-solid fa-grip-vertical"></i></span>
                                    <div>
                                        <div class="fw-semibold">{{ $column['label'] }}</div>
                                        <div class="small text-muted">
                                            {{ $column['key'] }} @if (!empty($column['section']))
                                                | {{ $column['section'] }}
                                            @endif
                                        </div>
                                    </div>
                                </div>
                                <div class="form-check m-0">
                                    <input class="form-check-input export-column-checkbox" type="checkbox"
                                        @checked($column['selected'])>
                                </div>
                            </li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </div>
    </div>

@endsection

@section('script')
    <script>
        (function() {
            const sectionPalette = document.getElementById('setupSectionPalette');
            const fieldPalette = document.getElementById('setupFieldPalette');
            const sectionsBoard = document.getElementById('setupSectionsBoard');
            const emptyCanvas = document.getElementById('setupEmptyCanvas');
            const csrf = @json(csrf_token());
            const sectionPaletteStoreRoute = @json(route('backend.registrations.setup.sections.palette.store'));
            const fieldPaletteStoreRoute = @json(route('backend.registrations.setup.fields.palette.store'));
            const sectionReorderRoute = @json(route('backend.registrations.setup.reorder.sections'));
            const fieldReorderRoute = @json(route('backend.registrations.setup.reorder.fields'));
            const exportColumnsSaveRoute = @json(route('backend.registrations.setup.export-columns.save'));
            const sectionDestroyTemplate = @json(route('backend.registrations.setup.sections.destroy', '__ID__'));
            const fieldDestroyTemplate = @json(route('backend.registrations.setup.sections.fields.destroy', ['__SECTION__', '__FIELD__']));
            const sectionEditTemplate = @json(route('backend.registrations.setup.sections.edit', '__ID__'));
            const fieldEditTemplate = @json(route('backend.registrations.setup.sections.fields.edit', ['__SECTION__', '__FIELD__']));
            const exportColumnsList = document.getElementById('exportColumnsList');
            const exportColumnsSaveBtn = document.getElementById('exportColumnsSave');
            const exportColumnsSelectAllBtn = document.getElementById('exportColumnsSelectAll');
            const exportColumnsResetBtn = document.getElementById('exportColumnsResetDefault');
            const exportColumnsSavedAlert = document.getElementById('exportColumnsSavedAlert');
            const exportColumnsErrorAlert = document.getElementById('exportColumnsErrorAlert');

            function headersJson() {
                return {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': csrf,
                };
            }

            function updatePaletteState() {
                const hasSections = sectionsBoard.querySelectorAll('.setup-v2-section').length > 0;
                const hasPaymentMethodField = sectionsBoard.querySelectorAll('.setup-v2-field-item [data-input-type="payment-options"]').length > 0;
                fieldPalette.querySelectorAll('.setup-v2-palette-item').forEach(item => {
                    const isPaymentPaletteItem = item.dataset.fieldType === 'payment-options';
                    const shouldDisable = !hasSections || (isPaymentPaletteItem && hasPaymentMethodField);
                    item.classList.toggle('palette-disabled', shouldDisable);
                });
                if (hasSections && emptyCanvas) {
                    emptyCanvas.remove();
                }
            }

            function sectionTemplate(section) {
                return `
                    <div class="setup-v2-section" data-section-id="${section.id}">
                        <div class="setup-v2-section-header">
                            <div class="d-flex align-items-start gap-2">
                                <span class="text-muted"><i class="fa-solid fa-grip-vertical"></i></span>
                                <div>
                                    <strong class="setup-v2-section-name">${section.name}</strong>
                                    ${section.description ? `<div class="small text-muted">${section.description}</div>` : ''}
                                </div>
                            </div>
                            <div class="setup-v2-actions">
                                <a class="btn btn-default btn-icon setup-v2-action-btn" href="${sectionEditTemplate.replace('__ID__', section.id)}">
                                    <i class="fa-solid fa-gear"></i>
                                </a>
                                <form action="${sectionDestroyTemplate.replace('__ID__', section.id)}" method="POST">
                                    <input type="hidden" name="_token" value="${csrf}">
                                    <input type="hidden" name="_method" value="DELETE">
                                    <button type="submit" class="btn btn-default btn-icon setup-v2-action-btn" onclick="return confirm('Delete this section and all fields?');">
                                        <i class="fa-regular fa-trash-can"></i>
                                    </button>
                                </form>
                            </div>
                        </div>
                        <div class="row setup-v2-fields-grid setup-v2-fields-dropzone" data-section-id="${section.id}"></div>
                    </div>
                `;
            }

            function fieldTemplate(sectionId, field) {
                const fieldDestroyUrl = fieldDestroyTemplate.replace('__SECTION__', sectionId).replace('__FIELD__', field.id);
                const fieldEditUrl = fieldEditTemplate.replace('__SECTION__', sectionId).replace('__FIELD__', field.id);
                return `
                    <div class="${field.class || 'col-md-6'} setup-v2-field-item" data-field-id="${field.id}" data-col-class="${field.class || 'col-md-6'}">
                        <div class="setup-v2-field-box">
                            <div class="d-flex justify-content-between align-items-start gap-2">
                                <div>
                                    <div class="fw-semibold d-flex align-items-center gap-1">
                                        <span>${field.label || field.name}</span>
                                        ${(!field.display_registration_view || !field.active) ? '<span class="text-muted setup-v2-frontend-hidden-icon" data-bs-toggle="tooltip" data-bs-title="Not visible on frontend" data-bs-placement="top"><i class="fa-regular fa-eye-slash"></i></span>' : ''}
                                        ${field.required ? '<span class="setup-v2-required-circle" data-bs-toggle="tooltip" data-bs-title="Required" data-bs-placement="top">r</span>' : ''}
                                    </div>
                                    <div class="small text-muted">${field.name} | ${field.input_type}</div>
                                </div>
                                <div class="setup-v2-actions">
                                    <a class="btn btn-default btn-icon setup-v2-action-btn" href="${fieldEditUrl}">
                                        <i class="fa-solid fa-gear"></i>
                                    </a>
                                    <form action="${fieldDestroyUrl}" method="POST">
                                        <input type="hidden" name="_token" value="${csrf}">
                                        <input type="hidden" name="_method" value="DELETE">
                                        <button type="submit" class="btn btn-default btn-icon setup-v2-action-btn" onclick="return confirm('Delete this field?');">
                                            <i class="fa-regular fa-trash-can"></i>
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                `;
            }

            function bindSectionSortables() {
                new Sortable(sectionPalette, {
                    group: {
                        name: 'setupSectionPalette',
                        pull: 'clone',
                        put: false,
                    },
                    sort: false,
                    animation: 150,
                    draggable: '.setup-v2-palette-item[data-kind="section"]',
                });

                new Sortable(sectionsBoard, {
                    group: {
                        name: 'setupSectionPalette',
                        pull: true,
                        put: true,
                    },
                    animation: 150,
                    draggable: '.setup-v2-section, .setup-v2-palette-item[data-kind="section"]',
                    handle: '.setup-v2-section-header',
                    onAdd: async function(evt) {
                        const item = evt.item;
                        if (!item.classList.contains('setup-v2-palette-item')) {
                            return;
                        }
                        item.remove();
                        await createSectionFromPalette();
                    },
                    onEnd: function(evt) {
                        if (!evt.item.classList.contains('setup-v2-palette-item')) {
                            persistSectionOrder();
                        }
                    },
                });
            }

            async function createSectionFromPalette() {
                const response = await fetch(sectionPaletteStoreRoute, {
                    method: 'POST',
                    headers: headersJson(),
                    body: JSON.stringify({}),
                });
                if (!response.ok) {
                    return;
                }

                const json = await response.json();
                sectionsBoard.insertAdjacentHTML('beforeend', sectionTemplate(json.section));
                initFieldDropzones();
                initRequiredTooltips(sectionsBoard);
                updatePaletteState();
                persistSectionOrder();
            }

            function initFieldPalette() {
                new Sortable(fieldPalette, {
                    group: {
                        name: 'setupFieldsPalettePool',
                        pull: 'clone',
                        put: false,
                    },
                    sort: false,
                    animation: 150,
                    draggable: '.setup-v2-palette-item[data-kind="field"]',
                });
            }

            function initFieldDropzones() {
                document.querySelectorAll('.setup-v2-fields-dropzone').forEach(zone => {
                    if (zone.dataset.bound === '1') {
                        return;
                    }
                    zone.dataset.bound = '1';

                    new Sortable(zone, {
                        group: {
                            name: 'setupFieldsPool',
                            pull: true,
                            put: ['setupFieldsPool', 'setupFieldsPalettePool'],
                        },
                        animation: 150,
                        draggable: '.setup-v2-field-item, .setup-v2-palette-item[data-kind="field"]',
                        onMove: function(evt) {
                            return evt.to && evt.to.classList && evt.to.classList.contains('setup-v2-fields-dropzone');
                        },
                        onAdd: async function(evt) {
                            const item = evt.item;
                            if (!item.classList.contains('setup-v2-palette-item')) {
                                window.setTimeout(() => persistFieldOrder(), 0);
                                return;
                            }

                            if (item.classList.contains('palette-disabled')) {
                                item.remove();
                                return;
                            }

                            const sectionId = evt.to.dataset.sectionId;
                            const type = item.dataset.fieldType;
                            item.remove();

                            const field = await createFieldFromPalette(sectionId, type);
                            if (!field) {
                                return;
                            }

                            evt.to.insertAdjacentHTML('beforeend', fieldTemplate(sectionId, field));
                            initRequiredTooltips(evt.to);
                            updatePaletteState();
                            persistFieldOrder();
                        },
                        onEnd: function(evt) {
                        },
                        onUpdate: function(evt) {
                            if (!evt.item.classList.contains('setup-v2-palette-item')) {
                                window.setTimeout(() => persistFieldOrder(), 0);
                            }
                        },
                    });
                });
            }

            async function createFieldFromPalette(sectionId, type) {
                const response = await fetch(fieldPaletteStoreRoute, {
                    method: 'POST',
                    headers: headersJson(),
                    body: JSON.stringify({
                        section_id: Number(sectionId),
                        type,
                    }),
                });

                if (!response.ok) {
                    return null;
                }

                const json = await response.json();
                return json.field;
            }

            function persistSectionOrder() {
                const sections = [...sectionsBoard.querySelectorAll('.setup-v2-section')].map(item => Number(item.dataset.sectionId));
                fetch(sectionReorderRoute, {
                    method: 'POST',
                    headers: headersJson(),
                    body: JSON.stringify({
                        sections,
                    }),
                });
            }

            function persistFieldOrder() {
                const sections = [...sectionsBoard.querySelectorAll('.setup-v2-fields-dropzone')].map(zone => ({
                    section_id: Number(zone.dataset.sectionId),
                    field_ids: [...zone.querySelectorAll('.setup-v2-field-item')].map(item => Number(item.dataset.fieldId)),
                }));

                fetch(fieldReorderRoute, {
                    method: 'POST',
                    headers: headersJson(),
                    body: JSON.stringify({
                        sections,
                    }),
                }).catch(() => {});
            }

            function collectExportColumnsPayload() {
                if (!exportColumnsList) {
                    return [];
                }

                return [...exportColumnsList.querySelectorAll('.setup-export-item')].map((item, index) => ({
                    key: item.dataset.key,
                    selected: !!(item.querySelector('.export-column-checkbox') && item.querySelector('.export-column-checkbox').checked),
                    position: index + 1,
                }));
            }

            function showExportColumnsError(message) {
                if (!exportColumnsErrorAlert) {
                    return;
                }
                exportColumnsErrorAlert.textContent = message || 'Failed to save export columns.';
                exportColumnsErrorAlert.classList.remove('d-none');
            }

            function hideExportColumnsAlerts() {
                if (exportColumnsSavedAlert) {
                    exportColumnsSavedAlert.classList.add('d-none');
                }
                if (exportColumnsErrorAlert) {
                    exportColumnsErrorAlert.classList.add('d-none');
                }
            }

            async function saveExportColumns() {
                hideExportColumnsAlerts();
                const columns = collectExportColumnsPayload();
                if (!columns.some(column => column.selected)) {
                    showExportColumnsError('At least one column must be selected.');
                    return;
                }

                const response = await fetch(exportColumnsSaveRoute, {
                    method: 'POST',
                    headers: headersJson(),
                    body: JSON.stringify({ columns }),
                });

                if (!response.ok) {
                    let errorMessage = 'Failed to save export columns.';
                    try {
                        const json = await response.json();
                        if (json && json.message) {
                            errorMessage = json.message;
                        }
                    } catch (error) {}

                    showExportColumnsError(errorMessage);
                    return;
                }

                if (exportColumnsSavedAlert) {
                    exportColumnsSavedAlert.classList.remove('d-none');
                }
            }

            function resetExportColumnsToDefault() {
                if (!exportColumnsList) {
                    return;
                }

                const items = [...exportColumnsList.querySelectorAll('.setup-export-item')];
                items.sort((a, b) => Number(a.dataset.defaultPosition) - Number(b.dataset.defaultPosition));
                items.forEach(item => {
                    const checkbox = item.querySelector('.export-column-checkbox');
                    if (checkbox) {
                        checkbox.checked = item.dataset.defaultSelected === '1';
                    }
                    exportColumnsList.appendChild(item);
                });
            }

            function initExportColumnsUI() {
                if (!exportColumnsList) {
                    return;
                }

                new Sortable(exportColumnsList, {
                    animation: 150,
                    handle: '.setup-export-handle',
                    draggable: '.setup-export-item',
                });

                if (exportColumnsSaveBtn) {
                    exportColumnsSaveBtn.addEventListener('click', saveExportColumns);
                }
                if (exportColumnsSelectAllBtn) {
                    exportColumnsSelectAllBtn.addEventListener('click', () => {
                        exportColumnsList.querySelectorAll('.export-column-checkbox').forEach(checkbox => {
                            checkbox.checked = true;
                        });
                    });
                }
                if (exportColumnsResetBtn) {
                    exportColumnsResetBtn.addEventListener('click', resetExportColumnsToDefault);
                }
            }

            function initRequiredTooltips(scope) {
                if (typeof bootstrap === 'undefined') {
                    return;
                }
                (scope || document).querySelectorAll('[data-bs-toggle=\"tooltip\"]').forEach(el => {
                    bootstrap.Tooltip.getOrCreateInstance(el);
                });
            }

            bindSectionSortables();
            initFieldPalette();
            initFieldDropzones();
            initRequiredTooltips(document);
            updatePaletteState();
            initExportColumnsUI();
        })();
    </script>
@endsection
