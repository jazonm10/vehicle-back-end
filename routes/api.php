<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\SettingController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ThemeController;
use App\Http\Controllers\ItemController;
use App\Http\Controllers\ManufacturingOrderItemController;

use App\Http\Controllers\{
    ManufacturingOrderHeaderController,
    ManufacturingOrderController,
    ManufacturingOrderStationController,
    ManufacturingOrderSegmentController,
    ManufacturingOrderProcessController,
    ManufacturingOrderSubProcessController
};

use App\Http\Controllers\{
    KitListController,
    KitListItemController,
    KitItemSerialNumberController,
    KitListReceivedController,
    KitListReceivedItemController
};

use App\Http\Controllers\{
    ProductController,
    ProductSegmentController,
    ProductSegmentStationController,
    ProductSegmentProcessController,
    ProductSegmentSubProcessController,
    ProductSegmentProcessCheckListController,
    ProductItemsController,
    ProductSegmentSubProcessInternalPartNumberController,
    ProductSegmentSubProcessTorqueController
};

use App\Http\Controllers\{
    TorqueToolController,
    TorqueRecordController,
    TorqueRecordItemController
};

use App\Http\Controllers\{
    DashboardController
};


// Route::get('/user', function (Request $request) {
//     return $request->user();
// })->middleware('auth:sanctum');

Route::apiResource('setting', SettingController::class);
Route::apiResource('theme', ThemeController::class);
// Route::apiResource('user', UserController::class);

Route::prefix('user')->middleware(['auth:sanctum'])->group(function () {
    Route::get('/', [UserController::class, 'index']);
    Route::get('/{user}', [UserController::class, 'show']);
    Route::post('/', [UserController::class, 'store']);
    Route::post('/{profile}', [UserController::class, 'update']);
    Route::delete('/{user}', [UserController::class, 'destroy']);
});

Route::post('/register', [AuthController::class, 'register']);

Route::post('/login', [AuthController::class, 'login'])->middleware(['throttle:5,1']);

Route::post('/login-production', [AuthController::class, 'login_production']);

Route::post('/logout', [AuthController::class, 'logout'])
->middleware('auth:sanctum');

Route::prefix('user-role')->middleware(['auth:sanctum'])->group(function () {
    Route::get('/', [UserController::class, 'role']);
});

Route::prefix('user-profile')->middleware(['auth:sanctum'])->group(function () {
    Route::get('/', [UserController::class, 'user_profile']);
});

Route::prefix('user-permission')->middleware(['auth:sanctum'])->group(function () {
    Route::put('/{user}', [UserController::class, 'manage_permission']);
});

Route::prefix('user-password')->middleware(['auth:sanctum'])->group(function () {
    Route::put('/{user}', [UserController::class, 'manage_password']);
});




Route::apiResource('item', ItemController::class);

Route::apiResource('kit-list', KitListController::class);
Route::apiResource('kit-list-item', KitListItemController::class);

Route::prefix('scan-kit-list')->group(function () {
    Route::post('/', [KitListItemController::class, 'scan_kit_list']);
});

Route::prefix('kit-list-item')->group(function () {
    Route::post('/scan', [KitListItemController::class, 'scan']);
    Route::post('/scan-bulk', [KitListItemController::class, 'scan_bulk']);
});
Route::apiResource('kit-list-item-serial', KitItemSerialNumberController::class);

Route::prefix('serial')->group(function () {
    Route::post('/save-serial', [KitItemSerialNumberController::class, 'save_serial']);
    Route::get('/view-serial', [KitItemSerialNumberController::class, 'view_serial']);
    Route::post('/scan-serial', [KitItemSerialNumberController::class, 'scan_serial']);
});

Route::prefix('product-segment')->group(function () {
    Route::post('/sequence', [ProductSegmentController::class, 'sequence']);
});

