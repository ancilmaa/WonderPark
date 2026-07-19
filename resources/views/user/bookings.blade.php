{{--
    resources/views/user/bookings.blade.php
    Route: GET  /user/bookings                        -> user.bookings
           POST /user/bookings/{booking}/cancel        -> user.bookings.cancel
           POST /user/bookings/{booking}/reschedule    -> user.bookings.reschedule
    Controller: App\Http\Controllers\User\BookingController@index / cancel / reschedule

    Expects from the controller:
      $bookings -> collection/array of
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

    <div style="display:flex;flex-direction:column;gap:14px;margin-top:20px;">
    @forelse ($bookings as $booking)
        <div class="booking-row"
             style="display:flex;flex-wrap:wrap;align-items:center;gap:14px 16px;padding:20px;border:1px solid rgba(0,0,0,0.08);border-radius:14px;">

            <div style="flex:1 1 180px;min-width:0;">
                <b style="display:block;margin-bottom:6px;">{{ $booking['package'] }}</b>
                <span style="font-size:12px;color:var(--muted);">
                    {{ $booking['date'] }} &middot; {{ $booking['pax'] }} pax
                </span>
            </div>

            <div style="flex:0 0 auto;">
                <span class="tag {{ $booking['status_class'] }}">{{ $booking['status_label'] }}</span>
            </div>

            @if ($booking['status_class'] !== 'green')
                <div style="flex:1 1 100%;display:flex;gap:12px;margin-top:6px;padding-top:16px;border-top:1px solid rgba(0,0,0,0.06);">
                    <a href="{{ route('user.bookings.reschedule.edit', $booking['id']) }}"
                       class="u-btn ghost"
                       style="flex:1;padding:12px 8px;font-size:11.5px;text-align:center;">
                        Reschedule
                    </a>

                    <form method="POST"
                          action="{{ route('user.bookings.cancel', $booking['id']) }}"
                          style="flex:1;"
                          onsubmit="return confirm('Cancel this booking?');">
                        @csrf
                        <button type="submit"
                                class="u-btn ghost"
                                style="width:100%;padding:12px 8px;font-size:11.5px;color:#e24b4a;border-color:#e24b4a;">
                            Cancel
                        </button>
                    </form>
                </div>
            @endif

        </div>
    @empty
        <div class="u-card">
            <p>You don't have any bookings yet.</p>
        </div>
    @endforelse
    </div>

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