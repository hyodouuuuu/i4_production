<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\FrontendController;
use App\Http\Controllers\AduanController;
use App\Http\Controllers\Admin\AduanController as AdminAduanController;
use App\Http\Controllers\MemberController;
use App\Http\Controllers\I4PrimeController;
use App\Http\Controllers\ReproController;
use App\Http\Controllers\SecureFileController;
use App\Http\Controllers\TestEmailController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\I4PrimeController as AdminI4PrimeController;
use App\Http\Controllers\Admin\PaperSubmissionController as AdminPaperSubmissionController;
use App\Http\Controllers\Admin\PasswordController as AdminPasswordController;
use App\Http\Controllers\Admin\SmtpSettingController;
use App\Http\Controllers\Admin\SuratDokumenController;
use App\Http\Controllers\Admin\EventController as AdminEventController;
use App\Http\Controllers\DigitalLibraryController;
use App\Http\Controllers\FrontendEventController;
use App\Http\Controllers\ForumController;
use App\Http\Controllers\Member\PaperSubmissionController;
use App\Http\Controllers\Member\PublicationConsentController;
use App\Http\Controllers\VerifyLetterController;
use App\Models\Event;
use App\Models\ForumPost;
use App\Models\News;
use App\Models\Page;
use Illuminate\Support\Facades\Route;

// Test Email Route (for development/testing only)
Route::get('/test-email', [TestEmailController::class, 'testEmailPage'])->name('test.email.page');
Route::post('/test-email', [TestEmailController::class, 'testActivationEmail'])->name('test.email.send');
Route::get('/test-email-send/{email?}', [TestEmailController::class, 'sendTestEmailDirect'])->name('test.email.direct');

// Publik Aduan Routes
Route::get('/aduan', [AduanController::class, 'create'])->name('aduan.create');
Route::post('/aduan', [AduanController::class, 'store'])->name('aduan.store');

Route::get('/sitemap.xml', function () {
    $news = News::orderByDesc('id_news')->get();
    $pages = Page::where('is_published', true)->orderBy('updated_at')->get();
    $events = Event::where('is_active', true)->orderByDesc('event_date')->get();
    $forumPosts = ForumPost::latest()->get();

    return response()
        ->view('sitemap', compact('news', 'pages', 'events', 'forumPosts'))
        ->header('Content-Type', 'application/xml; charset=UTF-8');
})->name('sitemap');

// Frontend Routes
Route::get('/', [FrontendController::class, 'index'])->name('home');
Route::get('/news', [FrontendController::class, 'news'])->name('news');
Route::get('/news/{id}/image', [FrontendController::class, 'newsImage'])->name('news.image');
Route::get('/news/{id}', [FrontendController::class, 'newsDetail'])->name('news.detail');
Route::get('/events', [FrontendEventController::class, 'index'])->name('events.index');
Route::get('/events/{event}/image', [FrontendEventController::class, 'image'])->name('events.image');
Route::get('/events/certificate', [FrontendEventController::class, 'certificateSearch'])->name('events.certificate');
Route::post('/events/certificate', [FrontendEventController::class, 'certificateFind'])->name('events.certificate.find');
Route::get('/events/certificate/download/{code}', [FrontendEventController::class, 'downloadCertificate'])->name('events.certificate.download');
Route::get('/events/verify/{code}', [FrontendEventController::class, 'verifyCertificate'])->name('events.certificate.verify');
Route::get('/events/{slug}', [FrontendEventController::class, 'show'])->name('events.show');
Route::post('/events/{event}/register', [FrontendEventController::class, 'register'])->name('events.register');
Route::get('/digital-library', [DigitalLibraryController::class, 'index'])->name('digital-library.index');
Route::get('/digital-library/{submissionCode}', [DigitalLibraryController::class, 'show'])->name('digital-library.show');
Route::middleware('auth')->get('/digital-library/{submissionCode}/download', [DigitalLibraryController::class, 'download'])
    ->name('digital-library.download');
