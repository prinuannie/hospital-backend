<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Patient;
use App\Models\Report;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    // Upload Report
    public function upload(Request $request)
    {
        $request->validate([
            'patient_id' => 'required|string',
            'report_name' => 'required',
            'file' => 'required|file|mimes:pdf,jpg,jpeg,png',
        ]);

        $patient = Patient::findByBusinessPatientId($request->patient_id);

        if (! $patient) {
            return response()->json([
                'message' => 'No patient found for this patient_id.',
            ], 422);
        }

        // Upload file
        $filePath = $request->file('file')->store('reports', 'public');

        $report = new Report;
        $report->patient_id = $request->patient_id;
        $report->patient_name = $patient->name;
        $report->report_name = $request->report_name;
        $report->report_type = $request->report_type;
        $report->file = $filePath;
        $report->notes = $request->notes;

        $report->save();

        return response()->json([
            'message' => 'Report uploaded successfully',
            'data' => $report,
        ]);
    }

    // Patient Reports
    public function patientReports($patient_id)
    {
        return response()->json(
            Report::where('patient_id', $patient_id)->get()
        );
    }
}
