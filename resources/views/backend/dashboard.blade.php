@extends('backend.layout.layout')

@section('page')
    <div class="container-fluid page-container">

        <div class="page-header">
            <div>
                <div class="page-title">Welcome, {{ Auth::user()->name }}
                </div>
                <p class="page-desc">This is today's overview for registrations</p>
            </div>
            <div>
                <button class="btn btn-default d-none"><i class="fa-solid fa-file-csv"></i> Download CSV</button>
            </div>
        </div>

        <div class="row">
            <div class="col-md-8">
                <div class="content-box" style="margin: 0;">
                    <div class="dashboard-widget">
                        <div class="widget-header">
                            <div class="widget-title">Weekly Registrations & Payments</div>
                            <div class="widget-actions">
                                <div class="d-flex align-items-center gap-2">
                                    <a class="btn btn-default"
                                        href="{{ route('backend.dashboard', ['week_start' => \Carbon\Carbon::parse($data['weekStart'])->subWeek()->toDateString()]) }}">
                                        <i class="fa-solid fa-chevron-left"></i>
                                    </a>
                                    <form method="GET" action="{{ route('backend.dashboard') }}" class="d-flex gap-2">
                                        <input type="date" class="form-control" name="week_start"
                                            value="{{ $data['weekStart'] }}">
                                    </form>
                                    <a class="btn btn-default"
                                        href="{{ route('backend.dashboard', ['week_start' => \Carbon\Carbon::parse($data['weekStart'])->addWeek()->toDateString()]) }}">
                                        <i class="fa-solid fa-chevron-right"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                        <div class="widget-body" style="min-height: 315px; display: flex; flex-direction: column;">
                            <div>
                                <div class="widget-desc">
                                    Week:
                                    {{ \Carbon\Carbon::parse($data['weekStart'])->format('D d M') }} -
                                    {{ \Carbon\Carbon::parse($data['weekEnd'])->format('D d M') }}
                                </div>
                            </div>
                            <div style="flex: 1; width: 100%; margin-top: 16px; min-height: 315px;">
                                <canvas id="weeklyRegistrationsChart" style="width: 100%; height: 100%;"></canvas>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="row g-3" style="margin-bottom: 0;">
                    <div class="col-6">
                        <div class="content-box" style="padding: 10px; margin: 0;">
                            <div class="dashboard-widget">
                                <div class="widget-header" style="margin-bottom: 8px; justify-content: center;">
                                    <div class="widget-title" style="font-size: 13px; color: #f39c12; text-align: center;">
                                        <i class="fa-regular fa-hourglass-half me-2"></i> Pending registrations
                                    </div>
                                </div>
                                <div class="widget-body" style="justify-content: center;">
                                    <div class="widget-value" style="font-size: 22px; color: #f39c12; text-align: center;">
                                        <span class="count-up" data-count="{{ $data['pendingRegistrationsCount'] }}">0</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="content-box" style="padding: 10px; margin: 0;">
                            <div class="dashboard-widget">
                                <div class="widget-header" style="margin-bottom: 8px; justify-content: center;">
                                    <div class="widget-title" style="font-size: 13px; color: #27ae60; text-align: center;">
                                        <i class="fa-solid fa-circle-check me-2"></i> Registered
                                    </div>
                                </div>
                                <div class="widget-body" style="justify-content: center;">
                                    <div class="widget-value" style="font-size: 22px; color: #27ae60; text-align: center;">
                                        <span class="count-up" data-count="{{ $data['completedRegistrationsCount'] }}">0</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    @if ($data['membershipModuleActive'])
                        <div class="col-6">
                            <div class="content-box" style="padding: 10px; margin: 0;">
                                <div class="dashboard-widget">
                                    <div class="widget-header" style="margin-bottom: 8px; justify-content: center;">
                                        <div class="widget-title"
                                            style="font-size: 13px; color: #f39c12; text-align: center;">
                                            <i class="fa-regular fa-id-card me-2"></i> Pending memberships
                                        </div>
                                    </div>
                                    <div class="widget-body" style="justify-content: center;">
                                        <div class="widget-value"
                                            style="font-size: 22px; color: #f39c12; text-align: center;">
                                            <span class="count-up"
                                                data-count="{{ $data['pendingMembershipsCount'] }}">0</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="content-box" style="padding: 10px; margin: 0;">
                                <div class="dashboard-widget">
                                    <div class="widget-header" style="margin-bottom: 8px; justify-content: center;">
                                        <div class="widget-title"
                                            style="font-size: 13px; color: #27ae60; text-align: center;">
                                            <i class="fa-solid fa-user-group me-2"></i> Members
                                        </div>
                                    </div>
                                    <div class="widget-body" style="justify-content: center;">
                                        <div class="widget-value"
                                            style="font-size: 22px; color: #27ae60; text-align: center;">
                                            <span class="count-up"
                                                data-count="{{ $data['completedMembershipsCount'] }}">0</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endif
                </div>
                <div class="content-box" style="margin-top: 18px; padding-top: 14px; border-top: 2px solid #eef2f7;">
                    <div class="dashboard-widget">
                        <div class="widget-header">
                            <div class="widget-title">Latest registrations</div>
                        </div>
                        <div class="widget-body" style="display: flex; flex-direction: column; align-items: stretch;">
                            @if ($data['latestRegistrations']->isNotEmpty())
                                @foreach ($data['latestRegistrations'] as $registration)
                                    <a class="d-flex align-items-center justify-content-between text-decoration-none py-2 border-bottom w-100"
                                        href="{{ route('backend.registrations.edit', $registration['id']) }}">
                                        <div class="d-flex align-items-center gap-2" style="min-width: 0;">
                                            <span style="font-size: 14px; font-weight: 600; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; max-width: 180px;">
                                                {{ $registration['name'] }}
                                            </span>
                                            <span class="text-muted" style="font-size: 11px; white-space: nowrap;">
                                                {{ $registration['created_at']->format('d M Y H:i') }}
                                            </span>
                                        </div>
                                        <div class="text-end">
                                            @php
                                                $statusClass = 'info';
                                                if ($registration['status'] === 'Completed') {
                                                    $statusClass = 'success';
                                                } elseif ($registration['status'] === 'Pending') {
                                                    $statusClass = 'warning';
                                                } elseif ($registration['status'] === 'Canceled') {
                                                    $statusClass = 'danger';
                                                }
                                            @endphp
                                            <span class="status {{ $statusClass }}">{{ $registration['status'] }}</span>
                                            <span class="status success">{{ $registration['price'] }}</span>
                                        </div>
                                    </a>
                                @endforeach
                                <div class="mt-2 w-100">
                                    <a class="text-muted text-decoration-none d-inline-block"
                                        style="font-size: 12px;"
                                        href="{{ route('backend.registrations.index') }}">
                                        View all registrations
                                    </a>
                                </div>
                            @else
                                <div class="widget-desc">No registrations yet.</div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
