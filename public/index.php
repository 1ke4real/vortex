<?php
require __DIR__ . '/../vendor/autoload.php';
use Symfony\Component\HttpFoundation\Request;
use App\Kernel;

$kernel = new Kernel(Request::createFromGlobals());
$response = $kernel->handle();
$response->send();
