<?php

/*----- contient l'ensemble des routes de l'application -----*/

const ROUTES = [
    'first_login' => [
        'controller' => app\controller\UserController::class,
        'method' => 'first_login_form'
    ],

    'login' => [
        'controller' => app\controller\UserController::class,
        'method' => 'login_form'
    ],

    'first_register' => [
        'controller' => app\controller\UserController::class,
        'method' => 'first_register_form'
    ],

    'register' => [
        'controller' => app\controller\UserController::class,
        'method' => 'register_form'
    ],

    'accueil' => [
        'controller' => app\controller\AccueilController::class,
        'method' => 'accueil'
    ],

    'first_video_encoding' => [
        'controller' => app\controller\MediaController::class,
        'method' => 'firstEncode'
    ],

    'video_encoding' => [
        'controller' => app\controller\MediaController::class,
        'method' => 'encode'
    ],
    
    'videoList' => [
        'controller' => app\controller\MediaController::class,
        'method' => 'videoList'
    ]
    
];
