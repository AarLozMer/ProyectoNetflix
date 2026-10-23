<?php
    include_once "./vendor/autoload.php";
use Ciclost\Proyecto1\Controllers\UserController;
use Dotenv\Dotenv;
use Phroute\Phroute\RouteCollector;
use Phroute\Phroute\Exception\HttpRouteNotFoundException;


    // Herramienta para cargar las variables de entorno
    $dotenv = Dotenv::createImmutable(__DIR__);
    $dotenv->load();


    $router = new RouteCollector();

    // Rutas de usuario
    $router->get('/register', [UserController::class, 'create']);
    $router->get('/user/{id}/edit', [UserController::class, 'edit']);
    $router->get('/user', [UserController::class, 'index']);
    $router->get('/user/{id}', [UserController::class, 'show']);
    $router->post('/user', [UserController::class, 'store']);
    $router->put('/user/{id}', [UserController::class, 'update']);
    $router->delete('/user/{id}', [UserController::class, 'destroy']);




    // Rutas de ejemplo
    $router -> get('/', function () {
        return include_once "app/Views/frontend/indexFrontend.php";
    });
    $router -> get('/admin', function () {
        return include_once "app/Views/admin.index.php";
    });

    $router-> get('/obtener-pass', function () {
        include_once "ejemplos/funciones.php";
        echo create_pass();
    });

    $router-> get('/add-movie', function (){
       include_once "app/Views/backend/admin.movie.new.php";
    });
    $router-> post('/ver-pelicula', function () {
        // Que hacemos con los datos de la pelicula
        var_dump($_POST);
        manageFiles($_FILES);
    });

    $dispatcher = new Phroute\Phroute\Dispatcher($router->getData());

    try {
        $response = $dispatcher->dispatch($_SERVER['REQUEST_METHOD'], parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH));

    } catch (HttpRouteNotFoundException $e) {
        $response = "Eres mu tonto";
    }
    // Print out the value returned from the dispatched function
    echo $response;
?>
