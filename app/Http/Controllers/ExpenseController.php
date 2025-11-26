<?php

namespace App\Http\Controllers;

use App\Models\Expense;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class ExpenseController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $expense = Expense::all();

        if ($expense->isEmpty()) {
            return response()->json([
                "success" => true,
                "message" => "Resource Data Not Found!"
            ]);
        }

        return response()->json([
            "success" => true,
            "message" => "Get All Expenses",
            "data" => $expense
        ], 200);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'product_name' => 'required|string|max:255',
            'quantity'     => 'required|integer|min:1',
            'price'        => 'required|numeric|min:0',
            'date'         => 'required|date',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => $validator->errors()
            ], 422);
        }

        $expense = Expense::create([
            'product_name' => $request->product_name,
            'quantity'     => $request->quantity,
            'price'        => $request->price,
            'date'         => $request->date,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Expense added successfully!',
            'data'    => $expense
        ], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $expense = Expense::find($id);

        if (!$expense) {
            return response()->json([
                'success' => false,
                'message' => "Resource Data Not Found!"
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'Get Detail Expense',
            'data' => $expense
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $expense = Expense::find($id);

        if (!$expense) {
            return response()->json([
                'success' => false,
                'message' => "Resource Data Not Found!"
            ], 404);
        }

        $validator = Validator::make($request->all(), [
            'product_name' => 'required|string|max:255',
            'quantity'     => 'required|integer|min:1',
            'price'        => 'required|numeric|min:0',
            'date'         => 'required|date',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => $validator->errors()
            ], 422);
        }

        $expense->update([
            'product_name' => $request->product_name,
            'quantity'     => $request->quantity,
            'price'        => $request->price,
            'date'         => $request->date,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Expense updated successfully!',
            'data' => $expense
        ], 200);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $expense = Expense::find($id);

        if (!$expense) {
            return response()->json([
                'success' => false,
                'message' => 'Expense not found!'
            ], 404);
        }

        $expense->delete();

        return response()->json([
            'success' => true,
            'message' => 'Expense deleted successfully!'
        ], 200);
    }
}
