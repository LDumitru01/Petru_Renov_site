<?php
/**
 * Database Functions pentru Frontend
 * Folosește tabelele existente din panel: services, news, gallery, members, partners
 */

require_once __DIR__ . '/../config/database.php';

/**
 * Obține servicii cu traduceri (ES/Franceză)
 * @param int|null $limit
 * @param string $lang Limba (ro, ru, en) - default 'ro'
 * @return array
 */
function getServicii($limit = null, $lang = 'ro') {
    $conn = get_db_connection();
    if (!$conn) return [];
    
    $sql = "SELECT s.*, st.title, st.short_desc, st.long_desc 
            FROM services s
            LEFT JOIN services_translations st ON s.id = st.service_id AND st.lang = ?
            WHERE s.is_active = 1 
            ORDER BY s.position ASC";
    
    if ($limit) {
        $sql .= " LIMIT " . intval($limit);
    }
    
    $stmt = $conn->prepare($sql);
    
    if (!$stmt) {
        error_log("Error prepare statement: " . $conn->error);
        $conn->close();
        return [];
    }
    
    $stmt->bind_param("s", $lang);
    $stmt->execute();
    $result = $stmt->get_result();
    
    $servicii = [];
    if ($result && $result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $servicii[] = $row;
        }
    }
    
    $stmt->close();
    $conn->close();
    
    return $servicii;
}

/**
 * Obține serviciu după ID
 * @param int $id
 * @return array|null
 */
function getServiciuById($id) {
    $conn = get_pdo_connection();
    if (!$conn) return null;
    
    try {
        $stmt = $conn->prepare("SELECT * FROM servicii WHERE id = ? AND activ = 1 LIMIT 1");
        $stmt->execute([$id]);
        $serviciu = $stmt->fetch(PDO::FETCH_ASSOC);
        
        return $serviciu ?: null;
        
    } catch (PDOException $e) {
        error_log("Error getServiciuById: " . $e->getMessage());
        return null;
    }
}

/**
 * Obține știri/blog posts (din tabela 'news')
 * @param int|null $limit
 * @return array
 */
function getNews($limit = null) {
    $conn = get_db_connection();
    if (!$conn) return [];
    
    $sql = "SELECT * FROM news WHERE is_active = 1 ORDER BY created_at DESC";
    if ($limit) {
        $sql .= " LIMIT " . intval($limit);
    }
    
    $result = $conn->query($sql);
    
    $news = [];
    if ($result && $result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $news[] = $row;
        }
    }
    
    $conn->close();
    return $news;
}

/**
 * Obține articol după ID
 * @param int $id
 * @return array|null
 */
function getNewsById($id) {
    $conn = get_db_connection();
    if (!$conn) return null;
    
    $sql = "SELECT * FROM news WHERE id = ? AND is_active = 1 LIMIT 1";
    $stmt = $conn->prepare($sql);
    
    if (!$stmt) {
        $conn->close();
        return null;
    }
    
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    $articol = null;
    if ($result && $result->num_rows > 0) {
        $articol = $result->fetch_assoc();
    }
    
    $stmt->close();
    $conn->close();
    
    return $articol;
}

/**
 * Obține imagini galerie
 * @param int|null $limit
 * @return array
 */
function getGalleryImages($limit = null) {
    $conn = get_db_connection();
    if (!$conn) return [];
    
    $sql = "SELECT * FROM gallery WHERE is_active = 1 ORDER BY position ASC";
    if ($limit) {
        $sql .= " LIMIT " .intval($limit);
    }
    
    $result = $conn->query($sql);
    
    $images = [];
    if ($result && $result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $images[] = $row;
        }
    }
    
    $conn->close();
    return $images;
}

/**
 * Obține membrii echipei
 * @param int|null $limit
 * @return array
 */
function getMembri($limit = null) {
    $conn = get_db_connection();
    if (!$conn) return [];
    
    $sql = "SELECT * FROM members WHERE is_active = 1 ORDER BY position ASC";
    if ($limit) {
        $sql .= " LIMIT " . intval($limit);
    }
    
    $result = $conn->query($sql);
    
    $membri = [];
    if ($result && $result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $membri[] = $row;
        }
    }
    
    $conn->close();
    return $membri;
}

/**
 * Obține partneri activi
 * @param int|null $limit
 * @return array
 */
