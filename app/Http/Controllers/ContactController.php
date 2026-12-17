<?php

namespace App\Http\Controllers;

use App\Models\PesanKontak;
use App\Models\Kontak;
use App\Http\Requests\ContactMessageRequest;
use Illuminate\Support\Facades\Mail;

class ContactController extends Controller
{
    public function send(ContactMessageRequest $request)
    {
        $data = $request->validated();

        try { PesanKontak::create($data); }
        catch (\Throwable $e) {
            report($e);
            return back()->withInput()->with('error', 'Pesan gagal disimpan. Silakan coba lagi.');
        }

        if ($recipient = config('mail.contact_to') ?: Kontak::latest('id')->value('email')) {
            try {
                Mail::send('emails.contact', $data, function ($mail) use ($data, $recipient) {
                    $mail->to($recipient)->replyTo($data['email'], $data['nama'])->subject($data['subject']);
                });
            } catch (\Throwable $e) {
                report($e);
            }
        }

        return redirect()
            ->route('kontak')
            ->with(
                'success',
                'Pesan berhasil dikirim. Terima kasih sudah menghubungi kami.'
            );
    }
}
