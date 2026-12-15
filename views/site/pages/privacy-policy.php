<?php

declare(strict_types=1);

use App\Core\View;
?>
<?= View::renderPartial('site/partials/page-banner', [
    'bannerEyebrow' => 'LEGAL & COMPLIANCE',
    'bannerTitle' => 'Privacy Policy',
    'breadcrumbs' => [
        ['label' => 'Home', 'url' => base_url()],
        ['label' => 'Privacy Policy'],
    ],
]) ?>

    <!-- Privacy Policy Content -->
    <section class="section section--ivory">
      <div class="container">
        <div class="legal-doc">
          <article class="legal-card reveal">
            <span class="eyebrow">OVERVIEW</span>
            <h2>Commitment to Privacy</h2>
            <p>Komarasamy Gounder Matric Higher Secondary School (KG SCHOOLS), established in 2004 in Erode, Tamil Nadu, respects the privacy of students, parents, guardians, faculty applicants, and visitors to our website. This Privacy Policy explains how we collect, use, and safeguard information shared through our website and integrated school services.</p>
          </article>

          <article class="legal-card reveal">
            <span class="eyebrow">INFORMATION WE COLLECT</span>
            <h2>Details Submitted Through Our Website</h2>
            <ul class="feature-list">
              <li><strong>Online Admission Form:</strong> When parents or guardians enquire about admission from Pre-KG to Class XII, we collect the student's name, father's name, phone number, grade of admission, and residential address.</li>
              <li><strong>Join the Team (Careers) Form:</strong> When educators or staff apply for positions, we collect applicant name, email address, phone number, address details (street, city, state, pincode), education history, work experience, and uploaded resume documents.</li>
              <li><strong>Direct Communication:</strong> Information provided when you contact our school office by phone or email at <a href="mailto:kgmatricschool@gmail.com" class="text-link">kgmatricschool@gmail.com</a>.</li>
            </ul>
          </article>

          <article class="legal-card reveal">
            <span class="eyebrow">HOW WE USE INFORMATION</span>
            <h2>Purpose of Data Processing</h2>
            <ul class="feature-list">
              <li>To process student admission enquiries and communicate with parents and guardians regarding enrolment from Pre-Primary to Class XII.</li>
              <li>To evaluate teaching and administrative applications submitted through our Join the Team portal.</li>
              <li>To support home-school communication, attendance tracking, academic progress updates, and school announcements via our Parent Connect App.</li>
              <li>To coordinate school transport routes, safety communication, and student welfare services.</li>
            </ul>
          </article>

          <article class="legal-card reveal">
            <span class="eyebrow">PARENT CONNECT APP &amp; THIRD-PARTY SERVICES</span>
            <h2>App &amp; External Links</h2>
            <p>Our integrated Parent Connect App (available on Google Play) provides authorized parents with real-time access to attendance, academic progress, and school announcements. Our website also links to external resources such as Google Maps for campus directions and Google Play for app downloads, which operate under their respective privacy policies.</p>
          </article>

          <article class="legal-card reveal">
            <span class="eyebrow">DATA PROTECTION &amp; CONTACT</span>
            <h2>Safeguarding &amp; Questions</h2>
            <p>We do not sell, rent, or trade personal information of students, parents, or applicants to third parties. Access to submitted records is restricted to authorized school administration and admissions personnel.</p>
            <p>For any questions regarding this Privacy Policy or to update your contact details, please reach out to us at:</p>
            <p>
              <strong>Komarasamy Gounder Matric Hr. Sec. School</strong><br>
              VKC Thottam, Vettayampalayam, Kurumandur (PO), Nambiyur (TK), Erode (DT), Tamil Nadu – 638457.<br>
              Phone: <a href="tel:+917806801025" class="text-link">+91 78068 01025</a> | Email: <a href="mailto:kgmatricschool@gmail.com" class="text-link">kgmatricschool@gmail.com</a>
            </p>
          </article>
        </div>
      </div>
    </section>

<?= View::renderPartial('site/partials/parent-band') ?>
