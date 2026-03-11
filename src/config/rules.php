<?php

declare(strict_types=1);

return [
    'GET /' => 'index/index',
    'POST /links' => 'link/create',
    'GET /links/<id:(\d+)>' => 'link/get-one',
    'GET /r/<shortLink>' => 'redirect/redirect',
];
