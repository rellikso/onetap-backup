<?php

namespace App\Http\Controllers;

use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Routing\Controller as BaseController;
use OpenApi\Attributes as OA;

#[OA\Info(
    version: "1.0.0",
    title: "OneTap API Documentation",
    description: "Team Lead API",
    contact: new OA\Contact(
        email: "maxopenstudio@gmail.com"
    ),
    license: new OA\License(
        name: "MIT",
        url: "https://opensource.org/licenses/MIT"
    )
)]
class Controller extends BaseController
{
    use AuthorizesRequests, ValidatesRequests;
}
