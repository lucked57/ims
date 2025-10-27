<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\File;
use App\Helpers\ImageHelper;
use App\Models\Product;
use App\Models\ProductCategory;
use App\Models\ProductBrand;
use App\Models\Unit;
use App\Models\ProductStock;
use App\Models\ProductImage;
use App\Models\PriceHistory;
use App\Models\Warehouse;
use App\Models\StockMovement;
use App\Models\PurchaseOrderItem;
use App\Models\SalesOrderItem;
use Illuminate\Support\Facades\Validator;
use Carbon\Carbon;
use Illuminate\Support\Str;

class ProductController extends Controller
{
	//Categories start
	public function AddNewProductCategory(Request $request)
    {
    	try {
	        $validator = Validator::make($request->all(), [
		        'name' => 'required|string|min:2|max:255|unique:product_categories,name',
		        'description' => 'required|string|max:5000',
		    ]);

		    if ($validator->fails()) {
		        return response()->json([
		            'status' => 'validation_error',
		            'errors' => $validator->errors()
		        ], 422);
		    }

	        ProductCategory::insert([
	            'name' => $request->name,
	            'description' => $request->description,
	            'created_at' => now(),
	            'updated_at' => now(),
	        ]);

	        return response()->json('Category successfully added.');
        
	    } catch (\Exception $e) {
	        return response()->json(['error' => 'Add failed: ' . $e->getMessage()], 500);
	    }
    }

    public function UpdateProductCategory(Request $request)
    {
    	 try {
	        $validator = Validator::make($request->all(), [
	            'id' => 'required|integer|exists:product_categories,id',
	            'name' => 'required|string|min:2|max:255|unique:product_categories,name,' . $request->id,
	            'description' => 'required|string|max:5000',
	        ]);

	        if ($validator->fails()) {
	            return response()->json([
	                'status' => 'validation_error',
	                'errors' => $validator->errors()
	            ], 422);
	        }

	        // Find and update the category
	        $category = ProductCategory::findOrFail($request->id);
	        $category->name = $request->name;
	        $category->description = $request->description;
	        $category->updated_at = now(); // optional, Laravel handles it automatically if timestamps = true
	        $category->save();

	        return response()->json('Category successfully updated.');
	    } catch (\Exception $e) {
	        return response()->json(['error' => 'Update failed: ' . $e->getMessage()], 500);
	    }
    }

    	public function RemoveSelectedProductCategories(Request $request)
		{
		    try {
		        $ids = $request->input('ids');

		        if (!is_array($ids) || empty($ids)) {
		            return response()->json(['message' => 'No categories selected.'], 400);
		        }

		        $deletableIds = [];
		        $skipped = [];

		        foreach ($ids as $id) {
		            if (!is_numeric($id)) {
		                $skipped[] = "Invalid ID: $id";
		                continue;
		            }

		            $productCount = Product::where('category_id', $id)->count();

		            if ($productCount > 0) {
		                $categoryName = ProductCategory::find($id)->name ?? "ID $id";
		                $skipped[] = "Category \"$categoryName\" is used by $productCount product(s)";
		            } else {
		                $deletableIds[] = $id;
		            }
		        }

		        $deletedCount = 0;
		        if (!empty($deletableIds)) {
		            $deletedCount = ProductCategory::whereIn('id', $deletableIds)->delete();
		        }

		        $message = "$deletedCount categor" . ($deletedCount === 1 ? "y" : "ies") . " removed.";
		        if (!empty($skipped)) {
		            $message .= " Some categories were skipped: " . implode('; ', $skipped);
		        }

		        return response()->json(['message' => $message]);

		    } catch (\Exception $e) {
		        return response()->json(['error' => 'Remove failed: ' . $e->getMessage()], 500);
		    }
		}
		//Categories end
		//Brands start
		public function AddNewProductBrand(Request $request)
	    {
	    	try {
		        $validator = Validator::make($request->all(), [
			        'name' => 'required|string|min:2|max:255|unique:product_brands,name',
			        'description' => 'required|string|max:5000',
			    ]);

			    if ($validator->fails()) {
			        return response()->json([
			            'status' => 'validation_error',
			            'errors' => $validator->errors()
			        ], 422);
			    }

		        ProductBrand::insert([
		            'name' => $request->name,
		            'description' => $request->description,
		            'created_at' => now(),
		            'updated_at' => now(),
		        ]);

		        return response()->json('Brand successfully added.');
	        
		    } catch (\Exception $e) {
		        return response()->json(['error' => 'Add failed: ' . $e->getMessage()], 500);
		    }
	    }
	    public function UpdateProductBrand(Request $request)
	    {
	    	 try {
		        $validator = Validator::make($request->all(), [
		            'id' => 'required|integer|exists:product_brands,id',
		            'name' => 'required|string|min:2|max:255|unique:product_brands,name,' . $request->id,
		            'description' => 'required|string|max:5000',
		        ]);

		        if ($validator->fails()) {
		            return response()->json([
		                'status' => 'validation_error',
		                'errors' => $validator->errors()
		            ], 422);
		        }

		    
		        $category = ProductBrand::findOrFail($request->id);
		        $category->name = $request->name;
		        $category->description = $request->description;
		        $category->updated_at = now();
		        $category->save();

		        return response()->json('Brand successfully updated.');
		    } catch (\Exception $e) {
		        return response()->json(['error' => 'Update failed: ' . $e->getMessage()], 500);
		    }
	    }

