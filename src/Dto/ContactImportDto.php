<?php

namespace App\Dto;

use App\Enum\ToneOfVoice;
use Symfony\Component\Validator\Constraints as Assert;
use Symfony\Component\Serializer\Annotation\SerializedName;
use Symfony\Component\Serializer\Attribute\Groups;

final class ContactImportDto
{
    #[Assert\NotBlank(message: 'First name is required')]
    public ?string $firstName = null;

    #[Assert\NotBlank(message: 'Last name is required')]
    public ?string $lastName = null;

    #[Assert\NotBlank]
    #[Assert\Email]
    public ?string $emailAddress = null;

    #[Assert\NotNull(message: 'Company info is required')]
    #[Assert\Valid]
    public ?CompanyInfoDto $companyInfo = null;

    #[Assert\NotBlank(message: 'Tone of voice is required')]
    #[Assert\Choice(callback: [ToneOfVoice::class, 'getValues'], message: 'Invalid tone of voice')]
    public ?string $toneOfVoice = null;
}
