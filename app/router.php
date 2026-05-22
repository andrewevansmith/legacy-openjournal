<?php

require 'libraries/functions.php';
require 'libraries/singleton.php';
require 'libraries/errorhandler.php';
require "libraries/database.php";
require "libraries/htmlhelper.php";
require 'pagebuilder.php';
require 'model.php';
require 'controller.php';

$errorhandler = ErrorHandler::get_instance();
$controller = Controller::get_instance();

$params = explode("/", $_SERVER['REQUEST_URI']);  
array_shift($params);
array_shift($params);

$method = $params[0];

if ($method == "") 
    $controller->index(); 

else if(!method_exists("Controller", $method))
	$errorhandler->show_error("404", "This page cannot be found, sorry!");

else 
{
	array_shift($params);
	if (count($params) > 0) call_user_func_array(array($controller, $method), $params);
	else call_user_func_array(array($controller, $method), array());
}
