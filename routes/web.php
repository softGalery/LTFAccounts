<?php

use App\Http\Controllers\AccountsPayableController;
use App\Http\Controllers\AssetController;
use App\Http\Controllers\LiabilityController;
use App\Http\Controllers\EarningController;
use App\Http\Controllers\ExpenseController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\BusinessProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // This is assets section
    Route::get('/asset', [AssetController::class, 'index'])->name('asset.index');
    Route::get('/all-asset', [AssetController::class, 'allAsset'])->name('asset.all');
    Route::post('/asset-add', [AssetController::class, 'creatAsset'])->name('assetStore');
    Route::post('/asset-delete', [AssetController::class, 'deleteAsset'])->name('assetDelete');
    Route::post('/asset-update', [AssetController::class, 'updateAsset'])->name('assetUpdate');
    Route::post('/asset-by-id', [AssetController::class, 'getAssetById'])->name('assetById');

    // This is accounts payable section
    Route::get('/accounts-payable', [AccountsPayableController::class, 'index'])->name('accountsPayable.index');
    Route::get('/accounts-payable-list',[AccountsPayableController::class, 'listAccountsPayable'])->name('accountsPayable.getList');
    Route::Post('/create-acconts-payable',[AccountsPayableController::class, 'createAccountsPayable'])->name('accountsPayable.create');
    Route::post('/asset-get-by-id', [AssetController::class, 'getAssetById'])->name('assetGetById');
    Route::POST('/delete-accounts-payable', [AccountsPayableController::class, 'deleteAccountsPayable'])->name('accountsPayable.delete');
    Route::POST('/update-accounts-payable',[AccountsPayableController::class, 'updateAccountsPayable'])->name('accountsPayable.update');
    Route::post('/accounts-payable-by-id', [AccountsPayableController::class, 'getAccountsPayableById'])->name('accountsPayable.getById');

    // This is liabilities section
    Route::get('/liability', [LiabilityController::class, 'index'])->name('liability.index');
    Route::post('/create-liability', [LiabilityController::class, 'createLiability'])->name('liability.create');
    Route::get('/get-liability', [LiabilityController::class, 'getLiabilty'])->name('liability.get');
    Route::post('/delete-liability', [LiabilityController::class, 'deleteLiability'])->name('liability.delete');
    Route::post('/update-liability', [LiabilityController::class, 'updateLiability'])->name('liability.update');
    Route::post('/get-liability-by-id', [LiabilityController::class, 'getLiabilityById'])->name('liability.getById');

    // This is earnings section
    Route::get('/earning', [EarningController::class, 'index'])->name('earning.index');
    Route::post('/create-earning', [EarningController::class, 'create'])->name('earning.create');
    Route::get('/get-earnings', [EarningController::class, 'getEarnings'])->name('earning.get');
    Route::post('/get-earning-by', [EarningController::class, 'getEarningById'])->name('by.is');
    Route::post('/delete-earning', [EarningController::class, 'earningDelete'])->name('earning.delete');
    Route::post('/edit-earning', [EarningController::class, 'earninEdit'])->name('earning.edit');
    Route::post('/get-earning-by-id', [EarningController::class, 'getById'])->name('get.earning.by.id');

    // This is expenses section
    Route::post('/expense-create', [ExpenseController::class, 'createExpense'])->name('create.expense');
    Route::get('/expense', [ExpenseController::class, 'index'])->name('create.index');
    Route::get('/all-expenses', [ExpenseController::class, 'getExpenses'])->name('get.expenses');
    Route::post('/delete-expense',[ExpenseController::class, 'deleteExpense'])->name('delete.expense');
    Route::post('/get-expense-by-id',[ExpenseController::class, 'getExpenseById'])->name('get.expense.by.id');
    Route::post('/update-expense',[ExpenseController::class, 'updateExpense'])->name('update.expense');

    // This is business profile section
    Route::get('/business-profile', [BusinessProfileController::class, 'index'])->name('businessProfile.index');
    Route::post('/create-business-profile', [BusinessProfileController::class, 'createBusinessProfile'])->name('businessProfile.create');
    Route::get('/my-profile', [BusinessProfileController::class, 'getBusinessProfile'])->name('businessProfile.get');

});

require __DIR__.'/auth.php';
