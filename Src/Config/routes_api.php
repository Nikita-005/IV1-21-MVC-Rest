<?php

return [
    '~^articles/(\d+)$~' => [\Src\Controllers\Api\ArticlesApiController::class,  'GET' =>'view', 'DELETE' => 'delete','OPTIONS' => 'options'],
     '~^articles$~' => [\Src\Controllers\Api\ArticlesApiController::class,  'GET' =>'all', 'POST' => 'add'],
    '~^users/login$~' => [\Src\Controllers\Api\UsersApiController::class, 'POST' =>'login'],
    '~^users/login/free$~' => [\Src\Controllers\Api\UsersApiController::class, 'GET' =>'loginFree'],
    '~^users$~' => [\Src\Controllers\Api\UsersApiController::class, 'GET' =>'user'],
];