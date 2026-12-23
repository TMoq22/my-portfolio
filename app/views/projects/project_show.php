<?php
$galleryImages = $project ? $project->images : [];
$coverIsInGallery = false;

if ($project && $project->coverImage !== '') {
    foreach ($galleryImages as $image) {
        if (($image['filename'] ?? '') === $project->coverImage) {
            $coverIsInGallery = true;
            break;
        }
    }

    if (!$coverIsInGallery) {
        array_unshift($galleryImages, [
            'filename' => $project->coverImage,
            'alt_text' => 'Couverture du projet ' . $project->title,
        ]);
    }
}
?>
<main class="project-details">
    <?php if (!$project): ?>
        <p class="project-not-found">Le projet n'est pas disponible ou n'existe pas.</p>
    <?php else: ?>
        <nav aria-label="Breadcrumb" class="breadcrumb">
            <ol>
                <li>
                    <a href="/" class="link">Accueil</a>
                </li>
                <li>
                    <a href="/projets" class="link">Projets</a>
                </li>
                <li>
                    <a href="<?php echo htmlspecialchars($_SERVER['REQUEST_URI']); ?>" aria-current="page"
                        class="link"><?php echo htmlspecialchars($project->title);?></a>
                </li>
            </ol>
        </nav>

        <section class="project-detail">
            <div class="project-detail__header">
                <div class="box">
                    <h1><?php echo htmlspecialchars($project->title); ?></h1>
                </div>
                <div class="box">
                    <span class="badge">
                        <?php echo htmlspecialchars($project->type); ?>
                        &#8226;
                        <?php echo htmlspecialchars($project->projectDate); ?>
                    </span>
                </div>
            </div>

            <?php if ($project->technologies): ?>
                <div class="project-technologies">
                    <h2>Technologies utilisées</h2>
                    <ul class="project-technologies__list">
                        <?php
                        $technologyLabels = [
                            'c' => 'C',
                            'css' => 'CSS',
                            'github' => 'GitHub',
                            'html' => 'HTML',
                            'js' => 'JavaScript',
                            'php' => 'PHP',
                            'py' => 'Python',
                            'scss' => 'SCSS',
                            'sqlite' => 'SQLite',
                        ];
                        ?>
                        <?php foreach ($project->technologies as $technology): ?>
                            <?php $technologyLabel = $technologyLabels[$technology] ?? ucfirst($technology); ?>
                            <li class="project-technologies__item">
                                <img
                                    src="/assets/tech/<?php echo htmlspecialchars($technology); ?>.svg"
                                    alt="<?php echo htmlspecialchars($technology); ?>"
                                    loading="lazy"
                                >
                                <span><?php echo htmlspecialchars($technologyLabel); ?></span>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>

            <?php if ($project->description): ?>
                <div class="project-description">
                    <h2>Description</h2>
                    <div class="project-description__content">
                        <?php echo $project->getDescriptionHtml(); ?>
                    </div>
                </div>
            <?php endif; ?>

            <?php if ($project->links): ?>
                <nav class="project-links" aria-label="Liens du projet">
                    <h2>Liens du projet</h2>
                    <div class="project-links__list">
                        <?php foreach ($project->links as $link): ?>
                            <a
                                class="btn project-link"
                                href="<?php echo htmlspecialchars($link['url']); ?>"
                                <?php if (!empty($link['open_blank'])): ?> 
                                    target="_blank" rel="noopener noreferrer"
                                <?php endif; ?>
                            >
                                <?php echo htmlspecialchars($link['label']); ?>
                            </a>
                        <?php endforeach; ?>
                    </div>
                </nav>
            <?php endif; ?>

                <?php if ($galleryImages): ?>
                    <?php
                    $firstImage = $galleryImages[0];
                    $firstImageAlt = !empty($firstImage['alt_text'])
                        ? $firstImage['alt_text']
                        : $project->title . ' - image 1';
                    ?>
                    <div
                        class="project-gallery"
                        data-project-gallery
                        role="region"
                        aria-label="Galerie d’images de <?php echo htmlspecialchars($project->title); ?>"
                        <?php if (count($galleryImages) > 1): ?>
                            tabindex="0"
                            aria-keyshortcuts="ArrowLeft ArrowRight Home End"
                        <?php endif; ?>
                    >
                    <div class="project-gallery__stage">
                        <img
                            src="/assets/projects-images/<?php echo htmlspecialchars($firstImage['filename']); ?>"
                            alt="<?php echo htmlspecialchars($firstImageAlt); ?>"
                            data-gallery-image
                        >
                    </div>

                    <?php if (count($galleryImages) > 1): ?>
                        <div class="project-gallery__controls">
                            <button type="button" class="project-gallery__nav" data-gallery-prev aria-label="Image précédente">
                                <svg aria-hidden="true" viewBox="0 0 24 24">
                                    <path d="m15 18-6-6 6-6" />
                                </svg>
                            </button>
                            <p class="project-gallery__status" data-gallery-status aria-live="polite" aria-atomic="true">
                                Image 1 sur <?php echo count($galleryImages); ?>
                            </p>
                            <button type="button" class="project-gallery__nav" data-gallery-next aria-label="Image suivante">
                                <svg aria-hidden="true" viewBox="0 0 24 24">
                                    <path d="m9 18 6-6-6-6" />
                                </svg>
                            </button>
                        </div>

                        <div class="project-gallery__thumbnails" role="group" aria-label="Choisir une image">
                            <?php foreach ($galleryImages as $index => $image): ?>
                                <?php
                                $imageAlt = !empty($image['alt_text'])
                                    ? $image['alt_text']
                                    : $project->title . ' - image ' . $index + 1;
                                ?>
                                <button
                                    type="button"
                                    class="project-gallery__thumbnail"
                                    data-gallery-select
                                    data-gallery-src="/assets/projects-images/<?php echo htmlspecialchars($image['filename']); ?>"
                                    data-gallery-alt="<?php echo htmlspecialchars($imageAlt); ?>"
                                    aria-label="Afficher l’image <?php echo $index + 1; ?> : <?php echo htmlspecialchars($imageAlt); ?>"
                                    aria-pressed="<?php echo $index === 0 ? 'true' : 'false'; ?>"
                                >
                                    <img
                                        src="/assets/projects-images/<?php echo htmlspecialchars($image['filename']); ?>"
                                        alt=""
                                        loading="lazy"
                                    >
                                </button>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>
            <?php endif; ?>
        </section>
    <?php endif; ?>
</main>
