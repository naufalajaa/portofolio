<?php

namespace App\Http\Controllers;

use App\Mail\ContactMail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class ContactController extends Controller
{
    public function send(Request $request)
    {
        // Jebakan bot: kolom tersembunyi, manusia tidak akan mengisinya
        if ($request->filled('website')) {
            return redirect()->route('contact');
        }

        $validated = $request->validate([
            'nama'    => ['required', 'string', 'max:100'],
            'email'   => ['required', 'email', 'max:100'],
            'subject' => ['required', 'string', 'max:120'],
            'pesan'   => ['required', 'string', 'min:10', 'max:1000'],
        ], [
            'nama.required'    => 'Nama wajib diisi.',
            'nama.max'         => 'Nama maksimal 100 karakter.',

            'email.required'   => 'Email wajib diisi.',
            'email.email'      => 'Format email tidak valid.',
            'email.max'        => 'Email maksimal 100 karakter.',

            'subject.required' => 'Subject wajib diisi.',
            'subject.max'      => 'Subject maksimal 120 karakter.',

            'pesan.required'   => 'Pesan wajib diisi.',
            'pesan.min'        => 'Pesan minimal 10 karakter.',
            'pesan.max'        => 'Pesan maksimal 1000 karakter.',
        ]);

        try {
            Mail::to('naufalajaa475@gmail.com')
                ->send(new ContactMail($validated));
        } catch (\Throwable $e) {
            report($e);

            return redirect()->route('contact')
                ->withInput()
                ->with('error', 'Pesan belum bisa dikirim. Silakan coba lagi, atau email langsung ke naufalajaa475@gmail.com.');
        }

        return redirect()->route('contact')
            ->with('success', 'Terima kasih, ' . $validated['nama'] . '! Pesan Anda sudah terkirim.');
    }
}