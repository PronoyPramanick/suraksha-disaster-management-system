<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DisasterAlertController;
use App\Http\Controllers\RescueRequestController;
use App\Http\Controllers\AdminPanelController;
use App\Models\DisasterAlert;
use App\Models\RescueRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MissingPersonReportController;
use App\Http\Controllers\VolunteerApplicationController;
use App\Http\Controllers\ShelterController;
use App\Http\Controllers\EmergencyHelplineController;
use App\Http\Controllers\SafetyGuidelineController;
use App\Http\Controllers\SafetyGuidelineChatController;
use App\Http\Controllers\DonationController;
use App\Http\Controllers\DamageReportController;
use App\Http\Controllers\OrganizationController;

Route::get('/', function () {
    return redirect()->route('login');
});

Route::view('/map', 'map.index')->name('map.index');
Route::get('/shelters', [ShelterController::class, 'index'])->name('shelters.index');
Route::get('/emergency-helplines', [EmergencyHelplineController::class, 'index'])->name('emergency-helplines.index');
Route::get('/safety-guidelines', [SafetyGuidelineController::class, 'index'])->name('safety-guidelines.index');
Route::post('/safety-guidelines/chat', SafetyGuidelineChatController::class)->middleware('throttle:10,1')->name('safety-guidelines.chat');
Route::get('/affected-areas', [DisasterAlertController::class, 'affectedAreas'])->name('affected-areas.index');
Route::get('/volunteer-application', [VolunteerApplicationController::class, 'publicCreate'])->name('volunteers.public.create');
Route::post('/volunteer-application', [VolunteerApplicationController::class, 'publicStore'])->middleware('throttle:5,1')->name('volunteers.public.store');
Route::get('/organizations', [OrganizationController::class, 'index'])->name('organizations.index');
Route::get('/organizations/{organization}', [OrganizationController::class, 'show'])->whereNumber('organization')->name('organizations.show');

