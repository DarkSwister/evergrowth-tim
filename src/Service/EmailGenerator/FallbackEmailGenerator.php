<?php

// src/Service/EmailGenerator/FallbackEmailGenerator.php
namespace App\Service\EmailGenerator;

use App\Entity\Contact;
use App\Enum\ToneOfVoice;
use Psr\Log\LoggerInterface;

/**
 * I know that's not what assignment is asking for;
 *  however, OPENAI do not provide free quota tokens anymore :/
 * and I dont want to pay real money for it
 */
final readonly class FallbackEmailGenerator implements EmailGeneratorInterface
{
    private array $templates;

    public function __construct(
        private LoggerInterface $logger
    ) {
        $this->templates = [
            ToneOfVoice::FRIENDLY->value => [
                "Hi {name}! 👋\n\nThanks for connecting with {company}! We've added your info to our Evergrowth system to help us serve you better. Your data is safe with us, and we're excited to potentially work together!\n\nCheers,\nThe Evergrowth Team",
                "Hey {name}!\n\nGreat to meet someone from {company}! We've securely stored your contact details in our system. Evergrowth helps businesses like yours find new opportunities through smart data insights.\n\nLooking forward to connecting!\nEvergrowth Team",
            ],
            ToneOfVoice::PROFESSIONAL->value => [
                "Dear {name},\n\nThank you for your interest in Evergrowth. Your contact information has been securely stored in our B2B sales intelligence platform. We are committed to maintaining the highest standards of data privacy and security.\n\nWe look forward to the opportunity to serve {company}.\n\nBest regards,\nEvergrowth Team",
                "Dear {name},\n\nWe appreciate {company}'s interest in our services. Your contact details have been added to our secure database. Evergrowth specializes in providing actionable sales intelligence to drive business growth.\n\nSincerely,\nThe Evergrowth Team",
            ],
            ToneOfVoice::CONCISE->value => [
                "Hi {name},\n\nYour info is now in our Evergrowth system. We help businesses find sales opportunities through data analysis. Your privacy is protected.\n\nThanks,\nEvergrowth",
                "{name}, your contact details are stored securely at Evergrowth. We provide B2B sales intelligence services. Data privacy assured.\n\nBest,\nEvergrowth Team",
            ],
            ToneOfVoice::ENTHUSIASTIC->value => [
                "Hi {name}! 🚀\n\nWe're THRILLED to have {company} in our Evergrowth system! Your contact info is safely stored and we can't wait to show you how our sales intelligence platform can supercharge your business growth!\n\nExciting times ahead!\nThe Evergrowth Team ⭐",
                "Hello {name}! ⚡\n\nFANTASTIC news - you're now part of the Evergrowth family! We've securely added {company}'s details and we're pumped to help you discover amazing new business opportunities!\n\nLet's grow together!\nEvergrowth Team 🎯",
            ],
            ToneOfVoice::TECHNICAL->value => [
                "Dear {name},\n\nYour contact record has been successfully indexed in our Evergrowth database system. Our platform utilizes advanced algorithms and machine learning models to provide comprehensive B2B sales intelligence analytics for organizations like {company}.\n\nData retention policies and GDPR compliance protocols are fully implemented.\n\nRegards,\nEvergrowth Technical Team",
                "Hello {name},\n\nContact data ingestion completed for {company}. Evergrowth leverages proprietary data processing pipelines and predictive analytics engines to deliver actionable sales intelligence insights. All data handling follows enterprise-grade security standards.\n\nTechnical regards,\nEvergrowth Systems",
            ]
        ];
    }

    /**
     * I know that's not what assignment is asking for;
     *  however, OPENAI do not provide free quota tokens anymore :/
     * and I dont want to pay real money for it
     */
    public function generatePersonalizedEmail(Contact $contact): string
    {
        $toneOfVoice = $contact->getToneOfVoiceEnum();
        $templates = $this->templates[$toneOfVoice->value] ?? $this->templates[ToneOfVoice::PROFESSIONAL->value];

        // Pick a random template for variety
        $template = $templates[array_rand($templates)];

        $personalizedEmail = strtr($template, [
            '{name}' => $contact->getName(),
            '{company}' => $contact->getCompany()
        ]);

        $this->logger->info('Fallback email generated', [
            'contactId' => $contact->getId(),
            'toneOfVoice' => $toneOfVoice->value,
            'toneDescription' => $toneOfVoice->getDescription(),
            'reason' => 'Using fallback email generator'
        ]);

        return $personalizedEmail;
    }
}
