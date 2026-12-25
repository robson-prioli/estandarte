<?php

namespace Mvc\Helper;

class Translator
{
    private const WORDS = [
        // ascendência
        'pure-blood' => 'sangue-puro',
        'half-blood' => 'mestiço',
        'muggleborn' => 'nascido trouxa',
        'muggle'     => 'trouxa',
        'squib'      => 'aborto',
        // espécie
        'human'      => 'humano',
        'half-giant' => 'meio-gigante',
        'werewolf'   => 'lobisomem',
        'ghost'      => 'fantasma',
        'house-elf'  => 'elfo doméstico',
        'goblin'     => 'duende',
        // olhos
        'green' => 'verdes',
        'blue'  => 'azuis',
        'brown' => 'castanhos',
        'grey'  => 'cinzentos',
        'black' => 'pretos',
        // patrono
        'stag'  => 'cervo',
        'doe'   => 'corça',
        'otter' => 'lontra',
        'horse' => 'cavalo',
        'tabby cat' => 'gato malhado',
        'hare' => 'Lebre',
        // madeira
        'holly'    => 'azevinho',
        'vine'     => 'videira',
        'willow'   => 'salgueiro',
        'ash'      => 'freixo',
        'oak'      => 'carvalho',
        'yew'      => 'teixo',
        'elder'    => 'sabugueiro',
        'hawthorn' => 'espinheiro',
        'walnut'   => 'nogueira',
        'cherry'   => 'cerejeira',
        // núcleo
        'phoenix tail feather' => 'pena de fênix',
        'phoenix feather'      => 'pena de fênix',
        'dragon heartstring'   => 'fibra de coração de dragão',
        'unicorn hair'         => 'pelo de unicórnio',
        'unicorn tail hair'    => 'pelo de cauda de unicórnio',
    ];

    public static function pt(string $text): string
    {
        return self::WORDS[strtolower(trim($text))] ?? $text;
    }
}
