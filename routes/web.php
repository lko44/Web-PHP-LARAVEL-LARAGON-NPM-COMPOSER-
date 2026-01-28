<?php

use Illuminate\Support\Facades\Route;

// Public Controllers
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\StudentsController;
use App\Http\Controllers\GuardianController;
use App\Http\Controllers\ClassroomController;
use App\Http\Controllers\TeacherController;
use App\Http\Controllers\SubjectController;

// Auth Controller
use App\Http\Controllers\Auth\AuthController;

// Admin Controllers
use App\Http\Controllers\Admin\AdminHomeController;
use App\Http\Controllers\Admin\AdminProfileController;
use App\Http\Controllers\Admin\AdmincontactController;
use App\Http\Controllers\Admin\AdminStudentController;
use App\Http\Controllers\Admin\AdminClassroomController;
use App\Http\Controllers\Admin\AdminGuardianController;
use App\Http\Controllers\Admin\AdminTeacherController;
use App\Http\Controllers\Admin\AdminSubjectController;

/*
|--------------------------------------------------------------------------
| Public Routes
|--------------------------------------------------------------------------
*/

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/profile', [ProfileController::class, 'profile'])->name('profile');
Route::get('/contact', [ContactController::class, 'contact'])->name('contact');

Route::get('/students', [StudentsController::class, 'index'])->name('students.public');
Route::get('/guardian', [GuardianController::class, 'index'])->name('guardian.public');
Route::get('/classroom', [ClassroomController::class, 'index'])->name('classroom.public');
Route::get('/teacher', [TeacherController::class, 'index'])->name('teacher.public');
Route::get('/subject', [SubjectController::class, 'index'])->name('subject.public');

/*
|--------------------------------------------------------------------------
| Auth Routes
|--------------------------------------------------------------------------
*/

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');


/*
|--------------------------------------------------------------------------
| Admin Routes (Protected with Middleware)
|--------------------------------------------------------------------------
*/

Route::prefix('admin')
    ->middleware(['auth', 'admin'])
    ->group(function () {

        // Dashboard & Info
        Route::get('/home', [AdminHomeController::class, 'index'])->name('admin.home');
        Route::get('/profile', [AdminProfileController::class, 'index'])->name('admin.profile');
        Route::get('/contact', [AdmincontactController::class, 'index'])->name('admin.contact');

        // Student Management
        Route::get('/student', [AdminStudentController::class, 'index'])->name('admin.student.index');
        Route::post('/student', [AdminStudentController::class, 'store'])->name('admin.student.store');
        Route::put('/student/{id}', [AdminStudentController::class, 'update'])->name('admin.student.update');
        Route::delete('/student/{student}', [AdminStudentController::class, 'destroy'])->name('admin.student.destroy');

        // Guardian Management
        Route::get('/guardian', [AdminGuardianController::class, 'index'])->name('admin.guardian.index');
        Route::post('/guardian', [AdminGuardianController::class, 'store'])->name('admin.guardian.store');
        Route::get('/guardian/create', [AdminGuardianController::class, 'create'])->name('admin.guardian.create');
        Route::get('/guardian/{id}', [AdminGuardianController::class, 'show'])->name('admin.guardian.show');
        Route::get('/guardian/{id}/edit', [AdminGuardianController::class, 'edit'])->name('admin.guardian.edit');
        Route::put('/guardian/{id}', [AdminGuardianController::class, 'update'])->name('admin.guardian.update');
        Route::delete('/guardian/{id}', [AdminGuardianController::class, 'destroy'])->name('admin.guardian.destroy');

        // Classroom Management
        Route::get('/classroom', [AdminClassroomController::class, 'index'])->name('admin.classroom.index');
        Route::post('/classroom', [AdminClassroomController::class, 'store'])->name('admin.classroom.store');
        Route::put('/classroom/{id}', [AdminClassroomController::class, 'update'])->name('admin.classroom.update');
        Route::delete('/classroom/{id}', [AdminClassroomController::class, 'destroy'])->name('admin.classroom.destroy');

        // Teacher Management
        Route::get('/teacher', [AdminTeacherController::class, 'index'])->name('admin.teacher.index');
        Route::post('/teacher', [AdminTeacherController::class, 'store'])->name('admin.teacher.store');
        Route::get('/teacher/create', [AdminTeacherController::class, 'create'])->name('admin.teacher.create');
        Route::get('/teacher/{id}', [AdminTeacherController::class, 'show'])->name('admin.teacher.show');
        Route::get('/teacher/{id}/edit', [AdminTeacherController::class, 'edit'])->name('admin.teacher.edit');
        Route::put('/teacher/{id}', [AdminTeacherController::class, 'update'])->name('admin.teacher.update');
        Route::delete('/teacher/{id}', [AdminTeacherController::class, 'destroy'])->name('admin.teacher.destroy');

        // Subject Management
        Route::get('/subject', [AdminSubjectController::class, 'index'])->name('admin.subject.index');
        Route::post('/subject', [AdminSubjectController::class, 'store'])->name('admin.subject.store');
        Route::get('/subject/{id}', [AdminSubjectController::class, 'show'])->name('admin.subject.show');
        Route::put('/subject/{id}', [AdminSubjectController::class, 'update'])->name('admin.subject.update');
    });