	    public function RemoveSelectedProductBrands(Request $request)
		{
		    try {
		        $ids = $request->input('ids');

		        if (!is_array($ids) || empty($ids)) {
		            return response()->json(['message' => 'No brand selected.'], 400);
		        }

		        $deletableIds = [];
		        $skipped = [];

		        foreach ($ids as $id) {
		            if (!is_numeric($id)) {
		                $skipped[] = "Invalid ID: $id";
		                continue;
		            }

		            $productCount = Product::where('brand_id', $id)->count();

		            if ($productCount > 0) {
		                $categoryName = ProductBrand::find($id)->name ?? "ID $id";
		                $skipped[] = "Brand \"$categoryName\" is used by $productCount product(s)";
		            } else {
		                $deletableIds[] = $id;
		            }
		        }

		        $deletedCount = 0;
		        if (!empty($deletableIds)) {
		            $deletedCount = ProductBrand::whereIn('id', $deletableIds)->delete();
		        }

		        $message = "$deletedCount brand" . ($deletedCount === 1 ? "y" : "ies") . " removed.";
		        if (!empty($skipped)) {
		            $message .= " Some categories were skipped: " . implode('; ', $skipped);
		        }

		        return response()->json(['message' => $message]);

		    } catch (\Exception $e) {
		        return response()->json(['error' => 'Remove failed: ' . $e->getMessage()], 500);
		    }
		}

		//end brands
		//units start

		public function AddNewProductUnit(Request $request)
	    {
	    	try {
		        $validator = Validator::make($request->all(), [
			        'name' => 'required|string|min:2|max:255|unique:units,name',
			        'description' => 'required|string|max:5000',
			    ]);

			    if ($validator->fails()) {
			        return response()->json([
			            'status' => 'validation_error',
			            'errors' => $validator->errors()
			        ], 422);
			    }

		        Unit::insert([
		            'name' => $request->name,
		            'description' => $request->description,
		            'created_at' => now(),
		            'updated_at' => now(),
		        ]);

		        return response()->json('Unit successfully added.');
	        
		    } catch (\Exception $e) {
		        return response()->json(['error' => 'Add failed: ' . $e->getMessage()], 500);
		    }
	    }
	    public function UpdateProductUnit(Request $request)
	    {
	    	 try {
		        $validator = Validator::make($request->all(), [
		            'id' => 'required|integer|exists:units,id',
		            'name' => 'required|string|min:2|max:255|unique:units,name,' . $request->id,
		            'description' => 'required|string|max:5000',
		        ]);

		        if ($validator->fails()) {
		            return response()->json([
		                'status' => 'validation_error',
		                'errors' => $validator->errors()
		            ], 422);
		        }

		    
		        $category = Unit::findOrFail($request->id);
		        $category->name = $request->name;
		        $category->description = $request->description;
		        $category->updated_at = now();
		        $category->save();

		        return response()->json('Unit successfully updated.');
		    } catch (\Exception $e) {
		        return response()->json(['error' => 'Update failed: ' . $e->getMessage()], 500);
		    }
	    }
	    public function RemoveSelectedProductUnit(Request $request)
		{
		    try {
		        $ids = $request->input('ids');

		        if (!is_array($ids) || empty($ids)) {
		            return response()->json(['message' => 'No unit selected.'], 400);
		        }

		        $deletableIds = [];
		        $skipped = [];

		        foreach ($ids as $id) {
		            if (!is_numeric($id)) {
		                $skipped[] = "Invalid ID: $id";
		                continue;
		            }

		            $productCount = Product::where('unit_id', $id)->count();

		            if ($productCount > 0) {
		                $categoryName = Unit::find($id)->name ?? "ID $id";
		                $skipped[] = "Unit \"$categoryName\" is used by $productCount product(s)";
		            } else {
		                $deletableIds[] = $id;
		            }
		        }

		        $deletedCount = 0;
		        if (!empty($deletableIds)) {
		            $deletedCount = Unit::whereIn('id', $deletableIds)->delete();
		        }

		        $message = "$deletedCount unit" . ($deletedCount === 1 ? "y" : "ies") . " removed.";
		        if (!empty($skipped)) {
		            $message .= " Some units were skipped: " . implode('; ', $skipped);
		        }

		        return response()->json(['message' => $message]);

		    } catch (\Exception $e) {
		        return response()->json(['error' => 'Remove failed: ' . $e->getMessage()], 500);
		    }
		}
		//units end
		//warehouses start

