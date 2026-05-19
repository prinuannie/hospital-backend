<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Patient;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PatientController extends Controller
{
    // List Patients
    public function index()
    {
        return response()->json(Patient::latest()->get());
    }

    // Search Patients by partial patient_id
    public function search(Request $request)
    {
        $q = $request->query('q');

        if (empty($q)) {
            return response()->json([]);
        }

        $patients = Patient::where('patient_id', 'like', "%{$q}%")
            ->get(['patient_id', 'name', 'email', 'phone', 'dob', 'gender', 'blood_group']);

        return response()->json($patients);
    }

    /** Resolve a patient by business patient_id (e.g. PAT1234), not Mongo _id. */
    public function showByPatientId(string $patient_id)
    {
        $patient = Patient::findByBusinessPatientId($patient_id);

        if (! $patient) {
            return response()->json([
                'message' => 'Patient not found.',
            ], 404);
        }

        return response()->json($patient);
    }

    // Add Patient
    public function store(Request $request)
    {
        $request->validate([
            'patient_card_image' => 'nullable|image|mimes:jpeg,jpg,png,webp|max:5120',
        ]);

        $attributes = [
            'patient_id' => 'PAT'.rand(1000, 9999),
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'dob' => $request->dob,
            'gender' => $request->gender,
            'blood_group' => $request->blood_group,
            'address' => $request->address,
            'added_date' => $request->added_date,
        ];

        if ($request->hasFile('patient_card_image')) {
            $attributes['patient_card_image'] = $request->file('patient_card_image')->store('patient-cards', 'public');
        }

        $patient = Patient::create($attributes);

        return response()->json([
            'message' => 'Patient added successfully',
            'data' => $patient,
        ]);
    }

    // View Single Patient
    public function show($id)
    {
        return response()->json(
            Patient::findOrFail($id)
        );
    }

    // Update Patient
    public function update(Request $request, $id)
    {
        $request->validate([
            'patient_card_image' => 'nullable|image|mimes:jpeg,jpg,png,webp|max:5120',
        ]);

        $patient = Patient::findOrFail($id);

        $allowed = array_diff((new Patient)->getFillable(), ['patient_id', 'patient_card_image']);
        $data = array_intersect_key($request->all(), array_flip($allowed));

        if ($request->hasFile('patient_card_image')) {
            if ($patient->patient_card_image) {
                Storage::disk('public')->delete($patient->patient_card_image);
            }
            $data['patient_card_image'] = $request->file('patient_card_image')->store('patient-cards', 'public');
        }

        if ($data !== []) {
            $patient->update($data);
        }

        return response()->json([
            'message' => 'Patient updated',
            'data' => $patient->fresh(),
        ]);
    }

    // Delete Patient
    public function destroy($id)
    {
        $patient = Patient::findOrFail($id);

        if ($patient->patient_card_image) {
            Storage::disk('public')->delete($patient->patient_card_image);
        }

        $patient->delete();

        return response()->json([
            'message' => 'Patient deleted',
        ]);
    }
}
