-- Foundation CMS - database schema (no real data).
-- Import with:  mysql -u <user> -p <database> < database/schema.sql
-- Then create the first admin with:  php database/create_admin.php

SET NAMES utf8mb4;

CREATE TABLE IF NOT EXISTS admins (
  id            INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  name          VARCHAR(120) NOT NULL,
  email         VARCHAR(190) NOT NULL UNIQUE,
  password_hash VARCHAR(255) NOT NULL,
  created_at    TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- One row per editable page section. Until a section is saved in the admin,
-- the public site falls back to app/default_content.php.
CREATE TABLE IF NOT EXISTS site_sections (
  id          INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  page_slug   VARCHAR(60)  NOT NULL,
  section_key VARCHAR(60)  NOT NULL,
  eyebrow     VARCHAR(255) NULL,
  title       TEXT NULL,
  subtitle    TEXT NULL,
  body        MEDIUMTEXT NULL,
  image_url   TEXT NULL,
  button_text VARCHAR(255) NULL,
  button_url  VARCHAR(255) NULL,
  extra_json  MEDIUMTEXT NULL,
  updated_at  TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  UNIQUE KEY uniq_page_section (page_slug, section_key)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS site_settings (
  setting_key   VARCHAR(80) PRIMARY KEY,
  setting_value TEXT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS contact_messages (
  id         INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  name       VARCHAR(190) NOT NULL,
  email      VARCHAR(190) NOT NULL,
  subject    VARCHAR(255) NULL,
  message    TEXT NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS media_assets (
  id            INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  file_path     TEXT NOT NULL,
  original_name VARCHAR(255) NULL,
  alt_text      VARCHAR(255) NULL,
  created_at    TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Demo global settings (fictional organisation).
INSERT INTO site_settings (setting_key, setting_value) VALUES
  ('site_name',    'Northwind'),
  ('topbar_text',  'Подкрепяме деца, семейства и културни инициативи (демо сайт)'),
  ('email',        'info@example.org'),
  ('phone',        '+1 555 0100'),
  ('address',      '1 Example Street, Demo City'),
  ('footer_intro', 'Фондация, посветена на подкрепа, образование, култура и човешко отношение.')
ON DUPLICATE KEY UPDATE setting_value = VALUES(setting_value);
