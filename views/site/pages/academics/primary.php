<?php

declare(strict_types=1);

use App\Core\View;
?>
<?= View::renderPartial('site/partials/page-banner', [
    'bannerEyebrow' => 'CLASSES I–V',
    'bannerTitle' => 'PRIMARY: Building Core Competencies',
    'bannerDesc' => 'The primary years are where curiosity develops into knowledge and confidence. Our learning approach helps students build strong foundations in language, mathematics, science and essential life skills through interactive and meaningful learning experiences.',
    'breadcrumbs' => [
        ['label' => 'Home', 'url' => base_url()],
        ['label' => 'Academics', 'url' => base_url('academics')],
        ['label' => 'Primary'],
    ],
]) ?>

    <!-- Section 02: Introduction -->
    <section class="section">
      <div class="container split-grid reveal">
        <div class="split-media split-media--3x2">
          <img src="<?= asset('images/primary.avif') ?>" alt="Primary school students engaged in classroom learning at KG Matric Hr. Sec. School" loading="lazy">
        </div>
        <div class="split-content">
          <span class="eyebrow">TAMIL NADU STATE BOARD CURRICULUM</span>
          <h2>Strong Foundations. Brighter Possibilities.</h2>
          <p>In the Primary years (Classes I–V), students transition smoothly from learning through play to structured, purposeful inquiry. Guided by the Tamil Nadu State Board curriculum, our classrooms nurture reading fluency, mathematical reasoning, and curiosity about the natural world.</p>
          <p>Teachers act as attentive mentors, helping each child develop independent study habits, clear expression, and the confidence to participate actively in every lesson.</p>
        </div>
      </div>
    </section>

    <!-- Section 03: Our Core Learning Areas -->
    <section class="section section--ivory">
      <div class="container">
        <div class="section-header reveal">
          <span class="eyebrow">CURRICULUM FOCUS</span>
          <h2>Our Core Learning Areas</h2>
          <p>A balanced Tamil Nadu State Board academic programme designed to strengthen foundational knowledge and everyday practical skills.</p>
        </div>

        <div class="card-grid-3">
          <article class="approach-card reveal">
            <h3>Language and Communication</h3>
            <p>Strong reading, writing, vocabulary, and spoken expression to help students articulate ideas with clarity.</p>
          </article>

          <article class="approach-card reveal">
            <h3>Mathematics and Logical Thinking</h3>
            <p>Number operations, mental maths, geometry, and reasoning taught with visual models and real-life examples.</p>
          </article>

          <article class="approach-card reveal">
            <h3>Environmental Science</h3>
            <p>Exploring nature, everyday science, health, and community awareness through observation and inquiry.</p>
          </article>

          <article class="approach-card reveal">
            <h3>Creative Arts and Expression</h3>
            <p>Art, music, and cultural activities woven into school life to encourage imagination and joyful expression.</p>
          </article>

          <article class="approach-card reveal">
            <h3>Physical Education</h3>
            <p>Regular outdoor games and guided physical activity on our campus grounds to build fitness and sportsmanship.</p>
          </article>

          <article class="approach-card reveal">
            <h3>Digital Literacy</h3>
            <p>Hands-on introduction to computers and guided digital learning in our dedicated Computer Lab and Smart Classrooms.</p>
          </article>
        </div>
      </div>
    </section>

    <!-- Section 04: How We Make Learning Engaging -->
    <section class="section">
      <div class="container">
        <div class="method-header reveal">
          <div>
            <span class="eyebrow">TEACHING METHODOLOGY</span>
            <h2>How We Make Learning Engaging</h2>
          </div>
          <p>Our faculty uses interactive teaching strategies that make abstract concepts tangible and enjoyable for young minds.</p>
        </div>

        <div class="method-list">
          <article class="method-row reveal">
            <span class="method-row__num">01</span>
            <h3 class="method-row__title">Activity-Based Learning</h3>
            <p class="method-row__desc">Hands-on classroom tasks and learning kits allow students to discover concepts through active participation.</p>
          </article>
          <article class="method-row reveal">
            <span class="method-row__num">02</span>
            <h3 class="method-row__title">Storytelling and Visual Learning</h3>
            <p class="method-row__desc">Rich stories, charts, and visual aids help students connect new ideas to familiar experiences.</p>
          </article>
          <article class="method-row reveal">
            <span class="method-row__num">03</span>
            <h3 class="method-row__title">Interactive Classroom Sessions</h3>
            <p class="method-row__desc">Smart Boards and multimedia resources bring lessons to life for both visual and auditory learners.</p>
          </article>
          <article class="method-row reveal">
            <span class="method-row__num">04</span>
            <h3 class="method-row__title">Practical Demonstrations</h3>
            <p class="method-row__desc">Simple classroom demonstrations turn science and maths principles into clear, memorable observations.</p>
          </article>
          <article class="method-row reveal">
            <span class="method-row__num">05</span>
            <h3 class="method-row__title">Group Activities</h3>
            <p class="method-row__desc">Peer learning projects build teamwork, mutual respect, and shared curiosity in the classroom.</p>
          </article>
          <article class="method-row reveal">
            <span class="method-row__num">06</span>
            <h3 class="method-row__title">Individual Mentorship</h3>
            <p class="method-row__desc">Teachers identify each student's strengths and provide personalized support to master core skills.</p>
          </article>
        </div>
      </div>
    </section>

    <!-- Section 05: Skills for a Growing Mind -->
    <section class="section section--ivory">
      <div class="container">
        <div class="section-header reveal">
          <span class="eyebrow">COMPETENCIES</span>
          <h2>Skills for a Growing Mind</h2>
          <p>Alongside subject mastery, Primary education nurtures the essential habits of mind that empower lifelong learners.</p>
        </div>

        <div class="card-grid-3">
          <article class="skill-card reveal">
            <h3>Critical Thinking</h3>
            <p>Asking thoughtful questions, comparing ideas, and understanding the why behind every concept.</p>
          </article>

          <article class="skill-card reveal">
            <h3>Problem-Solving</h3>
            <p>Approaching puzzles, word problems, and everyday challenges with patience and logical steps.</p>
          </article>

          <article class="skill-card reveal">
            <h3>Communication</h3>
            <p>Listening attentively, reading with comprehension, and expressing thoughts clearly in speech and writing.</p>
          </article>

          <article class="skill-card reveal">
            <h3>Creativity</h3>
            <p>Exploring original ideas through storytelling, visual arts, music, and hands-on class projects.</p>
          </article>

          <article class="skill-card reveal">
            <h3>Collaboration</h3>
            <p>Working together kindly in group activities, respecting diverse perspectives, and sharing responsibilities.</p>
          </article>

          <article class="skill-card reveal">
            <h3>Self-Confidence</h3>
            <p>Building assurance through classroom participation, stage activities, and steady encouragement from mentors.</p>
          </article>
        </div>
      </div>
    </section>

<?= View::renderPartial('site/partials/parent-band') ?>
