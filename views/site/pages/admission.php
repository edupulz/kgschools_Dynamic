<?php

declare(strict_types=1);

use App\Core\View;
?>
<?= View::renderPartial('site/partials/page-banner', [
    'bannerEyebrow' => 'ADMISSIONS OPEN',
    'bannerTitle' => 'Admission',
    'breadcrumbs' => [
        ['label' => 'Home', 'url' => base_url()],
        ['label' => 'Admission'],
    ],
]) ?>

    <!-- Online Admission Form -->
    <section class="section section--ivory" id="enquiry">
      <div class="container">
        <div class="section-header reveal">
          <span class="eyebrow">ENROLMENT</span>
          <h2>Online Admission Form</h2>
          <p>Admissions are open from Pre-KG to Class XII. Complete the form below and our admissions office will reach out to guide you through the next steps.</p>
        </div>

        <div class="form-card reveal">
          <?php \App\Core\Auth::startSession(); $formSuccess = flash('form_success'); $formError = flash('form_error'); ?>
          <form id="admissionForm" action="<?= base_url('admission/submit') ?>" method="post" data-validate novalidate data-success-msg="Thank you! Your admission enquiry has been submitted. Our school office will contact you shortly.">
            <?= \App\Core\Csrf::field() ?>
            <div style="position:absolute;left:-9999px;opacity:0;height:0;overflow:hidden;" aria-hidden="true">
              <label for="admissionWebsiteUrl">Website</label>
              <input type="text" id="admissionWebsiteUrl" name="website_url" tabindex="-1" autocomplete="off">
            </div>
            <div class="form-grid">
              <div class="form-group">
                <label for="studentName">Student Name <span class="required-mark" aria-hidden="true">*</span></label>
                <input type="text" id="studentName" name="studentName" class="form-control" required autocomplete="name" aria-describedby="studentNameError">
                <span class="field-error" id="studentNameError" aria-live="polite"></span>
              </div>

              <div class="form-group">
                <label for="fatherName">Father's Name <span class="required-mark" aria-hidden="true">*</span></label>
                <input type="text" id="fatherName" name="fatherName" class="form-control" required aria-describedby="fatherNameError">
                <span class="field-error" id="fatherNameError" aria-live="polite"></span>
              </div>

              <div class="form-group">
                <label for="phoneNumber">Phone Number <span class="required-mark" aria-hidden="true">*</span></label>
                <input type="tel" id="phoneNumber" name="phoneNumber" class="form-control" required autocomplete="tel" placeholder="+91 98765 43210" aria-describedby="phoneNumberError">
                <span class="field-error" id="phoneNumberError" aria-live="polite"></span>
              </div>

              <div class="form-group">
                <label for="grade">Admission for Grade <span class="required-mark" aria-hidden="true">*</span></label>
                <select id="grade" name="grade" class="form-control" required aria-describedby="gradeError">
                  <option value="">--- Select Choice ---</option>
                  <option value="Pre Kg">Pre Kg</option>
                  <option value="LKG">LKG</option>
                  <option value="UKG">UKG</option>
                  <option value="I">I</option>
                  <option value="II">II</option>
                  <option value="III">III</option>
                  <option value="IV">IV</option>
                  <option value="V">V</option>
                  <option value="VI">VI</option>
                  <option value="VII">VII</option>
                  <option value="VIII">VIII</option>
                  <option value="IX">IX</option>
                  <option value="X">X</option>
                  <option value="XI">XI</option>
                  <option value="XII">XII</option>
                </select>
                <span class="field-error" id="gradeError" aria-live="polite"></span>
              </div>

              <div class="form-group form-group--full">
                <label for="address">Address</label>
                <textarea id="address" name="address" class="form-control" autocomplete="street-address" aria-describedby="addressError"></textarea>
                <span class="field-error" id="addressError" aria-live="polite"></span>
              </div>

              <div class="form-group form-group--full">
                <button type="submit" class="btn btn--maroon">Submit</button>
              </div>
            </div>

            <div class="form-status<?= $formSuccess ? ' is-success' : ($formError ? ' is-error' : '') ?>" role="status" aria-live="polite"><?= e($formSuccess ?: ($formError ?: '')) ?></div>
          </form>
        </div>
      </div>
    </section>

<?= View::renderPartial('site/partials/parent-band') ?>
