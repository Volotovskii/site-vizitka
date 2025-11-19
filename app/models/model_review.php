<?php
class Model_Reviews extends Model
{
    public function get_reviews()
    {
        // Имитация получения данных из базы данных
        return [
            [
                'name' => 'Иван Иванов',
                'rating' => 5,
                'comment' => 'Отличный табак!'
            ],
            [
                'name' => 'Мария Петрова',
                'rating' => 4,
                'comment' => 'Хороший сайт, но есть небольшие недочеты.'
            ],
            [
                'name' => 'Петр Сидоров',
                'rating' => 5,
                'comment' => 'Всегда рад обращаться к этой компании!'
            ]
        ];
    }
}
