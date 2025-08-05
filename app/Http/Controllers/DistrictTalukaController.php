<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\District;
use App\Models\Taluka;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;


class DistrictTalukaController extends Controller
{

    public function store_districts(Request $request)
    {
        // Validate input
        $request->validate([
            'name' => 'required|string',
        ]);

        // Check if the District already exists
        $existingDistrict = District::where('name', $request->name)->first();

        if ($existingDistrict) {
            return response()->json([
                'status' => false,
                'message' => 'District already exists',
                'data' => [
                    'District' => $request->name
                ]
            ], 200);
        }

        // Insert District
        $District = District::create([
            'name' => $request->name
        ]);

        return response()->json([
            'status' => true,
            'message' => 'District inserted successfully',
            'data' => [
                'name' => $request->name,
            ]
        ], 201);
    }


    public function store_taluka(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string',
            'd_id' => 'required|exists:districts,id',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        // Check duplicate Taluka name under same District
        $exists = Taluka::where('name', $request->name)
            ->where('d_id', $request->d_id)
            ->first();

        if ($exists) {
            return response()->json([
                'status' => false,
                'message' => 'Taluka already exists for this District',
                'data' => ['Taluka' => $request->name]
            ], 200);
        }

        $Taluka = Taluka::create([
            'name' => $request->name,
            'd_id' => $request->d_id,
        ]);

        return response()->json([
            'status' => true,
            'message' => 'Taluka inserted successfully',
            'data' => [
                'name' => $Taluka->name,
                'd_id' => $Taluka->d_id
            ]
        ], 201);
    }

    public function index()
    {
        $districts = District::with('talukas')->get();

        $data = [];

        foreach ($districts as $district) {
            $data[] = [
                'district' => $district->name,
                'talukas' => $district->talukas->pluck('name')->toArray()
            ];
        }

        return response()->json($data);
    }
}
