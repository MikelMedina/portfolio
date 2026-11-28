<?php

namespace Tests\Feature;

use App\Mail\ContactFormMessage;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Support\Facades\Mail;

    //Visibilidad Formulario
    it('shows the contact form', function() {
        $response = $this->get(route('home'));

        $response->assertOk();

        $response->assertSeeInOrder([
            'Contáctame',
            'Nombre',
            'Email',
            'Mensaje'
        ]);
    });

    it('rejects submissions with empty required fields', function() {
        $response = $this->post(route('contact.store'), [
            'name' => '',
            'email' => '',
            'message' => ''
        ]);

        $response->assertStatus(302);

        $response->assertRedirect(route('home'));
        $response->assertSessionHasErrors('name', 'El campo name es obligatorio.');
        $response->assertSessionHasErrors('email', 'El campo email es obligatorio.');
        $response->assertSessionHasErrors('message', 'El campo message es obligatorio.');
    });

    it('rejects non-string values and invalid email addresses', function() {

        $response = $this->post(route('contact.store'), [
            'name' => [],
            'email' => 'holamundo@prueba@com',
            'message' => [] 
        ]);

        $response->assertRedirect(route('home'));


        $response->assertSessionHasErrors('name', 'El campo name debe ser una cadena de caracteres.');
        $response->assertSessionHasErrors('email', 'El campo email debe ser una dirección de correo válida.');
        $response->assertSessionHasErrors('message', 'El campo message debe ser una cadena de caracteres.');

    });

    it('rejects values longer than the configured limits', function() {

        $response = $this->post(route('contact.store'), [
            'name' => 'Lorem ipsum dolor sit, amet consectetur adipisicing elit. Accusantium rem in sunt Lorem ipusm.',
            'email' => str_repeat('ejemplo', 35) . '@example.com',
            'message' => 'Lorem ipsum dolor sit amet consectetur adipisicing elit. Labore explicabo nisi amet fuga aut nam molestias quae a laudantium architecto, repellendus unde alias dolores, et, dignissimos suscipit dolore aperiam voluptatibus. Lorem ipsum dolor sit, amet consectetur adipisicing elit. Sit, rem eos voluptates esse quia, quaerat optio distinctio delectus voluptatum facilis libero ipsum! Nisi, assumenda pariatur maiores ipsam adipisci rem perferendis? Lorem ipsum dolor sit amet consectetur adipisicing elit.'
        ]);

        $response->assertRedirect(route('home'));

        $response->assertSessionHasErrors('name', 'El campo name no debe contener más de 90 caracteres.');
        $response->assertSessionHasErrors('email', 'El campo email no debe contener más de 255 caracteres.');
        $response->assertSessionHasErrors('message', 'El campo message no debe contener más de 500 caracteres.');
    });

    it('shows success for submissions with a filled honeypot', function() {
        $response = $this->post(route('contact.store'), [
            'name' => fake()->name(),
            'email' => 'ejemplo@ejemplo.com',
            'website' => 'kairevolt.es',
            'message' => fake()->text(500)
        ]);

        $response->assertStatus(302);
        $response->assertRedirect(route('home'));

        $response->assertSessionHas('success', 'Muchas gracias por tu mensaje');


        //comprobar que no se ha enviado ningun email que no se si se puede


    });

    it('accepts valid submissions and redirects to the contact section', function() {
        $response = $this->from(route('home') . '#contacto')->post(route('contact.store'), [
            'name' => fake()->name(),
            'email' => 'ejemplo@ejemplo.com',
            'message' => 'Probando el formulario'
        ]);

        $response->assertStatus(302);
        $response->assertRedirect(route('home') . '#contacto');
        $response->assertSessionHas('success', '¡Mensaje enviado! Te responderé lo antes posible.');
    });

    it('builds the contact form mailable with the submitted content', function() {

        $data = [
            'name' => 'Juan',
            'email' => 'correo@correo.com',
            'message' => 'Probando el Mail
            Saludos!'
        ];

        $mailable = new ContactFormMessage($data['name'], $data['email'], $data['message']);

        $mailable->assertFrom(new Address(config('mail.from.address')));
        $mailable->assertTo(config('mail.contact_recipient'));

        $mailable->assertHasSubject('Portfolio:' . 'Mensaje de ' . $data['name']);
        $mailable->assertHasReplyTo($data['email']);

        $mailable->assertSeeInOrderInHtml(
            [
                'Nuevo mensaje de contacto', 
                'Has recibido un mensaje desde tu portfolio.', 
                $data['name'], 
                $data['email'], 
                nl2br($data['message'])
            ]
        );

    });

    it('sends the contact form mailable once for a valid submission', function() {
        Mail::fake();

        $data = [
            'name' => 'Juan',
            'email' => 'correo@correo.com',
            'message' => 'Probando el Mail
            Saludos!'
        ];

        $this->from(route('home') . '#contacto')->post(route('contact.store'), $data);

        Mail::assertSent(ContactFormMessage::class, config('mail.contact_recipient'));
        Mail::assertSentOnce(ContactFormMessage::class);
        
    }); 

    it('throttles submissions after the allowed attempts', function() {

        $data = [
            'name' => 'Juan',
            'email' => 'correo@correo.com',
            'message' => 'Probando el Mail
            Saludos!'
        ];


        Mail::fake();

        $this->post(route('contact.store'), $data);
        $post2 = $this->post(route('contact.store'), $data);
        $post3 = $this->post(route('contact.store'), $data);

        $post2->assertStatus(302);
        $post3->assertTooManyRequests(); 
    });

