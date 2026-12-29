<?php

namespace App\Http\Controllers;

use App\Models\TicketCategory;
use App\Services\VoucherService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class VoucherController extends Controller
{
    public function __construct(protected VoucherService $vouchers) {}

    public function validate(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'concert_id' => ['required', 'integer', 'exists:concerts,id'],
            'quantities' => ['required', 'array'],
            'quantities.*' => ['nullable', 'integer', 'min:0', 'max:5'],
            'voucher_code' => ['required', 'string', 'max:50'],
        ]);

        $concertId = (int) $validated['concert_id'];
        $categories = TicketCategory::query()->where('concert_id', $concertId)->get()->keyBy('id');
        $quantities = array_filter(array_map('intval', $validated['quantities']), fn (int $qty) => $qty > 0);

        $subtotal = 0.0;

        foreach ($quantities as $categoryId => $quantity) {
            $category = $categories->get((int) $categoryId);

            if (! $category || ! $category->isOnSale()) {
                return response()->json(['message' => 'Kategori tiket tidak valid.'], 422);
            }

            $subtotal += (float) $category->price * $quantity;
        }

        if ($subtotal <= 0) {
            return response()->json(['message' => 'Pilih tiket terlebih dahulu.'], 422);
        }

        try {
            $result = $this->vouchers->resolve($validated['voucher_code'], $request->user(), $subtotal);
        } catch (ValidationException $e) {
            return response()->json(['message' => collect($e->errors())->flatten()->first()], 422);
        }

        return response()->json([
            'message' => 'Voucher berhasil diterapkan.',
            'voucher_code' => $result['voucher']->code,
            'name' => $result['voucher']->name,
            'discount' => $result['discount'],
            'subtotal' => $result['subtotal'],
            'total' => $result['total'],
        ]);
    }
}
