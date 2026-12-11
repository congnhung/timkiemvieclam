<?php

use App\Http\Controllers\admin\AccountController as AdminAccountController;
use App\Http\Controllers\admin\EmployerController;
use App\Http\Controllers\admin\JobApplyController;
use App\Http\Controllers\admin\JobController;
use App\Http\Controllers\admin\UserController;
use App\Http\Controllers\user\HomeController;
use App\Http\Controllers\user\AccountController;
use App\Http\Controllers\user\JobsController;
use App\Http\Controllers\admin\AdminController;
use App\Http\Controllers\admin\CareerController;
use App\Http\Controllers\admin\BannerController;
use App\Http\Controllers\admin\FileDownloadController;
use App\Http\Controllers\admin\NotificationController;
use App\Http\Controllers\admin\JobTypeController;
use App\Http\Controllers\admin\JobReportController;
use App\Http\Controllers\admin\HandbookAdminController;
use App\Http\Controllers\admin\AdminExportController;
use App\Http\Controllers\admin\MbtiQuestionController;
use App\Http\Controllers\user\ApiController;
use App\Http\Controllers\user\GoogleAuthController;
use App\Http\Controllers\user\CvBuilderController;
use App\Http\Controllers\user\AiAssistantController;
use App\Http\Controllers\user\ChatController;
use App\Http\Controllers\user\CompanyController;
use App\Http\Controllers\user\RecruitmentWorkflowController;
use App\Http\Controllers\SitemapController;
use App\Http\Controllers\UserReportController;
use Illuminate\Support\Facades\Route;

Route::get('/sitemap.xml', [SitemapController::class, 'index'])->name('sitemap');

Route::post('/submit-support-report', [UserReportController::class, 'store'])->name('user.report.store');
Route::post('/ai-chat', [AiAssistantController::class, 'chat'])->name('ai.chat');
Route::get('/ai-chat/poll', [AiAssistantController::class, 'poll'])->name('ai.poll');
Route::get('/ai-chat/history', [AiAssistantController::class, 'history'])->name('ai.history');


Route::get('/notifications/{id}/mark-as-read', [NotificationController::class, 'markAsRead'])->name('admin.notifications.markAsRead');
Route::get('/api/proxy/provinces', [ApiController::class, 'getProvinces']);
Route::get('/api/proxy/districts/{provinceId}', [ApiController::class, 'getDistricts']);
Route::get('/api/proxy/wards/{districtId}', [ApiController::class, 'getWards']);

Route::get('/auth/google', [GoogleAuthController::class, 'redirect'])->name('google-auth');
Route::get('/auth/google/call-back', [GoogleAuthController::class, 'callbackGoogle']);
Route::get('/auth/google/choose-role', [GoogleAuthController::class, 'chooseRole'])->name('google.chooseRole');
Route::post('/auth/google/choose-role', [GoogleAuthController::class, 'submitRole'])->name('google.submitRole');

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/jobs', [JobsController::class, 'index'])->name('jobs');
Route::get('/jobs/detail/{id}', [JobsController::class, 'detail'])->name('jobDetail');
Route::post('/jobs/detail/{id}/analyze-ai', [JobsController::class, 'analyzeAiMatch'])->name('job.analyzeAiMatch');
Route::get('/jobs/detail-employer/{id}', [JobsController::class, 'detail_employer'])->name('JobDetail_employer');
Route::get('/companies', [CompanyController::class, 'index'])->name('companies');
Route::get('/company/{id}', [CompanyController::class, 'detail'])->name('company.detail');
Route::get('/cam-nang-nghe-nghiep', [HomeController::class, 'careerHandbook'])->name('career.handbook');
Route::get('/cam-nang-nghe-nghiep/{slug}', [HomeController::class, 'careerHandbookDetail'])->name('career.handbook.detail');
Route::get('/cong-cu/tinh-luong-gross-net', [RecruitmentWorkflowController::class, 'salaryCalculator'])->name('tools.salary');
Route::get('/cong-cu/trac-nghiem-mbti', [RecruitmentWorkflowController::class, 'mbtiTest'])->name('tools.mbti');
Route::post('/cong-cu/trac-nghiem-mbti', [RecruitmentWorkflowController::class, 'mbtiSubmit'])->name('tools.mbtiSubmit');
Route::get('/cong-cu/tinh-bao-hiem', [RecruitmentWorkflowController::class, 'insuranceCalculator'])->name('tools.insurance');
Route::get('/hr-nexus', [RecruitmentWorkflowController::class, 'hrNexus'])->name('hr.nexus');
Route::post('/company/{id}/follow', [RecruitmentWorkflowController::class, 'toggleFollowCompany'])->name('company.follow');
Route::post('/apply-job', [JobsController::class, 'applyJob'])->name('applyJob');
Route::post('/save-job', [JobsController::class, 'saveJob'])->name('saveJob');
Route::post('/report-job', [JobReportController::class, 'submitReport'])->name('job.report');
Route::get('/download-cv/{cvPath}', [JobsController::class, 'downloadCv'])->name('download-cv');
Route::get('/view-cv/{cvPath}', [JobsController::class, 'viewCv'])->name('view-cv');
Route::get('/cv-templates', [CvBuilderController::class, 'templates'])->name('cv.templates');
Route::get('/cv-builder', [CvBuilderController::class, 'index'])->name('cv.builder');
Route::get('/cv-preview/{id}', [CvBuilderController::class, 'preview'])->name('cv.preview');
Route::get('/cv-print/{id}', [CvBuilderController::class, 'printPdf'])->name('cv.print');
Route::post('/cv/upload-avatar', [CvBuilderController::class, 'uploadAvatar'])->name('cv.uploadAvatar');
Route::post('/cv/ai-review', [CvBuilderController::class, 'aiReview'])->name('cv.aiReview');
Route::post('/cv/ai-generate', [CvBuilderController::class, 'aiGenerate'])->name('cv.aiGenerate');
Route::get('/forgot-password', [AccountController::class, 'forgotPassword'])->name('account.forgotPassword');
Route::post('/process-forgot-password', [AccountController::class, 'processForgotPassword'])->name('account.processForgotPassword');
Route::get('/reset-password/{token}', [AccountController::class, 'resetPassword'])->name('account.resetPassword');
Route::post('/process-reset-password', [AccountController::class, 'processResetPassword'])->name('account.processResetPassword');