Route::get('/forum', [ForumController::class, 'index'])->name('forum.index');
Route::get('/forum/posts/{post}/media', [ForumController::class, 'media'])->name('forum.posts.media');
Route::get('/forum/{post}', [ForumController::class, 'show'])->name('forum.show');
Route::middleware('auth')->prefix('forum')->name('forum.')->group(function () {
    Route::post('/posts', [ForumController::class, 'store'])->name('posts.store');
    Route::post('/posts/{post}/like', [ForumController::class, 'like'])->name('posts.like');
    Route::delete('/posts/{post}/like', [ForumController::class, 'unlike'])->name('posts.unlike');
    Route::delete('/posts/{post}', [ForumController::class, 'destroy'])->name('posts.destroy');
    Route::post('/posts/{post}/comments', [ForumController::class, 'comment'])->name('comments.store');
    Route::get('/posts/{post}/comments/{comment}/reply', [ForumController::class, 'reply'])->name('comments.reply');
    Route::delete('/comments/{comment}', [ForumController::class, 'destroyComment'])->name('comments.destroy');
});
Route::get('/pengurus-inti', [FrontendController::class, 'pengurusInti'])->name('pengurus.inti');
Route::get('/pengurus-kawasan', [FrontendController::class, 'pengurusKawasan'])->name('pengurus.kawasan');
Route::get('/pengurus-klaster', [FrontendController::class, 'pengurusKlaster'])->name('pengurus.klaster');
Route::get('/page/{slug}', [FrontendController::class, 'page'])->name('page.show');

// Public Verification Route
Route::get('/verify/{nomorAnggota}', [MemberController::class, 'verifyMember'])->name('verify.member');
Route::get('/verify-letter/{kode}', [VerifyLetterController::class, 'verify'])->name('verify.letter');

// Klaster Coordinator Routes (requires auth + koordinator klaster)
Route::middleware('auth')->prefix('klaster-coordinator')->name('klaster-coordinator.')->group(function () {
    Route::get('/dashboard', [\App\Http\Controllers\KlasterCoordinatorController::class, 'dashboard'])->name('dashboard');
    Route::get('/download-emails', [\App\Http\Controllers\KlasterCoordinatorController::class, 'downloadEmails'])->name('download-emails');
    
    // Change Password
    Route::get('/change-password', [\App\Http\Controllers\KlasterCoordinatorController::class, 'showChangePassword'])->name('change-password');
    Route::post('/change-password', [\App\Http\Controllers\KlasterCoordinatorController::class, 'changePassword'])->name('change-password.update');
});

// Bendahara Routes (requires auth + bendahara)
Route::middleware('auth')->prefix('bendahara')->name('bendahara.')->group(function () {
    Route::get('/dashboard', [\App\Http\Controllers\BendaharaController::class, 'dashboard'])->name('dashboard');
    Route::get('/repro/confirmation', [\App\Http\Controllers\BendaharaController::class, 'reproConfirmation'])->name('repro.confirmation');
    Route::post('/repro/{username}/confirm', [\App\Http\Controllers\BendaharaController::class, 'confirmRepro'])->name('repro.confirm');
    Route::get('/repro/confirmed', [\App\Http\Controllers\BendaharaController::class, 'reproConfirmedList'])->name('repro.confirmed');
    Route::get('/repro/confirmed/export', [\App\Http\Controllers\BendaharaController::class, 'exportReproConfirmed'])->name('repro.confirmed.export');
    
    // Change Password
    Route::get('/change-password', [\App\Http\Controllers\BendaharaController::class, 'showChangePassword'])->name('change-password');
    Route::post('/change-password', [\App\Http\Controllers\BendaharaController::class, 'changePassword'])->name('change-password.update');
});

