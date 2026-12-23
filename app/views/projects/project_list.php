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
            <div class="page-title">
                <h1>Mes projets :</h1>
                <p>Vous trouverez ici la plupart de mes projets univertaire et personnel.</p>
            </div>

            <?php foreach ($projects as $project): ?>
                <article class="project-card">
                    <?php if ($project): ?>
                        <div class="project-image">
                            <img src="/assets/projects-images/<?php echo htmlspecialchars($project->coverImage); ?>" alt="Image de couverture du projet : <?php echo htmlspecialchars($project->title);?>">

                        </div>

                        <div class="project-content">
                            <div class="project-top">
                                <div class="project-head">
                                    <h2 class="title">
                                        <?php echo htmlspecialchars($project->title); ?>
                                    </h2>
                                    <span class="badge">
                                        <?php echo htmlspecialchars($project->type); ?>
                                        &#8226;
                                        <?php echo htmlspecialchars($project->projectDate); ?>
                                    </span>
                                </div>

                                <div class="project-summary">
                                    <?php echo $project->summary; ?>
                                </div>
                            </div>

                            <div class="project-links">
                                <a href="/projets/<?php echo htmlspecialchars($project->slug); ?>" class="btn"><span>Voir</span><svg
                                        xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"
                                        stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                        class="lucide lucide-arrow-up-right preview-icon">
                                        <path d="M7 7h10v10" />
                                        <path d="M7 17 17 7" />
                                    </svg>
                                </a>
                            </div>
                        </div>
                        <?php print_r($project);?>
                    <?php endif; ?>
                </article>
            <?php endforeach; ?>
        </section>

    <?php else: ?>
        <p>Aucun projets disponibles</p>
    <?php endif; ?>
</main>