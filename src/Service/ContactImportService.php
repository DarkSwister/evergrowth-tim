<?php

namespace App\Service;

use App\Dto\ContactImportDto;
use App\Entity\Contact;
use App\Message\GenerateEmailMessage;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Messenger\MessageBusInterface;

final readonly class ContactImportService
{
    public function __construct(
        private EntityManagerInterface $em,
        private MessageBusInterface $messageBus,
        private ContactMappingService $mappingService
    ) {}

    public function importContact(ContactImportDto $dto): Contact
    {
        $contact = $this->mappingService->mapDtoToEntity($dto);

        $this->em->persist($contact);
        $this->em->flush();

        $this->messageBus->dispatch(new GenerateEmailMessage($contact->getId()));

        return $contact;
    }
}