function getPartneri($limit = null) {
    $conn = get_db_connection();
    if (!$conn) return [];
    
    $sql = "SELECT * FROM partners WHERE is_active = 1 ORDER BY position ASC";
    if ($limit) {
        $sql .= " LIMIT " . intval($limit);
    }
    
    $result = $conn->query($sql);
    
    $partneri = [];
    if ($result && $result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $partneri[] = $row;
        }
    }
    
    $conn->close();
    return $partneri;
}

/**
 * Salvează mesaj contact în BD
 * @param array $data Array cu: name, email, phone, message, service
 * @return bool
 */
function salveMesajContact($data) {
    $conn = get_db_connection();
    if (!$conn) return false;
    
    $sql = "INSERT INTO messages (name, email, phone, message, service) VALUES (?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    
    if (!$stmt) {
        $conn->close();
        return false;
    }
    
    $stmt->bind_param("sssss", 
        $data['name'], 
        $data['email'], 
        $data['phone'], 
        $data['message'],
        $data['service']
    );
    
    $success = $stmt->execute();
    
    $stmt->close();
    $conn->close();
    
    return $success;
}

// ============================================================================
// BLOG FUNCTIONS
// ============================================================================

/**
 * Get all published blog posts with pagination and filters
 * @param string $lang Language (ro, es)
 * @param string|null $category Category slug filter
 * @param string|null $tag Tag slug filter
 * @param int $limit Posts per page
 * @param int $offset Offset for pagination
 * @return array
 */
function getBlogPosts($lang = 'es', $category = null, $tag = null, $limit = 9, $offset = 0) {
    $conn = get_db_connection();
    if (!$conn) return [];
    
    $titleCol = ($lang === 'ro') ? 'bp.title_ro' : 'bp.title_es';
    $excerptCol = ($lang === 'ro') ? 'bp.excerpt_ro' : 'bp.excerpt_es';
    $categoryNameCol = ($lang === 'ro') ? 'bc.name_ro' : 'bc.name_es';
    
    $sql = "SELECT bp.id, bp.slug, bp.featured_image, bp.views, bp.published_at, bp.created_at,
                   $titleCol as title, 
                   $excerptCol as excerpt,
                   $categoryNameCol as category_name,
                   bc.slug as category_slug,
                   au.username as author_name
            FROM blog_posts bp
            INNER JOIN blog_categories bc ON bp.category_id = bc.id
            INNER JOIN admin_users au ON bp.author_id = au.id
            WHERE bp.status = 'published'";
    
    // Add category filter
    if ($category) {
        $sql .= " AND bc.slug = ?";
    }
    
    // Add tag filter
    if ($tag) {
        $sql .= " AND bp.id IN (
            SELECT bpt.post_id FROM blog_post_tags bpt
            INNER JOIN blog_tags bt ON bpt.tag_id = bt.id
            WHERE bt.slug = ?
        )";
    }
    
    $sql .= " ORDER BY bp.published_at DESC, bp.created_at DESC
              LIMIT ? OFFSET ?";
    
    $stmt = $conn->prepare($sql);
    if (!$stmt) {
        error_log("Error prepare statement getBlogPosts: " . $conn->error);
        $conn->close();
        return [];
    }
    
    // Bind parameters dynamically
    if ($category && $tag) {
        $stmt->bind_param("ssii", $category, $tag, $limit, $offset);
    } elseif ($category) {
        $stmt->bind_param("sii", $category, $limit, $offset);
    } elseif ($tag) {
        $stmt->bind_param("sii", $tag, $limit, $offset);
    } else {
        $stmt->bind_param("ii", $limit, $offset);
    }
    
    $stmt->execute();
    $result = $stmt->get_result();
    
    $posts = [];
    if ($result && $result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $posts[] = $row;
        }
    }
    
    $stmt->close();
    $conn->close();
    
    return $posts;
}

/**
 * Get single blog post by slug
 * @param string $slug Post slug
 * @param string $lang Language (ro, es)
 * @return array|null
 */
