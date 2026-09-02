<?php
/**
 * Login Page
 */

if (!defined('APP_ROOT')) die('Configuration not loaded.');

// Redirect if already logged in
if (isLoggedIn()) {
    redirect('/admin');
}

$lang = $_SESSION['language'] ?? 'en';
$pageTitle = $lang === 'fr' ? 'Connexion' : 'Login';
$pageDescription = $lang === 'fr' ? 'Connectez-vous à votre compte' : 'Sign in to your account';

// Handle login submission
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    requireCsrfToken();

    $email = sanitizeEmail($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $remember = isset($_POST['remember']);

    if (empty($email) || empty($password)) {
        $error = $lang === 'fr' ? 'Email et mot de passe requis' : 'Email and password required';
    } else {
        // Authenticate user
        $user = authenticateUser($email, $password);
        if ($user) {
            login($user); // records the 'login' audit entry itself

            // Redirect to admin or requested page
            $redirect = $_GET['redirect'] ?? '/admin';
            redirect($redirect);
        } else {
            $error = $lang === 'fr'
                ? 'Email ou mot de passe incorrect'
                : 'Invalid email or password';
            logActivity('login_failed', 'auth', "Failed login attempt: $email");
        }
    }
}

require_once INCLUDES_DIR . '/header.php';
?>

<div class="min-vh-100 d-flex align-items-center bg-light">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-6 col-lg-5">
                <div class="card shadow-lg border-0">
                    <div class="card-body p-5">
                        <!-- Logo -->
                        <div class="text-center mb-5">
                            <img src="<?php echo asset('images/logo.png'); ?>" alt="Vision Jeunesse Nouvelle Logo" style="height: 60px;" class="mb-3">
                            <h2 class="fw-bold">
                                <?php echo $lang === 'fr' ? 'Connexion' : 'Sign In'; ?>
                            </h2>
                        </div>

                        <!-- Error Message -->
                        <?php if (!empty($error)) { ?>
                            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                <i class="bi bi-exclamation-circle"></i> <?php echo e($error); ?>
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            </div>
                        <?php } ?>

                        <!-- Login Form -->
                        <form method="POST" data-validate="true">
                            <?php echo csrfField(); ?>

                            <!-- Email -->
                            <div class="mb-4">
                                <label for="email" class="form-label fw-bold">
                                    <?php echo $lang === 'fr' ? 'Adresse Email' : 'Email Address'; ?>
                                </label>
                                <input type="email" class="form-control form-control-lg" id="email" name="email"
                                    placeholder="<?php echo $lang === 'fr' ? 'votre@email.com' : 'your@email.com'; ?>"
                                    required autofocus>
                            </div>

                            <!-- Password -->
                            <div class="mb-4">
                                <label for="password" class="form-label fw-bold">
                                    <?php echo $lang === 'fr' ? 'Mot de Passe' : 'Password'; ?>
                                </label>
                                <input type="password" class="form-control form-control-lg" id="password" name="password"
                                    placeholder="<?php echo $lang === 'fr' ? 'Votre mot de passe' : 'Your password'; ?>"
                                    required>
                            </div>

                            <!-- Remember Me -->
                            <div class="mb-4 form-check">
                                <input type="checkbox" class="form-check-input" id="remember" name="remember">
                                <label class="form-check-label" for="remember">
                                    <?php echo $lang === 'fr' ? 'Se souvenir de moi' : 'Remember me'; ?>
                                </label>
                            </div>

                            <!-- Submit -->
                            <button type="submit" class="btn btn-primary btn-lg w-100 fw-bold">
                                <i class="bi bi-box-arrow-in-right"></i>
                                <?php echo $lang === 'fr' ? 'Se Connecter' : 'Sign In'; ?>
                            </button>
                        </form>

                        <hr class="my-4">

                        <!-- Forgot Password -->
                        <div class="text-center mb-3">
                            <a href="<?php echo url('forgot-password'); ?>" class="text-decoration-none">
                                <?php echo $lang === 'fr'
                                    ? 'Mot de passe oublié?'
                                    : 'Forgot your password?'; ?>
                            </a>
                        </div>

                        <!-- Footer -->
                        <p class="text-center text-muted small">
                            <?php echo $lang === 'fr'
                                ? 'Session sécurisée. Votre confidentialité est protégée.'
                                : 'Secure session. Your privacy is protected.'; ?>
                        </p>
                    </div>
                </div>

                <!-- Back Link -->
                <div class="text-center mt-4">
                    <a href="<?php echo url(''); ?>" class="text-decoration-none text-muted">
                        <i class="bi bi-arrow-left"></i>
                        <?php echo $lang === 'fr' ? 'Retour à l\'Accueil' : 'Back to Home'; ?>
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<?php
// Don't include navbar/footer for login page
?>
</body>
</html>
