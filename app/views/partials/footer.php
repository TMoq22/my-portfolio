<?php
$currentYear = date('Y');
?>

<footer class="site-footer">
    <div class="footer-top">
        <div class="footer-cta">
            <h2 class="footer-headline">Envie d'en savoir plus ?</h2>
            <div class="footer-socials">
                <a href="https://github.com/TMoq22" target="_blank" rel="noopener noreferrer"
                    aria-label="Mon profil GitHub">
                    <svg xmlns="http://www.w3.org/2000/svg"
                        viewBox="0 0 640 640"><!--!Font Awesome Free v7.3.1 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license/free Copyright 2026 Fonticons, Inc.-->
                        <path
                            d="M280.5 426.5C214.5 418.5 168 371 168 309.5C168 284.5 177 257.5 192 239.5C185.5 223 186.5 188 194 173.5C214 171 241 181.5 257 196C276 190 296 187 320.5 187C345 187 365 190 383 195.5C398.5 181.5 426 171 446 173.5C453 187 454 222 447.5 239C463.5 258 472 283.5 472 309.5C472 371 425.5 417.5 358.5 426C375.5 437 387 461 387 488.5L387 540.5C387 555.5 399.5 564 414.5 558C505 523.5 576 433 576 321C576 179.5 461 64 319.5 64C178 64 64 179.5 64 321C64 432 134.5 524 229.5 558.5C243 563.5 256 554.5 256 541L256 501C249 504 240 506 232 506C199 506 179.5 488 165.5 454.5C160 441 154 433 142.5 431.5C136.5 431 134.5 428.5 134.5 425.5C134.5 419.5 144.5 415 154.5 415C169 415 181.5 424 194.5 442.5C204.5 457 215 463.5 227.5 463.5C240 463.5 248 459 259.5 447.5C268 439 274.5 431.5 280.5 426.5z" />
                    </svg>
                </a>
                <a href="https://www.linkedin.com/in/titouan-moquet/" target="_blank" rel="noopener noreferrer"
                    aria-label="Mon profil LinkedIn">
                    <svg xmlns="http://www.w3.org/2000/svg"
                        viewBox="0 0 640 640"><!--!Font Awesome Free v7.3.1 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license/free Copyright 2026 Fonticons, Inc.-->
                        <path
                            d="M160 96C124.7 96 96 124.7 96 160L96 480C96 515.3 124.7 544 160 544L480 544C515.3 544 544 515.3 544 480L544 160C544 124.7 515.3 96 480 96L160 96zM165 266.2L231.5 266.2L231.5 480L165 480L165 266.2zM236.7 198.5C236.7 219.8 219.5 237 198.2 237C176.9 237 159.7 219.8 159.7 198.5C159.7 177.2 176.9 160 198.2 160C219.5 160 236.7 177.2 236.7 198.5zM413.9 480L413.9 376C413.9 351.2 413.4 319.3 379.4 319.3C344.8 319.3 339.5 346.3 339.5 374.2L339.5 480L273.1 480L273.1 266.2L336.8 266.2L336.8 295.4L337.7 295.4C346.6 278.6 368.3 260.9 400.6 260.9C467.8 260.9 480.3 305.2 480.3 362.8L480.3 480L413.9 480z" />
                    </svg>
                </a>
            </div>
        </div>
        <div class="footer-bio">
            <p class="ghost-txt">
                Développeur full-stack junior passionné par la création d'applications web et logicielles.
            </p>
            <a href="a-propos" class="btn footer-btn">Me découvrir</a>
        </div>
    </div>

    <div class="footer-meta">
        <div class="footer-credits">
            <p>
                <span>&copy; <?php $currentYear ?> Titouan Moquet &middot; Tous droits réservés sur le contenu
                    &middot; Le code est</span>
                <a href="https://github.com/TMoq22/my-portfolio" target="_blank" rel="noopener noreferrer"
                    class="link version">open source</a>
            </p>
        </div>

        <nav class="footer-nav" aria-label="Navigation de pied de page">
            <a href="a-propos" class="link">À propos</a>
            <a href="projets" class="link">Projets</a>
            <a href="mentions-legales" class="link">Mentions Légales</a>
            <a href="https://status.titouanmoquet.fr" target="_blank" rel="noopener noreferrer"
                class="link link-external">
                <span>Status</span>
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"
                    stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                    class="lucide lucide-external-link preview-icon">
                    <path d="M15 3h6v6" />
                    <path d="M10 14 21 3" />
                    <path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6" />
                </svg>
            </a>
        </nav>
    </div>

    <div class="footer-wordmark" aria-hidden="true">
        <span>TITOUAN</span>
    </div>
</footer>

<script src="/assets/js/libs/lenis.min.js"></script>
<script src="/assets/js/app.js"></script>