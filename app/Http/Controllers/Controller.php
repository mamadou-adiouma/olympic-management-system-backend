<?php

namespace App\Http\Controllers;

use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Routing\Controller as BaseController;
use OpenApi\Attributes as OAT;

/**
 * @OAT\Info(            
 *      title="olympic-management-system",
 *      version="1.0.0",
 *      description="API RESTful avec Swagger pour la gestion des Jeux Olympiques de la Jeunesse Dakar 2026",
 *      @OAT\Contact(    
 *          email="adioukane@gmail.com"
 *      )
 * )
 *
 * @OAT\Server(          
 *      url=L5_SWAGGER_CONST_HOST,
 *      description="Serveur API Principal"
 * )
 */
class Controller extends BaseController
{
    use AuthorizesRequests, ValidatesRequests;
}
