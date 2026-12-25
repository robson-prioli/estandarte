<?php

namespace Mvc\Controller;


use League\Plates\Engine;
use Mvc\Helper\FlashMessageTrait;
use Mvc\Repository\CharacterRepository;
use Nyholm\Psr7\Response;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface;
use Psr\Http\Server\RequestHandlerInterface;

class HouseDetailController implements RequestHandlerInterface
{

    public const HOUSES = [
        'gryffindor' => 'Grifinória',
        'slytherin'  => 'Sonserina',
        'ravenclaw'  => 'Corvinal',
        'hufflepuff' => 'Lufa-Lufa',
        'sem-casa'   => 'Sem casa',
    ];

    public function __construct(
        private Engine $templates,
        private CharacterRepository $characters
    ) {}

    public function handle(ServerRequestInterface $request): ResponseInterface
    {
        $house = $request->getQueryParams()['h'] ?? '';
        if (!is_string($house) || !array_key_exists($house, self::HOUSES)) {
            return new Response(302, ['Location' => '/']);
        }

        $characters = $this->characters->findByHouse($house);

        return new Response(
            200,
            [],
            $this->templates->render(
                'house',
                [
                    'class'        => 'casa ' . $house,
                    'currentHouse' => $house,
                    'houseName'    => self::HOUSES[$house],
                    'houses'       => self::HOUSES,
                    'characters' => $characters,
                ]
            )
        );
    }
}
