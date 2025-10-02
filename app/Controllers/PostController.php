<?php

namespace App\Controllers;

use Somecode\Framework\Http\Response;

class PostController
{
    public function show(int $id): Response
    {
        $content = "<h1>Text post number - {$id}!!!</h1>";
        return new Response($content);
    }
}