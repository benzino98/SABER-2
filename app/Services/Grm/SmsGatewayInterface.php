<?php

namespace App\Services\Grm;

interface SmsGatewayInterface
{
    public function send(string $phoneNumber, string $message): bool;
}