		public function AddNewWarehouse(Request $request)
	    {
	    	try {
		        $validator = Validator::make($request->all(), [
			        'name' => 'required|string|min:2|max:255|unique:warehouses,name',
			        'location' => 'required|string|max:255',
			    ]);

			    if ($validator->fails()) {
			        return response()->json([
			            'status' => 'validation_error',
			            'errors' => $validator->errors()
			        ], 422);
			    }

		        Warehouse::insert([
		            'name' => $request->name,
		            'location' => $request->location,
		            'created_at' => now(),
		            'updated_at' => now(),
		        ]);

		        return response()->json('Warehouse successfully added.');
	        
		    } catch (\Exception $e) {
		        return response()->json(['error' => 'Add failed: ' . $e->getMessage()], 500);
		    }
	    }
	    public function UpdateWarehouse(Request $request)
	    {
	    	 try {
		        $validator = Validator::make($request->all(), [
		            'id' => 'required|integer|exists:warehouses,id',
		            'name' => 'required|string|min:2|max:255|unique:warehouses,name,' . $request->id,
		            'location' => 'required|string|max:255',
		        ]);

		        if ($validator->fails()) {
		            return response()->json([
		                'status' => 'validation_error',
		                'errors' => $validator->errors()
		            ], 422);
		        }

		    
		        $category = Warehouse::findOrFail($request->id);
		        $category->name = $request->name;
		        $category->location = $request->location;
		        $category->updated_at = now();
		        $category->save();

		        return response()->json('Warehouse successfully updated.');
		    } catch (\Exception $e) {
		        return response()->json(['error' => 'Update failed: ' . $e->getMessage()], 500);
		    }
	    }

	    public function RemoveSelectedWarehouse(Request $request)
		{
		    try {
		        $ids = $request->input('ids');

		        if (!is_array($ids) || empty($ids)) {
		            return response()->json(['message' => 'No unit selected.'], 400);
		        }

		        $deletableIds = [];
		        $skipped = [];

		        foreach ($ids as $id) {
		            if (!is_numeric($id)) {
		                $skipped[] = "Invalid ID: $id";
		                continue;
		            }

		            $productCount = StockMovement::where('warehouse_id', $id)->count();

		            if ($productCount > 0) {
		                $categoryName = Warehouse::find($id)->name ?? "ID $id";
		                $skipped[] = "Warehouse \"$categoryName\" is used by $productCount StockMovement(s)";
		            } else {
		                $deletableIds[] = $id;
		            }

		            $purchase_order_items_count = PurchaseOrderItem::where('warehouse_id', $id)->count();

		            if ($purchase_order_items_count > 0) {
		                $categoryName = Warehouse::find($id)->name ?? "ID $id";
		                $skipped[] = "Warehouse \"$categoryName\" is used by $purchase_order_items_count purchase_order_items(s)";
		            } else {
		                $deletableIds[] = $id;
		            }

		            $sales_order_items_count = SalesOrderItem::where('warehouse_id', $id)->count();

		            if ($sales_order_items_count > 0) {
		                $categoryName = Warehouse::find($id)->name ?? "ID $id";
		                $skipped[] = "Warehouse \"$categoryName\" is used by $sales_order_items_count sales_order_items(s)";
		            } else {
		                $deletableIds[] = $id;
		            }
		        }

		        $deletedCount = 0;
		        if (!empty($deletableIds)) {
		            $deletedCount = Warehouse::whereIn('id', $deletableIds)->delete();
		        }

		        $message = "$deletedCount warehouse" . ($deletedCount === 1 ? "y" : "ies") . " removed.";
		        if (!empty($skipped)) {
		            $message .= " Some units were skipped: " . implode('; ', $skipped);
		        }

		        return response()->json(['message' => $message]);

		    } catch (\Exception $e) {
		        return response()->json(['error' => 'Remove failed: ' . $e->getMessage()], 500);
		    }
		}

