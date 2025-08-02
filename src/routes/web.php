<?php

use Illuminate\Support\Facades\Route;
use App\Models\Product;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('uuid',function() {
    $products = Product::all();
    foreach($products as $product){
        /**教材記載コード（AIが言うには「おそらく教材は Laravel がモデルオブジェクトを JSONっぽく自動で文字列化（__toString()）してくれる と期待して書いてると思います。でも、Laravelのモデルには __toString() が定義されていないため、通常はエラーになります：」*/
        /**echo $product.'<br>';*/

        /**AIによる修正コード */
        echo 'UUID: ' . $product->uuid . ' / Name: ' . $product->name . ' / Price: ' . $product->price . '<br>';
    }
});


/**デフォルト */
/**Route::get('/', function () {
    return view('welcome');
});*/