function getBlogPostBySlug($slug, $lang = 'es') {
    $conn = get_db_connection();
    if (!$conn) return null;
    
    $titleCol = ($lang === 'ro') ? 'bp.title_ro' : 'bp.title_es';
    $contentCol = ($lang === 'ro') ? 'bp.content_ro' : 'bp.content_es';
    $excerptCol = ($lang === 'ro') ? 'bp.excerpt_ro' : 'bp.excerpt_es';
    $metaDescCol = ($lang === 'ro') ? 'bp.meta_description_ro' : 'bp.meta_description_es';
    $categoryNameCol = ($lang === 'ro') ? 'bc.name_ro' : 'bc.name_es';
    
    $sql = "SELECT bp.id, bp.slug, bp.featured_image, bp.views, bp.published_at, bp.created_at, bp.category_id,
                   $titleCol as title, 
                   $contentCol as content,
                   $excerptCol as excerpt,
                   $metaDescCol as meta_description,
                   $categoryNameCol as category_name,
                   bc.slug as category_slug,
                   au.username as author_name,
                   au.email as author_email
            FROM blog_posts bp
            INNER JOIN blog_categories bc ON bp.category_id = bc.id
            INNER JOIN admin_users au ON bp.author_id = au.id
            WHERE bp.slug = ? AND bp.status = 'published'
            LIMIT 1";
    
    $stmt = $conn->prepare($sql);
    if (!$stmt) {
        error_log("Error prepare statement getBlogPostBySlug: " . $conn->error);
        $conn->close();
        return null;
    }
    
    $stmt->bind_param("s", $slug);
    $stmt->execute();
    $result = $stmt->get_result();
    
    $post = null;
    if ($result && $result->num_rows > 0) {
        $post = $result->fetch_assoc();
    }
    
    $stmt->close();
    $conn->close();
    
    return $post;
}

/**
 * Get all blog categories with post counts
 * @param string $lang Language (ro, es)
 * @return array
 */
function getBlogCategories($lang = 'es') {
    $conn = get_db_connection();
    if (!$conn) return [];
    
    $nameCol = ($lang === 'ro') ? 'bc.name_ro' : 'bc.name_es';
    
    $sql = "SELECT bc.id, bc.slug, $nameCol as name,
                   COUNT(bp.id) as post_count
            FROM blog_categories bc
            LEFT JOIN blog_posts bp ON bc.id = bp.category_id AND bp.status = 'published'
            WHERE bc.is_active = 1
            GROUP BY bc.id, bc.slug, $nameCol
            ORDER BY $nameCol ASC";
    
    $result = $conn->query($sql);
    
    $categories = [];
    if ($result && $result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $categories[] = $row;
        }
    }
    
    $conn->close();
    return $categories;
}

/**
 * Get all blog tags with post counts
 * @param string $lang Language (ro, es)
 * @return array
 */
function getBlogTags($lang = 'es') {
    $conn = get_db_connection();
    if (!$conn) return [];
    
    $nameCol = ($lang === 'ro') ? 'bt.name_ro' : 'bt.name_es';
    
    $sql = "SELECT bt.id, bt.slug, $nameCol as name,
                   COUNT(bpt.post_id) as post_count
            FROM blog_tags bt
            LEFT JOIN blog_post_tags bpt ON bt.id = bpt.tag_id
            LEFT JOIN blog_posts bp ON bpt.post_id = bp.id AND bp.status = 'published'
            GROUP BY bt.id, bt.slug, $nameCol
            HAVING post_count > 0
            ORDER BY post_count DESC, $nameCol ASC";
    
    $result = $conn->query($sql);
    
    $tags = [];
    if ($result && $result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $tags[] = $row;
        }
    }
    
    $conn->close();
    return $tags;
}

/**
 * Get tags for a specific blog post
 * @param int $postId Post ID
 * @param string $lang Language (ro, es)
 * @return array
 */
function getPostTags($postId, $lang = 'es') {
    $conn = get_db_connection();
    if (!$conn) return [];
    
    $nameCol = ($lang === 'ro') ? 'bt.name_ro' : 'bt.name_es';
    
    $sql = "SELECT bt.id, bt.slug, $nameCol as name
            FROM blog_tags bt
            INNER JOIN blog_post_tags bpt ON bt.id = bpt.tag_id
            WHERE bpt.post_id = ?
            ORDER BY $nameCol ASC";
    
    $stmt = $conn->prepare($sql);
    if (!$stmt) {
        $conn->close();
        return [];
    }
    
    $stmt->bind_param("i", $postId);
    $stmt->execute();
    $result = $stmt->get_result();
    
    $tags = [];
    if ($result && $result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $tags[] = $row;
        }
    }
    
    $stmt->close();
    $conn->close();
    
    return $tags;
}

/**
 * Get related posts (same category, different post)
 * @param int $postId Current post ID
 * @param int $categoryId Category ID
 * @param string $lang Language (ro, es)
 * @param int $limit Maximum results
 * @return array
 */
