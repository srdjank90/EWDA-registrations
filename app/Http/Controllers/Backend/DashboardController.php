<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Membership;
use App\Models\Registration;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class DashboardController extends Controller
{
    public function dashboard(Request $request)
    {
        $weekStart = $request->input('week_start') ? Carbon::parse($request->input('week_start')) : Carbon::now();
        $weekStart = $weekStart->startOfWeek(Carbon::MONDAY);
        $weekEnd = $weekStart->copy()->addDays(6)->endOfDay();

        $membershipModuleActive = module_active('membership') && Schema::hasTable('memberships');

        $data = [
            'registrations5daysCount' => $this->getRegistrations5DaysCount(),
            'registrationsTodayCount' => Registration::whereDate('created_at', Carbon::today())->count(),
            'registrationsPercentageChange' => $this->registrationsPercentageChange(),
            'registrations5DaysPrices' => $this->registrations5DaysPrices(),
            'registrationsToddayPrices' => Registration::whereDate('created_at', Carbon::today())->sum('price'),
            'registrationsPricePercentageChange' => $this->registrationsPricePercentageChange(),
            'weeklyRegistrations' => $this->getWeeklyRegistrations($weekStart, $weekEnd),
            'weekStart' => $weekStart->toDateString(),
            'weekEnd' => $weekEnd->toDateString(),
            'latestRegistrations' => $this->getLatestRegistrationsSummary(),
            'pendingRegistrationsCount' => Registration::where('status', 'Pending')->count(),
            'completedRegistrationsCount' => Registration::where('status', 'Completed')->count(),
            'pendingMembershipsCount' => $membershipModuleActive ? Membership::where('status', 'Pending')->count() : 0,
            'completedMembershipsCount' => $membershipModuleActive ? Membership::where('status', 'Completed')->count() : 0,
            'membershipModuleActive' => $membershipModuleActive,
        ];
        return view('backend.dashboard', compact('data'));
    }

    public function registrationsPercentageChange()
    {
        // Dobijanje broja registracija za danas
        $today = Carbon::now()->startOfDay();
        $todayEnd = Carbon::now()->endOfDay();
        $yesterday = Carbon::now()->subDay()->startOfDay();
        $yesterdayEnd = Carbon::now()->subDay()->endOfDay();

        $todayCount = Registration::whereBetween('created_at', [$today, $todayEnd])->count();
        $yesterdayCount = Registration::whereBetween('created_at', [$yesterday, $yesterdayEnd])->count();

        // Izračunavanje procentualne promene
        if ($yesterdayCount > 0) {
            $percentageChange = round((($todayCount - $yesterdayCount) / $yesterdayCount) * 100); // Zaokruženo
        } else {
            $percentageChange = $todayCount > 0 ? 100 : 0; // Ako juče nije bilo registracija
        }


        return $percentageChange;
    }

    public function registrations5DaysPrices()
    {
        // Dobijanje podataka za poslednjih 5 dana
        $prices = Registration::selectRaw('DATE(created_at) as date, SUM(price) as total_price')
            ->where('created_at', '>=', Carbon::now()->subDays(5)->startOfDay())
            ->groupBy('date')
            ->orderBy('date')
            ->get();

        $dates = collect();
        $data = collect();

        for ($i = 5; $i >= 0; $i--) {
            $date = Carbon::now()->subDays($i)->toDateString();
            $dates->push($date);
            $data->push(0); // Postavlja početnu vrednost na 0
        }

        // Mapiranje podataka u nizove
        foreach ($prices as $price) {
            $index = $dates->search($price->date);
            if ($index !== false) {
                $data[$index] = $price->total_price;
            }
        }

        return [
            'labels' => $dates->map(fn($date) => Carbon::parse($date)
                ->locale('sr')
                ->translatedFormat('D d.m.y')),
            'data' => $data
        ];
    }

    public function registrationsPricePercentageChange()
    {
        // Dobijanje ukupnih cena za danas i juče
        $today = Carbon::now()->startOfDay();
        $todayEnd = Carbon::now()->endOfDay();
        $yesterday = Carbon::now()->subDay()->startOfDay();
        $yesterdayEnd = Carbon::now()->subDay()->endOfDay();

        $todayTotal = Registration::whereBetween('created_at', [$today, $todayEnd])->sum('price');
        $yesterdayTotal = Registration::whereBetween('created_at', [$yesterday, $yesterdayEnd])->sum('price');

        // Izračunavanje procentualne promene
        if ($yesterdayTotal > 0) {
            $percentageChange = round((($todayTotal - $yesterdayTotal) / $yesterdayTotal) * 100); // Zaokruženo
        } else {
            $percentageChange = $todayTotal > 0 ? 100 : 0; // Ako juče nije bilo podataka
        }

        return $percentageChange;
    }

    public function getRegistrations5DaysCount()
    {
        // Getting data for last 5 days
        $registrations = Registration::selectRaw('DATE(created_at) as date, COUNT(*) as count')
            ->where('created_at', '>=', Carbon::now()->subDays(5)->startOfDay())
            ->groupBy('date')
            ->orderBy('date')
            ->get();

        // Create empty collection for dates and data
        $dates = collect();
        $data = collect();

        // Fill collections with data
        for ($i = 5; $i >= 0; $i--) {
            $date = Carbon::now()->subDays($i)->toDateString();
            $dates->push($date);
            $data->push(0);
        }

        // Mapping data to correct index
        foreach ($registrations as $registration) {
            $index = $dates->search($registration->date);
            if ($index !== false) {
                $data[$index] = $registration->count;
            }
        }

        return [
            'labels' => $dates->map(fn($date) => Carbon::parse($date)->locale('sr')->translatedFormat('D d.m.y')),
            'data' => $data
        ];
    }

    public function getWeeklyRegistrations(Carbon $weekStart, Carbon $weekEnd)
    {
        $counts = Registration::selectRaw('DATE(created_at) as date, COUNT(*) as count')
            ->whereBetween('created_at', [$weekStart->copy()->startOfDay(), $weekEnd])
            ->groupBy('date')
            ->orderBy('date')
            ->get();

        $payments = Registration::selectRaw('DATE(created_at) as date, SUM(price) as total_price')
            ->whereBetween('created_at', [$weekStart->copy()->startOfDay(), $weekEnd])
            ->groupBy('date')
            ->orderBy('date')
            ->get();

        $dates = collect();
        $countData = collect();
        $paymentData = collect();

        for ($i = 0; $i < 7; $i++) {
            $date = $weekStart->copy()->addDays($i)->toDateString();
            $dates->push($date);
            $countData->push(0);
            $paymentData->push(0);
        }

        foreach ($counts as $count) {
            $index = $dates->search($count->date);
            if ($index !== false) {
                $countData[$index] = $count->count;
            }
        }

        foreach ($payments as $payment) {
            $index = $dates->search($payment->date);
            if ($index !== false) {
                $paymentData[$index] = round($payment->total_price, 2);
            }
        }

        return [
            'labels' => $dates->map(fn($date) => Carbon::parse($date)->format('D d M')),
            'counts' => $countData,
            'payments' => $paymentData,
        ];
    }

    public function getLatestRegistrationsSummary()
    {
        $registrations = Registration::orderByDesc('created_at')->limit(3)->get();
        if ($registrations->isEmpty()) {
            return collect();
        }

        $registrationIds = $registrations->pluck('id');
        $fieldRows = DB::table('registration_section_field_values')
            ->whereIn('registration_id', $registrationIds)
            ->whereIn('name', ['first_name', 'last_name'])
            ->get()
            ->groupBy('registration_id');

        return $registrations->map(function ($registration) use ($fieldRows) {
            $fields = $fieldRows->get($registration->id, collect())->pluck('value', 'name');
            $name = trim(($fields['first_name'] ?? '') . ' ' . ($fields['last_name'] ?? ''));
            if ($name === '') {
                $name = $registration->key;
            }

            return [
                'id' => $registration->id,
                'name' => $name,
                'created_at' => $registration->created_at,
                'price' => $registration->formatted_price,
                'payment_type' => $registration->payment_method_type ?? 'free',
                'status' => $registration->status ?? 'Submitted',
            ];
        });
    }
}
