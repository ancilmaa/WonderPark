{{--
    resources/views/user/bookings.blade.php
    Route: GET  /user/bookings                        -> user.bookings
           POST /user/bookings/{booking}/cancel        -> user.bookings.cancel
           POST /user/bookings/{booking}/reschedule    -> user.bookings.reschedule
    Controller: App\Http\Controllers\User\BookingController@index / cancel / reschedule

    Expects from the controller:
      $bookings -> LengthAwarePaginator of
        ['id', 'package', 'date', 'pax', 'status_label', 'status_class']
        status_class is one of: green | amber | rose
--}}
@extends('layouts.user')

@section('title', 'My Bookings')
@section('page-title', 'My Bookings')
@section('page-subtitle', 'Manage your reservations')
@section('body-class', 'page-uniform')

@section('content')

    <div class="u-card">
        <h4>My Bookings</h4>
        <p>Manage upcoming &amp; past visits</p>
    </div>

    <div class="u-card" style="margin-top:20px;padding:0;overflow:hidden;font-size:14px;">
        <div style="overflow-x:auto;">
            <table style="width:100%;border-collapse:collapse;min-width:640px;">
                <thead>
                    <tr style="border-bottom:1px solid rgba(0,0,0,0.08);">
                        <th style="text-align:left;padding:16px 20px;font-size:11px;font-weight:600;letter-spacing:.04em;color:var(--muted);text-transform:uppercase;">Package</th>
                        <th style="text-align:left;padding:16px 20px;font-size:11px;font-weight:600;letter-spacing:.04em;color:var(--muted);text-transform:uppercase;">Date</th>
                        <th style="text-align:left;padding:16px 20px;font-size:11px;font-weight:600;letter-spacing:.04em;color:var(--muted);text-transform:uppercase;">Pax</th>
                        <th style="text-align:left;padding:16px 20px;font-size:11px;font-weight:600;letter-spacing:.04em;color:var(--muted);text-transform:uppercase;">Status</th>
                        <th style="text-align:left;padding:16px 20px;font-size:11px;font-weight:600;letter-spacing:.04em;color:var(--muted);text-transform:uppercase;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                @forelse ($bookings as $booking)
                    <tr style="{{ !$loop->last ? 'border-bottom:1px solid rgba(0,0,0,0.06);' : '' }}">
                        <td style="padding:20px;vertical-align:middle;font-size:14px;font-weight:600;">
                            {{ $booking['package'] }}
                        </td>
                        <td style="padding:20px;vertical-align:middle;white-space:nowrap;font-size:13px;color:var(--muted);">
                            {{ $booking['date'] }}
                        </td>
                        <td style="padding:20px;vertical-align:middle;white-space:nowrap;font-size:13px;color:var(--muted);">
                            {{ $booking['pax'] }} pax
                        </td>
                        <td style="padding:20px;vertical-align:middle;">
                            <span class="tag {{ $booking['status_class'] }}">{{ $booking['status_label'] }}</span>
                        </td>
                        <td style="padding:20px;vertical-align:middle;">
                            @if ($booking['status_class'] !== 'green')
                                <div style="display:flex;gap:10px;min-width:220px;">
                                    <a href="{{ route('user.bookings.reschedule.edit', $booking['id']) }}"
                                       class="u-btn ghost"
                                       style="flex:1;padding:10px 8px;font-size:12px;font-weight:600;text-align:center;white-space:nowrap;">
                                        Reschedule
                                    </a>

                                    <form method="POST"
                                          action="{{ route('user.bookings.cancel', $booking['id']) }}"
                                          style="flex:1;"
                                          onsubmit="return confirm('Cancel this booking?');">
                                        @csrf
                                        <button type="submit"
                                                class="u-btn ghost"
                                                style="width:100%;padding:10px 8px;font-size:12px;font-weight:600;color:#e24b4a;border-color:#e24b4a;white-space:nowrap;">
                                            Cancel
                                        </button>
                                    </form>
                                </div>
                            @else
                                <span style="font-size:13px;color:var(--muted);">&mdash;</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" style="padding:24px 20px;text-align:center;font-size:13px;color:var(--muted);">
                            You don't have any bookings yet.
                        </td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>

    @if ($bookings instanceof \Illuminate\Contracts\Pagination\Paginator && $bookings->hasPages())
        <div style="margin-top:16px;font-size:13px;color:var(--muted);">
            {{ $bookings->links() }}
        </div>
    @endif

    <div class="u-card" style="margin-top:24px;">
        <h4>Need changes?</h4>
        <p>Reschedule, cancel, or request a refund from the booking above, or start a new one below.</p>
    </div>

    @php
        $pendingBooking = collect($bookings)->firstWhere('status_class', 'amber');
    @endphp

    <div style="display:flex;flex-direction:column;gap:12px;margin-top:20px;">
        @if ($pendingBooking)
            <a href="{{ route('user.bookings.review', $pendingBooking['id']) }}" class="u-btn">
                Review Booking
            </a>
        @endif

        <a href="{{ route('user.booking') }}" class="u-btn ghost">
            + New Booking
        </a>
    </div>

@endsection