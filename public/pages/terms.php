<?php
/**
 * Terms of Service - Vision Jeunesse Nouvelle
 */

if (!defined('APP_ROOT')) die('Configuration not loaded.');

$lang = $_SESSION['language'] ?? 'en';
$isFr = ($lang === 'fr');

$pageTitle = $isFr
    ? 'Conditions d’Utilisation | Vision Jeunesse Nouvelle'
    : 'Terms of Service | Vision Jeunesse Nouvelle';

$pageDescription = $isFr
    ? 'Consultez les conditions d’utilisation du site web de Vision Jeunesse Nouvelle.'
    : 'Read the terms of service governing the use of the Vision Jeunesse Nouvelle website.';

$phone = getSetting('contact_phone', '+250 784 847 218');
$email = getSetting('contact_email', 'info@vjn.rw');
$address = getSetting('contact_address', 'Gisenyi, Rubavu District, Western Province, Rwanda');
$lastUpdated = getSetting('terms_of_service_updated', '28 August 2026');

require_once INCLUDES_DIR . '/header.php';
require_once INCLUDES_DIR . '/navbar.php';
?>

<section class="py-5" style="background: #f8fafc; min-height: 60vh;">
    <div class="container py-4" style="max-width: 860px;">

        <div class="mb-5">
            <span class="badge rounded-pill px-3 py-2 mb-3" style="background: #ede9fe; color: #6366f1; font-size: 12px; font-weight: 700; letter-spacing: 0.5px;">
                <i class="bi bi-file-earmark-text-fill me-1"></i> <?php echo $isFr ? 'LÉGAL' : 'LEGAL'; ?>
            </span>
            <h1 class="fw-bold" style="font-size: 32px; color: #0f172a;">
                <?php echo $isFr ? 'Conditions d’Utilisation' : 'Terms of Service'; ?>
            </h1>
            <p class="text-muted"><?php echo $isFr ? 'Dernière mise à jour : ' : 'Last updated: '; ?><?php echo e($lastUpdated); ?></p>
        </div>

        <?php if ($isFr): ?>

        <div class="lh-lg" style="color: #334155; font-size: 15px;">
            <p>Les présentes Conditions d'Utilisation régissent votre accès et votre utilisation du site web de Vision Jeunesse Nouvelle (« VJN », « nous », « notre » ou « nos »). En consultant ou en utilisant ce site, vous acceptez d'être lié(e) par ces conditions.</p>

            <h2 class="fw-bold mt-5 mb-3" style="font-size: 20px; color: #0f172a;">1. Utilisation du site</h2>
            <p>Ce site est fourni à des fins d'information générale sur les programmes, activités et impact de Vision Jeunesse Nouvelle, ainsi que pour permettre les dons en ligne, les candidatures de bénévolat et d'emploi, et la prise de contact. Vous acceptez d'utiliser ce site uniquement à des fins légales et de manière à ne pas porter atteinte aux droits d'autrui ni en restreindre ou empêcher l'utilisation.</p>

            <h2 class="fw-bold mt-5 mb-3" style="font-size: 20px; color: #0f172a;">2. Propriété intellectuelle</h2>
            <p>Sauf indication contraire, l'ensemble du contenu de ce site — textes, images, logos, publications et vidéos — est la propriété de Vision Jeunesse Nouvelle ou est utilisé avec l'autorisation de ses partenaires, et est protégé par les lois applicables en matière de propriété intellectuelle. Vous pouvez consulter et partager ce contenu à des fins non commerciales avec attribution appropriée, mais vous ne pouvez pas le reproduire, le modifier ou le distribuer à des fins commerciales sans notre autorisation écrite préalable.</p>

            <h2 class="fw-bold mt-5 mb-3" style="font-size: 20px; color: #0f172a;">3. Dons</h2>
            <p>Les dons effectués via ce site sont traités par des prestataires de paiement tiers (y compris Mobile Money et PayPal). Vision Jeunesse Nouvelle s'efforce de garantir l'exactitude des informations relatives aux dons et de délivrer un reçu officiel pour chaque contribution confirmée. Les dons sont généralement non remboursables, sauf erreur de traitement avérée ; dans ce cas, contactez-nous dans les meilleurs délais.</p>

            <h2 class="fw-bold mt-5 mb-3" style="font-size: 20px; color: #0f172a;">4. Candidatures et soumissions</h2>
            <p>En soumettant une candidature de bénévolat, une candidature d'emploi, ou tout autre formulaire sur ce site, vous certifiez que les informations fournies sont exactes et complètes. La soumission d'une candidature ne garantit ni un entretien ni une sélection.</p>

            <h2 class="fw-bold mt-5 mb-3" style="font-size: 20px; color: #0f172a;">5. Exactitude des informations</h2>
            <p>Nous nous efforçons de maintenir l'exactitude des informations publiées sur ce site, mais nous ne garantissons pas qu'elles soient exemptes d'erreurs à tout moment. Le contenu est fourni « tel quel » et peut être modifié sans préavis.</p>

            <h2 class="fw-bold mt-5 mb-3" style="font-size: 20px; color: #0f172a;">6. Liens vers des sites tiers</h2>
            <p>Ce site peut contenir des liens vers des sites web tiers, y compris ceux de nos partenaires et prestataires de paiement. Vision Jeunesse Nouvelle n'est pas responsable du contenu ou des pratiques de confidentialité de ces sites externes.</p>

            <h2 class="fw-bold mt-5 mb-3" style="font-size: 20px; color: #0f172a;">7. Limitation de responsabilité</h2>
            <p>Dans toute la mesure permise par la loi rwandaise, Vision Jeunesse Nouvelle ne pourra être tenue responsable de tout dommage direct, indirect ou consécutif résultant de l'utilisation de ce site.</p>

            <h2 class="fw-bold mt-5 mb-3" style="font-size: 20px; color: #0f172a;">8. Modifications des présentes conditions</h2>
            <p>Nous pouvons réviser ces Conditions d'Utilisation à tout moment. La poursuite de l'utilisation du site après publication des modifications constitue votre acceptation des conditions révisées.</p>

            <h2 class="fw-bold mt-5 mb-3" style="font-size: 20px; color: #0f172a;">9. Droit applicable</h2>
            <p>Les présentes conditions sont régies par les lois de la République du Rwanda.</p>

            <h2 class="fw-bold mt-5 mb-3" style="font-size: 20px; color: #0f172a;">10. Nous contacter</h2>
            <p>Pour toute question concernant ces Conditions d'Utilisation, contactez Vision Jeunesse Nouvelle :</p>
        </div>

        <?php else: ?>

        <div class="lh-lg" style="color: #334155; font-size: 15px;">
            <p>These Terms of Service govern your access to and use of the Vision Jeunesse Nouvelle ("VJN," "we," "our," or "us") website. By browsing or using this website, you agree to be bound by these terms.</p>

            <h2 class="fw-bold mt-5 mb-3" style="font-size: 20px; color: #0f172a;">1. Use of the Website</h2>
            <p>This website is provided for general information about Vision Jeunesse Nouvelle's programs, activities, and impact, and to enable online donations, volunteer and job applications, and general inquiries. You agree to use this site only for lawful purposes and in a way that does not infringe the rights of, or restrict or inhibit the use of, this site by any third party.</p>

            <h2 class="fw-bold mt-5 mb-3" style="font-size: 20px; color: #0f172a;">2. Intellectual Property</h2>
            <p>Unless otherwise stated, all content on this website — text, images, logos, publications, and videos — is the property of Vision Jeunesse Nouvelle or used with permission from our partners, and is protected under applicable intellectual property laws. You may view and share this content for non-commercial purposes with appropriate attribution, but you may not reproduce, modify, or distribute it for commercial purposes without our prior written consent.</p>

            <h2 class="fw-bold mt-5 mb-3" style="font-size: 20px; color: #0f172a;">3. Donations</h2>
            <p>Donations made through this website are processed by third-party payment providers (including Mobile Money and PayPal). Vision Jeunesse Nouvelle works to ensure donation information is accurate and to issue an official receipt for every confirmed contribution. Donations are generally non-refundable, except in the case of a verified processing error — in which case, please contact us promptly.</p>

            <h2 class="fw-bold mt-5 mb-3" style="font-size: 20px; color: #0f172a;">4. Applications and Submissions</h2>
            <p>By submitting a volunteer application, job application, or any other form on this website, you certify that the information provided is accurate and complete. Submitting an application does not guarantee an interview or selection.</p>

            <h2 class="fw-bold mt-5 mb-3" style="font-size: 20px; color: #0f172a;">5. Accuracy of Information</h2>
            <p>We work to keep the information on this website accurate, but we do not guarantee it is error-free at all times. Content is provided "as is" and may be changed without notice.</p>

            <h2 class="fw-bold mt-5 mb-3" style="font-size: 20px; color: #0f172a;">6. Links to Third-Party Sites</h2>
            <p>This website may contain links to third-party websites, including those of our partners and payment providers. Vision Jeunesse Nouvelle is not responsible for the content or privacy practices of those external sites.</p>

            <h2 class="fw-bold mt-5 mb-3" style="font-size: 20px; color: #0f172a;">7. Limitation of Liability</h2>
            <p>To the fullest extent permitted under Rwandan law, Vision Jeunesse Nouvelle shall not be liable for any direct, indirect, or consequential damages arising from the use of this website.</p>

            <h2 class="fw-bold mt-5 mb-3" style="font-size: 20px; color: #0f172a;">8. Changes to These Terms</h2>
            <p>We may revise these Terms of Service at any time. Continued use of the website after changes are posted constitutes your acceptance of the revised terms.</p>

            <h2 class="fw-bold mt-5 mb-3" style="font-size: 20px; color: #0f172a;">9. Governing Law</h2>
            <p>These terms are governed by the laws of the Republic of Rwanda.</p>

            <h2 class="fw-bold mt-5 mb-3" style="font-size: 20px; color: #0f172a;">10. Contact Us</h2>
            <p>If you have questions about these Terms of Service, please contact Vision Jeunesse Nouvelle:</p>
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
