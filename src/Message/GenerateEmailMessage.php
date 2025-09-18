<?php

namespace App\Message;

final readonly class GenerateEmailMessage
{
    public function __construct(
        public int $contactId
    ) {}
}
