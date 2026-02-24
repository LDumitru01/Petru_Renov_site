<?php
/**
 * Home Blog Section - Latest Blog Posts
 * Displays 3 most recent blog posts on homepage
 */

// Include path and database functions if not already included
if (!function_exists('base_url')) {
    require_once __DIR__ . '/../config/paths.php';
}
if (!function_exists('getRecentBlogPosts')) {
    require_once __DIR__ . '/../db-functions.php';
}

// Detect language (default to Spanish)
$lang = isset($lang) ? $lang : 'es';

// Translations
$translations = [
    'es' => [
        'section_title' => 'Últimos Artículos',
        'section_subtitle' => 'Consejos y novedades del mundo de la renovación',
        'read_more' => 'Leer más',
        'view_all' => 'Ver más artículos',
        'by' => 'Por',
        'no_posts' => 'No hay artículos publicados todavía.'
    ],
    'ro' => [
        'section_title' => 'Articole Recente',
        'section_subtitle' => 'Sfaturi și noutăți din lumea renovărilor',
        'read_more' => 'Citește mai mult',
        'view_all' => 'Vezi mai multe articole',
        'by' => 'De',
        'no_posts' => 'Nu există articole publicate încă.'
    ],
    'fr' => [
        'section_title' => 'Derniers Articles',
        'section_subtitle' => 'Conseils et actualités du monde de la rénovation',
        'read_more' => 'Lire la suite',
        'view_all' => 'Voir plus d\'articles',
        'by' => 'Par',
        'no_posts' => 'Aucun article publié pour le moment.'
    ]
];

$t = $translations[$lang];

// Get 3 most recent blog posts
$recentPosts = getRecentBlogPosts($lang, 3);
?>

<!-- Latest Blog Posts Section -->
<section class="py-16 bg-white">
    <div class="container mx-auto px-4">
        <!-- Section Header -->
        <div class="text-center mb-12">
            <h2 class="text-3xl md:text-4xl font-bold font-serif mb-4 text-[#111111]">
                <?php echo $t['section_title']; ?>
            </h2>
            <p class="text-lg text-[#CFCFCF] max-w-2xl mx-auto">
                <?php echo $t['section_subtitle']; ?>
            </p>
        </div>
        
        <?php if (empty($recentPosts)): ?>
            <!-- Empty State -->
            <div class="text-center py-12">
                <svg class="w-24 h-24 mx-auto text-gray-300 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                </svg>
                <p class="text-gray-600 text-lg"><?php echo $t['no_posts']; ?></p>
            </div>
        <?php else: ?>
            <!-- Blog Posts Grid -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <?php foreach ($recentPosts as $post): 
                    // Get full post data for better display
                    $fullPost = getBlogPostBySlug($post['slug'], $lang);
                    if (!$fullPost) continue;
                    
                    // Format date
                    $postDate = $post['published_at'] ? $post['published_at'] : date('Y-m-d H:i:s');
                    $dateFormatted = date('d M Y', strtotime($postDate));
                    
                    // Truncate excerpt
                    $excerpt = $fullPost['excerpt'] ? $fullPost['excerpt'] : '';
                    if (strlen($excerpt) > 150) {
                        $excerpt = substr($excerpt, 0, 150) . '...';
                    }
                ?>
                <article class="bg-white border border-gray-200 rounded-lg overflow-hidden hover:shadow-xl transition-all duration-300 group">
                    <!-- Featured Image -->
                    <a href="<?php echo base_url('post.php'); ?>?slug=<?php echo urlencode($post['slug']); ?>&lang=<?php echo $lang; ?>" 
                       class="block relative overflow-hidden h-56">
                        <?php if ($post['featured_image']): ?>
                            <img src="<?php echo htmlspecialchars($post['featured_image']); ?>" 
                                 alt="<?php echo htmlspecialchars($post['title']); ?>"
                                 class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-300"
                                 loading="lazy">
                        <?php else: ?>
                            <div class="w-full h-full bg-gradient-to-br from-[#1F1F1F] to-[#8B6A45] flex items-center justify-center">
                                <svg class="w-20 h-20 text-white/50" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                </svg>
                            </div>
                        <?php endif; ?>
                        
                        <!-- Category Badge -->
                        <?php if (isset($fullPost['category_name'])): ?>
                        <div class="absolute top-3 left-3">
                            <span class="bg-[#8B6A45] text-white text-xs font-semibold px-3 py-1 rounded-full">
                                <?php echo htmlspecialchars($fullPost['category_name']); ?>
                            </span>
                        </div>
                        <?php endif; ?>
                    </a>
                    
                    <!-- Content -->
                    <div class="p-6">
                        <div class="text-sm text-gray-500 mb-2">
                            <?php if (isset($fullPost['author_name'])): ?>
                            <span><?php echo $t['by']; ?> <?php echo htmlspecialchars($fullPost['author_name']); ?></span>
                            <span class="mx-2">•</span>
                            <?php endif; ?>
                            <span><?php echo $dateFormatted; ?></span>
                        </div>
                        
                        <h3 class="text-xl font-bold font-serif mb-3 line-clamp-2">
                            <a href="<?php echo base_url('post.php'); ?>?slug=<?php echo urlencode($post['slug']); ?>&lang=<?php echo $lang; ?>" 
                               class="text-[#111111] hover:text-[#8B6A45] transition-colors">
                                <?php echo htmlspecialchars($post['title']); ?>
                            </a>
                        </h3>
                        
                        <?php if ($excerpt): ?>
                        <p class="text-gray-600 mb-4 text-sm line-clamp-3">
                            <?php echo htmlspecialchars($excerpt); ?>
                        </p>
                        <?php endif; ?>
                        
                        <a href="<?php echo base_url('post.php'); ?>?slug=<?php echo urlencode($post['slug']); ?>&lang=<?php echo $lang; ?>" 
                           class="inline-flex items-center text-[#8B6A45] hover:text-[#111111] font-semibold transition-colors text-sm">
                            <?php echo $t['read_more']; ?>
                            <svg class="w-4 h-4 ml-2 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                            </svg>
                        </a>
                    </div>
                </article>
                <?php endforeach; ?>
            </div>
            
            <!-- View All Button -->
            <div class="text-center mt-12">
                <a href="<?php echo base_url('blog.php'); ?>?lang=<?php echo $lang; ?>" 
                   class="inline-block bg-[#8B6A45] text-white px-8 py-3 hover:bg-[#111111] transition-colors font-semibold">
                    <?php echo $t['view_all']; ?>
                </a>
            </div>
        <?php endif; ?>
    </div>
</section>

<style>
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
