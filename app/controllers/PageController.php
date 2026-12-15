<?php

class PageController
{
    public function __construct(private PDO $pdo)
    {
    }

    public function home(): void
    {
        //require __DIR__ . '/../views/home/home.php';
        render('home','home', []);
    }

    public function about(): void
    {
        //require __DIR__ . '/../views/pages/about.php';
        render('pages','about', []);
    }

    public function legal(): void
    {
        //require __DIR__ . '/../views/pages/legal.php';
        render('pages','legal', []);
    }
}