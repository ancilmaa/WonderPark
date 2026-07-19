@extends('layouts.sidebar')

@section('title', 'Visitor Login & Booking Summary')

@push('head')
    <link
        href="https://fonts.googleapis.com/css2?family=Source+Serif+4:opsz,wght@8..60,600;8..60,700&display=swap"
        rel="stylesheet">
@endpush

@section('styles')
    <style>
        .serif {
            font-family: 'Source Serif 4', serif;
        }

        .toolbar {
            background: var(--card);
            padding: 22px 26px;
            margin-bottom: 20px;
            border-radius: 16px;
            box-shadow: var(--shadow-sm);
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 18px;
        }

        .toolbar .eyebrow {
            font-size: .68rem;
            font-weight: 700;
            color: var(--pink-deep);
            text-transform: uppercase;
            letter-spacing: .09em;
            margin-bottom: 6px;
        }

        .toolbar h2 {
            font-family: 'Source Serif 4', serif;
            font-size: 1.4rem;
            font-weight: 700;
            color: var(--ink);
        }

        .toolbar-actions {
            display: flex;
            align-items: center;
            gap: 10px;
            flex-wrap: wrap;
        }

        .toolbar-actions select,
        .toolbar-actions input[type="date"] {
            font-size: 12.5px;
            color: var(--ink-soft);
            font-family: 'Inter', sans-serif;
            padding: 9px 12px;
            border: 1px solid var(--line-strong);
            border-radius: 10px;
            background: var(--bg);
            cursor: pointer;
        }

        /* SUMMARY STAT CARDS */
        .stats-row {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 14px;
            margin-bottom: 20px;
        }

        .stat-card {
            background: var(--card);
            border-radius: 16px;
            padding: 18px 20px;
            box-shadow: var(--shadow-sm);
            position: relative;
            overflow: hidden;
        }

        .stat-card .icon-badge {
            position: absolute;
            top: 16px;
            right: 16px;
            width: 34px;
            height: 34px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 13px;
            color: #fff;
            background: var(--pink-deep);
        }

        .stat-card.card-online .icon-badge {
            background: var(--present);
        }

        .stat-card.card-age .icon-badge {
            background: var(--pink);
        }

        .stat-card.card-total .icon-badge {
            background: var(--ink);
        }

        .stat-card .label {
            font-size: .68rem;
            font-weight: 700;
            color: var(--muted);
            text-transform: uppercase;
            letter-spacing: .08em;
            margin-bottom: 9px;
            max-width: 75%;
        }

        .stat-card .value {
            font-family: 'Source Serif 4', serif;
            font-size: 1.7rem;
            font-weight: 700;
            color: var(--ink);
            line-height: 1;
        }

        .stat-card .sub {
            font-size: 11px;
            color: var(--muted);
            margin-top: 7px;
        }

        .stat-card .sub.up {
            color: var(--present);
            font-weight: 600;
        }

        /* BOX */
        .box {
            background: var(--card);
            padding: 26px;
            border-radius: 16px;
            margin-bottom: 20px;
            box-shadow: var(--shadow-sm);
        }

        .box-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            margin-bottom: 18px;
            padding-bottom: 14px;
            border-bottom: 1px solid var(--line);
            flex-wrap: wrap;
        }

        .box-header h3 {
            font-family: 'Source Serif 4', serif;
            font-size: 16px;
            font-weight: 700;
            color: var(--ink);
        }

        .box-header p {
            font-size: 11.5px;
            color: var(--muted);
            margin-top: 3px;
        }

        /* AGE DISTRIBUTION CHART */
        .age-chart {
            display: flex;
            flex-direction: column;
            gap: 14px;
            padding: 4px 2px 0;
        }

        .age-row {
            display: grid;
            grid-template-columns: 64px 1fr 46px;
            align-items: center;
            gap: 14px;
        }

        .age-row .age-label-wrap {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .age-row .age-swatch {
            width: 8px;
            height: 28px;
            border-radius: 999px;
            background: linear-gradient(180deg, var(--pink) 0%, var(--pink-deep) 100%);
            flex-shrink: 0;
        }

        .age-row.is-top .age-swatch {
            background: linear-gradient(180deg, #FF7A9C 0%, var(--pink-deep) 100%);
        }

        .age-row .age-label {
            font-size: 12.5px;
            font-weight: 700;
            color: var(--ink);
        }

        .age-track {
            position: relative;
            height: 26px;
            border-radius: 999px;
            background: var(--pink-pale);
            overflow: hidden;
        }

        .age-fill {
            position: absolute;
            inset: 0;
            width: 0%;
            border-radius: 999px;
            background: linear-gradient(90deg, var(--pink) 0%, var(--pink-deep) 100%);
            transition: width .6s cubic-bezier(.22, 1, .36, 1);
            box-shadow: 0 2px 6px rgba(184, 40, 80, .25);
        }

        .age-row.is-top .age-fill {
            background: linear-gradient(90deg, #FF7A9C 0%, var(--pink-deep) 55%, #921F42 100%);
        }

        .age-val {
            font-size: 13px;
            font-weight: 700;
            color: var(--ink);
            text-align: right;
            font-variant-numeric: tabular-nums;
        }

        /* TABLES (attractions + visitor logins) */
        .table-scroll {
            width: 100%;
            overflow-x: auto;
            -webkit-overflow-scrolling: touch;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 820px;
            font-variant-numeric: tabular-nums;
        }

        th {
            background: var(--ink);
            color: #fff;
            padding: 11px 12px;
            text-align: left;
            font-size: 11px;
            font-weight: 600;
            white-space: nowrap;
        }

        td {
            padding: 13px 12px;
            border-bottom: 1px solid var(--line);
            font-size: 12.5px;
            color: var(--ink-soft);
            vertical-align: middle;
        }

        td strong {
            color: var(--ink);
            font-weight: 600;
        }

        tbody tr:hover {
            background: var(--pink-pale);
        }

        .attraction-name {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .attraction-icon {
            width: 32px;
            height: 32px;
            border-radius: 9px;
            background: var(--pink-light);
            color: var(--pink-deep);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 13px;
            flex-shrink: 0;
        }

        .age-pill {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 5px 12px;
            border-radius: 999px;
            background: var(--pink-light);
            color: var(--pink-deep);
            font-weight: 700;
            font-size: 11.5px;
            white-space: nowrap;
        }

        .age-pill i {
            font-size: 10px;
        }

        .bookings-bar-wrap {
            display: flex;
            align-items: center;
            gap: 8px;
            min-width: 150px;
        }

        .bookings-bar-track {
            flex: 1;
            height: 8px;
            border-radius: 999px;
            background: var(--line);
            overflow: hidden;
        }

        .bookings-bar-fill {
            height: 100%;
            border-radius: 999px;
            background: var(--present);
        }

        .rank-badge {
            width: 24px;
            height: 24px;
            border-radius: 7px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 11px;
            font-weight: 700;
            background: var(--bg);
            color: var(--ink-soft);
            flex-shrink: 0;
        }

        .rank-badge.rank-1 {
            background: var(--pink-deep);
            color: #fff;
        }

        /* VISITOR LOGINS — clickable rows that expand into a reservation panel */
        .visitor-row {
            cursor: pointer;
            transition: background .12s;
        }

        .visitor-row:hover {
            background: var(--pink-pale);
        }

        .visitor-row.is-open {
            background: var(--pink-pale);
        }

        .visitor-row.is-open td {
            border-bottom: 1px solid transparent;
        }

        .visitor-name-wrap {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .visitor-avatar {
            width: 32px;
            height: 32px;
            border-radius: 9px;
            flex-shrink: 0;
            background: linear-gradient(135deg, var(--pink) 0%, var(--pink-deep) 100%);
            color: #fff;
            font-weight: 700;
            font-size: 12.5px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .visitor-status {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 4px 10px;
            border-radius: 999px;
            background: var(--present-soft);
            color: var(--present);
            font-weight: 700;
            font-size: 11px;
        }

        .visitor-status i {
            font-size: 8px;
        }

        .expand-chevron {
            width: 26px;
            height: 26px;
            border-radius: 8px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            color: var(--muted);
            background: var(--bg);
            transition: transform .2s ease, color .15s, background .15s;
            flex-shrink: 0;
        }

        .visitor-row.is-open .expand-chevron {
            transform: rotate(180deg);
            background: var(--pink-light);
            color: var(--pink-deep);
        }

        .reservation-panel-row td {
            padding: 0;
            border-bottom: 1px solid var(--line);
        }

        .reservation-panel {
            display: grid;
            grid-template-rows: 0fr;
            transition: grid-template-rows .28s ease;
            background: var(--pink-pale);
        }

        .reservation-panel-row.is-open .reservation-panel {
            grid-template-rows: 1fr;
        }

        .reservation-panel-inner {
            overflow: hidden;
        }

        .reservation-panel-content {
            padding: 18px 22px 22px 58px;
            display: flex;
            flex-direction: column;
            gap: 12px;
        }

        .reservation-loading {
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 12.5px;
            color: var(--ink-soft);
            padding: 6px 0;
        }

        .reservation-loading .spinner {
            width: 15px;
            height: 15px;
            border-radius: 50%;
            border: 2px solid var(--pink-light);
            border-top-color: var(--pink-deep);
            animation: spin .7s linear infinite;
        }

        @keyframes spin {
            to {
                transform: rotate(360deg);
            }
        }

        .reservation-summary {
            display: flex;
            flex-wrap: wrap;
            gap: 10px 26px;
        }

        .reservation-field {
            display: flex;
            flex-direction: column;
            gap: 3px;
            min-width: 120px;
        }

        .reservation-field .k {
            font-size: 10.5px;
            font-weight: 700;
            color: var(--muted);
            text-transform: uppercase;
            letter-spacing: .06em;
        }

        .reservation-field .v {
            font-size: 13px;
            font-weight: 600;
            color: var(--ink);
        }

        .reservation-link-btn {
            align-self: flex-start;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 9px 16px;
            border-radius: 10px;
            background: var(--ink);
            color: #fff;
            font-weight: 600;
            font-size: 12.5px;
            margin-top: 4px;
        }

        .reservation-link-btn:hover {
            background: var(--pink-deep);
        }

        .reservation-error {
            font-size: 12.5px;
            color: var(--deduct);
            padding: 6px 0;
        }

        @media(max-width:900px) {
            .stats-row {
                grid-template-columns: 1fr 1fr;
            }

            .toolbar h2 {
                font-size: 1.05rem;
            }

            .box {
                padding: 16px;
            }
        }

        @media(max-width:520px) {
            .stats-row {
                grid-template-columns: 1fr;
            }

            .age-chart {
                height: 150px;
            }
        }
    </style>
@endsection

@section('content')

    <div class="toolbar">
        <div>
            <div class="eyebrow">Lipa Branch &middot; Visitors</div>
            <h2>Visitor Login & Booking Summary</h2>
        </div>
        <div class="toolbar-actions">
            <select id="periodFilter">
                <option value="7" {{ ($days ?? 30) == 7 ? 'selected' : '' }}>Last 7 days</option>
                <option value="30" {{ ($days ?? 30) == 30 ? 'selected' : '' }}>Last 30 days</option>
                <option value="90" {{ ($days ?? 30) == 90 ? 'selected' : '' }}>Last 3 months</option>
                <option value="365" {{ ($days ?? 30) == 365 ? 'selected' : '' }}>This year</option>
            </select>
        </div>
    </div>

    <!-- SUMMARY -->
    <div class="stats-row">
        <div class="stat-card card-online">
            <div class="icon-badge"><i class="fa-solid fa-mobile-screen-button"></i></div>
            <div class="label">Online Bookings</div>
            <div class="value">{{ $totalOnlineBookings ?? 0 }}</div>
            <div class="sub">Booked via website / app</div>
        </div>
        <div class="stat-card card-age">
            <div class="icon-badge"><i class="fa-solid fa-cake-candles"></i></div>
            <div class="label">Most Active Age Group</div>
            <div class="value">{{ $topOverallAgeGroup ?? '—' }}</div>
            <div class="sub">Across all attractions</div>
        </div>
        <div class="stat-card card-total">
            <div class="icon-badge"><i class="fa-solid fa-users"></i></div>
            <div class="label">Total Visitors</div>
            <div class="value">{{ $totalVisitors ?? 0 }}</div>
            <div class="sub">Unique visitors this period</div>
        </div>
        <div class="stat-card card-online">
    <div class="icon-badge"><i class="fa-solid fa-signal"></i></div>
    <div class="label">Live Now</div>
    <div class="value" id="liveNowValue">—</div>
    <div class="sub">Active in the last 5 mins</div>
</div>
<div class="stat-card">
    <div class="icon-badge"><i class="fa-solid fa-user-plus"></i></div>
    <div class="label">New Accounts</div>
    <div class="value">{{ $totalNewAccounts ?? 0 }}</div>
    <div class="sub">Registered this period</div>
</div>
        <div class="stat-card">
            <div class="icon-badge"><i class="fa-solid fa-trophy"></i></div>
            <div class="label">Top Attraction</div>
            <div class="value" style="font-size:1.25rem;">{{ $topAttraction ?? '—' }}</div>
            <div class="sub">Most booked this period</div>
        </div>
    </div>

    <!-- AGE DISTRIBUTION CHART -->
    <div class="box">
        <div class="box-header">
            <div><h3>Bookings by Age Group</h3></div>
        </div>

        @php
            $topBracketCount = isset($ageDistribution) && count($ageDistribution) ? collect($ageDistribution)->max('count') : 0;
            $maxCount = $topBracketCount ?: 1;
        @endphp

        <div class="age-chart">
            @forelse(($ageDistribution ?? []) as $bracket)
                @php $pct = $bracket['count'] > 0 ? max(4, round(($bracket['count'] / $maxCount) * 100)) : 0; @endphp
                <div class="age-row {{ $bracket['count'] === $topBracketCount && $topBracketCount > 0 ? 'is-top' : '' }}">
                    <div class="age-label-wrap">
                        <span class="age-swatch"></span>
                        <span class="age-label">{{ $bracket['label'] }}</span>
                    </div>
                    <div class="age-track">
                        <div class="age-fill" data-pct="{{ $pct }}"></div>
                    </div>
                    <span class="age-val">{{ $bracket['count'] }}</span>
                </div>
            @empty
                <p style="color:var(--muted);font-size:12.5px;padding:20px 0;">No booking data yet for this period.</p>
            @endforelse
        </div>
    </div>

    <!-- PER-ATTRACTION BREAKDOWN -->
    <div class="box">
        <div class="box-header">
            <div><h3>Per-Attraction Booking Breakdown</h3></div>
        </div>

        <div class="table-scroll">
            <table>
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Attraction</th>
                        <th>Total Online Bookings</th>
                        <th>Top Age Group</th>
                    </tr>
                </thead>
                <tbody>
                    @php $maxAttractionCount = isset($attractions) && count($attractions) ? collect($attractions)->max('total_bookings') : 1; @endphp
                    @forelse(($attractions ?? []) as $i => $a)
                        <tr>
                            <td><span class="rank-badge {{ $i === 0 ? 'rank-1' : '' }}">{{ $i + 1 }}</span></td>
                            <td>
                                <div class="attraction-name">
                                    <span class="attraction-icon"><i class="fa-solid {{ $a['icon'] ?? 'fa-ticket' }}"></i></span>
                                    <strong>{{ $a['name'] }}</strong>
                                </div>
                            </td>
                            <td>
                                <div class="bookings-bar-wrap">
                                    <strong>{{ $a['total_bookings'] }}</strong>
                                    <div class="bookings-bar-track">
                                        <div class="bookings-bar-fill" style="width:{{ $maxAttractionCount ? round($a['total_bookings'] / $maxAttractionCount * 100) : 0 }}%;"></div>
                                    </div>
                                </div>
                            </td>
                            <td><span class="age-pill"><i class="fa-solid fa-cake-candles"></i> {{ $a['top_age_group'] }}</span></td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" style="text-align:center;padding:24px;color:var(--muted);">
                                No attraction booking data found yet.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{--
        VISITOR LOGINS
        Note (Natoy): the old file shipped all the CSS for an expandable
        visitor-logins table (.visitor-row, .reservation-panel, etc.) and
        even documented the $visitors shape in a comment, but the actual
        <table> markup was never added — so the "click a visitor to see
        their reservation" feature didn't exist yet. Added it here using
        an AJAX GET to route('reservations.show', $reservationId), which
        assumes that route returns JSON. Adjust the endpoint if yours is
        named differently.
    --}}
    <div class="box">
        <div class="box-header">
            <div><h3>Visitor Logins</h3></div>
        </div>

        <div class="table-scroll">
            <table>
                <thead>
                    <tr>
                        <th>Visitor</th>
                        <th>Age Group</th>
                        <th>Logged In</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse(($visitors ?? []) as $visitor)
                        <tr class="visitor-row" data-visitor-id="{{ $visitor['id'] }}"
                            data-reservation-id="{{ $visitor['reservation_id'] ?? '' }}">
                            <td>
                                <div class="visitor-name-wrap">
                                    <div class="visitor-avatar">{{ strtoupper(substr($visitor['name'], 0, 1)) }}</div>
                                    <strong>{{ $visitor['name'] }}</strong>
                                </div>
                            </td>
                            <td><span class="age-pill"><i class="fa-solid fa-cake-candles"></i> {{ $visitor['age_group'] }}</span></td>
                            <td><span class="visitor-status"><i class="fa-solid fa-circle"></i> {{ $visitor['login_at'] }}</span></td>
                            <td style="text-align:right;"><span class="expand-chevron"><i class="fa-solid fa-chevron-down"></i></span></td>
                        </tr>
                        <tr class="reservation-panel-row">
                            <td colspan="4">
                                <div class="reservation-panel">
                                    <div class="reservation-panel-inner">
                                        <div class="reservation-panel-content"></div>
                                    </div>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" style="text-align:center;padding:24px;color:var(--muted);">
                                No visitor logins recorded for this period.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="box">
    <div class="box-header">
        <div><h3>New Accounts by Age Group</h3></div>
    </div>

    @php
        $topAccountBracketCount = isset($accountAgeDistribution) && count($accountAgeDistribution)
            ? collect($accountAgeDistribution)->max('count') : 0;
        $maxAccountCount = $topAccountBracketCount ?: 1;
    @endphp

    <div class="age-chart">
        @forelse(($accountAgeDistribution ?? []) as $bracket)
            @php $pct = $bracket['count'] > 0 ? max(4, round(($bracket['count'] / $maxAccountCount) * 100)) : 0; @endphp
            <div class="age-row {{ $bracket['count'] === $topAccountBracketCount && $topAccountBracketCount > 0 ? 'is-top' : '' }}">
                <div class="age-label-wrap">
                    <span class="age-swatch"></span>
                    <span class="age-label">{{ $bracket['label'] }}</span>
                </div>
                <div class="age-track">
                    <div class="age-fill" data-pct="{{ $pct }}"></div>
                </div>
                <span class="age-val">{{ $bracket['count'] }}</span>
            </div>
        @empty
            <p style="color:var(--muted);font-size:12.5px;padding:20px 0;">Walang bagong account sa period na ito.</p>
        @endforelse
    </div>
</div>

@endsection

@push('scripts')
    <script>
        // Period filter — reloads with a query param; wire this to your
        // controller's date range logic.
        document.getElementById('periodFilter').addEventListener('change', function() {
            const days = this.value;
            const url = new URL(window.location.href);
            url.searchParams.set('days', days);
            window.location.href = url.toString();
        });

        // Animate the age-distribution bars in from 0 on load.
        requestAnimationFrame(() => {
            document.querySelectorAll('.age-fill').forEach(el => {
                const pct = el.getAttribute('data-pct') || 0;
                requestAnimationFrame(() => { el.style.width = pct + '%'; });
            });
        });

        // Expandable visitor login rows — fetch reservation details on demand.
        (function() {
            document.querySelectorAll('.visitor-row').forEach(row => {
                row.addEventListener('click', () => {
                    const panelRow = row.nextElementSibling;
                    const content = panelRow.querySelector('.reservation-panel-content');
                    const isOpen = row.classList.contains('is-open');

                    document.querySelectorAll('.visitor-row.is-open').forEach(openRow => {
                        if (openRow !== row) {
                            openRow.classList.remove('is-open');
                            openRow.nextElementSibling.classList.remove('is-open');
                        }
                    });

                    row.classList.toggle('is-open', !isOpen);
                    panelRow.classList.toggle('is-open', !isOpen);

                    if (isOpen || content.dataset.loaded) return;

                    const reservationId = row.dataset.reservationId;
                    if (!reservationId) {
                        content.innerHTML = '<p class="reservation-error">No linked reservation for this visitor.</p>';
                        content.dataset.loaded = '1';
                        return;
                    }

                    content.innerHTML = '<div class="reservation-loading"><span class="spinner"></span> Loading reservation details…</div>';

                    fetch(`/reservations/${reservationId}`, { headers: { 'Accept': 'application/json' } })
                        .then(res => {
                            if (!res.ok) throw new Error('Request failed');
                            return res.json();
                        })
                        .then(data => {
                            content.innerHTML = `
                                <div class="reservation-summary">
                                    <div class="reservation-field"><span class="k">Package</span><span class="v">${data.package ?? '—'}</span></div>
                                    <div class="reservation-field"><span class="k">Pax</span><span class="v">${data.pax ?? '—'}</span></div>
                                    <div class="reservation-field"><span class="k">Date</span><span class="v">${data.reservation_date ?? '—'}</span></div>
                                    <div class="reservation-field"><span class="k">Time</span><span class="v">${data.reservation_time ?? '—'}</span></div>
                                    <div class="reservation-field"><span class="k">Status</span><span class="v">${data.status ?? '—'}</span></div>
                                </div>
                                <a class="reservation-link-btn" href="/reservations#${reservationId}">
                                    <i class="fa-solid fa-arrow-up-right-from-square"></i> Open in Reservations
                                </a>
                            `;
                            content.dataset.loaded = '1';
                        })
                        .catch(() => {
                            content.innerHTML = '<p class="reservation-error">Couldn\'t load this reservation. Try again.</p>';
                        });
                });
            });
        })();
    </script>

    <script>
        // Live visitor count — poll every 15s
        async function refreshLiveNow() {
            try {
                const res = await fetch("{{ route('analytics.live-count') }}");
                const data = await res.json();
                document.getElementById('liveNowValue').textContent = data.online_now;
            } catch (e) {
                console.error('Live count fetch failed', e);
            }
        }
        refreshLiveNow();
        setInterval(refreshLiveNow, 15000);
    </script>
@endpush