<?php

namespace App\Http;

use OpenApi\Attributes as OAT;



/**
 * @OAT\Info(
 *     title="Olympic Management System API",
 *     version="1.0.0",
 *     description="API RESTful pour la gestion des Jeux Olympiques de la Jeunesse Dakar 2026",
 *     @OAT\Contact(
 *         email="adioukane@gmail.com"
 *     )
 * )
 * @OAT\Server(
 *     url=L5_SWAGGER_CONST_HOST,
 *     description="Serveur API Principal"
 * )
 */
class ApiInfo
{
    // Cette classe ne contient aucune méthode, elle sert uniquement à stocker les annotations
}
