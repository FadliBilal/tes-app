Route::get('items', [ItemController::class, 'apiIndex']);
Route::post('items', [ItemController::class, 'apiStore']);