Route::middleware('auth:sanctum')->group(function () {
    Route::apiResource('manufacturing-order-header', ManufacturingOrderHeaderController::class);
    Route::apiResource('manufacturing-order', ManufacturingOrderController::class);
    Route::apiResource('manufacturing-order-segment', ManufacturingOrderSegmentController::class);
    Route::apiResource('manufacturing-order-station', ManufacturingOrderStationController::class);
    Route::apiResource('manufacturing-order-process', ManufacturingOrderProcessController::class);

    Route::apiResource('product', ProductController::class);
    Route::apiResource('product-segment', ProductSegmentController::class);
    Route::apiResource('product-segment-station', ProductSegmentStationController::class);
    Route::apiResource('product-segment-process', ProductSegmentProcessController::class);
    Route::apiResource('product-segment-sub-process', ProductSegmentSubProcessController::class);
    Route::apiResource('product-segment-sub-process-internal-part-number', ProductSegmentSubProcessInternalPartNumberController::class)->parameters([
        'product-segment-sub-process-internal-part-number' => 'ipn'
    ]);
    Route::apiResource('product-segment-sub-process-torque', ProductSegmentSubProcessTorqueController::class)->parameters([
        'product-segment-sub-process-torque' => 'torque'
    ]);
    Route::apiResource('product-segment-process-check-list', ProductSegmentProcessCheckListController::class)->parameters([
        'product-segment-process-check-list' => 'checkList'
    ]);
    Route::apiResource('product-items', ProductItemsController::class);

    Route::apiResource('torque-tools', TorqueToolController::class);
    Route::apiResource('torque-tools-record', TorqueRecordController::class);
    Route::apiResource('torque-tools-record-item', TorqueRecordItemController::class);


    Route::get('/manufacturing-order-view-mo', [ManufacturingOrderController::class, 'view_mo']);
    Route::get('/manufacturing-order-view-station', [ManufacturingOrderController::class, 'view_station']);
    Route::get('/manufacturing-order-view-station-list', [ManufacturingOrderController::class, 'view_station_list']);
    Route::get('/manufacturing-order-view-segment', [ManufacturingOrderSegmentController::class, 'view_segment']);
    Route::get('/manufacturing-order-view-process', [ManufacturingOrderProcessController::class, 'view_process']);
    Route::get('/manufacturing-order-view-sub-process', [ManufacturingOrderSubProcessController::class, 'view_sub_process']);

    Route::apiResource('kit-list-received', KitListReceivedController::class);
    Route::apiResource('kit-list-received-item', KitListReceivedItemController::class);

    Route::post('/product-clone', [ProductController::class, 'clone']);
    Route::post('/product-release', [ProductController::class, 'release']);
    Route::get('/product-station-file-download/{mediaItem}/download', [ProductSegmentStationController::class, 'download']);
});



// Route::apiResource('product', ProductController::class);
// Route::apiResource('kit-list-received-item', KitListReceivedItemController::class);


