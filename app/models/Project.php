<?php

require_once __DIR__ . '/../libs/Parsedown.php';

class Project
{
    public ?int $id = null;
    public string $slug = '';
    public string $title = '';
    public string $type = '';
    public string $typeColor = '#333333';
    public string $coverImage = '';
    public string $summary = '';
    public ?string $description = null;
    public string $projectDate = '';
    public bool $isPinned = false;
    public int $displayOrder = 0;
    public ?string $createdAt = null;


    /** @var string[] Liste des noms de technologies*/
    public array $technologies = [];

    /** @var array[] Liste des liens */
    public array $links = [];

    /** @var array[] Liste des images*/
    public array $images = [];

    /**
     * Hydrate un objet Project à partir d'une ligne SQL (PDO::FETCH_ASSOC)
     */
    public static function fromArray(array $data): self
    {
        $project = new self();

        $project->id = isset($data['id']) ? (int) $data['id'] : null;
        $project->slug = $data['slug'] ?? '';
        $project->title = $data['title'] ?? '';
        $project->type = $data['type'] ?? '';
        $project->typeColor = $data['type_color'] ?? '#333333';
        $project->coverImage = $data['cover_image'] ?? '';
        $project->summary = $data['summary'] ?? '';
        $project->description = $data['description'] ?? null;
        $project->projectDate = $data['project_date'] ?? '';
        $project->isPinned = (bool) ($data['is_pinned'] ?? 0);
        $project->displayOrder = (int) ($data['display_order'] ?? 0);
        $project->createdAt = $data['created_at'] ?? null;

        // Si les relations ont déjà été chargées dans le tableau
        if (isset($data['technologies'])) {
            $project->technologies = $data['technologies'];
        }
        if (isset($data['links'])) {
            $project->links = $data['links'];
        }
        if (isset($data['images'])) {
            $project->images = $data['images'];
        }

        return $project;
    }

    /**
     * Convertit la description Markdown stockée en BDD vers du HTML sécurisé
     */
    public function getDescriptionHtml(): string
    {
        if (empty($this->description)) {
            return '';
        }

        $parsedown = new Parsedown();
        $parsedown->setSafeMode(true);
        $parsedown->setBreaksEnabled(true);

        return $parsedown->text($this->description);
    }

    public function getMainLinks(): array
    {
        return array_filter($this->links, fn(array $link) => !empty($link['is_main']));
    }

    public function getAdditionalLinks(): array
    {
        return array_filter($this->links, fn(array $link) => empty($link['is_main']));
    }
}