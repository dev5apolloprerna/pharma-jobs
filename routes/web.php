<?php
use App\Http\Controllers\Front\FrontController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\Auth\LoginController;


use App\Http\Controllers\Admin\BlogController;
use App\Http\Controllers\Admin\SpecialtyMasterController;
use App\Http\Controllers\Admin\SpecialityOtherDetailController;
use App\Http\Controllers\Admin\SectorMasterController;
use App\Http\Controllers\Admin\SubSectorDetailController;
use App\Http\Controllers\Admin\ClientController;
use App\Http\Controllers\Admin\OurTeamController;
use App\Http\Controllers\Admin\FunctionController;
use App\Http\Controllers\Admin\MetaDataController;
use App\Http\Controllers\AdminLoginController;
use App\Http\Controllers\Admin\PagesController;
use App\Http\Controllers\Admin\InquiryController;
use App\Http\Controllers\Admin\JobApplicationController;
use App\Http\Controllers\Admin\EmployeeInquiryController;
use App\Http\Controllers\Admin\JobPostingController;
use App\Http\Controllers\Admin\JobSeekerController;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;



Route::fallback(function () {
     return view('errors.404');
});

// Route::get('/login', function () {
//     return redirect()->route('login');
// });

Route::get('/clear-cache', function () {
    Artisan::call('cache:clear');
    Artisan::call('view:clear');
    Artisan::call('route:clear');
    Artisan::call('config:clear');
    Artisan::call('config:cache');
    return 'Cache is cleared';
});


Route::get('login', fn() => redirect()->route('admin.login'))->name('login');

Route::middleware('guest:admin')->group(function () {
    Route::get('/admin/login', [AdminLoginController::class, 'showAdminLoginForm'])->name('admin.login');
    Route::post('/admin-login', [AdminLoginController::class, 'adminLogin'])->name('admin.login.post');
    Route::get('/admin/logout', [AdminLoginController::class, 'logout'])->name('admin.logout');
});


// Auth::routes(['register' => false]);

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

// Profile Routes
Route::prefix('profile')->name('profile.')->middleware('auth')->group(function () {
    Route::get('/', [HomeController::class, 'getProfile'])->name('detail');
    Route::get('/edit', [HomeController::class, 'EditProfile'])->name('EditProfile');
    Route::post('/update', [HomeController::class, 'updateProfile'])->name('update');
    Route::post('/change-password', [HomeController::class, 'changePassword'])->name('change-password');
});

Route::get('logout', [LoginController::class, 'logout'])->name('logout');

// Roles
Route::resource('roles', App\Http\Controllers\RolesController::class);

// Permissions
Route::resource('permissions', App\Http\Controllers\PermissionsController::class);

// Users
Route::middleware('auth')->prefix('users')->name('users.')->group(function () {
    Route::get('/', [UserController::class, 'index'])->name('index');
    Route::get('/create', [UserController::class, 'create'])->name('create');
    Route::post('/store', [UserController::class, 'store'])->name('store');
    Route::get('/edit/{id?}', [UserController::class, 'edit'])->name('edit');
    Route::post('/update/{user}', [UserController::class, 'update'])->name('update');
    Route::delete('/delete/{user}', [UserController::class, 'delete'])->name('destroy');
    Route::get('/update/status/{user_id}/{status}', [UserController::class, 'updateStatus'])->name('status');
    Route::post('/password-update/{Id?}', [UserController::class, 'passwordupdate'])->name('passwordupdate');
    Route::get('/import-users', [UserController::class, 'importUsers'])->name('import');
    Route::post('/upload-users', [UserController::class, 'uploadUsers'])->name('upload');
    Route::get('export/', [UserController::class, 'export'])->name('export');
});

