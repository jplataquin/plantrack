<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Component Performance Distribution - {{ $user->name }}</title>

    <link rel="dns-prefetch" href="//fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=orbitron:600,800,900|rajdhani:600,700|nunito:400,600,700" rel="stylesheet">
    @vite(['resources/sass/app.scss', 'resources/js/app.js'])

    <style>
        body {
            background-color: #0d0a1a;
            color: #ffffff;
            font-family: 'Nunito', sans-serif;
        }

        .print-container {
            max-width: 900px;
            margin: 0 auto;
        }

        .card-print {
            background: #120f24;
            border: 1px solid rgba(0, 240, 255, 0.35);
            border-radius: 12px;
        }

        .stat-box {
            background: rgba(255, 255, 255, 0.04);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 8px;
            padding: 0.75rem 1rem;
        }

        .table-print {
            color: #ffffff;
            margin-bottom: 0;
        }

        .table-print th {
            font-family: 'Rajdhani', sans-serif;
            text-transform: uppercase;
            font-size: 0.8rem;
            letter-spacing: 0.5px;
            color: #a0aec0;
            border-bottom: 1px solid rgba(255, 255, 255, 0.15);
            padding: 0.75rem;
        }

        .table-print td {
            border-bottom: 1px solid rgba(255, 255, 255, 0.08);
            padding: 0.85rem 0.75rem;
            vertical-align: middle;
        }

        @media print {
            .no-print {
                display: none !important;
            }

            body {
                background: #ffffff !important;
                color: #000000 !important;
                padding: 0 !important;
            }

            .print-container {
                max-width: 100% !important;
                width: 100% !important;
                margin: 0 !important;
                padding: 0 !important;
            }

            .card-print {
                background: #ffffff !important;
                border: 1px solid #cbd5e1 !important;
                color: #000000 !important;
                box-shadow: none !important;
            }

            .stat-box {
                background: #f8fafc !important;
                border: 1px solid #e2e8f0 !important;
                color: #000000 !important;
            }

            .text-white {
                color: #000000 !important;
            }

            .text-muted {
                color: #64748b !important;
            }

            .table-print {
                color: #000000 !important;
            }

            .table-print th {
                color: #475569 !important;
                border-bottom: 2px solid #cbd5e1 !important;
            }

            .table-print td {
                color: #000000 !important;
                border-bottom: 1px solid #e2e8f0 !important;
            }

            .progress {
                background-color: #e2e8f0 !important;
                border: 1px solid #cbd5e1 !important;
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }

            .progress-bar {
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }

            .print-avatar {
                -webkit-print-color-adjust: exact !important;
                print-color-adjust: exact !important;
            }
        }
    </style>
