<?php

// src/Enum/ToneOfVoice.php
namespace App\Enum;

enum ToneOfVoice: string
{
    case FRIENDLY = 'friendly';
    case PROFESSIONAL = 'professional';
    case CONCISE = 'concise';
    case ENTHUSIASTIC = 'enthusiastic';
    case TECHNICAL = 'technical';

    public function getDescription(): string
    {
        return match($this) {
            self::FRIENDLY => 'warm, approachable, and conversational',
            self::PROFESSIONAL => 'formal, business-like, and respectful',
            self::CONCISE => 'brief, direct, and to-the-point',
            self::ENTHUSIASTIC => 'energetic, positive, and excited',
            self::TECHNICAL => 'detailed, precise, and industry-focused',
        };
    }

    public static function fromString(string $value): self
    {
        return self::from($value);
    }

    public static function getValues(): array
    {
        return array_column(self::cases(), 'value');
    }
}

