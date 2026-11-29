<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Question;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class QuestionController extends Controller
{
    public function store(Request $request): JsonResponse
    {
        $customer = Auth::guard('customer')->user();

        if (!$customer) {
            $anchor = in_array($request->input('anchor'), ['reviews', 'questions'], true) ? $request->input('anchor') : 'questions';
            session()->put('url.intended', url()->previous() . '#' . $anchor);

            return response()->json(['ok' => false, 'login' => route('login'), 'message' => 'Please login first'], 401);
        }

        $data = $request->validate([
            'product_id' => ['required', 'integer'],
            'question' => ['required', 'string', 'min:5', 'max:1000'],
        ]);

        $product = Product::where('status', '!=', 'draft')->find($data['product_id']);

        if (!$product) {
            return response()->json(['ok' => false, 'message' => 'Product not found'], 422);
        }

        Question::create([
            'product_id' => $product->id,
            'customer_id' => $customer->id,
            'customer_name' => $customer->name,
            'question' => trim($data['question']),
            'is_published' => false,
        ]);

        return response()->json([
            'ok' => true,
            'message' => 'Question submitted. It will appear here after we answer it.',
        ]);
    }
}