</head>
<body class="py-4">
    <div class="print-container px-3">
        <!-- Utility Actions (Hidden during print) -->
        <div class="d-flex justify-content-between align-items-center mb-3 no-print">
            <a href="javascript:window.close()" class="btn btn-outline-secondary btn-sm font-rajdhani fw-bold">
                <i class="bi bi-x-lg me-1"></i> CLOSE TAB
            </a>
            <div class="d-flex gap-2">
                <button type="button" onclick="window.print()" class="btn btn-neon-cyan text-black btn-sm font-rajdhani fw-bold px-3">
                    <i class="bi bi-printer me-1"></i> PRINT
                </button>
            </div>
        </div>

        <!-- Main Printable Report Card -->
        <div class="card-print p-4">
            <!-- Header -->
            <div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-2 pb-3 mb-3 border-bottom border-secondary">
                <div>
                    <div class="d-flex align-items-center gap-2 mb-1">
                        <i class="bi bi-grid-3x3-gap-fill text-neon-orange fs-4"></i>
                        <span class="font-orbitron fw-bold fs-5 tracking-wider">PLAN<span class="text-neon-cyan">TRACK</span></span>
                    </div>
                    <h4 class="font-orbitron fw-bold text-white mb-0">COMPONENT PERFORMANCE DISTRIBUTION</h4>
                    <p class="text-muted small font-rajdhani mb-0">PERFORMANCE RATIO REPORT (VOID EXCLUDED)</p>
                </div>
                <div class="text-sm-end font-rajdhani">
                    <div class="text-muted small">GENERATED</div>
                    <div class="fw-bold">{{ now()->format('M d, Y - H:i') }}</div>
                </div>
            </div>

            <!-- Operative Summary Meta -->
            <div class="row g-2 mb-4">
                <div class="col-12 col-md-6 col-lg-3">
                    <div class="stat-box d-flex align-items-center gap-2">
                        @if ($user->profile_picture)
                            <img src="{{ asset('storage/' . $user->profile_picture) }}" alt="{{ $user->name }}" class="object-fit-cover shadow-sm print-avatar" style="width: 38px; height: 38px; border-radius: 50%; border: 1.5px solid var(--neon-cyan); flex-shrink: 0;">
                        @else
                            <div class="d-flex align-items-center justify-content-center fw-bold print-avatar" style="width: 38px; height: 38px; border-radius: 50%; background: #00f0ff; color: #0a0814; font-size: 0.9rem; flex-shrink: 0;">
                                {{ strtoupper(substr($user->name, 0, 1)) }}
                            </div>
                        @endif
                        <div class="overflow-hidden">
                            <span class="text-muted small font-rajdhani d-block" style="line-height: 1.2;">OPERATIVE</span>
                            <strong class="font-rajdhani text-white fs-6 text-truncate d-block" style="line-height: 1.3;" title="{{ $user->name }}">{{ $user->name }}</strong>
                        </div>
                    </div>
                </div>
                <div class="col-12 col-md-6 col-lg-3">
                    <div class="stat-box">
                        <span class="text-muted small font-rajdhani d-block">ROLE</span>
                        <strong class="font-rajdhani text-white fs-6">{{ $user->roles->pluck('name')->first() ?? 'Executor' }}</strong>
                    </div>
                </div>
                <div class="col-6 col-lg-3">
                    <div class="stat-box">
                        <span class="text-muted small font-rajdhani d-block">CLOSED PLANS</span>
                        <strong class="font-orbitron text-neon-green fs-6">{{ $closedPlansCount }}</strong>
                    </div>
                </div>
                <div class="col-6 col-lg-3">
                    <div class="stat-box">
                        <span class="text-muted small font-rajdhani d-block">BAYESIAN SCORE</span>
                        <strong class="font-orbitron text-neon-cyan fs-6">{{ number_format($bayesianScore, 1) }}%</strong>
                        @if ($closedPlansCount > 0)
                            <span class="text-muted font-rajdhani d-block" style="font-size: 0.7rem;">(Raw Avg: {{ number_format($averageScore, 1) }}%)</span>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Distribution Breakdown Table -->
            <div class="table-responsive mb-3">
                <table class="table table-print">
                    <thead>
                        <tr>
                            <th>Component</th>
                            <th class="text-center">Hit</th>
                            <th class="text-center">Missed</th>
                            <th class="text-center">Void (Ignored)</th>
                            <th class="text-center">Total</th>
                            <th style="min-width: 170px;">Hit Rate</th>
                        </tr>
                    </thead>
                    <tbody>
                        @php
                            $categoryRows = [
                                'targets' => ['label' => 'Target Objectives', 'icon' => 'bi-bullseye', 'color' => '#00f0ff'],
                                'resources' => ['label' => 'Resources', 'icon' => 'bi-cpu', 'color' => '#ff6b00'],
                                'risks' => ['label' => 'Risk Management', 'icon' => 'bi-shield-exclamation', 'color' => '#a855f7'],
                                'budgets' => ['label' => 'Budget Items', 'icon' => 'bi-cash-coin', 'color' => '#ffe600'],
                            ];
                        @endphp
                        @foreach ($categoryRows as $key => $meta)
                            @php
                                $cat = $componentStats[$key];
                            @endphp
                            <tr>
                                <td>
                                    <span class="font-rajdhani fw-bold">
                                        <i class="bi {{ $meta['icon'] }} me-1" style="color: {{ $meta['color'] }};"></i>{{ $meta['label'] }}
                                    </span>
                                </td>
                                <td class="text-center font-rajdhani fw-bold text-neon-green">
                                    {{ $cat['hit'] }}
                                </td>
                                <td class="text-center font-rajdhani fw-bold text-neon-pink" style="color: #ff0055;">
                                    {{ $cat['missed'] }}
                                </td>
                                <td class="text-center font-rajdhani text-secondary">
                                    {{ $cat['void'] }}
                                </td>
                                <td class="text-center font-rajdhani fw-bold">
                                    {{ $cat['total'] }}
                                </td>
                                <td>
                                    <div class="d-flex align-items-center gap-2">
                                        <div class="progress flex-grow-1" style="height: 8px; background-color: rgba(255, 255, 255, 0.08); border-radius: 4px; overflow: hidden;">
                                            @if (($cat['valid_total'] ?? 0) > 0)
                                                <div class="progress-bar bg-success" role="progressbar" style="width: {{ $cat['hit_pct'] }}%;"></div>
                                                <div class="progress-bar" role="progressbar" style="width: {{ $cat['missed_pct'] }}%; background-color: #ff0055;"></div>
                                            @else
                                                <div class="progress-bar bg-secondary bg-opacity-25" role="progressbar" style="width: 100%;"></div>
                                            @endif
                                        </div>
                                        <span class="font-rajdhani fw-bold small" style="min-width: 48px; text-align: right;">
                                            {{ number_format($cat['hit_pct'], 1) }}%
                                        </span>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <!-- Footer Notes -->
            <div class="d-flex flex-wrap justify-content-between align-items-center pt-2 border-top border-secondary small text-muted font-rajdhani">
                <div>
                    <div>* Void items are excluded from hit and missed percentage calculations.</div>
                    <div>* Bayesian score applies baseline confidence (C = {{ $confidenceConstant }}) against global platform average ({{ number_format($globalAverageScore, 1) }}%).</div>
                </div>
                <div class="d-flex gap-3 mt-2 mt-sm-0">
                    <span><i class="bi bi-circle-fill text-neon-green me-1" style="font-size: 0.5rem;"></i>Hit</span>
                    <span><i class="bi bi-circle-fill me-1" style="color: #ff0055; font-size: 0.5rem;"></i>Missed</span>
                    <span><i class="bi bi-circle-fill text-secondary me-1" style="font-size: 0.5rem;"></i>Void (Excluded)</span>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
