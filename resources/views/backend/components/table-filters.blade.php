@php
    $status = request('status');
    $dateFrom = request('date_from'); // registered date from
    $dateTo = request('date_to'); // registered date to
    $paidFrom = request('paid_from');
    $paidTo = request('paid_to');
    $search = request('search');
    $idPrefix = $idPrefix ?? 'table-filters';

    $hasFilters = filled($status) || filled($dateFrom) || filled($dateTo) || filled($paidFrom) || filled($paidTo);
    $baseQuery = request()->query();

    $buildQueryUrl = function ($removeKey) use ($action, $baseQuery) {
        $query = $baseQuery;
        foreach ((array) $removeKey as $key) {
            unset($query[$key]);
        }

        return empty($query) ? $action : $action . '?' . http_build_query($query);
    };
@endphp

<div class="table-filter-wrapper mb-2" id="{{ $idPrefix }}">
    <form method="GET" action="{{ $action }}" class="table-filter-search">
        <input type="hidden" name="status" value="{{ $status }}">
        <input type="hidden" name="date_from" value="{{ $dateFrom }}">
        <input type="hidden" name="date_to" value="{{ $dateTo }}">
        <input type="hidden" name="paid_from" value="{{ $paidFrom }}">
        <input type="hidden" name="paid_to" value="{{ $paidTo }}">
        <input type="text" class="table-filter-search-input" name="search" value="{{ $search }}"
            placeholder="{{ $searchPlaceholder ?? 'Search by ID' }}">
        <button type="submit" class="table-filter-search-submit" aria-label="Search">
            <i class="fa-solid fa-magnifying-glass"></i>
        </button>
    </form>

    <div class="filter-chips d-flex align-items-center gap-2 flex-wrap">
        @if (filled($status))
            <div class="filter-chip">
                <span class="filter-chip-label">Status</span>
                <span class="filter-chip-operator">is</span>
                <button type="button" class="filter-chip-value" data-edit-filter="status">{{ $status }}</button>
                <a class="filter-chip-remove" href="{{ $buildQueryUrl('status') }}" aria-label="Remove status filter">&times;</a>
            </div>
        @endif
        @if (filled($dateFrom) || filled($dateTo))
            <div class="filter-chip">
                <span class="filter-chip-label">Registered</span>
                <button type="button" class="filter-chip-value" data-edit-filter="registered">
                    {{ $dateFrom ?: '...' }} → {{ $dateTo ?: '...' }}
                </button>
                <a class="filter-chip-remove" href="{{ $buildQueryUrl(['date_from', 'date_to']) }}"
                    aria-label="Remove registered date filter">&times;</a>
            </div>
        @endif
        @if (filled($paidFrom) || filled($paidTo))
            <div class="filter-chip">
                <span class="filter-chip-label">Payment</span>
                <button type="button" class="filter-chip-value" data-edit-filter="payment">
                    {{ $paidFrom ?: '...' }} → {{ $paidTo ?: '...' }}
                </button>
                <a class="filter-chip-remove" href="{{ $buildQueryUrl(['paid_from', 'paid_to']) }}"
                    aria-label="Remove payment date filter">&times;</a>
            </div>
        @endif
    </div>

    <div class="dropdown table-filter-dropdown">
        <button class="btn btn-default" type="button" data-bs-toggle="dropdown" data-bs-auto-close="false"
            aria-expanded="false">
            <i class="fa-solid fa-filter me-1"></i> Filter
        </button>
        <div class="dropdown-menu p-0">
            <div class="table-filter-menu-header">
                <span>Filters</span>
                <button type="button" class="table-filter-menu-close" aria-label="Close filter dropdown">&times;</button>
            </div>
            <form method="GET" action="{{ $action }}" class="table-filter-form" autocomplete="off">
                <input type="hidden" name="search" value="{{ $search }}">
                <div class="table-filter-step-list">
                    <button type="button" class="table-filter-step-item" data-filter-target="status">
                        <span>Status</span><i class="fa-solid fa-chevron-right"></i>
                    </button>
                    <button type="button" class="table-filter-step-item" data-filter-target="registered">
                        <span>Registered date</span><i class="fa-solid fa-chevron-right"></i>
                    </button>
                    <button type="button" class="table-filter-step-item" data-filter-target="payment">
                        <span>Payment date</span><i class="fa-solid fa-chevron-right"></i>
                    </button>
                </div>

                <div class="table-filter-step-value d-none" data-filter-panel="status">
                    <div class="table-filter-form-body">
                        <div class="form-group mb-0">
                            <label class="form-label mb-1">Status</label>
                            <select name="status" class="form-select">
                                <option value="">-- Choose --</option>
                                <option value="Pending" {{ $status === 'Pending' ? 'selected' : '' }}>Pending</option>
                                <option value="Completed" {{ $status === 'Completed' ? 'selected' : '' }}>Completed</option>
                                <option value="Canceled" {{ $status === 'Canceled' ? 'selected' : '' }}>Canceled</option>
                                <option value="Submitted" {{ $status === 'Submitted' ? 'selected' : '' }}>Submitted</option>
                                <option value="Submited" {{ $status === 'Submited' ? 'selected' : '' }}>Submited</option>
                            </select>
                        </div>
                    </div>
                </div>

                <div class="table-filter-step-value d-none" data-filter-panel="registered">
                    <div class="table-filter-form-body">
                        <div class="row g-2">
                            <div class="col-6">
                                <label class="form-label mb-1">From</label>
                                <input type="date" class="form-control" name="date_from" value="{{ $dateFrom }}">
                            </div>
                            <div class="col-6">
                                <label class="form-label mb-1">To</label>
                                <input type="date" class="form-control" name="date_to" value="{{ $dateTo }}">
                            </div>
                        </div>
                    </div>
                </div>

                <div class="table-filter-step-value d-none" data-filter-panel="payment">
                    <div class="table-filter-form-body">
                        <div class="row g-2">
                            <div class="col-6">
                                <label class="form-label mb-1">From</label>
                                <input type="date" class="form-control" name="paid_from" value="{{ $paidFrom }}">
                            </div>
                            <div class="col-6">
                                <label class="form-label mb-1">To</label>
                                <input type="date" class="form-control" name="paid_to" value="{{ $paidTo }}">
                            </div>
                        </div>
                    </div>
                </div>

                <div class="table-filter-form-footer">
                    <button type="button" class="btn btn-default w-100 table-filter-back d-none">
                        Back
                    </button>
                    @if ($hasFilters)
                        <a href="{{ $resetUrl }}" class="btn btn-default w-100">Reset</a>
                    @endif
                    <button type="submit" class="btn btn-primary w-100">Apply</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    if (!window.__tableFiltersInit) {
        window.__tableFiltersInit = true;
        document.addEventListener('DOMContentLoaded', function() {
            document.querySelectorAll('.table-filter-wrapper').forEach((wrapper) => {
                const listStep = wrapper.querySelector('.table-filter-step-list');
                const panels = wrapper.querySelectorAll('.table-filter-step-value');
                const backBtn = wrapper.querySelector('.table-filter-back');
                const stepButtons = wrapper.querySelectorAll('[data-filter-target]');
                const editButtons = wrapper.querySelectorAll('[data-edit-filter]');
                const dropdownButton = wrapper.querySelector('.table-filter-dropdown > button');
                const closeBtn = wrapper.querySelector('.table-filter-menu-close');
                const dropdownInstance = dropdownButton && window.bootstrap ? bootstrap.Dropdown.getOrCreateInstance(
                    dropdownButton) : null;

                const showList = () => {
                    listStep?.classList.remove('d-none');
                    panels.forEach((panel) => panel.classList.add('d-none'));
                    backBtn?.classList.add('d-none');
                };

                const showPanel = (target) => {
                    listStep?.classList.add('d-none');
                    panels.forEach((panel) => {
                        panel.classList.toggle('d-none', panel.dataset.filterPanel !== target);
                    });
                    backBtn?.classList.remove('d-none');
                };

                stepButtons.forEach((btn) => {
                    btn.addEventListener('click', () => showPanel(btn.dataset.filterTarget));
                });

                backBtn?.addEventListener('click', showList);
                closeBtn?.addEventListener('click', () => dropdownInstance?.hide());
                editButtons.forEach((btn) => {
                    btn.addEventListener('click', () => {
                        const target = btn.dataset.editFilter;
                        if (!target) return;
                        dropdownInstance?.show();
                        setTimeout(() => showPanel(target), 0);
                    });
                });

                const dropdown = wrapper.querySelector('.table-filter-dropdown');
                dropdown?.addEventListener('hidden.bs.dropdown', showList);
            });
        });
    }
</script>
