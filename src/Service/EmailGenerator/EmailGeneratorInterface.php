<?php

namespace App\Service\EmailGenerator;

use App\Entity\Contact;

interface EmailGeneratorInterface
{
    public function generatePersonalizedEmail(Contact $contact): string;
}
