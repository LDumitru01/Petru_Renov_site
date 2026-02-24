<?php
/**
 * Account Settings - Admin Panel
 * Petru Renov
 */

require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../config/paths.php';

// Require authentication
requireAuth();

$page_title = 'Setări Cont';
$success = '';
$error = '';
$info_success = '';
$info_error = '';
$password_success = '';
$password_error = '';

// Get current user
$current_user = getCurrentUser();
$user_id = $current_user['id'];

// Get user data from database
$conn = get_pdo_connection();
if (!$conn) {
    die('Eroare la conexiunea cu baza de date.');
}

try {
    $stmt = $conn->prepare("SELECT id, username, email, created_at, last_login FROM users WHERE id = ? LIMIT 1");
    $stmt->execute([$user_id]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if (!$user) {
        die('Utilizator negăsit.');
    }
} catch (PDOException $e) {
    error_log("Error fetching user: " . $e->getMessage());
    die('Eroare la încărcarea datelor utilizatorului.');
}

// Handle account info update
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_info'])) {
    $new_username = trim($_POST['username'] ?? '');
    $new_email = trim($_POST['email'] ?? '');
    
    if (empty($new_username)) {
        $info_error = 'Numele de utilizator este obligatoriu.';
    } elseif (empty($new_email)) {
        $info_error = 'Email-ul este obligatoriu.';
    } elseif (!filter_var($new_email, FILTER_VALIDATE_EMAIL)) {
        $info_error = 'Email-ul nu este valid.';
    } else {
        try {
            // Check if username is already taken by another user
            $checkStmt = $conn->prepare("SELECT id FROM users WHERE username = ? AND id != ? LIMIT 1");
            $checkStmt->execute([$new_username, $user_id]);
            if ($checkStmt->fetch()) {
                $info_error = 'Acest nume de utilizator este deja folosit.';
            } else {
                // Check if email is already taken by another user
                $checkStmt = $conn->prepare("SELECT id FROM users WHERE email = ? AND id != ? LIMIT 1");
                $checkStmt->execute([$new_email, $user_id]);
                if ($checkStmt->fetch()) {
                    $info_error = 'Acest email este deja folosit.';
                } else {
                    // Update user info
                    $updateStmt = $conn->prepare("UPDATE users SET username = ?, email = ? WHERE id = ?");
                    $updateStmt->execute([$new_username, $new_email, $user_id]);
                    
                    // Update session
                    $_SESSION['admin_username'] = $new_username;
                    $_SESSION['admin_email'] = $new_email;
                    
                    // Refresh user data
                    $user['username'] = $new_username;
                    $user['email'] = $new_email;
                    
                    $info_success = 'Informațiile contului au fost actualizate cu succes!';
                }
            }
        } catch (PDOException $e) {
            error_log("Error updating user info: " . $e->getMessage());
            $info_error = 'Eroare la actualizarea informațiilor. Te rugăm să încerci din nou.';
        }
    }
}