Route::prefix('admin')->name('admin.')->middleware(['auth'])->group(function () {
    Route::get('blogs',               [BlogController::class, 'index'])->name('blogs.index');
    Route::get('blogs/create',        [BlogController::class, 'create'])->name('blogs.create');
    Route::post('blogs',              [BlogController::class, 'store'])->name('blogs.store');
    Route::get('blogs/{slug}/edit',   [BlogController::class, 'edit'])->name('blogs.edit');
    Route::put('blogs/{slug}',        [BlogController::class, 'update'])->name('blogs.update');
    Route::delete('blogs/{slug}',     [BlogController::class, 'destroy'])->name('blogs.destroy');
    Route::post('blogs/bulk-delete',  [BlogController::class, 'bulkDelete'])->name('blogs.bulkDelete');
    Route::post('blogs/{slug}/status', [BlogController::class, 'toggleStatus'])->name('blogs.toggleStatus');
});

/*
Route::prefix('admin')->name('admin.')->group(function () {
    Route::resource('specialityotherdetail', SpecialityOtherDetailController::class);
    Route::post('specialityotherdetail/bulk-delete', [SpecialityOtherDetailController::class, 'bulkDelete'])->name('specialityotherdetail.bulk-delete');
});*/

Route::prefix('admin')->name('admin.')->group(function () {

    Route::delete('specialtymaster/bulk-delete', [SpecialtyMasterController::class, 'bulkDelete'])
        ->name('specialtymaster.bulk-delete');

    Route::resource('specialtymaster', SpecialtyMasterController::class)
        ->parameters(['specialtymaster' => 'strSlug']);
    Route::post('specialtymaster/{slug}/status', [SpecialtyMasterController::class, 'toggleStatus'])->name('specialtymaster.toggleStatus');


    Route::get('specialtymaster/{slug}/details', [SpecialityOtherDetailController::class, 'index'])
        ->name('specialityotherdetail.index');
    Route::get('specialtymaster/{slug}/details/create', [SpecialityOtherDetailController::class, 'create'])
        ->name('specialityotherdetail.create');
    Route::post('specialtymaster/{slug}/details', [SpecialityOtherDetailController::class, 'store'])
        ->name('specialityotherdetail.store');
    Route::delete('specialtymaster/{slug}/details/bulk-delete', [SpecialityOtherDetailController::class, 'bulkDelete'])
        ->name('specialityotherdetail.bulk-delete');

    Route::get('specialityotherdetail/{iOtherDetailId}', [SpecialityOtherDetailController::class, 'show'])
        ->name('specialityotherdetail.show');
    Route::get('specialityotherdetail/{iOtherDetailId}/edit', [SpecialityOtherDetailController::class, 'edit'])
        ->name('specialityotherdetail.edit');
    Route::put('specialityotherdetail/{iOtherDetailId}', [SpecialityOtherDetailController::class, 'update'])
        ->name('specialityotherdetail.update');
    Route::delete('specialityotherdetail/{iOtherDetailId}', [SpecialityOtherDetailController::class, 'destroy'])
        ->name('specialityotherdetail.destroy');
    Route::post('specialityotherdetail/{iOtherDetailId}/status', [App\Http\Controllers\Admin\SpecialityOtherDetailController::class, 'toggleStatus'])
    ->name('specialityotherdetail.toggleStatus');


});

