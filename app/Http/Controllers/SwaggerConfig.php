<?php

namespace App\Http\Controllers;

use OpenApi\Attributes as OA;

#[OA\Info(
    version: "1.0.0",
    title: "Mi Tienda Online API",
    description: "API REST para gestión de tienda Vue + Laravel"
)]
#[OA\Server(
    url: "http://localhost:8000",
    description: "Servidor API Principal"
)]
#[OA\SecurityScheme(
    securityScheme: "bearerAuth",
    type: "http",
    scheme: "bearer",
    bearerFormat: "sanctum-token"
)]
class SwaggerConfig
{
    // Con esta sintaxis nativa de PHP 8, Swagger no tiene excusa para fallar.
}