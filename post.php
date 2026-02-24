<?php 
// Language detection
$lang = 'es'; // Default language
if (isset($_GET['lang']) && in_array($_GET['lang'], ['ro', 'es'])) {
    $lang = $_GET['lang'];
}

// Translations
$translations = [
    'es' => [
        'not_found_title' => 'Artículo No Encontrado',
        'not_found_message' => 'Lo sentimos, el artículo que buscas no existe o ha sido eliminado.',
        'back_to_blog' => 'Volver al Blog',
        'by' => 'Por',
        'on' => 'el',
        'views' => 'visitas',
        'category' => 'Categoría',
        'tags' => 'Tags',
        'share' => 'Compartir',
        'about_author' => 'Sobre el Autor',
        'related_posts' => 'Artículos Relacionados',
        'read_more' => 'Leer más',
        'comments_title' => 'Comentarios',
        'comments_coming_soon' => 'La sección de comentarios estará disponible pronto.',
        'recent_posts' => 'Artículos Recientes'
    ],
    'ro' => [
        'not_found_title' => 'Articol Negăsit',
        'not_found_message' => 'Ne pare rău, articolul pe care îl cauți nu există sau a fost șters.',
        'back_to_blog' => 'Înapoi la Blog',
        'by' => 'De',
        'on' => 'pe',
        'views' => 'vizualizări',
        'category' => 'Categorie',
        'tags' => 'Tag-uri',
        'share' => 'Distribuie',
        'about_author' => 'Despre Autor',
        'related_posts' => 'Articole Similare',
        'read_more' => 'Citește mai mult',
        'comments_title' => 'Comentarii',
        'comments_coming_soon' => 'Secțiunea de comentarii va fi disponibilă în curând.',
        'recent_posts' => 'Articole Recente'
    ]
];

$t = $translations[$lang];

// Include path and database functions
require_once __DIR__ . '/config/paths.php';
require_once 'includes/db-functions.php';

// Get post slug from URL
$slug = isset($_GET['slug']) ? trim($_GET['slug']) : '';

if (empty($slug)) {
    header('Location: ' . base_url('blog.php?lang=' . $lang));
    exit;
}

// Get post data
$post = getBlogPostBySlug($slug, $lang);

// 404 if post not found
if (!$post) {
    $page_title = $t['not_found_title'];
    include 'includes/header.php';
    ?>
    <section class="py-20 bg-white">
        <div class="container mx-auto px-4 text-center">
            <svg class="w-32 h-32 mx-auto text-gray-300 mb-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
            </svg>
            <h1 class="text-4xl font-bold font-serif mb-4 text-[#111111]"><?php echo $t['not_found_title']; ?></h1>
            <p class="text-gray-600 mb-8 text-lg"><?php echo $t['not_found_message']; ?></p>
            <a href="<?php echo base_url('blog.php'); ?>?lang=<?php echo $lang; ?>" 
               class="inline-block bg-[#8B6A45] text-white px-8 py-3 hover:bg-[#111111] transition-colors font-semibold">
                <?php echo $t['back_to_blog']; ?>
            </a>
        </div>
    </section>
    <?php
    include 'includes/footer.php';
    exit;
}

// Increment view count
incrementPostViews($post['id']);

// Get related data
$postTags = getPostTags($post['id'], $lang);
$relatedPosts = getRelatedPosts($post['id'], $post['category_id'], $lang, 3);
$recentPosts = getRecentBlogPosts($lang, 5);

// Format date
$postDate = $post['published_at'] ? $post['published_at'] : $post['created_at'];
$dateFormatted = date('d F Y', strtotime($postDate));

// Page title and meta
$page_title = $post['title'];
$meta_description = $post['meta_description'] ? $post['meta_description'] : $post['excerpt'];

