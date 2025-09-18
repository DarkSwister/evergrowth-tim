<?php

namespace App\Service;

use App\Entity\Contact;
use Symfony\Component\Mailer\MailerInterface;
use Symfony\Component\Mime\Email;

final readonly class EmailSendingService
{
    public function __construct(
        private MailerInterface $mailer
    ) {}

    public function sendWelcomeEmail(Contact $contact): void
    {
        $email = (new Email())
            ->from('hello@evergrowth.com')
            ->to($contact->getEmail())
            ->subject(sprintf('Hi %s — quick note from Evergrowth', $contact->getName()))
            ->text($contact->getPersonalizedEmailContent())
            ->html(nl2br($contact->getPersonalizedEmailContent()));

        $this->mailer->send($email);
    }
}