		//warehouses end
		//products start

	public function AddNewProduct(Request $request)
	{
	    try {
	        // Validation (SKU removed from input)
	        $validator = Validator::make($request->all(), [
	            'name' => 'required|string|min:2|max:255|unique:products,name',
	            'description' => 'required|string|max:5000',
	            'brand_id' => 'required|integer|exists:product_brands,id',
	            'category_id' => 'required|integer|exists:product_categories,id',
	            'unit_id' => 'required|integer|exists:units,id',
	            'cost_price' => 'required|numeric|min:0',
	            'selling_price' => 'required|numeric|min:0',
	            'is_active' => 'required|boolean',
	        ]);

	        if ($validator->fails()) {
	            return response()->json([
	                'status' => 'validation_error',
	                'errors' => $validator->errors()
	            ], 422);
	        }

	        // Generate a unique SKU: PRD-YYMMDD-XXXXXX
	        $datePart = Carbon::now()->format('ymd'); // e.g. 250707
	        do {
	            $randomPart = strtoupper(Str::random(6));
	            $sku = "PRD-{$datePart}-{$randomPart}";
	        } while (Product::where('sku', $sku)->exists());

	        // Insert new product
	        Product::insert([
	            'sku' => $sku,
	            'name' => $request->name,
	            'description' => $request->description,
	            'brand_id' => $request->brand_id,
	            'category_id' => $request->category_id,
	            'unit_id' => $request->unit_id,
	            'cost_price' => $request->cost_price,
	            'selling_price' => $request->selling_price,
	            'stock_quantity' => 0,
	            'is_active' => $request->is_active,
	            'created_at' => now(),
	            'updated_at' => now(),
	        ]);

	        return response()->json('Product successfully added. SKU: ' . $sku);

	    } catch (\Exception $e) {
	        return response()->json(['error' => 'Add failed: ' . $e->getMessage()], 500);
	    }
	}

	public function AddNewProductFromExcel(Request $request)
	{
	    try {
	        $products = $request->input('products');

	        if (!is_array($products) || empty($products)) {
	            return response()->json('No products provided', 400);
	        }

	        $inserted = 0;
	        $skipped = [];

	        foreach ($products as $index => $product) {
	            $validator = Validator::make($product, [
	                'sku' => 'required|string|max:100|unique:products,sku',
	                'name' => 'required|string|min:2|max:255|unique:products,name',
	                'description' => 'required|string|max:5000',
	                'brand_id' => 'required|integer|exists:product_brands,id',
	                'category_id' => 'required|integer|exists:product_categories,id',
	                'unit_id' => 'required|integer|exists:units,id',
	                'cost_price' => 'required|numeric|min:0',
	                'selling_price' => 'required|numeric|min:0',
	                'stock_quantity' => 'required|integer|min:0',
	                'is_active' => 'required|boolean',
	            ]);

	            if ($validator->fails()) {
	                $skipped[] = "Row " . ($index + 2) . ": " . implode(', ', $validator->errors()->all());
	                continue;
	            }

	            // Normalize keys (just in case)
	            $productData = [
	                'sku' => $product['sku'] ?? $product['SKU'],
	                'name' => $product['name'] ?? $product['Name'],
	                'description' => $product['description'] ?? $product['Description'],
	                'brand_id' => $product['brand_id'] ?? $product['Brand ID'],
	                'category_id' => $product['category_id'] ?? $product['Category ID'],
	                'unit_id' => $product['unit_id'] ?? $product['Unit ID'],
	                'cost_price' => $product['cost_price'] ?? $product['Cost Price'],
	                'selling_price' => $product['selling_price'] ?? $product['Selling Price'],
	                'stock_quantity' => 0,
	                'is_active' => ($product['is_active'] ?? $product['Active']) == 1 ? 1 : 0,
	                'created_at' => now(),
	                'updated_at' => now(),
	            ];

	            Product::insert($productData);
	            $inserted++;
	        }

	        $msg = "$inserted product(s) imported successfully.";
	        if (count($skipped)) {
	            $msg .= " Skipped " . count($skipped) . " row(s): " . implode(" | ", $skipped);
	        }

	        return response()->json($msg);

	    } catch (\Exception $e) {
	        return response()->json(['error' => 'Import failed: ' . $e->getMessage()], 500);
	    }
	}



