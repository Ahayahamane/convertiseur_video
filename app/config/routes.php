<?php

/*----- contient l'ensemble des routes de l'application -----*/

const ROUTES = [

    /*----- Routes UserController -----*/

    'firstLogin' => [
        'controller' => app\controller\UserController::class,
        'method' => 'firstLoginForm',
        'auth' => false
    ],

    'login' => [
        'controller' => app\controller\UserController::class,
        'method' => 'loginForm',
        'auth' => false
    ],

    'firstRegister' => [
        'controller' => app\controller\UserController::class,
        'method' => 'firstRegisterForm',
        'auth' => false
    ],

    'register' => [
        'controller' => app\controller\UserController::class,
        'method' => 'registerForm',
        'auth' => false
    ],

    'resetPassword' => [
        'controller' => app\controller\UserController::class,
        'method' => 'resetPassword',
        'auth' => false
    ],

    'firstChangePassword' => [
        'controller' => app\controller\UserController::class,
        'method' => 'firstChangePassword',
        'auth' => false
    ],

    'changePassword' => [
        'controller' => app\controller\UserController::class,
        'method' => 'changePassword',
        'auth' => false
    ],

    'logout' => [
        'controller' => app\controller\UserController::class,
        'method' => 'logout',
        'auth' => true
    ],

    /*----- Routes AccueilController -----*/

    'accueil' => [
        'controller' => app\controller\AccueilController::class,
        'method' => 'accueil',
        'auth' => true
    ],

    /*----- Routes MediaController -----*/

    'firstVideoEncoding' => [
        'controller' => app\controller\MediaController::class,
        'method' => 'firstEncode',
        'auth' => true
    ],

    'videoEncoding' => [
        'controller' => app\controller\MediaController::class,
        'method' => 'encode',
        'auth' => true
    ],

    'videoList' => [
        'controller' => app\controller\MediaController::class,
        'method' => 'videoList',
        'auth' => true
    ],

    'firstUpdateMedia' => [
        'controller' => app\controller\MediaController::class,
        'method' => 'firstUpdateMedia',
        'auth' => true
    ],

    'updateMedia' => [
        'controller' => app\controller\MediaController::class,
        'method' => 'updateMedia',
        'auth' => true
    ],

    'deleteMedia' => [
        'controller' => app\controller\MediaController::class,
        'method' => 'deleteMedia',
        'auth' => true
    ]

];
