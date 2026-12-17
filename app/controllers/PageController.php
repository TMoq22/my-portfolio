<?php

class PageController
{
    public function __construct(private PDO $pdo)
    {
    }

    public function home(): void
    {
        //require __DIR__ . '/../views/home/home.php';
        render('home','home', ['title'=>'Titouan Moquet | Étudiant & Développeur Full-Stack Junior (Bretagne)']);
    }

    public function about(): void
    {
        //require __DIR__ . '/../views/pages/about.php';
        render('pages','about', ['title'=>'À Propos']);
    }

    public function legal(): void
    {
        //require __DIR__ . '/../views/pages/legal.php';
        render('pages','legal', ['title'=>'Mentions légales']);
    }
}