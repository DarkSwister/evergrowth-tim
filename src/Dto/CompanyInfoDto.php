<?php
// src/Dto/CompanyInfoDto.php

namespace App\Dto;

use Symfony\Component\Serializer\Annotation\SerializedName;
use Symfony\Component\Validator\Constraints as Assert;

final class CompanyInfoDto
{
    #[Assert\NotBlank(message: 'Company name is required')]
    public ?string $name = null;

    #[Assert\NotBlank(message: 'Department is required')]
    public ?string $department = null;
}