// User & Employer Route
Route::group(['prefix' => 'account'], function () {
  // Guest Route
  Route::group(['middleware' => 'guest'], function () {
    Route::get('/register', [AccountController::class, 'registration'])->name('account.registration');
    Route::get('/employer-register', [AccountController::class, 'employerRegistration'])->name('account.employer.registration');
    Route::post('/process-register', [AccountController::class, 'processRegistration'])->name('account.processRegistration');
    Route::get('/login', [AccountController::class, 'login'])->name('account.login');
    Route::post('/authenticate', [AccountController::class, 'authenticate'])->name('account.authenticate');
  });

  // Authenticated Routes (Chung cho Ứng viên & Nhà tuyển dụng)
  Route::group(['middleware' => 'auth'], function () {
    Route::get('/profile', [AccountController::class, 'profile'])->name('account.profile');
    Route::get('/notification', [AccountController::class, 'notification'])->name('account.notification');
    Route::post('/notifications/mark-all-read', [RecruitmentWorkflowController::class, 'markAllNotificationsRead'])->name('account.notifications.markAllRead');
    Route::delete('/notifications/clear-all', [RecruitmentWorkflowController::class, 'clearAllNotifications'])->name('account.notifications.clearAll');
    Route::put('/update-profile', [AccountController::class, 'updateProfile'])->name('account.updateProfile');
    Route::get('/logout', [AccountController::class, 'logout'])->name('account.logout');
    Route::post('/update-profile-pic', [AccountController::class, 'updateProfilePicture'])->name('account.updateProfilePicture');
    Route::post('/toggle-open-to-work', [RecruitmentWorkflowController::class, 'toggleOpenToWork'])->name('account.toggleOpenToWork');
    Route::get('/profile-views', [RecruitmentWorkflowController::class, 'profileViews'])->name('account.profileViews');
    Route::get('/followed-companies', [RecruitmentWorkflowController::class, 'followedCompanies'])->name('account.followedCompanies');
    Route::get('/job-invitations', [RecruitmentWorkflowController::class, 'candidateInvitations'])->name('account.jobInvitations');
    Route::post('/interviews/{applicationId}/respond', [RecruitmentWorkflowController::class, 'respondInterview'])->name('account.interviews.respond');
    Route::post('/offers/{applicationId}/respond', [RecruitmentWorkflowController::class, 'respondOffer'])->name('account.offers.respond');
    Route::get('/my-job-application', [AccountController::class, 'myJobApplication'])->name('account.myJobApplication');

    Route::post('/remove-job-application', [AccountController::class, 'removeJobs'])->name('account.removeJobs');
    Route::get('/saved-job', [AccountController::class, 'savedJobs'])->name('account.savedJobs');
    Route::post('/remove-saved-job', [AccountController::class, 'removeSavedJob'])->name('account.removeSavedJob');
    Route::post('/update-password', [AccountController::class, 'updatePassword'])->name('account.updatePassword');

    Route::post('/cv/save', [CvBuilderController::class, 'save'])->name('cv.save');
    Route::get('/my-cvs', [CvBuilderController::class, 'myResumes'])->name('cv.myResumes');
    Route::post('/cv/duplicate/{id}', [CvBuilderController::class, 'duplicate'])->name('cv.duplicate');
    Route::delete('/cv/delete/{id}', [CvBuilderController::class, 'delete'])->name('cv.delete');
    Route::delete('/notifications/{id}', [JobsController::class, 'destroy'])->name('notifications.destroy');
    Route::delete('/system-notifications/{id}', [RecruitmentWorkflowController::class, 'destroySystemNotification'])->name('notifications.destroySystem');

    // Realtime Chat routes
    Route::get('/messages', [ChatController::class, 'index'])->name('account.messages');
    Route::post('/chat/init', [ChatController::class, 'initConversation'])->name('chat.init');
    Route::get('/chat/messages/{conversationId}', [ChatController::class, 'getMessages'])->name('chat.messages');
    Route::post('/chat/send/{conversationId}', [ChatController::class, 'sendMessage'])->name('chat.send');
    Route::get('/chat/unread-count', [ChatController::class, 'unreadCount'])->name('chat.unreadCount');
    Route::post('/chat/conversation/delete/{conversationId}', [ChatController::class, 'deleteConversation'])->name('chat.deleteConversation');
    Route::post('/chat/message/delete/{messageId}', [ChatController::class, 'deleteMessage'])->name('chat.deleteMessage');

    // Employer-only Routes (Siết phân quyền bằng Middleware `check.employer`)
    Route::group(['middleware' => 'check.employer'], function () {
      Route::get('/notification-employer', [AccountController::class, 'notificationEmployer'])->name('account.notificationEmployer');
      Route::put('/update-profile-company', [AccountController::class, 'updateProfileCompany'])->name('account.updateProfileCompany');
      Route::get('/create-job', [AccountController::class, 'createJob'])->name('account.createJob');
      Route::post('/save-job', [AccountController::class, 'saveJob'])->name('account.saveJob');
      Route::post('/generate-ai-jd', [AccountController::class, 'generateAiJd'])->name('account.generateAiJd');
      Route::get('/my-job', [AccountController::class, 'myJobs'])->name('account.myJobs');
      Route::get('/my-job/edit/{jobId}', [AccountController::class, 'editJob'])->name('account.editJob');
      Route::post('/update-job/{jobId}', [AccountController::class, 'updateJob'])->name('account.updateJob');
      Route::post('/delete-job', [AccountController::class, 'deleteJob'])->name('account.deleteJob');
      Route::post('/my-job/extend/{id}', [RecruitmentWorkflowController::class, 'extendJob'])->name('account.extendJob');
      Route::post('/my-job/push-top/{id}', [\App\Http\Controllers\user\EmployerBillingController::class, 'pushJobTop'])->name('account.pushJobTop');
      Route::post('/my-job/toggle-status/{id}', [RecruitmentWorkflowController::class, 'toggleJobStatus'])->name('account.toggleJobStatus');
      Route::get('/billing', [\App\Http\Controllers\user\EmployerBillingController::class, 'index'])->name('employer.billing');
      Route::post('/billing/order', [\App\Http\Controllers\user\EmployerBillingController::class, 'createOrder'])->name('employer.billing.order');
      Route::post('/billing/order/{id}/cancel', [\App\Http\Controllers\user\EmployerBillingController::class, 'cancelOrder'])->name('employer.billing.cancel');
      Route::get('/find-candidates', [RecruitmentWorkflowController::class, 'findCandidates'])->name('employer.findCandidates');
      Route::post('/invite-candidate', [RecruitmentWorkflowController::class, 'inviteCandidate'])->name('employer.inviteCandidate');
      Route::get('/invited-candidates', [RecruitmentWorkflowController::class, 'invitedCandidates'])->name('employer.invitedCandidates');
      Route::delete('/invited-candidates/{id}', [RecruitmentWorkflowController::class, 'revokeInvitation'])->name('employer.revokeInvitation');
      Route::get('/employer-dashboard', [RecruitmentWorkflowController::class, 'employerDashboard'])->name('employer.dashboard');
      Route::get('/employer-candidates', [RecruitmentWorkflowController::class, 'employerCandidates'])->name('employer.candidates');
      Route::post('/employer-candidates/{id}/hr-note', [RecruitmentWorkflowController::class, 'saveApplicationHrNote'])->name('employer.saveHrNote');
      Route::post('/employer-candidates/{id}/rescore-ai', [RecruitmentWorkflowController::class, 'rescoreApplicationAi'])->name('employer.rescoreAi');
      Route::get('/interviews', [RecruitmentWorkflowController::class, 'employerInterviews'])->name('employer.interviews');
      Route::get('/employer-candidates/export', [RecruitmentWorkflowController::class, 'exportAllCandidatesCsv'])->name('employer.exportAllCandidates');
      Route::get('/export-applications/{id}', [JobsController::class, 'exportApplicationsCsv'])->name('employer.exportApplications');
      Route::post('/process-application/{id}', [JobsController::class, 'processApplication'])->name('process.application');
      Route::delete('/notifications_employer/{id}', [JobsController::class, 'delete_notification_Employer'])->name('notifications.destroyEmployer');
    });
  });
});

