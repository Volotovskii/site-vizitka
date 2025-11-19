<?php
class Controller_Contact extends Controller
{
    public function __construct()
    {
        return parent::__construct();
        //модель
    }
    function action_index()
    {
        $this->view->generate('contact/contact_view.twig', 'template_view.twig', [
            'title' => 'Контакты',
            'email' => 'test@test.ru',
            'phone' => '+7 (999) 999-99-99'
        ]);
    }
}
