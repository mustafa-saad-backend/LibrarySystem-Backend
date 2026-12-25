<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class OtpMail extends Mailable
{
    use Queueable, SerializesModels;

    public string $code;

    // استقبال الكود عند استدعاء الكلاس
    public function __construct(string $code)
    {
        $this->code = $code;
    }

    // عنوان الرسالة التي ستظهر للمستخدم في Gmail
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'رمز التحقق الخاص بحسابك (OTP)',
        );
    }

    // تحديد ملف التصميم (View) الذي سيُرسل
    public function content(): Content
    {
        return new Content(
            view: 'emails.otp',
        );
    }
}
