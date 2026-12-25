<?php

return [
    'GET|/' => \Mvc\Controller\HousesListController::class,
    'GET|/house' => \Mvc\Controller\HouseDetailController::class,
    'GET|/character' => \Mvc\Controller\CharacterController::class,
    'GET|/api/characters' => \Mvc\Controller\CharacterApiController::class,
];
