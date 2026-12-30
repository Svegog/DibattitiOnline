<?php

return [
    'login'    => ['POST' => ['AuthController', 'login']],
    'logout'   => ['POST' => ['AuthController', 'logout']],
    'sessione' => ['GET'  => ['AuthController', 'session']],

    'corsi' => ['GET' => ['CourseController', 'index']],
    'sedi'  => ['GET' => ['VenueController', 'index']],

    'dibattiti' => [
        'GET'  => ['DebateController', 'index'],
        'POST' => ['DebateController', 'store'],
    ],
    'dibattiti/miei'         => ['GET' => ['DebateController', 'mine']],
    'dibattiti/da-approvare' => ['GET' => ['DebateController', 'pending']],
    'dibattiti/{id}' => [
        'GET'    => ['DebateController', 'show'],
        'PUT'    => ['DebateController', 'update'],
        'DELETE' => ['DebateController', 'destroy'],
    ],
    'dibattiti/{id}/stato' => ['PUT' => ['DebateController', 'changeState']],
    'dibattiti/{id}/iscrizione' => [
        'POST'   => ['EnrollmentController', 'store'],
        'DELETE' => ['EnrollmentController', 'destroy'],
    ],

    'utenti'      => ['GET' => ['UserController', 'index']],
    'utenti/{id}' => ['PUT' => ['UserController', 'update']],

    'chat' => [
        'GET'    => ['ChatController', 'show'],
        'POST'   => ['ChatController', 'store'],
        'DELETE' => ['ChatController', 'destroy'],
    ],
    'chat/messaggi' => ['POST' => ['ChatController', 'sendMessage']],
];
