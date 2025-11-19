<?php
// class View
// {
//     private $twig;

//     public function __construct()
//     {
   
//         $loader = new \Twig\Loader\FilesystemLoader('app/views');
//         $this->twig = new \Twig\Environment($loader, [
//             'cache' => false, // отключаем кэш для разработки
//             'debug' => true,
//         ]);
//     }

//     public function generate($content_view, $template_view, $data = [])
//     {
//         $template = $this->twig->load($template_view);
//         echo $template->render(array_merge([
//             'content_view' => $content_view,
//             'base_url' => 'http://' . $_SERVER['HTTP_HOST'] . dirname($_SERVER['SCRIPT_NAME']) . '/',
//         ], $data));
//     }
// }



class View {
    private $twig;

    public function __construct() {
        // Путь к папке с шаблонами
        $loader = new \Twig\Loader\FilesystemLoader('app/views');

        $this->twig = new \Twig\Environment($loader, [
            'cache' => false,
            'debug' => true,
        ]);
    }

    public function generate($content_view, $template_view, $data = []) {
        // Загружаем шаблон-обёртку (template_view.twig)
        $template = $this->twig->load($template_view);

        // Передаём данные + content_view для вставки
        echo $template->render(array_merge([
            'content_view' => $content_view,
            'base_url' => 'http://' . $_SERVER['HTTP_HOST'] . dirname($_SERVER['SCRIPT_NAME']) . '/',
        ], $data));
    }
}