<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Module1Controller;
use App\Http\Controllers\InquiryProgressController;
use App\Http\Controllers\AssignInquiryController;
use App\Http\Controllers\AgencyInquiryHistoryController;

// Public Routes
Route::get('/', function () {
    return redirect()->route('login');
})->name('home');


// Authentication Routes
Route::get('/login', [Module1Controller::class, 'showLogin'])->name('login');
Route::post('/login', [Module1Controller::class, 'login'])->name('login.submit');
Route::post('/logout', [Module1Controller::class, 'logout'])->name('logout');

// Password Reset Routes
Route::get('password/reset', [Module1Controller::class, 'showForgotPasswordForm'])->name('password.request');
Route::post('password/email', [Module1Controller::class, 'sendResetLinkEmail'])->name('password.email');
Route::get('password/reset/{token}', [Module1Controller::class, 'showResetForm'])->name('password.reset');
Route::post('password/reset', [Module1Controller::class, 'resetPassword'])->name('password.update');

// Registration Routes
Route::get('/register/user', [Module1Controller::class, 'showUserRegistration'])->name('register.user.form');
Route::post('/register/user', [Module1Controller::class, 'registerUser'])->name('register.user.submit');

Route::get('/register/admin', [Module1Controller::class, 'showAdminRegistration'])->name('register.admin.form');
Route::post('/register/admin', [Module1Controller::class, 'registerAdmin'])->name('register.admin.submit');

Route::get('/register/agency', [Module1Controller::class, 'showAgencyRegistration'])->name('register.agency.form');
Route::post('/register/agency', [Module1Controller::class, 'registerAgency'])->name('register.agency.submit');

// Email Verification Routes
Route::middleware('auth')->group(function () {
    // Updated to use the verifyUserEmail view which should be located in resources/views/verifyUserEmail.blade.php
    Route::get('/email/verify', function () {
        return view('verifyUserEmail');
    })->name('verification.notice');

    Route::get('/email/verify/{id}/{hash}', function (\Illuminate\Foundation\Auth\EmailVerificationRequest $request) {
        $request->fulfill();
        return redirect()->route('home');
    })->middleware(['signed', 'throttle:6,1'])->name('verification.verify');

    Route::post('/email/resend', function (\Illuminate\Http\Request $request) {
        $request->user()->sendEmailVerificationNotification();
        return back()->with('resent', true);
    })->middleware(['throttle:6,1'])->name('verification.resend');

    Route::get('/email/verify-token', [Module1Controller::class, 'verifyToken'])->name('verification.verify.token');
    Route::get('/verify-user-email', [Module1Controller::class, 'showVerifyUserEmail'])->name('verify.user.email'); // Added missing route
    Route::post('/notify-user', [Module1Controller::class, 'notifyUser'])->name('notify.user');
});

// User Routes
Route::middleware(['auth:web', \App\Http\Middleware\CheckUser::class])->group(function () {
    Route::get('/dashboard', [InquiryProgressController::class, 'displayDashboard'])->name('userDashboard');
    Route::get('/user/profile', [Module1Controller::class, 'userProfile'])->name('userProfile');

    Route::post('/user/profile/update', [Module1Controller::class, 'updateUserProfile'])->name('update.user.profile');
    Route::get('/user/profile/delete', [Module1Controller::class, 'deleteUserProfile'])->name('delete.user.profile');

    Route::get('/userInquiryLog', [InquiryProgressController::class, 'displayInquiryStatus'])->name('userInquiryLog');
    Route::get('/userInquiryChangesLog', [InquiryProgressController::class, 'displayInquiryChangesLog'])->name('userInquiryChangesLog');
    Route::get('/userNotification', [InquiryProgressController::class, 'displayUserNotification'])->name('userNotification');
    Route::get('/user/inquiries/{inquiryID}',[AssignInquiryController::class,'getInquirystatus'])->name('userinquiry.status');

    //M3
    Route::get('/user/inquiries', [AssignInquiryController::class, 'userInquiryList'])->name('user.inquiry.list');
    Route::get('/user/inquiries/{inquiryID}',[AssignInquiryController::class,'getInquirystatus'])->name('userinquiry.status');



});


