<?php

// === Add this to your routes/web.php ===
//
// 1. Add this import near the top of the file, with the other use statements:
//
//    use App\Http\Controllers\ProductController;
//
// 2. Add this route inside the existing Route::middleware(['auth'])->group(...)
//    block that Breeze created (the one that contains the /dashboard route),
//    OR add it as its own group as shown below:

Route::middleware(['auth'])->group(function () {
    Route::resource('products', ProductController::class);
});