// SDM Routes (requires auth + sdm)
Route::middleware('auth')->prefix('sdm')->name('sdm.')->group(function () {
    Route::get('/dashboard', [\App\Http\Controllers\SDMController::class, 'dashboard'])->name('dashboard');
    
    // Members Routes
    Route::get('/members', [\App\Http\Controllers\SDMController::class, 'members'])->name('members');
    Route::get('/members/pending', [\App\Http\Controllers\SDMController::class, 'pendingActivation'])->name('members.pending');
    Route::post('/members/bulk-activate', [\App\Http\Controllers\SDMController::class, 'bulkActivate'])->name('members.bulk-activate');
    Route::post('/members/update-status', [\App\Http\Controllers\SDMController::class, 'updateStatus'])->name('members.update-status');
    Route::get('/members/{username}', [\App\Http\Controllers\SDMController::class, 'memberDetail'])->name('members.detail');
    Route::post('/members/{username}/activate', [\App\Http\Controllers\SDMController::class, 'activate'])->name('members.activate');
    Route::post('/members/{username}/reset-password', [\App\Http\Controllers\SDMController::class, 'resetPassword'])->name('members.reset-password');
    
    // Broadcast Routes
    Route::get('/broadcast', [\App\Http\Controllers\SDMController::class, 'broadcastIndex'])->name('broadcast.index');
    Route::get('/broadcast/create', [\App\Http\Controllers\SDMController::class, 'broadcastCreate'])->name('broadcast.create');
    Route::post('/broadcast', [\App\Http\Controllers\SDMController::class, 'broadcastStore'])->name('broadcast.store');
    
    // News Routes
    Route::get('/news', [\App\Http\Controllers\SDMController::class, 'newsIndex'])->name('news.index');
    Route::get('/news/create', [\App\Http\Controllers\SDMController::class, 'newsCreate'])->name('news.create');
    Route::post('/news', [\App\Http\Controllers\SDMController::class, 'newsStore'])->name('news.store');
    Route::get('/news/{news}/edit', [\App\Http\Controllers\SDMController::class, 'newsEdit'])->name('news.edit');
    Route::put('/news/{news}', [\App\Http\Controllers\SDMController::class, 'newsUpdate'])->name('news.update');
    Route::delete('/news/{news}', [\App\Http\Controllers\SDMController::class, 'newsDestroy'])->name('news.destroy');
    
    // Change Password
    Route::get('/change-password', [\App\Http\Controllers\SDMController::class, 'showChangePassword'])->name('change-password');
    Route::post('/change-password', [\App\Http\Controllers\SDMController::class, 'changePassword'])->name('change-password.update');
});

// Member Routes (requires auth)
Route::middleware('auth')->prefix('member')->name('member.')->group(function () {
    Route::get('/dashboard', [MemberController::class, 'dashboard'])->name('dashboard');
    Route::get('/profile', [MemberController::class, 'profile'])->name('profile');
    Route::put('/profile', [MemberController::class, 'updateProfile'])->name('profile.update');
    Route::put('/profile/password', [MemberController::class, 'updatePassword'])->name('profile.update-password');
    Route::post('/profile/photo', [MemberController::class, 'uploadPhoto'])->name('profile.photo.upload');
    Route::delete('/profile/photo', [MemberController::class, 'deletePhoto'])->name('profile.photo.delete');
    Route::get('/card', [MemberController::class, 'card'])->name('card');
    Route::get('/card/pdf/download', [MemberController::class, 'downloadCardPDF'])->name('card.pdf.download');
    Route::get('/search', [MemberController::class, 'searchMembers'])->name('search');
    Route::post('/message/{username}', [MemberController::class, 'sendMessage'])->name('message.send');
    Route::get('/inbox', [MemberController::class, 'inbox'])->name('inbox');
    Route::get('/inbox/check-unread', [MemberController::class, 'checkUnreadMessages'])->name('inbox.check-unread');
    Route::post('/inbox/{id}/read', [MemberController::class, 'markAsRead'])->name('inbox.read')->where('id', 'all|\d+');
    Route::post('/inbox/{id}/unread', [MemberController::class, 'markAsUnread'])->name('inbox.unread');
    Route::delete('/inbox/{id}', [MemberController::class, 'deleteMessage'])->name('inbox.delete');

    Route::get('/papers', [PaperSubmissionController::class, 'index'])->name('papers.index');
    Route::get('/papers/create', [PaperSubmissionController::class, 'create'])->name('papers.create');
    Route::post('/papers', [PaperSubmissionController::class, 'store'])->name('papers.store');
    Route::get('/papers/{submission}/publication-consent', [PublicationConsentController::class, 'show'])->name('papers.publication-consent.show');
    Route::post('/papers/{submission}/publication-consent', [PublicationConsentController::class, 'store'])->name('papers.publication-consent.store');
    Route::get('/papers/{submission}', [PaperSubmissionController::class, 'show'])->name('papers.show');
    Route::post('/papers/{submission}/revisions', [PaperSubmissionController::class, 'revise'])->name('papers.revisions.store');
    Route::get('/papers/{submission}/files/{paperFile}', [PaperSubmissionController::class, 'download'])->name('papers.files.download');
    
    // Education CRUD
    Route::post('/education', [MemberController::class, 'educationStore'])->name('education.store');
    Route::put('/education/{id}', [MemberController::class, 'educationUpdate'])->name('education.update');
    Route::delete('/education/{id}', [MemberController::class, 'educationDestroy'])->name('education.destroy');
    
    // Employment CRUD
    Route::post('/employment', [MemberController::class, 'employmentStore'])->name('employment.store');
    Route::put('/employment/{id}', [MemberController::class, 'employmentUpdate'])->name('employment.update');
    Route::delete('/employment/{id}', [MemberController::class, 'employmentDestroy'])->name('employment.destroy');

    // I4Prime Routes
    Route::get('/i4prime', [I4PrimeController::class, 'mySubmissions'])->name('i4prime.index');
    Route::get('/i4prime/create', [I4PrimeController::class, 'create'])->name('i4prime.create');
    Route::post('/i4prime', [I4PrimeController::class, 'store'])->name('i4prime.store');
    Route::get('/i4prime/{id}', [I4PrimeController::class, 'show'])->name('i4prime.show');

    // REPRO Routes
    Route::get('/repro', [ReproController::class, 'index'])->name('repro.index');
    Route::get('/repro/register', [ReproController::class, 'register'])->name('repro.register');
    Route::post('/repro/register', [ReproController::class, 'store'])->name('repro.store');
    Route::get('/repro/extend', [ReproController::class, 'extend'])->name('repro.extend');
    Route::post('/repro/extend', [ReproController::class, 'processExtend'])->name('repro.extend.process');
});