function getRelatedPosts($postId, $categoryId, $lang = 'es', $limit = 3) {
    $conn = get_db_connection();
    if (!$conn) return [];
    
    $titleCol = ($lang === 'ro') ? 'bp.title_ro' : 'bp.title_es';
    $excerptCol = ($lang === 'ro') ? 'bp.excerpt_ro' : 'bp.excerpt_es';
    
    $sql = "SELECT bp.id, bp.slug, bp.featured_image, bp.views, bp.published_at,
                   $titleCol as title, 
                   $excerptCol as excerpt,
                   au.username as author_name
            FROM blog_posts bp
            INNER JOIN admin_users au ON bp.author_id = au.id
            WHERE bp.category_id = ? 
              AND bp.id != ? 
              AND bp.status = 'published'
            ORDER BY bp.published_at DESC
            LIMIT ?";
    
    $stmt = $conn->prepare($sql);
    if (!$stmt) {
        error_log("Error prepare statement getRelatedPosts: " . $conn->error);
        $conn->close();
        return [];
    }
    
    $stmt->bind_param("iii", $categoryId, $postId, $limit);
    $stmt->execute();
    $result = $stmt->get_result();
    
    $posts = [];
    if ($result && $result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $posts[] = $row;
        }
    }
    
    $stmt->close();
    $conn->close();
    
    return $posts;
}

/**
 * Get recent blog posts
 * @param string $lang Language (ro, es)
 * @param int $limit Maximum results
 * @return array
 */
function getRecentBlogPosts($lang = 'es', $limit = 5) {
    $conn = get_db_connection();
    if (!$conn) return [];
    
    $titleCol = ($lang === 'ro') ? 'title_ro' : 'title_es';
    
    $sql = "SELECT id, slug, featured_image, published_at, $titleCol as title
            FROM blog_posts
            WHERE status = 'published'
            ORDER BY published_at DESC, created_at DESC
            LIMIT ?";
    
    $stmt = $conn->prepare($sql);
    if (!$stmt) {
        $conn->close();
        return [];
    }
    
    $stmt->bind_param("i", $limit);
    $stmt->execute();
    $result = $stmt->get_result();
    
    $posts = [];
    if ($result && $result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $posts[] = $row;
        }
    }
    
    $stmt->close();
    $conn->close();
    
    return $posts;
}

/**
 * Increment post views
 * @param int $postId Post ID
 * @return bool
 */
function incrementPostViews($postId) {
    $conn = get_db_connection();
    if (!$conn) return false;
    
    $sql = "UPDATE blog_posts SET views = views + 1 WHERE id = ?";
    $stmt = $conn->prepare($sql);
    
    if (!$stmt) {
        $conn->close();
        return false;
    }
    
    $stmt->bind_param("i", $postId);
    $success = $stmt->execute();
    
    $stmt->close();
    $conn->close();
    
    return $success;
}

/**
 * Get total published posts count (for pagination)
 * @param string|null $category Category slug filter
 * @param string|null $tag Tag slug filter
 * @return int
 */
function getTotalBlogPostsCount($category = null, $tag = null) {
    $conn = get_db_connection();
    if (!$conn) return 0;
    
    $sql = "SELECT COUNT(bp.id) as total
            FROM blog_posts bp
            INNER JOIN blog_categories bc ON bp.category_id = bc.id
            WHERE bp.status = 'published'";
    
    if ($category) {
        $sql .= " AND bc.slug = ?";
    }
    
    if ($tag) {
        $sql .= " AND bp.id IN (
            SELECT bpt.post_id FROM blog_post_tags bpt
            INNER JOIN blog_tags bt ON bpt.tag_id = bt.id
            WHERE bt.slug = ?
        )";
    }
    
    $stmt = $conn->prepare($sql);
    if (!$stmt) {
        $conn->close();
        return 0;
    }
    
    if ($category && $tag) {
        $stmt->bind_param("ss", $category, $tag);
    } elseif ($category) {
        $stmt->bind_param("s", $category);
    } elseif ($tag) {
        $stmt->bind_param("s", $tag);
    }
    
    $stmt->execute();
    $result = $stmt->get_result();
    
    $total = 0;
    if ($result && $result->num_rows > 0) {
        $row = $result->fetch_assoc();
        $total = $row['total'];
    }
    
    $stmt->close();
    $conn->close();
    
    return $total;
}

// ============================================================================
// FUNCȚII PENTRU SERVICII (tabela `servicii`)
// ============================================================================

/**
 * Get all servicii from database
 * @param bool $onlyActive Get only active services
 * @param bool $onlyPrincipal Get only principal services
 * @return array
 */
