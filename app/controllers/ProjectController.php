<?php
// controllers/ProjectController.php

class ProjectController
{
    public function __construct(private PDO $pdo)
    {
    }

    public function index(): void
    {
        $projects = (new ProjectRepository($this->pdo))->findAll();
        render('projects', 'project_list', ['title' => 'Projets', 'projects' => $projects]);
    }

    public function details(string $slug): void
    {
        $project = (new ProjectRepository($this->pdo))->findBySlug($slug);
        render('projects', 'project_show', ['title' => "Projets", 'project' => $project]);
    }
}