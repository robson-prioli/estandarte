<?php

namespace Mvc\Entity;

use Mvc\Helper\Translator;

class Character
{
    public function __construct(
        public readonly string $id,
        public readonly string $name,
        public readonly string $species,
        public readonly string $gender,
        public readonly string $house,
        public readonly string $dateOfBirth,
        public readonly string $yearOfBirth,
        public readonly string $wizard,
        public readonly string $eyeColour,
        public readonly string $hairColour,
        public readonly string $actor,
        public readonly string $image,
        public readonly ?string $tipo,
        public readonly bool $alive,
        public readonly ?string $wandWood,
        public readonly ?string $wandCore,
        public readonly ?float $wandLength,
        public readonly ?string $patronus,
    ) {}

    public static function fromArray(array $data): self
    {
        return new self(
            $data['id'],
            $data['name'],
            $data['species'],
            $data['gender'],
            $data['house'] ?? '',
            $data['dateOfBirth'] ?? '',
            $data['yearOfBirth'] ?? '',
            $data['wizard'],
            $data['eyeColour'] ?? '',
            $data['hairColour'] ?? '',
            $data['actor'],
            $data['image'] ?? '',
            ($data['hogwartsStudent'] ? 'alunos' : ($data['hogwartsStaff'] ? 'equipe' : null)),
            $data['alive'],
            $data['wand']['wood'] ?? '',
            $data['wand']['core'] ?? '',
            $data['wand']['length'] ?? null,
            $data['patronus'] ?? null
        );
    }

    public function hasImage(): bool
    {
        return $this->image !== '';
    }

    public function hasWand(): bool
    {
        return !empty($this->wandLength);
    }

    public function isAlive(): string
    {
        return $this->alive ? 'Vivo' : 'Morto';
    }

    public function isDateOfBirth(): string
    {
        return empty($this->dateOfBirth) ? '—' : date('d/M/Y', strtotime($this->dateOfBirth));
    }

    public function getPatronus(): string
    {
        return empty($this->patronus) ? '—' : Translator::pt($this->patronus);
    }

    public function getEyeColour(): string
    {
        return empty($this->eyeColour) ? '—' : Translator::pt($this->eyeColour);
    }

    public function getHairColour(): string
    {
        return empty($this->hairColour) ? '—' : Translator::pt($this->hairColour);
    }

    public function getGender(): string
    {
        return empty($this->gender) ? '—' : Translator::pt($this->gender);
    }

    public function getSpecies(): string
    {
        return empty($this->species) ? '—' : Translator::pt($this->species);
    }

    public function getWandWood(): string
    {
        return empty($this->wandWood) ? '—' : Translator::pt($this->wandWood);
    }

    public function getWandCore(): string
    {
        return empty($this->wandCore) ? '—' : Translator::pt($this->wandCore);
    }
}
