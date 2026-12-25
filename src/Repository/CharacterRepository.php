<?php

namespace Mvc\Repository;

use Mvc\Entity\Character;
use RuntimeException;

class CharacterRepository
{

    private const URL = 'https://hp-api.onrender.com/api/characters';

    private const SEARCHABLE = ['name'];

    private const CACHE = __DIR__ . '/../../cache/characters.json';
    private const TTL = 3600;

    /** @return Character[] */
    public function findByHouse(string $house): array
    {
        $house = $house === 'sem-casa' ? '' : $house;

        return array_values(array_filter(
            $this->all(),
            fn(Character $c) => strtolower($c->house) === $house
        ));
    }

    /** @return Character */
    public function findById(string $id): ?Character
    {
        foreach ($this->all() as $character) {
            if ($character->id === $id) {
                return $character;
            }
        }

        return null;
    }

    /** @return Character */
    public function findByName(string $name): ?Character
    {
        foreach ($this->all() as $character) {
            if ($character->name === $name) {
                return $character;
            }
        }

        return null;
    }

    /** @return Character[] */
    public function search(array $filters): array
    {
        $filters = array_filter(
            array_intersect_key($filters, array_flip(self::SEARCHABLE)),
            fn($value) => is_string($value) && trim($value) !== ''
        );

        return array_values(array_filter(
            $this->all(),
            function (Character $c) use ($filters) {
                foreach ($filters as $field => $value) {
                    if (mb_stripos($c->$field, trim($value)) === false) {
                        return false;
                    }
                }
                return true;
            }
        ));
    }

    /** @return Character[] */
    public function all(): array
    {
        $data = json_decode($this->json(), true, flags: JSON_THROW_ON_ERROR);

        return array_map(Character::fromArray(...), $data);
    }

    private function json(): string
    {
        if (is_file(self::CACHE) && time() - filemtime(self::CACHE) < self::TTL) {
            return file_get_contents(self::CACHE);
        }

        $ch = curl_init(self::URL);
        curl_setopt_array($ch, [CURLOPT_RETURNTRANSFER => true, CURLOPT_TIMEOUT => 60]);
        $json = curl_exec($ch);

        if ($json === false || curl_getinfo($ch, CURLINFO_HTTP_CODE) !== 200) {
            throw new RuntimeException('A HP-API não respondeu.');
        }

        json_decode($json, flags: JSON_THROW_ON_ERROR);

        if (!is_dir(dirname(self::CACHE))) {
            mkdir(dirname(self::CACHE));
        }
        file_put_contents(self::CACHE, $json, LOCK_EX);

        return $json;
    }
}
