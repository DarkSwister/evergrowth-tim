<?php

namespace App\State;

use ApiPlatform\State\ProcessorInterface;
use App\Dto\ContactImportDto;
use App\Entity\Contact;
use App\Service\ContactImportService;
use Symfony\Component\HttpFoundation\RequestStack;
use Symfony\Component\HttpKernel\Exception\BadRequestHttpException;
use Symfony\Component\Serializer\SerializerInterface;
use Symfony\Component\Validator\Validator\ValidatorInterface;


/**
 * API Platform State Processor for Contact Import
 *
 * Handles the custom /api/import-contact endpoint that accepts raw JSON input
 * in "Format X" and transforms it to our internal "Format Y" Contact entity.
 *
 * This processor follows API Platform best practices by:
 * - Using state processors instead of custom controllers
 * - Leveraging Symfony's validation component with DTOs
 * - Implementing proper error handling with meaningful HTTP status codes
 *
 * Flow: JSON Input → DTO Validation → Entity Mapping → Persistence → Queue Email Generation
 */
final readonly class ContactImportProcessor implements ProcessorInterface
{
    public function __construct(
        private ContactImportService $contactImportService,
        private SerializerInterface $serializer,
        private ValidatorInterface $validator,
        private RequestStack $requestStack
    ) {}

    public function process(mixed $data, \ApiPlatform\Metadata\Operation $operation, array $uriVariables = [], array $context = []): Contact
    {
        $request = $this->requestStack->getCurrentRequest();
        $jsonContent = $request->getContent();

        if (empty($jsonContent)) {
            throw new BadRequestHttpException('Request body is empty');
        }

        // Deserialize raw JSON to strongly-typed DTO for validation
        try {
            $dto = $this->serializer->deserialize(
                $jsonContent,
                ContactImportDto::class,
                'json'
            );
        } catch (\Exception $e) {
            throw new BadRequestHttpException('Invalid JSON format: ' . $e->getMessage());
        }

        // Validate using Symfony constraints defined in DTO
        // This centralizes all validation rules and provides consistent error messages
        $violations = $this->validator->validate($dto);
        if (count($violations) > 0) {
            $errors = [];
            foreach ($violations as $violation) {
                $errors[] = $violation->getPropertyPath() . ': ' . $violation->getMessage();
            }
            throw new BadRequestHttpException('Validation failed: ' . implode(', ', $errors));
        }

        // Delegate to service layer for business logic
        return $this->contactImportService->importContact($dto);
    }
}
