<?php

declare(strict_types=1);

use App\Core\View;
?>
<?= View::renderPartial('site/partials/page-banner', [
    'bannerEyebrow' => 'SECONDARY EDUCATION | CLASSES VI–X',
    'bannerTitle' => 'Excellence and Ethics',
    'bannerDesc' => 'Secondary education is a transformative stage where young minds develop deeper understanding, independent thinking and a stronger sense of responsibility. We focus on academic excellence, practical learning and character development to prepare students for future challenges.',
    'breadcrumbs' => [
        ['label' => 'Home', 'url' => base_url()],
        ['label' => 'Academics', 'url' => base_url('academics')],
        ['label' => 'Secondary'],
    ],
]) ?>

    <!-- Section 02: Introduction -->
    <section class="section">
      <div class="container split-grid reveal">
        <div class="split-media split-media--3x2">
          <img src="<?= asset('images/secondary.webp') ?>" alt="Secondary school students engaged in academic learning at KG Matric Hr. Sec. School" loading="lazy">
        </div>
        <div class="split-content">
          <span class="eyebrow">TRANSITION TO DEPTH</span>
          <h2>Transforming Knowledge into Understanding</h2>
          <p>In Classes VI–X, students bridge the gap between foundational learning and deeper conceptual inquiry. Adhering to Tamil Nadu State Board and TNBHSE standards, our Secondary programme challenges learners to question, analyse, and connect ideas across disciplines.</p>
          <p>Through structured coursework, modern laboratories, and attentive faculty guidance, students build the independent academic habits and ethical grounding needed for board examinations and higher studies.</p>
        </div>
      </div>
    </section>

    <!-- Section 03: Academic Learning -->
    <section class="section section--ivory">
      <div class="container">
        <div class="section-header reveal">
          <span class="eyebrow">SUBJECT AREAS</span>
          <h2>Academic Learning</h2>
          <p>A comprehensive curriculum designed to build analytical rigour, scientific temper, and articulate communication.</p>
        </div>

        <div class="card-grid-3">
          <article class="approach-card reveal">
            <h3>Mathematics and Logical Reasoning</h3>
            <p>Algebra, geometry, data interpretation, and structured problem-solving that sharpen analytical accuracy.</p>
          </article>

          <article class="approach-card reveal">
            <h3>Science and Scientific Exploration</h3>
            <p>Physics, chemistry, and biology concepts reinforced through inquiry, observation, and supervised lab work.</p>
          </article>

          <article class="approach-card reveal">
            <h3>Languages and Communication</h3>
            <p>Proficiency in reading comprehension, grammar, composition, and confident spoken expression.</p>
          </article>

          <article class="approach-card reveal">
            <h3>Social Sciences and Awareness</h3>
            <p>History, geography, civics, and economics that cultivate civic understanding and a broader worldview.</p>
          </article>

          <article class="approach-card reveal">
            <h3>Practical and Experiential Learning</h3>
            <p>Applying classroom theory to experiments, models, and real-world observations for lasting clarity.</p>
          </article>

          <article class="approach-card reveal">
            <h3>Digital and Technological Awareness</h3>
            <p>Hands-on computing, coding fundamentals, and software skills in our dedicated Computer Studies Lab.</p>
          </article>
        </div>
      </div>
    </section>

    <!-- Section 04: Learning Beyond Textbooks -->
    <section class="section">
      <div class="container">
        <div class="method-header reveal">
          <div>
            <span class="eyebrow">APPLIED INQUIRY</span>
            <h2>Learning Beyond Textbooks</h2>
          </div>
          <p>Students engage actively with ideas through experimentation, research projects, and structured classroom dialogue.</p>
        </div>

        <div class="method-list">
          <article class="method-row reveal">
            <span class="method-row__num">01</span>
            <h3 class="method-row__title">Laboratory-Based Learning</h3>
            <p class="method-row__desc">Separate Physics, Chemistry, Biology, and Computer labs enable supervised hands-on experimentation.</p>
          </article>
          <article class="method-row reveal">
            <span class="method-row__num">02</span>
            <h3 class="method-row__title">Research and Project Activities</h3>
            <p class="method-row__desc">Guided projects encourage students to investigate topics, gather evidence, and present structured findings.</p>
          </article>
          <article class="method-row reveal">
            <span class="method-row__num">03</span>
            <h3 class="method-row__title">Interactive Discussions</h3>
            <p class="method-row__desc">Classroom dialogues and Smart Board sessions invite students to reason aloud and defend their ideas.</p>
          </article>
          <article class="method-row reveal">
            <span class="method-row__num">04</span>
            <h3 class="method-row__title">Collaborative Learning</h3>
            <p class="method-row__desc">Group problem-solving and club activities foster teamwork, peer mentoring, and shared responsibility.</p>
          </article>
          <article class="method-row reveal">
            <span class="method-row__num">05</span>
            <h3 class="method-row__title">Practical Demonstrations</h3>
            <p class="method-row__desc">Visual simulations and live demonstrations bridge abstract theory and observable scientific phenomena.</p>
          </article>
          <article class="method-row reveal">
            <span class="method-row__num">06</span>
            <h3 class="method-row__title">Independent Assignments</h3>
            <p class="method-row__desc">Thoughtful assignments and library reference work build self-reliance and disciplined study habits.</p>
          </article>
        </div>
      </div>
    </section>

    <!-- Section 05: Preparing for Academic Excellence -->
    <section class="section section--ivory">
      <div class="container">
        <div class="section-header reveal">
          <span class="eyebrow">ACADEMIC READINESS</span>
          <h2>Preparing for Academic Excellence</h2>
          <p>We equip secondary learners with the clarity, discipline, and study strategies required for confident progression.</p>
        </div>

        <div class="card-grid-3">
          <article class="skill-card reveal">
            <h3>Conceptual Clarity</h3>
            <p>Ensuring students grasp core principles thoroughly rather than relying on rote memorization.</p>
          </article>

          <article class="skill-card reveal">
            <h3>Academic Discipline</h3>
            <p>Encouraging consistent daily study, neat presentation, and attentiveness in every subject.</p>
          </article>

          <article class="skill-card reveal">
            <h3>Examination Preparation</h3>
            <p>Structured revisions and regular assessments help students approach Class X board exams with poise.</p>
          </article>

          <article class="skill-card reveal">
            <h3>Time Management</h3>
            <p>Learning to balance classroom study, assignments, laboratory work, and co-curricular commitments.</p>
          </article>

          <article class="skill-card reveal">
            <h3>Problem-Solving Skills</h3>
            <p>Developing structured analytical methods to tackle unfamiliar questions with calm confidence.</p>
          </article>

          <article class="skill-card reveal">
            <h3>Continuous Learning</h3>
            <p>Using the school library and digital resources to nurture curiosity beyond syllabus boundaries.</p>
          </article>
        </div>
      </div>
    </section>

<?= View::renderPartial('site/partials/parent-band') ?>
