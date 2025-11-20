<?php

namespace App\Http\Controllers;

use Illuminate\Http\Response;

class SpaController extends Controller
{
    public function __invoke()
    {
        $path = base_path('public/_vue/index.html');

        if (!file_exists($path)) {
            app('Illuminate\Contracts\Routing\ResponseFactory')
                ->abort(400, 'Make sure to run npm run build!');
        }

        return new Response(
            file_get_contents($path),
            200,
            ['Content-Type' => 'text/html']
        );
    }
}
