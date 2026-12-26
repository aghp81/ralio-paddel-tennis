-- Upgrade script for databases created with the previous install.sql.
-- Select the existing Ralio database in phpMyAdmin before importing.

SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;

CREATE TABLE IF NOT EXISTS audit_logs (
    id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    actor_user_id CHAR(36) NULL,
    action VARCHAR(100) NOT NULL,
    entity_type VARCHAR(80) NOT NULL,
    entity_id CHAR(36) NULL,
    metadata JSON NULL,
    ip_address VARCHAR(45) NULL,
    user_agent VARCHAR(500) NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    KEY idx_upgrade_audit_actor (actor_user_id),
    KEY idx_upgrade_audit_action (action),
    KEY idx_upgrade_audit_created_at (created_at),
    CONSTRAINT fk_upgrade_audit_actor FOREIGN KEY (actor_user_id) REFERENCES users (id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS permissions (
    id CHAR(36) NOT NULL,
    code VARCHAR(80) NOT NULL,
    title VARCHAR(120) NOT NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    UNIQUE KEY uq_permissions_code (code)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS role_permissions (
    role_id CHAR(36) NOT NULL,
    permission_id CHAR(36) NOT NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (role_id, permission_id),
    CONSTRAINT fk_upgrade_role_permissions_role FOREIGN KEY (role_id) REFERENCES roles (id) ON DELETE CASCADE,
    CONSTRAINT fk_upgrade_role_permissions_permission FOREIGN KEY (permission_id) REFERENCES permissions (id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT IGNORE INTO roles (id, code, title) VALUES
    ('44444444-4444-4444-8444-444444444444', 'club_staff', 'کارمند باشگاه'),
    ('55555555-5555-4555-8555-555555555555', 'organizer', 'برگزارکننده مسابقات'),
    ('66666666-6666-4666-8666-666666666666', 'admin', 'مدیر سیستم'),
    ('77777777-7777-4777-8777-777777777777', 'super_admin', 'مدیر ارشد');

INSERT IGNORE INTO permissions (id, code, title) VALUES
    ('c0000000-0000-4000-8000-000000000001', 'profile.view', 'مشاهده پروفایل'),
    ('c0000000-0000-4000-8000-000000000002', 'profile.edit', 'ویرایش پروفایل'),
    ('c0000000-0000-4000-8000-000000000003', 'booking.create', 'رزرو زمین'),
    ('c0000000-0000-4000-8000-000000000004', 'matchmaking.use', 'پیدا کردن هم‌بازی'),
    ('c0000000-0000-4000-8000-000000000005', 'coach.apply', 'درخواست مربی شدن'),
    ('c0000000-0000-4000-8000-000000000006', 'coach.manage', 'مدیریت پروفایل مربی'),
    ('c0000000-0000-4000-8000-000000000007', 'club.manage', 'مدیریت باشگاه'),
    ('c0000000-0000-4000-8000-000000000008', 'club.booking.manage', 'مدیریت رزروهای باشگاه'),
    ('c0000000-0000-4000-8000-000000000009', 'competition.create', 'ساخت مسابقه'),
    ('c0000000-0000-4000-8000-000000000010', 'competition.manage', 'مدیریت لیگ و تورنومنت'),
    ('c0000000-0000-4000-8000-000000000011', 'user.manage', 'مدیریت کاربران'),
    ('c0000000-0000-4000-8000-000000000012', 'content.manage', 'مدیریت مجله و محتوا'),
    ('c0000000-0000-4000-8000-000000000013', 'admin.manage', 'مدیریت تنظیمات سیستم');

CREATE TABLE IF NOT EXISTS player_profiles (
    user_id CHAR(36) NOT NULL,
    preferred_hand VARCHAR(20) NULL,
    skill_level_tennis VARCHAR(30) NULL,
    skill_level_padel VARCHAR(30) NULL,
    ranking_points INT UNSIGNED NOT NULL DEFAULT 0,
    is_public TINYINT(1) NOT NULL DEFAULT 1,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (user_id),
    CONSTRAINT fk_upgrade_player_profiles_user FOREIGN KEY (user_id) REFERENCES users (id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS coach_profiles (
    user_id CHAR(36) NOT NULL,
    headline VARCHAR(160) NULL,
    about VARCHAR(2000) NULL,
    years_experience TINYINT UNSIGNED NULL,
    verification_status VARCHAR(30) NOT NULL DEFAULT 'pending',
    private_lesson_enabled TINYINT(1) NOT NULL DEFAULT 1,
    group_lesson_enabled TINYINT(1) NOT NULL DEFAULT 1,
    hourly_rate INT UNSIGNED NULL,
    is_public TINYINT(1) NOT NULL DEFAULT 0,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (user_id),
    CONSTRAINT fk_upgrade_coach_profiles_user FOREIGN KEY (user_id) REFERENCES users (id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS coach_sports (
    coach_user_id CHAR(36) NOT NULL,
    sport_id CHAR(36) NOT NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (coach_user_id, sport_id),
    CONSTRAINT fk_upgrade_coach_sports_coach FOREIGN KEY (coach_user_id) REFERENCES coach_profiles (user_id) ON DELETE CASCADE,
    CONSTRAINT fk_upgrade_coach_sports_sport FOREIGN KEY (sport_id) REFERENCES sports (id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS organizer_profiles (
    user_id CHAR(36) NOT NULL,
    organization_name VARCHAR(160) NULL,
    about VARCHAR(2000) NULL,
    verification_status VARCHAR(30) NOT NULL DEFAULT 'pending',
    is_public TINYINT(1) NOT NULL DEFAULT 0,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (user_id),
    CONSTRAINT fk_upgrade_organizer_profiles_user FOREIGN KEY (user_id) REFERENCES users (id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS clubs (
    id CHAR(36) NOT NULL,
    owner_user_id CHAR(36) NOT NULL,
    city_id CHAR(36) NULL,
    name VARCHAR(160) NOT NULL,
    slug VARCHAR(180) NOT NULL,
    description VARCHAR(2000) NULL,
    phone VARCHAR(32) NULL,
    email VARCHAR(190) NULL,
    address VARCHAR(500) NULL,
    status VARCHAR(30) NOT NULL DEFAULT 'pending',
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    UNIQUE KEY uq_upgrade_clubs_slug (slug),
    CONSTRAINT fk_upgrade_clubs_owner FOREIGN KEY (owner_user_id) REFERENCES users (id) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS club_members (
    club_id CHAR(36) NOT NULL,
    user_id CHAR(36) NOT NULL,
    member_role VARCHAR(30) NOT NULL DEFAULT 'staff',
    status VARCHAR(20) NOT NULL DEFAULT 'active',
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (club_id, user_id),
    CONSTRAINT fk_upgrade_club_members_club FOREIGN KEY (club_id) REFERENCES clubs (id) ON DELETE CASCADE,
    CONSTRAINT fk_upgrade_club_members_user FOREIGN KEY (user_id) REFERENCES users (id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT IGNORE INTO role_permissions (role_id, permission_id)
SELECT r.id, p.id
FROM roles r
JOIN permissions p ON (
    (r.code = 'player' AND p.code IN ('profile.view', 'profile.edit', 'booking.create', 'matchmaking.use', 'coach.apply')) OR
    (r.code = 'coach' AND p.code IN ('profile.view', 'profile.edit', 'booking.create', 'matchmaking.use', 'coach.manage')) OR
    (r.code = 'club_manager' AND p.code IN ('profile.view', 'profile.edit', 'club.manage', 'club.booking.manage')) OR
    (r.code = 'club_staff' AND p.code IN ('profile.view', 'profile.edit', 'club.booking.manage')) OR
    (r.code = 'organizer' AND p.code IN ('profile.view', 'profile.edit', 'competition.create', 'competition.manage')) OR
    (r.code IN ('admin', 'super_admin'))
);

-- Preserve existing users from the previous schema by giving player accounts
-- their new role-specific profile with default values.
INSERT IGNORE INTO player_profiles (user_id)
SELECT ur.user_id
FROM user_roles ur
INNER JOIN roles r ON r.id = ur.role_id
WHERE r.code = 'player';

INSERT IGNORE INTO schema_migrations (migration) VALUES ('20261226_000002_roles_and_profiles');

SET FOREIGN_KEY_CHECKS = 1;
