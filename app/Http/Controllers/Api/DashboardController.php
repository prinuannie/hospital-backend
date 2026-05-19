<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Admission;
use App\Models\Patient;
use Carbon\Carbon;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function stats(Request $request)
    {
        $months = [];

        for ($i = 5; $i >= 0; $i--) {
            $date = Carbon::now()->subMonths($i);
            $monthName = $date->format('M');
            
            $key = $date->format('Y-m'); 
            
            $months[$key] = [
                'name' => $monthName,
                'patients' => 0,
                'admissions' => 0
            ];
        }

        $startDate = Carbon::now()->subMonths(5)->startOfMonth();

        $patients = Patient::where('created_at', '>=', $startDate)->get();
        foreach ($patients as $p) {
            $dateToUse = $p->added_date ?? $p->created_at;
            $key = Carbon::parse($dateToUse)->format('Y-m');
            if (isset($months[$key])) {
                $months[$key]['patients']++;
            }
        }

        $admissions = Admission::where('created_at', '>=', $startDate)->get();
        foreach ($admissions as $a) {
            $key = $a->created_at->format('Y-m');
            if (isset($months[$key])) {
                $months[$key]['admissions']++;
            }
        }

        return response()->json(array_values($months));
    }
}
