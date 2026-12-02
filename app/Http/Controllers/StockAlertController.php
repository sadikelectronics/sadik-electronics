<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\StockAlert;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class StockAlertController extends Controller
{
    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'product_id' => ['required', 'integer', 'exists:products,id'],
            'variation_id' => ['nullable', 'integer'],
            'contact' => ['required', 'string', 'max:20'],
        ]);

        $product = Product::with('variations')->where('status', '!=', 'draft')->find($data['product_id']);

        if (! $product) {
            return response()->json(['message' => 'Product not found.'], 404);
        }

        // Which item is out of stock: the chosen variation, or the product itself.
        $variation = null;

        if ($product->variations->isNotEmpty()) {
            $variation = $product->variations->firstWhere('id', (int) ($data['variation_id'] ?? 0));

            if (! $variation) {
                return response()->json(['message' => 'Please choose an option first.'], 422);
            }
        }

        $source = $variation ?? $product;

        if (! str_contains(strtolower((string) $source->stock_status), 'out')) {
            return response()->json(['message' => 'Good news, this item is available now.'], 422);
        }

        // Bangladesh mobile number only.
        $phone = $this->normalizePhone($data['contact']);

        if (! preg_match('/^01[3-9]\d{8}$/', $phone)) {
            return response()->json(['message' => 'Please enter a valid mobile number like 01XXXXXXXXX.'], 422);
        }

        StockAlert::firstOrCreate(
            [
                'product_id' => $product->id,
                'variation_id' => $variation?->id,
                'contact' => $phone,
            ],
            [
                'contact_type' => 'phone',
                'customer_id' => Auth::guard('customer')->id(),
            ],
        );

        // Same answer if they had already asked, so nothing is revealed about other people's requests.
        return response()->json(['message' => 'Thank you! We will let you know when it is back in stock.']);
    }

    /** 01XXXXXXXXX, whether typed as +8801..., 8801..., or with spaces and dashes. */
    private function normalizePhone(string $phone): string
    {
        $d = preg_replace('/\D+/', '', $phone);

        if (str_starts_with($d, '880')) {
            return '0'.substr($d, 3);
        }

        if (strlen($d) === 10 && str_starts_with($d, '1')) {
            return '0'.$d;
        }

        return $d;
    }
}