// Administrator Routes
Route::middleware(['auth:admin', \App\Http\Middleware\CheckAdmin::class])->group(function () {
    Route::get('/admin/dashboard', [Module1Controller::class, 'adminDashboard'])->name('adminDashboard');
    Route::get('/admin/profile', [Module1Controller::class, 'adminProfile'])->name('adminProfile');



    Route::post('/admin/profile/update', [Module1Controller::class, 'updateAdminProfile'])->name('update.admin.profile');
    Route::get('/admin/profile/delete', [Module1Controller::class, 'deleteAdminProfile'])->name('delete.admin.profile');

    Route::get('/admin/manageadminprofile', [Module1Controller::class, 'manageAdminProfile'])->name('manageAdminProfile');
    Route::get('/admin/manageagencyprofile', [Module1Controller::class, 'manageAgencyProfile'])->name('manageAgencyProfile');

    Route::post('/admin/edit/{id}', [Module1Controller::class, 'updateAdmin'])->name('update.admin');
    Route::delete('/admin/delete/{id}', [Module1Controller::class, 'deleteAdmin'])->name('delete.admin');
    Route::get('/admin/notify/{id}', [Module1Controller::class, 'notifyAdmin'])->name('notify.admin');

    Route::post('/admin/agency/edit/{id}', [Module1Controller::class, 'updateAgency'])->name('update.agency');
    Route::delete('/admin/agency/delete/{id}', [Module1Controller::class, 'deleteAgency'])->name('delete.agency');
    Route::get('/admin/agency/notify/{id}', [Module1Controller::class, 'notifyAgency'])->name('notify.agency');

    Route::get('/adminProgressTracking', [InquiryProgressController::class, 'displayProgress'])->name('adminProgressTracking');
    Route::get('/adminPerformanceShow', [InquiryProgressController::class, 'displayPerformance'])->name('adminPerformanceShow');

    Route::get('/admin/performance/export/excel', [InquiryProgressController::class, 'exportExcel'])->name('admin.exportExcel');
    Route::get('/admin/performance/export/pdf', [InquiryProgressController::class, 'exportPDF'])->name('admin.exportPDF');

    //M3
    Route::get('/inquirylists',[AssignInquiryController::class,'List'])->name('inquirylists');
    Route::get('/inquirylists/{id}',[AssignInquiryController::class,'Review'])->name('inquirylists.review');
    Route::post('/assign-inquiry', [AssignInquiryController::class, 'assignInquiry'])->name('inquiry.assign');
    Route::get('/inquirylists/comment/{inquiryID}', [AssignInquiryController::class, 'viewComment'])->name('inquirylists.comment');

    Route::get('admin/notifications', [AssignInquiryController::class, 'getNotifications'])->name('admin.notifications');
    Route::get('admin/notifications/count', [AssignInquiryController::class, 'getNotificationCount'])->name('admin.notifications.count');
    Route::post('admin/notifications/clear', [AssignInquiryController::class, 'clearNotifications'])->name('admin.notifications.clear');

    Route::get('/admin/report', [AssignInquiryController::class, 'showReportView'])->name('admin.report');
    Route::post('/admin/generate-report', [AssignInquiryController::class, 'generateReport'])->name('admin.generateReport');
    Route::post('/admin/download-pdf', [AssignInquiryController::class, 'downloadPDF'])->name('admin.downloadPDF');
    Route::post('/admin/download-excel', [AssignInquiryController::class, 'downloadExcel'])->name('admin.downloadExcel');

    
});

//
    
