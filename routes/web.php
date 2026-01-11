<?php

use App\Http\Controllers\CartController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\FamilyController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ShippingController;
use App\Http\Controllers\SubcategoryController;
use App\Http\Controllers\WelcomeController;
use App\Models\Product;
use App\Models\Variant;
use Gloudemans\Shoppingcart\Facades\Cart;
use Illuminate\Support\Facades\Route;

Route::get('/',[WelcomeController::class, 'index'])->name('welcome.index');
Route::get('families/{family}',[FamilyController::class, 'show'])->name('families.show');
Route::get('categories/{category}',[CategoryController::class, 'show'])->name('categories.show');
Route::get('subcategories/{subcategory}', [SubcategoryController::class, 'show'])->name('subcategories.show');

Route::get('products/{product}',[ProductController::class,'show'])->name('products.show');
Route::get('cart', [CartController::class, 'index'])->name('cart.index');

Route::get('shipping', [ShippingController::class, 'index'])->name('shipping.index');

/* Route::get('/', function () {
    return view('welcome');
}); */

Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
    'verified',
])->group(function () {
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');
});

Route::get('pruebas2', function(){
    Cart::instance('shopping');
    
    return Cart::content();
});

Route::get('prueba', function(){

    /* $array1 = ['a', 'b', 'c'];
    $array2 = ['a', 'b', 'c'];
    $array3 = ['a', 'b', 'c'];
    $arrays = [$array1, $array2, $array3];

    $combinaciones = generarCombinaciones($arrays);

    return $combinaciones; */

    $product = Product::find(149);
    $features=$product->options->pluck('pivot.features');

    $combinaciones = generarCombinaciones($features);
    /* return $combinaciones; */


    $product->variants()->delete();

    foreach ($combinaciones as $combinacion) {
        $variant =Variant::create([
            'product_id' => $product->id,
        ]);

        $variant->features()->attach($combinacion);
    }

    return "variantes Creadas";
});

function  generarCombinaciones($arrays, $indice = 0, $combinacion = [])

{

    if ($indice == count($arrays)) {

        return [$combinacion];
    }

    $resultado = [];

    foreach ($arrays[$indice] as $item) {

        $combinacionesTemporal = $combinacion;
        $combinacionesTemporal[] = $item['id'];

        $resultado = array_merge($resultado, generarCombinaciones($arrays, $indice + 1, $combinacionesTemporal));
    }

    return  $resultado;
}
