<?php

namespace App\Http\Controllers;

use App\Models\Sale;
use Illuminate\Http\Request;

class SalesController extends Controller
{
    public function index(Request $request)
    {
        $sales = Sale::query()
            ->with(['cashier', 'customer', 'payments', 'items'])
            ->when($request->filled('query'), function ($query) use ($request): void {
                $term = $request->string('query')->value();

                $query->where(function ($inner) use ($term): void {
                    $inner->where('sale_number', 'like', "%{$term}%")
                        ->orWhereHas('customer', fn ($customer) => $customer->where('name', 'like', "%{$term}%"));
                });
            })
            ->when($request->filled('payment_method'), function ($query) use ($request): void {
                $query->whereHas('payments', fn ($payment) => $payment->where('method', $request->string('payment_method')->value()));
            })
            ->when($request->filled('date_from'), fn ($query) => $query->whereDate('sold_at', '>=', $request->date('date_from')))
            ->when($request->filled('date_to'), fn ($query) => $query->whereDate('sold_at', '<=', $request->date('date_to')))
            ->latest('sold_at')
            ->get();

        $selectedSale = $request->filled('sale')
            ? $sales->firstWhere('sale_number', $request->string('sale')->value())
            : $sales->first();

        return view('pos.sales', [
            'sales' => $sales,
            'selectedSale' => $selectedSale,
            'filters' => $request->only(['query', 'payment_method', 'date_from', 'date_to']),
        ]);
    }
}
