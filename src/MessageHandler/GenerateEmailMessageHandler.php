<?php

namespace App\MessageHandler;


use App\Entity\Contact;
use App\Message\GenerateEmailMessage;
use App\Service\EmailGenerationService;
use App\Service\EmailSendingService;
use Doctrine\ORM\EntityManagerInterface;
use Psr\Log\LoggerInterface;
use Symfony\Component\Messenger\Attribute\AsMessageHandler;

#[AsMessageHandler]
final readonly class GenerateEmailMessageHandler
{
    public function __construct(
        private EntityManagerInterface $entityManager,
        private EmailGenerationService $emailGenerationService,
        private EmailSendingService $emailSendingService,
        private LoggerInterface $logger
    ) {}

    public function __invoke(GenerateEmailMessage $message): void
    {
        $contact = $this->entityManager->getRepository(Contact::class)->find($message->contactId);

        if (!$contact) {
            $this->logger->warning('Contact not found for email generation', ['contactId' => $message->contactId]);
            return;
        }

        try {
            // Generate personalized email content
            $emailContent = $this->emailGenerationService->generatePersonalizedEmail($contact);

            // Save the generated content
            $contact->setPersonalizedEmailContent($emailContent);
            $this->entityManager->flush();

            // Send the email
            $this->emailSendingService->sendWelcomeEmail($contact);

            // Mark as sent
            $contact->setEmailSentAt(new \DateTimeImmutable());
            $this->entityManager->flush();

            $this->logger->info('Email generated and sent successfully', ['contactId' => $contact->getId()]);
        } catch (\Exception $e) {
            $this->logger->error('Failed to generate/send email', [
                'contactId' => $contact->getId(),
                'error' => $e->getMessage()
            ]);
            throw $e;
        }
    }
}
