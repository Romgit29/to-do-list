<?php

namespace App\Http\Controllers;


use OpenApi\Attributes as OA;

#[OA\Info(
    version: "1.0.0",
    description: "Документация для API",
    title: "API"
)]
abstract class Controller
{
    //
}
