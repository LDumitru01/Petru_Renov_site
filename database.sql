-- ========================================
-- Petru Renov - Database Structure & Initial Data
-- Database: petru_renov_db
-- ========================================

-- Use database
USE petru_renov_db;

-- Drop tables if exist (pentru reimport curat)
SET FOREIGN_KEY_CHECKS = 0;
DROP TABLE IF EXISTS mesaje_contact;
DROP TABLE IF EXISTS echipa;
DROP TABLE IF EXISTS despre_companie;
DROP TABLE IF EXISTS setari_site;
DROP TABLE IF EXISTS proces_lucru;
DROP TABLE IF EXISTS servicii_caracteristici;
DROP TABLE IF EXISTS testimoniale;
DROP TABLE IF EXISTS servicii;
DROP TABLE IF EXISTS users;
SET FOREIGN_KEY_CHECKS = 1;

-- ========================================
-- 1. TABEL UTILIZATORI ADMIN
-- ========================================
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) UNIQUE NOT NULL,
    password_hash VARCHAR(255) NOT NULL,
    email VARCHAR(100),
    role VARCHAR(20) DEFAULT 'admin',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    last_login TIMESTAMP NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- User admin implicit (username: admin, password: admin123)
INSERT INTO users (username, password_hash, email, role) VALUES
('admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin@petrurenov.be', 'admin');

