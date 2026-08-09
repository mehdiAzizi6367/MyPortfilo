<?php
/* ============================================================
   HELPER FUNCTIONS
   Myportfilo/includes/functions.php
============================================================ */

require_once __DIR__ . '/../config/database.php';

/* ──────────────────────────────────────────
   CONTACTS
────────────────────────────────────────── */

function saveContact(array $data): bool|string {
    $sql = "INSERT INTO contacts
                (name, email, phone, subject, budget, message, ip_address)
            VALUES
                (:name, :email, :phone, :subject, :budget, :message, :ip)";
    try {
        return db()->insert($sql, [
            ':name'    => sanitize($data['name']),
            ':email'   => sanitize($data['email']),
            ':phone'   => sanitize($data['phone']   ?? ''),
            ':subject' => sanitize($data['subject']),
            ':budget'  => sanitize($data['budget']  ?? ''),
            ':message' => sanitize($data['message']),
            ':ip'      => $_SERVER['REMOTE_ADDR']   ?? '',
        ]);
    } catch (Exception $e) {
        return false;
    }
}

function getAllContacts(string $status = ''): array {
    if ($status) {
        return db()->fetchAll(
            "SELECT * FROM contacts WHERE status = :s ORDER BY created_at DESC",
            [':s' => $status]
        );
    }
    return db()->fetchAll(
        "SELECT * FROM contacts ORDER BY created_at DESC"
    );
}

function countUnread(): int {
    return db()->count(
        "SELECT COUNT(*) FROM contacts WHERE status = 'unread'"
    );
}

function markAsRead(int $id): void {
    db()->query(
        "UPDATE contacts SET status = 'read' WHERE id = :id",
        [':id' => $id]
    );
}

/* ──────────────────────────────────────────
   PROJECTS
────────────────────────────────────────── */

function getAllProjects(bool $featuredOnly = false): array {
    $sql = "SELECT * FROM projects";
    if ($featuredOnly) {
        $sql .= " WHERE is_featured = 1";
    }
    $sql .= " ORDER BY sort_order ASC";

    $projects = db()->fetchAll($sql);

    foreach ($projects as &$project) {
        $project['technologies'] = getProjectTech($project['id']);
        $project['features']     = getProjectFeatures($project['id']);
    }

    return $projects;
}

function getProjectBySlug(string $slug): array|false {
    $project = db()->fetchOne(
        "SELECT * FROM projects WHERE slug = :slug",
        [':slug' => $slug]
    );
    if ($project) {
        $project['technologies'] = getProjectTech($project['id']);
        $project['features']     = getProjectFeatures($project['id']);
    }
    return $project;
}

function getProjectTech(int $projectId): array {
    return db()->fetchAll(
        "SELECT * FROM project_technologies WHERE project_id = :id",
        [':id' => $projectId]
    );
}

function getProjectFeatures(int $projectId): array {
    return db()->fetchAll(
        "SELECT feature FROM project_features
         WHERE project_id = :id
         ORDER BY sort_order ASC",
        [':id' => $projectId]
    );
}

/* ──────────────────────────────────────────
   SKILLS
────────────────────────────────────────── */

function getSkillsByCategory(): array {
    $skills = db()->fetchAll(
        "SELECT * FROM skills
         WHERE is_active = 1
         ORDER BY category, sort_order ASC"
    );
    $grouped = [];
    foreach ($skills as $skill) {
        $grouped[$skill['category']][] = $skill;
    }
    return $grouped;
}

/* ──────────────────────────────────────────
   EXPERIENCES
────────────────────────────────────────── */

function getAllExperiences(): array {
    return db()->fetchAll(
        "SELECT * FROM experiences ORDER BY sort_order ASC"
    );
}

/* ──────────────────────────────────────────
   SITE SETTINGS
────────────────────────────────────────── */

function getSetting(string $key, string $default = ''): string {
    $row = db()->fetchOne(
        "SELECT setting_val FROM site_settings WHERE setting_key = :k",
        [':k' => $key]
    );
    return $row ? $row['setting_val'] : $default;
}

function getAllSettings(): array {
    $rows     = db()->fetchAll("SELECT setting_key, setting_val FROM site_settings");
    $settings = [];
    foreach ($rows as $row) {
        $settings[$row['setting_key']] = $row['setting_val'];
    }
    return $settings;
}

/* ──────────────────────────────────────────
   SECURITY HELPERS
────────────────────────────────────────── */

function sanitize(string $input): string {
    return htmlspecialchars(strip_tags(trim($input)), ENT_QUOTES, 'UTF-8');
}

function isValidEmail(string $email): bool {
    return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
}

function generateCSRF(): string {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function verifyCSRF(string $token): bool {
    return isset($_SESSION['csrf_token'])
        && hash_equals($_SESSION['csrf_token'], $token);
}

function formatDate(string $date): string {
    return date('M d, Y', strtotime($date));
}

function truncate(string $text, int $length = 100): string {
    return strlen($text) > $length
        ? substr($text, 0, $length) . '...'
        : $text;
}

function timeAgo(string $datetime): string {
    $diff = time() - strtotime($datetime);
    if ($diff < 60)     return 'Just now';
    if ($diff < 3600)   return floor($diff / 60) . 'm ago';
    if ($diff < 86400)  return floor($diff / 3600) . 'h ago';
    if ($diff < 604800) return floor($diff / 86400) . 'd ago';
    return date('M d', strtotime($datetime));
}