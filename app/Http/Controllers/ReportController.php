<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\File;
use App\Models\Product;
use App\Models\ProductCategory;
use App\Models\ProductBrand;
use App\Models\Unit;
use App\Models\Warehouse;
use App\Models\ProductStock;
use App\Models\StockMovement;
use App\Models\Supplier;
use App\Models\PurchaseOrder;
use App\Models\PurchaseOrderItem;
use App\Models\Customer;
use App\Models\SalesOrder;
use App\Models\SalesOrderItem;
use App\Models\PriceHistory;
use App\Models\ProductImage;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class ReportController extends Controller
{
	public function getIncomeStatement(Request $request)
    {
        $dateTo = $request->input('date_to') ?? now()->toDateString();
        $dateFrom = $request->input('date_from') ?? now()->subMonths(12)->toDateString();
        $ignorePaymentStatus = $request->boolean('ignore_payment_status', false);

        $salesQuery = DB::table('sales_orders')
            ->whereBetween('order_date', [$dateFrom, $dateTo]);

        $purchasesQuery = DB::table('purchase_orders')
            ->whereBetween('order_date', [$dateFrom, $dateTo]);

        if (!$ignorePaymentStatus) {
            $salesQuery->where('payment_status', 'Paid');
            $purchasesQuery->where('payment_status', 'Paid');
        }

        $totalSales = $salesQuery->sum('total_cost');
        $totalPurchases = $purchasesQuery->sum('total_cost');

        $grossProfit = $totalSales - $totalPurchases;

        return response()->json([
            'date_from' => $dateFrom,
            'date_to' => $dateTo,
            'ignore_payment_status' => $ignorePaymentStatus,
            'total_sales' => round($totalSales, 2),
            'total_purchases' => round($totalPurchases, 2),
            'gross_profit' => round($grossProfit, 2),
        ]);
    }

    public function getTopSellingProducts(Request $request)
    {
        $dateFrom = $request->input('date_from') ?? now()->subMonths(12)->toDateString();
        $dateTo = $request->input('date_to') ?? now()->toDateString();
        $limit = $request->input('limit') ?? 10;
        $ignorePaymentStatus = $request->boolean('ignore_payment_status', false);

        $query = DB::table('sales_order_items')
            ->join('sales_orders', 'sales_order_items.sales_order_id', '=', 'sales_orders.id')
            ->join('products', 'sales_order_items.product_id', '=', 'products.id')
            ->whereBetween('sales_orders.order_date', [$dateFrom, $dateTo]);

        if (!$ignorePaymentStatus) {
            $query->where('sales_orders.payment_status', 'Paid');
        }

        $topProducts = $query
            ->select(
                'products.id as product_id',
                'products.name as product_name',
                'products.sku',
                DB::raw('SUM(sales_order_items.quantity) as total_quantity_sold'),
                DB::raw('SUM(sales_order_items.subtotal) as total_revenue'),
                DB::raw('MAX(sales_orders.order_date) as last_sold_date')
            )
            ->groupBy('products.id', 'products.name', 'products.sku')
            ->orderByDesc('total_quantity_sold')
            ->limit($limit)
            ->get();

        return response()->json([
            'date_from' => $dateFrom,
            'date_to' => $dateTo,
            'ignore_payment_status' => $ignorePaymentStatus,
            'top_products' => $topProducts
        ]);
    }

    public function getTopPurchasingProducts(Request $request)
    {
        $dateFrom = $request->input('date_from') ?? now()->subMonths(12)->toDateString();
        $dateTo = $request->input('date_to') ?? now()->toDateString();
        $limit = $request->input('limit') ?? 10;
        $ignoreStatus = $request->boolean('ignore_payment_status', false);

        $topPurchasedQuery = DB::table('purchase_order_items')
            ->join('purchase_orders', 'purchase_order_items.purchase_order_id', '=', 'purchase_orders.id')
            ->join('products', 'purchase_order_items.product_id', '=', 'products.id')
            ->whereBetween('purchase_orders.order_date', [$dateFrom, $dateTo]);

        if (!$ignoreStatus) {
            $topPurchasedQuery->where('purchase_orders.payment_status', 'Paid');
        }

        $topPurchased = $topPurchasedQuery
            ->select(
                'products.id as product_id',
                'products.name as product_name',
                'products.sku',
                DB::raw('SUM(purchase_order_items.quantity) as total_quantity_purchased'),
                DB::raw('SUM(purchase_order_items.subtotal) as total_spent'),
                DB::raw('MAX(purchase_orders.order_date) as last_purchase_date')
            )
            ->groupBy('products.id', 'products.name', 'products.sku')
            ->orderByDesc('total_quantity_purchased')
            ->limit($limit)
            ->get();

        return response()->json([
            'date_from' => $dateFrom,
            'date_to' => $dateTo,
            'top_purchased_products' => $topPurchased
        ]);
    }


    public function getMonthlyFinancialSummary(Request $request)
    {
        $dateFrom = $request->input('date_from') ?? now()->subMonths(12)->startOfMonth()->toDateString();
        $dateTo = $request->input('date_to') ?? now()->endOfMonth()->toDateString();
        $ignorePaymentStatus = $request->boolean('ignore_payment_status', false);

        $salesQuery = DB::table('sales_orders')
            ->selectRaw("DATE_FORMAT(order_date, '%Y-%m') as month, SUM(total_cost) as total_sales")
            ->whereBetween('order_date', [$dateFrom, $dateTo]);

        if (!$ignorePaymentStatus) {
            $salesQuery->where('payment_status', 'Paid');
        }

        $sales = $salesQuery
            ->groupByRaw("DATE_FORMAT(order_date, '%Y-%m')")
            ->pluck('total_sales', 'month');

        $purchasesQuery = DB::table('purchase_orders')
            ->selectRaw("DATE_FORMAT(order_date, '%Y-%m') as month, SUM(total_cost) as total_purchases")
            ->whereBetween('order_date', [$dateFrom, $dateTo]);

        if (!$ignorePaymentStatus) {
            $purchasesQuery->where('payment_status', 'Paid');
        }

        $purchases = $purchasesQuery
            ->groupByRaw("DATE_FORMAT(order_date, '%Y-%m')")
            ->pluck('total_purchases', 'month');

        $months = collect([...$sales->keys(), ...$purchases->keys()])->unique()->sort();

        $summary = $months->map(function ($month) use ($sales, $purchases) {
            $totalSales = (float) ($sales[$month] ?? 0);
            $totalPurchases = (float) ($purchases[$month] ?? 0);
            return [
                'month' => $month,
                'total_sales' => $totalSales,
                'total_purchases' => $totalPurchases,
                'net_profit' => $totalSales - $totalPurchases
            ];
        })->values();

        return response()->json([
            'date_from' => $dateFrom,
            'date_to' => $dateTo,
            'ignore_payment_status' => $ignorePaymentStatus,
            'summary' => $summary
        ]);
    }

   /* public function grossProfitReport(Request $request)
    {
        try {
            $dateFrom = $request->input('date_from');
            $dateTo = $request->input('date_to');
            $groupBy = $request->input('group_by', 'product');
            $ignorePaymentStatus = $request->boolean('ignore_payment_status', false); 
            $costMethod = $request->input('cost_method', 'fifo');


            $salesQuery = DB::table('sales_order_items')
                ->join('sales_orders', 'sales_order_items.sales_order_id', '=', 'sales_orders.id')
                ->join('products', 'sales_order_items.product_id', '=', 'products.id')
                ->leftJoin('product_categories', 'products.category_id', '=', 'product_categories.id')
                ->leftJoin('product_brands', 'products.brand_id', '=', 'product_brands.id')
                ->selectRaw('
                    products.id as product_id,
                    products.sku,
                    products.name as product_name,
                    product_categories.name as category_name,
                    product_brands.name as brand_name,
                    SUM(sales_order_items.quantity) as total_quantity_sold,
                    SUM(sales_order_items.unit_selling_price * sales_order_items.quantity) as total_sales,
                    0 as total_cost,
                    0 as gross_profit
                ')
                ->whereBetween('sales_orders.order_date', [$dateFrom, $dateTo]);

            if (!$ignorePaymentStatus) {
                $salesQuery->where('sales_orders.payment_status', 'Paid');
            }

            $salesQuery->groupBy('products.id', 'products.sku', 'products.name', 'product_categories.name', 'product_brands.name');

            $results = $salesQuery->get();


            $purchaseQuery = DB::table('purchase_order_items')
                ->join('purchase_orders', 'purchase_order_items.purchase_order_id', '=', 'purchase_orders.id')
                ->select('product_id', 'unit_cost', 'quantity', 'purchase_orders.order_date');

            if (!$ignorePaymentStatus) {
                $purchaseQuery->where('purchase_orders.payment_status', 'Paid');
            }

            $purchaseItems = $purchaseQuery->orderBy('purchase_orders.order_date')->get();

            $results->transform(function ($item) use ($purchaseItems, $costMethod, $dateFrom, $dateTo, $ignorePaymentStatus) {
                $totalSold = $item->total_quantity_sold;
                $totalCost = 0;

                if ($costMethod === 'average') {
                    $filtered = $purchaseItems->where('product_id', $item->product_id);
                    $totalQty = $filtered->sum('quantity');
                    $totalValue = $filtered->sum(function ($p) {
                        return $p->unit_cost * $p->quantity;
                    });
                    if ($totalQty > 0) {
                        $avgCost = $totalValue / $totalQty;
                        $totalCost = $avgCost * $totalSold;
                    }
                } elseif ($costMethod === 'fifo') {
                    $remainingQty = $totalSold;
                    foreach ($purchaseItems->where('product_id', $item->product_id) as $p) {
                        if ($remainingQty <= 0) break;
                        $useQty = min($remainingQty, $p->quantity);
                        $totalCost += $useQty * $p->unit_cost;
                        $remainingQty -= $useQty;
                    }
                }

                $item->total_cost = round($totalCost, 2);
                $item->gross_profit = round($item->total_sales - $totalCost, 2);

          
                $priceChangeQuery = DB::table('sales_order_items')
                    ->join('sales_orders', 'sales_order_items.sales_order_id', '=', 'sales_orders.id')
                    ->where('sales_order_items.product_id', $item->product_id)
                    ->whereBetween('sales_orders.order_date', [$dateFrom, $dateTo]);

                if (!$ignorePaymentStatus) {
                    $priceChangeQuery->where('sales_orders.payment_status', 'Paid');
                }

                $priceChanges = $priceChangeQuery
                    ->select('sales_order_items.unit_selling_price', 'sales_orders.order_date')
                    ->orderBy('sales_orders.order_date')
                    ->get();

                $distinctPrices = [];
                $lastChangeDate = null;
                $lastSeenPrice = null;

                foreach ($priceChanges as $entry) {
                    if ($lastSeenPrice === null || $entry->unit_selling_price != $lastSeenPrice) {
                        $distinctPrices[] = $entry->unit_selling_price;
                        $lastSeenPrice = $entry->unit_selling_price;
                        $lastChangeDate = $entry->order_date;
                    }
                }

                $item->price_changes_count = count($distinctPrices) > 1 ? count($distinctPrices) - 1 : 0;
                $item->last_price_change_date = $lastChangeDate;

                return $item;
            });

            if ($groupBy === 'category') {
                $grouped = $results->groupBy('category_name')->map(function ($items, $category) {
                    return [
                        'category_name' => $category,
                        'total_quantity_sold' => $items->sum('total_quantity_sold'),
                        'total_sales' => $items->sum('total_sales'),
                        'total_cost' => $items->sum('total_cost'),
                        'gross_profit' => $items->sum('gross_profit'),
                    ];
                })->values();
                return response()->json(['data' => $grouped]);
            }

            if ($groupBy === 'brand') {
                $grouped = $results->groupBy('brand_name')->map(function ($items, $brand) {
                    return [
                        'brand_name' => $brand,
                        'total_quantity_sold' => $items->sum('total_quantity_sold'),
                        'total_sales' => $items->sum('total_sales'),
                        'total_cost' => $items->sum('total_cost'),
                        'gross_profit' => $items->sum('gross_profit'),
                    ];
                })->values();
                return response()->json(['data' => $grouped]);
            }

            return response()->json(['data' => $results]);
        } catch (\Exception $e) {
            return response()->json([
                'error' => 'Server error',
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ], 500);
        }
    }*/

    public function grossProfitReport(Request $request)
    {
        try {
            $dateFrom = $request->input('date_from');
            $dateTo = $request->input('date_to');
            $groupBy = $request->input('group_by', 'product');
            $ignorePaymentStatus = $request->boolean('ignore_payment_status', false); 
            $costMethod = $request->input('cost_method', 'fifo');

            $salesQuery = DB::table('sales_order_items')
                ->join('sales_orders', 'sales_order_items.sales_order_id', '=', 'sales_orders.id')
                ->join('products', 'sales_order_items.product_id', '=', 'products.id')
                ->leftJoin('product_categories', 'products.category_id', '=', 'product_categories.id')
                ->leftJoin('product_brands', 'products.brand_id', '=', 'product_brands.id')
                ->selectRaw('
                    products.id as product_id,
                    products.sku,
                    products.name as product_name,
                    product_categories.name as category_name,
                    product_brands.name as brand_name,
                    SUM(sales_order_items.quantity) as total_quantity_sold,
                    SUM(sales_order_items.unit_selling_price * sales_order_items.quantity) as total_sales,
                    0 as total_cost,
                    0 as gross_profit
                ')
                ->whereBetween('sales_orders.order_date', [$dateFrom, $dateTo]);

            if (!$ignorePaymentStatus) {
                $salesQuery->where('sales_orders.payment_status', 'Paid');
            }

            $salesQuery->groupBy('products.id', 'products.sku', 'products.name', 'product_categories.name', 'product_brands.name');

            $results = $salesQuery->get();

            $purchaseQuery = DB::table('purchase_order_items')
                ->join('purchase_orders', 'purchase_order_items.purchase_order_id', '=', 'purchase_orders.id')
                ->select('product_id', 'unit_cost', 'quantity', 'purchase_orders.order_date');

            if (!$ignorePaymentStatus) {
                $purchaseQuery->where('purchase_orders.payment_status', 'Paid');
            }

            $purchaseItems = $purchaseQuery->orderBy('purchase_orders.order_date')->get();

            $results->transform(function ($item) use ($purchaseItems, $costMethod, $dateFrom, $dateTo, $ignorePaymentStatus) {
                $totalSold = $item->total_quantity_sold;
                $totalCost = 0;

                if ($costMethod === 'average') {
    $productId = $item->product_id;

    // Get all purchases up to dateTo
    $purchases = $purchaseItems
        ->where('product_id', $productId)
        ->filter(fn($p) => $p->order_date <= $dateTo)
        ->values();

    // Get total units sold before + during period
    $priorSalesQty = DB::table('sales_order_items')
        ->join('sales_orders', 'sales_order_items.sales_order_id', '=', 'sales_orders.id')
        ->where('sales_order_items.product_id', $productId)
        ->where('sales_orders.order_date', '<=', $dateTo);

    if (!$ignorePaymentStatus) {
        $priorSalesQty->where('sales_orders.payment_status', 'Paid');
    }

    $totalUnitsSold = $priorSalesQty->sum('sales_order_items.quantity');

    // Compute cost of those units (simulate FIFO)
    $unitsToMatch = $totalUnitsSold;
    $totalHistoricalCost = 0;

    foreach ($purchases as $purchase) {
        if ($unitsToMatch <= 0) break;

        $consume = min($unitsToMatch, $purchase->quantity);
        $totalHistoricalCost += $consume * $purchase->unit_cost;
        $unitsToMatch -= $consume;
    }

    // Now compute weighted average cost
    $averageCost = $totalHistoricalCost / max($totalUnitsSold, 1); // prevent div by zero

    // Apply to units sold during period
    $currentPeriodQty = $item->total_quantity_sold;
    $totalCost = $averageCost * $currentPeriodQty;
}
 elseif ($costMethod === 'fifo') {
                $productId = $item->product_id;

                // 1. Get all purchases up to dateTo
                $purchases = $purchaseItems
                    ->where('product_id', $productId)
                    ->filter(fn($p) => $p->order_date <= $dateTo)
                    ->values(); // reindex for safety

                // 2. Get total sold before the period to adjust stock
                $priorSalesQuery = DB::table('sales_order_items')
                    ->join('sales_orders', 'sales_order_items.sales_order_id', '=', 'sales_orders.id')
                    ->where('sales_order_items.product_id', $productId)
                    ->where('sales_orders.order_date', '<', $dateFrom);

                if (!$ignorePaymentStatus) {
                    $priorSalesQuery->where('sales_orders.payment_status', 'Paid');
                }

                $qtySoldBeforePeriod = $priorSalesQuery->sum('sales_order_items.quantity');

                // 3. Simulate FIFO
                $remainingQty = $item->total_quantity_sold;
                $cost = 0;

                foreach ($purchases as $purchase) {
                    if ($qtySoldBeforePeriod > 0) {
                        // Deduct old sales from inventory
                        $deduct = min($qtySoldBeforePeriod, $purchase->quantity);
                        $purchase->quantity -= $deduct;
                        $qtySoldBeforePeriod -= $deduct;
                    }

                    if ($purchase->quantity <= 0) continue;
                    if ($remainingQty <= 0) break;

                    $usedQty = min($remainingQty, $purchase->quantity);
                    $cost += $usedQty * $purchase->unit_cost;
                    $remainingQty -= $usedQty;
                }

                $totalCost = $cost;
            }


                $item->total_cost = round($totalCost, 2);
                $item->gross_profit = round($item->total_sales - $totalCost, 2);

                $priceChangeQuery = DB::table('sales_order_items')
                    ->join('sales_orders', 'sales_order_items.sales_order_id', '=', 'sales_orders.id')
                    ->where('sales_order_items.product_id', $item->product_id)
                    ->whereBetween('sales_orders.order_date', [$dateFrom, $dateTo]);

                if (!$ignorePaymentStatus) {
                    $priceChangeQuery->where('sales_orders.payment_status', 'Paid');
                }

                $priceChanges = $priceChangeQuery
                    ->select('sales_order_items.unit_selling_price', 'sales_orders.order_date')
                    ->orderBy('sales_orders.order_date')
                    ->get();

                $distinctPrices = [];
                $lastChangeDate = null;
                $lastSeenPrice = null;

                foreach ($priceChanges as $entry) {
                    if ($lastSeenPrice === null || $entry->unit_selling_price != $lastSeenPrice) {
                        $distinctPrices[] = $entry->unit_selling_price;
                        $lastSeenPrice = $entry->unit_selling_price;
                        $lastChangeDate = $entry->order_date;
                    }
                }

                $item->price_changes_count = count($distinctPrices) > 1 ? count($distinctPrices) - 1 : 0;
                $item->last_price_change_date = $lastChangeDate;

                return $item;
            });

            if ($groupBy === 'category') {
                $grouped = $results->groupBy('category_name')->map(function ($items, $category) {
                    return [
                        'category_name' => $category,
                        'total_quantity_sold' => $items->sum('total_quantity_sold'),
                        'total_sales' => $items->sum('total_sales'),
                        'total_cost' => $items->sum('total_cost'),
                        'gross_profit' => $items->sum('gross_profit'),
                    ];
                })->values();
                return response()->json(['data' => $grouped]);
            }

            if ($groupBy === 'brand') {
                $grouped = $results->groupBy('brand_name')->map(function ($items, $brand) {
                    return [
                        'brand_name' => $brand,
                        'total_quantity_sold' => $items->sum('total_quantity_sold'),
                        'total_sales' => $items->sum('total_sales'),
                        'total_cost' => $items->sum('total_cost'),
                        'gross_profit' => $items->sum('gross_profit'),
                    ];
                })->values();
                return response()->json(['data' => $grouped]);
            }

            return response()->json(['data' => $results]);
        } catch (\Exception $e) {
            return response()->json([
                'error' => 'Server error',
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ], 500);
        }
    }











}