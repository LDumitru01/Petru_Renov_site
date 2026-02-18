-- ============================================================================
-- MIGRATIONS.SQL - Admin Panel Database Schema
-- ============================================================================
-- Project: Petru Renov
-- Purpose: Database schema for admin users, blog system, and media library
-- Created: 2026-02-16
-- ============================================================================

-- Drop existing tables (in correct order to handle foreign keys)
DROP TABLE IF EXISTS blog_post_tags;
DROP TABLE IF EXISTS blog_tags;
DROP TABLE IF EXISTS blog_posts;
DROP TABLE IF EXISTS blog_categories;
DROP TABLE IF EXISTS media_library;
DROP TABLE IF EXISTS admin_users;

-- ============================================================================
-- ADMIN USERS TABLE
-- ============================================================================
-- Purpose: Authentication and authorization for admin panel users
-- ============================================================================

CREATE TABLE admin_users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) UNIQUE NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL COMMENT 'Bcrypt hashed password',
    role ENUM('admin', 'editor') DEFAULT 'editor' NOT NULL,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    last_login DATETIME NULL,
    is_active TINYINT(1) DEFAULT 1 NOT NULL,
    
    INDEX idx_username (username),
    INDEX idx_email (email),
    INDEX idx_is_active (is_active),
    INDEX idx_role (role)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================================
-- BLOG CATEGORIES TABLE (Multilingual: RO/ES)
-- ============================================================================
-- Purpose: Categories for organizing blog posts
-- ============================================================================

CREATE TABLE blog_categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    slug VARCHAR(100) UNIQUE NOT NULL,
    name_ro VARCHAR(100) NOT NULL,
    name_es VARCHAR(100) NOT NULL,
    description_ro TEXT,
    description_es TEXT,
    is_active TINYINT(1) DEFAULT 1 NOT NULL,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    
    INDEX idx_slug (slug),
    INDEX idx_is_active (is_active)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================================
-- BLOG POSTS TABLE (Multilingual: RO/ES)
-- ============================================================================
-- Purpose: Main blog posts table with multilingual support
-- ============================================================================