// Handle password change
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['change_password'])) {
    $current_password = $_POST['current_password'] ?? '';
    $new_password = $_POST['new_password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';
    
    if (empty($current_password)) {
        $password_error = 'Te rugăm să introduci parola curentă.';
    } elseif (empty($new_password)) {
        $password_error = 'Te rugăm să introduci parola nouă.';
    } elseif (strlen($new_password) < 8) {
        $password_error = 'Parola nouă trebuie să aibă minimum 8 caractere.';
    } elseif ($new_password !== $confirm_password) {
        $password_error = 'Parolele nu coincid.';
    } else {
        try {
            // Verify current password
            $stmt = $conn->prepare("SELECT password_hash FROM users WHERE id = ? LIMIT 1");
            $stmt->execute([$user_id]);
            $user_data = $stmt->fetch(PDO::FETCH_ASSOC);
            
            if (!$user_data || !password_verify($current_password, $user_data['password_hash'])) {
                $password_error = 'Parola curentă este incorectă.';
            } else {
                // Update password
                $new_password_hash = password_hash($new_password, PASSWORD_DEFAULT);
                $updateStmt = $conn->prepare("UPDATE users SET password_hash = ? WHERE id = ?");
                $updateStmt->execute([$new_password_hash, $user_id]);
                
                $password_success = 'Parola a fost schimbată cu succes!';
            }
        } catch (PDOException $e) {
            error_log("Error updating password: " . $e->getMessage());
            $password_error = 'Eroare la schimbarea parolei. Te rugăm să încerci din nou.';
        }
    }
}

include __DIR__ . '/../includes/header.php';
?>

<!-- Main Content -->
<main class="flex-1 overflow-x-hidden overflow-y-auto bg-gray-100">
    <div class="container mx-auto px-6 py-8">
        
        <div class="mb-6">
            <h2 class="text-2xl font-semibold text-gray-800">Setări Cont</h2>
            <p class="text-gray-600 mt-1">Modifică informațiile contului tău</p>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            
            <!-- Account Information -->
            <div class="bg-white rounded-lg shadow-md">
                <div class="px-6 py-4 border-b border-gray-200">
                    <h3 class="text-lg font-semibold text-gray-800 flex items-center">
                        <svg class="w-5 h-5 mr-2 text-accent" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                        </svg>
                        Informații Cont
                    </h3>
                </div>
                
                <div class="p-6">
                    <?php if ($info_success): ?>
                        <div class="mb-4 bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded relative" role="alert">
                            <span class="block sm:inline"><?php echo htmlspecialchars($info_success); ?></span>
                        </div>
                    <?php endif; ?>
                    
                    <?php if ($info_error): ?>
                        <div class="mb-4 bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded relative" role="alert">
                            <span class="block sm:inline"><?php echo htmlspecialchars($info_error); ?></span>
                        </div>
                    <?php endif; ?>
                    
                    <form method="POST" action="">
                        <div class="mb-4">
                            <label for="username" class="block text-sm font-semibold text-gray-700 mb-2">
                                Nume Utilizator
                            </label>
                            <input type="text" 
                                   id="username" 
                                   name="username" 
                                   value="<?php echo htmlspecialchars($user['username']); ?>"
                                   required
                                   class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-accent focus:border-transparent">
                        </div>
                        
                        <div class="mb-6">
                            <label for="email" class="block text-sm font-semibold text-gray-700 mb-2">
                                Email
                            </label>
                            <input type="email" 
                                   id="email" 
                                   name="email" 
                                   value="<?php echo htmlspecialchars($user['email']); ?>"
                                   required
                                   class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-accent focus:border-transparent">
                        </div>
                        
                        <button type="submit" 
                                name="update_info"
                                class="w-full bg-accent hover:bg-[#6e5336] text-white font-semibold px-6 py-3 rounded-lg transition-colors flex items-center justify-center">
                            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                            </svg>
                            Salvează Modificările
                        </button>
                    </form>
                </div>
            </div>
            
            <!-- Change Password -->
            <div class="bg-white rounded-lg shadow-md">
                <div class="px-6 py-4 border-b border-gray-200">
                    <h3 class="text-lg font-semibold text-gray-800 flex items-center">
                        <svg class="w-5 h-5 mr-2 text-accent" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path>
                        </svg>
                        Schimbă Parola
                    </h3>
                </div>
                
                <div class="p-6">
                    <?php if ($password_success): ?>
                        <div class="mb-4 bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded relative" role="alert">
                            <span class="block sm:inline"><?php echo htmlspecialchars($password_success); ?></span>
                        </div>
                    <?php endif; ?>
                    
                    <?php if ($password_error): ?>
                        <div class="mb-4 bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded relative" role="alert">
                            <span class="block sm:inline"><?php echo htmlspecialchars($password_error); ?></span>
                        </div>
                    <?php endif; ?>
                    
                    <form method="POST" action="">
                        <div class="mb-4">
                            <label for="current_password" class="block text-sm font-semibold text-gray-700 mb-2">
                                Parola Curentă
                            </label>
                            <input type="password" 
                                   id="current_password" 
                                   name="current_password" 
                                   required
                                   class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-accent focus:border-transparent">
                        </div>
                        
                        <div class="mb-4">
                            <label for="new_password" class="block text-sm font-semibold text-gray-700 mb-2">
                                Parola Nouă
                            </label>
                            <input type="password" 
                                   id="new_password" 
                                   name="new_password" 
                                   required
                                   minlength="8"
                                   class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-accent focus:border-transparent">
                            <p class="text-xs text-gray-500 mt-1">Minim 8 caractere</p>
                        </div>
                        
                        <div class="mb-6">
                            <label for="confirm_password" class="block text-sm font-semibold text-gray-700 mb-2">
                                Confirmă Parola Nouă
                            </label>
                            <input type="password" 
                                   id="confirm_password" 
                                   name="confirm_password" 
                                   required
                                   minlength="8"
                                   class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-accent focus:border-transparent">
                        </div>
                        
                        <button type="submit" 
                                name="change_password"
                                class="w-full bg-accent hover:bg-[#6e5336] text-white font-semibold px-6 py-3 rounded-lg transition-colors flex items-center justify-center">
                            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z"></path>
                            </svg>
                            Schimbă Parola
                        </button>
                    </form>
                </div>
            </div>
            
        </div>
        
        <!-- Account Info Card -->
        <?php if (isset($user['created_at']) || isset($user['last_login'])): ?>
        <div class="mt-6 bg-white rounded-lg shadow-md p-6">
            <h3 class="text-lg font-semibold text-gray-800 mb-4 flex items-center">
                <svg class="w-5 h-5 mr-2 text-accent" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
                Informații Cont
            </h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <?php if (isset($user['created_at'])): ?>
                <div>
                    <p class="text-sm text-gray-600">Data Creării Contului</p>
                    <p class="font-semibold text-gray-800">
                        <?php echo date('d.m.Y H:i', strtotime($user['created_at'])); ?>
                    </p>
                </div>
                <?php endif; ?>
                <?php if (isset($user['last_login'])): ?>
                <div>
                    <p class="text-sm text-gray-600">Ultima Autentificare</p>
                    <p class="font-semibold text-gray-800">
                        <?php echo $user['last_login'] ? date('d.m.Y H:i', strtotime($user['last_login'])) : 'Niciodată'; ?>
                    </p>
                </div>
                <?php endif; ?>
            </div>
        </div>
        <?php endif; ?>
        
    </div>
</main>

<?php include __DIR__ . '/../includes/footer.php'; ?>
