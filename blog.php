<?php 
// Language detection
$lang = 'fr'; // Default language changed to French
if (isset($_GET['lang']) && in_array($_GET['lang'], ['ro', 'es', 'fr'])) {
    $lang = $_GET['lang'];
}

// Translations
$translations = [
    'fr' => [
        'page_title' => 'Blog',
        'hero_title' => 'Notre Blog',
        'hero_subtitle' => 'Conseils, idées et tendances en rénovation',
        'read_more' => 'Lire la suite',
        'categories' => 'Catégories',
        'recent_posts' => 'Articles Récents',
        'popular_tags' => 'Tags Populaires',
        'no_posts' => 'Il n\'y a pas d\'articles publiés pour le moment.',
        'showing_category' => 'Affichage des articles de :',
        'showing_tag' => 'Articles tagués avec :',
        'all_posts' => 'Tous les Articles',
        'by' => 'Par',
        'on' => 'le',
        'views' => 'vues',
        'previous' => 'Précédent',
        'next' => 'Suivant'
    ],
    'es' => [
        'page_title' => 'Blog',
        'hero_title' => 'Nuestro Blog',
        'hero_subtitle' => 'Consejos, ideas y tendencias en renovación',
        'read_more' => 'Leer más',
        'categories' => 'Categorías',
        'recent_posts' => 'Artículos Recientes',
        'popular_tags' => 'Tags Populares',
        'no_posts' => 'No hay artículos publicados en este momento.',
        'showing_category' => 'Mostrando artículos de:',
        'showing_tag' => 'Artículos etiquetados con:',
        'all_posts' => 'Todos los Artículos',
        'by' => 'Por',
        'on' => 'el',
        'views' => 'visitas',
        'previous' => 'Anterior',
        'next' => 'Siguiente'
    ],
    'ro' => [
        'page_title' => 'Blog',
        'hero_title' => 'Blogul Nostru',
        'hero_subtitle' => 'Sfaturi, idei și tendințe în renovare',
        'read_more' => 'Citește mai mult',
        'categories' => 'Categorii',
        'recent_posts' => 'Articole Recente',
        'popular_tags' => 'Tag-uri Populare',
        'no_posts' => 'Nu există articole publicate în acest moment.',
        'showing_category' => 'Afișare articole din:',
        'showing_tag' => 'Articole etichetate cu:',
        'all_posts' => 'Toate Articolele',
        'by' => 'De',
        'on' => 'pe',
        'views' => 'vizualizări',
        'previous' => 'Anterior',
        'next' => 'Următor'
    ]
];

$t = $translations[$lang];

// Include path and database functions
require_once __DIR__ . '/config/paths.php';
require_once 'includes/db-functions.php';

// Pagination settings
$postsPerPage = 9;
$currentPage = isset($_GET['page']) ? max(1, intval($_GET['page'])) : 1;
$offset = ($currentPage - 1) * $postsPerPage;

// Get filters
$categoryFilter = isset($_GET['category']) ? trim($_GET['category']) : null;
$tagFilter = isset($_GET['tag']) ? trim($_GET['tag']) : null;

// Get posts
$posts = getBlogPosts($lang, $categoryFilter, $tagFilter, $postsPerPage, $offset);
$totalPosts = getTotalBlogPostsCount($categoryFilter, $tagFilter);
$totalPages = ceil($totalPosts / $postsPerPage);

// Get sidebar data
$categories = getBlogCategories($lang);
$recentPosts = getRecentBlogPosts($lang, 5);
$tags = getBlogTags($lang);

// Get filter name for display
$filterName = '';
if ($categoryFilter) {
    foreach ($categories as $cat) {
        if ($cat['slug'] === $categoryFilter) {
            $filterName = $cat['name'];
            break;
        }
    }
}
if ($tagFilter) {
    foreach ($tags as $tag) {
        if ($tag['slug'] === $tagFilter) {
            $filterName = $tag['name'];
            break;
        }
    }
}

$page_title = $t['page_title'];
include 'includes/header.php'; 
?>

<!-- Hero Section -->
<section class="bg-gradient-to-r from-[#1F1F1F] to-[#242424] text-white py-16 md:py-20">
    <div class="container mx-auto px-4">
        <div class="max-w-3xl mx-auto text-center">
            <h1 class="text-4xl md:text-5xl font-bold font-serif mb-6">
                <?php echo $t['hero_title']; ?>
            </h1>
            <p class="text-xl text-[#CFCFCF]">
                <?php echo $t['hero_subtitle']; ?>
            </p>
        </div>
    </div>
</section>

