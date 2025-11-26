<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class TransactionController extends Controller
{
  // Get all transactions
  public function index()
  {
    $transactions = Transaction::with(['sales', 'product'])->get();

    if ($transactions->isEmpty()) {
      return response()->json([
        "success" => true,
        "message" => "Transaction data not found!",
        "data" => []
      ], 200);
    }

    return response()->json([
      "success" => true,
      "message" => "Get all transaction data",
      "data" => $transactions
    ], 200);
  }

  // Store transaction
  public function store(Request $request)
  {
    $validator = Validator::make($request->all(), [
      'sales_id' => 'required|exists:sales,id',
      'product_id' => 'required|exists:products,id',
      'date' => 'required|date',
      'quantity' => 'required|numeric|min:1',
    ]);

    if ($validator->fails()) {
      return response()->json([
        'success' => false,
        'message' => $validator->errors()
      ], 422);
    }

    $product = \App\Models\Product::find($request->product_id);

    if ($product->stock < $request->quantity) {
      return response()->json([
        'success' => false,
        'message' => "Stok {$product->name} tidak mencukupi! Sisa stok: {$product->stock}"
      ], 400);
    }

    $amount = $request->quantity * $product->price;

    $product->stock -= $request->quantity;
    $product->save();

    $transaction = Transaction::create([
      'sales_id' => $request->sales_id,
      'product_id' => $request->product_id,
      'date' => $request->date,
      'quantity' => $request->quantity,
      'amount' => $amount,
    ]);

    return response()->json([
      'success' => true,
      'message' => 'Transaction added successfully!',
      'data' => $transaction
    ], 201);
  }

  public function show($id)
  {
    $transaction = Transaction::with('sales')->find($id);

    if (!$transaction) {
      return response()->json([
        'success' => false,
        'message' => "Transaction data not found!"
      ], 404);
    }

    return response()->json([
      'success' => true,
      'message' => 'Get detail transaction data',
      'data' => $transaction
    ], 200);
  }

  // Delete transaction
  public function destroy($id)
  {
    $transaction = Transaction::find($id);

    if (!$transaction) {
      return response()->json([
        'success' => false,
        'message' => "Transaction data not found!"
      ], 404);
    }

    $transaction->delete();

    return response()->json([
      'success' => true,
      'message' => 'Transaction deleted successfully!'
    ], 200);
  }
}
