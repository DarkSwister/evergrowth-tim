<?php
// src/Entity/Contact.php

namespace App\Entity;

use ApiPlatform\Metadata\ApiResource;
use ApiPlatform\Metadata\Delete;
use ApiPlatform\Metadata\Get;
use ApiPlatform\Metadata\GetCollection;
use ApiPlatform\Metadata\Post;
use ApiPlatform\Metadata\Put;
use App\Enum\ToneOfVoice;
use App\State\ContactImportProcessor;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Serializer\Annotation\Groups;
use Symfony\Component\Validator\Constraints as Assert;
use App\Dto\ContactImportDto;

#[ORM\Entity]
#[ORM\Table(name: 'contacts')]
#[ORM\Index(name: 'contact_email_idx', columns: ['email'])]
#[ORM\Index(name: 'contact_company_idx', columns: ['company'])]
#[ORM\Index(name: 'contact_created_at_idx', columns: ['created_at'])]
#[ORM\UniqueConstraint(name: 'unique_email', columns: ['email'])]
#[ApiResource(
    operations: [
        new GetCollection(security: "is_granted('ROLE_USER')"),
        new Get(security: "is_granted('ROLE_USER')"),
        new Post(security: "is_granted('ROLE_USER')"),
        new Delete(security: "is_granted('ROLE_USER')"),
        new Put(security: "is_granted('ROLE_USER')"),
        new Delete(security: "is_granted('ROLE_USER')"),
        new Post(
            uriTemplate: '/import-contact',
            status: 201,
            deserialize: false,
            processor: ContactImportProcessor::class
        )
    ],
    normalizationContext: ['groups' => ['contact:read']],
    denormalizationContext: ['groups' => ['contact:write']],
    security: "is_granted('ROLE_USER')"
)]
class Contact
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    #[Groups(['contact:read'])]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    #[Assert\NotBlank]
    #[Assert\Length(max: 255, maxMessage: 'Name cannot exceed 255 characters')]
    #[Groups(['contact:read', 'contact:write'])]
    private ?string $name = null;

    #[ORM\Column(length: 255, unique: true)]
    #[Assert\NotBlank]
    #[Assert\Email]
    #[Assert\Length(max: 254, maxMessage: 'Email cannot exceed 254 characters')]
    #[Groups(['contact:read', 'contact:write'])]
    private ?string $email = null;

    #[ORM\Column(length: 255)]
    #[Assert\NotBlank(message: 'Company is required')]
    #[Groups(['contact:read', 'contact:write'])]
    private ?string $company = null;

    #[ORM\Column(length: 255, nullable: true)]
    #[Groups(['contact:read', 'contact:write'])]
    private ?string $jobTitle = null;

    #[ORM\Column(type: Types::TEXT, nullable: true)]
    #[Groups(['contact:read'])]
    private ?string $personalizedEmailContent = null;

    #[ORM\Column(length: 20)]
    #[Groups(['contact:read', 'contact:write'])]
    private string $toneOfVoice;

    #[ORM\Column]
    #[Groups(['contact:read'])]
    private \DateTimeImmutable $createdAt;

    #[ORM\Column(nullable: true)]
    #[Groups(['contact:read'])]
    private ?\DateTimeImmutable $emailSentAt = null;

    public function __construct()
    {
        $this->createdAt = new \DateTimeImmutable();
    }

    // Getters and setters...
    public function getId(): ?int
    {
        return $this->id;
    }

    public function getName(): ?string
    {
        return $this->name;
    }

    public function setName(string $name): static
    {
        $this->name = $name;
        return $this;
    }

    public function getEmail(): ?string
    {
        return $this->email;
    }

    public function setEmail(string $email): static
    {
        $this->email = $email;
        return $this;
    }

    public function getCompany(): ?string
    {
        return $this->company;
    }

    public function setCompany(string $company): static
    {
        $this->company = $company;
        return $this;
    }

    public function getJobTitle(): ?string
    {
        return $this->jobTitle;
    }

    public function setJobTitle(?string $jobTitle): static
    {
        $this->jobTitle = $jobTitle;
        return $this;
    }

    public function getPersonalizedEmailContent(): ?string
    {
        return $this->personalizedEmailContent;
    }

    public function setPersonalizedEmailContent(?string $personalizedEmailContent): static
    {
        $this->personalizedEmailContent = $personalizedEmailContent;
        return $this;
    }

    public function getToneOfVoice(): ?string
    {
        return $this->toneOfVoice;
    }

    public function setToneOfVoice(string $toneOfVoice): static
    {
        $this->toneOfVoice = $toneOfVoice;
        return $this;
    }

    public function getCreatedAt(): \DateTimeImmutable
    {
        return $this->createdAt;
    }

    public function getEmailSentAt(): ?\DateTimeImmutable
    {
        return $this->emailSentAt;
    }

    public function setEmailSentAt(?\DateTimeImmutable $emailSentAt): static
    {
        $this->emailSentAt = $emailSentAt;
        return $this;
    }

    public function getToneOfVoiceEnum(): ToneOfVoice
    {
        return ToneOfVoice::from($this->toneOfVoice);
    }

    public function setToneOfVoiceEnum(ToneOfVoice $toneOfVoice): self
    {
        $this->toneOfVoice = $toneOfVoice->value;
        return $this;
    }
}