<!-- Main Blog Section -->
<section class="py-16 bg-white">
    <div class="container mx-auto px-4">
        <div class="flex flex-col lg:flex-row gap-8">
            
            <!-- Main Content -->
            <div class="lg:w-2/3">
                
                <!-- Filter Display -->
                <?php if ($categoryFilter || $tagFilter): ?>
                <div class="mb-6 bg-[#F5F5F5] p-4 rounded-lg flex items-center justify-between">
                    <div>
                        <span class="text-gray-600">
                            <?php echo $categoryFilter ? $t['showing_category'] : $t['showing_tag']; ?>
                        </span>
                        <span class="font-semibold text-[#8B6A45] ml-2"><?php echo htmlspecialchars($filterName); ?></span>
                    </div>
                    <a href="<?php echo base_url('blog.php'); ?>?lang=<?php echo $lang; ?>" class="text-sm text-[#8B6A45] hover:underline">
                        <?php echo $t['all_posts']; ?>
                    </a>
                </div>
                <?php endif; ?>
                
                <!-- Blog Posts Grid -->
                <?php if (empty($posts)): ?>
                    <div class="text-center py-12">
                        <svg class="w-24 h-24 mx-auto text-gray-300 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                        </svg>
                        <p class="text-gray-600 text-lg"><?php echo $t['no_posts']; ?></p>
                    </div>
                <?php else: ?>
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                        <?php foreach ($posts as $post): 
                            // Truncate excerpt
                            $excerpt = $post['excerpt'] ? $post['excerpt'] : '';
                            if (strlen($excerpt) > 150) {
                                $excerpt = substr($excerpt, 0, 150) . '...';
                            }
                            
                            // Format date
                            $postDate = $post['published_at'] ? $post['published_at'] : $post['created_at'];
                            $dateFormatted = date('d M Y', strtotime($postDate));
                        ?>
                        <article class="bg-white border border-gray-200 rounded-lg overflow-hidden hover:shadow-xl transition-all duration-300 group">
                            <!-- Featured Image -->
                            <a href="<?php echo base_url('post.php'); ?>?slug=<?php echo urlencode($post['slug']); ?>&lang=<?php echo $lang; ?>" class="block relative overflow-hidden h-48">
                                <?php if ($post['featured_image']): ?>
                                    <img src="<?php echo htmlspecialchars($post['featured_image']); ?>" 
                                         alt="<?php echo htmlspecialchars($post['title']); ?>"
                                         class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-300"
                                         loading="lazy">
                                <?php else: ?>
                                    <div class="w-full h-full bg-gradient-to-br from-[#1F1F1F] to-[#8B6A45] flex items-center justify-center">
                                        <svg class="w-16 h-16 text-white/50" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                        </svg>
                                    </div>
                                <?php endif; ?>
                                
                                <!-- Category Badge -->
                                <div class="absolute top-3 left-3">
                                    <span class="bg-[#8B6A45] text-white text-xs font-semibold px-3 py-1 rounded-full">
                                        <?php echo htmlspecialchars($post['category_name']); ?>
                                    </span>
                                </div>
                            </a>
                            
                            <!-- Content -->
                            <div class="p-5">
                                <h2 class="text-xl font-bold font-serif mb-2 line-clamp-2">
                                    <a href="<?php echo base_url('post.php'); ?>?slug=<?php echo urlencode($post['slug']); ?>&lang=<?php echo $lang; ?>" 
                                       class="text-[#111111] hover:text-[#8B6A45] transition-colors">
                                        <?php echo htmlspecialchars($post['title']); ?>
                                    </a>
                                </h2>
                                
                                <div class="text-sm text-gray-500 mb-3 flex items-center gap-3">
                                    <span><?php echo $t['by']; ?> <?php echo htmlspecialchars($post['author_name']); ?></span>
                                    <span>•</span>
                                    <span><?php echo $dateFormatted; ?></span>
                                </div>
                                
                                <?php if ($excerpt): ?>
                                <p class="text-gray-600 mb-4 text-sm line-clamp-3">
                                    <?php echo htmlspecialchars($excerpt); ?>
                                </p>
                                <?php endif; ?>
                                
                                <a href="<?php echo base_url('post.php'); ?>?slug=<?php echo urlencode($post['slug']); ?>&lang=<?php echo $lang; ?>" 
                                   class="inline-flex items-center text-[#8B6A45] hover:text-[#111111] font-semibold transition-colors">
                                    <?php echo $t['read_more']; ?>
                                    <svg class="w-4 h-4 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                                    </svg>
                                </a>
                            </div>
                        </article>
                        <?php endforeach; ?>
                    </div>
                    
                    <!-- Pagination -->
                    <?php if ($totalPages > 1): ?>
                    <div class="mt-12 flex justify-center items-center gap-2">
                        <?php if ($currentPage > 1): ?>
                        <a href="?page=<?php echo ($currentPage - 1); ?><?php echo $categoryFilter ? '&category=' . urlencode($categoryFilter) : ''; ?><?php echo $tagFilter ? '&tag=' . urlencode($tagFilter) : ''; ?>&lang=<?php echo $lang; ?>" 
                           class="px-4 py-2 bg-[#E5E5E5] text-[#111111] hover:bg-[#8B6A45] hover:text-white transition-colors">
                            <?php echo $t['previous']; ?>
                        </a>
                        <?php endif; ?>
                        
                        <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                            <?php if ($i == $currentPage): ?>
                                <span class="px-4 py-2 bg-[#8B6A45] text-white font-semibold"><?php echo $i; ?></span>
                            <?php else: ?>
                                <a href="?page=<?php echo $i; ?><?php echo $categoryFilter ? '&category=' . urlencode($categoryFilter) : ''; ?><?php echo $tagFilter ? '&tag=' . urlencode($tagFilter) : ''; ?>&lang=<?php echo $lang; ?>" 
                                   class="px-4 py-2 bg-[#E5E5E5] text-[#111111] hover:bg-[#8B6A45] hover:text-white transition-colors">
                                    <?php echo $i; ?>
                                </a>
                            <?php endif; ?>
                        <?php endfor; ?>
                        
                        <?php if ($currentPage < $totalPages): ?>
                        <a href="?page=<?php echo ($currentPage + 1); ?><?php echo $categoryFilter ? '&category=' . urlencode($categoryFilter) : ''; ?><?php echo $tagFilter ? '&tag=' . urlencode($tagFilter) : ''; ?>&lang=<?php echo $lang; ?>" 
                           class="px-4 py-2 bg-[#E5E5E5] text-[#111111] hover:bg-[#8B6A45] hover:text-white transition-colors">
                            <?php echo $t['next']; ?>
                        </a>
                        <?php endif; ?>
                    </div>
                    <?php endif; ?>
                <?php endif; ?>
            </div>
            
            <!-- Sidebar -->
            <aside class="lg:w-1/3">
                <!-- Categories Widget -->
                <?php if (!empty($categories)): ?>
                <div class="bg-[#F5F5F5] p-6 rounded-lg mb-6">
                    <h3 class="text-xl font-bold font-serif mb-4 text-[#111111]"><?php echo $t['categories']; ?></h3>
                    <ul class="space-y-2">
                        <?php foreach ($categories as $category): ?>
                        <li>
                            <a href="<?php echo base_url('blog.php'); ?>?category=<?php echo urlencode($category['slug']); ?>&lang=<?php echo $lang; ?>" 
                               class="flex items-center justify-between text-gray-700 hover:text-[#8B6A45] transition-colors group">
                                <span class="group-hover:translate-x-1 transition-transform">
                                    <?php echo htmlspecialchars($category['name']); ?>
                                </span>
                                <span class="bg-white px-2 py-1 rounded text-xs text-gray-600">
                                    <?php echo $category['post_count']; ?>
                                </span>
                            </a>
                        </li>
                        <?php endforeach; ?>
                    </ul>
                </div>
                <?php endif; ?>
                
                <!-- Recent Posts Widget -->
                <?php if (!empty($recentPosts)): ?>
                <div class="bg-[#F5F5F5] p-6 rounded-lg mb-6">
                    <h3 class="text-xl font-bold font-serif mb-4 text-[#111111]"><?php echo $t['recent_posts']; ?></h3>
                    <div class="space-y-4">
                        <?php foreach ($recentPosts as $recentPost): 
                            $recentDate = date('d M Y', strtotime($recentPost['published_at']));
                        ?>
                        <article class="flex gap-3 group">
                            <?php if ($recentPost['featured_image']): ?>
                            <a href="<?php echo base_url('post.php'); ?>?slug=<?php echo urlencode($recentPost['slug']); ?>&lang=<?php echo $lang; ?>" class="flex-shrink-0">
                                <img src="<?php echo htmlspecialchars($recentPost['featured_image']); ?>" 
                                     alt="<?php echo htmlspecialchars($recentPost['title']); ?>"
                                     class="w-20 h-20 object-cover rounded">
                            </a>
                            <?php endif; ?>
                            <div class="flex-1 min-w-0">
                                <h4 class="text-sm font-semibold line-clamp-2 mb-1">
                                    <a href="<?php echo base_url('post.php'); ?>?slug=<?php echo urlencode($recentPost['slug']); ?>&lang=<?php echo $lang; ?>" 
                                       class="text-[#111111] hover:text-[#8B6A45] transition-colors">
                                        <?php echo htmlspecialchars($recentPost['title']); ?>
                                    </a>
                                </h4>
                                <p class="text-xs text-gray-500"><?php echo $recentDate; ?></p>
                            </div>
                        </article>
                        <?php endforeach; ?>
                    </div>
                </div>
                <?php endif; ?>
                
                <!-- Tags Cloud Widget -->
                <?php if (!empty($tags)): ?>
                <div class="bg-[#F5F5F5] p-6 rounded-lg">
                    <h3 class="text-xl font-bold font-serif mb-4 text-[#111111]"><?php echo $t['popular_tags']; ?></h3>
                    <div class="flex flex-wrap gap-2">
                        <?php foreach ($tags as $tag): ?>
                        <a href="<?php echo base_url('blog.php'); ?>?tag=<?php echo urlencode($tag['slug']); ?>&lang=<?php echo $lang; ?>" 
                           class="inline-block bg-white px-3 py-1 rounded-full text-sm text-gray-700 hover:bg-[#8B6A45] hover:text-white transition-colors">
                            <?php echo htmlspecialchars($tag['name']); ?>
                            <span class="text-xs opacity-75">(<?php echo $tag['post_count']; ?>)</span>
                        </a>
                        <?php endforeach; ?>
                    </div>
                </div>
                <?php endif; ?>
            </aside>
            
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
