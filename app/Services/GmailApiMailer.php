<?php

namespace App\Services;

use App\Models\VolunteerApplication;
use Illuminate\Support\Facades\Http;
use RuntimeException;

class GmailApiMailer
{
    public function sendVolunteerApproval(VolunteerApplication $application): void
    {
        $clientId = config('services.gmail.client_id');
        $clientSecret = config('services.gmail.client_secret');
        $refreshToken = config('services.gmail.refresh_token');
        $from = config('mail.from.address');

        if (! $clientId || ! $clientSecret || ! $refreshToken || ! $from) {
            throw new RuntimeException('Gmail API credentials or MAIL_FROM_ADDRESS are missing.');
        }

        $token = Http::asForm()->timeout(15)->post(config('services.gmail.token_uri'), [
            'client_id' => $clientId,
            'client_secret' => $clientSecret,
            'refresh_token' => $refreshToken,
            'grant_type' => 'refresh_token',
        ])->throw()->json('access_token');

        if (! $token) {
            throw new RuntimeException('Google did not return an access token.');
        }

        $html = view('emails.volunteer-approved', ['application' => $application])->render();
        $subject = 'Your SURAKSHA volunteer application is approved';
        $mime = implode("\r\n", [
            'From: SURAKSHA <'.$from.'>',
            'To: '.$application->email,
            'Subject: =?UTF-8?B?'.base64_encode($subject).'?=',
            'MIME-Version: 1.0',
            'Content-Type: text/html; charset=UTF-8',
            'Content-Transfer-Encoding: base64',
            '',
            chunk_split(base64_encode($html)),
        ]);
        $raw = rtrim(strtr(base64_encode($mime), '+/', '-_'), '=');

        Http::withToken($token)
            ->acceptJson()
            ->timeout(20)
            ->post(config('services.gmail.send_uri'), ['raw' => $raw])
            ->throw();
    }
}
