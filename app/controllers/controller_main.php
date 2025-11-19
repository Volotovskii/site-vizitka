<?php

class Controller_Main extends Controller
{


    public function __construct()
    {
        return parent::__construct();
        //модель
    }

    function action_index()
    {
        $this->view->generate('main/main_view.twig', 'template_view.twig', [
            'title' => 'Главная',
            'content' => 'Добро пожаловать на сайт-визитку!'
        ]);
    }
}