// Admin Routes (requires auth + admin, but NOT koordinator klaster)
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [AdminDashboardController::class, 'index'])->name('dashboard');
    Route::get('/members', [AdminDashboardController::class, 'members'])->name('members');
    Route::get('/members/export', [AdminDashboardController::class, 'exportMembersCsv'])->name('members.export');
    Route::get('/members/pending', [AdminDashboardController::class, 'pendingActivation'])->name('members.pending');
    Route::post('/members/bulk-activate', [AdminDashboardController::class, 'bulkActivate'])->name('members.bulk-activate');
    Route::post('/members/update-status', [AdminDashboardController::class, 'updateStatus'])->name('members.update-status');
    Route::get('/members/{username}', [AdminDashboardController::class, 'memberDetail'])->name('members.detail');
    Route::post('/members/{username}/activate', [AdminDashboardController::class, 'activate'])->name('members.activate');
    Route::post('/members/{username}/reset-password', [AdminDashboardController::class, 'resetPassword'])->name('members.reset-password');
    Route::post('/members/generate-numbers', [AdminDashboardController::class, 'generateMemberNumbers'])->name('members.generate-numbers');
    
    Route::get('/repro', [AdminDashboardController::class, 'reproConfirmation'])->name('repro');
    Route::get('/repro/confirmed', [AdminDashboardController::class, 'reproConfirmedList'])->name('repro.confirmed');
    Route::get('/repro/confirmed/export', [AdminDashboardController::class, 'exportReproConfirmedCsv'])->name('repro.confirmed.export');
    Route::post('/repro/{username}/confirm', [AdminDashboardController::class, 'confirmRepro'])->name('repro.confirm');

    // I4Prime Admin Routes
    Route::get('/i4prime', [AdminI4PrimeController::class, 'index'])->name('i4prime.index');
    Route::get('/i4prime/pending', [AdminI4PrimeController::class, 'pending'])->name('i4prime.pending');
    Route::get('/i4prime/{id}', [AdminI4PrimeController::class, 'show'])->name('i4prime.show');
    Route::post('/i4prime/{id}/review', [AdminI4PrimeController::class, 'review'])->name('i4prime.review');
    Route::post('/i4prime/{id}/collaborator', [AdminI4PrimeController::class, 'assignCollaborator'])->name('i4prime.collaborator');

    Route::get('/papers', [AdminPaperSubmissionController::class, 'index'])->name('papers.index');
    Route::get('/papers/{submission}', [AdminPaperSubmissionController::class, 'show'])->name('papers.show');
    Route::post('/papers/{submission}/reviews', [AdminPaperSubmissionController::class, 'storeReview'])->name('papers.reviews.store');
    Route::patch('/papers/{submission}/status', [AdminPaperSubmissionController::class, 'updateStatus'])->name('papers.status.update');
    Route::patch('/papers/{submission}/publication-metadata', [AdminPaperSubmissionController::class, 'updatePublicationMetadata'])->name('papers.publication-metadata.update');
    Route::get('/papers/{submission}/files/{paperFile}', [AdminPaperSubmissionController::class, 'download'])->name('papers.files.download');

    // Change Password (admin, media, sekretaris)
    Route::get('/password', [AdminPasswordController::class, 'show'])->name('password.show');
    Route::post('/password', [AdminPasswordController::class, 'update'])->name('password.update');

    // Pengurus CRUD Routes
    Route::resource('pengurus', \App\Http\Controllers\Admin\PengurusController::class);

    // News CRUD Routes
    Route::resource('news', \App\Http\Controllers\Admin\NewsController::class);

    // Event & Webinar Management Routes
    Route::resource('events', AdminEventController::class)->except(['show']);
    Route::get('/events/{event}/registrations', [AdminEventController::class, 'registrations'])->name('events.registrations');
    Route::post('/events/{event}/notifications/retry', [AdminEventController::class, 'retryNotifications'])->name('events.notifications.retry');
    Route::post('/events/registrations/{registration}/toggle-attendance', [AdminEventController::class, 'toggleAttendance'])->name('events.registrations.toggle-attendance');
    Route::post('/events/{event}/generate-certificates', [AdminEventController::class, 'generateCertificates'])->name('events.generate-certificates');

    // Verified Letter PDF Routes
    Route::get('/surat', [SuratDokumenController::class, 'index'])->name('surat.index');
    Route::get('/surat/create', [SuratDokumenController::class, 'create'])->name('surat.create');
    Route::get('/surat/search-members', [SuratDokumenController::class, 'searchMembers'])->name('surat.search-members');
    Route::post('/surat', [SuratDokumenController::class, 'store'])->name('surat.store');
    Route::get('/surat/{id}', [SuratDokumenController::class, 'show'])->name('surat.show');
    Route::put('/surat/{id}/email', [SuratDokumenController::class, 'updateEmail'])->name('surat.update-email');
    Route::get('/surat/{id}/download', [SuratDokumenController::class, 'downloadSigned'])->name('surat.download');
    Route::get('/surat/{id}/download-original', [SuratDokumenController::class, 'downloadOriginal'])->name('surat.download.original');
    Route::post('/surat/{id}/send', [SuratDokumenController::class, 'sendEmail'])->name('surat.send');
    Route::delete('/surat/{id}', [SuratDokumenController::class, 'destroy'])->name('surat.destroy');

    // Announcement CRUD Routes
    Route::resource('announcements', \App\Http\Controllers\Admin\AnnouncementController::class);

    // Pages CRUD Routes
    Route::resource('pages', \App\Http\Controllers\Admin\PageController::class);

    // Broadcast Message Routes
    Route::resource('broadcast', \App\Http\Controllers\Admin\BroadcastMessageController::class);
    Route::post('/broadcast/{broadcast}/send', [\App\Http\Controllers\Admin\BroadcastMessageController::class, 'send'])->name('broadcast.send');

    // User Approval Routes (for manual approval when email fails)
    Route::prefix('user-approval')->name('user-approval.')->group(function () {
        Route::get('/', [\App\Http\Controllers\Admin\UserApprovalController::class, 'index'])->name('index');
        Route::get('/{id}', [\App\Http\Controllers\Admin\UserApprovalController::class, 'show'])->name('show');
        Route::post('/{id}/approve', [\App\Http\Controllers\Admin\UserApprovalController::class, 'approve'])->name('approve');
        Route::post('/bulk-approve', [\App\Http\Controllers\Admin\UserApprovalController::class, 'bulkApprove'])->name('bulk-approve');
        Route::delete('/{id}/reject', [\App\Http\Controllers\Admin\UserApprovalController::class, 'reject'])->name('reject');
        Route::post('/{id}/resend-email', [\App\Http\Controllers\Admin\UserApprovalController::class, 'resendEmail'])->name('resend-email');
    });

    // Database Backup Routes
    Route::post('/backup/create', [AdminDashboardController::class, 'backupDatabase'])->name('backup.create');

    // Aduan Admin Routes
    Route::get('/aduan', [AdminAduanController::class, 'index'])->name('aduan.index');
    Route::get('/aduan/{aduan}', [AdminAduanController::class, 'show'])->name('aduan.show');
    Route::patch('/aduan/{aduan}/status', [AdminAduanController::class, 'updateStatus'])->name('aduan.update-status');
    Route::delete('/aduan/{aduan}', [AdminAduanController::class, 'destroy'])->name('aduan.destroy');

    // SMTP Settings Routes
    Route::get('/smtp', [SmtpSettingController::class, 'index'])->name('smtp.index');
    Route::post('/smtp', [SmtpSettingController::class, 'store'])->name('smtp.store');
    Route::get('/smtp/{smtp}/edit', [SmtpSettingController::class, 'edit'])->name('smtp.edit');
    Route::put('/smtp/{smtp}', [SmtpSettingController::class, 'update'])->name('smtp.update');
    Route::post('/smtp/{smtp}/activate', [SmtpSettingController::class, 'activate'])->name('smtp.activate');
    Route::delete('/smtp/{smtp}', [SmtpSettingController::class, 'destroy'])->name('smtp.destroy');
    Route::post('/smtp/test', [SmtpSettingController::class, 'testEmail'])->name('smtp.test');
    Route::get('/backup/download/{filename}', [AdminDashboardController::class, 'downloadBackup'])->name('backup.download');
    Route::delete('/backup/delete/{filename}', [AdminDashboardController::class, 'deleteBackup'])->name('backup.delete');

    // Special Accounts Routes (Koordinator Klaster, Pengurus Inti)
    Route::prefix('special-accounts')->name('special-accounts.')->group(function () {
        Route::get('/', [AdminDashboardController::class, 'specialAccounts'])->name('index');
        Route::get('/create', [AdminDashboardController::class, 'createSpecialAccount'])->name('create');
        Route::post('/', [AdminDashboardController::class, 'storeSpecialAccount'])->name('store');
        Route::get('/{id}/edit', [AdminDashboardController::class, 'editSpecialAccount'])->name('edit');
        Route::put('/{id}', [AdminDashboardController::class, 'updateSpecialAccount'])->name('update');
        Route::delete('/{id}', [AdminDashboardController::class, 'destroySpecialAccount'])->name('destroy');
        Route::post('/reset-password/{username}', [AdminDashboardController::class, 'resetSpecialAccountPassword'])->name('reset-password');
        Route::post('/reset-all', [AdminDashboardController::class, 'resetAllPasswordsByCategory'])->name('reset-all');
    });
});

