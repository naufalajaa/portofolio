<?php

namespace App\Http\Controllers;

use App\Mail\ContactMail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class ContactController extends Controller
{
    public function send(Request $request)
    {
        $validated = $request->validate([
            'nama' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:255'],
            'subject' => ['required', 'string', 'max:200'],
            'pesan' => ['required', 'string', 'max:5000'],
        ], [
            'nama.required' => 'Nama wajib diisi.',
            'nama.max' => 'Nama maksimal 100 karakter.',

            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',

            'subject.required' => 'Subject wajib diisi.',
            'subject.max' => 'Subject maksimal 200 karakter.',

            'pesan.required' => 'Pesan wajib diisi.',
            'pesan.max' => 'Pesan maksimal 5000 karakter.',
        ]);

        Mail::to('naufalgame666@gmail.com')
            ->send(new ContactMail($validated));

        return back()->with(
            'success',
            'Pesan berhasil dikirim. Terima kasih sudah menghubungi saya!'
        );
    }
}