// Agency Routes
Route::middleware(['auth:agency', \App\Http\Middleware\CheckAgency::class])->group(function () {
    Route::get('/agency/dashboard', [Module1Controller::class, 'agencyDashboard'])->name('agencyDashboard');
    Route::get('/agency/profile', [Module1Controller::class, 'agencyProfile'])->name('agencyProfile');

    Route::post('/agency/profile/update', [Module1Controller::class, 'updateAgencyProfile'])->name('update.agency.profile');
    Route::get('/agency/profile/delete', [Module1Controller::class, 'deleteAgencyProfile'])->name('delete.agency.profile');

    Route::get('/agencyViewInquiry', [InquiryProgressController::class, 'displayAgencyInquiry'])->name('agencyViewInquiry');

    Route::patch('/inquiries/{inquiry}/start-investigation', [InquiryProgressController::class, 'startInvestigation'])->name('startInvestigation');
    Route::patch('/inquiries/{inquiry}/update-status', [InquiryProgressController::class, 'updateStatus'])->name('updateStatus');
    Route::post('/inquiries/{inquiry}/progress-note', [InquiryProgressController::class, 'addProgressNote'])->name('addProgressNote');

    //M3
    Route::get('/agency/assignedInquiries/{agencyID}', [AssignInquiryController::class, 'assignedList'])->name('assigned.inquiry');
    Route::get('/agency/assignedInquiry/{assignmentID}', [AssignInquiryController::class, 'inquiryDetails'])->name('assignedInquiry.details');
    Route::post('/api/inquiry/{assignmentID}/accept', [AssignInquiryController::class, 'accept'])->name('inquiry.accept');
    Route::post('/api/inquiry/{assignmentID}/reject', [AssignInquiryController::class, 'reject'])->name('inquiry.reject');

Route::get('/admin/report', [AssignInquiryController::class, 'showReportView'])->name('admin.report');
Route::post('/admin/generate-report', [AssignInquiryController::class, 'generateReport'])->name('admin.generateReport');
Route::post('/admin/download-pdf', [AssignInquiryController::class, 'downloadPDF'])->name('admin.downloadPDF');
Route::post('/admin/download-excel', [AssignInquiryController::class, 'downloadExcel'])->name('admin.downloadExcel');



//agency route
Route::get('/agency/assignedInquiries/{agencyID}', [AssignInquiryController::class, 'assignedList'])->name('assigned.inquiry');
Route::get('/agency/assignedInquiry/{assignmentID}', [AssignInquiryController::class, 'inquiryDetails'])->name('assignedInquiry.details');
Route::post('/api/inquiry/{assignmentID}/accept', [AssignInquiryController::class, 'accept'])->name('inquiry.accept');
Route::post('/api/inquiry/{assignmentID}/reject', [AssignInquiryController::class, 'reject'])->name('inquiry.reject');

//user
Route::get('/user/inquiries/{inquiryID}',[AssignInquiryController::class,'getInquirystatus']);



// --- Notifications routes ---
Route::get('/notifications', function () {
    return view('notifications.index');
})->name('notifications.index');
Route::get('/user/notifications', function () {
    return redirect()->route('notifications.index');
})->name('userNotification');

// --- Submission routes ---
use Illuminate\Http\Request;
use App\Models\Submission;

// User Inquiry Submit (Step 1)
Route::get('/submissions/userInquirySubmit', [SubmissionController::class, 'userInquirySubmit'])->name('submissions.userInquirySubmit');

// Store new submission (Step 1)
Route::post('/submissions', [SubmissionController::class, 'storeUserInquirySubmit'])->name('submissions.store');

// User Inquiry History
Route::get('/userInquiryHistory', [SubmissionController::class, 'userInquiryHistory'])->name('submissions.userInquiryHistory');

// Store additional details (Step 2)
Route::post('/submissions/{submission}/userInquirySubmit2', [SubmissionController::class, 'storeUserInquirySubmit2'])->name('submissions.store-userInquirySubmit2');

// Update submission (Step 1)
Route::put('/submissions/{submission}', [SubmissionController::class, 'updateUserInquirySubmit'])->name('submissions.update');

// User Inquiry Submit (Step 2)
Route::get('/submissions/{submission}/userInquirySubmit2', [SubmissionController::class, 'userInquirySubmit2'])->name('submissions.userInquirySubmit2');

// Update submission (Step 2)
Route::put('/submissions/{submission}/userInquirySubmit2', [SubmissionController::class, 'updateUserInquirySubmit2'])->name('submissions.update-userInquirySubmit2');

// Reports index
Route::get('/reports', function () {
    return view('reports.index');
})->name('reports.index');

// Submissions index
Route::get('/submissions', [SubmissionController::class, 'index'])->name('submissions.index');

// View submission
Route::get('/submissions/{submission}/view', [SubmissionController::class, 'view'])->name('submissions.view');

// Delete submission (Draft only)
Route::delete('/submissions/{submission}', [SubmissionController::class, 'destroy'])->name('submissions.destroy');

// Delete draft via POST
Route::post('/submission/delete-draft', [SubmissionController::class, 'deleteDraft'])->name('submission.deleteDraft');

// Public view
Route::get('/public-view', function () {
    return view('submissions.userPublicInquiryView');
})->name('public.view');

// Submissions public view
Route::get('/submissions/public', [SubmissionController::class, 'publicView'])->name('submissions.publicView');
// --- Admin Inquiry History page ---
Route::get('/admin/inquiry-history', [App\Http\Controllers\SubmissionController::class, 'inquiryHistory'])->name('admin.inquiry-history');
Route::post('/admin/inquiry-history/submit', [App\Http\Controllers\SubmissionController::class, 'submitInquiryHistory'])->name('admin.inquiry-history.submit');
Route::get('/admin/manage-agency-profile', [App\Http\Controllers\SubmissionController::class, 'manageAgencyProfile'])->name('manageAgencyProfile');
Route::get('/admin/progress-tracking', [App\Http\Controllers\SubmissionController::class, 'progressTracking'])->name('adminProgressTracking');
Route::get('/admin/performance', [App\Http\Controllers\SubmissionController::class, 'performanceShow'])->name('adminPerformanceShow');
Route::get('/admin/submission/{id}', [App\Http\Controllers\SubmissionController::class, 'viewSubmission'])->name('admin.viewSubmission');
Route::post('/logout', function(Request $request) {
    Auth::logout();
    $request->session()->invalidate();
    $request->session()->regenerateToken();
    return redirect('/login');
})->name('logout');
Route::get('/admin/inquiry-history/view/{id}', [App\Http\Controllers\SubmissionController::class, 'view'])->name('adminView');
Route::get('/admin/submission-history', [App\Http\Controllers\SubmissionController::class, 'submissionHistory'])->name('admin.submission-history');
Route::post('/admin/submissions/{submission}/validate', [SubmissionController::class, 'validateSubmission'])->name('admin.submissions.validate');

Route::get('/reports', function () {
    return view('reports.index');
})->name('reports.index');

Route::get('/submissions', [SubmissionController::class, 'index'])->name('submissions.index');

Route::get('/submissions/{submission}/view', function ($submission) {
    $submissionData = \App\Models\Submission::findOrFail($submission);
    return view('submissions.view', ['submission' => $submissionData]);
})->name('submissions.view');


Route::post('/submission/delete-draft', [SubmissionController::class, 'deleteDraft'])->name('submission.deleteDraft');

Route::get('/public-view', function () {
    return view('submissions.userPublicInquiryView');
})->name('public.view');

Route::get('/submissions/public', [SubmissionController::class, 'publicView'])->name('submissions.publicView');
// --- Admin Inquiry History page ---
Route::get('/admin/inquiry-history', [App\Http\Controllers\SubmissionController::class, 'inquiryHistory'])->name('admin.inquiry-history');
Route::post('/admin/inquiry-history/submit', [App\Http\Controllers\SubmissionController::class, 'submitInquiryHistory'])->name('admin.inquiry-history.submit');
//Route::get('/admin/profile', [App\Http\Controllers\SubmissionController::class, 'profile'])->name('adminProfile');
//Route::get('/admin/manage-admin-profile', [App\Http\Controllers\SubmissionController::class, 'manageAdminProfile'])->name('manageAdminProfile');
Route::get('/admin/manage-agency-profile', [App\Http\Controllers\SubmissionController::class, 'manageAgencyProfile'])->name('manageAgencyProfile');
Route::get('/admin/progress-tracking', [App\Http\Controllers\SubmissionController::class, 'progressTracking'])->name('adminProgressTracking');
Route::get('/admin/performance', [App\Http\Controllers\SubmissionController::class, 'performanceShow'])->name('adminPerformanceShow');
Route::get('/admin/submission/{id}', [App\Http\Controllers\SubmissionController::class, 'viewSubmission'])->name('admin.viewSubmission');
Route::post('/logout', function(Request $request) {
    Auth::logout();
    $request->session()->invalidate();
    $request->session()->regenerateToken();
    return redirect('/login');
})->name('logout');
Route::get('/admin/inquiry-history/view/{id}', [App\Http\Controllers\SubmissionController::class, 'view'])->name('adminView');
Route::get('/admin/submission-history', [App\Http\Controllers\SubmissionController::class, 'submissionHistory'])->name('admin.submission-history');
Route::post('/admin/submissions/{submission}/validate', [SubmissionController::class, 'validateSubmission'])->name('admin.submissions.validate');
Route::get('/admin/inquiry-history', [\App\Http\Controllers\SubmissionController::class, 'inquiryHistory'])->name('submissions.adminViewInquiry');
Route::get('/admin/submission-history', [\App\Http\Controllers\SubmissionController::class, 'submissionHistory'])->name('submissions.adminSubmissionHistory');
Route::post('/admin/submissions/{id}/discard', [App\Http\Controllers\SubmissionController::class, 'discardSubmission'])->name('admin.submissions.discard');

// --- Additions for admin statistics and performance show ---
Route::get('/admin/submissions/statistics', [SubmissionController::class, 'adminStatistics'])->name('submissions.adminStatistics');
Route::get('/admin/performance-show', [SubmissionController::class, 'performanceShow'])->name('ManageInquiryProgressTracking.adminPerformanceShow');

Route::resource('agency-inquiry-history', AgencyInquiryHistoryController::class);

use App\Http\Controllers\SubmissionController;

Route::get('submissions/{submission}/agency-inquiry-history', [SubmissionController::class, 'agencyInquiryHistory'])->name('submissions.agencyInquiryHistory');
Route::post('submissions/{submission}/agency-inquiry-history', [SubmissionController::class, 'storeAgencyInquiryHistory'])->name('submissions.storeAgencyInquiryHistory');
    });
