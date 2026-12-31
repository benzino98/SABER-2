<?php

use App\Http\Controllers\Admin\AuditLogController as AdminAuditLogController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\DocumentCategoryController as AdminDocumentCategoryController;
use App\Http\Controllers\Admin\DocumentController as AdminDocumentController;
use App\Http\Controllers\Admin\DocumentSettingsController as AdminDocumentSettingsController;
use App\Http\Controllers\Admin\FaqController as AdminFaqController;
use App\Http\Controllers\Admin\GrievanceController as AdminGrievanceController;
use App\Http\Controllers\Admin\MdaController as AdminMdaController;
use App\Http\Controllers\Admin\NewsController as AdminNewsController;
use App\Http\Controllers\Admin\ReportController as AdminReportController;
use App\Http\Controllers\Admin\ServiceController as AdminServiceController;
use App\Http\Controllers\Admin\SlaPolicyController as AdminSlaPolicyController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Public\DocumentController;
use App\Http\Controllers\Public\FaqController;
use App\Http\Controllers\Public\GrmController as PublicGrmController;
use App\Http\Controllers\Public\HomeController;
use App\Http\Controllers\Public\NewsController;
use App\Http\Controllers\Public\PageController;
use App\Http\Controllers\Public\ServiceController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Public EoDB Portal Routes
|--------------------------------------------------------------------------
*/
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/services', [ServiceController::class, 'index'])->name('services.index');
Route::get('/services/{slug}', [ServiceController::class, 'show'])->name('services.show');

Route::prefix('documents')->name('documents.')->group(function () {
    Route::get('/', [DocumentController::class, 'index'])->name('index');
    Route::get('/{slug}', [DocumentController::class, 'show'])->name('show');
    Route::get('/{slug}/download', [DocumentController::class, 'download'])->name('download');
    Route::get('/{slug}/preview', [DocumentController::class, 'preview'])->name('preview');
});
Route::get('/news', [NewsController::class, 'index'])->name('news.index');
Route::get('/news/{slug}', [NewsController::class, 'show'])->name('news.show');
Route::get('/faqs', [FaqController::class, 'index'])->name('faqs.index');
Route::get('/about', [PageController::class, 'about'])->name('about');
Route::get('/contact', [PageController::class, 'contact'])->name('contact');
Route::get('/privacy-notice', [PageController::class, 'privacy'])->name('privacy');
Route::get('/accessibility', [PageController::class, 'accessibility'])->name('accessibility');

Route::prefix('grm')->name('grm.')->group(function () {
    Route::get('/', [PublicGrmController::class, 'landing'])->name('landing');
    Route::get('/lodge', [PublicGrmController::class, 'create'])->name('create');
    Route::post('/lodge', [PublicGrmController::class, 'store'])->middleware('throttle:10,1')->name('store');
    Route::get('/confirmation/{reference}', [PublicGrmController::class, 'confirmation'])->name('confirmation');
    Route::get('/track', [PublicGrmController::class, 'track'])->middleware('throttle:30,1')->name('track');
    Route::post('/track/{reference}/send-code', [PublicGrmController::class, 'requestVerificationCode'])->middleware('throttle:5,1')->name('track.send-code');
    Route::post('/track/{reference}/verify', [PublicGrmController::class, 'verifyCode'])->middleware('throttle:10,1')->name('track.verify-code');
});

/*
|--------------------------------------------------------------------------
| Authentication Routes
|--------------------------------------------------------------------------
*/
Route::middleware('guest')->group(function () {
    Route::get('/staff/login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/staff/login', [LoginController::class, 'login'])->middleware('throttle:10,1')->name('login.store');
});

Route::post('/staff/logout', [LoginController::class, 'logout'])->middleware('auth')->name('logout');