CREATE TABLE blog_posts (
    id INT AUTO_INCREMENT PRIMARY KEY,
    slug VARCHAR(200) UNIQUE NOT NULL,
    title_ro VARCHAR(255) NOT NULL,
    title_es VARCHAR(255) NOT NULL,
    content_ro TEXT NOT NULL,
    content_es TEXT NOT NULL,
    excerpt_ro VARCHAR(500),
    excerpt_es VARCHAR(500),
    featured_image VARCHAR(255),
    category_id INT NOT NULL,
    status ENUM('draft', 'published') DEFAULT 'draft' NOT NULL,
    author_id INT NOT NULL,
    views INT DEFAULT 0 NOT NULL,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    published_at DATETIME NULL,
    meta_description_ro VARCHAR(160),
    meta_description_es VARCHAR(160),
    
    INDEX idx_slug (slug),
    INDEX idx_status (status),
    INDEX idx_category_id (category_id),
    INDEX idx_author_id (author_id),
    INDEX idx_created_at (created_at),
    INDEX idx_published_at (published_at),
    INDEX idx_status_published (status, published_at),
    
    FOREIGN KEY (category_id) REFERENCES blog_categories(id) 
        ON DELETE RESTRICT 
        ON UPDATE CASCADE,
    FOREIGN KEY (author_id) REFERENCES admin_users(id) 
        ON DELETE RESTRICT 
        ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================================
-- BLOG TAGS TABLE (Multilingual: RO/ES)
-- ============================================================================
-- Purpose: Tags for categorizing blog posts with multilingual support
-- ============================================================================

CREATE TABLE blog_tags (
    id INT AUTO_INCREMENT PRIMARY KEY,
    slug VARCHAR(100) UNIQUE NOT NULL,
    name_ro VARCHAR(100) NOT NULL,
    name_es VARCHAR(100) NOT NULL,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    
    INDEX idx_slug (slug)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================================
-- BLOG POST TAGS TABLE (Junction Table)
-- ============================================================================
-- Purpose: Many-to-many relationship between blog posts and tags
-- ============================================================================

CREATE TABLE blog_post_tags (
    post_id INT NOT NULL,
    tag_id INT NOT NULL,
    
    PRIMARY KEY (post_id, tag_id),
    INDEX idx_post_id (post_id),
    INDEX idx_tag_id (tag_id),
    
    FOREIGN KEY (post_id) REFERENCES blog_posts(id) 
        ON DELETE CASCADE 
        ON UPDATE CASCADE,
    FOREIGN KEY (tag_id) REFERENCES blog_tags(id) 
        ON DELETE CASCADE 
        ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================================
-- MEDIA LIBRARY TABLE
-- ============================================================================
-- Purpose: Centralized media storage for all uploaded files (images, docs, etc.)
-- ============================================================================

CREATE TABLE media_library (
    id INT AUTO_INCREMENT PRIMARY KEY,
    filename VARCHAR(255) NOT NULL COMMENT 'Stored filename (unique)',
    original_filename VARCHAR(255) NOT NULL COMMENT 'Original uploaded filename',
    file_path VARCHAR(500) NOT NULL COMMENT 'Full path to file',
    file_type VARCHAR(50) NOT NULL COMMENT 'MIME type (e.g., image/jpeg)',
    file_size INT NOT NULL COMMENT 'File size in bytes',
    width INT NULL COMMENT 'Image width in pixels',
    height INT NULL COMMENT 'Image height in pixels',
    alt_text_ro VARCHAR(255) COMMENT 'Alt text for images (Romanian)',
    alt_text_es VARCHAR(255) COMMENT 'Alt text for images (Spanish)',
    uploaded_by INT NOT NULL,
    upload_date DATETIME DEFAULT CURRENT_TIMESTAMP,
    folder VARCHAR(100) DEFAULT 'general' NOT NULL COMMENT 'Organization folder (services, blog, gallery, etc.)',
    
    INDEX idx_folder (folder),
    INDEX idx_file_type (file_type),
    INDEX idx_uploaded_by (uploaded_by),
    INDEX idx_upload_date (upload_date),
    
    FOREIGN KEY (uploaded_by) REFERENCES admin_users(id) 
        ON DELETE RESTRICT 
        ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================================
-- DEFAULT DATA - ADMIN USER
-- ============================================================================
-- Default admin user for initial access
-- Username: admin
-- Password: admin123 (Please change after first login!)
-- ============================================================================

INSERT INTO admin_users (username, email, password, role, is_active) 
VALUES (
    'admin',
    'admin@petrurenov.com',
    '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi',
    'admin',
    1
);

-- ============================================================================
-- SAMPLE DATA - BLOG CATEGORIES
-- ============================================================================
-- Optional: Sample categories to get started
-- ============================================================================

INSERT INTO blog_categories (slug, name_ro, name_es, description_ro, description_es, is_active) 
VALUES 
    ('renovari', 'Renovări', 'Renovaciones', 'Sfaturi și idei pentru renovări complete', 'Consejos e ideas para renovaciones completas', 1),
    ('gresie-faianta', 'Gresie și Faianță', 'Azulejos y Pavimentos', 'Tot ce trebuie să știi despre gresie și faianță', 'Todo lo que necesitas saber sobre azulejos y pavimentos', 1),
    ('vopsitorie', 'Vopsitorie', 'Pintura', 'Ghiduri pentru vopsire și finisaje', 'Guías para pintura y acabados', 1),
    ('bucatarii', 'Bucătării', 'Cocinas', 'Idei și soluții pentru bucătării moderne', 'Ideas y soluciones para cocinas modernas', 1),
    ('bai', 'Băi', 'Baños', 'Design și renovare pentru băi', 'Diseño y renovación de baños', 1);

-- ============================================================================
-- SAMPLE DATA - BLOG TAGS
-- ============================================================================
-- Optional: Sample tags to get started
-- ============================================================================

INSERT INTO blog_tags (slug, name_ro, name_es) 
VALUES 
    ('diy', 'DIY', 'DIY'),
    ('sfaturi', 'Sfaturi', 'Consejos'),
    ('tendinte', 'Tendințe', 'Tendencias'),
    ('design-interior', 'Design Interior', 'Diseño Interior'),
    ('economisire', 'Economisire', 'Ahorro'),
    ('materiale', 'Materiale', 'Materiales'),
    ('ghid-pas-cu-pas', 'Ghid Pas cu Pas', 'Guía Paso a Paso');

-- ============================================================================
-- END OF MIGRATIONS
-- ============================================================================
-- Tables created successfully!
-- 
-- NEXT STEPS:
-- 1. Run this migration file on your database
-- 2. Login with username: admin, password: admin123
-- 3. Change the default admin password immediately
-- 4. Create additional admin users as needed
-- 5. Start creating blog content!
-- ============================================================================
