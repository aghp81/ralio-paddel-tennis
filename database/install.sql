-- Ralio initial schema for MySQL / MariaDB.
-- Select your empty database in phpMyAdmin before importing this file.
-- This file intentionally does not contain CREATE DATABASE or DROP statements.

SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;

CREATE TABLE IF NOT EXISTS schema_migrations (
    id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    migration VARCHAR(190) NOT NULL,
    applied_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    UNIQUE KEY uq_schema_migrations_migration (migration)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS users (
    id CHAR(36) NOT NULL,
    phone VARCHAR(32) NOT NULL,
    email VARCHAR(190) NULL,
    password_hash VARCHAR(255) NOT NULL,
    status VARCHAR(20) NOT NULL DEFAULT 'active',
    last_login_at TIMESTAMP NULL DEFAULT NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    UNIQUE KEY uq_users_phone (phone),
    UNIQUE KEY uq_users_email (email),
    KEY idx_users_status (status)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS user_profiles (
    user_id CHAR(36) NOT NULL,
    display_name VARCHAR(80) NOT NULL,
    first_name VARCHAR(80) NULL,
    last_name VARCHAR(80) NULL,
    birth_year SMALLINT UNSIGNED NULL,
    gender VARCHAR(20) NULL,
    bio VARCHAR(1000) NULL,
    avatar_path VARCHAR(500) NULL,
    city_id CHAR(36) NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (user_id),
    KEY idx_user_profiles_city (city_id),
    CONSTRAINT fk_user_profiles_user FOREIGN KEY (user_id) REFERENCES users (id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS roles (
    id CHAR(36) NOT NULL,
    code VARCHAR(40) NOT NULL,
    title VARCHAR(80) NOT NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    UNIQUE KEY uq_roles_code (code)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- RBAC: permissions are separate from roles so access can grow without changing users.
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
    CONSTRAINT fk_role_permissions_role FOREIGN KEY (role_id) REFERENCES roles (id) ON DELETE CASCADE,
    CONSTRAINT fk_role_permissions_permission FOREIGN KEY (permission_id) REFERENCES permissions (id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS user_roles (
    user_id CHAR(36) NOT NULL,
    role_id CHAR(36) NOT NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (user_id, role_id),
    CONSTRAINT fk_user_roles_user FOREIGN KEY (user_id) REFERENCES users (id) ON DELETE CASCADE,
    CONSTRAINT fk_user_roles_role FOREIGN KEY (role_id) REFERENCES roles (id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Immutable operational history for admin actions and sensitive changes.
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
    KEY idx_audit_logs_actor (actor_user_id),
    KEY idx_audit_logs_action (action),
    KEY idx_audit_logs_entity (entity_type, entity_id),
    KEY idx_audit_logs_created_at (created_at),
    CONSTRAINT fk_audit_logs_actor FOREIGN KEY (actor_user_id) REFERENCES users (id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS cities (
    id CHAR(36) NOT NULL,
    name_fa VARCHAR(100) NOT NULL,
    slug VARCHAR(120) NOT NULL,
    province_name_fa VARCHAR(100) NULL,
    latitude DECIMAL(10,7) NULL,
    longitude DECIMAL(10,7) NULL,
    is_active TINYINT(1) NOT NULL DEFAULT 1,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    UNIQUE KEY uq_cities_slug (slug)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS sports (
    id CHAR(36) NOT NULL,
    code VARCHAR(30) NOT NULL,
    title_fa VARCHAR(80) NOT NULL,
    is_active TINYINT(1) NOT NULL DEFAULT 1,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    UNIQUE KEY uq_sports_code (code)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS user_sports (
    user_id CHAR(36) NOT NULL,
    sport_id CHAR(36) NOT NULL,
    skill_level VARCHAR(30) NULL,
    rating DECIMAL(8,2) NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (user_id, sport_id),
    CONSTRAINT fk_user_sports_user FOREIGN KEY (user_id) REFERENCES users (id) ON DELETE CASCADE,
    CONSTRAINT fk_user_sports_sport FOREIGN KEY (sport_id) REFERENCES sports (id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Common identity data lives in user_profiles; these tables hold role-specific data.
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
    CONSTRAINT fk_player_profiles_user FOREIGN KEY (user_id) REFERENCES users (id) ON DELETE CASCADE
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
    CONSTRAINT fk_coach_profiles_user FOREIGN KEY (user_id) REFERENCES users (id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS coach_sports (
    coach_user_id CHAR(36) NOT NULL,
    sport_id CHAR(36) NOT NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (coach_user_id, sport_id),
    CONSTRAINT fk_coach_sports_coach FOREIGN KEY (coach_user_id) REFERENCES coach_profiles (user_id) ON DELETE CASCADE,
    CONSTRAINT fk_coach_sports_sport FOREIGN KEY (sport_id) REFERENCES sports (id) ON DELETE CASCADE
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
    CONSTRAINT fk_organizer_profiles_user FOREIGN KEY (user_id) REFERENCES users (id) ON DELETE CASCADE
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
    UNIQUE KEY uq_clubs_slug (slug),
    KEY idx_clubs_owner (owner_user_id),
    KEY idx_clubs_city (city_id),
    CONSTRAINT fk_clubs_owner FOREIGN KEY (owner_user_id) REFERENCES users (id) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS club_members (
    club_id CHAR(36) NOT NULL,
    user_id CHAR(36) NOT NULL,
    member_role VARCHAR(30) NOT NULL DEFAULT 'staff',
    status VARCHAR(20) NOT NULL DEFAULT 'active',
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (club_id, user_id),
    CONSTRAINT fk_club_members_club FOREIGN KEY (club_id) REFERENCES clubs (id) ON DELETE CASCADE,
    CONSTRAINT fk_club_members_user FOREIGN KEY (user_id) REFERENCES users (id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Seed the initial role catalog. New users are assigned player in UserRepository.
INSERT IGNORE INTO roles (id, code, title) VALUES
    ('11111111-1111-4111-8111-111111111111', 'player', 'بازیکن'),
    ('22222222-2222-4222-8222-222222222222', 'coach', 'مربی'),
    ('33333333-3333-4333-8333-333333333333', 'club_manager', 'مدیر باشگاه'),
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

INSERT IGNORE INTO sports (id, code, title_fa) VALUES
    ('aaaaaaaa-aaaa-4aaa-8aaa-aaaaaaaaaaaa', 'tennis', 'تنیس'),
    ('bbbbbbbb-bbbb-4bbb-8bbb-bbbbbbbbbbbb', 'padel', 'پدل');

INSERT IGNORE INTO cities (id, name_fa, slug, province_name_fa) VALUES
    ('aaaa0000-0000-4000-8000-000000000001', 'تهران', 'tehran', 'تهران'),
    ('aaaa0000-0000-4000-8000-000000000002', 'مشهد', 'mashhad', 'خراسان رضوی'),
    ('aaaa0000-0000-4000-8000-000000000003', 'شیراز', 'shiraz', 'فارس'),
    ('aaaa0000-0000-4000-8000-000000000004', 'اصفهان', 'isfahan', 'اصفهان');

INSERT IGNORE INTO schema_migrations (migration) VALUES
    ('20261206_000001_initial_identity_schema'),
    ('20261226_000002_roles_and_profiles');

SET FOREIGN_KEY_CHECKS = 1;
