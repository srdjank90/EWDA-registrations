@props([
    'columns' => [],
    'rows' => collect(),
    'emptyText' => 'No records found.',
    'tableClass' => 'table',
    'paginationView' => 'pagination::bootstrap-4',
])

@php
    $isPaginator = $rows instanceof \Illuminate\Contracts\Pagination\Paginator ||
        $rows instanceof \Illuminate\Contracts\Pagination\LengthAwarePaginator;

    $isEmpty = method_exists($rows, 'isEmpty') ? $rows->isEmpty() : count($rows) === 0;
    $total = $isPaginator && method_exists($rows, 'total') ? $rows->total() : (is_countable($rows) ? count($rows) : 0);
    $from = $isPaginator && method_exists($rows, 'firstItem') ? $rows->firstItem() : ($total > 0 ? 1 : 0);
    $to = $isPaginator && method_exists($rows, 'lastItem') ? $rows->lastItem() : $total;
@endphp

<div class="backend-table-wrapper">
    @if ($isEmpty)
        <p class="text-muted mb-0">{{ $emptyText }}</p>
    @else
        <table class="{{ $tableClass }}">
            <thead>
                <tr>
                    @foreach ($columns as $column)
                        @php
                            $isString = is_string($column);
                            $label = $isString ? $column : ($column['label'] ?? '');
                            $class = $isString ? '' : ($column['class'] ?? '');
                            $width = $isString ? null : ($column['width'] ?? null);
                        @endphp
                        <th @if ($class) class="{{ $class }}" @endif @if ($width) width="{{ $width }}" @endif>
                            {{ $label }}
                        </th>
                    @endforeach
                </tr>
            </thead>
            <tbody>
                {{ $slot }}
            </tbody>
        </table>

        <div class="d-flex justify-content-between align-items-center table-list-footer">
            <div class="text-muted small">
                Showing {{ $from }}-{{ $to }} of {{ $total }}
            </div>
            @if ($isPaginator && method_exists($rows, 'links'))
                <div>
                    {{ $rows->links($paginationView) }}
                </div>
            @endif
        </div>
    @endif
</div>
