<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\ProfileController;
use App\Models\Carousel;
use App\Models\userProfile;
use Illuminate\Support\Facades\Route;

use App\Models\Kegiatan;

$data = Kegiatan::all();


Route::get('/', function () {
    $data = Carousel::all();
    return view('home', compact('data'));
});
Route::get('/guest-prestasi', function () {
    return view('prestasi');
});
Route::get('/guest-kontak', function () {
    return view('kontak');
});
Route::get('/guest-sejarah', function () {
    return view('sejarah');
});
Route::get('/guest-struktur', function () {
    return view('struktur');
});
Route::get('/guest-jp', function () {
    return view('jp');
});
Route::get('/guest-dewankehormatan', function () {
    return view('dewankehormatan');
});
Route::get('/guest-kegiatan', [AdminController::class, 'tampilkegiatan']);

Route::get('/guest-kegiatan/{slug}', [AdminController::class, 'detailkegiatan']);


//Anggota
Route::get('/anggota/dashboard', function () {
    $data = Carousel::all();
    return view('anggota.dashboard',compact('data'));
})->middleware(['auth:web', 'verified', 'anggota'])->name('anggota.dashboard');

Route::get('/anggota/prestasi', function () {
    return view('anggota.prestasi');
})->middleware(['auth:web', 'verified', 'anggota'])->name('anggota.prestasi');

Route::get('/anggota/kontak', function () {
    return view('anggota.kontak');
})->middleware(['auth:web', 'verified', 'anggota'])->name('anggota.kontak');

Route::get('/anggota/sejarah', function () {
    return view('anggota.sejarah');
})->middleware(['auth:web', 'verified', 'anggota'])->name('anggota.sejarah');

Route::get('/anggota/struktur', function () {
    return view('anggota.struktur');
})->middleware(['auth:web', 'verified', 'anggota'])->name('anggota.struktur');

Route::get('/anggota/dewankehormatan', function () {
    return view('anggota.dewankehormatan');
})->middleware(['auth:web', 'verified', 'anggota'])->name('anggota.dewankehormatan');

Route::get('/anggota/jp', function () {
    return view('anggota.jp');
})->middleware(['auth:web', 'verified', 'anggota'])->name('anggota.jp');

Route::get('/anggota/postkegiatan', [AdminController::class, 'anggotakegiatan'])
->middleware(['auth:web', 'verified', 'anggota'])->name('anggota.postkegiatan');

Route::post('/anggota/postkegiatan', [AdminController::class, 'postkegiatan'])
->middleware(['auth:web', 'verified', 'anggota'])->name('anggota.postkegiatan');

Route::get('/anggota/kegiatan', [AdminController::class, 'anggotatampilkegiatan']
)->middleware(['auth:web', 'verified', 'anggota'])->name('anggota.kegiatan');

Route::get('/anggota/kegiatan/{slug}', [AdminController::class, 'anggotadetailkegiatan'])
->middleware(['auth:web', 'verified', 'anggota'])->name('anggota.detail-kegiatan');



//Pembina

Route::get('/pembina/dashboard', function () {
    $data = Carousel::all();
    return view('pembina.dashboard',compact('data'));
})->middleware(['auth:pembina', 'verified', 'pembina'])->name('pembina.dashboard');

Route::get('/pembina/prestasi', function () {
    return view('pembina.prestasi');
})->middleware(['auth:pembina', 'verified', 'pembina'])->name('pembina.prestasi');


Route::get('/pembina/sejarah', function () {
    return view('pembina.sejarah');
})->middleware(['auth:pembina', 'verified', 'pembina'])->name('pembina.sejarah');

Route::get('/pembina/struktur', function () {
    return view('pembina.struktur');
})->middleware(['auth:pembina', 'verified', 'pembina'])->name('pembina.struktur');

Route::get('/pembina/dewankehormatan', function () {
    return view('pembina.dewankehormatan');
})->middleware(['auth:pembina', 'verified', 'pembina'])->name('pembina.dewankehormatan');

Route::get('/pembina/jp', function () {
    return view('pembina.jp');
})->middleware(['auth:pembina', 'verified', 'pembina'])->name('pembina.jp');

Route::get('/pembina/kontak', function () {
    return view('pembina.kontak');
})->middleware(['auth:pembina', 'verified', 'pembina'])->name('pembina.kontak');

