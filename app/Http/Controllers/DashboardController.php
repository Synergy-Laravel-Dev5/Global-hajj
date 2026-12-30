<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\BookingPerson;
use App\Models\Client;
use App\Models\ExpenseTransaction;
use App\Models\HotelSale;
use App\Models\Lead;
use App\Models\RoomInventory;
use App\Models\Season;
use App\Models\Transaction;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function welcome()
    {
        $totalBookings      = Booking::count();
        $totalClients       = Client::count();
        $hotelSalesCount    = HotelSale::count();
        $roomInventoryCount = RoomInventory::count();

        return view('welcome', compact(
            'totalBookings',
            'totalClients',
            'hotelSalesCount',
            'roomInventoryCount'
        ));
    }

    public function switchModule(string $module)
    {
        if ($module === 'hotel_sale') {
            session(['active_module' => 'hotel_sale']);
            return redirect()->route('hotel-sales.index');
        }

        session(['active_module' => 'main']);
        return redirect()->route('dashboard');
    }

    public function index(Request $request)
    {
        session(['active_module' => 'main']);
        $package = 'hajj';

        $activeSeason = Season::active();
        $seasonDefaultYear = (int) ($activeSeason?->gregorian_year ?: Carbon::now()->year);

        // If the user explicitly picks a year via dropdown, honor it;
        // otherwise always default to the active season's Gregorian year.
        if ($request->filled('year')) {
            $year = (int) $request->get('year');
            session(['dashboard_year' => $year]);
        } else {
            $year = $seasonDefaultYear;
            session(['dashboard_year' => $year]);
        }

        session(['dashboard_package' => $package]);

        // Available years list (always includes active season year)
        $bookingYears = Booking::whereNotNull('package_year')
            ->selectRaw('package_year as yr')
            ->distinct()
            ->pluck('yr')
            ->toArray();

        $expenseYears = ExpenseTransaction::whereNotNull('year')
            ->selectRaw('year as yr')
            ->distinct()
            ->pluck('yr')
            ->toArray();

        $availableYears = collect(array_merge([$seasonDefaultYear], $bookingYears, $expenseYears))
            ->map(fn ($y) => (int) $y)
            ->filter(fn ($y) => $y >= 2000)
            ->unique()
            ->sortDesc()
            ->values()
            ->toArray();

        $now           = Carbon::now();
        $weekAgo       = Carbon::now()->subDays(7);
        $lastWeekStart = Carbon::now()->subDays(14);
        $lastWeekEnd   = Carbon::now()->subDays(7);

        // Core Users / Clients / Leads
        $totalUsers = User::count();
        $totalClients = Client::count();
        $totalLeads = Lead::count();
        $hotelSalesCount = HotelSale::count();
        $hotelSalesTotal = (float) HotelSale::sum('total_amount');
        $roomStockCount = (int) RoomInventory::sum('total_rooms');

        $usersThisWeek = User::where('created_at', '>=', $weekAgo)->count();
        $usersLastWeek = User::whereBetween('created_at', [$lastWeekStart, $lastWeekEnd])->count();
        $usersTrend = $usersLastWeek > 0
            ? round((($usersThisWeek - $usersLastWeek) / $usersLastWeek) * 100, 1)
            : 0;

        // Season-isolated bookings query (global SeasonScope already locks to active season)
        $baseQuery = fn () => Booking::where('package_type', $package)
            ->where(function ($q) use ($year, $activeSeason) {
                $q->where('package_year', $year);
                if ($activeSeason && (int) $activeSeason->gregorian_year === $year) {
                    $q->orWhereNull('package_year');
                }
            });

        $totalBookings = $baseQuery()->count();
        $totalPax = BookingPerson::whereHas('booking', function ($q) use ($package, $year, $activeSeason) {
            $q->where('package_type', $package)
                ->where(function ($sub) use ($year, $activeSeason) {
                    $sub->where('package_year', $year);
                    if ($activeSeason && (int) $activeSeason->gregorian_year === $year) {
                        $sub->orWhereNull('package_year');
                    }
                });
        })->count();
        if ($totalPax === 0) {
            $totalPax = (int) $baseQuery()->sum('no_of_pax');
        }

        $bookingsThisWeek = $baseQuery()->where('created_at', '>=', $weekAgo)->count();
        $bookingsLastWeek = $baseQuery()->whereBetween('created_at', [$lastWeekStart, $lastWeekEnd])->count();
        $bookingsTrend = $bookingsLastWeek > 0
            ? round((($bookingsThisWeek - $bookingsLastWeek) / $bookingsLastWeek) * 100, 1)
            : 0;

        $totalRevenue = (float) $baseQuery()->sum('total_amount');
        $revenueThisWeek = (float) $baseQuery()->where('created_at', '>=', $weekAgo)->sum('total_amount');
        $revenueLastWeek = (float) $baseQuery()->whereBetween('created_at', [$lastWeekStart, $lastWeekEnd])->sum('total_amount');
        $revenueTrend = $revenueLastWeek > 0
            ? round((($revenueThisWeek - $revenueLastWeek) / $revenueLastWeek) * 100, 1)
            : 0;

        // Expenses (isolated to active season)
        $expQuery = fn () => ExpenseTransaction::where('hajj_umrah', $package)
            ->where(function ($q) use ($year, $activeSeason) {
                $q->where('year', $year);
                if ($activeSeason && (int) $activeSeason->gregorian_year === $year) {
                    $q->orWhereNull('year');
                }
            });

        $totalExpensesPkr = (float) $expQuery()->where('currency', 'PKR')->sum('amount');
        $totalExpensesSar = (float) $expQuery()->where('currency', 'SAR')->sum('amount');
        $totalExpensesSarInPkr = (float) ($expQuery()->where('currency', 'SAR')
            ->selectRaw('SUM(amount * exchange_rate) as total')
            ->value('total') ?? 0);
        $totalExpenses = $totalExpensesPkr + $totalExpensesSarInPkr;

        $expensesThisWeek = (float) $expQuery()->where('date', '>=', $weekAgo->toDateString())->sum('amount');
        $expensesLastWeek = (float) $expQuery()->whereBetween('date', [$lastWeekStart->toDateString(), $lastWeekEnd->toDateString()])->sum('amount');
        $expensesTrend = $expensesLastWeek > 0
            ? round((($expensesThisWeek - $expensesLastWeek) / $expensesLastWeek) * 100, 1)
            : 0;

        // Payments received
        $transactionsReceived = (float) Transaction::where('status', 'confirmed')
            ->whereHas('booking', function ($q) use ($package, $year, $activeSeason) {
                $q->where('package_type', $package)
                    ->where(function ($sub) use ($year, $activeSeason) {
                        $sub->where('package_year', $year);
                        if ($activeSeason && (int) $activeSeason->gregorian_year === $year) {
                            $sub->orWhereNull('package_year');
                        }
                    });
            })
            ->sum('amount');

        $bookingDirectReceived = (float) $baseQuery()->sum('total_received');
        $totalReceived = $transactionsReceived + $bookingDirectReceived;
        $pendingBalance = max(0, $totalRevenue - $totalReceived);

        $profit = $totalRevenue - $totalExpenses;
        $isProfit = $profit >= 0;

        $collectionRate = $totalRevenue > 0 ? min(100, round(($totalReceived / $totalRevenue) * 100, 1)) : 0;
        $profitMargin = $totalRevenue > 0 ? round(($profit / $totalRevenue) * 100, 1) : 0;
        $avgPaxPerBooking = $totalBookings > 0 ? round($totalPax / $totalBookings, 1) : 0;

        $receivedThisWeek = (float) Transaction::where('status', 'confirmed')
            ->where('payment_date', '>=', $weekAgo->toDateString())
            ->sum('amount');
        $receivedLastWeek = (float) Transaction::where('status', 'confirmed')
            ->whereBetween('payment_date', [$lastWeekStart->toDateString(), $lastWeekEnd->toDateString()])
            ->sum('amount');
        $receivedTrend = $receivedLastWeek > 0
            ? round((($receivedThisWeek - $receivedLastWeek) / $receivedLastWeek) * 100, 1)
            : 0;

        // Monthly analytics series for charts
        $monthlyData = $this->monthlyBookings($year, $package, $activeSeason);
        $monthlyReceived = $this->monthlyPayments($year);
        $monthlyExpenses = $this->monthlyExpenses($year, $package, $activeSeason);

        // Operational Readiness
        $flightsThisMonth = $baseQuery()->whereMonth('created_at', $now->month)->where('flight_charges', '>', 0)->count();
        $hotelsThisMonth  = $baseQuery()->whereMonth('created_at', $now->month)->whereHas('hotels')->count();
        $visasApproved    = $baseQuery()->where('visa_charges', '>', 0)->count();
        $flightsTotal     = $baseQuery()->where('flight_charges', '>', 0)->count();
        $hotelsTotal      = $baseQuery()->whereHas('hotels')->count();

        // Recent Bookings
        $recentBookings = $baseQuery()
            ->with(['client', 'company'])
            ->latest()
            ->take(6)
            ->get();

        // Dynamic Top Care-Of / Agent Leaderboard from real bookings
        $topAgents = $baseQuery()
            ->selectRaw("COALESCE(NULLIF(TRIM(care_of), ''), 'Direct Bookings') as agent_name, COUNT(*) as total_bookings, COALESCE(SUM(no_of_pax), 0) as total_pax, COALESCE(SUM(total_amount), 0) as total_sales")
            ->groupBy('agent_name')
            ->orderByDesc('total_sales')
            ->take(6)
            ->get();

        return view('dashboard', compact(
            'activeSeason',
            'package',
            'year',
            'availableYears',

            'totalUsers',
            'usersTrend',
            'totalClients',
            'totalLeads',
            'hotelSalesCount',
            'hotelSalesTotal',
            'roomStockCount',

            'totalExpenses',
            'expensesTrend',
            'totalExpensesPkr',
            'totalExpensesSar',
            'totalExpensesSarInPkr',

            'totalBookings',
            'totalPax',
            'bookingsTrend',

            'totalRevenue',
            'revenueTrend',

            'totalReceived',
            'pendingBalance',
            'receivedTrend',
            'collectionRate',
            'profitMargin',
            'avgPaxPerBooking',

            'profit',
            'isProfit',

            'recentBookings',
            'topAgents',
            'monthlyData',
            'monthlyReceived',
            'monthlyExpenses',

            'flightsThisMonth',
            'hotelsThisMonth',
            'visasApproved',
            'flightsTotal',
            'hotelsTotal'
        ));
    }

    private function monthlyBookings(int $year, string $packageType, ?Season $activeSeason): array
    {
        $rows = Booking::selectRaw('MONTH(created_at) as month, COUNT(*) as total')
            ->where('package_type', $packageType)
            ->where(function ($q) use ($year, $activeSeason) {
                $q->where('package_year', $year);
                if ($activeSeason && (int) $activeSeason->gregorian_year === $year) {
                    $q->orWhereNull('package_year');
                }
            })
            ->groupBy('month')
            ->pluck('total', 'month');

        return collect(range(1, 12))
            ->map(fn ($m) => (int) ($rows[$m] ?? 0))
            ->values()
            ->toArray();
    }

    private function monthlyPayments(int $year): array
    {
        $rows = Transaction::selectRaw('MONTH(COALESCE(payment_date, created_at)) as month, SUM(amount) as total')
            ->where('status', 'confirmed')
            ->groupBy('month')
            ->pluck('total', 'month');

        return collect(range(1, 12))
            ->map(fn ($m) => round((float) ($rows[$m] ?? 0), 2))
            ->values()
            ->toArray();
    }

    private function monthlyExpenses(int $year, string $packageType, ?Season $activeSeason): array
    {
        $rows = ExpenseTransaction::selectRaw('MONTH(COALESCE(date, created_at)) as month, SUM(CASE WHEN currency = "SAR" THEN amount * COALESCE(NULLIF(exchange_rate, 0), 1) ELSE amount END) as total')
            ->where('hajj_umrah', $packageType)
            ->where(function ($q) use ($year, $activeSeason) {
                $q->where('year', $year);
                if ($activeSeason && (int) $activeSeason->gregorian_year === $year) {
                    $q->orWhereNull('year');
                }
            })
            ->groupBy('month')
            ->pluck('total', 'month');

        return collect(range(1, 12))
            ->map(fn ($m) => round((float) ($rows[$m] ?? 0), 2))
            ->values()
            ->toArray();
    }
}
