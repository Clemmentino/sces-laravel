<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Appliance;
use App\Models\ApplianceUsageLog;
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
            ->select(
                'appliances.category',
                'appliances.model',
                DB::raw('SUM(appliance_usage_logs.energy_consumed_wh) / 1000 as total_kwh'),
                DB::raw('MAX(appliances.status) as status')
            )
            ->groupBy('appliances.category', 'appliances.model')
            ->orderByDesc('total_kwh')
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
    }

    public function getConsumptionData(Request $request)
    {
        $todayStart = Carbon::today()->startOfDay();
        $todayEnd = Carbon::today()->endOfDay();

        $hourlyConsumption = ApplianceUsageLog::whereBetween('start_time', [$todayStart, $todayEnd])
            ->select(
                DB::raw('HOUR(start_time) as hour'),
                DB::raw('SUM(energy_consumed_wh) / 1000 as total_kwh')
            )
            ->groupBy(DB::raw('HOUR(start_time)'))
            ->orderBy('hour')
            ->get();

        $chartData = $hourlyConsumption->map(function ($item) {
            $hour = $item->hour;
            $label = $hour == 0
                ? "12 AM"
                : ($hour < 12
                    ? "{$hour} AM"
                    : ($hour == 12 ? "12 PM" : ($hour - 12) . " PM"));

            return [
                'hour' => $label,
                'kwh' => round($item->total_kwh, 2)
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



