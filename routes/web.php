<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

//FRONTEND CONTROLLERS
use App\Http\Controllers\Frontend\HomeController;
use App\Http\Controllers\Frontend\ContactFrontendController;
use App\Http\Controllers\Frontend\GalleryFrontendController;
use App\Http\Controllers\Frontend\NewsFrontendController;
use App\Http\Controllers\Frontend\ProfileFrontendController;
use App\Http\Controllers\Frontend\MajorFrontendController;
use App\Http\Controllers\Frontend\FacilityFrontendController;
use App\Http\Controllers\Frontend\EBookFrontendController;
use App\Http\Controllers\Frontend\ExtracurricularFrontendController;
use App\Http\Controllers\Frontend\AchievementFrontendController;
use App\Http\Controllers\Frontend\OrganizationFrontendController;
use App\Http\Controllers\Frontend\PPDBFrontendController;

//ADMIN CONTROLLERS
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\GalleryController;
use App\Http\Controllers\Admin\NewsController;
use App\Http\Controllers\Admin\ProfileController;
use App\Http\Controllers\Admin\MajorController;
use App\Http\Controllers\Admin\VisionMissionController;
use App\Http\Controllers\Admin\ContactsandLocationController;
use App\Http\Controllers\Admin\AchievementController;
use App\Http\Controllers\Admin\EBookController;
use App\Http\Controllers\Admin\ExtracurricularController;
use App\Http\Controllers\Admin\FacilityController;
use App\Http\Controllers\Admin\OrganizationController;
use App\Http\Controllers\Admin\PPDBController;

use App\Models\User;

//AUTH ROUTES
Route::get('/login', fn () => view('auth.login'))->name('login');
Route::get('/register', fn () => view('auth.register'))->name('register');

Route::post('/login', function (Request $r) {
    if (Auth::attempt($r->only('email', 'password'))) {
        $r->session()->regenerate();
        return redirect()->route('admin.dashboard');
    }

    return back()->withErrors([
        'email' => 'Email atau password salah',
    ]);
})->name('login.post');

Route::post('/register', function (Request $r) {
    User::create([
        'name'     => $r->name,
        'email'    => $r->email,
        'password' => Hash::make($r->password),
    ]);

    return redirect()->route('login');
})->name('register.post');

Route::post('/logout', function (Request $r) {
    Auth::logout();
    $r->session()->invalidate();
    $r->session()->regenerateToken();

    return redirect()->route('login');
})->name('logout');

//FRONTEND ROUTES (PUBLIC)
Route::get('/', [HomeController::class, 'index'])->name('home');

Route::get('/contact', [ContactFrontendController::class, 'index'])->name('contact.front');
Route::post('/contact/send', [ContactFrontendController::class, 'send'])->name('contact.send');

Route::get('/gallery', [GalleryFrontendController::class, 'index'])->name('gallery.front');

//BERITA FRONTEND
Route::get('/news', [NewsFrontendController::class, 'index'])->name('news.front');
Route::get('/news/{id}', [NewsFrontendController::class, 'show'])->name('news.show');

Route::get('/profile', [ProfileFrontendController::class, 'index'])->name('profile.front');
Route::get('/major', [MajorFrontendController::class, 'index'])->name('major.front');

//Visi & Misi frontend pakai method khusus di controller admin 
Route::get('/visionmission', [VisionMissionController::class, 'indexFrontend'])->name('vision.front');

Route::get('/facility', [FacilityFrontendController::class, 'index'])->name('facility.front');

//E-Book frontend 
Route::get('/ebook', [EBookFrontendController::class, 'index'])->name('ebook.front');
Route::get('/ebook/{id}', [EBookFrontendController::class, 'show'])->name('ebook.detail');

//Ekstrakurikuler frontend 
Route::get('/extracurricular', [ExtracurricularFrontendController::class, 'index'])->name('frontend.eskul.index');
Route::get('/extracurricular/{id}', [ExtracurricularFrontendController::class, 'show'])->name('frontend.eskul.show');

//Prestasi & Organisasi frontend 
Route::get('/achievement', [AchievementFrontendController::class, 'index'])->name('achievement.front');
Route::get('/organization', [OrganizationFrontendController::class, 'index'])->name('organization.front');

Route::get('/ppdb', [PPDBFrontendController::class, 'index'])->name('ppdb.front');
Route::get('/ppdb/{id}', [PPDBFrontendController::class, 'show'])->name('ppdb.front.show');

//ADMIN ROUTES
Route::middleware('auth')->prefix('admin')->name('admin.')->group(function () {

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    //CRUD utama admin 
    Route::resource('gallery',        GalleryController::class);
    Route::resource('news',           NewsController::class)->except(['show']);
    Route::resource('profiles',       ProfileController::class);
    Route::resource('major',          MajorController::class);
    Route::resource('visionmission',  VisionMissionController::class);
    Route::resource('achievement',    AchievementController::class);
    Route::resource('ebook',          EBookController::class);
    Route::resource('extracurricular',ExtracurricularController::class);
    Route::resource('facility',       FacilityController::class);
    Route::resource('organization',   OrganizationController::class);
    Route::resource('ppdb', PPDBController::class);


    //Contacts & Location admin 
    Route::get('/contacts', [ContactsandLocationController::class, 'indexAdmin'])
        ->name('contacts.index');

    Route::get('/contacts/{id}/edit', [ContactsandLocationController::class, 'edit'])
        ->name('contacts.edit');

    Route::put('/contacts/{id}', [ContactsandLocationController::class, 'update'])
        ->name('contacts.update');
});