function getAllServicii($onlyActive = true, $onlyPrincipal = false) {
    $conn = get_pdo_connection();
    if (!$conn) return [];
    
    try {
        $sql = "SELECT * FROM servicii WHERE 1=1";
        
        if ($onlyActive) {
            $sql .= " AND activ = 1";
        }
        
        if ($onlyPrincipal) {
            $sql .= " AND is_principal = 1";
        }
        
        $sql .= " ORDER BY ordine ASC, id DESC";
        
        $stmt = $conn->query($sql);
        $servicii = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        return $servicii;
        
    } catch (PDOException $e) {
        error_log("Error getAllServicii: " . $e->getMessage());
        return [];
    }
}

/**
 * Get serviciu by slug
 * @param string $slug Service slug
 * @return array|null
 */
function getServiciuBySlug($slug) {
    $conn = get_pdo_connection();
    if (!$conn) return null;
    
    try {
        $stmt = $conn->prepare("SELECT * FROM servicii WHERE slug = ? AND activ = 1 LIMIT 1");
        $stmt->execute([$slug]);
        $serviciu = $stmt->fetch(PDO::FETCH_ASSOC);
        
        return $serviciu ?: null;
        
    } catch (PDOException $e) {
        error_log("Error getServiciuBySlug: " . $e->getMessage());
        return null;
    }
}

/**
 * Get servicii caracteristici for a service
 * @param int $serviciuId Service ID
 * @return array
 */
function getServiciuCaracteristici($serviciuId) {
    $conn = get_db_connection();
    if (!$conn) return [];
    
    $sql = "SELECT * FROM servicii_caracteristici WHERE serviciu_id = ? ORDER BY ordine ASC";
    $stmt = $conn->prepare($sql);
    
    if (!$stmt) {
        $conn->close();
        return [];
    }
    
    $stmt->bind_param("i", $serviciuId);
    $stmt->execute();
    $result = $stmt->get_result();
    
    $caracteristici = [];
    if ($result && $result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $caracteristici[] = $row;
        }
    }
    
    $stmt->close();
    $conn->close();
    
    return $caracteristici;
}

/**
 * Get proces lucru steps for a service
 * @param int $serviciuId Service ID
 * @return array
 */
function getProcesLucru($serviciuId) {
    $conn = get_db_connection();
    if (!$conn) return [];
    
    $sql = "SELECT * FROM proces_lucru WHERE serviciu_id = ? ORDER BY etapa_nr ASC";
    $stmt = $conn->prepare($sql);
    
    if (!$stmt) {
        $conn->close();
        return [];
    }
    
    $stmt->bind_param("i", $serviciuId);
    $stmt->execute();
    $result = $stmt->get_result();
    
    $proces = [];
    if ($result && $result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $proces[] = $row;
        }
    }
    
    $stmt->close();
    $conn->close();
    
    return $proces;
}

/**
 * Get site settings from database
 * @return array Asociative array with settings [key => value]
 */
function get_setari_site() {
    static $settings = null;
    
    // Return cached settings if already loaded
    if ($settings !== null) {
        return $settings;
    }
    
    $settings = [];
    $conn = get_db_connection();
    
    if ($conn) {
        $result = $conn->query("SELECT cheie, valoare FROM setari_site");
        if ($result) {
            while ($row = $result->fetch_assoc()) {
                $settings[$row['cheie']] = $row['valoare'];
            }
        }
        $conn->close();
    }
    
    // Default values if not in database
    $defaults = [
        'telefon' => '+32 123 456 789',
        'telefon_urgente' => '+32 987 654 321',
        'email' => 'info@petrurenov.be',
        'adresa' => 'Bruxelles, Belgique',
        'program_luni_vineri' => '8:00 - 18:00',
        'program_sambata' => '9:00 - 14:00',
        'program_duminica' => 'Fermé',
        'meta_title' => 'Petru Renov - Rénovation Professionnelle',
        'meta_description' => 'Services de rénovation professionnelle en Belgique'
    ];
    
    // Merge with defaults (database values take priority)
    $settings = array_merge($defaults, $settings);
    
    return $settings;
}

/**
 * Get specific setting by key
 * @param string $key Setting key
 * @param mixed $default Default value if setting not found
 * @return mixed Setting value or default
 */
function get_setare($key, $default = '') {
    $settings = get_setari_site();
    return $settings[$key] ?? $default;
}
?>
