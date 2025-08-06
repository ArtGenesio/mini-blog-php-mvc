<?php
namespace Core;

class View
{
    public static function render(string $template, array $data = []) {
        extract($data);

        // Ścieżka bazowa do katalogu src/View
        $basePath = dirname(__DIR__, 2) . '/src/View/';

        include $basePath . 'Partials/Header.php';
        include $basePath . $template . '.php';
        include $basePath . 'Partials/Footer.php';
    }
}
