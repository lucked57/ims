<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\File;
use App\Helpers\ImageHelper;
use App\Models\SalesOrder;
use App\Models\SalesOrderItem;
use App\Models\Customer;
use App\Models\Product;
use App\Models\Warehouse;
use App\Models\StockMovement;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class SalesOrderController extends Controller
{
	//customers start
	public function AddNewCustomer(Request $request)
    {
    	try {
	        $validator = Validator::make($request->all(), [
	            'name' => 'required|string|min:2|max:255|unique:customers,name',
	            'email' => 'required|email|max:255',
	            'phone' => [
	                'required',
	                'string',
	                'max:50',
	                'regex:/^[0-9\s\-\+\(\)]+$/'
	            ],
	            'address' => 'required|string|max:255',
	        ]);

		    if ($validator->fails()) {
		        return response()->json([
		            'status' => 'validation_error',
		            'errors' => $validator->errors()
		        ], 422);
		    }

	        Customer::insert([
	            'name' => $request->name,
	            'email' => $request->email,
	            'phone' => $request->phone,
	            'address' => $request->address,
	            'created_at' => now(),
	            'updated_at' => now(),
	        ]);

	        return response()->json('Customer successfully added.');
        
	    } catch (\Exception $e) {
	        return response()->json(['error' => 'Add failed: ' . $e->getMessage()], 500);
	    }
    }

    public function UpdateCustomer(Request $request)
    {
    	 try {
	        $validator = Validator::make($request->all(), [
	            'name' => 'required|string|min:2|max:255|unique:customers,name,' . $request->id,
	            'email' => 'required|email|max:255',
	            'phone' => [
	                'required',
	                'string',
	                'max:50',
	                'regex:/^[0-9\s\-\+\(\)]+$/'
	            ],
	            'address' => 'required|string|max:255',
	        ]);

	        if ($validator->fails()) {
	            return response()->json([
	                'status' => 'validation_error',
	                'errors' => $validator->errors()
	            ], 422);
	        }

	        $category = Customer::findOrFail($request->id);
	        $category->name = $request->name;
	        $category->email = $request->email;
	        $category->phone = $request->phone;
	        $category->address = $request->address;
	        $category->updated_at = now();
	        $category->save();

	        return response()->json('Customer successfully updated.');
	    } catch (\Exception $e) {
	        return response()->json(['error' => 'Update failed: ' . $e->getMessage()], 500);
	    }
    }

    public function RemoveSelectedCustomers(Request $request)
		{
		    try {
		        $ids = $request->input('ids');

		        if (!is_array($ids) || empty($ids)) {
		            return response()->json(['message' => 'No customers selected.'], 400);
		        }

		        $deletableIds = [];
		        $skipped = [];

		        foreach ($ids as $id) {
		            if (!is_numeric($id)) {
		                $skipped[] = "Invalid ID: $id";
		                continue;
		            }

		            $productCount = SalesOrder::where('customer_id', $id)->count();

		            if ($productCount > 0) {
		                $categoryName = Customer::find($id)->name ?? "ID $id";
		                $skipped[] = "Customer \"$categoryName\" is used by $productCount sales_order(s)";
		            } else {
		                $deletableIds[] = $id;
		            }
		        }

		        $deletedCount = 0;
		        if (!empty($deletableIds)) {
		            $deletedCount = Customer::whereIn('id', $deletableIds)->delete();
		        }

		        $message = "$deletedCount customer" . ($deletedCount === 1 ? "y" : "ies") . " removed.";
		        if (!empty($skipped)) {
		            $message .= " Some customers were skipped: " . implode('; ', $skipped);
		        }

		        return response()->json(['message' => $message]);

		    } catch (\Exception $e) {
		        return response()->json(['error' => 'Remove failed: ' . $e->getMessage()], 500);
		    }
		}

		//customers end
		//sales start

		public function AddNewSale(Request $request)
		{
		    try {
		        $allowedStatuses = ['Pending', 'Processing', 'Completed', 'Cancelled'];
		        $allowedPaymentStatuses = ['Unpaid', 'Partially Paid', 'Paid', 'Refunded'];

		        // Validation rules
		        $rules = [
		            'customer_id'     => 'required|exists:customers,id',
		            'order_date'      => 'required|date',
		            'status'          => 'required|string|in:' . implode(',', $allowedStatuses),
		            'total_cost'      => 'required|numeric|min:0',
		            'payment_status'  => 'required|string|in:' . implode(',', $allowedPaymentStatuses),
		        ];

		        if (in_array($request->payment_status, ['Paid', 'Partially Paid'])) {
		            $rules['payment_date'] = 'required|date';
		        } else {
		            $rules['payment_date'] = 'nullable|date';
		        }

		        $validator = Validator::make($request->all(), $rules);

		        if ($validator->fails()) {
		            return response()->json([
		                'status' => 'validation_error',
		                'errors' => $validator->errors()
		            ], 422);
		        }

		        // Generate unique sales order number
		        do {
		            $saleNumber = 'SALE-' . now()->format('Ymd') . '-' . strtoupper(Str::random(6));
		            $exists = DB::table('sales_orders')->where('sale_number', $saleNumber)->exists();
		        } while ($exists);

		        // Insert new sales order (correct table)
		        DB::table('sales_orders')->insert([
		            'sale_number'    => $saleNumber,
		            'customer_id'     => $request->customer_id, 
		            'order_date'      => $request->order_date,
		            'status'          => $request->status,
		            'total_cost'      => $request->total_cost,
		            'created_by'      => Auth::user()->id,
		            'payment_status'  => $request->payment_status,
		            'payment_date'    => $request->payment_date,
		            'created_at'      => now(),
		            'updated_at'      => now(),
		        ]);

		        return response()->json(['message' => 'Sale successfully added.']);

		    } catch (\Exception $e) {
		        return response()->json(['error' => 'Add failed: ' . $e->getMessage()], 500);
		    }
		}


		public function UpdateSale(Request $request)
		{
		    try {
		        $allowedStatuses = ['Pending', 'Processing', 'Completed', 'Cancelled'];
		        $allowedPaymentStatuses = ['Unpaid', 'Partially Paid', 'Paid', 'Refunded'];

		        // Validation rules
		        $rules = [
		            'id'              => 'required|exists:sales_orders,id',
		            'customer_id'     => 'required|exists:customers,id',
		            'order_date'      => 'required|date',
		            'status'          => 'required|string|in:' . implode(',', $allowedStatuses),
		            'total_cost'      => 'required|numeric|min:0',
		            'payment_status'  => 'required|string|in:' . implode(',', $allowedPaymentStatuses),
		        ];

		        if (in_array($request->payment_status, ['Paid', 'Partially Paid'])) {
		            $rules['payment_date'] = 'required|date';
		        } else {
		            $rules['payment_date'] = 'nullable|date';
		        }

		        $validator = Validator::make($request->all(), $rules);

		        if ($validator->fails()) {
		            return response()->json([
		                'status' => 'validation_error',
		                'errors' => $validator->errors()
		            ], 422);
		        }

		        $orderId = $request->id;
		        $currentSubtotal = SalesOrderItem::where('sales_order_id', $orderId)->sum('subtotal');

		        if ($request->total_cost < $currentSubtotal) {
		            return response()->json([
		                'status' => 'validation_error',
		                'errors' => [
		                    'total_cost' => [
		                        'Total cost cannot be less than the current total of all products: ₱' . number_format($currentSubtotal, 2)
		                    ]
		                ]
		            ], 422);
		        }

		        // Update existing order
		        DB::table('sales_orders')->where('id', $request->id)->update([
		            'customer_id'     => $request->customer_id,
		            'order_date'      => $request->order_date,
		            'status'          => $request->status,
		            'total_cost'      => $request->total_cost,
		            'payment_status'  => $request->payment_status,
		            'payment_date'    => $request->payment_date,
		            'updated_at'      => now(),
		        ]);

		        return response()->json(['message' => 'Sale successfully updated.']);

		    } catch (\Exception $e) {
		        return response()->json(['error' => 'Update failed: ' . $e->getMessage()], 500);
		    }
		}

		public function RemoveSelectedSales(Request $request)
		{
		    try {
		        $ids = $request->input('ids');

		        if (!is_array($ids) || empty($ids)) {
		            return response()->json(['message' => 'No sales selected.'], 400);
		        }

		        $deletableIds = [];
		        $skipped = [];

		        foreach ($ids as $id) {
		            if (!is_numeric($id)) {
		                $skipped[] = "Invalid ID: $id";
		                continue;
		            }

		            $productCount = SalesOrderItem::where('sales_order_id', $id)->count();

		            if ($productCount > 0) {
		                $order = SalesOrder::find($id);
		                $orderLabel = $order ? $order->order_number : "Sale ID $id";
		                $skipped[] = "\"$orderLabel\" is used by $productCount item(s) in sales_order_items.";
		            } else {
		                $deletableIds[] = $id;
		            }
		        }

		        $deletedCount = 0;
		        if (!empty($deletableIds)) {
		            $deletedCount = SalesOrder::whereIn('id', $deletableIds)->delete();
		        }

		        $message = "$deletedCount sale" . ($deletedCount === 1 ? " was" : "s were") . " removed.";
		        if (!empty($skipped)) {
		            $message .= " Some sales were skipped: " . implode('; ', $skipped);
		        }

		        return response()->json(['message' => $message]);

		    } catch (\Exception $e) {
		        return response()->json(['error' => 'Remove failed: ' . $e->getMessage()], 500);
		    }
		}

		public function AddProductToSale(Request $request)
		{
		    try {
		        $rules = [
		            'sales_order_id' => 'required|exists:sales_orders,id',
		            'product_id'     => 'required|exists:products,id',
		            'warehouse_id'   => 'required|exists:warehouses,id',
		            'quantity'       => 'required|integer|min:1',
		        ];

		        $validator = Validator::make($request->all(), $rules);

		        if ($validator->fails()) {
		            return response()->json([
		                'status' => 'validation_error',
		                'errors' => $validator->errors()
		            ], 422);
		        }

		        DB::transaction(function () use ($request) {
		            $orderId     = $request->sales_order_id;
		            $productId   = $request->product_id;
		            $warehouseId = $request->warehouse_id;
		            $quantity    = $request->quantity;

		            $product  = Product::findOrFail($productId);
		            $unitCost = $product->selling_price; // we're selling here

		            if ($unitCost === null) {
		                throw new \Exception('Product has no selling price set.');
		            }

		            // Check stock in the warehouse
		            $stock = DB::table('product_stocks')
		                ->where('product_id', $productId)
		                ->where('warehouse_id', $warehouseId)
		                ->first();

		            if (!$stock || $stock->quantity < $quantity) {
		                $availableQty = $stock ? $stock->quantity : 0;
		                throw new \Exception("Not enough stock in warehouse. Available: $availableQty. You can adjust stock by adding this product to a purchase order first.");
		            }

		            $newSubtotal = $unitCost * $quantity;

		            // Check subtotal limit
		            $currentTotal = DB::table('sales_order_items')
		                ->where('sales_order_id', $orderId)
		                ->sum('subtotal');

		            $order = SalesOrder::findOrFail($orderId);
		            if (($currentTotal + $newSubtotal) > $order->total_cost) {
		                throw new \Exception('Cannot add item: total cost would exceed the allowed order total of ₱' . number_format($order->total_cost, 2));
		            }

		            // Insert into sales_order_items
		            DB::table('sales_order_items')->insert([
		                'sales_order_id' => $orderId,
		                'product_id'     => $productId,
		                'warehouse_id'   => $warehouseId,
		                'quantity'       => $quantity,
		                'unit_selling_price'      => $unitCost,
		                'subtotal'       => $newSubtotal,
		                'created_at'     => now(),
		                'updated_at'     => now(),
		            ]);

		            // Subtract from warehouse stock
		            DB::table('product_stocks')
		                ->where('id', $stock->id)
		                ->update([
		                    'quantity'   => $stock->quantity - $quantity,
		                    'updated_at' => now(),
		                ]);

		            // Update total product stock
		            $totalStock = DB::table('product_stocks')
		                ->where('product_id', $productId)
		                ->sum('quantity');

		            DB::table('products')
		                ->where('id', $productId)
		                ->update([
		                    'stock_quantity' => $totalStock,
		                    'updated_at'     => now(),
		                ]);

		            // Log stock movement
		            DB::table('stock_movements')->insert([
		                'product_id'     => $productId,
		                'warehouse_id'   => $warehouseId,
		                'quantity'       => -$quantity, // sale = stock out
		                'movement_type'  => 'out',
		                'reference_type' => 'sales_order',
		                'reference_id'   => $orderId,
		                'created_at'     => now(),
		                'updated_at'     => now(),
		            ]);
		        });

		        return response()->json(['message' => 'Product successfully added to sale and stock updated.']);

		    } catch (\Exception $e) {
		        return response()->json(['error' => 'Add failed: ' . $e->getMessage()], 500);
		    }
		}




		public function RemoveProductFromTheSale(Request $request)
		{
		    try {
		        $id = $request->input('id');

		        if (!is_numeric($id)) {
		            return response()->json(['message' => 'Invalid ID.'], 400);
		        }

		        $item = SalesOrderItem::find($id);

		        if (!$item) {
		            return response()->json(['message' => 'Product not found in sale.'], 404);
		        }

		        DB::transaction(function () use ($item) {
		            // Lock stock record for update
		            $productStock = DB::table('product_stocks')
		                ->where('product_id', $item->product_id)
		                ->where('warehouse_id', $item->warehouse_id)
		                ->lockForUpdate()
		                ->first();

		            if ($productStock) {
		                // Increase the stock quantity in warehouse
		                DB::table('product_stocks')
		                    ->where('id', $productStock->id)
		                    ->update([
		                        'quantity'   => $productStock->quantity + $item->quantity,
		                        'updated_at' => now(),
		                    ]);
		            } else {
		                // Re-create stock record if missing
		                DB::table('product_stocks')->insert([
		                    'product_id'   => $item->product_id,
		                    'warehouse_id' => $item->warehouse_id,
		                    'quantity'     => $item->quantity,
		                    'created_at'   => now(),
		                    'updated_at'   => now(),
		                ]);
		            }

		            // Update total stock in products table
		            $newTotalStock = DB::table('product_stocks')
		                ->where('product_id', $item->product_id)
		                ->sum('quantity');

		            DB::table('products')
		                ->where('id', $item->product_id)
		                ->update([
		                    'stock_quantity' => $newTotalStock,
		                    'updated_at'     => now(),
		                ]);

		            // Log movement in stock_movements table
		            DB::table('stock_movements')->insert([
		                'product_id'     => $item->product_id,
		                'warehouse_id'   => $item->warehouse_id,
		                'quantity'       => $item->quantity, // restoring, so positive
		                'movement_type'  => 'in',
		                'reference_type' => 'sales_order_removed',
		                'reference_id'   => $item->sales_order_id,
		                'created_at'     => now(),
		                'updated_at'     => now(),
		            ]);

		            // Delete the sales order item
		            $item->delete();
		        });

		        return response()->json(['message' => 'Product successfully removed from the sale and stock restored.']);

		    } catch (\Exception $e) {
		        return response()->json(['error' => 'Remove failed: ' . $e->getMessage()], 500);
		    }
		}





	
}