//========================== sector route ========================//
Route::prefix('admin')->name('admin.')->group(function () {

    Route::delete('sectormaster/bulk-delete', [SectorMasterController::class, 'bulkDelete'])
        ->name('sectormaster.bulk-delete');

    Route::resource('sectormaster', SectorMasterController::class)
        ->parameters(['sectormaster' => 'strSlug']);
    Route::post('sectormaster/{slug}/status', [SectorMasterController::class, 'toggleStatus'])->name('sectormaster.toggleStatus');


    Route::get('sectormaster/{slug}/details', [SubSectorDetailController::class, 'index'])
        ->name('subsectordetail.index');
    Route::get('sectormaster/{slug}/details/create', [SubSectorDetailController::class, 'create'])
        ->name('subsectordetail.create');
    Route::post('sectormaster/{slug}/details', [SubSectorDetailController::class, 'store'])
        ->name('subsectordetail.store');
    Route::delete('sectormaster/{slug}/details/bulk-delete', [SubSectorDetailController::class, 'bulkDelete'])
        ->name('subsectordetail.bulk-delete');

    Route::get('subsectordetail/{iSubSectorId}', [SubSectorDetailController::class, 'show'])
        ->name('subsectordetail.show');
    Route::get('subsectordetail/{iSubSectorId}/edit', [SubSectorDetailController::class, 'edit'])
        ->name('subsectordetail.edit');
    Route::put('subsectordetail/{iSubSectorId}', [SubSectorDetailController::class, 'update'])
        ->name('subsectordetail.update');
    Route::delete('subsectordetail/{iSubSectorId}', [SubSectorDetailController::class, 'destroy'])
        ->name('subsectordetail.destroy');
    Route::post('subsectordetail/{iSubSectorId}/status', [App\Http\Controllers\Admin\SubSectorDetailController::class, 'toggleStatus'])
    ->name('subsectordetail.toggleStatus');


});

Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('clients', [ClientController::class, 'index'])->name('clients.index');
    Route::post('clients', [ClientController::class, 'store'])->name('clients.store');
    Route::post('clients/bulk-delete', [ClientController::class, 'bulkDelete'])->name('clients.bulkDelete');
    Route::put('clients/{id}', [ClientController::class, 'update'])->name('clients.update');
    Route::delete('clients/{id}', [ClientController::class, 'destroy'])->name('clients.destroy');
    Route::patch('clients/{id}/status', [ClientController::class, 'toggleStatus'])->name('clients.toggleStatus');

});

Route::prefix('admin')->group(function () {
    Route::resource('our_team', OurTeamController::class)->parameters([
        'our_team' => 'slug'
    ]);
    Route::post('our_team/bulk-delete', [OurTeamController::class, 'bulkDelete'])->name('our_team.bulkDelete');
    Route::patch('our_team/{slug}/status', [OurTeamController::class, 'toggleStatus'])->name('our_team.toggleStatus'); // Active/Inactive

});

//pages data
Route::prefix('admin')->name('pages.')->middleware('auth')->group(function () {
    Route::get('/pages/index', [PagesController::class, 'index'])->name('index');
    Route::get('/pages/edit/{id?}', [PagesController::class, 'edit'])->name('edit');
    Route::post('/pages/update', [PagesController::class, 'update'])->name('update');
});
Route::prefix('admin')->name('admin.')->group(function () {

    // Functions CRUD
    Route::resource('functions', App\Http\Controllers\Admin\FunctionController::class)
        ->names('functions')
        ->parameters(['functions' => 'functionId']);

    // Toggle status
    Route::post('functions/{functionId}/status', [App\Http\Controllers\Admin\FunctionController::class, 'toggleStatus'])
        ->name('functions.toggleStatus');

    // Bulk delete
    Route::post('functions/bulk-delete', [App\Http\Controllers\Admin\FunctionController::class, 'bulkDelete'])
        ->name('functions.bulkDelete');
});

//meta data
Route::prefix('admin')->name('metaData.')->middleware('auth')->group(function () {
    Route::get('/seo/index', [MetaDataController::class, 'index'])->name('index');
    Route::get('seo/{id}/edit', [MetaDataController::class, 'edit'])->name('edit');
    Route::put('seo/{id}', [MetaDataController::class, 'update'])->name('update');
    Route::get('/seo/view/{id?}', [MetaDataController::class, 'view'])->name('view');
});

Route::prefix('admin')->name('admin.')->group(function () {

Route::any('/inquiries', [InquiryController::class, 'index'])->name('inquiries.index');
Route::delete('/inquiries/{id}', [InquiryController::class, 'destroy'])->name('inquiries.destroy');
Route::post('/inquiries/bulk-delete', [InquiryController::class, 'bulkDelete'])->name('inquiries.bulkDelete');
});

