<?php

namespace App\Service\EmailGenerator;

use App\Entity\Contact;
use App\Service\EmailGenerator\Exception\EmailGenerationException;
use App\Service\EmailGenerator\Exception\QuotaExceededException;
use Psr\Log\LoggerInterface;
use Symfony\Contracts\HttpClient\Exception\HttpExceptionInterface;
use Symfony\Contracts\HttpClient\HttpClientInterface;

final readonly class OpenAIEmailGenerator implements EmailGeneratorInterface
{
    public function __construct(
        private HttpClientInterface $httpClient,
        private string $openaiApiKey,
        private string $openaiModel,
        private LoggerInterface $logger
    ) {}

    public function generatePersonalizedEmail(Contact $contact): string
    {
        try {
            $prompt = $this->buildPrompt($contact);

            $response = $this->httpClient->request('POST', 'https://api.openai.com/v1/chat/completions', [
                'headers' => [
                    'Authorization' => 'Bearer ' . $this->openaiApiKey,
                    'Content-Type' => 'application/json',
                ],
                'json' => [
                    'model' => $this->openaiModel,
                    'messages' => [
                        [
                            'role' => 'system',
                            'content' => 'You are a professional email writer for Evergrowth, a B2B sales intelligence platform.'
                        ],
                        [
                            'role' => 'user',
                            'content' => $prompt
                        ]
                    ],
                    'max_tokens' => 150,
                    'temperature' => 0.7
                ]
            ]);

            $data = $response->toArray();
            $content = $data['choices'][0]['message']['content'] ?? null;

            if (empty($content)) {
                throw new \RuntimeException('OpenAI returned empty content');
            }

            $this->logger->info('OpenAI email generated successfully', [
                'contactId' => $contact->getId(),
                'toneOfVoice' => $contact->getToneOfVoice()
            ]);

            return $content;

        } catch (HttpExceptionInterface $e) {
            $statusCode = $e->getResponse()->getStatusCode();

            if ($statusCode === 429) {
                $this->logger->warning('OpenAI rate limit exceeded', [
                    'contactId' => $contact->getId(),
                    'status_code' => $statusCode
                ]);
                throw new QuotaExceededException('OpenAI quota exceeded', $statusCode, $e);
            }

            $this->logger->error('OpenAI API error', [
                'contactId' => $contact->getId(),
                'status_code' => $statusCode,
                'error' => $e->getMessage()
            ]);

            throw new EmailGenerationException('OpenAI API failed', $statusCode, $e);

        } catch (\Exception $e) {
            $this->logger->error('Failed to generate email with OpenAI', [
                'contactId' => $contact->getId(),
                'error' => $e->getMessage()
            ]);

            throw new EmailGenerationException('Email generation failed', 0, $e);
        }
    }

    private function buildPrompt(Contact $contact): string
    {
        // Use the enum's getDescription method
        $toneOfVoice = $contact->getToneOfVoiceEnum();
        $toneDescription = $toneOfVoice->getDescription();

        return sprintf(
            "Write a %s email to %s from %s%s informing them their email is stored in our system. Keep under 100 words.",
            $toneDescription,
            $contact->getName(),
            $contact->getCompany(),
            $contact->getJobTitle() ? " ({$contact->getJobTitle()})" : ''
        );
    }
}
