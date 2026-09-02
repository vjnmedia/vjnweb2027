<?php
/**
 * Forgot Password Page
 */

if (!defined('APP_ROOT')) die('Configuration not loaded.');

if (isLoggedIn()) {
    redirect('/admin');
}

$lang = $_SESSION['language'] ?? 'en';
$pageTitle = $lang === 'fr' ? 'Réinitialiser le Mot de Passe' : 'Reset Password';
$message = '';
$success = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    requireCsrfToken();

    $email = sanitizeEmail($_POST['email'] ?? '');

    if (empty($email) || !isValidEmail($email)) {
        $message = $lang === 'fr' ? 'Email valide requis' : 'Valid email required';
    } else {
        // Check if user exists
        $user = Database::fetchOne('SELECT id, email, name FROM profiles WHERE email = ?', [$email]);

        if ($user) {
            // Generate reset token (in production, store this in database with expiry)
            $resetToken = randomString(32);
            $resetLink = SITE_URL . '/password-reset/' . $resetToken;

            // Log the attempt
            logActivity('password_reset_requested', 'auth', "Reset requested for: $email");

            // TODO: Store token in database with expiry (1 hour)
            // TODO: Send email with reset link

            $success = true;
            $message = $lang === 'fr'
                ? 'Si un compte existe, un lien de réinitialisation a été envoyé par email'
                : 'If an account exists, a reset link has been sent to your email';
        } else {
            // Don't reveal if email exists (security)
            $success = true;
            $message = $lang === 'fr'
                ? 'Si un compte existe, un lien de réinitialisation a été envoyé par email'
                : 'If an account exists, a reset link has been sent to your email';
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
                                <?php echo $lang === 'fr' ? 'Réinitialiser le Mot de Passe' : 'Reset Password'; ?>
                            </h2>
                        </div>

                        <!-- Message -->
                        <?php if (!empty($message)) { ?>
                            <div class="alert <?php echo $success ? 'alert-success' : 'alert-danger'; ?> alert-dismissible fade show" role="alert">
                                <i class="bi bi-<?php echo $success ? 'check-circle' : 'exclamation-circle'; ?>"></i> <?php echo e($message); ?>
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            </div>
                        <?php } ?>

                        <?php if (!$success) { ?>
                            <!-- Reset Form -->
                            <p class="text-muted mb-4">
                                <?php echo $lang === 'fr'
                                    ? 'Entrez votre adresse email et nous vous enverrons un lien pour réinitialiser votre mot de passe.'
                                    : 'Enter your email address and we\'ll send you a link to reset your password.'; ?>
                            </p>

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

                                <!-- Submit -->
                                <button type="submit" class="btn btn-primary btn-lg w-100 fw-bold">
                                    <i class="bi bi-envelope"></i>
                                    <?php echo $lang === 'fr' ? 'Envoyer le Lien' : 'Send Reset Link'; ?>
                                </button>
                            </form>
                        <?php } else { ?>
                            <div class="text-center">
                                <i class="bi bi-check-circle display-1 text-success mb-3"></i>
                                <p class="text-muted mb-4">
                                    <?php echo $lang === 'fr'
                                        ? 'Veuillez vérifier votre email pour le lien de réinitialisation.'
                                        : 'Please check your email for the reset link.'; ?>
                                </p>
                            </div>
                        <?php } ?>

                        <hr class="my-4">

                        <!-- Back to Login -->
                        <div class="text-center">
                            <a href="<?php echo url('login'); ?>" class="text-decoration-none">
                                <i class="bi bi-box-arrow-left"></i>
                                <?php echo $lang === 'fr' ? 'Retour à la Connexion' : 'Back to Login'; ?>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php
?>
</body>
</html>
