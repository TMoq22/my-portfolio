-- Creation of the database
PRAGMA foreign_keys = ON;

-- Table principale des projets
CREATE TABLE
    IF NOT EXISTS projects (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        slug TEXT NOT NULL UNIQUE,
        title TEXT NOT NULL,
        type TEXT NOT NULL,
        type_color TEXT NOT NULL DEFAULT '#333333',
        cover_image TEXT NOT NULL,
        summary TEXT NOT NULL,
        -- Sections détaillées 
        description TEXT,
        project_date TEXT NOT NULL,
        is_pinned INTEGER NOT NULL DEFAULT 0,
        display_order INTEGER NOT NULL DEFAULT 0,
        created_at DATETIME DEFAULT CURRENT_TIMESTAMP
    );

-- Technologies 
CREATE TABLE
    IF NOT EXISTS technologies (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        name TEXT NOT NULL UNIQUE
    );

CREATE TABLE
    IF NOT EXISTS project_technologies (
        project_id INTEGER NOT NULL,
        technology_id INTEGER NOT NULL,
        PRIMARY KEY (project_id, technology_id),
        FOREIGN KEY (project_id) REFERENCES projects (id) ON DELETE CASCADE,
        FOREIGN KEY (technology_id) REFERENCES technologies (id) ON DELETE CASCADE
    );

--  Liens du projet
CREATE TABLE
    IF NOT EXISTS project_links (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        project_id INTEGER NOT NULL,
        label TEXT NOT NULL,
        url TEXT NOT NULL,
        is_main INTEGER NOT NULL DEFAULT 1,
        open_blank INTEGER NOT NULL DEFAULT 1,
        FOREIGN KEY (project_id) REFERENCES projects (id) ON DELETE CASCADE
    );

-- Galerie d'images du projet
CREATE TABLE
    IF NOT EXISTS project_images (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        project_id INTEGER NOT NULL,
        filename TEXT NOT NULL,
        alt_text TEXT,
        sort_order INTEGER NOT NULL DEFAULT 0,
        FOREIGN KEY (project_id) REFERENCES projects (id) ON DELETE CASCADE
    );