<?php

/** @var \Laravel\Lumen\Routing\Router $router */

/*
|--------------------------------------------------------------------------
| Application Routes
|--------------------------------------------------------------------------
|
| Here is where you can register all of the routes for an application.
| It is a breeze. Simply tell Lumen the URIs it should respond to
| and give it the Closure to call when that URI is requested.
|
*/

// Everything that needs the api prefix
$router->group(['prefix' => 'api'], function () use ($router) { 
    $router->get('/score', 'Bt\\ScoreController@index');
    $router->post('/score', 'Bt\\ScoreController@store');

    $router->get('/products', 'Bt\\ProductController@index');
    $router->get('/products/active', 'Bt\\ProductController@active');
    $router->get('/products/{id}', 'Bt\\ProductController@show');
    $router->post('/products', 'Bt\\ProductController@store');
    $router->patch('/products/{id}', 'Bt\\ProductController@update');
    $router->delete('/products/{id}', 'Bt\\ProductController@destroy');
    
    $router->get('/agents', 'Bt\\AgentController@index');
    $router->get('/agents/active', 'Bt\\AgentController@active');
    $router->get('/agents/{id}', 'Bt\\AgentController@show');
    $router->post('/agents', 'Bt\\AgentController@store');
    $router->patch('/agents/{id}', 'Bt\\AgentController@update');
    $router->delete('/agents/{id}', 'Bt\\AgentController@destroy');
});

// Everything else gets served by the frontend
$router->get('/{path:.*}', SpaController::class);


/*$router->get('/', function () use ($router) {
    return $router->app->version();
});*/