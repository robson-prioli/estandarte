<?php

namespace Mvc\Controller;

use Mvc\Repository\CharacterRepository;
use Nyholm\Psr7\Response;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface;
use Psr\Http\Server\RequestHandlerInterface;

class CharacterApiController implements RequestHandlerInterface
{

    public function __construct(
        private CharacterRepository $characters
    ) {}

    public function handle(ServerRequestInterface $request): ResponseInterface
    {
        $characters = $this->characters->search($request->getQueryParams());
        if (empty($characters)) {
            return new Response(404, ['Content-Type' => 'application/json'], json_encode(['message' => 'not found']));
        }

        return new Response(200, ['Content-Type' => 'application/json'], json_encode($characters));
    }
}
