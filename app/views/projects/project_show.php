<main class="project-details">
    <article class="project-detail">
        <span class="badge" style="background-color: <?php htmlspecialchars($project->typeColor) ?>">
            <?php htmlspecialchars($project->type) ?>
        </span>

        <h1><?php htmlspecialchars($project->title) ?></h1>

        <div class="project-description">
            <?php $project->getDescriptionHtml() ?>
        </div>

        <div class="project-links">
            <?php foreach ($project->getMainLinks() as $link): ?>
                <a href="<?php htmlspecialchars($link['url']) ?>" <?php !empty($link['open_blank']) ? 'target="_blank" rel="noopener noreferrer"' : '' ?>>
                    <?php htmlspecialchars($link['label']) ?>
                </a>
            <?php endforeach; ?>
        </div>
    </article>
</main>