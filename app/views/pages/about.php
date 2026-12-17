<main class="about">
    <nav aria-label="Breadcrumb" class="breadcrumb">
        <ol>
            <li>
                <a href="/" class="link">Accueil</a>
            </li>
            <li>
                <a href="/a-propos" aria-current="page" class="link">À propos</a>
            </li>
        </ol>
    </nav>
    <h1>À propos</h1>

    <section class="about-content">
        <h2>À propos de moi</h2>
        <div class="about-intro">
            <p>
                Étudiant en <strong>BUT Informatique à l'IUT de Lannion</strong>, je me passionne pour le
                <strong>développement logiciel et web</strong>. J'aime concevoir des applications fluides
                et explorer l'univers de la création numérique.
            </p>
        </div>
        <div class="about-skills">
            <h3>Mes atouts</h3>
            <ul class="skills-tags">
                <li>Curieux</li>
                <li>Déterminé</li>
                <li>Rigoureux & Perfectionniste</li>
                <li>Sérieux</li>
            </ul>
        </div>
        <div class="about-interests">
            <h3>Centres d'intérêt & Création</h3>
            <ul class="interests-list">
                <li><strong>Dessin</strong> (architecture, naval, flore)</li>
                <li><strong>Modelisation 3D</strong> - Notion de base sur Blender</li>
                <li><strong>Développement 3D / Jeux</strong> - Notions de base sur Unreal Engine</li>
            </ul>
        </div>
        <h3>Ma formation</h3>

        <div class="formation-container">
            <div class="formation-card">
                <div class="formation-header">
                    <h4>BUT Informatique</h4>
                    <span class="date">2025 - 2028</span>
                </div>
                <span class="lieux">IUT de Lannion</span>
                <p class="description">
                    Spécialisation en <strong>développement Web et d'applications</strong> : programmation,
                    algorithmique, gestion de bases de données, méthode agile et travail en équipe.
                </p>
            </div>
            <div class="formation-card">
                <div class="formation-header">
                    <h4>Baccalauréat Général</h4>
                    <span class="date">2023 - 2025</span>
                </div>
                <span class="lieux">Lycée Auguste Pavie - Guingamp</span>
                <p class="description">
                    Spécialités <strong>Numérique et Sciences de l'Informatique (NSI)</strong>, Mathématiques
                    et Physique-Chimie.
                </p>
            </div>
        </div>
    </section>

    <section class="inspirations">
        <h2>Inspirations</h2>
        <p>Mon ancien portfolio était correct, mais il ressemblait trop à beaucoup d'autres sites et n'était pas
            très bien conçu.</p>
        <p>J'ai découvert <a href="https://neocities.org/" target="_blank" rel="noopener noreferrer">Neocities</a>
            grâce à <a href="https://www.instagram.com/pousse_chat" target="_blank"
                rel="noopener noreferrer">@pousse_chat</a>. C'est un lieu où l'on trouve toutes sortes de sites
            totalement farfelus, mais surtout des sites où les créateurs expriment librement leur créativité. J'ai
            donc décidé de m'en inspirer pour la nouvelle version de mon site.</p>

        <p>Voici les sites qui m'ont inspiré et ou motivé pour faire ce nouveau portfolio :</p>

        <div class="stamps-container">
            <a class="stamp" href="https://pousse.neocities.org/" target="_blank" rel="noopener noreferrer">
                <img src="/assets/images/stamp-pousse.gif" alt="Stamp Pousse">
            </a>

            <a class="stamp" href="https://ransei.neocities.org/" target="_blank" rel="noopener noreferrer">
                <img src="/assets/images/stamp-ransei.gif" alt="Stamp Ransei">
            </a>

            <a class="stamp" href="https://irisnet.online/" target="_blank" rel="noopener noreferrer">
                <img src="/assets/images/stamp-irisnet.png" alt="Stamp Irisnet">
            </a>
        </div>
    </section>

    <section id="homelab" class="homelab">
        <h2>Mon Homelab</h2>

        <p>Depuis longtemps, je souhaitais concevoir mon propre <strong>homelab</strong>, avec pour objectif
            premier d'héberger un serveur Minecraft et d'expérimenter en toute liberté.</p>

        <p>L'opportunité s'est concrétisée lors de la création de ce site. J'ai pu récupérer un ancien mini PC, un
            <strong>Lenovo ThinkCentre M720q</strong> équipé d'un processeur <em>Intel Core i3-9100T</em> et de
            <em>8 Go de RAM</em>. Pour optimiser les performances au maximum, j'y ai installé <strong>Debian 13
                (Headless)</strong>, sans interface graphique. Résultat : une empreinte minimale avec <strong>moins
                de 2 Go de RAM consommés</strong>, tous services confondus !
        </p>

        <p>Afin d'assurer une gestion fluide et faciliter d'éventuelles migrations, l'ensemble de l'écosystème
            repose sur <strong>Docker</strong>. Cette conteneurisation m'apporte une excellente flexibilité tout en
            préservant la propreté du système hôte.</p>

        <p>Parmi les services actuellement déployés :</p>
        <ul>
            <li><strong>Caddy :</strong> Serveur web performant et reverse proxy gérant automatiquement les
                certificats SSL.</li>
            <li><strong>Uptime Kuma :</strong> Monitoring en temps réel de la disponibilité de mes services.</li>
            <li><strong>Termix :</strong> Solution d'accès à distance sécurisée.</li>
            <li><strong>Nextcloud :</strong> Solution de cloud personnel.</li>
        </ul>

        <p>Mon nom de domaine est géré chez <strong>OVH</strong>. L'adresse IP de ma connexion domestique étant
            dynamique, j'ai mis en place un service de <strong>DNS dynamique (DDNS)</strong> qui met à jour
            l'enregistrement en temps réel dès que mon IP change. J'utilise l'image Docker <a
                href="https://hub.docker.com/r/qmcgaw/ddns-updater/" target="_blank"
                rel="noopener noreferrer">ddns-updater</a>.</p>

        <h3>Aperçu</h3>
        <div class="homelab-gallery">
            <figure class="homelab-card">
                <img src="/assets/images/homelab.jpg"
                    alt="Aperçu du mini PC Lenovo qui sert de serveur avec son onduleur">
                <figcaption>Aperçu du mini PC qui sert de serveur avec son onduleur</figcaption>
            </figure>
            <figure class="homelab-card">
                <img src="/assets/images/termix.png" alt="Aperçu de l'interface de contrôle Termix du serveur">
                <figcaption>Aperçu de l'interface de contrôle du serveur</figcaption>
            </figure>
        </div>

        <h3>Projets futurs</h3>
        <ul>
            <li><strong>Serveur Minecraft :</strong> Ce projet n'a pas vu le jour pour le moment mais je compte bien
                le réaliser au plus tôt.</li>
            <li><strong>Sécurité :</strong> Renforcement des règles de pare-feu et accès.</li>
            <li><strong>NAS :</strong> Récupération prochaine d'un NAS sur lequel je pourrai transférer le conteneur
                Nextcloud.</li>
            <li><strong>Backup :</strong> Mise en place d'une stratégie de sauvegarde régulière pour les fichiers
                hébergés.</li>
        </ul>
    </section>

    <section class="recommendations">
        <h2>Recommandations</h2>
        <p>Une petite sélection de jeux que j'aime beaucoup :</p>

        <div class="games-grid">
            <article class="game-card">
                <figure class="game-cover">
                    <a href="https://emberlab.com/bridge/" target="_blank" rel="noopener noreferrer">
                        <img src="assets/images/kena-bridge-of-spirit.webp"
                            alt="Image de couverture de Kena : Bridge Of Spirits">
                    </a>
                </figure>
                <div class="game-info">
                    <h3>Kena : Bridge of Spirits</h3>
                    <p class="game-studio">Développé par <a href="https://emberlab.com/" target="_blank"
                            rel="noopener noreferrer">Ember Lab</a></p>
                    <p class="game-review">Jeu excellent. On y retrouve de magnifiques paysages, des graphismes
                        soignés et une histoire très bien écrite.</p>
                </div>
            </article>

            <article class="game-card">
                <figure class="game-cover">
                    <a href="https://www.annapurna.com/interactive/stray" target="_blank" rel="noopener noreferrer">
                        <img src="assets/images/stray.webp" alt="Image de couverture de Stray">
                    </a>
                </figure>
                <div class="game-info">
                    <h3>Stray</h3>
                    <p class="game-studio">Développé par BlueTwelve Studio</p>
                    <p class="game-review">Jeu original et poétique. L'environnement cyberpunk est immersif et les
                        graphismes sont splendides.</p>
                </div>
            </article>

            <article class="game-card">
                <figure class="game-cover">
                    <a href="https://www.hogwartslegacy.com/fr-fr" target="_blank" rel="noopener noreferrer">
                        <img src="assets/images/hogwarts-legacy.webp" alt="Image de couverture de Hogwarts Legacy">
                    </a>
                </figure>
                <div class="game-info">
                    <h3>Hogwarts Legacy</h3>
                    <p class="game-studio">Développé par <a href="https://www.avalanchesoftware.com/fr/" target="_blank"
                            rel="noopener noreferrer">Avalanche Software</a></p>
                    <p class="game-review">Très bon jeu dans l'univers d'Harry Potter. La direction artistique et
                        l'histoire sont très réussies.</p>
                </div>
            </article>
        </div>
    </section>
    <section class="credits">
        <h2>Crédits</h2>
        <p>Les différentes choses que j'ai utilisés pour la création de ce site :</p>
        <ul>
            <li>Icons et assets graphiques : Créé par moi</li>
            <li>Icons des technologies : <a href="https://github.com/LelouchFR/skill-icons" target="_blank"
                    rel="noopener noreferrer">Skill-icons (LelouchFR)</a></li>
            <li>Bouton de dark mode : <a href="https://laconsole.dev/blog/comment-creer-dark-mode-css-js"
                    target="_blank" rel="noopener noreferrer">laconsole.dev</a></li>
            <li>Liens vers les sites ou j'ai trouvé les images de fond : <a
                    href="https://codepen.io/sadness97/full/dPoEqNN" target="_blank" rel="noopener noreferrer">Tiled
                    Backgrounds</a>, <a href="irisnet.online" target="_blank"
                    rel="noopener noreferrer">irisnet.online</a></li>
            <li>Base de la bar de navigation : <a
                    href="https://blog.mikecodeur.com/post/creer-une-barre-de-navigation-avec-html-et-css-simple-et-elegante"
                    target="_blank" rel="noopener noreferrer">mikecodeur.com</a></li>
            <li>Images des jeux : <a href="https://www.igdb.com" target="_blank" rel="noopener noreferrer">igdb.com</a>
            </li>
        </ul>
    </section>

</main>