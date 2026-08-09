-- ============================================================
-- PORTFOLIO DATABASE
-- portfolio/database/portfolio.sql
-- ============================================================

CREATE DATABASE IF NOT EXISTS portfolio_db
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE portfolio_db;

-- ============================================================
-- TABLE 1: contacts (from contact form)
-- ============================================================
CREATE TABLE IF NOT EXISTS contacts (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    name        VARCHAR(100)    NOT NULL,
    email       VARCHAR(150)    NOT NULL,
    phone       VARCHAR(30)     DEFAULT NULL,
    subject     VARCHAR(200)    NOT NULL,
    budget      VARCHAR(50)     DEFAULT NULL,
    message     TEXT            NOT NULL,
    status      ENUM('unread','read','replied','archived')
                DEFAULT 'unread',
    ip_address  VARCHAR(45)     DEFAULT NULL,
    created_at  TIMESTAMP       DEFAULT CURRENT_TIMESTAMP,
    updated_at  TIMESTAMP       DEFAULT CURRENT_TIMESTAMP
                ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ============================================================
-- TABLE 2: projects
-- ============================================================
CREATE TABLE IF NOT EXISTS projects (
    id            INT AUTO_INCREMENT PRIMARY KEY,
    title         VARCHAR(150)    NOT NULL,
    subtitle      VARCHAR(200)    DEFAULT NULL,
    slug          VARCHAR(150)    NOT NULL UNIQUE,
    description   TEXT            NOT NULL,
    long_desc     TEXT            DEFAULT NULL,
    emoji         VARCHAR(10)     DEFAULT '🚀',
    gradient      VARCHAR(200)    DEFAULT NULL,
    live_url      VARCHAR(300)    DEFAULT NULL,
    github_url    VARCHAR(300)    DEFAULT NULL,
    status        ENUM('live','development','completed','archived')
                  DEFAULT 'completed',
    is_featured   TINYINT(1)      DEFAULT 0,
    year          YEAR            DEFAULT NULL,
    duration      VARCHAR(50)     DEFAULT NULL,
    role          VARCHAR(100)    DEFAULT NULL,
    sort_order    INT             DEFAULT 0,
    created_at    TIMESTAMP       DEFAULT CURRENT_TIMESTAMP,
    updated_at    TIMESTAMP       DEFAULT CURRENT_TIMESTAMP
                  ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ============================================================
-- TABLE 3: project_technologies
-- ============================================================
CREATE TABLE IF NOT EXISTS project_technologies (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    project_id  INT          NOT NULL,
    name        VARCHAR(80)  NOT NULL,
    icon        VARCHAR(100) DEFAULT NULL,
    color       VARCHAR(20)  DEFAULT '#6366f1',
    FOREIGN KEY (project_id)
        REFERENCES projects(id)
        ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ============================================================
-- TABLE 4: project_features
-- ============================================================
CREATE TABLE IF NOT EXISTS project_features (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    project_id  INT          NOT NULL,
    feature     VARCHAR(200) NOT NULL,
    sort_order  INT          DEFAULT 0,
    FOREIGN KEY (project_id)
        REFERENCES projects(id)
        ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ============================================================
-- TABLE 5: skills
-- ============================================================
CREATE TABLE IF NOT EXISTS skills (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    name        VARCHAR(100)    NOT NULL,
    level       TINYINT         NOT NULL DEFAULT 80,
    icon        VARCHAR(100)    DEFAULT NULL,
    color       VARCHAR(20)     DEFAULT '#6366f1',
    category    ENUM('frontend','backend','tools','other')
                DEFAULT 'frontend',
    sort_order  INT             DEFAULT 0,
    is_active   TINYINT(1)      DEFAULT 1,
    created_at  TIMESTAMP       DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ============================================================
-- TABLE 6: experiences
-- ============================================================
CREATE TABLE IF NOT EXISTS experiences (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    title       VARCHAR(150)    NOT NULL,
    company     VARCHAR(150)    NOT NULL,
    type        ENUM('full-time','part-time','freelance','internship')
                DEFAULT 'freelance',
    start_date  DATE            NOT NULL,
    end_date    DATE            DEFAULT NULL,
    is_current  TINYINT(1)      DEFAULT 0,
    description TEXT            DEFAULT NULL,
    sort_order  INT             DEFAULT 0,
    created_at  TIMESTAMP       DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ============================================================
-- TABLE 7: admin_users
-- ============================================================
CREATE TABLE IF NOT EXISTS admin_users (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    username    VARCHAR(80)     NOT NULL UNIQUE,
    email       VARCHAR(150)    NOT NULL UNIQUE,
    password    VARCHAR(255)    NOT NULL,
    full_name   VARCHAR(150)    DEFAULT NULL,
    role        ENUM('admin','editor') DEFAULT 'admin',
    last_login  TIMESTAMP       DEFAULT NULL,
    created_at  TIMESTAMP       DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ============================================================
-- TABLE 8: site_settings
-- ============================================================
CREATE TABLE IF NOT EXISTS site_settings (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    setting_key VARCHAR(100)    NOT NULL UNIQUE,
    setting_val TEXT            DEFAULT NULL,
    updated_at  TIMESTAMP       DEFAULT CURRENT_TIMESTAMP
                ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ============================================================
-- SEED DATA — Projects
-- ============================================================
INSERT INTO projects
    (title, subtitle, slug, description, long_desc, emoji,
     gradient, live_url, github_url, status,
     is_featured, year, duration, role, sort_order)
VALUES
(
    'Ketabtoon',
    'Online Book Platform',
    'ketabtoon',
    'A full-featured online book platform where users can browse, search, and read books across multiple categories.',
    'Built with PHP & MySQL, featuring dynamic filtering, pagination, a custom CMS for adding/editing books, and a responsive front-end. The reading experience is optimized for both desktop and mobile.',
    '📚',
    'linear-gradient(135deg, #667eea 0%, #764ba2 100%)',
    NULL,
    'https://github.com/mehdiAzizi6367',
    'live',
    1,
    2023,
    '4 months',
    'Full-Stack Developer',
    1
),
(
    'Arazkhat Radio',
    'News Portal & Radio Website',
    'arazkhat-radio',
    'A professional news portal and radio station website delivering breaking news to readers in Afghanistan with a live radio stream.',
    'Built with PHP & MySQL, includes a real-time news ticker, category-based article management, featured news slider, and a built-in audio player for live radio streaming.',
    '📻',
    'linear-gradient(135deg, #f093fb 0%, #f5576c 100%)',
    NULL,
    'https://github.com/mehdiAzizi6367',
    'live',
    1,
    2024,
    '3 months',
    'Full-Stack Developer & Designer',
    2
);

-- ============================================================
-- SEED DATA — Technologies (Ketabtoon = project_id 1)
-- ============================================================
INSERT INTO project_technologies
    (project_id, name, icon, color)
VALUES
(1, 'PHP',        'fab fa-php',       '#8892be'),
(1, 'MySQL',      'fas fa-database',  '#f59e0b'),
(1, 'HTML5',      'fab fa-html5',     '#e34f26'),
(1, 'CSS3',       'fab fa-css3-alt',  '#264de4'),
(1, 'JavaScript', 'fab fa-js',        '#eab308'),
(1, 'Bootstrap',  'fab fa-bootstrap', '#7952b3'),
-- Arazkhat = project_id 2
(2, 'PHP',        'fab fa-php',       '#8892be'),
(2, 'MySQL',      'fas fa-database',  '#f59e0b'),
(2, 'HTML5',      'fab fa-html5',     '#e34f26'),
(2, 'CSS3',       'fab fa-css3-alt',  '#264de4'),
(2, 'JavaScript', 'fab fa-js',        '#eab308'),
(2, 'jQuery',     'fas fa-code',      '#0769ad');

-- ============================================================
-- SEED DATA — Features
-- ============================================================
INSERT INTO project_features (project_id, feature, sort_order)
VALUES
(1, 'User registration & login system', 1),
(1, 'Book browsing by category & genre', 2),
(1, 'Full-text search with filters', 3),
(1, 'Online reading interface', 4),
(1, 'Admin dashboard (CRUD)', 5),
(1, 'Responsive mobile design', 6),
(2, 'Live radio stream player', 1),
(2, 'Breaking news ticker', 2),
(2, 'Category-based news system', 3),
(2, 'Featured news slider', 4),
(2, 'Full admin CMS panel', 5),
(2, 'SEO-optimized articles', 6);

-- ============================================================
-- SEED DATA — Skills
-- ============================================================
INSERT INTO skills
    (name, level, icon, color, category, sort_order)
VALUES
('HTML5 & CSS3',     95, 'fab fa-html5',     '#e34f26', 'frontend', 1),
('JavaScript (ES6)', 85, 'fab fa-js',         '#eab308', 'frontend', 2),
('React.js',         75, 'fab fa-react',      '#61dafb', 'frontend', 3),
('Tailwind CSS',     90, 'fas fa-wind',       '#14b8a6', 'frontend', 4),
('PHP',              88, 'fab fa-php',        '#8892be', 'backend',  1),
('MySQL',            82, 'fas fa-database',   '#f59e0b', 'backend',  2),
('REST API',         80, 'fas fa-plug',       '#10b981', 'backend',  3),
('Laravel',          70, 'fab fa-laravel',    '#ef4444', 'backend',  4),
('Git & GitHub',     80, 'fab fa-git-alt',    '#f97316', 'tools',    1),
('VS Code',          92, 'fas fa-terminal',   '#06b6d4', 'tools',    2),
('Figma',            70, 'fab fa-figma',      '#a855f7', 'tools',    3);

-- ============================================================
-- SEED DATA — Experiences
-- ============================================================
INSERT INTO experiences
    (title, company, type, start_date, end_date, is_current, description, sort_order)
VALUES
(
    'Senior Web Developer',
    'Freelance / Remote',
    'freelance',
    '2022-01-01',
    NULL,
    1,
    'Building full-stack web applications for clients across various industries.',
    1
),
(
    'Junior Web Developer',
    'Local Tech Agency',
    'part-time',
    '2021-01-01',
    '2021-12-31',
    0,
    'Developed and maintained client websites and integrated third-party APIs.',
    2
),
(
    'Web Development Intern',
    'Startup Project',
    'internship',
    '2020-01-01',
    '2020-12-31',
    0,
    'Assisted senior developers in building web interfaces.',
    3
);

-- ============================================================
-- SEED DATA — Site Settings
-- ============================================================
INSERT INTO site_settings (setting_key, setting_val)
VALUES
('site_name',       'Azizi Samim'),
('site_tagline',    'Full-Stack Web Developer'),
('hero_title',      'Hi, I\'m Azizi Samim'),
('hero_subtitle',   'Freelance Web Developer & UI Designer'),
('about_text',      'Passionate Software Engineer with 3+ years of experience.'),
('contact_email',   'samiaziziazizi6367@gmail.com'),
('whatsapp',        '+93770216367'),
('github_url',      'https://github.com/mehdiAzizi6367'),
('facebook_url',    'https://www.facebook.com/profile.php?id=100088910771928'),
('cv_file',         'assets/cv/azizi-samim-cv.pdf'),
('maintenance_mode','0');

-- ============================================================
-- SEED DATA — Admin User
-- (password = Admin@1234 — CHANGE THIS!)
-- ============================================================
INSERT INTO admin_users
    (username, email, password, full_name, role)
VALUES (
    'azizi_admin',
    'samiaziziazizi6367@gmail.com',
    '$2y$12$placeholder_change_this_hash',
    'Azizi Samim',
    'admin'
);