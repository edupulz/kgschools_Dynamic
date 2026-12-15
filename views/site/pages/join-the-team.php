<?php

declare(strict_types=1);

use App\Core\View;
?>
<?= View::renderPartial('site/partials/page-banner', [
    'bannerEyebrow' => 'CAREERS',
    'bannerTitle' => 'Join the Team',
    'breadcrumbs' => [
        ['label' => 'Home', 'url' => base_url()],
        ['label' => 'Join the Team'],
    ],
]) ?>

    <!-- Intro -->
    <section class="section">
      <div class="container">
        <div class="section-intro reveal">
          <span class="eyebrow">FACULTY &amp; STAFF</span>
          <h2>Join Our Team of Educators</h2>
          <p>At Komarasamy Gounder Matric Hr. Sec. School, we believe that our faculty and staff are the most valuable asset in delivering our commitment to educational excellence. Joining our team means becoming part of a supportive, innovative, and dynamic environment dedicated to nurturing the next generation of leaders and thinkers.</p>
          <p>We are looking for passionate, dedicated individuals who share our vision for holistic education and possess a drive for continuous professional growth.</p>
        </div>
      </div>
    </section>

    <!-- Application Form -->
    <section class="section section--ivory">
      <div class="container">
        <div class="section-header reveal">
          <span class="eyebrow">APPLY NOW</span>
          <h2>Submit Your Application</h2>
        </div>

        <div class="form-card reveal">
          <?php \App\Core\Auth::startSession(); $formSuccess = flash('form_success'); $formError = flash('form_error'); ?>
          <form id="careerForm" action="<?= base_url('join-the-team/submit') ?>" method="post" enctype="multipart/form-data" data-validate novalidate data-success-msg="Thank you for your application! Our school office will review your details and contact you shortly.">
            <?= \App\Core\Csrf::field() ?>
            <div style="position:absolute;left:-9999px;opacity:0;height:0;overflow:hidden;" aria-hidden="true">
              <label for="careerWebsiteUrl">Website</label>
              <input type="text" id="careerWebsiteUrl" name="website_url" tabindex="-1" autocomplete="off">
            </div>
            <div class="form-grid">
              <div class="form-group">
                <label for="applicantName">Name <span class="required-mark" aria-hidden="true">*</span></label>
                <input type="text" id="applicantName" name="name" class="form-control" required autocomplete="name" placeholder="E.g. Samritha RJ" aria-describedby="applicantNameError">
                <span class="field-error" id="applicantNameError" aria-live="polite"></span>
              </div>

              <div class="form-group">
                <label for="applicantEmail">Email Address</label>
                <input type="email" id="applicantEmail" name="email" class="form-control" autocomplete="email" aria-describedby="applicantEmailError">
                <span class="field-error" id="applicantEmailError" aria-live="polite"></span>
              </div>

              <div class="form-group">
                <label for="applicantPhone">Phone <span class="required-mark" aria-hidden="true">*</span></label>
                <input type="tel" id="applicantPhone" name="phone" class="form-control" required autocomplete="tel" placeholder="E.g. +91 98409 12345" aria-describedby="applicantPhoneError">
                <span class="field-error" id="applicantPhoneError" aria-live="polite"></span>
              </div>

              <div class="form-group">
                <label for="streetAddress">Address</label>
                <input type="text" id="streetAddress" name="street_address" class="form-control" autocomplete="address-line1">
              </div>

              <div class="form-group">
                <label for="city">City</label>
                <input type="text" id="city" name="city" class="form-control" autocomplete="address-level2">
              </div>

              <div class="form-group">
                <label for="state">State</label>
                <input type="text" id="state" name="state" class="form-control" autocomplete="address-level1">
              </div>

              <div class="form-group">
                <label for="pincode">Pincode</label>
                <input type="text" id="pincode" name="zip" class="form-control" autocomplete="postal-code">
              </div>

              <!-- Education Repeater -->
              <div class="form-group form-group--full">
                <div class="repeater-group" data-repeater>
                  <h3 class="repeater-group__title">Education</h3>
                  <div data-repeater-list>
                    <div class="repeater-item">
                      <div class="form-group">
                        <label for="degreeTitle">Degree Title</label>
                        <input type="text" id="degreeTitle" name="degree_title[]" class="form-control">
                      </div>
                      <div class="form-group">
                        <label for="graduatedYear">Graduated Year</label>
                        <input type="number" id="graduatedYear" name="graduated_year[]" class="form-control" min="1970" max="2100">
                      </div>
                      <div class="form-group form-group--full">
                        <label for="eduInstitution">Institution Name</label>
                        <textarea id="eduInstitution" name="edu_institution[]" class="form-control"></textarea>
                      </div>
                    </div>
                  </div>
                  <div class="repeater-actions">
                    <button type="button" class="btn btn--navy-outline btn--sm" data-repeater-add>Add item</button>
                    <button type="button" class="btn btn--navy-outline btn--sm" data-repeater-remove>Remove item</button>
                  </div>
                </div>
              </div>

              <!-- Experience Repeater -->
              <div class="form-group form-group--full">
                <div class="repeater-group" data-repeater>
                  <h3 class="repeater-group__title">Experience</h3>
                  <div data-repeater-list>
                    <div class="repeater-item">
                      <div class="form-group">
                        <label for="expInstitute">Institute Name</label>
                        <input type="text" id="expInstitute" name="exp_institute[]" class="form-control">
                      </div>
                      <div class="form-group">
                        <label for="yearsExperience">Years of Experience</label>
                        <input type="number" id="yearsExperience" name="years_experience[]" class="form-control" min="0" max="60" step="0.5">
                      </div>
                      <div class="form-group form-group--full">
                        <label for="jobResponsibilities">Job Responsibilities</label>
                        <textarea id="jobResponsibilities" name="job_responsibilities[]" class="form-control"></textarea>
                      </div>
                    </div>
                  </div>
                  <div class="repeater-actions">
                    <button type="button" class="btn btn--navy-outline btn--sm" data-repeater-add>Add item</button>
                    <button type="button" class="btn btn--navy-outline btn--sm" data-repeater-remove>Remove item</button>
                  </div>
                </div>
              </div>

              <!-- Resume Upload -->
              <div class="form-group form-group--full">
                <label for="resumeUpload">Resume Upload</label>
                <input type="file" id="resumeUpload" name="resume" class="form-control" accept=".pdf,.doc,.docx,.jpg,.jpeg,.png">
              </div>

              <!-- Consent -->
              <div class="form-group form-group--full">
                <label for="consentCheck" class="consent-label">
                  <input type="checkbox" id="consentCheck" name="consent" required aria-describedby="consentCheckError">
                  <span>Confirm that the information provided is true and accurate. <span class="required-mark" aria-hidden="true">*</span></span>
                </label>
                <span class="field-error" id="consentCheckError" aria-live="polite"></span>
              </div>

              <div class="form-group form-group--full">
                <button type="submit" class="btn btn--maroon">Apply</button>
              </div>
            </div>

            <div class="form-status<?= $formSuccess ? ' is-success' : ($formError ? ' is-error' : '') ?>" role="status" aria-live="polite"><?= e($formSuccess ?: ($formError ?: '')) ?></div>
          </form>
        </div>

        <p class="form-note reveal">We appreciate your interest in our school. Please send your complete application to: <a href="mailto:kgmatricschool@gmail.com" class="text-link">kgmatricschool@gmail.com</a></p>
      </div>
    </section>

<?= View::renderPartial('site/partials/parent-band') ?>
