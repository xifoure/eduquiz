<?php

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

// Controllers
use App\Http\Controllers\BadgeController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\QuizzesController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\UserBadgeController;
use App\Http\Controllers\UserBadgesController;
use App\Http\Controllers\UserQuizzeController;
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\QuizDetailsController;
use App\Http\Controllers\OrganizationController;
use App\Http\Controllers\QuestionBankController;
use App\Http\Controllers\QuestionItemController;

// Admin Controllers
use App\Http\Controllers\Admin\AdminUsersController;
use App\Http\Controllers\Organization\QuizController;
use App\Http\Controllers\Admin\DataPenggunaController;
use App\Http\Controllers\QuestionCategoriesController;
// Organization Controllers
use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\Organization\PesertaController;
use App\Http\Controllers\Organization\OrgAdminController;
use App\Http\Controllers\Organization\QuizHistoryController;

Route::get('/', function () {
    return view('home');
});

Route::post('/send-otp-registration', [RegisteredUserController::class, 'sendOTP']);

// ================= GROUP DASHBOARD (WRAPPER UTAMA) =================
Route::prefix('/dashboard')->group(function () {

   // ================= ROUTE USER (STUDENT) =================
// HAPUS "->name('student.')" dari grup agar nama route tidak berubah otomatis
Route::prefix('/user')->group(function () {
    Route::middleware(['auth', 'role:user'])->group(function () {

        // --- 1. FITUR UMUM (StudentController) ---
        // Nama route kita tulis manual agar sesuai dengan kode lama Anda ('dashboard.user')
        Route::get('/', [StudentController::class, 'dashboard'])->name('dashboard.user');
        Route::post('/join', [StudentController::class, 'join'])->name('student.join');
        Route::delete('/cancel-join', [StudentController::class, 'cancelJoin'])->name('student.cancel_join');
        Route::get('/leaderboard', [StudentController::class, 'leaderboard'])->name('leaderboard');
        Route::get('/riwayat', [StudentController::class, 'history'])->name('student.history');
        Route::get('/my-badges', [UserBadgeController::class, 'index'])->name('student.mybadges');


        // --- 2. FITUR KUIS (UserQuizzeController) ---
        // Kita arahkan ke Controller Baru, tapi nama route TETAP 'student.myquiz'
        // agar tombol di sidebar/menu tidak error.

        // A. List Kuis
        Route::get('/my-quizzes', [UserQuizzeController::class, 'index'])->name('student.myquiz');

        // B. Detail & Pengerjaan
        Route::get('/my-quizzes/{id}', [UserQuizzeController::class, 'show'])->name('student.myquiz.show');
        Route::post('/my-quizzes/{id}/begin', [UserQuizzeController::class, 'beginQuiz'])->name('student.myquiz.begin');
        Route::get('/my-quizzes/{id}/attempt', [UserQuizzeController::class, 'attemptQuiz'])->name('student.myquiz.attempt');
        Route::post('/my-quizzes/{id}/save-answer', [UserQuizzeController::class, 'saveAnswer'])->name('student.myquiz.save_answer');
        Route::get('/my-quizzes/{id}/finish', [UserQuizzeController::class, 'finishQuiz'])->name('student.myquiz.finish');
        Route::get('/myquiz/review/{attempt_id}', [App\Http\Controllers\UserQuizzeController::class, 'reviewQuiz'])->name('student.myquiz.review');
        Route::post('/myquiz/token/{id}', [App\Http\Controllers\UserQuizzeController::class, 'verifyToken'])->name('student.myquiz.verify_token');

    });
});

    // ================= ROUTE ADMIN =================
    Route::middleware(['web', 'auth', 'role:admin', 'admin.domain', 'user.domain'])->group(function () {
        Route::get('/', [AdminController::class, 'index'])->name('dashboard');

        // --- BANK SOAL ADMIN ---
        Route::resource('bank-soal', QuestionBankController::class)->names([
            'index' => 'admin.bank-soal.index',
            'create' => 'admin.bank-soal.create',
            'store' => 'admin.bank-soal.store',
            'show' => 'admin.bank-soal.show',
            'edit' => 'admin.bank-soal.edit',
            'update' => 'admin.bank-soal.update',
            'destroy' => 'admin.bank-soal.destroy',
        ]);

        // [BARU] MANAJEMEN BUTIR SOAL & EXCEL (ADMIN)
        Route::get('bank-soal/template/download', [QuestionItemController::class, 'downloadTemplate'])->name('admin.bank-soal.template');
        Route::prefix('bank-soal/{bank}')->group(function () {
            Route::post('/items', [QuestionItemController::class, 'store'])->name('admin.bank-soal.items.store');
            Route::get('/items/{question}', [QuestionItemController::class, 'show'])->name('admin.bank-soal.items.show');
            Route::delete('/items/{question}', [QuestionItemController::class, 'destroy'])->name('admin.bank-soal.items.destroy');
            Route::post('/import', [QuestionItemController::class, 'importExcel'])->name('admin.bank-soal.import');
        });

        // Route::resource('quizzes', QuizzesController::class);
        Route::resource('badge', BadgeController::class);
        Route::get('user-badges', [UserBadgesController::class, 'index'])->name('user-badges.index');
        Route::resource('kategori-pelajaran', QuestionCategoriesController::class);
        Route::resource('/data-pengguna', DataPenggunaController::class)->names([
            'index' => 'data-pengguna.index',
            'show' => 'data-pengguna.show',
            'edit' => 'data-pengguna.edit',
            'update' => 'data-pengguna.update',
            'destroy' => 'data-pengguna.destroy',
        ]);
        Route::get('/quiz-history', [UserQuizzeController::class, 'index'])->name('quiz.history');
        Route::get('/quiz-analysis', [QuizDetailsController::class, 'index'])->name('quiz.analysis');
        Route::resource('admin-users', AdminUsersController::class)->only(['index', 'store', 'destroy']);
    });

    // ================= ROUTE ORGANIZATION =================
    Route::prefix('/organization')->middleware(['auth', 'role:organization', 'admin.domain', 'user.domain'])->group(function () {
        Route::get('/', [OrganizationController::class, 'index'])->name('dashboard.organization');

        // --- BANK SOAL ORGANIZATION ---
        Route::resource('questions', QuestionBankController::class)->names([
            'index' => 'organization.questions.index',
            'create' => 'organization.questions.create',
            'store' => 'organization.questions.store',
            'show' => 'organization.questions.show',
            'edit' => 'organization.questions.edit',
            'update' => 'organization.questions.update',
            'destroy' => 'organization.questions.destroy',
        ]);

        Route::post('/questions/{bank}/duplicate', [QuestionBankController::class, 'duplicate'])
            ->name('organization.questions.duplicate');

        // [BARU] MANAJEMEN BUTIR SOAL & EXCEL (ORGANIZATION)
        Route::get('questions/template/download', [QuestionItemController::class, 'downloadTemplate'])->name('organization.questions.template');
        Route::prefix('questions/{bank}')->group(function () {
            Route::post('/items', [QuestionItemController::class, 'store'])->name('organization.questions.items.store');
            Route::get('/items/{question}', [QuestionItemController::class, 'show'])->name('organization.questions.items.show');
            Route::delete('/items/{question}', [QuestionItemController::class, 'destroy'])->name('organization.questions.items.destroy');
            Route::post('/import', [QuestionItemController::class, 'importExcel'])->name('organization.questions.import');
        });

        // Route::resource('quizzes', QuizController::class)->names([
        //     'index' => 'organization.quizzes.index',
        //     'create' => 'organization.quizzes.create',
        //     'store' => 'organization.quizzes.store',
        //     'edit' => 'organization.quizzes.edit',
        //     'update' => 'organization.quizzes.update',
        //     'destroy' => 'organization.quizzes.destroy',
        //     'show' => 'organization.quizzes.show',
        // ]);

        Route::get('/badge', [BadgeController::class, 'organizationIndex'])->name('organization.badge.index');
        Route::put('/peserta/{id}', [PesertaController::class, 'update'])->name('organization.peserta.update');
        Route::delete('/peserta/{id}/kick', [PesertaController::class, 'kick'])->name('organization.peserta.kick');
        Route::delete('/peserta/{id}', [PesertaController::class, 'destroy'])->name('organization.peserta.destroy');
        Route::get('peserta/export', [PesertaController::class, 'export'])->name('organization.peserta.export');
        Route::get('/history', [QuizHistoryController::class, 'index'])
        ->name('organization.history');
        Route::get('/organization/history/{quiz_id}', [QuizHistoryController::class, 'show'])
        ->name('organization.history.show');
        Route::get('/organization/history/{id}/export', [App\Http\Controllers\Organization\QuizHistoryController::class, 'export'])
        ->name('organization.history.export');

        Route::resource('peserta', PesertaController::class)->names([
            'index' => 'organization.peserta.index',
            'show' => 'organization.peserta.show',
            'edit' => 'organization.peserta.edit',
            'update' => 'organization.peserta.update',
            'destroy' => 'organization.peserta.destroy',
        ]);
        Route::patch('/peserta/{id}/approve', [PesertaController::class, 'approve'])->name('organization.peserta.approve');
        Route::delete('/peserta/{id}/decline', [PesertaController::class, 'decline'])->name('organization.peserta.decline');

        Route::resource('org-admins', OrgAdminController::class)->only(['index', 'store', 'destroy']);
        Route::get('/categories', [QuizzesController::class, 'kategori-pelajaran.Index'])->name('categories.index');
    });

    // ================= GLOBAL ROUTE : ADMIN, ORGANIZATION ===================
    Route::middleware(['auth', 'role:organization|admin'])->group(function () {
        Route::resource('kategori-pelajaran', QuestionCategoriesController::class);
    });
    Route::middleware(['auth', 'role:admin|organization'])->group(function () {
        Route::get('/quizzes', [QuizzesController::class, 'index'])->name('quizzes.index');
    });
    Route::middleware(['auth', 'role:admin|organization'])->group(function () {
    Route::get('/quizzes', [QuizzesController::class, 'index'])->name('quizzes.index');
    Route::get('/quizzes/create', [QuizzesController::class, 'create'])->name('quizzes.create');
    Route::post('/quizzes', [QuizzesController::class, 'store'])->name('quizzes.store');
    Route::get('/quizzes/{quiz}', [QuizzesController::class, 'show'])->name('quizzes.show');
    Route::get('/quizzes/{quiz}/edit', [QuizzesController::class, 'edit'])->name('quizzes.edit');
    Route::put('/quizzes/{quiz}', [QuizzesController::class, 'update'])->name('quizzes.update');
    Route::delete('/quizzes/{quiz}', [QuizzesController::class, 'destroy'])->name('quizzes.destroy');
});

});

// ================= 5. PROFILE & AUTH =================
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::put('/password', [ProfileController::class, 'updatePassword'])->name('password.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    Route::delete('/profile/avatar', [ProfileController::class, 'destroyAvatar'])->name('profile.avatar.destroy');
    Route::delete('/profile/organization', [ProfileController::class, 'leaveOrganization'])->name('profile.organization.leave');
});

require __DIR__ . '/auth.php';
