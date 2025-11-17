<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Appliance;
use App\Models\EnergyConsumption;

class DashboardController extends Controller
{

    public function getEnergyData()
    {
        // Get all active appliances grouped by category
        $appliances = Appliance::where('is_active', true)
            ->get()
            ->groupBy('category')
            ->map(function ($items) {
                return $items->sum(function ($item) {
                    return $item->kwh_per_unit * $item->quantity;
                });
            });

        // Get device counts for status display
        $deviceStatus = Appliance::where('is_active', true)
            ->select('name', 'category', 'quantity')
            ->selectRaw('(kwh_per_unit * quantity) as total_kwh')
            ->orderByDesc('total_kwh')
            ->limit(3)
            ->get()
            ->map(function ($item) {
                return [
                    'name' => $item->category,
                    'kwh' => round($item->total_kwh, 2),
                    'is_online' => true
                ];
            });

        return response()->json([
            'chartData' => $appliances,
            'deviceStatus' => $deviceStatus,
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