-- ========================================
-- 2. TABEL SERVICII
-- ========================================
CREATE TABLE servicii (
    id INT AUTO_INCREMENT PRIMARY KEY,
    titlu_es VARCHAR(200) NOT NULL,
    slug VARCHAR(200) UNIQUE NOT NULL,
    descriere_scurta TEXT,
    descriere_completa TEXT,
    imagine VARCHAR(255),
    icon_svg TEXT,
    culoare_gradient_1 VARCHAR(7) DEFAULT '#1F1F1F',
    culoare_gradient_2 VARCHAR(7) DEFAULT '#242424',
    activ TINYINT(1) DEFAULT 1,
    ordine INT DEFAULT 0,
    is_principal TINYINT(1) DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Date inițiale - 3 servicii principale
INSERT INTO servicii (titlu_es, slug, descriere_scurta, descriere_completa, icon_svg, is_principal, ordine, activ) VALUES
(
    'Renovación Completa',
    'renovacion-completa',
    'Transformación total de tu hogar o negocio con diseño personalizado',
    'Nuestro servicio de renovación completa abarca todos los aspectos de la transformación de tu hogar o negocio. Desde la planificación inicial hasta los detalles finales, nos encargamos de todo.',
    '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path>',
    1,
    1,
    1
),
(
    'Baños y Cocinas',
    'banos-cocinas',
    'Especialistas en renovación de baños y cocinas modernas',
    'La cocina y el baño son dos de los espacios más importantes de tu hogar. Nuestro equipo de expertos crea diseños que combinan estética moderna con funcionalidad práctica.',
    '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path>',
    1,
    2,
    1
),
(
    'Pintura Profesional',
    'pintura',
    'Acabados perfectos interior y exterior con garantía',
    'Nuestro servicio de pintura profesional transforma completamente la apariencia de tu hogar o negocio con acabados impecables y duraderos.',
    '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M7 21a4 4 0 01-4-4V5a2 2 0 012-2h4a2 2 0 012 2v12a4 4 0 01-4 4zm0 0h12a2 2 0 002-2v-4a2 2 0 00-2-2h-2.343M11 7.343l1.657-1.657a2 2 0 012.828 0l2.829 2.829a2 2 0 010 2.828l-8.486 8.485M7 17h.01"></path>',
    1,
    3,
    1
);

-- ========================================
-- 3. TABEL CARACTERISTICI SERVICII
-- ========================================
CREATE TABLE servicii_caracteristici (
    id INT AUTO_INCREMENT PRIMARY KEY,
    serviciu_id INT NOT NULL,
    titlu VARCHAR(200),
    descriere TEXT,
    ordine INT DEFAULT 0,
    FOREIGN KEY (serviciu_id) REFERENCES servicii(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Caracteristici pentru Renovación Completa
INSERT INTO servicii_caracteristici (serviciu_id, titlu, descriere, ordine) VALUES
(1, 'Consulta y Diseño Personalizado', 'Trabajamos contigo para crear un diseño que refleje tus gustos y necesidades', 1),
(1, 'Demolición y Preparación', 'Retiramos estructuras antiguas y preparamos el espacio para la renovación', 2),
(1, 'Instalaciones Completas', 'Electricidad, fontanería, calefacción y sistemas HVAC', 3),
(1, 'Construcción y Acabados', 'Paredes, techos, suelos y todos los detalles estructurales', 4),
(1, 'Pintura y Decoración', 'Acabados perfectos con pintura de alta calidad', 5),
(1, 'Limpieza Final', 'Dejamos tu espacio impecable y listo para disfrutar', 6);

-- Caracteristici pentru Baños y Cocinas
INSERT INTO servicii_caracteristici (serviciu_id, titlu, descriere, ordine) VALUES
(2, 'Diseño Personalizado', 'Planos 3D para visualizar tu cocina o baño antes de construir', 1),
(2, 'Muebles a Medida', 'Armarios y cajones diseñados para tu espacio', 2),
(2, 'Encimeras de Calidad', 'Granito, cuarzo, mármol y materiales premium', 3),
(2, 'Iluminación LED', 'Sistemas de iluminación eficientes y elegantes', 4);

-- ========================================
-- 4. TABEL PROCES DE LUCRU
-- ========================================
CREATE TABLE proces_lucru (
    id INT AUTO_INCREMENT PRIMARY KEY,
    serviciu_id INT NOT NULL,
    etapa_nr INT NOT NULL,
    titlu VARCHAR(200),
    descriere TEXT,
    FOREIGN KEY (serviciu_id) REFERENCES servicii(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Proces pentru Renovación Completa
INSERT INTO proces_lucru (serviciu_id, etapa_nr, titlu, descriere) VALUES
(1, 1, 'Reunión Inicial', 'Discutimos tus ideas, necesidades y presupuesto'),
(1, 2, 'Diseño y Planificación', 'Creamos planos detallados y cronograma de trabajo'),
(1, 3, 'Aprobación y Permisos', 'Gestionamos todos los permisos necesarios'),
(1, 4, 'Ejecución del Proyecto', 'Nuestro equipo trabaja respetando plazos y calidad'),
(1, 5, 'Inspección Final', 'Revisamos juntos cada detalle antes de la entrega');

-- ========================================
-- 5. TABEL TESTIMONIALE
-- ========================================
CREATE TABLE testimoniale (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nume_client VARCHAR(100) NOT NULL,
    rating INT DEFAULT 5,
    text_testimonial TEXT NOT NULL,
    activ TINYINT(1) DEFAULT 1,
    ordine INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO testimoniale (nume_client, rating, text_testimonial, ordine, activ) VALUES
('María González', 5, 'Trabajo excepcional! Renovaron nuestra cocina completamente y el resultado superó nuestras expectativas. Muy profesionales.', 1, 1),
('Jean Dupont', 5, 'Puntuales, limpios y muy atentos a los detalles. La renovación de nuestro baño quedó perfecta. Los recomiendo al 100%.', 2, 1),
('Anna Vermeer', 5, 'Excelente relación calidad-precio. Transformaron completamente nuestra casa y respetaron el presupuesto inicial.', 3, 1);

-- ========================================
-- 6. TABEL SETĂRI SITE
-- ========================================
CREATE TABLE setari_site (
    id INT AUTO_INCREMENT PRIMARY KEY,
    cheie VARCHAR(100) UNIQUE NOT NULL,
    valoare TEXT,
    tip ENUM('text', 'textarea', 'numeric', 'email', 'tel') DEFAULT 'text',
    categorie VARCHAR(50),
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO setari_site (cheie, valoare, tip, categorie) VALUES
('telefon', '+32 123 456 789', 'tel', 'contact'),
('telefon_urgente', '+32 987 654 321', 'tel', 'contact'),
('email', 'info@petrurenov.be', 'email', 'contact'),
('adresa', 'Wemmel 1780, Bélgica', 'text', 'contact'),
('program_luni_vineri', '8:00 - 18:00', 'text', 'program'),
('program_sambata', '9:00 - 14:00', 'text', 'program'),
('program_domin8ica', 'Cerrado', 'text', 'program'),
('meta_title', 'Petru Renov - Renovaciones Profesionales en Bélgica', 'text', 'seo'),
('meta_description', 'Más de 10 años transformando espacios con calidad profesional en Wemmel y toda Bélgica', 'textarea', 'seo');

-- ========================================
-- 7. TABEL DESPRE COMPANIE
-- ========================================
CREATE TABLE despre_companie (
    id INT AUTO_INCREMENT PRIMARY KEY,
    sectiune VARCHAR(50) NOT NULL,
    titlu_es VARCHAR(200),
    continut TEXT,
    ordine INT DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO despre_companie (sectiune, titlu_es, continut, ordine) VALUES
('historia', 'Nuestra Historia', 'Petru Renov nació de una simple idea: hacer que las renovaciones sean accesibles, profesionales y libres de estrés para todos. Desde nuestros humildes comienzos hace más de una década, hemos crecido hasta convertirnos en una de las empresas de renovación más confiables en Wemmel y sus alrededores.', 1),
('mision', 'Nuestra Misión', 'Transformar espacios con calidad y profesionalismo. Tu hogar merece lo mejor.', 2);

-- ========================================
-- 8. TABEL ECHIPĂ
-- ========================================
CREATE TABLE echipa (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nume VARCHAR(100),
    pozitie VARCHAR(100),
    descriere TEXT,
    imagine VARCHAR(255),
    activ TINYINT(1) DEFAULT 1,
    ordine INT DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ========================================
-- 9. TABEL MESAJE CONTACT
-- ========================================
CREATE TABLE mesaje_contact (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nume VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    telefon VARCHAR(50),
    serviciu VARCHAR(100),
    mesaj TEXT NOT NULL,
    citit TINYINT(1) DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ========================================
-- FINALIZARE
-- ========================================
-- Afișare confirmare
SELECT 'Database structure created successfully!' AS Status;
SELECT COUNT(*) AS 'Servicii importate' FROM servicii;
SELECT COUNT(*) AS 'Testimoniale importate' FROM testimoniale;
SELECT COUNT(*) AS 'Setări importate' FROM setari_site;