Route::middleware('auth:sanctum')->group(function () {

    Route::apiResource('dashboard', DashboardController::class);



    // Route::post('/scan-mo', [ManufacturingOrderController::class, 'scan']);
    // Route::post('/scan-serial', [ManufacturingOrderStationController::class, 'scan']);

    // Route::post('/scan-torque', [TorqueRecordController::class, 'scan']);

    // Route::post('/scan', [ManufacturingOrderProcessController::class, 'scan']);
    // Route::post('/view-sub-process', [ManufacturingOrderProcessController::class, 'view_sub_process']);
    // Route::post('/view-check-list', [ManufacturingOrderProcessController::class, 'view_check_list']);
    // Route::post('/process', [ManufacturingOrderProcessController::class, 'process']);
    // Route::post('/material_assign_serial', [ManufacturingOrderProcessController::class, 'material_assign_serial']);
    // Route::post('/material_assign_torque', [ManufacturingOrderProcessController::class, 'material_assign_torque']);

    Route::prefix('kit-list-received')->group(function () {
        Route::post('/received', [KitListReceivedController::class, 'received']);
        Route::post('/scan', [KitListReceivedController::class, 'scan']);
        Route::post('/process', [KitListReceivedController::class, 'process']);
    });

    Route::post('/view-sub-assembly', [ManufacturingOrderController::class, 'view_sub_assembly']);

    Route::post('/scan-mo', [ManufacturingOrderController::class, 'scan']);
    Route::post('/scan-serial', [ManufacturingOrderStationController::class, 'scan']);

    Route::post('/scan-torque', [TorqueRecordController::class, 'scan']);

    Route::post('/scan', [ManufacturingOrderProcessController::class, 'scan']);
    Route::post('/view-sub-process', [ManufacturingOrderProcessController::class, 'view_sub_process']);
    Route::post('/view-check-list', [ManufacturingOrderProcessController::class, 'view_check_list']);
    Route::post('/process', [ManufacturingOrderProcessController::class, 'process']);
    Route::post('/material-assign-serial', [ManufacturingOrderProcessController::class, 'material_assign_serial']);
    Route::post('/material-assign-torque', [ManufacturingOrderProcessController::class, 'material_assign_torque']);
    Route::post('/material-assign-chemical', [ManufacturingOrderProcessController::class, 'material_assign_chemical']);
    Route::post('/check-list', [ManufacturingOrderProcessController::class, 'check_list']);
});
    // start test
    // Route::post('/scan-mo', [ManufacturingOrderController::class, 'scan']);
    // Route::post('/scan-serial', [ManufacturingOrderStationController::class, 'scan']);

    // Route::post('/scan-torque', [TorqueRecordController::class, 'scan']);

    // Route::post('/scan', [ManufacturingOrderProcessController::class, 'scan']);
    // Route::post('/view-sub-process', [ManufacturingOrderProcessController::class, 'view_sub_process']);
    // Route::post('/view-check-list', [ManufacturingOrderProcessController::class, 'view_check_list']);
    // Route::post('/process', [ManufacturingOrderProcessController::class, 'process']);
    // Route::post('/material-assign-serial', [ManufacturingOrderProcessController::class, 'material_assign_serial']);
    // Route::post('/material-assign-torque', [ManufacturingOrderProcessController::class, 'material_assign_torque']);
    // Route::post('/material-assign-chemical', [ManufacturingOrderProcessController::class, 'material_assign_chemical']);
    // Route::post('/check-list', [ManufacturingOrderProcessController::class, 'check_list']);
    // end test

    Route::get('/mo-clean', [ManufacturingOrderController::class, 'clean']);
    Route::get('/torque-clean', [TorqueToolController::class, 'clean']);

    Route::post('/view-kit-serial', [ManufacturingOrderProcessController::class, 'view_kit_serial']);
    Route::post('/view-torque', [ManufacturingOrderProcessController::class, 'view_torque']);
    Route::post('/view-material', [ManufacturingOrderProcessController::class, 'view_material']);

use App\Http\Controllers\{
    LicenseController,
    LicenseTypeController,
    EmployeeController,
    EmployeeLicenseController,
    DepartmentController
};


Route::middleware('auth:sanctum')->group(function () {
    Route::apiResource('licenses', LicenseController::class);
    Route::apiResource('license-types', LicenseTypeController::class);
    Route::apiResource('employees', EmployeeController::class);
    Route::apiResource('departments', DepartmentController::class);
    Route::apiResource('employee-licenses', EmployeeLicenseController::class);


    Route::post('/generate-licenses', [EmployeeLicenseController::class, 'generate_license']);
    Route::post('/renew-licenses', [EmployeeLicenseController::class, 'renew_license']);
});


Route::post('/employee-access', [EmployeeController::class, 'employee_access'])->middleware(['throttle:5,1']);


Route::get('/dropbox/auth', [DropboxController::class, 'redirectToDropbox']);
Route::get('/dropbox/callback', [DropboxController::class, 'handleDropboxCallback']);
