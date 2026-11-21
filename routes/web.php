<?php

use App\Http\Requests\ContactFormRequest;
use App\Mail\ContactFormMessage;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    
    return view('index');
});

Route::post('/contact', function(ContactFormRequest $request) {
    if($request->filled('website')) {
        return back()->with('success', 'Muchas gracias por tu mensaje');
    }

    $data = $request->validated();

    Mail::to(config('mail.contact_recipient'), 'Mikel Medina')
        ->send(new ContactFormMessage($data['name'], $data['email'], $data['message']));

    return back()->withFragment('contacto')->with('success', '¡Mensaje enviado! Te responderé lo antes posible.');
})->name('contact.store');