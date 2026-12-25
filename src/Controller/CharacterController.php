<?php

namespace Mvc\Controller;

use League\Plates\Engine;
use Mvc\Helper\FlashMessageTrait;
use Mvc\Repository\CharacterRepository;
use Nyholm\Psr7\Response;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface;
use Psr\Http\Server\RequestHandlerInterface;

class CharacterController implements RequestHandlerInterface
{

    public function __construct(
        private Engine $templates,
        private CharacterRepository $characters
    ) {}

    public function handle(ServerRequestInterface $request): ResponseInterface
    {
        $params = $request->getQueryParams();
        $search = $params['search'] ?? '';

        if ($search !== '') {
            $character = $this->characters->search(['name' => $search])[0] ?? null;
            $message = "Não foi encontrado nenhum personagem com nome: '{$search}'.";
        } else {
            $character = $this->characters->findById($params['id'] ?? '');
            $message = 'Esse personagem não existe.';
        }

        if ($character === null) {
            return new Response(404, [], $this->templates->render('error404', ['message' => $message]));
        }

        $house = strtolower($character->house) ?: 'sem-casa';

        return new Response(200, [], $this->templates->render('character', [
            'character' => $character,
            'house'     => $house,
            'houseName' => HouseDetailController::HOUSES[$house] ?? 'Sem casa',
        ]));
    }
}
