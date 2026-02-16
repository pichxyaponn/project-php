<?php

use Core\Router;

$router = new Router();

$router->get('/', 'HomeController@index');
$router->get('/CH4-SFW', 'PageController@ch4sfw');
$router->get('/CH5-SFWG', 'PageController@ch5sfwg');
$router->get('/CH6-SFWGJ', 'PageController@ch6sfwgj');
$router->get('/CH6-SFWGJ-THREE-TABLE-1', 'PageController@ch6sfwgj3t1');
$router->get('/CH6-SFWGJ-THREE-TABLE-2', 'PageController@ch6sfwgj3t2');
$router->get('/CH6-SFWGJ-FOUR-TABLE-1', 'PageController@ch6sfwgj4t1');
$router->get('/CH6-SFWGJ-FOUR-TABLE-2', 'PageController@ch6sfwgj4t2');

return $router;
