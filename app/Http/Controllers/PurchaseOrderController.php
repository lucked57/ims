<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\File;
use App\Models\PurchaseOrder;
use App\Models\PurchaseOrderItem;
use App\Models\Supplier;
use App\Models\Product;
use App\Models\Warehouse;
use App\Models\StockMovement;
use App\Models\StockAdjustments;
use App\Models\ProductStock;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class PurchaseOrderController extends Controller
{
	//suppliers start

		public function AddNewSupplier(Request $request)
	    {
	    	try {
		        $validator = Validator::make($request->all(), [
		            'name' => 'required|string|min:2|max:255|unique:suppliers,name',
		            'contact_name' => 'required|string|min:2|max:255',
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

		        Supplier::insert([
		            'name' => $request->name,
		            'contact_name' => $request->contact_name,
		            'email' => $request->email,
		            'phone' => $request->phone,
		            'address' => $request->address,
		            'created_at' => now(),
		            'updated_at' => now(),
		        ]);

		        return response()->json('Supplier successfully added.');
	        
		    } catch (\Exception $e) {
		        return response()->json(['error' => 'Add failed: ' . $e->getMessage()], 500);
		    }
	    }

	    public function UpdateSupplier(Request $request)
	    {
	    	 try {
		        $validator = Validator::make($request->all(), [
		            'name' => 'required|string|min:2|max:255|unique:suppliers,name,' . $request->id,
		            'contact_name' => 'required|string|min:2|max:255',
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

		        $category = Supplier::findOrFail($request->id);
		        $category->name = $request->name;
		        $category->contact_name = $request->contact_name;
		        $category->email = $request->email;
		        $category->phone = $request->phone;
		        $category->address = $request->address;
		        $category->updated_at = now();
		        $category->save();

		        return response()->json('Supplier successfully updated.');
		    } catch (\Exception $e) {
		        return response()->json(['error' => 'Update failed: ' . $e->getMessage()], 500);
		    }
	    }

	    public function RemoveSelectedSuppliers(Request $request)
		{
		    try {
		        $ids = $request->input('ids');

		        if (!is_array($ids) || empty($ids)) {
		            return response()->json(['message' => 'No suppliers selected.'], 400);
		        }

		        $deletableIds = [];
		        $skipped = [];

		        foreach ($ids as $id) {
		            if (!is_numeric($id)) {
		                $skipped[] = "Invalid ID: $id";
		                continue;
		            }

		            $productCount = PurchaseOrder::where('supplier_id', $id)->count();

		            if ($productCount > 0) {
		                $categoryName = Supplier::find($id)->name ?? "ID $id";
		                $skipped[] = "Supplier \"$categoryName\" is used by $productCount sales_order(s)";
		            } else {
		                $deletableIds[] = $id;
		            }
		        }

		        $deletedCount = 0;
		        if (!empty($deletableIds)) {
		            $deletedCount = Supplier::whereIn('id', $deletableIds)->delete();
		        }

		        $message = "$deletedCount supplier" . ($deletedCount === 1 ? "y" : "ies") . " removed.";
		        if (!empty($skipped)) {
		            $message .= " Some suppliers were skipped: " . implode('; ', $skipped);
		        }

		        return response()->json(['message' => $message]);

		    } catch (\Exception $e) {
		        return response()->json(['error' => 'Remove failed: ' . $e->getMessage()], 500);
		    }
		}

		//suppliers end
		//orders start

		public function AddNewOrder(Request $request)
		{
		    try {
		        $allowedStatuses = ['Pending', 'Processing', 'Completed', 'Cancelled'];
		        $allowedPaymentStatuses = ['Unpaid', 'Partially Paid', 'Paid', 'Refunded'];

		        // Build validation rules
		        $rules = [
		            'supplier_id'     => 'required|exists:suppliers,id',
		            'order_date'      => 'required|date',
		            'status'          => 'required|string|in:' . implode(',', $allowedStatuses),
		            'total_cost'      => 'required|numeric|min:0',
		            'payment_status'  => 'required|string|in:' . implode(',', $allowedPaymentStatuses),
		        ];

		        // Conditionally require payment_date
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

		        // Generate unique order number
		        do {
		            $orderNumber = 'ORD-' . now()->format('Ymd') . '-' . strtoupper(Str::random(6));
		            $exists = DB::table('purchase_orders')->where('order_number', $orderNumber)->exists();
		        } while ($exists);

		        // Insert new order
		        DB::table('purchase_orders')->insert([
		            'order_number'    => $orderNumber,
		            'supplier_id'     => $request->supplier_id,
		            'order_date'      => $request->order_date,
		            'status'          => $request->status,
		            'total_cost'      => $request->total_cost,
		            'created_by'      => Auth::user()->id,
		            'payment_status'  => $request->payment_status,
		            'payment_date'    => $request->payment_date,
		            'created_at'      => now(),
		            'updated_at'      => now(),
		        ]);

		        return response()->json(['message' => 'Order successfully added.']);

		    } catch (\Exception $e) {
		        return response()->json(['error' => 'Add failed: ' . $e->getMessage()], 500);
		    }
		}

		public function UpdateOrder(Request $request)
		{
		    try {
		        $allowedStatuses = ['Pending', 'Processing', 'Completed', 'Cancelled'];
		        $allowedPaymentStatuses = ['Unpaid', 'Partially Paid', 'Paid', 'Refunded'];

		        // Validation rules
		        $rules = [
		            'id'              => 'required|exists:purchase_orders,id',
		            'supplier_id'     => 'required|exists:suppliers,id',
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
		        $currentSubtotal = PurchaseOrderItem::where('purchase_order_id', $orderId)->sum('subtotal');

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
		        DB::table('purchase_orders')->where('id', $request->id)->update([
		            'supplier_id'     => $request->supplier_id,
		            'order_date'      => $request->order_date,
		            'status'          => $request->status,
		            'total_cost'      => $request->total_cost,
		            'payment_status'  => $request->payment_status,
		            'payment_date'    => $request->payment_date,
		            'updated_at'      => now(),
		        ]);

		        return response()->json(['message' => 'Order successfully updated.']);

		    } catch (\Exception $e) {
		        return response()->json(['error' => 'Update failed: ' . $e->getMessage()], 500);
		    }
		}


		public function RemoveSelectedOrders(Request $request)
		{
		    try {
		        $ids = $request->input('ids');

		        if (!is_array($ids) || empty($ids)) {
		            return response()->json(['message' => 'No orders selected.'], 400);
		        }

		        $deletableIds = [];
		        $skipped = [];

		        foreach ($ids as $id) {
		            if (!is_numeric($id)) {
		                $skipped[] = "Invalid ID: $id";
		                continue;
		            }

		            $productCount = PurchaseOrderItem::where('purchase_order_id', $id)->count();

		            if ($productCount > 0) {
		                $order = PurchaseOrder::find($id);
		                $orderLabel = $order ? $order->order_number : "Order ID $id";
		                $skipped[] = "\"$orderLabel\" is used by $productCount item(s) in purchase_order_items.";
		            } else {
		                $deletableIds[] = $id;
		            }
		        }

		        $deletedCount = 0;
		        if (!empty($deletableIds)) {
		            $deletedCount = PurchaseOrder::whereIn('id', $deletableIds)->delete();
		        }

		        $message = "$deletedCount order" . ($deletedCount === 1 ? " was" : "s were") . " removed.";
		        if (!empty($skipped)) {
		            $message .= " Some orders were skipped: " . implode('; ', $skipped);
		        }

		        return response()->json(['message' => $message]);

		    } catch (\Exception $e) {
		        return response()->json(['error' => 'Remove failed: ' . $e->getMessage()], 500);
		    }
		}


		public function AddProductToOrder(Request $request)
		{
		    try {
		        $rules = [
		            'purchase_order_id' => 'required|exists:purchase_orders,id',
		            'product_id'        => 'required|exists:products,id',
		            'warehouse_id'      => 'required|exists:warehouses,id',
		            'quantity'          => 'required|integer|min:1',
		        ];

		        $validator = Validator::make($request->all(), $rules);

		        if ($validator->fails()) {
		            return response()->json([
		                'status' => 'validation_error',
		                'errors' => $validator->errors()
		            ], 422);
		        }

		        DB::transaction(function () use ($request) {
		            $orderId     = $request->purchase_order_id;
		            $productId   = $request->product_id;
		            $warehouseId = $request->warehouse_id;
		            $quantity    = $request->quantity;

		            $product  = Product::findOrFail($productId);
		            $unitCost = $product->cost_price;

		            if ($unitCost === null) {
		                throw new \Exception('Product has no cost price set.');
		            }

		            $newSubtotal = $unitCost * $quantity;

		            $currentTotal = PurchaseOrderItem::where('purchase_order_id', $orderId)->sum('subtotal');
		            $order = PurchaseOrder::findOrFail($orderId);

		            if (($currentTotal + $newSubtotal) > $order->total_cost) {
		                throw new \Exception('Cannot add item: total cost would exceed allowed order total.');
		            }

		            // Add item
		            DB::table('purchase_order_items')->insert([
		                'purchase_order_id' => $orderId,
		                'product_id'        => $productId,
		                'warehouse_id'      => $warehouseId,
		                'quantity'          => $quantity,
		                'unit_cost'         => $unitCost,
		                'subtotal'          => $newSubtotal,
		                'created_at'        => now(),
		                'updated_at'        => now(),
		            ]);

		            // Update or insert into product_stocks
		            $stock = DB::table('product_stocks')
		                ->where('product_id', $productId)
		                ->where('warehouse_id', $warehouseId)
		                ->first();

		            if ($stock) {
		                DB::table('product_stocks')
		                    ->where('id', $stock->id)
		                    ->update([
		                        'quantity'   => $stock->quantity + $quantity,
		                        'updated_at' => now(),
		                    ]);
		            } else {
		                DB::table('product_stocks')->insert([
		                    'product_id'   => $productId,
		                    'warehouse_id' => $warehouseId,
		                    'quantity'     => $quantity,
		                    'created_at'   => now(),
		                    'updated_at'   => now(),
		                ]);
		            }

		            // Update products.stock_quantity
		            $total = DB::table('product_stocks')
		                ->where('product_id', $productId)
		                ->sum('quantity');

		            DB::table('products')
		                ->where('id', $productId)
		                ->update([
		                    'stock_quantity' => $total,
		                    'updated_at'     => now(),
		                ]);

		            // Log stock movement
		            DB::table('stock_movements')->insert([
		                'product_id'     => $productId,
		                'warehouse_id'   => $warehouseId,
		                'quantity'       => $quantity,
		                'movement_type'  => 'in',
		                'reference_type' => 'purchase_order',
		                'reference_id'   => $orderId,
		                'created_at'     => now(),
		                'updated_at'     => now(),
		            ]);
		        });

		        return response()->json(['message' => 'Product successfully added to order and stock updated.']);

		    } catch (\Exception $e) {
		        return response()->json(['error' => 'Add failed: ' . $e->getMessage()], 500);
		    }
		}





		public function RemoveProductFromTheOrder(Request $request)
		{
		    try {
		        $id = $request->input('id');

		        if (!is_numeric($id)) {
		            return response()->json(['message' => 'Invalid ID.'], 400);
		        }

		        $item = PurchaseOrderItem::find($id);

		        if (!$item) {
		            return response()->json(['message' => 'Product not found in order.'], 404);
		        }

		        DB::transaction(function () use ($item) {
		            // Fetch current stock
		            $productStock = DB::table('product_stocks')
		                ->where('product_id', $item->product_id)
		                ->where('warehouse_id', $item->warehouse_id)
		                ->lockForUpdate()
		                ->first();

		            if (!$productStock) {
		                throw new \Exception('Stock record for this product in selected warehouse does not exist.');
		            }

		            $newQuantity = $productStock->quantity - $item->quantity;

		            if ($newQuantity < 0) {
		                throw new \Exception('Cannot remove: resulting stock in warehouse would go below zero.');
		            }

		            // Update product_stocks
		            DB::table('product_stocks')
		                ->where('id', $productStock->id)
		                ->update([
		                    'quantity'   => $newQuantity,
		                    'updated_at' => now(),
		                ]);

		            // Recalculate and update total stock
		            $newTotalStock = DB::table('product_stocks')
		                ->where('product_id', $item->product_id)
		                ->sum('quantity');

		            DB::table('products')
		                ->where('id', $item->product_id)
		                ->update([
		                    'stock_quantity' => $newTotalStock,
		                    'updated_at'     => now(),
		                ]);

		            // Log stock movement
		            DB::table('stock_movements')->insert([
		                'product_id'     => $item->product_id,
		                'warehouse_id'   => $item->warehouse_id,
		                'quantity'       => -$item->quantity, // negative because we're reverting
		                'movement_type'  => 'in_revert',
		                'reference_type' => 'purchase_order_removal',
		                'reference_id'   => $item->purchase_order_id,
		                'created_at'     => now(),
		                'updated_at'     => now(),
		            ]);

		            // Delete the item
		            $item->delete();
		        });

		        return response()->json(['message' => 'Product successfully removed from the order and stock adjusted.']);

		    } catch (\Exception $e) {
		        return response()->json(['error' => 'Remove failed: ' . $e->getMessage()], 500);
		    }
		}




		public function AddNewAdjustment(Request $request)
		{
		    try {
		        $rules = [
		            'order_number'     => 'required|string|exists:purchase_orders,order_number',
		            'product_id'       => 'required|exists:products,id',
		            'warehouse_id'     => 'required|exists:warehouses,id',
		            'quantity'         => 'required|integer|min:1',
		            'type'             => 'required|string|in:Spoilage,Damage,Theft,Correction',
		            'reason'           => 'required|string|min:3|max:5000',
		            'adjustment_date'  => 'required|date',
		        ];

		        $validator = Validator::make($request->all(), $rules);

		        if ($validator->fails()) {
		            return response()->json([
		                'status' => 'validation_error',
		                'errors' => $validator->errors()
		            ], 422);
		        }

		        DB::transaction(function () use ($request) {
		            $order = DB::table('purchase_orders')
		                ->where('order_number', $request->order_number)
		                ->first();

		            if (!$order) {
		                throw new \Exception('Purchase order not found with given order number.');
		            }

		            $orderId     = $order->id;
		            $productId   = $request->product_id;
		            $warehouseId = $request->warehouse_id;
		            $quantity    = $request->quantity;

		            // Insert into stock_adjustments
		            $adjustmentId = DB::table('stock_adjustments')->insertGetId([
		                'order_id'      => $orderId,
		                'product_id'    => $productId,
		                'warehouse_id'  => $warehouseId,
		                'order_number'  => $request->order_number,
		                'type'          => $request->type,
		                'reason'        => $request->reason,
		                'quantity'      => $quantity,
		                'adjustment_date' => $request->adjustment_date,
		                'created_at'    => now(),
		                'updated_at'    => now(),
		            ]);

		            // Subtract from product_stocks
		            $stock = DB::table('product_stocks')
		                ->where('product_id', $productId)
		                ->where('warehouse_id', $warehouseId)
		                ->first();

		            if (!$stock || $stock->quantity < $quantity) {
		                throw new \Exception('Not enough stock available in this warehouse for adjustment.');
		            }

		            DB::table('product_stocks')
		                ->where('id', $stock->id)
		                ->update([
		                    'quantity'   => $stock->quantity - $quantity,
		                    'updated_at' => now(),
		                ]);

		            // Recalculate total stock for selected product (product_id)
		            $total = DB::table('product_stocks')
		                ->where('product_id', $productId)
		                ->sum('quantity');

		            DB::table('products')
		                ->where('id', $productId)
		                ->update([
		                    'stock_quantity' => $total,
		                    'updated_at'     => now(),
		                ]);

		            // Log stock movement
		            DB::table('stock_movements')->insert([
		                'product_id'     => $productId,
		                'warehouse_id'   => $warehouseId,
		                'quantity'       => $quantity,
		                'movement_type'  => 'out',
		                'reference_type' => 'adjustment',
		                'reference_id'   => $adjustmentId,
		                'created_at'     => now(),
		                'updated_at'     => now(),
		            ]);
		        });

		        return response()->json(['message' => 'Stock adjustment successfully recorded and stock updated.']);

		    } catch (\Exception $e) {
		        return response()->json([
		            'error' => 'Server error',
		            'message' => $e->getMessage(),
		            'trace' => $e->getTraceAsString(),
		        ], 500);
		    }
		}



		public function UpdateAdjustment(Request $request)
		{
		    try {
		        $rules = [
		            'id'              => 'required|exists:stock_adjustments,id',
		            'order_number'    => 'required|string|exists:purchase_orders,order_number',
		            'product_id'      => 'required|exists:products,id',
		            'warehouse_id'    => 'required|exists:warehouses,id',
		            'quantity'        => 'required|integer|min:1',
		            'type'            => 'required|string|in:Spoilage,Damage,Theft,Correction',
		            'reason'          => 'required|string|min:3|max:5000',
		            'adjustment_date' => 'required|date',
		        ];

		        $validator = Validator::make($request->all(), $rules);

		        if ($validator->fails()) {
		            return response()->json([
		                'status' => 'validation_error',
		                'errors' => $validator->errors()
		            ], 422);
		        }

		        DB::transaction(function () use ($request) {
		            $adjustment = DB::table('stock_adjustments')->where('id', $request->id)->first();

		            if (!$adjustment) {
		                throw new \Exception('Adjustment not found.');
		            }

		            // Step 1: Rollback previous adjustment (add old quantity back to stock)
		            $previousStock = DB::table('product_stocks')
		                ->where('product_id', $adjustment->product_id)
		                ->where('warehouse_id', $adjustment->warehouse_id)
		                ->first();

		            if ($previousStock) {
		                DB::table('product_stocks')
		                    ->where('id', $previousStock->id)
		                    ->update([
		                        'quantity'   => $previousStock->quantity + $adjustment->quantity,
		                        'updated_at' => now(),
		                    ]);
		            }

		            // Step 2: Remove old stock movement
		            DB::table('stock_movements')
		                ->where('reference_type', 'adjustment')
		                ->where('reference_id', $adjustment->id)
		                ->delete();

		            // Step 3: Get current stock for new adjustment
		            $newStock = DB::table('product_stocks')
		                ->where('product_id', $request->product_id)
		                ->where('warehouse_id', $request->warehouse_id)
		                ->first();

		            if (!$newStock || $newStock->quantity < $request->quantity) {
		                throw new \Exception('Not enough stock available in the selected warehouse for this update.');
		            }

		            // Step 4: Apply new deduction
		            DB::table('product_stocks')
		                ->where('id', $newStock->id)
		                ->update([
		                    'quantity'   => $newStock->quantity - $request->quantity,
		                    'updated_at' => now(),
		                ]);

		            // Step 5: Update stock_adjustments record
		            $order = DB::table('purchase_orders')
		                ->where('order_number', $request->order_number)
		                ->first();

		            DB::table('stock_adjustments')
		                ->where('id', $adjustment->id)
		                ->update([
		                    'order_id'       => $order->id,
		                    'product_id'     => $request->product_id,
		                    'warehouse_id'   => $request->warehouse_id,
		                    'order_number'   => $request->order_number,
		                    'type'           => $request->type,
		                    'reason'         => $request->reason,
		                    'quantity'       => $request->quantity,
		                    'adjustment_date'=> $request->adjustment_date,
		                    'updated_at'     => now(),
		                ]);

		            // Step 6: Recalculate total product stock
		            $totalStock = DB::table('product_stocks')
		                ->where('product_id', $request->product_id)
		                ->sum('quantity');

		            DB::table('products')
		                ->where('id', $request->product_id)
		                ->update([
		                    'stock_quantity' => $totalStock,
		                    'updated_at'     => now(),
		                ]);

		            // Step 7: Log new stock movement
		            DB::table('stock_movements')->insert([
		                'product_id'     => $request->product_id,
		                'warehouse_id'   => $request->warehouse_id,
		                'quantity'       => $request->quantity,
		                'movement_type'  => 'out',
		                'reference_type' => 'adjustment',
		                'reference_id'   => $adjustment->id,
		                'created_at'     => now(),
		                'updated_at'     => now(),
		            ]);
		        });

		        return response()->json([
		            'message' => 'Stock adjustment updated and stock rebalanced successfully.'
		        ]);

		    } catch (\Exception $e) {
		        return response()->json([
		            'error' => 'Server error',
		            'message' => $e->getMessage(),
		            'trace' => $e->getTraceAsString(),
		        ], 500);
		    }
		}


		/*public function RemoveAdjustment(Request $request)
		{
		    try {
		        $rules = [
		            'adjustment_id' => 'required|exists:stock_adjustments,id',
		        ];

		        $validator = Validator::make($request->all(), $rules);

		        if ($validator->fails()) {
		            return response()->json([
		                'status' => 'validation_error',
		                'errors' => $validator->errors()
		            ], 422);
		        }

		        DB::transaction(function () use ($request) {
		            $adjustment = DB::table('stock_adjustments')
		                ->where('id', $request->adjustment_id)
		                ->first();

		            if (!$adjustment) {
		                throw new \Exception('Stock adjustment not found.');
		            }

		            $productId   = $adjustment->product_id;
		            $warehouseId = $adjustment->warehouse_id;
		            $quantity    = $adjustment->quantity;

		       
		            DB::table('stock_adjustments')
		                ->where('id', $request->adjustment_id)
		                ->delete();

		           
		            $stock = DB::table('product_stocks')
		                ->where('product_id', $productId)
		                ->where('warehouse_id', $warehouseId)
		                ->first();

		            if ($stock) {
		                DB::table('product_stocks')
		                    ->where('id', $stock->id)
		                    ->update([
		                        'quantity'   => $stock->quantity + $quantity,
		                        'updated_at' => now(),
		                    ]);
		            } else {
		             
		                DB::table('product_stocks')->insert([
		                    'product_id'   => $productId,
		                    'warehouse_id' => $warehouseId,
		                    'quantity'     => $quantity,
		                    'created_at'   => now(),
		                    'updated_at'   => now(),
		                ]);
		            }

		           
		            $total = DB::table('product_stocks')
		                ->where('product_id', $productId)
		                ->sum('quantity');

		            DB::table('products')
		                ->where('id', $productId)
		                ->update([
		                    'stock_quantity' => $total,
		                    'updated_at'     => now(),
		                ]);

		           
		            DB::table('stock_movements')->insert([
		                'product_id'     => $productId,
		                'warehouse_id'   => $warehouseId,
		                'quantity'       => $quantity,
		                'movement_type'  => 'in',
		                'reference_type' => 'adjustment_removed',
		                'reference_id'   => $request->adjustment_id,
		                'created_at'     => now(),
		                'updated_at'     => now(),
		            ]);
		        });

		        return response()->json(['message' => 'Stock adjustment successfully removed and stock restored.']);
		    } catch (\Exception $e) {
		        return response()->json([
		            'error' => 'Server error',
		            'message' => $e->getMessage(),
		            'trace' => $e->getTraceAsString(),
		        ], 500);
		    }
		}*/




		public function RemoveAdjustment(Request $request)
		{
		    try {
		        $ids = $request->input('ids');

		        if (!is_array($ids) || empty($ids)) {
		            return response()->json(['message' => 'No adjustments selected.'], 400);
		        }

		        $deletedCount = 0;
		        $skipped = [];

		        DB::transaction(function () use ($ids, &$deletedCount, &$skipped) {
		            foreach ($ids as $id) {
		                if (!is_numeric($id)) {
		                    $skipped[] = "Invalid ID: $id";
		                    continue;
		                }

		                $adjustment = DB::table('stock_adjustments')->where('id', $id)->first();

		                if (!$adjustment) {
		                    $skipped[] = "Adjustment ID $id not found.";
		                    continue;
		                }

		                $productId   = $adjustment->product_id;
		                $warehouseId = $adjustment->warehouse_id;
		                $quantity    = $adjustment->quantity;

		                // Step 1: Remove from stock_adjustments
		                DB::table('stock_adjustments')->where('id', $id)->delete();

		                // Step 2: Add back to product_stocks
		                $stock = DB::table('product_stocks')
		                    ->where('product_id', $productId)
		                    ->where('warehouse_id', $warehouseId)
		                    ->first();

		                if ($stock) {
		                    DB::table('product_stocks')
		                        ->where('id', $stock->id)
		                        ->update([
		                            'quantity'   => $stock->quantity + $quantity,
		                            'updated_at' => now(),
		                        ]);
		                } else {
		                    // If no stock record exists, create one
		                    DB::table('product_stocks')->insert([
		                        'product_id'   => $productId,
		                        'warehouse_id' => $warehouseId,
		                        'quantity'     => $quantity,
		                        'created_at'   => now(),
		                        'updated_at'   => now(),
		                    ]);
		                }

		                // Step 3: Recalculate total stock for this product across all warehouses
		                $total = DB::table('product_stocks')
		                    ->where('product_id', $productId)
		                    ->sum('quantity');

		                DB::table('products')
		                    ->where('id', $productId)
		                    ->update([
		                        'stock_quantity' => $total,
		                        'updated_at'     => now(),
		                    ]);

		                // Step 4: Log stock movement (restored)
		                DB::table('stock_movements')->insert([
		                    'product_id'     => $productId,
		                    'warehouse_id'   => $warehouseId,
		                    'quantity'       => $quantity,
		                    'movement_type'  => 'in',
		                    'reference_type' => 'adjustment_removed',
		                    'reference_id'   => $id,
		                    'created_at'     => now(),
		                    'updated_at'     => now(),
		                ]);

		                $deletedCount++;
		            }
		        });

		        $message = "$deletedCount adjustment" . ($deletedCount === 1 ? " was" : "s were") . " removed.";
		        if (!empty($skipped)) {
		            $message .= " Some adjustments were skipped: " . implode('; ', $skipped);
		        }

		        return response()->json(['message' => $message]);

		    } catch (\Exception $e) {
		        return response()->json([
		            'error' => 'Remove failed',
		            'message' => $e->getMessage(),
		            'trace' => $e->getTraceAsString(),
		        ], 500);
		    }
		}









	
}