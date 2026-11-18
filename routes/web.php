<?php

use App\Http\Requests\ContactFormRequest;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    
    return view('index');
});

Route::post('/contact', function(ContactFormRequest $request) {
    if($request->filled('website')) {
        return back()->with('success', 'Mensaje enviado correctamente');
    }
    
    $data = $request->validated();
    
    return;
})->name('contact.store');