Route::get('/pembina/kegiatan', [AdminController::class, 'pembinakegiatan']
)->middleware(['auth:pembina', 'verified', 'pembina'])->name('pembina.kegiatan');

Route::get('/pembina/kegiatan/{slug}', [AdminController::class, 'pembinadetailkegiatan'])
->middleware(['auth:pembina', 'verified', 'pembina'])->name('pembina.detail-kegiatan');


Route::get('/pembina/postkegiatan', [AdminController::class, 'kegiatanpembina'])
->middleware(['auth:pembina', 'verified', 'pembina'])->name('pembina.postkegiatan');

Route::post('/pembina/postkegiatan', [AdminController::class, 'postkegiatan'])
->middleware(['auth:pembina', 'verified', 'pembina'])->name('pembina.postkegiatan');

Route::get('/pembina/anggota-khalansa', [AdminController::class, 'pembinacekanggota'])
->middleware(['auth:pembina', 'verified', 'pembina'])->name('pembina.anggota-khalansa');

Route::get('/pembina/anggota-khalansa/{id}', [AdminController::class, 'pembinadetailanggota'])
->middleware(['auth:pembina', 'verified', 'pembina'])->name('pembina.detail-anggota');

Route::get('cari_anggota', [AdminController::class, 'carianggota'])
->middleware(['auth:pembina', 'verified', 'pembina']);

Route::get('/pembina/tamuambalan/{id}', [AdminController::class, 'tamuambalan'])
->middleware(['auth:pembina', 'verified', 'pembina']);
Route::get('/pembina/calonpenegak/{id}', [AdminController::class, 'calonpenegak'])
->middleware(['auth:pembina', 'verified', 'pembina']);
Route::get('/pembina/penegakbantara/{id}', [AdminController::class, 'penegakbantara'])
->middleware(['auth:pembina', 'verified', 'pembina']);
Route::get('/pembina/penegaklaksana/{id}', [AdminController::class, 'penegaklaksana'])
->middleware(['auth:pembina', 'verified', 'pembina']);
Route::get('/pembina/penegakgaruda/{id}', [AdminController::class, 'penegakgaruda'])
->middleware(['auth:pembina', 'verified', 'pembina']);

//Admin

Route::get('/admin/sejarah', function () {
    return view('admin.sejarah');
})->middleware(['auth:admin', 'verified', 'admin'])->name('admin.sejarah');

Route::get('/admin/struktur', function () {
    return view('admin.struktur');
})->middleware(['auth:admin', 'verified', 'admin'])->name('admin.struktur');

Route::get('/admin/dewankehormatan', function () {
    return view('admin.dewankehormatan');
})->middleware(['auth:admin', 'verified', 'admin'])->name('admin.dewankehormatan');

Route::get('/admin/jp', function () {
    return view('admin.jp');
})->middleware(['auth:admin', 'verified', 'admin'])->name('admin.jp');




Route::get('/admin/delete/{id}', [AdminController::class, 'deletekegiatan'])
->middleware(['auth:admin', 'verified', 'admin'])->name('admin.kegiatan-show');

Route::get('/admin/data-kegiatan', [AdminController::class, 'adminkegiatanshow'])
->middleware(['auth:admin', 'verified', 'admin'])->name('admin.kegiatan-show');

Route::get('/admin/kegiatan/{slug}', [AdminController::class, 'admindetailkegiatan'])
->middleware(['auth:admin', 'verified', 'admin'])->name('admin.detail-kegiatan');

Route::get('/admin/anggota-khalansa', [AdminController::class, 'admincekanggota'])
->middleware(['auth:admin', 'verified', 'admin'])->name('admin.anggota-khalansa');

Route::get('/admin/carousel/show', [AdminController::class, 'admincarouselshow'])
->middleware(['auth:admin', 'verified', 'admin'])->name('admin.carousel-show');

Route::get('/admin/prestasi/show', [AdminController::class, 'adminprestasishow'])
->middleware(['auth:admin', 'verified', 'admin'])->name('admin.prestasicek');

Route::get('/admin/carousel', [AdminController::class, 'admincarousel'])
->middleware(['auth:admin', 'verified', 'admin'])->name('admin.carousel');

Route::get('/admin/carousel', [AdminController::class, 'admincarousel'])
->middleware(['auth:admin', 'verified', 'admin'])->name('admin.carousel');

