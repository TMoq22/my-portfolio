<?php

require_once __DIR__ . '/Project.php';

class ProjectRepository
{
    public function __construct(private PDO $pdo)
    {
    }

    /**
     * Récupère tous les projets (épinglés en premier, puis selon display_order)
     * @return Project[]
     */
    public function findAll(): array
    {
        $stmt = $this->pdo->query('
            SELECT * FROM projects 
            ORDER BY is_pinned DESC, display_order ASC
        ');
        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $projects = [];
        foreach ($rows as $row) {
            $project = Project::fromArray($row);
            $this->fetchInfo($project);
            $projects[] = $project;
        }

        return $projects;
    }

    /**
     * Récupère un projet unique par son slug (ex: 'portfolio')
     */
    public function findBySlug(string $slug): ?Project
    {
        $stmt = $this->pdo->prepare('SELECT * FROM projects WHERE slug = :slug');
        $stmt->execute(['slug' => $slug]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$row) {
            return null;
        }

        $project = Project::fromArray($row);
        $this->fetchInfo($project);

        return $project;
    }

    /**
     * Charge les technologies, liens et images d'un objet Project
     */
    private function fetchInfo(Project $project): void
    {
        // 1. Technologies
        $stmtTech = $this->pdo->prepare('
            SELECT t.name FROM technologies t
            JOIN project_technologies pt ON pt.technology_id = t.id
            WHERE pt.project_id = :id
        ');
        $stmtTech->execute(['id' => $project->id]);
        $project->technologies = $stmtTech->fetchAll(PDO::FETCH_COLUMN);

        // 2. Liens
        $stmtLinks = $this->pdo->prepare('SELECT * FROM project_links WHERE project_id = :id');
        $stmtLinks->execute(['id' => $project->id]);
        $project->links = $stmtLinks->fetchAll(PDO::FETCH_ASSOC);

        // 3. Images triées
        $stmtImages = $this->pdo->prepare('
            SELECT * FROM project_images 
            WHERE project_id = :id 
            ORDER BY sort_order ASC
        ');
        $stmtImages->execute(['id' => $project->id]);
        $project->images = $stmtImages->fetchAll(PDO::FETCH_ASSOC);
    }
}