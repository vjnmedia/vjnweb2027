<?php
/**
 * Password Reset Form Page (With Token)
 */

if (!defined('APP_ROOT')) die('Configuration not loaded.');

if (isLoggedIn()) {
    redirect('/admin');
}

$lang = $_SESSION['language'] ?? 'en';
$token = $id ?? null;

if (!$token) {
    redirect('/forgot-password');
}

$pageTitle = $lang === 'fr' ? 'Créer Nouveau Mot de Passe' : 'Create New Password';
$error = '';
$success = false;

// The link carries the secret token: keep it out of the Referer header the
// browser sends to the CDNs this page loads from.
header('Referrer-Policy: no-referrer');

// Unknown, expired or already-used link (or deactivated account)
$resetUser = findPasswordResetUser($token);
$linkInvalid = ($resetUser === null);

if (!$linkInvalid && $_SERVER['REQUEST_METHOD'] === 'POST') {
    requireCsrfToken();

    $password = $_POST['password'] ?? '';
    $confirmPassword = $_POST['password_confirm'] ?? '';

    if (empty($password) || empty($confirmPassword)) {
        $error = $lang === 'fr' ? 'Les deux mots de passe sont requis' : 'Both passwords are required';
    } elseif ($password !== $confirmPassword) {
        $error = $lang === 'fr' ? 'Les mots de passe ne correspondent pas' : 'Passwords do not match';
    } elseif (($strengthError = validatePasswordStrength($password, 'Password')) !== null) {
        $error = $lang === 'fr'
            ? 'Le mot de passe doit contenir au moins 8 caractères, une majuscule, une minuscule, un chiffre et un caractère spécial'
            : $strengthError;
    } else {
        completePasswordReset($resetUser['id'], $password);
        logActivity('password_reset_completed', 'auth', 'Password reset completed for: ' . $resetUser['email']);

        // Security notice, sent after the page is delivered
        deferUntilResponseSent(function () use ($resetUser, $lang) {
            sendPasswordChangedEmail($resetUser['email'], $resetUser['name'], $lang);
        });

        $success = true;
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
                                <?php echo $lang === 'fr' ? 'Créer Nouveau Mot de Passe' : 'Create New Password'; ?>
                            </h2>
                        </div>

                        <?php if ($success) { ?>
                            <!-- Success Message -->
                            <div class="alert alert-success alert-dismissible fade show" role="alert">
                                <i class="bi bi-check-circle"></i>
                                <?php echo $lang === 'fr'
                                    ? 'Votre mot de passe a été réinitialisé avec succès!'
                                    : 'Your password has been reset successfully!'; ?>
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            </div>

                            <div class="text-center">
                                <p class="text-muted mb-4">
                                    <?php echo $lang === 'fr'
                                        ? 'Vous pouvez maintenant vous connecter avec votre nouveau mot de passe.'
                                        : 'You can now sign in with your new password.'; ?>
                                </p>
                                <a href="<?php echo url('login'); ?>" class="btn btn-primary btn-lg w-100">
                                    <i class="bi bi-box-arrow-in-right"></i>
                                    <?php echo $lang === 'fr' ? 'Se Connecter' : 'Sign In'; ?>
                                </a>
                            </div>
                        <?php } elseif ($linkInvalid) { ?>
                            <!-- Expired / used / unknown link -->
                            <div class="alert alert-warning" role="alert">
                                <i class="bi bi-exclamation-triangle"></i>
                                <?php echo $lang === 'fr'
                                    ? 'Ce lien de réinitialisation est invalide ou a expiré.'
                                    : 'This reset link is invalid or has expired.'; ?>
                            </div>
                            <p class="text-muted mb-4">
                                <?php echo $lang === 'fr'
                                    ? 'Les liens sont valables 1 heure et ne peuvent être utilisés qu\'une seule fois. Demandez-en un nouveau pour continuer.'
                                    : 'Reset links are valid for 1 hour and can be used once. Request a new one to continue.'; ?>
                            </p>
                            <a href="<?php echo url('forgot-password'); ?>" class="btn btn-primary btn-lg w-100">
                                <i class="bi bi-envelope"></i>
                                <?php echo $lang === 'fr' ? 'Demander un nouveau lien' : 'Request a new link'; ?>
                            </a>
                        <?php } else { ?>
                            <!-- Error Message -->
                            <?php if (!empty($error)) { ?>
                                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                    <i class="bi bi-exclamation-circle"></i> <?php echo e($error); ?>
                                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                                </div>
                            <?php } ?>

                            <!-- Reset Form -->
                            <p class="text-muted mb-4">
                                <?php echo $lang === 'fr'
                                    ? 'Entrez votre nouveau mot de passe ci-dessous.'
                                    : 'Enter your new password below.'; ?>
                            </p>

                            <form method="POST" data-validate="true">
                                <?php echo csrfField(); ?>
                                <input type="hidden" name="token" value="<?php echo attr($token); ?>">

                                <!-- New Password -->
                                <div class="mb-4">
                                    <label for="password" class="form-label fw-bold">
                                        <?php echo $lang === 'fr' ? 'Nouveau Mot de Passe' : 'New Password'; ?>
                                    </label>
                                    <input type="password" class="form-control form-control-lg" id="password" name="password"
                                        placeholder="<?php echo $lang === 'fr' ? 'Au moins 8 caractères' : 'At least 8 characters'; ?>"
                                        required minlength="8">
                                    <small class="text-muted d-block mt-2">
                                        <?php echo $lang === 'fr'
                                            ? 'Doit contenir majuscules, minuscules, chiffres et caractères spéciaux'
                                            : 'Must include uppercase, lowercase, numbers, and special characters'; ?>
                                    </small>
                                </div>

                                <!-- Confirm Password -->
                                <div class="mb-4">
                                    <label for="password_confirm" class="form-label fw-bold">
                                        <?php echo $lang === 'fr' ? 'Confirmer le Mot de Passe' : 'Confirm Password'; ?>
                                    </label>
                                    <input type="password" class="form-control form-control-lg" id="password_confirm" name="password_confirm"
                                        placeholder="<?php echo $lang === 'fr' ? 'Confirmez votre mot de passe' : 'Confirm your password'; ?>"
                                        required minlength="8">
                                </div>

                                <!-- Submit -->
                                <button type="submit" class="btn btn-primary btn-lg w-100 fw-bold">
                                    <i class="bi bi-check-circle"></i>
                                    <?php echo $lang === 'fr' ? 'Réinitialiser le Mot de Passe' : 'Reset Password'; ?>
                                </button>
                            </form>

                            <hr class="my-4">

                            <!-- Back to Login -->
                            <div class="text-center">
                                <a href="<?php echo url('login'); ?>" class="text-decoration-none">
                                    <i class="bi bi-box-arrow-left"></i>
                                    <?php echo $lang === 'fr' ? 'Retour à la Connexion' : 'Back to Login'; ?>
                                </a>
                            </div>
                        <?php } ?>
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
