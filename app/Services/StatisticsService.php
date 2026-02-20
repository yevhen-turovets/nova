<?php

namespace App\Services;


use App\Helpers\CurrencyFormatter;
use App\Models\Customer;
use App\Models\Order;
use App\Models\OrderStatus;
use App\Models\OrderClaim;
use App\Models\Seller;
use App\Models\SellerTransaction;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class StatisticsService
{

    public function getMonthCustomersData($dateFormat = 'd M')
    {

        $customersCountCurrentMonth = Customer::countWithOrdersForPeriod(Carbon::now()->subDays(30)->startOfDay(), Carbon::now())->count();
        $customersCountPreviousMonth = Customer::countWithOrdersForPeriod(Carbon::now()->subDays(60)->startOfDay(), Carbon::now()->subDays(31)->endOfDay())->count();
        $percentChange = Order::calculateAmountPercentageChange($customersCountCurrentMonth, $customersCountPreviousMonth);

        return [
            'amount' => $customersCountCurrentMonth,
            'percent_change' => $percentChange,
            'trend' => $percentChange > 0 ? '1' : '0',
            'placeholder_last' => 'last 30 days',
            'placeholder_range' => Carbon::now()->subDays(30)->format($dateFormat) . ' - ' . Carbon::now()->format($dateFormat),
        ];
    }

    public function getMonthAverageOrderAmount($dateFormat = 'd M')
    {

        $previousOrderAvgAmount = Order::completedBetweenDates(Carbon::now()->subDays(60)->startOfDay(), Carbon::now()->subDays(31)->endOfDay())->avg('total_amount') ?? 0;
        $currentOrderAvgAmount = Order::completedBetweenDates(Carbon::now()->subDays(30)->startOfDay(), Carbon::now())->avg('total_amount') ?? 0;
        $percentChange = Order::calculateAmountPercentageChange($currentOrderAvgAmount, $previousOrderAvgAmount);

        return [
            'amount' => CurrencyFormatter::formatPrice(round($currentOrderAvgAmount, 2), config('app.instance_currency')),
            'percent_change' => $percentChange,
            'trend' => $percentChange > 0 ? '1' : '0',
            'placeholder_last' => 'last 30 days',
            'placeholder_range' => Carbon::now()->subDays(30)->startOfDay()->format($dateFormat) . ' - ' . Carbon::now()->format($dateFormat),
        ];
    }

    public function getOrdersData()
    {
        $dates = $this->getDates();

        return [
            'today' => $this->calculatePeriodData(Carbon::parse($dates['today_start']), Carbon::parse($dates['today_end']), 'yesterday'),
            'current_week' => $this->calculatePeriodData(Carbon::now()->subDays(7)->startOfDay(), Carbon::now()->endOfDay(), 'last week'),
            'current_month' => $this->calculatePeriodData(Carbon::now()->subDays(30)->startOfDay(), Carbon::now()->endOfDay(), 'last 30 days'),
            'current_year' => $this->calculatePeriodData(
                Carbon::parse($dates['current_year_start']),
                Carbon::parse($dates['current_year_end']),
                Carbon::parse($dates['previous_year_start'])->format('Y'),
                Carbon::parse($dates['current_year_start'])->format('Y') . ' Sales'
            )
        ];
    }

    private function getDates()
    {
        $today = Carbon::now();
        $yesterday = Carbon::yesterday();

        $currentWeekStart = Carbon::now()->startOfWeek();
        $currentWeekEnd = Carbon::now()->endOfWeek();
        $previousWeekStart = Carbon::now()->subWeek()->startOfWeek();
        $previousWeekEnd = Carbon::now()->subWeek()->endOfWeek();

        $currentMonthStart = Carbon::now()->startOfMonth();
        $currentMonthEnd = Carbon::now()->endOfMonth();
        $previousMonthStart = Carbon::now()->subMonth()->startOfMonth();
        $previousMonthEnd = Carbon::now()->subMonth()->endOfMonth();

        $currentYearStart = Carbon::now()->startOfYear();
        $currentYearEnd = Carbon::now()->endOfYear();
        $previousYearStart = Carbon::now()->subYear()->startOfYear();
        $previousYearEnd = Carbon::now()->subYear()->endOfYear();

        $oneYearAgoStart = Carbon::now()->subYear()->startOfDay();
        $twoYearsAgoStart = Carbon::now()->subYears(2)->startOfDay();

        return [
            'today_start' => $today->copy()->startOfDay()->toDateTimeString(),
            'today_end' => $today->copy()->endOfDay()->toDateTimeString(),
            'yesterday' => $yesterday->toDateTimeString(),
            'yesterday_start' => $yesterday->copy()->startOfDay()->toDateTimeString(),
            'yesterday_end' => $yesterday->copy()->endOfDay()->toDateTimeString(),
            'current_week_start' => $currentWeekStart->toDateTimeString(),
            'current_week_end' => $currentWeekEnd->toDateTimeString(),
            'previous_week_start' => $previousWeekStart->toDateTimeString(),
            'previous_week_end' => $previousWeekEnd->toDateTimeString(),
            'current_month_start' => $currentMonthStart->toDateTimeString(),
            'current_month_end' => $currentMonthEnd->toDateTimeString(),
            'previous_month_start' => $previousMonthStart->toDateTimeString(),
            'previous_month_end' => $previousMonthEnd->toDateTimeString(),
            'current_year_start' => $currentYearStart->toDateTimeString(),
            'current_year_end' => $currentYearEnd->toDateTimeString(),
            'previous_year_start' => $previousYearStart->toDateTimeString(),
            'previous_year_end' => $previousYearEnd->toDateTimeString(),
            'one_year_ago_start' => $oneYearAgoStart->toDateTimeString(),
            'one_year_ago_month_end' => $oneYearAgoStart->copy()->endOfMonth()->toDateTimeString(),
            'two_years_ago_start' => $twoYearsAgoStart->toDateTimeString()
        ];
    }

    private function calculatePeriodData($start, $end, $lastPlaceholder, $cardHeading = null, $dateFormat = 'd M')
    {
        $duration = $start->diff($end);
        $previousPeriodStart = $start->copy()->sub($duration);
        $previousPeriodEnd = $end->copy()->sub($duration);

        $previousAmount = Order::completedBetweenDates($previousPeriodStart, $previousPeriodEnd)->get()->sum('total_amount');
        $currentAmount = Order::completedBetweenDates($start, $end)->get()->sum('total_amount');
        $percentChange = Order::calculateAmountPercentageChange($currentAmount, $previousAmount);

        $placeholderRange = match (true) {
            $lastPlaceholder === 'yesterday' => $start->copy()->format($dateFormat),
            default => $start->copy()->format($dateFormat) . ' - ' . $end->copy()->format($dateFormat),
        };

        $amountDifference = round($currentAmount - $previousAmount, 2);

        return [
            'previous_period_start' => $previousPeriodStart->format($dateFormat),
            'previous_period_end' => $previousPeriodEnd->format($dateFormat),
            'previous' => $previousAmount,
            'current' => $currentAmount,
            'card_heading' => $cardHeading,
            'amount' => CurrencyFormatter::formatPrice($currentAmount, config('app.instance_currency')),
            'amount_difference' => $amountDifference,
            'percent_change' => $percentChange,
            'trend' => $percentChange < 0 ? '0' : '1',
            'placeholder_last' => $lastPlaceholder,
            'placeholder_range' => $placeholderRange,
            'duration' => $duration
        ];
    }

    public function getOrdersRevenueData()
    {

        $dates = $this->getDates();

        // Calculate last year data
        ['gross' => $grossLastYearAmount, 'net' => $netLastYearAmount] = $this->calculateGrossNetAmount($dates['one_year_ago_start'], $dates['current_month_end']);

        ['gross' => $previousGrossLastYearAmount, 'net' => $previousNetLastYearAmount] = $this->calculateGrossNetAmount($dates['two_years_ago_start'], $dates['one_year_ago_month_end']);

        $lastYearGrossPercentChange = Order::calculateAmountPercentageChange($grossLastYearAmount, $previousGrossLastYearAmount);
        $lastYearNetPercentChange = Order::calculateAmountPercentageChange($netLastYearAmount, $previousNetLastYearAmount);

        $months = collect(range(0, 12))->map(function ($month) {

            $date = Carbon::now()->subMonths(12 - $month);

            return [
                'start_date' => $date->copy()->startOfMonth(),
                'end_date' => $date->copy()->endOfMonth(),
            ];
        });


        $monthlyDataLastYear = $months->map(function ($month) {
            $data = $this->calculateGrossNetAmount($month['start_date'], $month['end_date']);

            return $data;
        });

        $grossLastYearMonthlyData = $monthlyDataLastYear->pluck('gross')->toArray();
        $netLastYearMonthlyData = $monthlyDataLastYear->pluck('net')->toArray();

        // Calculate year data
        ['gross' => $grossYearAmount, 'net' => $netYearAmount] = $this->calculateGrossNetAmount($dates['current_year_start'], $dates['current_year_end']);

        ['gross' => $previousGrossYearAmount, 'net' => $previousNetYearAmount] = $this->calculateGrossNetAmount($dates['previous_year_start'], $dates['previous_year_end']);

        $yearGrossPercentChange = Order::calculateAmountPercentageChange($grossYearAmount, $previousGrossYearAmount);
        $yearNetPercentChange = Order::calculateAmountPercentageChange($netYearAmount, $previousNetYearAmount);

        $months = collect(range(1, 12))->map(function ($month) {
            return [
                'start_date' => Carbon::now()->month($month)->startOfMonth(),
                'end_date' => Carbon::now()->month($month)->endOfMonth(),
            ];
        });

        $monthlyDataYear = $months->map(function ($month) {
            $data = $this->calculateGrossNetAmount($month['start_date'], $month['end_date']);

            return $data;
        });

        $grossYearMonthlyData = $monthlyDataYear->pluck('gross')->toArray();
        $netYearMonthlyData = $monthlyDataYear->pluck('net')->toArray();

        // Calculate month data

        ['gross' => $grossCurrentMonthAmount, 'net' => $netCurrentMonthAmount] = $this->calculateGrossNetAmount($dates['current_month_start'], $dates['current_month_end']);

        ['gross' => $grossPreviousMonthAmount, 'net' => $netPreviousMonthAmount] = $this->calculateGrossNetAmount($dates['previous_month_start'], $dates['previous_month_end']);

        $currentMonthGrossPercentChange = Order::calculateAmountPercentageChange($grossCurrentMonthAmount, $grossPreviousMonthAmount);
        $currentMonthNetPercentChange = Order::calculateAmountPercentageChange($netCurrentMonthAmount, $netPreviousMonthAmount);

        $startOfMonth = Carbon::now()->startOfMonth();
        $endOfMonth = Carbon::now()->endOfMonth();

        $monthDates = collect();

        while ($startOfMonth->lte($endOfMonth)) {
            $monthDates->push($startOfMonth->copy());
            $startOfMonth->addDay();
        }

        $monthlyDataCurrentMonth = $monthDates->map(function ($date) {
            $data = $this->calculateGrossNetAmount($date->startOfDay()->toDateTimeString(), $date->endOfDay()->toDateTimeString());

            return $data;
        });

        $grossCurrentMonthMonthlyData = $monthlyDataCurrentMonth->pluck('gross')->toArray();
        $netCurrentMonthMonthlyData = $monthlyDataCurrentMonth->pluck('net')->toArray();

        // Calculate today data

        ['gross' => $grossTodayAmount, 'net' => $netTodayAmount] = $this->calculateGrossNetAmount($dates['today_start'], $dates['today_end']);

        ['gross' => $grossYesterdayAmount, 'net' => $netYesterdayAmount] = $this->calculateGrossNetAmount($dates['yesterday_start'], $dates['yesterday_end']);

        $todayGrossPercentChange = Order::calculateAmountPercentageChange($grossTodayAmount, $grossYesterdayAmount);
        $todayNetPercentChange = Order::calculateAmountPercentageChange($netTodayAmount, $netYesterdayAmount);

        $startOfToday = Carbon::now()->startOfDay();
        $endOfToday = Carbon::now()->endOfDay();

        $todayDates = collect();

        while ($startOfToday->lte($endOfToday)) {
            $todayDates->push([
                'start' => $startOfToday->copy(),
                'end' => $startOfToday->copy()->endOfHour()
            ]);
            $startOfToday->addHour();
        }


        $todayMonthlyData = $todayDates->map(function ($date) {
            $data = $this->calculateGrossNetAmount($date['start'], $date['end']);

            return $data;
        });


        $grossTodayMonthlyData = $todayMonthlyData->pluck('gross')->toArray();
        $netTodayMonthlyData = $todayMonthlyData->pluck('net')->toArray();

        return [
            'last_year' => [
                'gross_amount' => CurrencyFormatter::formatPrice($grossLastYearAmount, config('app.instance_currency')),
                'net_amount' => CurrencyFormatter::formatPrice($netLastYearAmount, config('app.instance_currency')),
                'gross_percent_change' => $lastYearGrossPercentChange,
                'net_percent_change' => $lastYearNetPercentChange,
                'gross_monthly_data' => $grossLastYearMonthlyData,
                'net_monthly_data' => $netLastYearMonthlyData,
                'placeholder_last' => 'previous year',
            ],
            'year' => [
                'gross_amount' => CurrencyFormatter::formatPrice($grossYearAmount, config('app.instance_currency')),
                'net_amount' => CurrencyFormatter::formatPrice($netYearAmount, config('app.instance_currency')),
                'gross_percent_change' => $yearGrossPercentChange,
                'net_percent_change' => $yearNetPercentChange,
                'gross_monthly_data' => $grossYearMonthlyData,
                'net_monthly_data' => $netYearMonthlyData,
                'placeholder_last' => 'last year',
            ],
            'current_month' => [
                'gross_amount' => CurrencyFormatter::formatPrice($grossCurrentMonthAmount, config('app.instance_currency')),
                'net_amount' => CurrencyFormatter::formatPrice($netCurrentMonthAmount, config('app.instance_currency')),
                'gross_percent_change' => $currentMonthGrossPercentChange,
                'net_percent_change' => $currentMonthNetPercentChange,
                'gross_monthly_data' => $grossCurrentMonthMonthlyData,
                'net_monthly_data' => $netCurrentMonthMonthlyData,
                'placeholder_last' => 'last month',
            ],
            'today' => [
                'gross_amount' => CurrencyFormatter::formatPrice($grossTodayAmount, config('app.instance_currency')),
                'net_amount' => CurrencyFormatter::formatPrice($netTodayAmount, config('app.instance_currency')),
                'gross_percent_change' => $todayGrossPercentChange,
                'net_percent_change' => $todayNetPercentChange,
                'gross_monthly_data' => $grossTodayMonthlyData,
                'net_monthly_data' => $netTodayMonthlyData,
                'placeholder_last' => 'yesterday',
            ],
        ];
    }

    public function calculateGrossNetAmount(string $startDate, string $endDate)
    {
        $grossAmount = Order::completedBetweenDates(Carbon::parse($startDate), Carbon::parse($endDate))->sum('total_amount');
        $netAmount = Order::completedBetweenDates(Carbon::parse($startDate), Carbon::parse($endDate))->get()->sum(function ($order) {
            return round(((float)$order->total_amount - $order->tax_amount), 2);
        });

        return [
            'gross' => $grossAmount,
            'net' => $netAmount,
        ];
    }

    public function getOrdersByStatusPercentData()
    {
        $dates = $this->getDates();

        $ordersByStatusToday = OrderStatus::select('order_statuses.superstatus', DB::raw('COUNT(orders.id) as count'))
            ->leftJoin('orders', function ($join) use ($dates) {
                $join->on('order_statuses.id', '=', 'orders.status_id')->when(session('selected_brand'), function ($query, $brandId) {
                    $query->where('orders.brand_id', $brandId);
                })->whereBetween('orders.created_at', [$dates['today_start'], $dates['today_end']]);
            })
            ->groupBy('order_statuses.superstatus')
            ->orderBy('count', 'desc')
            ->pluck('count', 'order_statuses.superstatus');

        $ordersByStatusThisWeek = OrderStatus::select('order_statuses.superstatus', DB::raw('COUNT(orders.id) as count'))
            ->leftJoin('orders', function ($join) use ($dates) {
                $join->on('order_statuses.id', '=', 'orders.status_id')->when(session('selected_brand'), function ($query, $brandId) {
                    $query->where('orders.brand_id', $brandId);
                })->whereBetween('orders.created_at', [$dates['current_week_start'], $dates['current_week_end']]);
            })
            ->groupBy('order_statuses.superstatus')
            ->orderBy('count', 'desc')
            ->pluck('count', 'order_statuses.superstatus');

        $ordersByStatusThisMonth = OrderStatus::select('order_statuses.superstatus', DB::raw('COUNT(orders.id) as count'))
            ->leftJoin('orders', function ($join) use ($dates) {
                $join->on('order_statuses.id', '=', 'orders.status_id')->when(session('selected_brand'), function ($query, $brandId) {
                    $query->where('orders.brand_id', $brandId);
                })->whereBetween('orders.created_at', [$dates['current_month_start'], $dates['current_month_end']]);
            })
            ->groupBy('order_statuses.superstatus')
            ->orderBy('count', 'desc')
            ->pluck('count', 'order_statuses.superstatus');

        $ordersByStatusThisYear = OrderStatus::select('order_statuses.superstatus', DB::raw('COUNT(orders.id) as count'))
            ->leftJoin('orders', function ($join) use ($dates) {
                $join->on('order_statuses.id', '=', 'orders.status_id')->when(session('selected_brand'), function ($query, $brandId) {
                    $query->where('orders.brand_id', $brandId);
                })->whereBetween('orders.created_at', [$dates['current_year_start'], $dates['current_year_end']]);
            })
            ->groupBy('order_statuses.superstatus')
            ->orderBy('count', 'desc')
            ->pluck('count', 'order_statuses.superstatus');

        $ordersByStatusAllTime = OrderStatus::select('order_statuses.superstatus', DB::raw('COUNT(orders.id) as count'))
            ->leftJoin('orders', function ($join) {
                $join->on('order_statuses.id', '=', 'orders.status_id')
                    ->when(session('selected_brand'), function ($query, $brandId) {
                        $query->where('orders.brand_id', $brandId);
                    });
            })
            ->groupBy('order_statuses.superstatus')
            ->orderBy('count', 'desc')
            ->pluck('count', 'order_statuses.superstatus');


        $todayCount = $ordersByStatusToday->sum();
        $thisWeekCount = $ordersByStatusThisWeek->sum();
        $thisMonthCount = $ordersByStatusThisMonth->sum();
        $thisYearCount = $ordersByStatusThisYear->sum();
        $allTimeCount = $ordersByStatusAllTime->sum();

        $ordersByStatusTodayPercent = $ordersByStatusToday->map(function ($item) use ($todayCount) {
            return $todayCount > 0 ? round(($item / $todayCount) * 100, 2) : 0;
        });

        $ordersByStatusThisWeekPercent = $ordersByStatusThisWeek->map(function ($item) use ($thisWeekCount) {
            return $thisWeekCount > 0 ? round(($item / $thisWeekCount) * 100, 2) : 0;
        });

        $ordersByStatusThisMonthPercent = $ordersByStatusThisMonth->map(function ($item) use ($thisMonthCount) {
            return $thisMonthCount > 0 ? round(($item / $thisMonthCount) * 100, 2) : 0;
        });

        $ordersByStatusThisYearPercent = $ordersByStatusThisYear->map(function ($item) use ($thisYearCount) {
            return $thisYearCount > 0 ? round(($item / $thisYearCount) * 100, 2) : 0;
        });

        $ordersByStatusPercent = $ordersByStatusAllTime->map(function ($item) use ($allTimeCount) {
            return $allTimeCount > 0 ? round(($item / $allTimeCount) * 100, 2) : 0;
        });


        return [
            'today' => $ordersByStatusTodayPercent,
            'current_week' => $ordersByStatusThisWeekPercent,
            'current_month' => $ordersByStatusThisMonthPercent,
            'current_year' => $ordersByStatusThisYearPercent,
            'all_time' => $ordersByStatusPercent,
        ];
    }

    public function getCustomersByCountryPercentData()
    {
        $dates = $this->getDates();

        $customersByCountryAllTime = DB::table('countries')
            ->selectRaw("
        countries.name,
        countries.code,
        COUNT(DISTINCT customers.id) as count
    ")
            ->rightJoin('customers', 'countries.id', 'customers.country_id')
            ->rightJoin('orders', function ($join) {
                $join->on('customers.id', '=', 'orders.customer_id');
                if ($brandId = session('selected_brand')) {
                    $join->where('orders.brand_id', $brandId);
                }
            })
            ->whereNotNull('countries.id')
            ->groupBy('countries.id', 'countries.name', 'countries.code')
            ->orderBy('count', 'desc')
            ->limit(5)
            ->get();


        $customersByCountryToday = DB::table('countries')
            ->selectRaw("
        countries.name,
        countries.code,
        COUNT(DISTINCT customers.id) as count
    ")
            ->rightJoin('customers', 'countries.id', 'customers.country_id')
            ->rightJoin('orders', function ($join) use ($dates) {
                $join->on('customers.id', '=', 'orders.customer_id')->whereBetween('orders.created_at', [$dates['today_start'], $dates['today_end']]);
                if ($brandId = session('selected_brand')) {
                    $join->where('orders.brand_id', $brandId);
                }
            })
            ->whereNotNull('countries.id')
            ->groupBy('countries.id', 'countries.name', 'countries.code')
            ->orderBy('count', 'desc')
            ->limit(5)
            ->get();

        $customersByCountryThisWeek = DB::table('countries')
            ->selectRaw("
        countries.name,
        countries.code,
        COUNT(DISTINCT customers.id) as count
    ")
            ->rightJoin('customers', 'countries.id', 'customers.country_id')
            ->rightJoin('orders', function ($join) use ($dates) {
                $join->on('customers.id', '=', 'orders.customer_id')->whereBetween('orders.created_at', [$dates['current_week_start'], $dates['current_week_end']]);
                if ($brandId = session('selected_brand')) {
                    $join->where('orders.brand_id', $brandId);
                }
            })
            ->whereNotNull('countries.id')
            ->groupBy('countries.id', 'countries.name', 'countries.code')
            ->orderBy('count', 'desc')
            ->limit(5)
            ->get();

        $customersByCountryThisMonth = DB::table('countries')
            ->selectRaw("
        countries.name,
        countries.code,
        COUNT(DISTINCT customers.id) as count
    ")
            ->rightJoin('customers', 'countries.id', 'customers.country_id')
            ->rightJoin('orders', function ($join) use ($dates) {
                $join->on('customers.id', '=', 'orders.customer_id')->whereBetween('orders.created_at', [$dates['current_month_start'], $dates['current_month_end']]);
                if ($brandId = session('selected_brand')) {
                    $join->where('orders.brand_id', $brandId);
                }
            })
            ->whereNotNull('countries.id')
            ->groupBy('countries.id', 'countries.name', 'countries.code')
            ->orderBy('count', 'desc')
            ->limit(5)
            ->get();

        $customersByCountryThisYear = DB::table('countries')
            ->selectRaw("
        countries.name,
        countries.code,
        COUNT(DISTINCT customers.id) as count
    ")
            ->rightJoin('customers', 'countries.id', 'customers.country_id')
            ->rightJoin('orders', function ($join) use ($dates) {
                $join->on('customers.id', '=', 'orders.customer_id')->whereBetween('orders.created_at', [$dates['current_year_start'], $dates['current_year_end']]);
                if ($brandId = session('selected_brand')) {
                    $join->where('orders.brand_id', $brandId);
                }
            })
            ->whereNotNull('countries.id')
            ->groupBy('countries.id', 'countries.name', 'countries.code')
            ->orderBy('count', 'desc')
            ->limit(5)
            ->get();

        $todayCount = $customersByCountryToday->sum('count');
        $thisWeekCount = $customersByCountryThisWeek->sum('count');
        $thisMonthCount = $customersByCountryThisMonth->sum('count');
        $thisYearCount = $customersByCountryThisYear->sum('count');
        $allTimeCount = $customersByCountryAllTime->sum('count');

        $customersByCountryTodayData = $customersByCountryToday->map(function ($item) use ($todayCount) {
            $item->percent = $todayCount > 0 ? round(($item->count / $todayCount) * 100, 2) : 0;

            return $item;
        });

        $customersByCountryThisWeekData = $customersByCountryThisWeek->map(function ($item) use ($thisWeekCount) {
            $item->percent = $thisWeekCount > 0 ? round(($item->count / $thisWeekCount) * 100, 2) : 0;

            return $item;
        });

        $customersByCountryThisMonthData = $customersByCountryThisMonth->map(function ($item) use ($thisMonthCount) {
            $item->percent = $thisMonthCount > 0 ? round(($item->count / $thisMonthCount) * 100, 2) : 0;

            return $item;
        });

        $customersByCountryThisYearData = $customersByCountryThisYear->map(function ($item) use ($thisYearCount) {
            $item->percent = $thisYearCount > 0 ? round(($item->count / $thisYearCount) * 100, 2) : 0;

            return $item;
        });

        $customersByCountryAllTimeData = $customersByCountryAllTime->map(function ($item) use ($allTimeCount) {
            $item->percent = $allTimeCount > 0 ? round(($item->count / $allTimeCount) * 100, 2) : 0;

            return $item;
        });


        return [
            'today' => $customersByCountryTodayData,
            'current_week' => $customersByCountryThisWeekData,
            'current_month' => $customersByCountryThisMonthData,
            'current_year' => $customersByCountryThisYearData,
            'all_time' => $customersByCountryAllTimeData
        ];
    }

    public function getRecentOrdersData()
    {

        $ordersQuery = Order::filterByBrand()->latest()->with(['status', 'payments.paymentMethod']);

        $dates = $this->getDates();

        $todayRecentOrders = $ordersQuery->clone()->whereBetween('created_at', [$dates['today_start'], $dates['today_end']])->take(5)->get();
        $thisMonthRecentOrders = $ordersQuery->clone()->whereBetween('created_at', [$dates['current_month_start'], $dates['current_month_end']])->take(5)->get();
        $thisYearRecentOrders = $ordersQuery->clone()->whereBetween('created_at', [$dates['current_year_start'], $dates['current_year_end']])->take(5)->get();
        $allTimeRecentOrders = $ordersQuery->clone()->take(5)->get();

        $todayRecentOrdersData = $todayRecentOrders->map(function ($order) {
            return $this->mapRecentOrderData($order);
        });

        $thisMonthRecentOrdersData = $thisMonthRecentOrders->map(function ($order) {
            return $this->mapRecentOrderData($order);
        });

        $thisYearRecentOrdersData = $thisYearRecentOrders->map(function ($order) {
            return $this->mapRecentOrderData($order);
        });

        $allTimeRecentOrdersData = $allTimeRecentOrders->map(function ($order) {
            return $this->mapRecentOrderData($order);
        });

        return [
            'today' => $todayRecentOrdersData,
            'this_month' => $thisMonthRecentOrdersData,
            'this_year' => $thisYearRecentOrdersData,
            'all_time' => $allTimeRecentOrdersData,
        ];
    }

    private function mapRecentOrderData($order)
    {
        return [
            'id' => $order->id,
            'amount' => CurrencyFormatter::formatPrice($order->total_amount, config('app.instance_currency')),
            'orderId' => $order->readable_id,
            'date' => Carbon::parse($order->created_at)->format('M j, g:i A'),
            'status' => $order->status->display_name ?? 'N/A',
            'paymentMethod' => $order->paymentMethod->name ?? 'N/A',
        ];
    }

    public function getOrdersByDonutData()
    {

        $categoriesByOrderCount = DB::table('categories')
            ->select('categories.name', DB::raw('COUNT(DISTINCT orders.id) as order_count'))
            ->leftJoin('category_product', 'categories.id', '=', 'category_product.category_id')
            ->leftJoin('products', 'category_product.product_id', '=', 'products.id')
            ->leftJoin('order_items', 'products.id', '=', 'order_items.product_id')
            ->leftJoin('orders', function ($join) {
                $join->on('order_items.order_id', '=', 'orders.id')
                    ->when(session('selected_brand'), function ($query, $brandId) {
                        $query->where('orders.brand_id', $brandId);
                    });
            })
            ->groupBy('categories.id', 'categories.name')
            ->orderBy('order_count', 'desc')
            ->take(3)
            ->get();

        $productsByOrderCount = DB::table('products')
            ->select('products.name', DB::raw('COUNT(DISTINCT orders.id) as order_count'))
            ->leftJoin('order_items', 'products.id', '=', 'order_items.product_id')
            ->leftJoin('orders', function ($join) {
                $join->on('order_items.order_id', '=', 'orders.id')
                    ->when(session('selected_brand'), function ($query, $brandId) {
                        $query->where('orders.brand_id', $brandId);
                    });
            })
            ->groupBy('products.id', 'products.name')
            ->orderBy('order_count', 'desc')
            ->take(3)
            ->get();

        return [
            'types' => [
                'categories' => [
                    'items' => $categoriesByOrderCount,
                    'label' => 'Categories',
                    'singular_label' => 'Category',
                    'value' => 'categories'
                ],
                'products' => [
                    'items' => $productsByOrderCount,
                    'label' => 'Products',
                    'singular_label' => 'Product',
                    'value' => 'products'
                ]
            ],
        ];
    }

    public function getSellerBalance()
    {
        return [
            'payoutBalance' => $this->getPayoutBalance(),
            'totalPayout' => $this->getTotalPayout(),
            'pendingPayoutBalance' => $this->getPendingPayoutBalance()
        ];
    }

    public function getPayoutBalance($dateFormat = 'd M')
    {
        $userId = Auth::id();
        $sellerId = Seller::where('user_id', $userId)->value('id');

        $successTransactionsCredit = SellerTransaction::where('seller_id', $sellerId)->where('status_id', 2)->where('type_id', 1)->whereDate('created_on_utc', '<', Carbon::now()->subDays(21))->sum('amount');
        $successTransactionsPayout = SellerTransaction::where('seller_id', $sellerId)->where('status_id', 2)->where('type_id', 2)->sum('amount');

        $payoutBalance = $successTransactionsCredit - $successTransactionsPayout;

        $firstTransactionDate = OrderClaim::where('seller_id', $sellerId)->min('created_on_utc');

        $lastTransactionDate = OrderClaim::where('seller_id', $sellerId)->where('created_on_utc', '<=', Carbon::now())->max('created_on_utc');

        return [
            'amount' => CurrencyFormatter::formatPrice($payoutBalance, config('app.instance_currency')),
            'placeholder_last' => 'all time',
            'placeholder_range' => Carbon::parse($firstTransactionDate)->format($dateFormat) . ' - ' . Carbon::parse($lastTransactionDate)->format($dateFormat),
        ];
    }

    public function getTotalPayout($dateFormat = 'd M')
    {
        $userId = Auth::id();
        $sellerId = Seller::where('user_id', $userId)->value('id');

        $totalTransactionsSum = SellerTransaction::where('seller_id', $sellerId)->where('status_id', 1)->where('type_id', 2)->sum('amount');

        $successTransactions = SellerTransaction::where('seller_id', $sellerId)->where('status_id', 2)->where('type_id', 2)->sum('amount');

        $firstTransactionDate = OrderClaim::where('seller_id', $sellerId)->min('created_on_utc');

        $lastTransactionDate = OrderClaim::where('seller_id', $sellerId)->where('created_on_utc', '<=', Carbon::now())->max('created_on_utc');

        return [
            'amount' => CurrencyFormatter::formatPrice($successTransactions, config('app.instance_currency')),
            'placeholder_last' => 'all time',
            'placeholder_range' => Carbon::parse($firstTransactionDate)->format($dateFormat) . ' - ' . Carbon::parse($lastTransactionDate)->format($dateFormat),
            'total_transactions_sum' => CurrencyFormatter::formatPrice($totalTransactionsSum, config('app.instance_currency'))
        ];
    }

    public function getPendingPayoutBalance($dateFormat = 'd M')
    {
        $userId = Auth::id();
        $sellerId = Seller::where('user_id', $userId)->value('id');

        $pendingPayoutBalance = SellerTransaction::where('seller_id', $sellerId)->where('status_id', 2)->where('type_id', 1)->whereDate('created_on_utc', '>=', Carbon::now()->subDays(21))->sum('amount');

        return [
            'amount' => CurrencyFormatter::formatPrice($pendingPayoutBalance, config('app.instance_currency')),
        ];
    }

    public function getSellerMonthProfit($dateFormat = 'd M')
    {
        $sellerId = auth()->user()?->seller?->id;

        $monthProfit = OrderClaim::where('seller_id', $sellerId)
            ->whereBetween('created_on_utc', [
                Carbon::now()->subDays(30)->startOfDay(),
                Carbon::now()->endOfDay()
            ])
            ->get()
            ->filter(fn($orderClaim) => $orderClaim->status === 'Completed')
            ->sum('seller_commission');

        $previousMonthProfit = OrderClaim::where('seller_id', $sellerId)
            ->whereBetween('created_on_utc', [
                Carbon::now()->subDays(60)->startOfDay(),
                Carbon::now()->subDays(31)->endOfDay()
            ])
            ->get()
            ->filter(fn($orderClaim) => $orderClaim->status === 'Completed')
            ->sum('seller_commission');

        $growthPercentage = Order::calculateAmountPercentageChange($monthProfit, $previousMonthProfit);

        return [
            'amount_number' => round($monthProfit, 2),
            'amount' => CurrencyFormatter::formatPrice($monthProfit, config('app.instance_currency')),
            'percent_change' => $growthPercentage,
            'trend' => $growthPercentage < 0 ? '0' : '1',
            'placeholder_last' => 'last 30 days',
            'placeholder_range' => Carbon::now()->subDays(30)->format($dateFormat) . ' - ' . Carbon::now()->format($dateFormat)
        ];
    }

    public function getSellerDelayedOrdersRatio($dateFormat = 'd M')
    {
        $sellerId = auth()->user()?->seller?->id;

        $allOrders = OrderClaim::with('order.deliveryMethod')->where('seller_id', $sellerId)
            ->whereBetween('created_on_utc', [
                Carbon::now()->subDays(30)->startOfDay(),
                Carbon::now()->endOfDay()
            ])
            ->get();

        $delayedOrders = $allOrders->filter(function ($orderClaim) {
            return $orderClaim->order->done_at ? $orderClaim->order->ordered_at->diffInMinutes($orderClaim->order->done_at) > $orderClaim->order->deliveryMethod->time_in_minutes : false;
        })->count();

        $delayedOrdersCurrentPercentage = round($allOrders->count() > 0
            ? ($delayedOrders / $allOrders->count()) * 100
            : 0, 2);

        $allOrdersPrevious = OrderClaim::with('order')->where('seller_id', $sellerId)
            ->whereBetween('created_on_utc', [
                Carbon::now()->subDays(60)->startOfDay(),
                Carbon::now()->subDays(31)->endOfDay()
            ])
            ->get();

        $delayedOrdersPrevious = $allOrdersPrevious->filter(function ($orderClaim) {
            return $orderClaim->order->done_at ? $orderClaim->order->ordered_at->diffInMinutes($orderClaim->order->done_at) > $orderClaim->order->deliveryMethod->time_in_minutes : false;
        })->count();

        $delayedOrdersPreviousPercentage = round($allOrdersPrevious->count() > 0
            ? ($delayedOrdersPrevious / $allOrdersPrevious->count()) * 100
            : 0, 2);

        $growthPercentage = Order::calculateAmountPercentageChange($delayedOrdersCurrentPercentage, $delayedOrdersPreviousPercentage);

        return [
            'amount_number' => $delayedOrdersCurrentPercentage,
            'amount' => "$delayedOrdersCurrentPercentage%",
            'percent_change' => $growthPercentage,
            'trend' => $growthPercentage < 0 ? '0' : '1',
            'placeholder_last' => 'last 30 days',
            'placeholder_range' => Carbon::now()->subDays(30)->format($dateFormat) . ' - ' . Carbon::now()->format($dateFormat)
        ];
    }

    public function getSellerOpenOrders($dateFormat = 'd M')
    {
        $sellerId = auth()->user()?->seller->id;

        $openOrders = OrderClaim::where('seller_id', $sellerId)->get()->filter(fn($orderClaim) => $orderClaim->status === 'Claimed')->count();

        return [
            'amount' => number_format($openOrders),
            'percent_change' => null,
            'trend' => null,
            'placeholder_last' => null,
            'placeholder_range' => Carbon::now()->format($dateFormat)
        ];
    }
}