// Route admin (Siết phân quyền chặt bằng Middleware `check.admin`)
Route::group(['prefix' => 'admin'], function () {
  Route::group(['middleware' => ['auth', 'check.admin']], function () {
    Route::controller(CareerController::class)->group(function () {
      Route::get("career", "index")->name('admin.career');
      Route::post("create-career",  "postCreateCareer")->name('admin.create.career');
      Route::post("edit-career/{id}",  "postEditCareer")->name('admin.postEditCareer.career');
      Route::delete("delete-career/{id}", "deleteCareer")->name('admin.deleteCareer.career');
      Route::get("edit-career/{id}", "getEditCareer")->name('admin.getEditCareer.career');
    });
    Route::controller(BannerController::class)->group(function () {
      Route::get("banner", "index")->name('admin.banner.index');
      Route::post("create-banner", "postCreateBanner")->name('admin.banner.create');
      Route::get("edit-banner/{id}", "getEditBanner")->name('admin.banner.edit');
      Route::post("edit-banner/{id}", "postEditBanner")->name('admin.banner.update');
      Route::delete("delete-banner/{id}", "deleteBanner")->name('admin.banner.delete');
    });
    Route::controller(JobController::class)->group(function () {
      Route::get("job", "index")->name('admin.job');
      Route::get("edit-job/{id}", "editJob")->name('admin.edit.job');
      Route::post("update-job/{id}", "updateJob")->name('admin.update.job');
    });
    
    Route::controller(UserController::class)->group(function () {
      Route::get("user", "getUser")->name('admin.user');
      Route::post("create-user", "storeUser")->name('admin.store.user');
      Route::get("edit-user/{id}", "editUser")->name('admin.edit.user');
      Route::post('update-user/{id}', 'updateUser')->name('admin.update.user');
      Route::post('toggle-user/{id}', 'toggleStatus')->name('admin.toggle.user');
      Route::delete('delete-user/{id}', 'deleteUser')->name('admin.delete.user');
    });
    Route::controller(EmployerController::class)->group(function () {
      Route::get("employer", 'getEmployer')->name('admin.employer');
      Route::post("create-employer", 'storeEmployer')->name('admin.store.employer');
      Route::get('edit-employer/{id}', 'editEmployer')->name('admin.edit.employer');
      Route::post('update-employer/{id}', 'updateEmployer')->name('admin.update.employer');
      Route::post('approve-employer/{id}', 'approveEmployer')->name('admin.approve.employer');
      Route::delete('delete-employer/{id}', 'deleteEmployer')->name('admin.delete.employer');
    });
    Route::controller(\App\Http\Controllers\admin\AdminOrderController::class)->group(function () {
      Route::get('orders', 'index')->name('admin.orders.index');
      Route::get('orders/export-revenue', 'exportRevenue')->name('admin.orders.exportRevenue');
      Route::post('orders/{id}/approve', 'approve')->name('admin.orders.approve');
      Route::post('orders/{id}/reject', 'reject')->name('admin.orders.reject');
    });
    Route::controller(JobApplyController::class)->group(function () {
      Route::get('apply-job', 'index')->name('admin.apply.job');
      Route::delete('delete-apply-job/{id}', 'deleteApllyJob')->name('admin.delete.applyjob');
    });
    Route::controller(JobTypeController::class)->group(function () {
      Route::get('job-type', 'index')->name('admin.jobType');
      Route::post('create-job-type', 'store')->name('admin.jobType.store');
      Route::get('edit-job-type/{id}', 'edit')->name('admin.jobType.edit');
      Route::post('edit-job-type/{id}', 'update')->name('admin.jobType.update');
      Route::delete('delete-job-type/{id}', 'destroy')->name('admin.jobType.destroy');
    });
    Route::controller(JobReportController::class)->group(function () {
      Route::get('reports', 'index')->name('admin.reports');
      Route::post('reports/{id}/lock-job', 'lockJob')->name('admin.reports.lockJob');
      Route::post('reports/{id}/lock-employer', 'lockEmployer')->name('admin.reports.lockEmployer');
      Route::post('reports/{id}/resolve', 'resolve')->name('admin.reports.resolve');
      Route::delete('reports/{id}', 'destroy')->name('admin.reports.destroy');
    });
    Route::controller(UserReportController::class)->group(function () {
      Route::get('user-reports', 'adminIndex')->name('admin.userReports');
      Route::get('user-reports/{id}', 'adminShow')->name('admin.userReports.show');
      Route::post('user-reports/{id}/status', 'adminUpdateStatus')->name('admin.userReports.status');
      Route::delete('user-reports/{id}', 'adminDestroy')->name('admin.userReports.destroy');
    });
    Route::controller(MbtiQuestionController::class)->group(function () {
      Route::get('mbti-questions', 'index')->name('admin.mbtiQuestions.index');
      Route::get('mbti-questions/create', 'create')->name('admin.mbtiQuestions.create');
      Route::post('mbti-questions', 'store')->name('admin.mbtiQuestions.store');
      Route::get('mbti-questions/{id}/edit', 'edit')->name('admin.mbtiQuestions.edit');
      Route::post('mbti-questions/{id}', 'update')->name('admin.mbtiQuestions.update');
      Route::post('mbti-questions/{id}/toggle-status', 'toggleStatus')->name('admin.mbtiQuestions.toggleStatus');
      Route::delete('mbti-questions/{id}', 'destroy')->name('admin.mbtiQuestions.destroy');
    });
    Route::controller(HandbookAdminController::class)->group(function () {
      Route::get('handbook', 'index')->name('admin.handbook.index');
      Route::get('handbook/create', 'create')->name('admin.handbook.create');
      Route::post('handbook', 'store')->name('admin.handbook.store');
      Route::get('handbook/{slug}/edit', 'edit')->name('admin.handbook.edit');
      Route::post('handbook/{slug}', 'update')->name('admin.handbook.update');
      Route::delete('handbook/{slug}', 'destroy')->name('admin.handbook.destroy');
    });
    Route::controller(AdminExportController::class)->group(function () {
      Route::post('job/{id}/toggle-featured', 'toggleFeaturedJob')->name('admin.job.toggleFeatured');
      Route::get('export/jobs', 'exportJobs')->name('admin.export.jobs');
      Route::get('export/employers', 'exportEmployers')->name('admin.export.employers');
      Route::get('export/users', 'exportUsers')->name('admin.export.users');
      Route::get('export/applications', 'exportApplications')->name('admin.export.applications');
    });
    Route::controller(AdminAccountController::class)->group(function () {
      Route::get('profile', 'profile')->name('admin.profile');
      Route::put('profile/update', 'updateProfile')->name('admin.updateProfile');
      Route::post('profile', 'updateImageProfile')->name('admin.updateImageProfile');
      Route::post('change-password', 'changePassword')->name('admin.changePassword');
    });
    // Tự động chuyển hướng URL cũ (/admin/support-chat, /admin/cv) về admin.home để không bị lỗi 404 khi refresh tab cũ
    Route::any('support-chat/{any?}', function () {
      return redirect()->route('admin.home');
    })->where('any', '.*');
    Route::any('cv/{any?}', function () {
      return redirect()->route('admin.home');
    })->where('any', '.*');

    Route::get("home", [AdminController::class, "index"])->name('admin.home');
    Route::get("dashboard/trend", [AdminController::class, "trendData"])->name('admin.dashboard.trend');
    Route::get("quick-search", [AdminController::class, "quickSearch"])->name('admin.quickSearch');
    Route::post("quick-approve-job/{id}", [AdminController::class, "quickApproveJob"])->name('admin.quickApproveJob');
    Route::post("quick-lock-job/{id}", [AdminController::class, "quickLockJob"])->name('admin.quickLockJob');
    Route::any('ai-talent-match/{any?}', function () {
      return redirect()->route('admin.home');
    })->where('any', '.*');
    Route::delete("notifications/clear-all", [NotificationController::class, "clearAll"])->name('admin.notifications.clearAll');
    Route::get('/download/{filename}', [FileDownloadController::class, 'download'])->name('download');
  });
});