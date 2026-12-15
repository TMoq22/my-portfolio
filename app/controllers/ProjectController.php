<?php
// controllers/ProjectController.php

class ProjectController
{
    public function __construct(private PDO $pdo)
    {
    }

    public function index():void 
    {
        $projects = (new ProjectRepository($this->pdo))->findAll();
        render('projects','project_list', ['projects' => $projects]);
    }
}