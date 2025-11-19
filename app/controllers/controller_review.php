<?php

class Controller_Review extends Controller
{
    public function __construct()
    {
        return parent::__construct();
        //модель
    }

    function action_index()
    {

        $review_model = new  Model_Reviews();
        $reviews = $review_model->get_reviews();


        $this->view->generate('review/reviews_view.twig', 'template_view.twig', [
            'title' => 'Отзывы',
            'reviews' => $reviews
        ]);
    }
}