@section('script')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            document.querySelectorAll('.count-up').forEach((el) => {
                const target = parseInt(el.getAttribute('data-count'), 10) || 0;
                const duration = 800;
                const startTime = performance.now();

                const tick = (now) => {
                    const progress = Math.min((now - startTime) / duration, 1);
                    const value = Math.floor(progress * target);
                    el.textContent = value.toString();
                    if (progress < 1) {
                        requestAnimationFrame(tick);
                    } else {
                        el.textContent = target.toString();
                    }
                };

                requestAnimationFrame(tick);
            });
        });

        const ctx3 = document.getElementById('weeklyRegistrationsChart').getContext('2d');
        const weeklyRegistrationsChart = new Chart(ctx3, {
            type: 'line',
            data: {
                labels: {!! json_encode($data['weeklyRegistrations']['labels']) !!},
                datasets: [{
                    label: 'Registrations',
                    data: {!! json_encode($data['weeklyRegistrations']['counts']) !!},
                    borderColor: 'rgb(75, 192, 192)',
                    backgroundColor: 'rgba(75, 192, 192, 0.15)',
                    fill: true,
                    tension: 0.35,
                    yAxisID: 'y',
                    pointRadius: 3
                }, {
                    label: 'Payments (€)',
                    data: {!! json_encode($data['weeklyRegistrations']['payments']) !!},
                    borderColor: 'rgb(255, 99, 132)',
                    backgroundColor: 'rgba(255, 99, 132, 0.15)',
                    fill: true,
                    tension: 0.35,
                    yAxisID: 'y1',
                    pointRadius: 3
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    x: {
                        display: true
                    },
                    y: {
                        display: true,
                        beginAtZero: true,
                        position: 'left',
                        ticks: {
                            precision: 0,
                            stepSize: 1
                        }
                    },
                    y1: {
                        display: true,
                        beginAtZero: true,
                        position: 'right',
                        grid: {
                            drawOnChartArea: false
                        }
                    }
                },
                plugins: {
                    legend: {
                        display: true
                    },
                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                if (context.dataset.label === 'Payments (€)') {
                                    return `${context.dataset.label}: ${context.parsed.y} €`;
                                }
                                return `${context.dataset.label}: ${context.parsed.y}`;
                            }
                        }
                    }
                }
            }
        });
    </script>
@endsection
