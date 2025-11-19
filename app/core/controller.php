<?php 

class Controller{

    public $model;
    public $view;

    function __construct()
    {
        //будет использоваться для генерации представлений
        $this->view = new View();    
    }


}