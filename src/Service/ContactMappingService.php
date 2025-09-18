<?php

namespace App\Service;

use App\Dto\ContactImportDto;
use App\Entity\Contact;

final class ContactMappingService
{
    public function mapDtoToEntity(ContactImportDto $dto): Contact
    {
        $contact = new Contact();
        $contact->setName($dto->firstName . ' ' . $dto->lastName);
        $contact->setEmail($dto->emailAddress);
        $contact->setCompany($dto->companyInfo->name);
        $contact->setJobTitle($dto->companyInfo->department);
        $contact->setToneOfVoice($dto->toneOfVoice);

        return $contact;
    }
}
