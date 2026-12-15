<?php

declare(strict_types=1);

use App\Core\View;
?>
<?= View::renderPartial('site/partials/page-banner', [
    'bannerEyebrow' => 'LEGAL & GUIDELINES',
    'bannerTitle' => 'Terms of Service',
    'breadcrumbs' => [
        ['label' => 'Home', 'url' => base_url()],
        ['label' => 'Terms of Service'],
    ],
]) ?>

    <!-- Terms of Service Content -->
    <section class="section section--ivory">
      <div class="container">
        <div class="legal-doc">
          <article class="legal-card reveal">
            <span class="eyebrow">ACCEPTANCE OF TERMS</span>
            <h2>Use of School Website</h2>
            <p>By accessing and using the official website of Komarasamy Gounder Matric Higher Secondary School (KG SCHOOLS), you agree to comply with these Terms of Service. The website provides information regarding our academic programs (Pre-Primary to Class XII), infrastructure, extracurricular activities, admissions, and career opportunities.</p>
          </article>

          <article class="legal-card reveal">
            <span class="eyebrow">ADMISSIONS &amp; APPLICATIONS</span>
            <h2>Online Forms &amp; Accuracy of Information</h2>
            <ul class="feature-list">
              <li><strong>Admission Enquiries:</strong> Submitting the Online Admission Form indicates an enquiry for admission and does not automatically guarantee seat allotment. Final admission is subject to school verification, grade eligibility, and Tamil Nadu State Board / TNBHSE norms.</li>
              <li><strong>Faculty &amp; Staff Applications:</strong> Applicants using the Join the Team form must confirm that all personal, educational, and experience details provided are true and accurate.</li>
            </ul>
          </article>

          <article class="legal-card reveal">
            <span class="eyebrow">CONTENT &amp; INTELLECTUAL PROPERTY</span>
            <h2>School Materials &amp; Media</h2>
            <p>All school names, logos, campus photographs, brochure PDFs, and written content published on this website belong to Komarasamy Gounder Matric Hr. Sec. School. Visitors may download the official school brochure for personal and family admission reference, but may not reproduce or redistribute website assets for commercial purposes without prior written permission.</p>
          </article>

          <article class="legal-card reveal">
            <span class="eyebrow">EXTERNAL LINKS &amp; PARENT APP</span>
            <h2>Third-Party Platforms</h2>
            <p>Links to the Parent Connect App on Google Play, WhatsApp contact, and Google Maps are provided for parent and visitor convenience. Use of those external platforms is governed by the terms and policies of their respective providers.</p>
          </article>

          <article class="legal-card reveal">
            <span class="eyebrow">CONTACT</span>
            <h2>School Office</h2>
            <p>For clarifications regarding school policies, admissions, or website content, please contact:</p>
            <p>
              <strong>Komarasamy Gounder Matric Hr. Sec. School</strong><br>
              VKC Thottam, Vettayampalayam, Kurumandur (PO), Nambiyur (TK), Erode (DT), Tamil Nadu – 638457.<br>
              Phone: <a href="tel:+917806801025" class="text-link">+91 78068 01025</a>, <a href="tel:+919677582924" class="text-link">96775 82924</a> | Email: <a href="mailto:kgmatricschool@gmail.com" class="text-link">kgmatricschool@gmail.com</a>
            </p>
          </article>
        </div>
      </div>
    </section>

<?= View::renderPartial('site/partials/parent-band') ?>
