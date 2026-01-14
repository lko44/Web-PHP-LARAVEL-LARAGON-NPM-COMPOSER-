<?php

use App\Http\Controllers\admin\AdminclassroomController;
use App\Http\Controllers\Admin\AdmincontactController;
use App\Http\Controllers\admin\AdminGuardianController;
use App\Http\Controllers\admin\AdminHomeController;
use App\Http\Controllers\Admin\AdminProfileController;
use App\Http\Controllers\admin\AdminStudentController;
use App\Http\Controllers\Admin\AdminSubjectController;
use App\Http\Controllers\Admin\AdminTeacherController;
use App\Http\Controllers\ClassroomController;
use App\Http\Controllers\GuardianController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\SubjectController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfilController;
use App\Http\Controllers\HomeController; //import HomeController
use App\Http\Controllers\ProfileController; //import ProfileController
use App\Http\Controllers\ContactController; //import ContactController
use App\Http\Controllers\StudentsController; //import ContactController
use App\Http\Controllers\TeacherController; //import ContactController


Route::get('/', [LoginController::class, 'index']);
Route::get('/home', [HomeController::class, 'index']);
Route::get('/admin-home', [AdminHomeController::class, 'index']);
Route::get('/profile', [ProfileController::class, 'profile']);
Route::get('/contact', [ContactController::class, 'contact']);

Route::get('/admin/profile', [AdminProfileController::class, 'index']);
Route::get('/admin/contact', [AdmincontactController::class, 'index']);

Route::get('/admin/student', [AdminStudentController::class, 'index'])->name('students.index');
Route::post('admin/student', [AdminStudentController::class, 'store'])->name('students.store');
Route::get('admin/student/{id}', [AdminStudentController::class, 'show'])->name('students.show');
Route::delete('admin/students/{student}', [AdminStudentController::class, 'destroy'])->name('students.destroy');
Route::put('admin/student/{id}', [AdminStudentController::class, 'update'])->name('students.update');


Route::get('/students', [StudentsController::class, 'index']);
Route::get('/guardian', [GuardianController::class, 'index']);
Route::get('/classroom', [ClassroomController::class, 'index']);

Route::get('/admin/classroom', [AdminclassroomController::class, 'index'])->name('admin.classroom.index');
Route::post('admin/classroom', [AdminclassroomController::class, 'store'])->name('classrooms.store');
Route::delete('/admin/classroom/{id}', [AdminClassroomController::class, 'destroy'])->name('admin.classroom.destroy');
Route::put('/admin/classroom/{id}', [AdminClassroomController::class, 'update'])->name('admin.classroom.update');


Route::get('admin/guardian', [AdminGuardianController::class, 'index'])->name('admin.guardian.index');
Route::get('admin/guardian/create', [AdminGuardianController::class, 'create'])->name('admin.guardian.create');
Route::post('admin/guardian', [AdminGuardianController::class, 'store'])->name('admin.guardian.store');

Route::get('admin/guardian/{id}', [AdminGuardianController::class, 'show'])->name('admin.guardian.show');
Route::get('admin/guardian/{id}/edit', [AdminGuardianController::class, 'edit'])->name('admin.guardian.edit');

Route::put('admin/guardian/{id}', [AdminGuardianController::class, 'update'])->name('admin.guardian.update');
Route::delete('admin/guardian/{id}', [AdminGuardianController::class, 'destroy'])->name('admin.guardian.destroy');

Route::get('admin/teacher', [AdminTeacherController::class, 'index'])->name('admin.teacher.index');
Route::get('admin/teacher/create', [AdminTeacherController::class, 'create'])->name('admin.teacher.create');
Route::post('admin/teacher', [AdminTeacherController::class, 'store'])->name('admin.teacher.store');
Route::get('admin/teacher/{id}', [AdminTeacherController::class, 'show'])->name('admin.teacher.show');
Route::get('admin/teacher/{id}/edit', [AdminTeacherController::class, 'edit'])->name('admin.teacher.edit');
Route::put('admin/teacher/{id}', [AdminTeacherController::class, 'update'])->name('admin.teacher.update');
Route::delete('admin/teacher/{id}', [AdminTeacherController::class, 'destroy'])->name('admin.teacher.destroy');

Route::get('admin/subject', [AdminSubjectController::class, 'index'])->name('admin.subject.index');
Route::post('admin/subject', [AdminSubjectController::class, 'store'])->name('admin.subject.store');
Route::get('admin/subject/{id}', [AdminSubjectController::class, 'show'])->name('admin.subject.show');
Route::put('admin/subject/{id}', [AdminSubjectController::class, 'update'])->name('admin.subject.update');




Route::get('/teacher', [TeacherController::class, 'index']);
Route::get('/subject', [SubjectController::class, 'index']);

Route::get('/dashboard', function () {
    return view(('components.admin.dashboard'));
});