// Encode URL for sharing
$currentUrl = urlencode('http://' . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI']);
$shareTitle = urlencode($post['title']);

include 'includes/header.php'; 
?>

<!-- Add Open Graph and Twitter Card meta tags -->
<meta property="og:title" content="<?php echo htmlspecialchars($post['title']); ?>" />
<meta property="og:description" content="<?php echo htmlspecialchars($meta_description); ?>" />
<?php if ($post['featured_image']): ?>
<meta property="og:image" content="<?php echo htmlspecialchars($post['featured_image']); ?>" />
<?php endif; ?>
<meta property="og:url" content="<?php echo htmlspecialchars($_SERVER['REQUEST_URI']); ?>" />
<meta property="og:type" content="article" />
<meta name="twitter:card" content="summary_large_image" />
<meta name="twitter:title" content="<?php echo htmlspecialchars($post['title']); ?>" />
<meta name="twitter:description" content="<?php echo htmlspecialchars($meta_description); ?>" />
<?php if ($post['featured_image']): ?>
<meta name="twitter:image" content="<?php echo htmlspecialchars($post['featured_image']); ?>" />
<?php endif; ?>

<!-- Article Header -->
<article class="bg-white">
    <!-- Featured Image -->
    <?php if ($post['featured_image']): ?>
    <div class="w-full h-[400px] md:h-[500px] bg-gray-200 overflow-hidden">
        <img src="<?php echo htmlspecialchars($post['featured_image']); ?>" 
             alt="<?php echo htmlspecialchars($post['title']); ?>"
             class="w-full h-full object-cover">
    </div>
    <?php endif; ?>
    
    <!-- Article Content -->
    <div class="container mx-auto px-4 py-12">
        <div class="max-w-4xl mx-auto">
            
            <!-- Category Badge -->
            <div class="mb-4">
                <a href="<?php echo base_url('blog.php'); ?>?category=<?php echo urlencode($post['category_slug']); ?>&lang=<?php echo $lang; ?>" 
                   class="inline-block bg-[#8B6A45] text-white text-sm font-semibold px-4 py-1 rounded-full hover:bg-[#111111] transition-colors">
                    <?php echo htmlspecialchars($post['category_name']); ?>
                </a>
            </div>
            
            <!-- Title -->
            <h1 class="text-4xl md:text-5xl font-bold font-serif mb-6 text-[#111111] leading-tight">
                <?php echo htmlspecialchars($post['title']); ?>
            </h1>
            
            <!-- Meta Info -->
            <div class="flex flex-wrap items-center gap-4 text-gray-600 mb-8 pb-8 border-b border-gray-200">
                <div class="flex items-center">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                    </svg>
                    <span><?php echo $t['by']; ?> <strong><?php echo htmlspecialchars($post['author_name']); ?></strong></span>
                </div>
                <span>•</span>
                <div class="flex items-center">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                    </svg>
                    <span><?php echo $dateFormatted; ?></span>
                </div>
                <span>•</span>
                <div class="flex items-center">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                    </svg>
                    <span><?php echo number_format($post['views']); ?> <?php echo $t['views']; ?></span>
                </div>
            </div>
            
            <!-- Main Content -->
            <div class="prose prose-lg max-w-none mb-12">
                <div class="article-content text-gray-800 leading-relaxed">
                    <?php echo $post['content']; ?>
                </div>
            </div>
            
            <!-- Tags -->
            <?php if (!empty($postTags)): ?>
            <div class="mb-8 pb-8 border-b border-gray-200">
                <h3 class="text-sm font-semibold text-gray-600 mb-3"><?php echo $t['tags']; ?>:</h3>
                <div class="flex flex-wrap gap-2">
                    <?php foreach ($postTags as $tag): ?>
                    <a href="<?php echo base_url('blog.php'); ?>?tag=<?php echo urlencode($tag['slug']); ?>&lang=<?php echo $lang; ?>" 
                       class="inline-block bg-[#F5F5F5] px-4 py-2 rounded-full text-sm text-gray-700 hover:bg-[#8B6A45] hover:text-white transition-colors">
                        #<?php echo htmlspecialchars($tag['name']); ?>
                    </a>
                    <?php endforeach; ?>
                </div>
            </div>
            <?php endif; ?>
            
            <!-- Share Buttons -->
            <div class="mb-12 pb-8 border-b border-gray-200">
                <h3 class="text-sm font-semibold text-gray-600 mb-3"><?php echo $t['share']; ?>:</h3>
                <div class="flex flex-wrap gap-3">
                    <!-- Facebook -->
                    <a href="https://www.facebook.com/sharer/sharer.php?u=<?php echo $currentUrl; ?>" 
                       target="_blank" rel="noopener noreferrer"
                       class="inline-flex items-center gap-2 bg-[#3b5998] text-white px-4 py-2 rounded hover:opacity-90 transition-opacity">
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/>
                        </svg>
                        Facebook
                    </a>
                    
                    <!-- Twitter -->
                    <a href="https://twitter.com/intent/tweet?url=<?php echo $currentUrl; ?>&text=<?php echo $shareTitle; ?>" 
                       target="_blank" rel="noopener noreferrer"
                       class="inline-flex items-center gap-2 bg-[#1DA1F2] text-white px-4 py-2 rounded hover:opacity-90 transition-opacity">
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M23.953 4.57a10 10 0 01-2.825.775 4.958 4.958 0 002.163-2.723c-.951.555-2.005.959-3.127 1.184a4.92 4.92 0 00-8.384 4.482C7.69 8.095 4.067 6.13 1.64 3.162a4.822 4.822 0 00-.666 2.475c0 1.71.87 3.213 2.188 4.096a4.904 4.904 0 01-2.228-.616v.06a4.923 4.923 0 003.946 4.827 4.996 4.996 0 01-2.212.085 4.936 4.936 0 004.604 3.417 9.867 9.867 0 01-6.102 2.105c-.39 0-.779-.023-1.17-.067a13.995 13.995 0 007.557 2.209c9.053 0 13.998-7.496 13.998-13.985 0-.21 0-.42-.015-.63A9.935 9.935 0 0024 4.59z"/>
                        </svg>
                        Twitter
                    </a>
                    
                    <!-- WhatsApp -->
                    <a href="https://wa.me/?text=<?php echo $shareTitle; ?>%20<?php echo $currentUrl; ?>" 
                       target="_blank" rel="noopener noreferrer"
                       class="inline-flex items-center gap-2 bg-[#25D366] text-white px-4 py-2 rounded hover:opacity-90 transition-opacity">
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413Z"/>
                        </svg>
                        WhatsApp
                    </a>
                    
                    <!-- Email -->
                    <a href="mailto:?subject=<?php echo $shareTitle; ?>&body=<?php echo $currentUrl; ?>" 
                       class="inline-flex items-center gap-2 bg-gray-600 text-white px-4 py-2 rounded hover:opacity-90 transition-opacity">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                        </svg>
                        Email
                    </a>
                </div>
            </div>
            
            <!-- Author Box -->
            <div class="bg-[#F5F5F5] p-6 rounded-lg mb-12">
                <h3 class="text-xl font-bold font-serif mb-3 text-[#111111]"><?php echo $t['about_author']; ?></h3>
                <div class="flex items-start gap-4">
                    <div class="w-16 h-16 bg-[#8B6A45] rounded-full flex items-center justify-center text-white text-2xl font-bold flex-shrink-0">
                        <?php echo strtoupper(substr($post['author_name'], 0, 1)); ?>
                    </div>
                    <div class="flex-1">
                        <h4 class="font-semibold text-lg mb-1"><?php echo htmlspecialchars($post['author_name']); ?></h4>
                        <p class="text-gray-600 text-sm">
                            <?php echo htmlspecialchars($post['author_email']); ?>
                        </p>
                    </div>
                </div>
            </div>
            
            <!-- Comments Placeholder -->
            <div class="bg-white border border-gray-200 p-8 rounded-lg mb-12">
                <h3 class="text-2xl font-bold font-serif mb-4 text-[#111111]"><?php echo $t['comments_title']; ?></h3>
                <p class="text-gray-600"><?php echo $t['comments_coming_soon']; ?></p>
            </div>
            
        </div>
    </div>
</article>

<!-- Related Posts -->
<?php if (!empty($relatedPosts)): ?>
<section class="py-16 bg-[#F5F5F5]">
    <div class="container mx-auto px-4">
        <h2 class="text-3xl md:text-4xl font-bold font-serif text-center mb-12 text-[#111111]">
            <?php echo $t['related_posts']; ?>
        </h2>
        
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 max-w-5xl mx-auto">
            <?php foreach ($relatedPosts as $relatedPost): 
                $relatedExcerpt = $relatedPost['excerpt'] ? $relatedPost['excerpt'] : '';
                if (strlen($relatedExcerpt) > 120) {
                    $relatedExcerpt = substr($relatedExcerpt, 0, 120) . '...';
                }
                $relatedDate = date('d M Y', strtotime($relatedPost['published_at']));
            ?>
            <article class="bg-white rounded-lg overflow-hidden hover:shadow-xl transition-shadow">
                <a href="<?php echo base_url('post.php'); ?>?slug=<?php echo urlencode($relatedPost['slug']); ?>&lang=<?php echo $lang; ?>" class="block">
                    <?php if ($relatedPost['featured_image']): ?>
                        <img src="<?php echo htmlspecialchars($relatedPost['featured_image']); ?>" 
                             alt="<?php echo htmlspecialchars($relatedPost['title']); ?>"
                             class="w-full h-48 object-cover"
                             loading="lazy">
                    <?php else: ?>
                        <div class="w-full h-48 bg-gradient-to-br from-[#1F1F1F] to-[#8B6A45] flex items-center justify-center">
                            <svg class="w-12 h-12 text-white/50" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                            </svg>
                        </div>
                    <?php endif; ?>
                </a>
                <div class="p-5">
                    <p class="text-xs text-gray-500 mb-2"><?php echo $relatedDate; ?></p>
                    <h3 class="text-lg font-bold font-serif mb-2 line-clamp-2">
                        <a href="<?php echo base_url('post.php'); ?>?slug=<?php echo urlencode($relatedPost['slug']); ?>&lang=<?php echo $lang; ?>" 
                           class="text-[#111111] hover:text-[#8B6A45] transition-colors">
                            <?php echo htmlspecialchars($relatedPost['title']); ?>
                        </a>
                    </h3>
                    <?php if ($relatedExcerpt): ?>
                    <p class="text-sm text-gray-600 mb-3 line-clamp-2">
                        <?php echo htmlspecialchars($relatedExcerpt); ?>
                    </p>
                    <?php endif; ?>
                    <a href="<?php echo base_url('post.php'); ?>?slug=<?php echo urlencode($relatedPost['slug']); ?>&lang=<?php echo $lang; ?>" 
                       class="text-[#8B6A45] hover:text-[#111111] font-semibold text-sm transition-colors">
                        <?php echo $t['read_more']; ?> →
                    </a>
                </div>
            </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- Custom CSS for article content -->
<style>
.article-content h1, .article-content h2, .article-content h3, .article-content h4, .article-content h5, .article-content h6 {
    font-family: 'Playfair Display', serif;
    font-weight: 700;
    margin-top: 1.5em;
    margin-bottom: 0.5em;
    color: #111111;
}
.article-content h2 { font-size: 2em; }
.article-content h3 { font-size: 1.75em; }
.article-content h4 { font-size: 1.5em; }
.article-content h5 { font-size: 1.25em; }
.article-content h6 { font-size: 1.1em; }

.article-content p {
    margin-bottom: 1.25em;
    line-height: 1.8;
}

.article-content ul, .article-content ol {
    margin-bottom: 1.5em;
    padding-left: 2em;
}

.article-content li {
    margin-bottom: 0.5em;
    line-height: 1.7;
}

.article-content ul li {
    list-style-type: disc;
}

.article-content ol li {
    list-style-type: decimal;
}

.article-content blockquote {
    border-left: 4px solid #8B6A45;
    padding-left: 1.5em;
    margin: 1.5em 0;
    font-style: italic;
    color: #555;
    background: #F5F5F5;
    padding: 1em 1.5em;
}

.article-content img {
    max-width: 100%;
    height: auto;
    border-radius: 0.5em;
    margin: 1.5em 0;
}

.article-content a {
    color: #8B6A45;
    text-decoration: underline;
}

.article-content a:hover {
    color: #111111;
}

.article-content code {
    background: #F5F5F5;
    padding: 0.2em 0.4em;
    border-radius: 0.25em;
    font-family: 'Courier New', monospace;
    font-size: 0.9em;
}

.article-content pre {
    background: #1F1F1F;
    color: #CFCFCF;
    padding: 1em;
    border-radius: 0.5em;
    overflow-x: auto;
    margin: 1.5em 0;
}

.article-content pre code {
    background: transparent;
    padding: 0;
    color: inherit;
}

.article-content table {
    width: 100%;
    border-collapse: collapse;
    margin: 1.5em 0;
}

.article-content table th,
.article-content table td {
    border: 1px solid #ddd;
    padding: 0.75em;
    text-align: left;
}

.article-content table th {
    background: #F5F5F5;
    font-weight: 600;
}

.line-clamp-2 {
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
}

.line-clamp-3 {
    display: -webkit-box;
    -webkit-line-clamp: 3;
    -webkit-box-orient: vertical;
    overflow: hidden;
}
</style>

<?php include 'includes/footer.php'; ?>
