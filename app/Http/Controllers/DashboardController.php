<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Appliance;
use App\Models\EnergyConsumption;

class DashboardController extends Controller
{
    public function index()
    {
        return view('dashboard');
    }

    public function getEnergyData()
    {
        // Group by appliance name (not category since it doesn't exist)
        $appliances = Appliance::where('is_active', true)
            ->get()
            ->groupBy('appliance')  // Changed from 'category' to 'appliance'
            ->map(function ($items) {
                return $items->sum(function ($item) {
                    return $item->kwh_per_unit * $item->quantity;
                });
            });

        // Get top 3 appliances for device status
        $deviceStatus = Appliance::where('is_active', true)
            ->get()
            ->map(function ($item) {
                return [
                    'name' => $item->appliance,  // Changed from 'category'
                    'kwh' => round($item->kwh_per_unit * $item->quantity, 2),
                    'is_online' => true,
                    'total_kwh' => $item->kwh_per_unit * $item->quantity
                ];
            })
            ->sortByDesc('total_kwh')
            ->take(3)
            ->values()  // Reset array keys
            ->map(function ($item) {
                unset($item['total_kwh']); // Remove sorting field
                return $item;
            });

        return response()->json([
            'chartData' => $appliances->toArray(),  // Convert to array for Chart.js
            'deviceStatus' => $deviceStatus->values()->toArray(),
            'total' => round($appliances->sum(), 2)
        ]);
    }



    public function getConsumptionData(Request $request)
    {
        $date = $request->input('date', now()->format('Y-m-d'));

        $consumption = EnergyConsumption::where('date', $date)
            ->whereBetween('hour', [6, 22])
            ->orderBy('hour')
            ->get();

        $chartData = $consumption->map(function ($item) {
            $hour = $item->hour;
            $label = $hour < 12
                ? "{$hour} AM"
                : ($hour === 12 ? "12 PM" : ($hour - 12) . " PM");

            return [
                'hour' => $label,
                'kwh' => (float) $item->kwh
            ];
        });

        $values = $consumption->pluck('kwh')->toArray();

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
            'chartData' => $chartData,
            'analysis' => [
                'peakTime' => $chartData[$peakIndex]['hour'],
                'peakKwh' => $maxVal,
                'lowTime' => $chartData[$lowIndex]['hour'],
                'lowKwh' => $minVal,
                'variance' => $variance,
                'variancePercent' => $variancePercent
            ]
        ]);
    }
}
