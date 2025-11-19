<?php

class Route
{

    public static function start()
    {
        $url = isset($_GET['url']) ? $_GET['url'] : 'Main/index';
        $routes = explode('/', $url);

        //стандартное значение для дефолтного вывода страницы
        $action_name = 'index';

        if (!empty($routes[0])) {
            $controller_name = $routes[0];
        }

        // получаем имя действия
        if (!empty($routes[1])) {
            $action_name = $routes[1];
        }
        
        
        

        $model_name = 'Model_' . ucfirst($controller_name);

        $controller_name = 'Controller_' . ucfirst($controller_name);
        $action_name = 'action_' . $action_name;

        // подцепляем файл с классом модели (файла модели может и не быть)
        $model_file = strtolower($model_name) . '.php';
        $model_path = "app/models/" . $model_file;
        //существует ли указанный файл
        if (file_exists($model_path)) {
            //include "app/models/" . $model_file;
            include __DIR__ . '/../models/'   . $model_file;
        }

        // подцепляем файл с классом контроллера
        $controller_file = strtolower($controller_name) . '.php';

        $controller_path = __DIR__ . '/../controllers/' . $controller_file;

        if (file_exists($controller_path)) {
            //var_dump('$controller_file', $controller_file);

            include __DIR__ . '/../controllers/'  . $controller_file;
        } else {
            Route::ErrorPage404();
        }

        // создаем контроллер
        // по классуи проверяем его метод
        $controller = new $controller_name;
        $action = $action_name;

        if (method_exists($controller, $action)) {
            // вызываем действие контроллера
            $controller->$action();
        } else {
            Route::ErrorPage404();
        }
    }

    public static function ErrorPage404()
    {
        //$host = 'http://' . $_SERVER['HTTP_HOST'] . '/';
        //header('HTTP/1.1 404 Not Found');
        //header("Status: 404 Not Found");
        header('Location: /site-vizitka');
        exit();
    }
}
