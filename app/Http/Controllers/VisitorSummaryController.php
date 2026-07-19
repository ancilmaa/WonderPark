<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use Illuminate\Http\Request;
use App\Models\SiteVisit;
use App\Models\User;

class VisitorSummaryController extends Controller
{
    protected array $ageBrackets = [
        '13-17' => [13, 17],
        '18-24' => [18, 24],
        '25-34' => [25, 34],
        '35-44' => [35, 44],
        '45-54' => [45, 54],
        '55+'   => [55, 200],
    ];

    protected array $attractionMeta = [
        'Field of Rides' => ['name' => 'Field of Rides', 'icon' => 'fa-circle-half-stroke'],
        'DINO'           => ['name' => 'Dino Adventure', 'icon' => 'fa-water'],
        'Roller Fever'   => ['name' => 'Roller Fever',   'icon' => 'fa-bolt'],
    ];

    public function index(Request $request)
    {
        $days = (int) $request->get('days', 30);
        $from = now()->subDays($days);

        $bookings = Booking::query()
            ->leftJoin('users', 'users.user_id', '=', 'bookings.customer_id')
            ->where('bookings.created_at', '>=', $from)
            ->select(
                'bookings.*',
                'users.age as user_age',
                'users.fullname as customer_name'
            )
            ->orderByDesc('bookings.created_at')
            ->get();

        // ---------- Top stat cards ----------
        $totalOnlineBookings = $bookings->count();
        $totalVisitors       = $bookings->pluck('customer_id')->unique()->count();

        // ---------- Overall age distribution (bookings) ----------
        $ageDistribution = collect($this->ageBrackets)
            ->map(function ($range, $label) use ($bookings) {
                [$min, $max] = $range;
                $count = $bookings->filter(fn ($b) => $this->ageInRange($b->user_age, $min, $max))->count();
                return ['label' => $label, 'count' => $count];
            })
            ->values();

        $unknownAgeCount = $bookings->filter(fn ($b) => $this->resolveAgeGroup($b->user_age) === null)->count();
        if ($unknownAgeCount > 0) {
            $ageDistribution->push(['label' => 'Unknown', 'count' => $unknownAgeCount]);
        }

        $topOverallAgeGroup = $ageDistribution->sortByDesc('count')->first()['label'] ?? '—';

        // ---------- Per-attraction breakdown ----------
        $attractions = $bookings
            ->groupBy('attraction')
            ->map(function ($group, $attractionCode) {
                $meta = $this->attractionMeta[$attractionCode] ?? [
                    'name' => $attractionCode,
                    'icon' => 'fa-ticket',
                ];

                $topAge = collect($this->ageBrackets)
                    ->map(function ($range, $label) use ($group) {
                        [$min, $max] = $range;
                        return [
                            'label' => $label,
                            'count' => $group->filter(fn ($b) => $this->ageInRange($b->user_age, $min, $max))->count(),
                        ];
                    })
                    ->sortByDesc('count')
                    ->first()['label'] ?? '—';

                return [
                    'name'           => $meta['name'],
                    'icon'           => $meta['icon'],
                    'total_bookings' => $group->count(),
                    'top_age_group'  => $topAge,
                ];
            })
            ->sortByDesc('total_bookings')
            ->values();

        $topAttraction = $attractions->first()['name'] ?? '—';

        // ---------- Visitor logins table ----------
        $visitors = $bookings->take(50)->map(function ($b) {
            return [
                'id'             => $b->id,
                'name'           => $b->customer_name ?: ('Visitor #' . $b->customer_id),
                'age_group'      => $this->resolveAgeGroup($b->user_age) ?? 'Unknown',
                'login_at'       => optional($b->created_at)->format('M d, Y h:i A'),
                'reservation_id' => $b->id,
            ];
        })->values();

        // ---------- New account registrations ----------
        $newAccounts = User::where('created_at', '>=', $from)->get();
        $totalNewAccounts = $newAccounts->count();

        $accountAgeDistribution = collect($this->ageBrackets)
            ->map(function ($range, $label) use ($newAccounts) {
                [$min, $max] = $range;
                return [
                    'label' => $label,
                    'count' => $newAccounts->filter(fn ($u) => $this->ageInRange($u->age, $min, $max))->count(),
                ];
            })
            ->values();

        $unknownNewAccountAge = $newAccounts->filter(fn ($u) => $this->resolveAgeGroup($u->age) === null)->count();
        if ($unknownNewAccountAge > 0) {
            $accountAgeDistribution->push(['label' => 'Unknown', 'count' => $unknownNewAccountAge]);
        }

        return view('customer.visitor-summary', compact(
            'days',
            'totalOnlineBookings',
            'totalVisitors',
            'topOverallAgeGroup',
            'topAttraction',
            'ageDistribution',
            'attractions',
            'visitors',
            'totalNewAccounts',
            'accountAgeDistribution'
        ));
    }

    public function liveCount()
    {
        $onlineSince = now()->subMinutes(5);

        return response()->json([
            'online_now' => SiteVisit::where('last_seen_at', '>=', $onlineSince)->count(),
        ]);
    }

    protected function ageInRange(mixed $age, int $min, int $max): bool
    {
        if ($age === null || $age === '' || !is_numeric($age)) {
            return false;
        }

        $age = (int) $age;

        return $age >= $min && $age <= $max;
    }

    protected function resolveAgeGroup(mixed $age): ?string
    {
        foreach ($this->ageBrackets as $label => [$min, $max]) {
            if ($this->ageInRange($age, $min, $max)) {
                return $label;
            }
        }

        return null;
    }
}