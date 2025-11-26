<?php

namespace App\Http\Controllers;

use App\Models\Sales;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class SalesController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $sales = Sales::all();

        if ($sales->isEmpty()) {
            return response()->json([
                "success" => true,
                "message" => "Resource Data Not Found!"
            ]);
        }

        return response()->json([
            "success" => true,
            "message" => "Get All Sales Data",
            "data" => $sales
        ], 200);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'nama'  => 'required|string|max:255',
            'phone' => 'required|string|max:20',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => $validator->errors()
            ], 422);
        }

        $sales = Sales::create([
            'nama'  => $request->nama,
            'phone' => $request->phone,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Sales data added successfully!',
            'data'    => $sales
        ], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $sales = Sales::find($id);

        if (!$sales) {
            return response()->json([
                'success' => false,
                'message' => "Sales data not found!"
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'Get Detail Sales Data',
            'data' => $sales
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $sales = Sales::find($id);

        if (!$sales) {
            return response()->json([
                'success' => false,
                'message' => "Sales data not found!"
            ], 404);
        }

        $validator = Validator::make($request->all(), [
            'nama'  => 'required|string|max:255',
            'phone' => 'required|string|max:20',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => $validator->errors()
            ], 422);
        }

        $sales->update([
            'nama'  => $request->nama,
            'phone' => $request->phone,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Sales data updated successfully!',
            'data' => $sales
        ], 200);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $sales = Sales::find($id);

        if (!$sales) {
            return response()->json([
                'success' => false,
                'message' => 'Sales data not found!'
            ], 404);
        }

        $sales->delete();

        return response()->json([
            'success' => true,
            'message' => 'Sales data deleted successfully!'
        ], 200);
    }
}