Route::get('/admin/deletecarousel/{id}', [AdminController::class, 'deletecarousel'])
->middleware(['auth:admin', 'verified', 'admin'])->name('admin.carousel');

Route::post('/admin/carousel', [AdminController::class, 'adminbikincarousel'])
->middleware(['auth:admin', 'verified', 'admin'])->name('admin.carousel');

Route::get('/admin/upload/prestasi', [AdminController::class, 'adminprestasi'])
->middleware(['auth:admin', 'verified', 'admin'])->name('admin.bikin-prestasi');

Route::post('/admin/upload/prestasi', [AdminController::class, 'adminbikinprestasi'])
->middleware(['auth:admin', 'verified', 'admin'])->name('admin.bikin-prestasi');

Route::get('/admin/admin-pembina/{id}', [AdminController::class, 'adminpembina'])
->middleware(['auth:admin', 'verified', 'admin'])->name('admin.admin-pembina');

Route::get('/admin/detailanggota/{id}', [AdminController::class, 'adminanggota'])
->middleware(['auth:admin', 'verified', 'admin'])->name('admin.admin-anggota');

Route::get('/admin/deleteanggota/{id}', [AdminController::class, 'admindeleteanggota'])
->middleware(['auth:admin', 'verified', 'admin'])->name('admin.admin-anggota');
Route::get('/admin/deletepembina/{id}', [AdminController::class, 'admindeletepembina'])
->middleware(['auth:admin', 'verified', 'admin'])->name('admin.admin-anggota');

Route::get('/admin/tamuambalan/{id}', [AdminController::class, 'tamuambalan'])
->middleware(['auth:admin', 'verified', 'admin']);
Route::get('/admin/calonpenegak/{id}', [AdminController::class, 'calonpenegak'])
->middleware(['auth:admin', 'verified', 'admin']);
Route::get('/admin/penegakbantara/{id}', [AdminController::class, 'penegakbantara'])
->middleware(['auth:admin', 'verified', 'admin']);
Route::get('/admin/penegaklaksana/{id}', [AdminController::class, 'penegaklaksana'])
->middleware(['auth:admin', 'verified', 'admin']);
Route::get('/admin/penegakgaruda/{id}', [AdminController::class, 'penegakgaruda'])
->middleware(['auth:admin', 'verified', 'admin']);

Route::middleware(['auth:admin', 'verified', 'admin'])->group(function(){
    Route::get('/admin/dashboard', function () {return view('admin.dashboard');})->name('admin.dashboard');
    Route::get('/admin/prestasi', function () {return view('admin.prestasi');})->name('admin.prestasi');
    Route::get('/admin/kegiatan', [AdminController::class, 'adminkegiatan'])->name('admin.kegiatan');
    Route::get('/admin/kontak', function () {return view('admin.kontak');})->name('admin.kontak');
    Route::get('/admin/postkegiatan', [AdminController::class, 'adminpostkegiatan'])->name('admin.postkegiatan');
    Route::post('/admin/postkegiatan', [AdminController::class, 'postkegiatan'])->name('admin.postkegiatan');

});

Route::middleware(['auth:web','verified', 'anggota'])->group(function () {
    Route::get('/profile/anggota', [ProfileController::class, 'edit'])->name('profile.edit.anggota');
    Route::patch('/profile/anggota', [ProfileController::class, 'update'])->name('profile.update.anggota');
    Route::delete('/profile/anggota', [ProfileController::class, 'destroy'])->name('profile.destroy.anggota');
});

Route::middleware(['auth:pembina','verified', 'pembina'])->group(function () {
    Route::get('/profile/pembina', [ProfileController::class, 'edit'])->name('profile.edit.pembina');
    Route::patch('/profile/pembina', [ProfileController::class, 'update'])->name('profile.update.pembina');
    Route::delete('/profile/pembina', [ProfileController::class, 'destroy'])->name('profile.destroy.pembina');
});

Route::middleware(['auth:admin','verified', 'admin'])->group(function () {
    Route::get('/profile/admin', [ProfileController::class, 'edit'])->name('profile.edit.admin');
    Route::patch('/profile/admin', [ProfileController::class, 'update'])->name('profile.update.admin');
    Route::delete('/profile/admin', [ProfileController::class, 'destroy'])->name('profile.destroy.admin');
});
require __DIR__.'/auth.php';

