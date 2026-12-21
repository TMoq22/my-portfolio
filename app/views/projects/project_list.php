<main class="projects-list">
    <nav aria-label="Breadcrumb" class="breadcrumb">
        <ol>
            <li>
                <a href="/" class="link">Accueil</a>
            </li>
            <li>
                <a href="/projets" aria-current="page" class="link">Projets
                </a>
            </li>
        </ol>
    </nav>
    <?php if ($projects): ?>
        <section class="projects-container">
            <?php foreach ($projects as $project): ?>
                <article class="project-card">
                    <?php if ($project): ?>
                        <span class="badge" style="background-color: <?php echo htmlspecialchars($project->typeColor); ?>">
                            <?php echo htmlspecialchars($project->type); ?>
                        </span>

                        <h1>
                            <?php echo htmlspecialchars($project->title); ?>
                        </h1>

                        <div class="project-description">
                            <?php echo $project->getDescriptionHtml(); ?>
                        </div>

                        <div class="project-links">
                            <?php foreach ($project->getMainLinks() as $link): ?>
                                <a href="<?php echo htmlspecialchars($link['url']) ?>" <?php !empty($link['open_blank']) ? 'target="_blank" rel="noopener noreferrer"' : '' ?>>
                                    <?php echo htmlspecialchars($link['label']); ?>
                                </a>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </article>
            <?php endforeach; ?>
        </section>

    <?php else: ?>
        <p>Aucun projets disponibles</p>
    <?php endif; ?>
</main>