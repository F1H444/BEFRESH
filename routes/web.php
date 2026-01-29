<?php

use App\Http\Controllers\AdminDashboardController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\DaftarAlamatController;
use App\Http\Controllers\DashboardUserController;
use App\Http\Controllers\DataKategoriController;
use App\Http\Controllers\DataProdukController;
use App\Http\Controllers\KeranjangController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\OngkirController;
use App\Http\Controllers\PaymentCallbackController;
use App\Http\Controllers\PenjualanController;
use App\Http\Controllers\PesananController;
use App\Http\Controllers\ProdukController;
use App\Http\Controllers\ProdukRatingController;
use App\Http\Controllers\RegisterController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\RatingAdminController;
use App\Models\Kategori;
use App\Models\Komentar;
use App\Models\Produk;
use App\Models\ProdukRating;
use App\Models\Setting;
use Illuminate\Support\Facades\Route;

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

Route::get('/', function () {
    $produks = Produk::with(['kategori'])->latest()->paginate(8);
    $produks = $produks->map(function ($produk) {
        $produkRatings = ProdukRating::where('produk_id', '=', $produk->id)->get();
        if ($produkRatings->count() == 0) {
            $produk->rating = 0;
        } else {
            $rating = $produkRatings->sum('rating') / $produkRatings->count();
            $produk->rating = $rating;
        }
        return $produk;
    });

    $bestProduks = $produks->filter(function ($produk) {
        return $produk->rating >= 4;
    });
    $kategoris = Kategori::all();
    $komentars = Komentar::latest()->get();
    $carousel = Setting::first();
    if (isset(auth()->user()->id)) {
        $komentarUser = Komentar::where('user_id', auth()->user()->id)->with(['user'])->first();
    } else {
        $komentarUser = null;
    }
    return view('landingpage.welcome', [
        'produks' => $bestProduks,
        'kategoris' => $kategoris,
        'komentars' => $komentars,
        'komentarUser' => $komentarUser,
        'carousel' => $carousel
    ]);
})->name('home');


Route::get('/about', function () {
    return view('landingpage.about');
});

Route::get('/shop', [DashboardUserController::class, 'shop']);
Route::get('/shop/{kategori:id}', [DashboardUserController::class, 'kproduk']);

// Route::get('/contact', function () {
//     return view('landingpage.contact');
// });

Route::get('/cart', function () {
    return view('landingpage.cart');
});

Route::get('/checkout', function () {
    return view('landingpage.checkout');
});

Route::get('/whishlist', function () {
    return view('landingpage.whishlist');
});
Route::get('/dashboard-admin', [AdminDashboardController::class, 'index']);

Route::get('/login', [LoginController::class, 'index'])->name('login')->middleware('guest');
Route::post('/login', [LoginController::class, 'login']);
Route::post('/logout', [LoginController::class, 'logout']);

Route::get('/register', [RegisterController::class, 'index'])->middleware('guest');
Route::post('/register', [RegisterController::class, 'register']);

Route::group(['prefix' => 'adminpage', 'Middleware' => ['login', 'level:admin']], function () {
    Route::get('/', [LoginController::class, 'index']);
});

Route::resource('/data-produk', DataProdukcontroller::class)->middleware('admin');
Route::get('/data-kategori/list/{kategori:id}', [DataKategoriController::class, 'list']);
Route::resource('/data-kategori', DataKategoriController::class)->middleware('admin');

Route::get('/profile-user', [ProfileController::class, 'index'])->middleware('auth');
Route::post('/profile-user/{user:id}', [ProfileController::class, 'update'])->middleware('auth');

Route::get('/produk/{produk:id}', [ProdukController::class, 'index']);
Route::post('/cart/{produk:id}', [KeranjangController::class, 'addToCart'])->middleware('auth');
Route::get('/cart', [KeranjangController::class, 'index'])->middleware('auth');

Route::get('/checkout', [CheckoutController::class, 'index'])->middleware('auth');

Route::post('/cart/{keranjang:id}/update', [KeranjangController::class, 'updateCart'])->middleware('auth');
Route::delete('/cart/hapus/{keranjang:id}', [KeranjangController::class, 'hapus'])->middleware('auth');

Route::post('/checkout/cek_ongkir', [OngkirController::class, 'cost'])->middleware('auth');

Route::post('/pembayaran', [CheckoutController::class, 'pembayaran'])->middleware('auth');
Route::post('/cari', [ProdukController::class, 'cariProduk']);

Route::resource('/daftar-alamat', DaftarAlamatController::class)->middleware('auth');

Route::post('/checkout/charger', [CheckoutController::class, 'charger'])->name('checkout.charger')->middleware('auth');

Route::get('/pesanan', [PesananController::class, 'index'])->middleware('auth');
Route::get('/pesanan/{checkout:id}', [PesananController::class, 'detailPesanan'])->middleware('auth');
Route::post('payments/midtrans-notification', [PaymentCallbackController::class, 'receive']);
// Route::resource('/contact', ContactController::class)->middleware('auth');

Route::post('/changeStatus/{checkout}', [PesananController::class, 'changeStatus'])->name('pesanan.changeStatus')->middleware('auth');
Route::post('/cekStatus/{checkout}', [PesananController::class, 'cekStatus'])->name('pesanan.cekStatus')->middleware('auth');

Route::get('/pesanan-admin/belum-dibayar', [PesananController::class, 'belumDibayar'])->middleware('admin');
Route::get('/pesanan-admin/menunggu-konfirmasi', [PesananController::class, 'menungguKonfirmasi'])->middleware('admin');
Route::get('/pesanan-admin/diproses', [PesananController::class, 'diproses'])->middleware('admin');
Route::get('/pesanan-admin/dikirim', [PesananController::class, 'dikirim'])->middleware('admin');
Route::get('/pesanan-admin/selesai', [PesananController::class, 'selesai'])->middleware('admin');
Route::get('/pesanan-admin/dibatalkan', [PesananController::class, 'dibatalkan'])->middleware('admin');
Route::get('/pesanan/admin/{checkout:id}', [PesananController::class, 'detailPesananAdmin'])->middleware('admin');

// Route::get('/seluruh-pesan', [ContactAdminController::class, 'indexAdmin'])->middleware('admin');
// Route::get('/pesanUser/{contact:id}', [ContactAdminController::class, 'detailPesan']);
Route::post('/rating', [ProdukRatingController::class, 'index'])->middleware('auth');
Route::get('/rating-produk', [RatingAdminController::class, 'index'])->middleware('admin');
Route::post('/komentar', [DashboardUserController::class, 'simpanKomentar'])->middleware('auth');
Route::get('/setting', [AdminDashboardController::class, 'setting'])->middleware('admin');
Route::post('/setting', [AdminDashboardController::class, 'settingProses'])->middleware('admin');
Route::get('/komentar-admin', [AdminDashboardController::class, 'komentarAdmin'])->middleware('admin');
Route::get('/seluruh-user', [AdminDashboardController::class, 'seluruhUser'])->middleware('admin');
Route::get('/cetak-pdf', [PenjualanController::class, 'cetakPdf'])->middleware('admin');
Route::get('/cetak-rating', [RatingAdminController::class, 'cetakRating'])->middleware('admin');
Route::get('/profile-admin', [AdminDashboardController::class, 'ubahProfile'])->middleware('admin');
Route::post('/changePassword/{user:id}', [ProfileController::class, 'changePassword'])->middleware('auth');
