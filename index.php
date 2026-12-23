<?php
require_once __DIR__ . '/includes/helpers.php';
page_header('Welcome');
?>
<section class="hero"><div><span class="eyebrow">OFFICIAL SCHOOL PORTAL</span><h1>Kanyelele Day<br>Secondary School</h1><p>Knowledge, discipline and excellence. Access school announcements and secure academic information through the school portal.</p><a class="button gold" href="<?= e(APP_URL) ?>/public/login.php">Portal login</a></div><div class="hero-mark">KDS</div></section>
<section class="grid three">
 <article class="card"><div class="card-icon">▤</div><h2>Academic results</h2><p>Pupils can view their own published examination results and report forms.</p></article>
 <article class="card"><div class="card-icon">◉</div><h2>Announcements</h2><p>Read official updates about school activities, examinations and meetings.</p><a href="<?= e(APP_URL) ?>/public/announcements.php">Read announcements →</a></article>
 <article class="card"><div class="card-icon">⇩</div><h2>Report forms</h2><p>Sign in to view and print your personal report form.</p><a href="<?= e(APP_URL) ?>/public/login.php">Pupil login →</a></article>
</section>
<?php page_footer(); ?>
