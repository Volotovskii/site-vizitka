<?php 
//Общий класс для всего моделей реализовываем общий метод для многих где исполуется один и тот же  
//
//
//

//Подключим bd для всех моделей
//include_once 'DB';

class Model
{
    public $string;
    protected $db;


    public function __construct()
    {
        //$this -> $db = new DataBase();
        $this->string = "MVC + PHP = Awesome!";
    }
}