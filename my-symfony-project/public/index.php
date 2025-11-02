<?php

use Symfony\Component\Dotenv\Dotenv;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;

require dirname(__DIR__).'/vendor/autoload.php';

$dotenv = new Dotenv();
$dotenv->load(dirname(__DIR__).'/.env');

$request = Request::createFromGlobals();
$response = (new App\Kernel($_SERVER['APP_ENV'], (bool) $_SERVER['APP_DEBUG']))->handle($request);
$response->send();