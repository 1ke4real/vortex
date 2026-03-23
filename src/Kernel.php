<?php
namespace App;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;

class Kernel
{
    /**
     * @var Request
     */
    private $request;

    public function __construct(
        Request $requestStack
    )
    {
        $this->request = $requestStack;
    }
    public function handle()
    {
        $path = $this->request->getPathInfo();

        if ($path === '/') {
            return new Response('Hello, Vortex!');
        } elseif ($path === '/about') {
            return new Response('This is the about page.');
        } else {
            return new Response('Page not found.', 404);
        }
    }

}