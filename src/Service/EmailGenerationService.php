<?php

namespace App\Service;

use App\Entity\Contact;
use App\Service\EmailGenerator\EmailGeneratorInterface;

final readonly class EmailGenerationService
{
    public function __construct(
        private EmailGeneratorInterface $emailGenerator
    ) {}

    public function generatePersonalizedEmail(Contact $contact): string
    {
        return $this->emailGenerator->generatePersonalizedEmail($contact);
    }
}
