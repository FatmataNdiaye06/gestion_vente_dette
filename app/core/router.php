<?php

$routes =[
    '/'=>[
        'controller'=>'VenteController',
        'action'=>'dashboardVente'
    ]

];

    $uri = parse_url($_SERVER['REQUEST_URI'],PHP_URL_PATH);
    $route=$routes[$uri]??$routes['/'];

    $controller=$route['controller'];

    $action=$route['action'];

    if(file_exists(PATHBASE."/app/controllers/".$controller.".php")){
        require_once(PATHBASE."/app/controllers/".$controller.".php");

        if(function_exists($action)){
            $action();
        }
    }
    else{
        http_response_code(404);
        echo "Page not found";
    }
    