Route::prefix('admin')->name('admin.')->group(function () {
    Route::resource('job-applications', JobApplicationController::class)->names([
        'index'   => 'job_applications.index',
        'create'  => 'job_applications.create',
        'store'   => 'job_applications.store',
        'show'    => 'job_applications.show',
        'edit'    => 'job_applications.edit',
        'update'  => 'job_applications.update',
        'destroy' => 'job_applications.destroy',
    ]);

    Route::post('job-applications/bulk-delete', [JobApplicationController::class, 'bulkDelete'])
        ->name('job_applications.bulk_delete');
});



Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('employee_inquiry', [EmployeeInquiryController::class, 'index'])
        ->name('employee_inquiry.index');

    Route::delete('employee_inquiry/{id}', [EmployeeInquiryController::class, 'destroy'])
        ->name('employee_inquiry.destroy');

    Route::post('employee_inquiry/bulk-delete', [EmployeeInquiryController::class, 'bulkDelete'])
        ->name('employee_inquiry.bulkDelete');
});

Route::prefix('admin')->name('admin.')->group(function () {
    // index + store + update + destroy
    Route::get('jobs', [JobPostingController::class, 'index'])->name('jobs.index');

    // Add/Edit combined view
    Route::get('jobs/form', [JobPostingController::class, 'form'])->name('jobs.form');            // create
    Route::get('jobs/form/{job}', [JobPostingController::class, 'form'])->name('jobs.form.edit'); // edit

    Route::post('jobs', [JobPostingController::class, 'store'])->name('jobs.store');              // create
    Route::put('jobs/{job}', [JobPostingController::class, 'update'])->name('jobs.update');       // update

    Route::delete('jobs/{job}', [JobPostingController::class, 'destroy'])->name('jobs.destroy');  // single delete
    Route::post('jobs/bulk-delete', [JobPostingController::class, 'bulkDestroy'])->name('jobs.bulkDestroy'); // bulk
    
});


Route::prefix('admin')->name('admin.')->group(function () {
    Route::resource('job-seekers', JobSeekerController::class);
    Route::delete('job-seekers-bulk-delete', [JobSeekerController::class, 'bulkDelete'])
        ->name('job-seekers.bulk-delete');
});


/*----------------------------------------Front Route Start------------------------------------- */

Route::any('/', [FrontController::class, 'index'])->name('front.index');
Route::any('/about', [FrontController::class, 'about'])->name('front.about');

Route::get('/contact-us', [FrontController::class, 'contactus'])->name('front.contact');
Route::post('/contact-us', [FrontController::class, 'contact_us_store'])->name('front.contact_us_store');
Route::get('refresh_captcha', [FrontController::class, 'refreshCaptcha'])->name('refresh_captcha');
Route::get('/Thank-You', [FrontController::class, 'contact_thank_you'])->name('front.contact_thank_you');

Route::get('/blog', [FrontController::class, 'blogs'])->name('front.blog');
Route::get('/blogs/{slug?}', [FrontController::class, 'blog_detail'])->name('front.blog_detail');

Route::get('/career', [FrontController::class, 'career'])->name('front.career');
Route::get('/career/apply/{slug?}', [FrontController::class, 'career_apply'])->name('front.career_apply');
Route::post('/job/apply', [FrontController::class, 'job_apply'])->name('front.job_apply');

Route::get('/employer', [FrontController::class, 'employer'])->name('front.employer');
Route::post('/employer/apply', [FrontController::class, 'employer_apply'])->name('front.employer_apply');

Route::get('/service', [FrontController::class, 'service_list'])->name('front.service_list');
Route::get('/service/{slug}', [FrontController::class, 'service_detail'])->name('front.service_detail');

Route::get('/sector/{slug}', [FrontController::class, 'sector_detail'])->name('front.sector_detail');

Route::get('/jobseeker/', [FrontController::class, 'jobseeker'])->name('front.jobseeker');
Route::post('/jobseeker/apply', [FrontController::class, 'jobseeker_apply'])->name('front.jobseeker_apply');

Route::get('/thank-you', [FrontController::class, 'thank_you'])->name('front.thank_you');

/*----------------------------------------Front Route Start------------------------------------- */