Route::get('/dashboard', function (Request $request) {
    $user = $request->user();
    $requestQuery = RescueRequest::query()
        ->when($user->role === 'citizen', fn ($query) => $query->where('user_id', $user->id))
        ->when($user->role === 'volunteer', fn ($query) => $query->whereHas('user', fn ($memberQuery) => $memberQuery->where('role', 'citizen')));

    $activeAlerts = DisasterAlert::query()->where('kind', 'alert')->where('status', 'active')->count();
    $rescueRequestCount = (clone $requestQuery)->count();
    $pendingRequestCount = (clone $requestQuery)->where('status', 'Pending')->count();
    $recentRequests = (clone $requestQuery)->latest('updated_at')->limit(4)->get();
    $recentAlerts = DisasterAlert::query()->where('kind', 'alert')->latest('published_at')->limit(3)->get();

    return view('dashboard', compact('user', 'activeAlerts', 'rescueRequestCount', 'pendingRequestCount', 'recentRequests', 'recentAlerts'));
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/missing-persons', [MissingPersonReportController::class,'index'])->name('missing-persons.index');
    Route::get('/missing-persons/create', [MissingPersonReportController::class,'create'])->name('missing-persons.create');
    Route::post('/missing-persons', [MissingPersonReportController::class,'store'])->name('missing-persons.store');
    Route::patch('/missing-persons/{missingPerson}/status', [MissingPersonReportController::class,'update'])->name('missing-persons.update');
    Route::get('/volunteers', [VolunteerApplicationController::class,'index'])->name('volunteers.index');
    Route::get('/volunteers/apply', [VolunteerApplicationController::class,'create'])->name('volunteers.create');
    Route::post('/volunteers', [VolunteerApplicationController::class,'store'])->name('volunteers.store');
    Route::patch('/volunteers/{application}/review', [VolunteerApplicationController::class,'review'])->middleware('admin')->name('volunteers.review');
    Route::post('/volunteers/{application}/send-id', [VolunteerApplicationController::class, 'sendVolunteerId'])->middleware('admin')->name('volunteers.send-id');
    Route::get('/admin', [AdminPanelController::class, 'index'])->middleware('admin')->name('admin.panel');
    Route::get('/rescue-requests', [RescueRequestController::class, 'index'])->name('rescue-requests.index');
    Route::get('/rescue-requests/create', [RescueRequestController::class, 'create'])->name('rescue-requests.create');
    Route::post('/rescue-requests', [RescueRequestController::class, 'store'])->name('rescue-requests.store');
    Route::patch('/rescue-requests/{rescueRequest}/status', [RescueRequestController::class, 'updateStatus'])->name('rescue-requests.status');
    Route::get('/donations', [DonationController::class, 'index'])->name('donations.index');
    Route::get('/donations/create', [DonationController::class, 'create'])->name('donations.create');
    Route::post('/donations', [DonationController::class, 'store'])->name('donations.store');
    Route::patch('/donations/{donation}/review', [DonationController::class, 'review'])->name('donations.review');
    Route::get('/damage-reports', [DamageReportController::class, 'index'])->name('damage-reports.index');
    Route::get('/damage-reports/create', [DamageReportController::class, 'create'])->name('damage-reports.create');
    Route::post('/damage-reports', [DamageReportController::class, 'store'])->name('damage-reports.store');
    Route::patch('/damage-reports/{damageReport}/status', [DamageReportController::class, 'updateStatus'])->name('damage-reports.status');
    Route::get('/damage-reports/{damageReport}/photo', [DamageReportController::class, 'photo'])->name('damage-reports.photo');
    Route::get('/alerts', [DisasterAlertController::class, 'index'])->name('alerts.index');
    Route::patch('/shelters/{shelter}', [ShelterController::class, 'update'])->middleware('admin')->name('shelters.update');
    Route::post('/shelters', [ShelterController::class, 'store'])->middleware('admin')->name('shelters.store');
    Route::post('/emergency-helplines', [EmergencyHelplineController::class, 'store'])->middleware('admin')->name('emergency-helplines.store');
    Route::patch('/emergency-helplines/{emergencyHelpline}', [EmergencyHelplineController::class, 'update'])->middleware('admin')->name('emergency-helplines.update');
    Route::delete('/emergency-helplines/{emergencyHelpline}', [EmergencyHelplineController::class, 'destroy'])->middleware('admin')->name('emergency-helplines.destroy');

    Route::resource('alerts', DisasterAlertController::class)->except(['index', 'show']);

    Route::get('/alerts/{alert}', [DisasterAlertController::class, 'show'])->name('alerts.show');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::middleware('auth')->group(function () {
    Route::get('/volunteer-tasks', [\App\Http\Controllers\VolunteerTaskController::class, 'index'])->name('volunteer-tasks.index');
    Route::post('/volunteer-tasks', [\App\Http\Controllers\VolunteerTaskController::class, 'store'])->middleware('admin')->name('volunteer-tasks.store');
    Route::patch('/volunteer-tasks/{task}/status', [\App\Http\Controllers\VolunteerTaskController::class, 'updateStatus'])->name('volunteer-tasks.status');
    Route::get('/organizations/create', [OrganizationController::class, 'create'])->name('organizations.create');
    Route::post('/organizations', [OrganizationController::class, 'store'])->name('organizations.store');
    Route::middleware('admin')->prefix('admin/organizations')->name('admin.organizations.')->group(function () {
        Route::get('/', [OrganizationController::class, 'adminIndex'])->name('index');
        Route::get('/{organization}/edit', [OrganizationController::class, 'edit'])->name('edit');
        Route::put('/{organization}', [OrganizationController::class, 'update'])->name('update');
        Route::delete('/{organization}', [OrganizationController::class, 'destroy'])->name('destroy');
        Route::patch('/{organization}/review', [OrganizationController::class, 'review'])->name('review');
    });
});

require __DIR__.'/auth.php';
