<?php

declare(strict_types=1);

use App\Core\View;
?>
<?= View::renderPartial('site/partials/page-banner', [
    'bannerEyebrow' => 'HIGHER SECONDARY EDUCATION | CLASSES XI–XII',
    'bannerTitle' => 'Excellence and Ethics',
    'bannerDesc' => 'The higher secondary years are an important step towards higher education and professional aspirations. Our academic approach encourages subject-focused learning, analytical thinking, personal responsibility and career awareness to help students confidently prepare for their next chapter.',
    'breadcrumbs' => [
        ['label' => 'Home', 'url' => base_url()],
        ['label' => 'Academics', 'url' => base_url('academics')],
        ['label' => 'Higher Secondary'],
    ],
]) ?>

    <!-- Section 02: Introduction -->
    <section class="section">
      <div class="container split-grid reveal">
        <div class="split-media split-media--3x2">
          <img src="<?= asset('images/library.jpg') ?>" alt="Higher Secondary students studying in the school library at KG Matric Hr. Sec. School" loading="lazy">
        </div>
        <div class="split-content">
          <span class="eyebrow">TNBHSE STANDARDS</span>
          <h2>Shaping Ambitions. Preparing for the Future.</h2>
          <p>In Classes XI and XII, students step into focused academic specialization aligned with Tamil Nadu Board of Higher Secondary Education (TNBHSE) standards. Across sciences, humanities, and commerce, our curriculum emphasizes deep subject understanding, critical thinking, and disciplined independent study.</p>
          <p>Supported by experienced faculty, well-equipped Physics, Chemistry, Biology, and Computer laboratories, and a calm library environment, learners build both academic strength and personal maturity for higher education.</p>
        </div>
      </div>
    </section>

    <!-- Section 03: Focused Academic Learning -->
    <section class="section section--ivory">
      <div class="container">
        <div class="section-header reveal">
          <span class="eyebrow">SPECIALIZED STUDY</span>
          <h2>Focused Academic Learning</h2>
          <p>Our Higher Secondary programme combines subject rigour across sciences, humanities, and commerce with practical laboratory and research experiences.</p>
        </div>

        <div class="card-grid-3">
          <article class="approach-card reveal">
            <h3>Advanced Subject Understanding</h3>
            <p>In-depth study across sciences, humanities, and commerce guided by experienced subject faculty.</p>
          </article>

          <article class="approach-card reveal">
            <h3>Analytical and Logical Thinking</h3>
            <p>Encouraging students to evaluate evidence, reason systematically, and solve complex academic problems.</p>
          </article>

          <article class="approach-card reveal">
            <h3>Application-Oriented Learning</h3>
            <p>Connecting theoretical concepts to real-world contexts and competitive entrance readiness.</p>
          </article>

          <article class="approach-card reveal">
            <h3>Practical Learning Experiences</h3>
            <p>Dedicated Physics, Chemistry, Biology, and Computer labs for advanced practicals and project work.</p>
          </article>

          <article class="approach-card reveal">
            <h3>Independent Study</h3>
            <p>Reference reading in our well-stocked library and research-driven assignments build self-directed learning.</p>
          </article>

          <article class="approach-card reveal">
            <h3>Academic Excellence</h3>
            <p>Consistent standards, regular academic feedback, and focused mentoring support every learner's potential.</p>
          </article>
        </div>
      </div>
    </section>

    <!-- Section 04: The Path to Academic Success -->
    <section class="section">
      <div class="container">
        <div class="method-header reveal">
          <div>
            <span class="eyebrow">STRUCTURED PREPARATION</span>
            <h2>The Path to Academic Success</h2>
          </div>
          <p>Steady preparation in Classes XI and XII relies on clarity of concepts, consistent habits, and supportive faculty mentorship.</p>
        </div>

        <div class="method-list">
          <article class="method-row reveal">
            <span class="method-row__num">01</span>
            <h3 class="method-row__title">Board Examination Preparation</h3>
            <p class="method-row__desc">Systematic syllabus coverage, revision cycles, and practice assessments aligned with TNBHSE standards.</p>
          </article>
          <article class="method-row reveal">
            <span class="method-row__num">02</span>
            <h3 class="method-row__title">Conceptual Understanding</h3>
            <p class="method-row__desc">Deepening mastery of foundational principles so students can apply knowledge across varied questions.</p>
          </article>
          <article class="method-row reveal">
            <span class="method-row__num">03</span>
            <h3 class="method-row__title">Structured Study Habits</h3>
            <p class="method-row__desc">Building organized note-taking, regular review routines, and attentive classroom engagement.</p>
          </article>
          <article class="method-row reveal">
            <span class="method-row__num">04</span>
            <h3 class="method-row__title">Academic Guidance</h3>
            <p class="method-row__desc">Approachable educators provide individual doubt-clearing and steady academic encouragement.</p>
          </article>
          <article class="method-row reveal">
            <span class="method-row__num">05</span>
            <h3 class="method-row__title">Time Management</h3>
            <p class="method-row__desc">Balancing intensive coursework, practical records, and revision schedules effectively.</p>
          </article>
          <article class="method-row reveal">
            <span class="method-row__num">06</span>
            <h3 class="method-row__title">Self-Discipline</h3>
            <p class="method-row__desc">Cultivating focus, integrity, and personal ownership of learning goals.</p>
          </article>
        </div>
      </div>
    </section>

    <!-- Section 05: Preparing for Tomorrow -->
    <section class="section section--ivory">
      <div class="container">
        <div class="section-header reveal">
          <span class="eyebrow">LEARNING PRIORITIES</span>
          <h2>Preparing for Tomorrow</h2>
          <p>Alongside academic study, our Higher Secondary learning priorities help students plan thoughtfully for life after Class XII.</p>
        </div>

        <div class="card-grid-3">
          <article class="skill-card reveal">
            <h3>Higher Education Awareness</h3>
            <p>Encouraging students to understand university pathways, degree options, and academic prerequisites.</p>
          </article>

          <article class="skill-card reveal">
            <h3>Career Exploration</h3>
            <p>Broadening awareness of diverse professional fields and matching interests with long-term aspirations.</p>
          </article>

          <article class="skill-card reveal">
            <h3>Goal Setting</h3>
            <p>Learning to set realistic academic milestones and work steadily toward personal ambitions.</p>
          </article>

          <article class="skill-card reveal">
            <h3>Communication Skills</h3>
            <p>Developing clear writing, presentation, and interpersonal confidence for academic and future settings.</p>
          </article>

          <article class="skill-card reveal">
            <h3>Decision-Making</h3>
            <p>Practising thoughtful judgement when choosing academic streams, projects, and future directions.</p>
          </article>

          <article class="skill-card reveal">
            <h3>Personal Development</h3>
            <p>Building resilience, life skills, and ethical clarity through workshops and mentored school experiences.</p>
          </article>
        </div>
      </div>
    </section>

<?= View::renderPartial('site/partials/parent-band') ?>
