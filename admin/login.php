<?php
/**
 * Admin Login Page
 * Petru Renov
 */

require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/paths.php';

// Redirect if already logged in
if (isLoggedIn()) {
    header('Location: ' . base_url('admin/index.php'));
    exit;
}

$error = '';
$success = '';

// Check for timeout message
if (isset($_GET['timeout'])) {
    $error = 'Sesiunea ta a expirat. Te rugăm să te autentifici din nou.';
}

// Handle login form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    
    if (empty($username) || empty($password)) {
        $error = 'Te rugăm să introduci utilizator și parolă.';
    } else {
        // Get user from database
        $conn = get_pdo_connection();
        if ($conn) {
            try {
                $stmt = $conn->prepare("SELECT id, username, password_hash, email FROM users WHERE username = ? LIMIT 1");
                $stmt->execute([$username]);
                $user = $stmt->fetch();
                
                if ($user && password_verify($password, $user['password_hash'])) {
                    // Login successful
                    loginUser($user['id'], $user['username'], $user['email']);
                    
                    // Update last login
                    $updateStmt = $conn->prepare("UPDATE users SET last_login = NOW() WHERE id = ?");
                    $updateStmt->execute([$user['id']]);
                    
                    header('Location: ' . base_url('admin/index.php'));
                    exit;
                } else {
                    $error = 'Utilizator sau parolă incorectă.';
                }
            } catch (PDOException $e) {
                error_log("Login error: " . $e->getMessage());
                $error = 'Eroare la autentificare. Te rugăm să încerci din nou.';
            }
        } else {
            $error = 'Eroare de conexiune la baza de date.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="ro">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Autentificare - Panou Admin - Petru Renov</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: '#1F1F1F',
                        secondary: '#242424',
                        accent: '#8B6A45',
                    }
                }
            }
        }
    </script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&family=Playfair+Display:wght@700&display=swap" rel="stylesheet">
</head>
<body class="bg-gradient-to-br from-primary to-secondary min-h-screen flex items-center justify-center font-sans">
    <div class="w-full max-w-md px-4">
        <!-- Login Card -->
        <div class="bg-white rounded-lg shadow-2xl overflow-hidden">
            <!-- Header -->
            <div class="bg-gradient-to-r from-primary to-secondary px-8 py-6 text-center">
                <h1 class="text-3xl font-bold font-serif text-white mb-2">
                    <span class="text-accent">Petru</span> Renov
                </h1>
                <p class="text-gray-300 text-sm">Panou de Administrare</p>
            </div>
            
            <!-- Login Form -->
            <div class="px-8 py-6">
                <?php if ($error): ?>
                <div class="mb-4 bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded relative">
                    <svg class="w-5 h-5 inline mr-2" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"></path>
                    </svg>
                    <?php echo htmlspecialchars($error); ?>
                </div>
                <?php endif; ?>
                
                <form method="POST" action="" class="space-y-4">
                    <!-- Username -->
                    <div>
                        <label for="username" class="block text-sm font-medium text-gray-700 mb-1">
                            Utilizator
                        </label>
                        <input type="text" 
                               id="username" 
                               name="username" 
                               required 
                               autofocus
                               value="<?php echo htmlspecialchars($_POST['username'] ?? ''); ?>"
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-accent focus:border-transparent transition-all"
                               placeholder="Introdu utilizatorul">
                    </div>
                    
                    <!-- Password -->
                    <div>
                        <label for="password" class="block text-sm font-medium text-gray-700 mb-1">
                            Parolă
                        </label>
                        <input type="password" 
                               id="password" 
                               name="password" 
                               required
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-accent focus:border-transparent transition-all"
                               placeholder="Introdu parola">
                    </div>
                    
                    <!-- Remember Me (future feature)
                    <div class="flex items-center">
                        <input type="checkbox" id="remember" name="remember" class="w-4 h-4 text-accent bg-gray-100 border-gray-300 rounded focus:ring-accent">
                        <label for="remember" class="ml-2 block text-sm text-gray-700">
                            Ține-mă minte
                        </label>
                    </div>
                    -->
                    
                    <!-- Submit Button -->
                    <button type="submit" 
                            class="w-full bg-gradient-to-r from-primary to-secondary text-white font-semibold py-3 rounded-lg hover:from-accent hover:to-accent transition-all duration-300 shadow-lg hover:shadow-xl">
                        Autentificare
                    </button>
                </form>
                
                <!-- Info Box -->
                <div class="mt-6 p-4 bg-gray-50 rounded-lg text-center">
                    <p class="text-xs text-gray-600">
                        <svg class="w-4 h-4 inline mr-1" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"></path>
                        </svg>
                        Pentru suport tehnic, contactează administratorul sistemului
                    </p>
                </div>
            </div>
        </div>
        
        <!-- Back to site -->
        <div class="text-center mt-6">
            <a href="<?php echo base_url(); ?>" class="text-gray-300 hover:text-white transition-colors text-sm inline-flex items-center">
                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                </svg>
                Înapoi la site
            </a>
        </div>
    </div>
</body>
</html>