	public function UpdateProduct(Request $request)
	{
	    try {
	        $validator = Validator::make($request->all(), [
	            'id' => 'required|integer|exists:products,id',
	            //'sku' => 'required|string|max:100|unique:products,sku,' . $request->id,
	            'name' => 'required|string|min:2|max:255|unique:products,name,' . $request->id,
	            'description' => 'required|string|max:5000',
	            'brand_id' => 'required|integer|exists:product_brands,id',
	            'category_id' => 'required|integer|exists:product_categories,id',
	            'unit_id' => 'required|integer|exists:units,id',
	            'cost_price' => 'required|numeric|min:0',
	            'selling_price' => 'required|numeric|min:0',
	            'is_active' => 'required|boolean',
	        ]);

	        if ($validator->fails()) {
	            return response()->json([
	                'status' => 'validation_error',
	                'errors' => $validator->errors()
	            ], 422);
	        }

	        $product = Product::findOrFail($request->id);

	        // Track old values before update
	        $oldCostPrice = $product->cost_price;
	        $oldSellingPrice = $product->selling_price;

	        $newCostPrice = $request->cost_price;
	        $newSellingPrice = $request->selling_price;

	        // Check if either price has changed
	        $priceChanged = $oldCostPrice != $newCostPrice || $oldSellingPrice != $newSellingPrice;

	        // Update the product
	        $product->update([
	            //'sku' => $request->sku,
	            'name' => $request->name,
	            'description' => $request->description,
	            'brand_id' => $request->brand_id,
	            'category_id' => $request->category_id,
	            'unit_id' => $request->unit_id,
	            'cost_price' => $newCostPrice,
	            'selling_price' => $newSellingPrice,
	            'is_active' => $request->is_active,
	            'updated_at' => now(),
	        ]);

	        // Save to price_histories only if price has changed
	        if ($priceChanged) {
	            DB::table('price_histories')->insert([
	                'product_id' => $product->id,
	                'old_cost_price' => $oldCostPrice,
	                'new_cost_price' => $newCostPrice,
	                'old_selling_price' => $oldSellingPrice,
	                'new_selling_price' => $newSellingPrice,
	                'changed_at' => now(),
	                'created_at' => now(),
	                'updated_at' => now(),
	            ]);
	        }

	        return response()->json('Product successfully updated.');

	    } catch (\Exception $e) {
	        return response()->json(['error' => 'Update failed: ' . $e->getMessage()], 500);
	    }
	}


	public function RemoveSelectedProducts(Request $request)
	{
	    try {
	        $ids = $request->input('ids');

	        if (!is_array($ids) || empty($ids)) {
	            return response()->json(['message' => 'No products selected.'], 400);
	        }

	        $deletableIds = [];
	        $skipped = [];

	        foreach ($ids as $id) {
	            if (!is_numeric($id)) {
	                $skipped[] = "Invalid ID: $id";
	                continue;
	            }

	            $hasDependencies =
	                DB::table('product_stocks')->where('product_id', $id)->exists() ||
	                DB::table('purchase_order_items')->where('product_id', $id)->exists() ||
	                DB::table('sales_order_items')->where('product_id', $id)->exists() ||
	                DB::table('stock_movements')->where('product_id', $id)->exists() ||
	                DB::table('price_histories')->where('product_id', $id)->exists();

	            if ($hasDependencies) {
	                $productName = Product::find($id)->name ?? "Product ID $id";
	                $skipped[] = "\"$productName\" is used in one or more related records";
	            } else {
	                $deletableIds[] = $id;
	            }
	        }

	        $deletedCount = 0;
	        if (!empty($deletableIds)) {
	            $deletedCount = Product::whereIn('id', $deletableIds)->delete();
	        }

	        $message = "$deletedCount product" . ($deletedCount === 1 ? "" : "s") . " removed.";
	        if (!empty($skipped)) {
	            $message .= " Some products were skipped: " . implode('; ', $skipped);
	        }

	        return response()->json(['message' => $message]);

	    } catch (\Exception $e) {
	        return response()->json(['error' => 'Remove failed: ' . $e->getMessage()], 500);
	    }
	}


