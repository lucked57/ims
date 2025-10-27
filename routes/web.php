<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use App\Models\Posts;
use App\Models\Image;
use App\Http\Controllers\PostController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminController;
use Illuminate\Support\Facades\Auth;
use App\Http\Middleware\AdminMiddleware;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Support\Facades\RateLimiter;
use App\Models\User;
use App\Models\Gallery;
use App\Models\Usertext;
//Sap models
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
use App\Models\StockAdjustments;
//sap controllers
use App\Http\Controllers\ProductController;
use App\Http\Controllers\PurchaseOrderController;
use App\Http\Controllers\SalesOrderController;
use App\Http\Controllers\ReportController;

Route::middleware(['auth', 'admin', 'locked'])->group(function () {
    //register
    Route::get('/register',[AuthController::class, 'showRegister'])->name("show.register");
    Route::post('/register',[AuthController::class, 'register'])->middleware('throttle:5,1')->name("register");


    Route::get('/admin', [AdminController::class, 'index']);
    Route::get('/all-users', function () {
        return view('admin.allusers');
    });
    Route::get('/api/get-users', function () {
        return response()->json(User::all());
    });
    Route::get('/add-new-image', function () {
        return view('admin.addimage');
    });
    Route::put('/block-users', [AdminController::class, 'blockUsers']);
    Route::put('/unlock-users', [AdminController::class, 'unLockUsers']);
    Route::post('/upload-new-image', [AdminController::class, 'uploadNewImage']);

    Route::put('/api/remove-product-categories', [ProductController::class, 'RemoveSelectedProductCategories']);
    Route::put('/api/remove-product-brands', [ProductController::class, 'RemoveSelectedProductBrands']);
    Route::put('/api/remove-product-units', [ProductController::class, 'RemoveSelectedProductUnit']);
    Route::put('/api/remove-warehouses', [ProductController::class, 'RemoveSelectedWarehouse']);
    Route::put('/api/remove-products', [ProductController::class, 'RemoveSelectedProducts']);
    Route::put('/api/remove-customers', [SalesOrderController::class, 'RemoveSelectedCustomers']);
    Route::put('/api/remove-suppliers', [PurchaseOrderController::class, 'RemoveSelectedSuppliers']);
    //Route::put('/api/remove-stocks', [ProductController::class, 'RemoveSelectedStocks']);//product_stocks
    Route::put('/api/remove-orders', [PurchaseOrderController::class, 'RemoveSelectedOrders']);
    Route::put('/api/remove-product-from-the-order', [PurchaseOrderController::class, 'RemoveProductFromTheOrder']);
    Route::put('/api/remove-sales', [SalesOrderController::class, 'RemoveSelectedSales']);
    Route::put('/api/remove-product-from-the-sale', [SalesOrderController::class, 'RemoveProductFromTheSale']);
    Route::put('/api/remove-adjustments', [PurchaseOrderController::class, 'RemoveAdjustment']);
});

/*Route::get('/api/images', function () {
    return response()->json(Image::all());
});*/

//Auth users who logged in

/*Route::middleware('auth')->group(function () {
    Route::get('/gallery', function () {
        return view('gallery');
    });
    Route::get('/api/gallery', function () {
    return response()->json(Gallery::all());
});
    Route::get('/contact', function () {
        return view('contact');
    });
});*/



//Register

Route::middleware('guest')->group(function () {
    Route::get('/register/{id}/{code}', [AuthController::class, 'verifyRegistrationCode'])->middleware('throttle:5,1')->name('register.verify');
    //Route::get('/register/{id}/{code}', [AuthController::class, 'verifyRegistrationCode'])->middleware('throttle:5,1')->name('register.verify');
    Route::get('/resetpass/{id}/{code}', [AuthController::class, 'verifyResetPassCode'])->middleware('throttle:5,1')->name('resetpass.verify');
    //Route::get('/register',[AuthController::class, 'showRegister'])->name("show.register");
    Route::get('/resetpass',[AuthController::class, 'showResetPass'])->name("show.resetpass");
    Route::get('/login',[AuthController::class, 'showLogin'])->name("show.login");
    //Route::post('/register',[AuthController::class, 'register'])->middleware('throttle:5,1')->name("register");
    Route::post('/verify-email-code', [AuthController::class, 'verifyEmailCode'])
    ->middleware('throttle:5,1')
    ->name("verify.email.code");

    Route::post('/resetpass', [AuthController::class, 'SendNewPass'])->middleware('throttle:5,1')->name("send.newpass");

    //Route::post('/login',[AuthController::class, 'login'])->name("login");
    Route::post('/login', [AuthController::class, 'login'])
    ->middleware('throttle:5,1') //attemps/minuteslock
    ->name("login");
});

