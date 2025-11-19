<?php
require_once __DIR__ . '/../vendor/autoload.php';

require_once 'core/model.php';
require_once 'core/view.php';
require_once 'core/controller.php';
include_once 'core/route.php';
//var_dump('bootstrap GET',$_GET);
Route::start();