	//stock starts

	public function AddNewStock(Request $request)
	{
	    try {
	        $validator = Validator::make($request->all(), [
	            'product_id' => 'required|integer|exists:products,id',
	            'warehouse_id' => 'required|integer|exists:warehouses,id',
	            'quantity' => 'required|integer|min:0',
	        ]);

	        if ($validator->fails()) {
	            return response()->json([
	                'status' => 'validation_error',
	                'errors' => $validator->errors()
	            ], 422);
	        }

	        DB::beginTransaction();

	        // Add new row to product_stocks table
	        ProductStock::insert([
	            'product_id' => $request->product_id,
	            'warehouse_id' => $request->warehouse_id,
	            'quantity' => $request->quantity ?? 0,
	            'created_at' => now(),
	            'updated_at' => now(),
	        ]);

	        // Update product stock_quantity
	        $product = Product::find($request->product_id);
	        $product->stock_quantity += $request->quantity;
	        $product->updated_at = now();
	        $product->save();

	        DB::commit();

	        return response()->json('Stock successfully added.');

	    } catch (\Exception $e) {
	        DB::rollBack();
	        return response()->json(['error' => 'Add failed: ' . $e->getMessage()], 500);
	    }
	}


	public function UpdateStock(Request $request)
	{
	    try {
	        $validator = Validator::make($request->all(), [
	            'id' => 'required|integer|exists:product_stocks,id',
	            'quantity' => 'required|integer|min:0',
	        ]);

	        if ($validator->fails()) {
	            return response()->json([
	                'status' => 'validation_error',
	                'errors' => $validator->errors()
	            ], 422);
	        }

	        DB::beginTransaction();

	        // Get the current stock entry
	        $stock = ProductStock::find($request->id);
	        $oldQuantity = $stock->quantity;
	        $newQuantity = $request->quantity;

	        // Update the stock record
	        $stock->quantity = $newQuantity;
	        $stock->updated_at = now();
	        $stock->save();

	        // Update product total stock_quantity
	        $diff = $newQuantity - $oldQuantity;
	        $product = Product::find($stock->product_id);

	        if ($diff !== 0) {
	            $product->stock_quantity += $diff;
	            $product->updated_at = now();
	            $product->save();
	        }

	        DB::commit();

	        return response()->json('Stock successfully updated.');

	    } catch (\Exception $e) {
	        DB::rollBack();
	        return response()->json(['error' => 'Update failed: ' . $e->getMessage()], 500);
	    }
	}


	public function RemoveSelectedStocks(Request $request)
	{
	    try {
	        $ids = $request->input('ids');

	        if (!is_array($ids) || empty($ids)) {
	            return response()->json(['message' => 'No stock entries selected.'], 400);
	        }

	        $removedCount = 0;
	        $skipped = [];

	        DB::beginTransaction();

	        foreach ($ids as $id) {
	            if (!is_numeric($id)) {
	                $skipped[] = "Invalid ID: $id";
	                continue;
	            }

	            $stock = ProductStock::find($id);
	            if (!$stock) {
	                $skipped[] = "Stock ID $id not found";
	                continue;
	            }

	            // Subtract quantity from product's stock_quantity
	            $product = Product::find($stock->product_id);
	            if ($product) {
	                $product->stock_quantity -= $stock->quantity;
	                if ($product->stock_quantity < 0) {
	                    $product->stock_quantity = 0; // Prevent negative values
	                }
	                $product->save();
	            }

	            $stock->delete();
	            $removedCount++;
	        }

	        DB::commit();

	        $message = "$removedCount stock entr" . ($removedCount === 1 ? "y" : "ies") . " removed.";
	        if (!empty($skipped)) {
	            $message .= " Some items were skipped: " . implode('; ', $skipped);
	        }

	        return response()->json(['message' => $message]);

	    } catch (\Exception $e) {
	        DB::rollBack();
	        return response()->json(['error' => 'Remove failed: ' . $e->getMessage()], 500);
	    }
	}






	
}