/*
|--------------------------------------------------------------------------
| Authenticated Staff Back Office Routes
|--------------------------------------------------------------------------
*/
Route::prefix('admin')->name('admin.')->middleware(['auth', 'active'])->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    Route::get('/grievances', [AdminGrievanceController::class, 'index'])->name('grievances.index');
    Route::get('/grievances/{grievance}', [AdminGrievanceController::class, 'show'])->name('grievances.show');
    Route::post('/grievances/{grievance}/assign', [AdminGrievanceController::class, 'assign'])->name('grievances.assign');
    Route::post('/grievances/{grievance}/accept', [AdminGrievanceController::class, 'accept'])->name('grievances.accept');
    Route::post('/grievances/{grievance}/return-triage', [AdminGrievanceController::class, 'returnToTriage'])->name('grievances.return-triage');
    Route::post('/grievances/{grievance}/status', [AdminGrievanceController::class, 'updateStatus'])->name('grievances.status');
    Route::post('/grievances/{grievance}/messages', [AdminGrievanceController::class, 'addMessage'])->name('grievances.messages.store');
    Route::get('/grievances/{grievance}/attachments/{attachment}', [AdminGrievanceController::class, 'downloadAttachment'])->name('grievances.attachments.download');
    Route::get('/reports', [AdminReportController::class, 'index'])->middleware('permission:reports.view')->name('reports.index');
    Route::get('/reports/export-csv', [AdminReportController::class, 'exportCsv'])->middleware('permission:reports.export')->name('reports.export-csv');
    Route::get('/reports/print', [AdminReportController::class, 'printRegister'])->middleware('permission:reports.view')->name('reports.print');
    Route::get('/services', [AdminServiceController::class, 'index'])->middleware('permission:cms.view')->name('services.index');
    Route::get('/services/create', [AdminServiceController::class, 'create'])->middleware('permission:cms.edit')->name('services.create');
    Route::post('/services', [AdminServiceController::class, 'store'])->middleware('permission:cms.edit')->name('services.store');
    Route::get('/services/{service}/edit', [AdminServiceController::class, 'edit'])->middleware('permission:cms.edit')->name('services.edit');
    Route::put('/services/{service}', [AdminServiceController::class, 'update'])->middleware('permission:cms.edit')->name('services.update');
    Route::post('/services/{service}/submit-review', [AdminServiceController::class, 'submitForReview'])->middleware('permission:cms.edit')->name('services.submit-review');
    Route::post('/services/{service}/publish', [AdminServiceController::class, 'publish'])->middleware('permission:cms.publish')->name('services.publish');
    Route::post('/services/{service}/archive', [AdminServiceController::class, 'archive'])->middleware('permission:cms.publish')->name('services.archive');

    Route::get('/news', [AdminNewsController::class, 'index'])->middleware('permission:cms.view')->name('news.index');
    Route::get('/news/create', [AdminNewsController::class, 'create'])->middleware('permission:cms.edit')->name('news.create');
    Route::post('/news', [AdminNewsController::class, 'store'])->middleware('permission:cms.edit')->name('news.store');

    Route::get('/faqs', [AdminFaqController::class, 'index'])->middleware('permission:cms.view')->name('faqs.index');
    Route::post('/faqs', [AdminFaqController::class, 'store'])->middleware('permission:cms.edit')->name('faqs.store');

    Route::get('/mdas', [AdminMdaController::class, 'index'])->middleware('permission:mdas.view')->name('mdas.index');
    Route::post('/mdas', [AdminMdaController::class, 'store'])->middleware('permission:mdas.manage')->name('mdas.store');
    Route::get('/sla-policies', [AdminSlaPolicyController::class, 'index'])->middleware('permission:sla.manage')->name('sla-policies.index');
    Route::post('/sla-policies', [AdminSlaPolicyController::class, 'store'])->middleware('permission:sla.manage')->name('sla-policies.store');

    Route::get('/users', [AdminUserController::class, 'index'])->middleware('permission:users.manage')->name('users.index');
    Route::post('/users', [AdminUserController::class, 'store'])->middleware('permission:users.manage')->name('users.store');
    Route::post('/users/{user}/toggle-active', [AdminUserController::class, 'toggleActive'])->middleware('permission:users.manage')->name('users.toggle-active');

    Route::get('/audit-logs', [AdminAuditLogController::class, 'index'])->middleware('permission:audit.view')->name('audit-logs.index');

    Route::get('/documents', [AdminDocumentController::class, 'index'])->name('documents.index');
    Route::get('/documents/create', [AdminDocumentController::class, 'create'])->name('documents.create');
    Route::post('/documents', [AdminDocumentController::class, 'store'])->name('documents.store');
    Route::get('/documents/{document}/edit', [AdminDocumentController::class, 'edit'])->name('documents.edit');
    Route::put('/documents/{document}', [AdminDocumentController::class, 'update'])->name('documents.update');
    Route::post('/documents/{document}/replace-file', [AdminDocumentController::class, 'replaceFile'])->name('documents.replace-file');
    Route::post('/documents/{document}/publish', [AdminDocumentController::class, 'publish'])->name('documents.publish');
    Route::post('/documents/{document}/unpublish', [AdminDocumentController::class, 'unpublish'])->name('documents.unpublish');
    Route::post('/documents/{document}/archive', [AdminDocumentController::class, 'archive'])->name('documents.archive');
    Route::post('/documents/{document}/restore', [AdminDocumentController::class, 'restore'])->name('documents.restore');
    Route::delete('/documents/{document}', [AdminDocumentController::class, 'destroy'])->name('documents.destroy');
    Route::get('/documents/{document}/preview', [AdminDocumentController::class, 'preview'])->name('documents.preview');

    Route::get('/document-categories', [AdminDocumentCategoryController::class, 'index'])->middleware('permission:document_categories.manage')->name('document-categories.index');
    Route::post('/document-categories', [AdminDocumentCategoryController::class, 'store'])->middleware('permission:document_categories.manage')->name('document-categories.store');
    Route::put('/document-categories/{documentCategory}', [AdminDocumentCategoryController::class, 'update'])->middleware('permission:document_categories.manage')->name('document-categories.update');
    Route::delete('/document-categories/{documentCategory}', [AdminDocumentCategoryController::class, 'destroy'])->middleware('permission:document_categories.manage')->name('document-categories.destroy');

    Route::get('/document-settings', [AdminDocumentSettingsController::class, 'index'])->middleware('permission:document_settings.manage')->name('document-settings.index');
    Route::put('/document-settings', [AdminDocumentSettingsController::class, 'update'])->middleware('permission:document_settings.manage')->name('document-settings.update');
});
