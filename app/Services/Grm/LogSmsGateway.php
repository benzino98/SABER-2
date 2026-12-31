<?php

namespace App\Services\Grm;

use Illuminate\Support\Facades\Log;

class LogSmsGateway implements SmsGatewayInterface
{
    public function send(string $phoneNumber, string $message): bool
    {
        Log::info('[GRM SMS Gateway - Log Driver]', [
            'to' => $phoneNumber,
            'message' => $message,
        ]);

        return true;
    }
}
