<?php

declare(strict_types=1);

use App\Core\View;
?>
<?= View::renderPartial('site/partials/page-banner', [
    'bannerEyebrow' => 'PRE-PRIMARY EDUCATION',
    'bannerTitle' => 'Kindergarten: The Foundation of Discovery',
    'bannerDesc' => 'Every great journey begins with a little curiosity. At KG Schools, our Kindergarten programme creates a joyful and nurturing environment where young learners explore, discover and develop essential skills through meaningful play and engaging experiences.',
    'breadcrumbs' => [
        ['label' => 'Home', 'url' => base_url()],
        ['label' => 'Academics', 'url' => base_url('academics')],
        ['label' => 'Pre-Primary'],
    ],
]) ?>

    <!-- Section 02: Introduction -->
    <section class="section">
      <div class="container split-grid reveal">
        <div class="split-media split-media--3x2">
          <img src="<?= asset('images/kindergarten.jpg') ?>" alt="Kindergarten children learning through play and discovery at KG Matric Hr. Sec. School" loading="lazy">
        </div>
        <div class="split-content">
          <span class="eyebrow">EARLY CHILDHOOD FOUNDATION</span>
          <h2>A Wonderful Beginning to a Lifetime of Learning</h2>
          <p>Early childhood is the most formative chapter of a child's life. During these years, curiosity is natural, imagination is vivid, and every experience shapes how a young learner views the world.</p>
          <p>Our Kindergarten programme (Pre-KG, LKG &amp; UKG) translates intellectual curiosity into a warm, sensory-rich environment. By nurturing emotional security alongside foundational academic readiness, we help children build the social, emotional, and motor skills that support lifelong learning.</p>
          <ul class="feature-list">
            <li><strong>Curriculum &amp; Pedagogy:</strong> A thoughtful blend of Montessori and Play-Way methods introduces early literacy and numeracy naturally.</li>
            <li><strong>Character from Day One:</strong> Gentle lessons in sharing, empathy, and classroom etiquette help children grow into kind, confident individuals.</li>
          </ul>
        </div>
      </div>
    </section>

    <!-- Section 03: Our Learning Approach -->
    <section class="section section--ivory">
      <div class="container">
        <div class="method-header reveal">
          <div>
            <span class="eyebrow">HOW WE NURTURE CURIOSITY</span>
            <h2>Our Learning Approach</h2>
          </div>
          <p>We combine structured Montessori principles with joyful, hands-on experiences so children learn naturally at their own pace.</p>
        </div>

        <div class="method-list">
          <article class="method-row reveal">
            <span class="method-row__num">01</span>
            <h3 class="method-row__title">Montessori-Inspired Learning</h3>
            <p class="method-row__desc">Tactile materials and guided self-directed activities encourage focus, order, and joyful independent discovery.</p>
          </article>
          <article class="method-row reveal">
            <span class="method-row__num">02</span>
            <h3 class="method-row__title">Play-Way Education</h3>
            <p class="method-row__desc">Structured games, songs, and interactive play turn foundational concepts into cheerful everyday experiences.</p>
          </article>
          <article class="method-row reveal">
            <span class="method-row__num">03</span>
            <h3 class="method-row__title">Sensory Exploration</h3>
            <p class="method-row__desc">Hands-on textures, shapes, colours, and sounds awaken observation skills and support early cognitive growth.</p>
          </article>
          <article class="method-row reveal">
            <span class="method-row__num">04</span>
            <h3 class="method-row__title">Learning Through Stories</h3>
            <p class="method-row__desc">Expressive storytelling and picture books build listening skills, imagination, vocabulary, and moral awareness.</p>
          </article>
          <article class="method-row reveal">
            <span class="method-row__num">05</span>
            <h3 class="method-row__title">Creative Expression</h3>
            <p class="method-row__desc">Drawing, colouring, craft, music, and movement allow children to express ideas freely and build artistic confidence.</p>
          </article>
          <article class="method-row reveal">
            <span class="method-row__num">06</span>
            <h3 class="method-row__title">Learning by Doing</h3>
            <p class="method-row__desc">Practical, age-appropriate tasks help tiny tots explore their surroundings safely and understand how things work.</p>
          </article>
        </div>
      </div>
    </section>

    <!-- Section 04: What Children Develop -->
    <section class="section">
      <div class="container">
        <div class="section-header reveal">
          <span class="eyebrow">ESSENTIAL MILESTONES</span>
          <h2>What Children Develop</h2>
          <p>Every activity in Kindergarten is thoughtfully designed to nurture six core pillars of early childhood growth.</p>
        </div>

        <div class="card-grid-3">
          <article class="skill-card reveal">
            <h3>Early Literacy</h3>
            <p>Phonics awareness, letter recognition, listening comprehension, and joyful speaking confidence.</p>
          </article>

          <article class="skill-card reveal">
            <h3>Basic Numeracy</h3>
            <p>Counting, number sense, patterns, sorting, and comparing quantities through concrete objects.</p>
          </article>

          <article class="skill-card reveal">
            <h3>Social Interaction</h3>
            <p>Sharing, taking turns, cooperating with peers, and building warm friendships in a group setting.</p>
          </article>

          <article class="skill-card reveal">
            <h3>Emotional Intelligence</h3>
            <p>Recognizing feelings, practising empathy, and feeling safe and valued in the classroom community.</p>
          </article>

          <article class="skill-card reveal">
            <h3>Fine and Gross Motor Skills</h3>
            <p>Pencil grip, beading, and craft for fine control alongside running, balancing, and active outdoor play.</p>
          </article>

          <article class="skill-card reveal">
            <h3>Independence and Confidence</h3>
            <p>Developing everyday self-help habits, curiosity to ask questions, and pride in personal achievements.</p>
          </article>
        </div>
      </div>
    </section>

    <!-- Section 05: A Day of Discovery -->
    <section class="section section--ivory">
      <div class="container">
        <div class="section-header reveal">
          <span class="eyebrow">DAILY RHYTHM</span>
          <h2>A Day of Discovery</h2>
          <p>Each day follows a gentle, comforting rhythm that balances focused exploration, creative play, social connection, and outdoor movement.</p>
        </div>

        <div class="day-journey">
          <article class="day-step reveal">
            <h3>Warm Welcome &amp; Circle Time</h3>
            <p>Children settle in with cheerful greetings, rhymes, and conversation that build belonging and readiness.</p>
          </article>

          <article class="day-step reveal">
            <h3>Montessori &amp; Play-Way Exploration</h3>
            <p>Guided hands-on sessions with sensory, literacy, and numeracy materials encourage curious discovery.</p>
          </article>

          <article class="day-step reveal">
            <h3>Storytelling &amp; Language</h3>
            <p>Illustrated stories, songs, and expressive read-alouds spark imagination and language development.</p>
          </article>

          <article class="day-step reveal">
            <h3>Creative Play &amp; Expression</h3>
            <p>Art, craft, music, and imaginative role-play let young learners express their ideas with joy.</p>
          </article>

          <article class="day-step reveal">
            <h3>Group Interaction &amp; Sharing</h3>
            <p>Collaborative table activities nurture teamwork, classroom etiquette, and caring friendships.</p>
          </article>

          <article class="day-step reveal">
            <h3>Outdoor Discovery &amp; Play</h3>
            <p>Safe outdoor play strengthens gross motor skills, coordination, and a love for active movement.</p>
          </article>
        </div>
      </div>
    </section>

<?= View::renderPartial('site/partials/parent-band') ?>
