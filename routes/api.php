<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\ProjectController;
use App\Http\Controllers\Api\SkillController;
use App\Http\Controllers\Api\ExperienceController;
use App\Http\Controllers\Api\CertificationController;
use App\Http\Controllers\Api\AboutController;
use App\Http\Controllers\Api\ContactController;
use App\Http\Controllers\Api\AuthController;

// ========== ROUTES PUBLIQUES ==========
Route::get('/projects', [ProjectController::class, 'index']);
Route::get('/projects/{slug}', [ProjectController::class, 'show']);

Route::get('/skills', [SkillController::class, 'index']);
Route::get('/experiences', [ExperienceController::class, 'index']);
Route::get('/certifications', [CertificationController::class, 'index']);
Route::get('/about', [AboutController::class, 'show']);

Route::post('/contact', [ContactController::class, 'store']);

// ========== AUTHENTIFICATION ==========
Route::post('/login', [AuthController::class, 'login']);

// ========== ROUTES ADMIN (protégées par Sanctum) ==========
Route::middleware('auth:sanctum')->group(function () {

    // Auth
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/user', [AuthController::class, 'user']);

    // Projets
    Route::get('/admin/projects', [ProjectController::class, 'adminIndex']);
    Route::post('/admin/projects', [ProjectController::class, 'store']);
    Route::put('/admin/projects/{id}', [ProjectController::class, 'update']);
    Route::delete('/admin/projects/{id}', [ProjectController::class, 'destroy']);

    // Compétences
    Route::get('/admin/skills', [SkillController::class, 'adminIndex']);
    Route::post('/admin/skills', [SkillController::class, 'store']);
    Route::put('/admin/skills/{id}', [SkillController::class, 'update']);
    Route::delete('/admin/skills/{id}', [SkillController::class, 'destroy']);

    // Expériences
    Route::get('/admin/experiences', [ExperienceController::class, 'adminIndex']);
    Route::post('/admin/experiences', [ExperienceController::class, 'store']);
    Route::put('/admin/experiences/{id}', [ExperienceController::class, 'update']);
    Route::delete('/admin/experiences/{id}', [ExperienceController::class, 'destroy']);

    // Certifications
    Route::get('/admin/certifications', [CertificationController::class, 'adminIndex']);
    Route::post('/admin/certifications', [CertificationController::class, 'store']);
    Route::put('/admin/certifications/{id}', [CertificationController::class, 'update']);
    Route::delete('/admin/certifications/{id}', [CertificationController::class, 'destroy']);

    // À propos
    Route::put('/admin/about', [AboutController::class, 'update']);

    // Messages
    Route::get('/admin/contacts', [ContactController::class, 'adminIndex']);
    Route::put('/admin/contacts/{id}/read', [ContactController::class, 'markAsRead']);
    Route::delete('/admin/contacts/{id}', [ContactController::class, 'destroy']);
});