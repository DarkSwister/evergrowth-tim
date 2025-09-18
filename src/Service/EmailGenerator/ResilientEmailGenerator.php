<?php

// src/Service/EmailGenerator/ResilientEmailGenerator.php
namespace App\Service\EmailGenerator;

use App\Entity\Contact;
use App\Service\EmailGenerator\Exception\QuotaExceededException;
use Psr\Log\LoggerInterface;

/**
 * Using Strategy Pattern
 *
 * Follows D in (SOLID) by depending on
 * abstractions rather than concrete implementations. It provides a fallback mechanism
 * to ensure service availability even when the primary OpenAI service is unavailable
 * due to rate limits, quota exhaustion, or service outages.
 */
final readonly class ResilientEmailGenerator implements EmailGeneratorInterface
{
    public function __construct(
        private OpenAIEmailGenerator $primaryGenerator,
        private FallbackEmailGenerator $fallbackGenerator,
        private LoggerInterface $logger
    ) {}

    public function generatePersonalizedEmail(Contact $contact): string
    {
        try {
            // Primary strategy: Use OpenAI for highest quality, personalized content
            return $this->primaryGenerator->generatePersonalizedEmail($contact);

        } catch (QuotaExceededException $e) {
            //If you are reading this, I know that is wrong direction
            //Switch to pre-written templates when quota exceeded
            // This is transparent to the client - they still get a professional email
            // matched to their requested tone of voice
            $this->logger->warning('Switching to fallback email generation due to quota limits', [
                'contactId' => $contact->getId(),
                'primaryError' => $e->getMessage()
            ]);

            // Seamlessly fallback - client never knows
            return $this->fallbackGenerator->generatePersonalizedEmail($contact);

        } catch (\Exception $e) {
            // For any other errors, also fallback gracefully
            $this->logger->error('Primary email generator failed, using fallback', [
                'contactId' => $contact->getId(),
                'error' => $e->getMessage()
            ]);

            return $this->fallbackGenerator->generatePersonalizedEmail($contact);
        }
    }
}