//no auth access

Route::post('/logout',[AuthController::class, 'logout'])->name("logout");

    //uncomment this section for posts and images work
   /* Route::get('/test', function () {
        return "this is a test";
    })->name('testpage');

    Route::get('/gallery', function () {
        return view('gallery');
    });

    Route::get('/api/gallery', function () {
        return response()->json(Gallery::orderBy('id', 'desc')->get());
    });
    Route::get('/api/posts', function () {
        return response()->json(Posts::orderBy('id', 'desc')->get());
    });
    Route::get('/contact', function () {
        return view('contact');
    });
    Route::get('/posts', function () {
        return view('posts');
    });*/

//end no auth access

Route::middleware('auth', 'locked')->group(function () {


    Route::get('/', function () {
        $text = Usertext::all();
        //$reportController = new ReportController();
        //$response = $reportController->salesSummary();
        //$salesSummary = $response->getData();

        $authController = new AuthController();
        //$keyIsValid = $authController->verifyProgramKey(); 
        //if($keyIsValid){
        $keyIsValid = true;
            return view('home', compact('text','keyIsValid')); 
        //}
        
        
    })->name('home');

    //categories start
    Route::get('/product-categories', function () {
        return view('ProductCategories');
    });

    Route::get('/api/get-product-categories', function () {
        return response()->json(ProductCategory::limit(10000)->get());
    });

    Route::post('/api/add-new-product-category',[ProductController::class, 'AddNewProductCategory']);
    Route::post('/api/update-product-category',[ProductController::class, 'UpdateProductCategory']);

    //categories end
    //brands start

    Route::get('/product-brands', function () {
        return view('ProductBrands');
    });

    Route::get('/api/get-product-brands', function () {
        return response()->json(ProductBrand::limit(10000)->get());
    });

    Route::post('/api/add-new-product-brand',[ProductController::class, 'AddNewProductBrand']);
    Route::post('/api/update-product-brand',[ProductController::class, 'UpdateProductBrand']);

    //brands end
    //units start

    Route::get('/product-units', function () {
        return view('ProductUnits');
    });

    Route::get('/api/get-product-units', function () {
        return response()->json(Unit::limit(10000)->get());
    });

    Route::post('/api/add-new-product-unit',[ProductController::class, 'AddNewProductUnit']);
    Route::post('/api/update-product-unit',[ProductController::class, 'UpdateProductUnit']);

    //units end
    //warehouses start

    Route::get('/warehouses', function () {
        return view('warehouses');
    });

    Route::get('/api/get-warehouses', function () {
        return response()->json(Warehouse::limit(10000)->get());
    });

    Route::post('/api/add-new-warehouse',[ProductController::class, 'AddNewWarehouse']);
    Route::post('/api/update-warehouse',[ProductController::class, 'UpdateWarehouse']);

    //warehouses end
    //all products start

    Route::get('/all-products', function () {
        $authController = new AuthController();
        //$keyIsValid = $authController->verifyProgramKey(); 
        //if($keyIsValid){
            $keyIsValid = true;
            return view('products');
        //}
    });

    Route::get('/api/get-products', function () {
        return response()->json([
            'products' => Product::limit(100000)->get(),
            'categories' => ProductCategory::all(),
            'brands' => ProductBrand::all(),
            'units' => Unit::all(),
        ]);
    });

    Route::post('/api/add-new-product',[ProductController::class, 'AddNewProduct']);
    Route::post('/api/update-product',[ProductController::class, 'UpdateProduct']);
    Route::post('/api/import-product-excel',[ProductController::class, 'AddNewProductFromExcel']);

    //all products end
    //stock products start

    Route::get('/product-stocks', function () {
        return view('ProductStocks');
    });

    Route::get('/api/get-product-stocks', function () {
        return response()->json([
            'products' => Product::all(),
            'warehouse' => Warehouse::all(),
            'product_stocks' => ProductStock::limit(100000)->get(),
        ]);
    });

    //Route::post('/api/add-new-stock',[ProductController::class, 'AddNewStock']);product_stocks
    //Route::post('/api/update-stock',[ProductController::class, 'UpdateStock']);
    
    Route::get('/api/get-prices-history', function () {
        $id = request('id');

        if (!$id) {
            return response()->json(['error' => 'ID is required'], 422);
        }

        return response()->json(PriceHistory::where('product_id', $id)->get());
    });
    //stock products end
    //customers start

    Route::get('/customers', function () {
        return view('customers');
    });

    Route::get('/api/get-customers', function () {
        return response()->json(Customer::limit(10000)->get());
    });

    Route::post('/api/add-new-customer',[SalesOrderController::class, 'AddNewCustomer']);
    Route::post('/api/update-customer',[SalesOrderController::class, 'UpdateCustomer']);

    //customers end
    //suppliers start

    Route::get('/suppliers', function () {
        return view('suppliers');
    });

    Route::get('/api/get-suppliers', function () {
        return response()->json(Supplier::limit(10000)->get());
    });

    Route::post('/api/add-new-supplier',[PurchaseOrderController::class, 'AddNewSupplier']);
    Route::post('/api/update-supplier',[PurchaseOrderController::class, 'UpdateSupplier']);

    //supplier ends
    //orders start

    Route::get('/purchase-orders', function () {
        $authController = new AuthController();
        //$keyIsValid = $authController->verifyProgramKey(); 
        //if($keyIsValid){
            return view('purchase_orders');
        //}
    });

    Route::get('/api/get-purchase-orders', function () {
        return response()->json([
            'products' => Product::all(),
            'suppliers' => Supplier::all(),
            'untis' => Unit::all(),
            'warehouses' => Warehouse::all(),
            'purchase_order' => PurchaseOrder::limit(100000)->get(),
        ]);
    });

    Route::post('/api/add-new-order',[PurchaseOrderController::class, 'AddNewOrder']);
    Route::post('/api/update-order',[PurchaseOrderController::class, 'UpdateOrder']);
    Route::post('/api/add-product-to-order',[PurchaseOrderController::class, 'AddProductToOrder']);

    Route::get('/api/get-order-products', function () {
        $id = request('id');

        if (!$id) {
            return response()->json(['error' => 'ID is required'], 422);
        }

        return response()->json(PurchaseOrderItem::where('purchase_order_id', $id)->get());
    });

    //orders end
    //sales start

    Route::get('/sale-orders', function () {
        $authController = new AuthController();
        //$keyIsValid = $authController->verifyProgramKey(); 
        //if($keyIsValid){
            return view('sales_orders');
        //}
    });

    Route::get('/api/get-sale-orders', function () {
        return response()->json([
            'products' => Product::all(),
            'suppliers' => Supplier::all(),
            'untis' => Unit::all(),
            'customers' => Customer::all(),
            'warehouses' => Warehouse::all(),
            'sale_orders' => SalesOrder::limit(100000)->get(),
        ]);
    });

    Route::post('/api/add-new-sale',[SalesOrderController::class, 'AddNewSale']);
    Route::post('/api/update-sale',[SalesOrderController::class, 'UpdateSale']);
    Route::post('/api/add-product-to-sale',[SalesOrderController::class, 'AddProductToSale']);

    Route::get('/api/get-sale-products', function () {
        $id = request('id');

        if (!$id) {
            return response()->json(['error' => 'ID is required'], 422);
        }

        return response()->json(SalesOrderItem::where('sales_order_id', $id)->get());
    });

    //sales end
    //stock movements start
    Route::get('/stock-movements', function () {
        return view('stockMovements');
    });

    Route::get('/api/get-stock-movements', function () {
        return response()->json([
            'products' => Product::all(),
            'warehouses' => Warehouse::all(),
            'purchase_orders' => PurchaseOrder::all(),
            'sales_orders' => SalesOrder::all(),
            'stock_movements' => StockMovement::limit(100000)->get(),
        ]);
    });

    //stats info

    Route::get('/api/get-stats-info', function () {
        return response()->json([
            'products' => Product::all(),
            'warehouses' => Warehouse::all(),
            'purchase_orders' => PurchaseOrder::all(),
            'sales_orders' => SalesOrder::all(),
        ]);
    });

    Route::get('/api/income-statement', [ReportController::class, 'getIncomeStatement']);

    Route::get('/top-selling-products', function () {
        return view('top_selling_products');
    });

    Route::get('/income-statement', function () {
        return view('income_statment');
    });

    Route::get('/api/top-selling-products', [ReportController::class, 'getTopSellingProducts']);

    Route::get('/api/top-purchasing-products', [ReportController::class, 'getTopPurchasingProducts']);
    Route::get('/api/monthly-financial-summary', [ReportController::class, 'getMonthlyFinancialSummary']);
    Route::get('/api/gross-profit', [ReportController::class, 'grossProfitReport']);


    Route::get('/top-purchasing-products', function () {
        return view('top_purchasing_products');
    });

    Route::get('/monthly-financial-summary', function () {
        return view('monthly_financial_summary');
    });
    Route::get('/gross-profit', function () {
        return view('gross_profit');
    });

    //stats end
    //stock adjustmens start

    Route::get('/stock-adjustments', function () {
        return view('stock_adjustments');
    });

    Route::get('/api/get-stock-adjustments', function () {
        return response()->json([
            'products' => Product::all(),
            'warehouses' => Warehouse::all(),
            'purchase_orders' => PurchaseOrder::all(),
            'stock_adjustments' => StockAdjustments::limit(100000)->get(),
        ]);
    });

    Route::post('/api/add-new-adjustment',[PurchaseOrderController::class, 'AddNewAdjustment']);
    Route::post('/api/update-adjustment',[PurchaseOrderController::class, 'UpdateAdjustment']);





    Route::post('/updatepass',[AuthController::class, 'UpdatePassword'])->name("update.password");

    Route::post('/upload-post', [PostController::class, 'uploadNewPost']);
    Route::post('/upload-post-withid', [PostController::class, 'uploadNewPostWithID']);
    Route::post('/update-post-new', [PostController::class, 'updatePost']);
    Route::post('/upload-gallery', [PostController::class, 'uploadWithImagesGallery']);
    Route::post('/upload-gallery-byid', [PostController::class, 'uploadWithImagesGalleryByID']);
    Route::post('/change-gallery', [PostController::class, 'changeWithImageGallery']);
    Route::post('/change-img-images', [PostController::class, 'changeImageImages']);
    Route::post('/change-img-post', [PostController::class, 'changeWithImagePosts']);
    Route::delete('/delete-image/{id}', [PostController::class, 'deleteImagePost']);
    Route::delete('/delete-image-gallery/{id}', [PostController::class, 'deleteImageGallery']);
    Route::delete('/delete-post/{id}', [PostController::class, 'deletePost']);
    Route::delete('/delete-post-img/{id}/{img_path_number}', [PostController::class, 'deletePostImg']);
    Route::put('/update-post/{id}', [PostController::class, 'update']);
    Route::post('/updatetext', [PostController::class, 'updateText']);
    Route::delete('/delete-multiple-gallery', [PostController::class, 'deleteMultipleGallery']);
    Route::delete('/delete-multiple-posts', [PostController::class, 'deleteMultiplePosts']);

});



//POST routes

/*Route::middleware(['web'])->group(function () {
    Route::post('/formsubmitted', function(Request $request) {
        $fullname = $request->input("fullname");
        $email = $request->input("email");
        return "Form submitted ".$fullname;
    });
});*/



Route::get('/clear-cache', function () {
        Cache::flush();
    return "Cache cleared successfully!";
});

