{{--
    resources/views/user/waiver.blade.php
    Route: GET  /user/waiver  ->  user.waiver
           POST /user/waiver  ->  user.waiver.store
    Controller: App\Http\Controllers\User\WaiverController
--}}
@extends('layouts.user')

@section('title', 'Waiver')
@section('page-title', 'Waiver')
@section('page-subtitle', '')

@section('body-class', 'page-uniform')

@section('content')

    <div class="u-card">
        <h4>Liability Waiver</h4>
        <p>Required before confirming your {{ $waiver['park_name'] }} booking.</p>
    </div>

    <div class="waiver-box waiver-box-tall">
        <p style="text-align:center; font-weight:700; margin-top:0;">
            {{ $waiver['park_name'] }}<br>
            AMUSEMENT PARK LIABILITY WAIVER
        </p>
        <p style="text-align:center; font-weight:600; margin-bottom:1rem;">
            RELEASE OF LIABILITY, WAIVER OF CLAIMS, ASSUMPTION OF RISKS,<br>
            AND INDEMNITY AGREEMENT
        </p>

        <p>{{ $waiver['intro'] }}</p>

        @foreach ($waiver['sections'] as $section)
            <p>
                <strong>{{ $section['title'] }}:</strong>
                {{ $section['body'] }}
            </p>
        @endforeach

        <p>
            The undersigned acknowledges that they have read this agreement, understand its
            contents, and voluntarily agree to its terms.
        </p>
    </div>

    <form method="POST" action="{{ route('user.waiver.store') }}">
        @csrf

        <div class="checkline">
            <input type="checkbox" name="agree" id="agree" value="1" {{ old('agree') ? 'checked' : '' }} style="margin-top:2px;" required>
            <label for="agree">I have read and agree to the terms of this waiver, on behalf of myself and any minors in my party.</label>
        </div>

        <button type="submit" class="u-btn">Continue to Booking</button>
    </form>

@endsection