// Default dashboard redirect
Route::get('/dashboard', function () {
    $user = auth()->user();
    
    // PRIORITY 1: SDM goes to their dashboard first
    if ($user->isSDM()) {
        return redirect()->route('sdm.dashboard');
    }
    
    // PRIORITY 2: Bendahara goes to their dashboard
    if ($user->isBendahara()) {
        return redirect()->route('bendahara.dashboard');
    }
    
    // PRIORITY 3: Koordinator klaster goes to their dashboard
    // Even if they have level = 'admin', they should use klaster dashboard
    if ($user->isKoordinatorKlaster()) {
        return redirect()->route('klaster-coordinator.dashboard');
    }

    if ($user->isMedia()) {
        return redirect()->route('admin.news.index');
    }

    if ($user->isSekretaris()) {
        return redirect()->route('admin.surat.index');
    }

    // PRIORITY 4: Then check if admin (but not koordinator klaster, bendahara, or SDM)
    if ($user->isAdmin()) {
        return redirect('/admin');
    }

    // Default: member dashboard
    return redirect()->route('member.dashboard');
})->middleware(['auth'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Secure file routes - requires authentication
Route::middleware('auth')->prefix('secure-files')->name('secure.')->group(function () {
    Route::get('/buktibayar/{filename}', [SecureFileController::class, 'showBuktiBayar'])->where('filename', '.*')->name('buktibayar');
    Route::get('/repro', [SecureFileController::class, 'showReproUpload'])->name('repro');
    Route::get('/i4prime/{filename}', [SecureFileController::class, 'showI4PrimeUpload'])->where('filename', '.*')->name('i4prime');
});

require __DIR__.'/auth.php';







