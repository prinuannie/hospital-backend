<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Admission;
use App\Models\Patient;
use Illuminate\Http\Request;

class AdmissionController extends Controller
{
    public function index()
    {
        return response()->json(Admission::latest()->paginate(20));
    }

    public function store(Request $request)
    {
        $request->validate([
            'patient_id' => 'required|string',
            'admission_date' => 'required|date',
            'discharge_date' => 'required|date|after_or_equal:admission_date',
            'insurance_covered' => 'required|boolean',
            'discharge_summary' => 'nullable|string',
            'receipts.*' => 'nullable|file|mimes:pdf,jpg,jpeg,png,webp|max:10240',
        ]);

        $patient = Patient::findByBusinessPatientId($request->patient_id);
        if (!$patient) {
            return response()->json(['message' => 'No patient found for this patient_id.'], 422);
        }

        $receiptPaths = [];
        if ($request->hasFile('receipts')) {
            foreach ($request->file('receipts') as $file) {
                $receiptPaths[] = $file->store('receipts', 'public');
            }
        }

        $admission = Admission::create([
            'patient_id' => $request->patient_id,
            'patient_name' => $patient->name,
            'admission_date' => $request->admission_date,
            'discharge_date' => $request->discharge_date,
            'insurance_covered' => $request->insurance_covered,
            'discharge_summary' => $request->discharge_summary,
            'receipts' => $receiptPaths,
        ]);

        return response()->json([
            'message' => 'Admission details saved successfully',
            'data' => $admission,
        ], 201);
    }
}
