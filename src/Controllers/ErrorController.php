<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Response;

class ErrorController extends Controller
{
    public function notFound(): void
    {
        Response::status(404);
        $this->render('errors/404');
    }

    public function forbidden(): void
    {
        Response::status(403);
        $this->render('errors/403');
    }
}
