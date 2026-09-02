<?php
/**
 * Privacy Policy - Vision Jeunesse Nouvelle
 */

if (!defined('APP_ROOT')) die('Configuration not loaded.');

$lang = $_SESSION['language'] ?? 'en';
$isFr = ($lang === 'fr');

$pageTitle = $isFr
    ? 'Politique de Confidentialité | Vision Jeunesse Nouvelle'
    : 'Privacy Policy | Vision Jeunesse Nouvelle';

$pageDescription = $isFr
    ? 'Découvrez comment Vision Jeunesse Nouvelle collecte, utilise et protège vos données personnelles.'
    : 'Learn how Vision Jeunesse Nouvelle collects, uses, and protects your personal data.';

$phone = getSetting('contact_phone', '+250 784 847 218');
$email = getSetting('contact_email', 'info@vjn.rw');
$address = getSetting('contact_address', 'Gisenyi, Rubavu District, Western Province, Rwanda');
$lastUpdated = getSetting('privacy_policy_updated', '28 August 2026');

require_once INCLUDES_DIR . '/header.php';
require_once INCLUDES_DIR . '/navbar.php';
?>

<section class="py-5" style="background: #f8fafc; min-height: 60vh;">
    <div class="container py-4" style="max-width: 860px;">

        <div class="mb-5">
            <span class="badge rounded-pill px-3 py-2 mb-3" style="background: #ede9fe; color: #6366f1; font-size: 12px; font-weight: 700; letter-spacing: 0.5px;">
                <i class="bi bi-shield-lock-fill me-1"></i> <?php echo $isFr ? 'LÉGAL' : 'LEGAL'; ?>
            </span>
            <h1 class="fw-bold" style="font-size: 32px; color: #0f172a;">
                <?php echo $isFr ? 'Politique de Confidentialité' : 'Privacy Policy'; ?>
            </h1>
            <p class="text-muted"><?php echo $isFr ? 'Dernière mise à jour : ' : 'Last updated: '; ?><?php echo e($lastUpdated); ?></p>
        </div>

        <?php if ($isFr): ?>

        <div class="lh-lg" style="color: #334155; font-size: 15px;">
            <p>Vision Jeunesse Nouvelle (« VJN », « nous », « notre » ou « nos ») s'engage à protéger la vie privée des visiteurs de notre site web, des donateurs, des bénévoles, des candidats à l'emploi et de toute personne interagissant avec nos services. Cette politique de confidentialité explique quelles données personnelles nous collectons, pourquoi nous les collectons, et comment nous les utilisons, les stockons et les protégeons.</p>

            <h2 class="fw-bold mt-5 mb-3" style="font-size: 20px; color: #0f172a;">1. Qui sommes-nous</h2>
            <p>Vision Jeunesse Nouvelle est une organisation non gouvernementale à but non lucratif basée à Rubavu, au Rwanda, œuvrant pour l'autonomisation des jeunes à travers le sport, l'éducation, la consolidation de la paix, l'entrepreneuriat et la santé. Nous sommes le responsable du traitement des données personnelles collectées via ce site web.</p>

            <h2 class="fw-bold mt-5 mb-3" style="font-size: 20px; color: #0f172a;">2. Données que nous collectons</h2>
            <p>Selon la manière dont vous interagissez avec nous, nous pouvons collecter :</p>
            <ul>
                <li><strong>Formulaire de contact :</strong> nom, adresse e-mail, téléphone et le contenu de votre message.</li>
                <li><strong>Dons :</strong> nom du donateur, e-mail, téléphone, montant, méthode de paiement (Mobile Money, PayPal, virement bancaire) et identifiant de transaction. Vision Jeunesse Nouvelle ne stocke jamais vos identifiants de paiement complets ; ceux-ci sont traités par nos prestataires de paiement.</li>
                <li><strong>Candidatures de bénévolat et d'emploi :</strong> nom, coordonnées, centres d'intérêt, disponibilités, CV et lettre de motivation le cas échéant.</li>
                <li><strong>Navigation :</strong> des cookies techniques de session et des préférences d'affichage stockées localement dans votre navigateur (voir Section 6).</li>
            </ul>

            <h2 class="fw-bold mt-5 mb-3" style="font-size: 20px; color: #0f172a;">3. Comment nous utilisons vos données</h2>
            <ul>
                <li>Répondre à vos demandes et messages ;</li>
                <li>Traiter et confirmer vos dons, et émettre des reçus officiels ;</li>
                <li>Évaluer les candidatures de bénévolat et d'emploi ;</li>
                <li>Vous tenir informé(e) de nos activités si vous y avez consenti ;</li>
                <li>Assurer la sécurité et le bon fonctionnement de notre site web et de notre plateforme d'administration.</li>
            </ul>
            <p>Nous ne vendons ni ne louons jamais vos données personnelles à des tiers.</p>

            <h2 class="fw-bold mt-5 mb-3" style="font-size: 20px; color: #0f172a;">4. Partage des données</h2>
            <p>Nous ne partageons vos données qu'avec : nos prestataires de services de paiement pour le traitement des dons, nos prestataires d'hébergement et d'infrastructure technique, et les autorités compétentes lorsque la loi rwandaise l'exige.</p>

            <h2 class="fw-bold mt-5 mb-3" style="font-size: 20px; color: #0f172a;">5. Conservation des données</h2>
            <p>Nous conservons vos données personnelles uniquement le temps nécessaire aux finalités pour lesquelles elles ont été collectées, ou pour respecter nos obligations légales et comptables (notamment les registres de dons).</p>

            <h2 class="fw-bold mt-5 mb-3" style="font-size: 20px; color: #0f172a;">6. Cookies</h2>
            <p>Notre site utilise des cookies de session essentiels au fonctionnement du site (authentification, sécurité) ainsi que des préférences enregistrées localement dans votre navigateur (par exemple, l'état d'affichage de certaines pages). Nous n'utilisons pas de cookies publicitaires tiers.</p>

            <h2 class="fw-bold mt-5 mb-3" style="font-size: 20px; color: #0f172a;">7. Vos droits</h2>
            <p>Conformément à la loi rwandaise relative à la protection des données à caractère personnel et à la vie privée, vous avez le droit d'accéder à vos données, de les rectifier, d'en demander la suppression, ou de vous opposer à leur traitement. Pour exercer ces droits, contactez-nous aux coordonnées ci-dessous.</p>

            <h2 class="fw-bold mt-5 mb-3" style="font-size: 20px; color: #0f172a;">8. Sécurité</h2>
            <p>Nous mettons en œuvre des mesures techniques et organisationnelles raisonnables pour protéger vos données contre l'accès non autorisé, la perte ou l'altération.</p>

            <h2 class="fw-bold mt-5 mb-3" style="font-size: 20px; color: #0f172a;">9. Modifications de cette politique</h2>
            <p>Nous pouvons mettre à jour cette politique de confidentialité de temps à autre. Toute modification importante sera publiée sur cette page avec une date de mise à jour révisée.</p>

            <h2 class="fw-bold mt-5 mb-3" style="font-size: 20px; color: #0f172a;">10. Nous contacter</h2>
            <p>Pour toute question concernant cette politique de confidentialité ou vos données personnelles, contactez Vision Jeunesse Nouvelle :</p>
        </div>

        <?php else: ?>

        <div class="lh-lg" style="color: #334155; font-size: 15px;">
            <p>Vision Jeunesse Nouvelle ("VJN," "we," "our," or "us") is committed to protecting the privacy of visitors to our website, our donors, volunteers, job applicants, and everyone who interacts with our services. This Privacy Policy explains what personal data we collect, why we collect it, and how we use, store, and protect it.</p>

            <h2 class="fw-bold mt-5 mb-3" style="font-size: 20px; color: #0f172a;">1. Who We Are</h2>
            <p>Vision Jeunesse Nouvelle is a non-profit, non-governmental organization based in Rubavu, Rwanda, working to empower young people through sport, education, peacebuilding, enterprise, and health. We are the data controller for personal data collected through this website.</p>

            <h2 class="fw-bold mt-5 mb-3" style="font-size: 20px; color: #0f172a;">2. Data We Collect</h2>
            <p>Depending on how you interact with us, we may collect:</p>
            <ul>
                <li><strong>Contact form:</strong> your name, email address, phone number, and the content of your message.</li>
                <li><strong>Donations:</strong> donor name, email, phone number, amount, payment method (Mobile Money, PayPal, bank transfer), and transaction reference. Vision Jeunesse Nouvelle never stores your full payment credentials — these are handled by our payment providers.</li>
                <li><strong>Volunteer and job applications:</strong> your name, contact details, interests, availability, résumé/CV, and cover letter where applicable.</li>
                <li><strong>Browsing data:</strong> essential session cookies and display preferences stored locally in your browser (see Section 6).</li>
            </ul>

            <h2 class="fw-bold mt-5 mb-3" style="font-size: 20px; color: #0f172a;">3. How We Use Your Data</h2>
            <ul>
                <li>To respond to your inquiries and messages;</li>
                <li>To process and confirm donations, and issue official receipts;</li>
                <li>To review volunteer and job applications;</li>
                <li>To keep you informed about our activities where you have consented to this;</li>
                <li>To keep our website and administration platform secure and functioning correctly.</li>
            </ul>
            <p>We never sell or rent your personal data to third parties.</p>

            <h2 class="fw-bold mt-5 mb-3" style="font-size: 20px; color: #0f172a;">4. Sharing Your Data</h2>
            <p>We only share your data with: our payment service providers to process donations, our website hosting and technical infrastructure providers, and relevant authorities where required by Rwandan law.</p>

            <h2 class="fw-bold mt-5 mb-3" style="font-size: 20px; color: #0f172a;">5. Data Retention</h2>
            <p>We retain your personal data only for as long as necessary for the purposes it was collected, or to meet our legal and accounting obligations (including donation records).</p>

            <h2 class="fw-bold mt-5 mb-3" style="font-size: 20px; color: #0f172a;">6. Cookies</h2>
            <p>Our website uses essential session cookies required for the site to function (authentication, security), along with preferences stored locally in your browser (for example, remembering how you last viewed certain pages). We do not use third-party advertising cookies.</p>

            <h2 class="fw-bold mt-5 mb-3" style="font-size: 20px; color: #0f172a;">7. Your Rights</h2>
            <p>Under Rwanda's law on the protection of personal data and privacy, you have the right to access your data, request correction, request deletion, or object to its processing. To exercise these rights, contact us using the details below.</p>

            <h2 class="fw-bold mt-5 mb-3" style="font-size: 20px; color: #0f172a;">8. Security</h2>
            <p>We implement reasonable technical and organizational measures to protect your data against unauthorized access, loss, or alteration.</p>

            <h2 class="fw-bold mt-5 mb-3" style="font-size: 20px; color: #0f172a;">9. Changes to This Policy</h2>
            <p>We may update this Privacy Policy from time to time. Any significant changes will be posted on this page with a revised update date.</p>

            <h2 class="fw-bold mt-5 mb-3" style="font-size: 20px; color: #0f172a;">10. Contact Us</h2>
            <p>If you have questions about this Privacy Policy or your personal data, please contact Vision Jeunesse Nouvelle:</p>
        </div>

        <?php endif; ?>

        <div class="mt-3 p-4 rounded-4 border" style="background: #fff;">
            <div class="row g-3 small">
                <div class="col-md-4"><i class="bi bi-telephone-fill me-2 text-primary"></i><a href="tel:<?php echo attr($phone); ?>" class="text-decoration-none text-dark"><?php echo e($phone); ?></a></div>
                <div class="col-md-4"><i class="bi bi-envelope-fill me-2 text-primary"></i><a href="mailto:<?php echo attr($email); ?>" class="text-decoration-none text-dark"><?php echo e($email); ?></a></div>
                <div class="col-md-4"><i class="bi bi-geo-alt-fill me-2 text-primary"></i><?php echo e($address); ?></div>
            </div>
        </div>

    </div>
</section>

<?php require_once INCLUDES_DIR . '/footer.php'; ?>
