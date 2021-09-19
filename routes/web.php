<?php

use Illuminate\Support\Facades\Route;


Route::get('clear', function () {
    Artisan::call('route:clear');
    Artisan::call('cache:clear');
    Artisan::call('config:clear');
    Artisan::call('view:clear');
    Artisan::call('clear-compiled');
    dd('all clear');
    // return what you want
});

Route::get('/', [App\Http\Controllers\InventoryController::class, 'index'])->name('home');

Route::middleware(['auth'])->group(function () {
    Route::match(['get', 'post'], 'calculation', [App\Http\Controllers\InventoryController::class, 'calculation2'])->name('calculation');


    Route::get('result', [App\Http\Controllers\InventoryController::class, 'result2'])->name('result');



    // Route::match(['get', 'post'], 'calculation', [App\Http\Controllers\InventoryController::class, 'calculation'])->name('calculation');
    // Route::get('result', [App\Http\Controllers\InventoryController::class, 'result'])->name('result');


    Route::get('formula-explaination', [App\Http\Controllers\InventoryController::class, 'formulaExplaination'])->name('formulaExplaination');
    Route::get('formula-explanations', 'DemoController@formulaDetail')->name('formulaDetail');
});


Route::match(['get', 'post'], 'logout', [App\Http\Controllers\UserController::class, 'logout'])->name('logout');


Route::group(
    ['middleware' => 'guest'],
    function () {
        Route::match(['get', 'post'], 'login', [App\Http\Controllers\UserController::class, 'login'])->name('login');

        Route::match(['get', 'post'], 'forget-password', [App\Http\Controllers\UserController::class, 'forgetPassword'])->name('userForgetPassword');

        Route::get('reset-password/{token}', [App\Http\Controllers\UserController::class, 'resetPassword'])->name('userResetPassword');

        Route::post('reset-password', [App\Http\Controllers\UserController::class, 'resetPasswordAction'])->name('userResetPasswordAction');
    }
);






Route::get('/admin', function () {
    return redirect()->route('admin.login');
});

