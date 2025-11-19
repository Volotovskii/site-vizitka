<?php
class Controller_About extends Controller
{

    //проверить надо ли 
    public function __construct()
    {
        return parent::__construct();
        //модель
    }

    function action_index()
    {
        //var_dump('action_contact');
        $this->view->generate('about/about_view.twig', 'template_view.twig', [
            'title' => 'О нас',
            'content' => 'Оптовый поставщик табачных изделий от ведущих мировых производителей.'
        ]);
    }
}
