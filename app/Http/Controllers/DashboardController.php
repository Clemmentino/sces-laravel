<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Appliance;
use App\Models\ApplianceUsageLog;
use App\Models\EnergyConsumption;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        return view('dashboard');
    }

    public function getEnergyData()
    {
<<<<<<< Updated upstream
        $todayStart = Carbon::today()->startOfDay();
        $todayEnd = Carbon::today()->endOfDay();

        $energyByCategory = ApplianceUsageLog::join('appliances', 'appliance_usage_logs.appliance_ID', '=', 'appliances.appliance_ID')
            ->whereBetween('appliance_usage_logs.start_time', [$todayStart, $todayEnd])
            ->select(
                'appliances.category',
                DB::raw('SUM(appliance_usage_logs.energy_consumed_wh) / 1000 as total_kwh')
            )
            ->groupBy('appliances.category')
            ->get();

        $chartData = [];
        foreach ($energyByCategory as $item) {
            $chartData[$item->category] = round($item->total_kwh, 3);
        }

        $deviceStatus = ApplianceUsageLog::join('appliances', 'appliance_usage_logs.appliance_ID', '=', 'appliances.appliance_ID')
            ->whereBetween('appliance_usage_logs.start_time', [$todayStart, $todayEnd])
=======
        $today = Carbon::today();
        
        // 1. Try to get data for today
        $deviceConsumption = $this->getDeviceConsumptionForDate($today);
        
        // 2. Fallback to the most recent date with logs if today is empty (for development/simulation)
        if ($deviceConsumption->isEmpty()) {
            $latestLogDate = ApplianceUsageLog::max('start_time');
            if ($latestLogDate) {
                $today = Carbon::parse($latestLogDate)->startOfDay();
                $deviceConsumption = $this->getDeviceConsumptionForDate($today);
            }
        }

        $chartData = [];
        $deviceStatus = [];
        $totalKwh = 0;

        foreach ($deviceConsumption as $item) {
            $kwh = round($item->total_kwh, 2);
            $totalKwh += $kwh;
            
            // Simplify model names for chart keys (remove quotes etc)
            $safeModelName = str_replace(['"', "'"], '', $item->model);
            $chartData[$safeModelName] = $kwh;

            $deviceStatus[] = [
                'name' => $item->model,
                'category' => $item->category,
                'kwh' => $kwh,
                'is_online' => $item->status === 'ON'
            ];
        }

        // Limit chart slices for readability
        if (count($chartData) > 6) {
            $sorted = collect($chartData)->sortDesc();
            $top = $sorted->take(5);
            $others = $sorted->slice(5)->sum();
            
            $chartData = $top->toArray();
            $chartData['Other Devices'] = round($others, 2);
        }

        return response()->json([
            'chartData' => $chartData,
            'deviceStatus' => array_slice($deviceStatus, 0, 8),
            'total' => round($totalKwh, 2),
            'date' => $today->format('Y-m-d')
        ]);
    }

    private function getDeviceConsumptionForDate($date)
    {
        return ApplianceUsageLog::join('appliances', 'appliance_usage_logs.appliance_ID', '=', 'appliances.appliance_ID')
            ->whereDate('appliance_usage_logs.start_time', $date)
>>>>>>> Stashed changes
            ->select(
                'appliances.category',
                'appliances.model',
                DB::raw('SUM(appliance_usage_logs.energy_consumed_wh) / 1000 as total_kwh'),
                DB::raw('MAX(appliances.status) as status')
            )
            ->groupBy('appliances.category', 'appliances.model')
            ->orderByDesc('total_kwh')
<<<<<<< Updated upstream
            ->limit(3)
            ->get()
            ->map(function ($item) {
                $kwh = $item->total_kwh;
                if ($kwh < 0.01) {
                    $formatted = number_format($kwh, 3);
                } else {
                    $formatted = round($kwh, 2);
                }

                return [
                    'name' => $item->category . ' (' . $item->model . ')',
                    'kwh' => $formatted,
                    'is_online' => $item->status === 'ON'
                ];
            });

        $total = array_sum($chartData);

        return response()->json([
            'chartData' => $chartData,
            'deviceStatus' => $deviceStatus->values()->toArray(),
            'total' => round($total, 3)
        ]);
=======
            ->get();
>>>>>>> Stashed changes
    }

    public function getConsumptionData(Request $request)
    {
        $todayStart = Carbon::today()->startOfDay();
        $todayEnd = Carbon::today()->endOfDay();

<<<<<<< Updated upstream
        $hourlyConsumption = ApplianceUsageLog::whereBetween('start_time', [$todayStart, $todayEnd])
            ->select(
                DB::raw('HOUR(start_time) as hour'),
                DB::raw('SUM(energy_consumed_wh) / 1000 as total_kwh')
            )
            ->groupBy(DB::raw('HOUR(start_time)'))
=======
        $hourlyConsumption = EnergyConsumption::whereDate('date', $today)
>>>>>>> Stashed changes
            ->orderBy('hour')
            ->get();

        // Fallback for line chart too
        if ($hourlyConsumption->isEmpty()) {
            $latestDate = EnergyConsumption::max('date');
            if ($latestDate) {
                $hourlyConsumption = EnergyConsumption::whereDate('date', $latestDate)
                    ->orderBy('hour')
                    ->get();
            }
        }

        $chartData = $hourlyConsumption->map(function ($item) {
            $hour = $item->hour;
            $label = $hour == 0
                ? "12 AM"
                : ($hour < 12
                    ? "{$hour} AM"
                    : ($hour == 12 ? "12 PM" : ($hour - 12) . " PM"));

            return [
                'hour' => $label,
                'kwh' => round($item->kwh, 2)
            ];
        });

        $values = $chartData->pluck('kwh')->toArray();

        if (empty($values)) {
            return response()->json([
                'chartData' => [],
                'analysis' => [
                    'peakTime' => '--',
                    'peakKwh' => 0,
                    'lowTime' => '--',
                    'lowKwh' => 0,
                    'variance' => 0,
                    'variancePercent' => 0
                ]
            ]);
        }

        $maxVal = max($values);
        $minVal = min($values);
        $variance = $maxVal - $minVal;
        $variancePercent = $maxVal > 0 ? round(($variance / $maxVal) * 100, 1) : 0;

        $peakIndex = array_search($maxVal, $values);
        $lowIndex = array_search($minVal, $values);

        return response()->json([
            'chartData' => $chartData->values()->toArray(),
            'analysis' => [
                'peakTime' => $chartData[$peakIndex]['hour'],
                'peakKwh' => $maxVal,
                'lowTime' => $chartData[$lowIndex]['hour'],
                'lowKwh' => $minVal,
                'variance' => round($variance, 2),
                'variancePercent' => $variancePercent
            ]
        ]);
    }
}



