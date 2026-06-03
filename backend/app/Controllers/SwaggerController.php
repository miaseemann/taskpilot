<?php

namespace App\Controllers;

use OpenApi\Generator;

class SwaggerController extends BaseController
{
    public function index()
    {
        return view('swagger/index');
    }

    public function json()
    {
        $openapi = (new Generator())->generate([
            APPPATH . 'Controllers',
        ]);

        return $this->response
            ->setContentType('application/json')
            ->setBody($openapi->toJson());
    }
}