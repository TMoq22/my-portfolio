
-- FICHIER DE PEUPLEMENT DE LA BASE
-- À utiliser pour initialiser une base de test ou en environnement de dev.
-- Peuplement fictif réalisé avec l'aide de GEMINI

PRAGMA foreign_keys = ON;
BEGIN TRANSACTION;

-- Insertion des projets d'exemple
INSERT INTO projects (slug, title, type, type_color, cover_image, summary, description, project_date, is_pinned, display_order) VALUES
(
    'exemple-application-web',
    'Gestionnaire de Tâches Collaboratif',
    'Projet personnel',
    '#2563eb',
    'demo-cover-1.png',
    'Application web fullstack de gestion de projets en temps réel.',
    '**Le concept :**
Développement d''une plateforme permettant à une équipe de suivre l''avancement de ses tâches via un tableau Kanban interactif.

**Ce que j''ai réalisé :**
- Conception d''une architecture **MVC** en PHP natif sans framework.
- Création d''une base de données relationnelle sous **SQLite**.
- Intégration d''une interface responsive et dynamique.

**Les défis & l''apprentissage :**
Ce projet m''a permis de maîtriser la sécurisation des requêtes SQL (requêtes préparées PDO) et la gestion des sessions utilisateurs. Retrouvez la documentation sur [GitHub](https://github.com/).',
    '2026',
    1,
    1
),
(
    'exemple-outil-cli',
    'Analyseur de Logs Système',
    'Projet académique',
    '#333333',
    'demo-cover-2.png',
    'Script en ligne de commande pour filtrer et exporter des journaux serveur.',
    '**Le concept :**
Outil CLI développé en Python pour parser de gros fichiers de logs Apache/Nginx et détecter les anomalies.

**Ce que j''ai réalisé :**
- Lecture optimisée ligne par ligne pour limiter l''empreinte mémoire.
- Export automatique des statistiques au format **JSON** et **CSV**.',
    '2025',
    0,
    2
);

-- Insertion des technologies d'exemple
INSERT OR IGNORE INTO technologies (name) VALUES
('php'),
('js'),
('sqlite'),
('html'),
('css'),
('py'),
('bash');

-- Association Projets <-> Technologies
INSERT INTO project_technologies (project_id, technology_id)
SELECT p.id, t.id FROM projects p, technologies t WHERE
    (p.slug = 'exemple-application-web' AND t.name IN ('php', 'js', 'sqlite', 'html', 'css')) OR
    (p.slug = 'exemple-outil-cli' AND t.name IN ('py', 'bash'));

-- Insertion des liens (principaux et secondaires)
INSERT INTO project_links (project_id, label, url, is_main, open_blank) VALUES
((SELECT id FROM projects WHERE slug = 'exemple-application-web'), 'Dépôt GitHub', 'https://github.com/exemple/projet-web', 1, 1),
((SELECT id FROM projects WHERE slug = 'exemple-application-web'), 'Démo en ligne', 'https://exemple.com', 1, 1),
((SELECT id FROM projects WHERE slug = 'exemple-application-web'), 'Documentation API', 'https://exemple.com/docs', 0, 1),
((SELECT id FROM projects WHERE slug = 'exemple-outil-cli'), 'Dépôt GitHub', 'https://github.com/exemple/cli-tool', 1, 1);

-- Insertion des images de la galerie
INSERT INTO project_images (project_id, filename, alt_text, sort_order) VALUES
((SELECT id FROM projects WHERE slug = 'exemple-application-web'), 'demo-screen-1.png', 'Vue principale du tableau Kanban', 1),
((SELECT id FROM projects WHERE slug = 'exemple-application-web'), 'demo-screen-2.png', 'Page de statistiques du projet', 2),
((SELECT id FROM projects WHERE slug = 'exemple-outil-cli'), 'demo-terminal.png', 'Exécution du script dans le terminal', 1);

COMMIT;