Route::group(['prefix' => 'admin'], function () {

    Route::get('/', function () {
        return redirect()->route('admin.login');
    });

    Route::group(['middleware' => 'guest:admin'], function () {
        Route::get('/login', [App\Http\Controllers\Admin\AdminLoginController::class, 'login'])->name('admin.login');
        Route::post('/login', [App\Http\Controllers\Admin\AdminLoginController::class, 'loginAction'])->name('admin.login.action');




        Route::match(['get', 'post'], 'forget-password', [App\Http\Controllers\Admin\AdminLoginController::class, 'forgetPassword'])->name('forgetPassword');

        Route::get('reset-password/{token}', [App\Http\Controllers\Admin\AdminLoginController::class, 'resetPassword'])->name('resetPassword');

        Route::post('reset-password', [App\Http\Controllers\Admin\AdminLoginController::class, 'resetPasswordAction'])->name('resetPasswordAction');
    });

    Route::group(['prefix' => 'account', 'middleware' => 'auth:admin'], function () {
        Route::get('/', [App\Http\Controllers\Admin\DashboardController::class, 'index'])->name('admin.dashboard');
        Route::get('/dashboard', [App\Http\Controllers\Admin\DashboardController::class, 'index'])->name('admin.dashboard');

        Route::get('/logout', [App\Http\Controllers\Admin\AdminController::class, 'logout'])->name('admin.logout');
        Route::get('/admins', [App\Http\Controllers\Admin\AdminController::class, 'adminList'])->name('admin.list');


        Route::get('/admins/add', [App\Http\Controllers\Admin\AdminController::class, 'addAdmin'])->name('admin.add');
        Route::post('/admins/add', [App\Http\Controllers\Admin\AdminController::class, 'createAdmin'])->name('admin.create');

        Route::get('/admins/edit/{id}', [App\Http\Controllers\Admin\AdminController::class, 'editAdmin'])->name('admin.edit');
        Route::post('/admins/edit/{id}', [App\Http\Controllers\Admin\AdminController::class, 'updateAdmin'])->name('admin.update');



        Route::get('/admins/delete/{id}', [App\Http\Controllers\Admin\AdminController::class, 'deleteAdmin'])->name('admin.delete');


        Route::get('/admins/reset-password/{id}', [App\Http\Controllers\Admin\AdminController::class, 'resetAdminPassword'])->name('admin.pwd.reset');
        Route::post('/admins/reset-password/{id}', [App\Http\Controllers\Admin\AdminController::class, 'updateAdminPassword'])->name('admin.pwd.update');


        Route::get('/my-profile', [App\Http\Controllers\Admin\ProfileController::class, 'myProfile'])->name('my.profile');
        Route::post('/my-profile', [App\Http\Controllers\Admin\ProfileController::class, 'myProfileSave'])->name('my.profile.save');



        Route::get('/my-profile/change-password', [App\Http\Controllers\Admin\ProfileController::class, 'changePassword'])->name('change.password');
        Route::post('/my-profile/change-password', [App\Http\Controllers\Admin\ProfileController::class, 'updatePassword'])->name('update.password');



        Route::group(['prefix' => 'client-management'], function () {

            Route::get('/', [App\Http\Controllers\UserController::class, 'index'])->name('client.list');

            Route::get('/add', [App\Http\Controllers\UserController::class, 'add'])->name('client.add');

            Route::post('/add', [App\Http\Controllers\UserController::class, 'save'])->name('client.save');
            Route::get('/delete/{id}', [App\Http\Controllers\UserController::class, 'delete'])->name('client.delete');
            Route::get('/edit/{id}', [App\Http\Controllers\UserController::class, 'edit'])->name('client.edit');
            Route::post('/edit/{id}', [App\Http\Controllers\UserController::class, 'update'])->name('client.update');
        });


        Route::group(['prefix' => 'cms-management'], function () {

            Route::get('/', [App\Http\Controllers\Cms\CmsController::class, 'index'])->name('cms.list');

            Route::get('/add', [App\Http\Controllers\Cms\CmsController::class, 'add'])->name('cms.add');

            Route::post('/add', [App\Http\Controllers\Cms\CmsController::class, 'save'])->name('cms.save');
            Route::get('/delete/{id}', [App\Http\Controllers\Cms\CmsController::class, 'delete'])->name('cms.delete');
            Route::get('/edit/{id}', [App\Http\Controllers\Cms\CmsController::class, 'edit'])->name('cms.edit');
            Route::post('/edit/{id}', [App\Http\Controllers\Cms\CmsController::class, 'update'])->name('cms.update');
        });

        Route::group(['prefix' => 'banner-management'], function () {

            Route::get('/', [App\Http\Controllers\Cms\BannerController::class, 'index'])->name('banner.list');

            Route::get('/add', [App\Http\Controllers\Cms\BannerController::class, 'add'])->name('banner.add');

            Route::post('/add', [App\Http\Controllers\Cms\BannerController::class, 'save'])->name('banner.save');
            Route::get('/delete/{id}', [App\Http\Controllers\Cms\BannerController::class, 'delete'])->name('banner.delete');
            Route::get('/edit/{id}', [App\Http\Controllers\Cms\BannerController::class, 'edit'])->name('banner.edit');
            Route::post('/edit/{id}', [App\Http\Controllers\Cms\BannerController::class, 'update'])->name('banner.update');
        });



        Route::group(['prefix' => 'contactus-management'], function () {
            //Route::get('/', 'Cms\ContactUsController@index')->name('contactus.list');    
            Route::get('/', [App\Http\Controllers\Cms\ContactUsController::class, 'index'])->name('contactus.list');

            Route::get('/delete/{id}', 'Cms\ContactUsController@delete')->name('contactus.delete');
            Route::get('/view/{id}', 'Cms\ContactUsController@view')->name('contactus.view');
            //Route::post('ajax-list', 'Cms\ContactUsController@ajaxList')->name('contactus.ajx.list'); 
            Route::post('ajax-list', [App\Http\Controllers\Cms\ContactUsController::class, 'ajaxList'])->name('contactus.ajx.list');
        });

        Route::group(['prefix' => 'setting-management'], function () {
            Route::get('/', [App\Http\Controllers\Cms\SettingController::class, 'index'])->name('general.setting');
            Route::post('/', [App\Http\Controllers\Cms\SettingController::class, 'generalAction'])->name('general.setting.update');
            Route::get('/email-template', [App\Http\Controllers\Cms\SettingController::class, 'emailTemplate'])->name('email.template');


            Route::get('/email-template-edit/{id}', [App\Http\Controllers\Cms\SettingController::class, 'emailTemplateEdit'])->name('email.template.edit');

            Route::post('/email-template-save/{id}', 'Cms\SettingController@emailTemplateAction')->name('email.template.update');
        });




        Route::group(['prefix' => 'ajax'], function () {
            Route::post('/checkslug', 'Cms\AjaxController@checkSlug')->name('check.slug');
        });
    });


    Route::get('active-inactive', 'Admin\CommonController@activeInactive')->name('active.inactive');
});
