<?php
defined( 'ABSPATH' ) || exit;
/**
 * Template Name: Free Printables
 *
 * @package Tick_Bloom
 */
get_header();
?>

<header class="tb-page-head tb-grid-bg">
  <div class="tb-wrap">
    <h1 id="page-title" class="tb-article__title">Free printables</h1>
    <p class="tb-lead">Every printable is free to download and print at home. No email, no sign-up, no watermarks. A4 and US Letter in every pack.</p>
    <ul class="tb-hero__chips">
      <li><svg width="18" height="18" viewBox="0 0 18 18" aria-hidden="true"><rect x="1" y="1" width="16" height="16" rx="4.5" fill="#fff" stroke="#1B2340" stroke-width="1.6"/><path d="M5 9.3l2.6 2.6L13 6.3" fill="none" stroke="#2F5BFF" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/></svg>Instant PDF download</li>
      <li><svg width="18" height="18" viewBox="0 0 18 18" aria-hidden="true"><rect x="1" y="1" width="16" height="16" rx="4.5" fill="#fff" stroke="#1B2340" stroke-width="1.6"/><path d="M5 9.3l2.6 2.6L13 6.3" fill="none" stroke="#2F5BFF" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/></svg>A4 and US Letter</li>
      <li><svg width="18" height="18" viewBox="0 0 18 18" aria-hidden="true"><rect x="1" y="1" width="16" height="16" rx="4.5" fill="#fff" stroke="#1B2340" stroke-width="1.6"/><path d="M5 9.3l2.6 2.6L13 6.3" fill="none" stroke="#2F5BFF" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/></svg>Undated, start any day</li>
    </ul>
  </div>
</header>

<section class="tb-fp" aria-labelledby="page-title">
  <div class="tb-wrap">
    <h2 class="tb-h2" style="margin-bottom:8px">New this month</h2>
    <p class="tb-lead" style="margin-bottom:24px">Our redesigned packs, each with a low-ink version.</p>
    <div class="tb-fp-new">
      <?php
      $tb_new = array(
        array( 'winter-bucket-list-for-kids', 'Winter Bucket List for Kids', '30-idea bucket list, make-your-own list, indoor hunt, nature walk, reading snowflakes and a winter break planner. 6 pages.' ),
        array( 'bedtime-routine-chart', 'Bedtime Routine Chart Pack', 'Picture chart, weekly checklist, wind-down clock, make-your-own cards, star chart and story log. 6 pages.' ),
        array( 'ramadan-planner', 'Ramadan Planner Pack', 'Intentions, 30-day tracker, Quran tracker, daily page, meals, zakat, last ten nights and Eid. 8 pages.' ),
        array( '2027-planner', '2027 Planner Pack', 'Year at a glance, goals, important dates and twelve dated monthly calendars. 16 pages.' ),
        array( '2027-habit-tracker', '2027 Habit Tracker Pack', 'Year tracker, habit plan, monthly check-ins and a year in review. 5 pages.' ),
        array( 'chore-chart-for-kids', 'Kids Chore Chart Pack', 'Weekly chart, chores by age, reward menu, monthly chart and job cards. 5 pages.' ),
        array( 'kids-morning-routine-chart', 'Kids Morning Routine Pack', 'Checklist, picture cards, night-before list, 20-star chart and weekend routine. 5 pages.' ),
        array( 'monthly-habit-tracker', 'Monthly Habit Tracker', 'Ten habits, 31 days, totals, focus habit, wins and notes.' ),
        array( '75-soft-challenge-tracker', '75 Soft Tracker', 'All 75 days, four rules, week markers and milestone stars.' ),
      );
      foreach ( $tb_new as $tb_n ) {
        echo do_shortcode( sprintf( '[tb_printable slug="%s" title="%s" text="%s" label=""]', esc_attr( $tb_n[0] ), esc_attr( $tb_n[1] ), esc_attr( $tb_n[2] ) ) ); // phpcs:ignore
      }
      ?>
    </div>
    <h2 class="tb-h2" style="margin:56px 0 24px">All printables</h2>
        <div class="printables-list">
          <!-- Printable 1: Habit Tracker -->
          <article class="printable-large-card">
            <div class="card-media">
              <img src="https://tickandbloom.com/wp-content/uploads/2026/10/habit-tracker-v2-a4-pdf-480.webp" alt="Preview of the Habit Tracker printable pack" class="card-img" width="480" height="679" data-pin-description="Free habit tracker printable PDF pack. A monthly habit tracker with a weekly water tracker strip, a how-to-print page and a filled example. Prints on A4 or US Letter.">
              <a href="#" class="pin-button" aria-label="Save Habit Tracker on Pinterest">
                <svg class="pin-icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M12 0C5.37 0 0 5.37 0 12c0 5.08 3.16 9.42 7.63 11.17-.11-.95-.2-2.4.04-3.44l1.46-6.19s-.37-.75-.37-1.85c0-1.74 1.01-3.04 2.27-3.04 1.07 0 1.59.8 1.59 1.77 0 1.08-.69 2.69-1.04 4.19-.3 1.25.63 2.27 1.86 2.27 2.24 0 3.96-2.36 3.96-5.76 0-3.02-2.17-5.13-5.27-5.13-3.59 0-5.7 2.69-5.7 5.48 0 1.08.42 2.25.94 2.88.1.13.12.24.09.37l-.35 1.43c-.06.24-.19.29-.44.18-1.63-.76-2.65-3.14-2.65-5.06 0-4.12 3-7.9 8.65-7.9 4.54 0 8.07 3.24 8.07 7.56 0 4.51-2.84 8.14-6.79 8.14-1.33 0-2.57-.69-3-1.51l-.82 3.12c-.3 1.15-1.11 2.59-1.65 3.47C9.37 23.8 10.65 24 12 24c6.63 0 12-5.37 12-12S18.63 0 12 0z"/></svg>
                <span>Pin it</span>
              </a>
            </div>
            <div class="printable-details">
              <span class="eyebrow">MONTHLY HABIT BUILDER</span>
              <h2>Habit Tracker</h2>
              <p>A calm monthly tracker for building gentle daily habits, one tick at a time. This free 5-page pack includes a how-to-print page and a filled example page, so you can see exactly how it works before you start. Includes a weekly water tracker strip.</p>
              <ul class="feature-bullets">
                <li class="feature-bullet">
                  <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="20 6 9 17 4 12"/></svg>
                  <span>Free 5-page pack</span>
                </li>
                <li class="feature-bullet">
                  <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="20 6 9 17 4 12"/></svg>
                  <span>Weekly water tracker strip</span>
                </li>
                <li class="feature-bullet">
                  <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="20 6 9 17 4 12"/></svg>
                  <span>Filled example page included</span>
                </li>
              </ul>
              <div class="printable-cta-group">
                <a href="https://tickandbloom.com/wp-content/uploads/2026/10/habit-tracker-v2-a4.pdf" class="btn btn-primary" download="habit-tracker-v2-a4.pdf">Download A4</a> <a href="https://tickandbloom.com/wp-content/uploads/2026/10/habit-tracker-v2-letter.pdf" class="btn btn-primary" download="habit-tracker-v2-letter.pdf">Download US Letter</a>
                <a href="<?php echo esc_url( home_url( '/how-to-start-a-habit-tracker-you-will-actually-keep/' ) ); ?>" class="btn btn-outline">Read guide </a> <a href="<?php echo esc_url( home_url( '/how-to-drink-more-water-daily-tracker/' ) ); ?>" class="btn btn-outline">Read water guide </a> <a href="https://tickandbloom.com/monthly-habit-tracker-printable/" class="btn btn-outline">Monthly tracker guide </a>
              </div>
            </div>
          </article>

          <!-- Printable 1b: Yearly Habit Tracker -->
          <article class="printable-large-card">
            <div class="card-media">
              <img src="https://tickandbloom.com/wp-content/uploads/2026/11/yearly-habit-tracker-printable.jpg" alt="Preview of the Yearly Habit Tracker printable" class="card-img" width="1000" height="1414" loading="lazy" data-pin-description="Free yearly habit tracker printable. One habit, one year, one page: 12 month columns and 31 day rows, monthly check-ins and a low-ink copy. Undated, prints on A4 or US Letter.">
            </div>
            <div class="printable-details">
              <span class="eyebrow">ONE HABIT, ONE YEAR</span>
              <h2>Yearly Habit Tracker</h2>
              <p>Follow one habit for a whole year on a single page: twelve month columns, 31 day rows and the missing days already shaded. This free 3-page pack adds twelve monthly check-ins and a low-ink copy. Undated, so it works for any year.</p>
              <ul class="feature-bullets"><li class="feature-bullet"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="20 6 9 17 4 12"/></svg><span>One page for all 365 days</span></li><li class="feature-bullet"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="20 6 9 17 4 12"/></svg><span>Monthly check-in page</span></li><li class="feature-bullet"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="20 6 9 17 4 12"/></svg><span>Low-ink version included</span></li></ul>
              <div class="printable-cta-group">
                <a href="https://tickandbloom.com/wp-content/uploads/2026/11/yearly-habit-tracker-a4.pdf" class="btn btn-primary" download="yearly-habit-tracker-a4.pdf">Download A4</a> <a href="https://tickandbloom.com/wp-content/uploads/2026/11/yearly-habit-tracker-letter.pdf" class="btn btn-primary" download="yearly-habit-tracker-letter.pdf">Download US Letter</a>
                <a href="https://tickandbloom.com/yearly-habit-tracker-printable/" class="btn btn-outline">Read guide </a>
              </div>
            </div>
          </article>

          <!-- Printable 2: Morning Routine Checklist -->
          <article class="printable-large-card">
            <div class="card-media">
              <img src="https://tickandbloom.com/wp-content/uploads/2026/10/morning-routine-checklist-v2-a4-pdf-480.webp" alt="Preview of the Morning Routine Checklist printable pack" class="card-img" width="480" height="679" loading="lazy" data-pin-description="Free morning routine checklist printable PDF pack. Daily checklist with gentle sample times, a week grid and a black and white ink-saver copy. Prints on A4 or US Letter.">
              <a href="#" class="pin-button" aria-label="Save Morning Routine Checklist on Pinterest">
                <svg class="pin-icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M12 0C5.37 0 0 5.37 0 12c0 5.08 3.16 9.42 7.63 11.17-.11-.95-.2-2.4.04-3.44l1.46-6.19s-.37-.75-.37-1.85c0-1.74 1.01-3.04 2.27-3.04 1.07 0 1.59.8 1.59 1.77 0 1.08-.69 2.69-1.04 4.19-.3 1.25.63 2.27 1.86 2.27 2.24 0 3.96-2.36 3.96-5.76 0-3.02-2.17-5.13-5.27-5.13-3.59 0-5.7 2.69-5.7 5.48 0 1.08.42 2.25.94 2.88.1.13.12.24.09.37l-.35 1.43c-.06.24-.19.29-.44.18-1.63-.76-2.65-3.14-2.65-5.06 0-4.12 3-7.9 8.65-7.9 4.54 0 8.07 3.24 8.07 7.56 0 4.51-2.84 8.14-6.79 8.14-1.33 0-2.57-.69-3-1.51l-.82 3.12c-.3 1.15-1.11 2.59-1.65 3.47C9.37 23.8 10.65 24 12 24c6.63 0 12-5.37 12-12S18.63 0 12 0z"/></svg>
                <span>Pin it</span>
              </a>
            </div>
            <div class="printable-details">
              <span class="eyebrow">CALM MORNINGS</span>
              <h2>Morning Routine Checklist</h2>
              <p>Start the day calmly with a simple checklist you can copy or adapt, with gentle sample times printed on the page. This free 5-page pack includes a daily checklist, a week grid with your whole routine on one page, a black &amp; white ink-saver copy, a how-to-print page and a filled example.</p>
              <ul class="feature-bullets">
                <li class="feature-bullet">
                  <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="20 6 9 17 4 12"/></svg>
                  <span>Daily checklist with sample times</span>
                </li>
                <li class="feature-bullet">
                  <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="20 6 9 17 4 12"/></svg>
                  <span>Week grid on one page</span>
                </li>
                <li class="feature-bullet">
                  <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="20 6 9 17 4 12"/></svg>
                  <span>Black &amp; white ink-saver copy</span>
                </li>
              </ul>
              <div class="printable-cta-group">
                <a href="https://tickandbloom.com/wp-content/uploads/2026/10/morning-routine-checklist-v2-a4.pdf" class="btn btn-primary" download="morning-routine-checklist-v2-a4.pdf">Download A4</a> <a href="https://tickandbloom.com/wp-content/uploads/2026/10/morning-routine-checklist-v2-letter.pdf" class="btn btn-primary" download="morning-routine-checklist-v2-letter.pdf">Download US Letter</a>
                <a href="<?php echo esc_url( home_url( '/calm-morning-routine-guide/' ) ); ?>" class="btn btn-outline">Read guide </a>
              </div>
            </div>
          </article>

          <!-- Printable 3: Sleep Log -->
          <article class="printable-large-card">
            <div class="card-media">
              <img src="https://tickandbloom.com/wp-content/uploads/2026/10/sleep-log-v2-a4-pdf-480.webp" alt="Preview of the Sleep Log printable pack" class="card-img" width="480" height="679" loading="lazy" data-pin-description="Free sleep log printable PDF pack. A 31-night sleep log with a 1-to-4 quality legend, nightly notes and a month-end patterns summary. Prints on A4 or US Letter.">
              <a href="#" class="pin-button" aria-label="Save Sleep Log on Pinterest">
                <svg class="pin-icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M12 0C5.37 0 0 5.37 0 12c0 5.08 3.16 9.42 7.63 11.17-.11-.95-.2-2.4.04-3.44l1.46-6.19s-.37-.75-.37-1.85c0-1.74 1.01-3.04 2.27-3.04 1.07 0 1.59.8 1.59 1.77 0 1.08-.69 2.69-1.04 4.19-.3 1.25.63 2.27 1.86 2.27 2.24 0 3.96-2.36 3.96-5.76 0-3.02-2.17-5.13-5.27-5.13-3.59 0-5.7 2.69-5.7 5.48 0 1.08.42 2.25.94 2.88.1.13.12.24.09.37l-.35 1.43c-.06.24-.19.29-.44.18-1.63-.76-2.65-3.14-2.65-5.06 0-4.12 3-7.9 8.65-7.9 4.54 0 8.07 3.24 8.07 7.56 0 4.51-2.84 8.14-6.79 8.14-1.33 0-2.57-.69-3-1.51l-.82 3.12c-.3 1.15-1.11 2.59-1.65 3.47C9.37 23.8 10.65 24 12 24c6.63 0 12-5.37 12-12S18.63 0 12 0z"/></svg>
                <span>Pin it</span>
              </a>
            </div>
            <div class="printable-details">
              <span class="eyebrow">REST &amp; RECOVERY</span>
              <h2>Sleep Log</h2>
              <p>Log bedtime, wake time and hours slept for 31 nights, and mark each night on the 1-to-4 quality legend &mdash; from Rough to Deep &amp; rested. A patterns summary page helps you look back at the end of the month. This free 5-page pack includes a black &amp; white ink-saver copy, a how-to-print page and a filled example.</p>
              <ul class="feature-bullets">
                <li class="feature-bullet">
                  <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="20 6 9 17 4 12"/></svg>
                  <span>Bedtime &amp; wake-up tracking</span>
                </li>
                <li class="feature-bullet">
                  <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="20 6 9 17 4 12"/></svg>
                  <span>1&ndash;4 quality legend</span>
                </li>
                <li class="feature-bullet">
                  <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="20 6 9 17 4 12"/></svg>
                  <span>Month-end patterns summary</span>
                </li>
              </ul>
              <div class="printable-cta-group">
                <a href="https://tickandbloom.com/wp-content/uploads/2026/10/sleep-log-v2-a4.pdf" class="btn btn-primary" download="sleep-log-v2-a4.pdf">Download A4</a> <a href="https://tickandbloom.com/wp-content/uploads/2026/10/sleep-log-v2-letter.pdf" class="btn btn-primary" download="sleep-log-v2-letter.pdf">Download US Letter</a>
                <a href="<?php echo esc_url( home_url( '/tracking-sleep-patterns-for-better-rest/' ) ); ?>" class="btn btn-outline">Read guide </a>
              </div>
            </div>
          </article>

          <!-- Printable 4: Mood Tracker -->
          <article class="printable-large-card">
            <div class="card-media">
              <img src="https://tickandbloom.com/wp-content/uploads/2026/10/mood-tracker-v2-a4-pdf-480.webp" alt="Preview of the Mood Tracker printable pack" class="card-img" width="480" height="679" loading="lazy" data-pin-description="Free mood tracker printable PDF pack. A colour-in mood month with a 5-colour key, room for notes and patterns, plus a black and white outline version. Prints on A4 or US Letter.">
              <a href="#" class="pin-button" aria-label="Save Mood Tracker on Pinterest">
                <svg class="pin-icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M12 0C5.37 0 0 5.37 0 12c0 5.08 3.16 9.42 7.63 11.17-.11-.95-.2-2.4.04-3.44l1.46-6.19s-.37-.75-.37-1.85c0-1.74 1.01-3.04 2.27-3.04 1.07 0 1.59.8 1.59 1.77 0 1.08-.69 2.69-1.04 4.19-.3 1.25.63 2.27 1.86 2.27 2.24 0 3.96-2.36 3.96-5.76 0-3.02-2.17-5.13-5.27-5.13-3.59 0-5.7 2.69-5.7 5.48 0 1.08.42 2.25.94 2.88.1.13.12.24.09.37l-.35 1.43c-.06.24-.19.29-.44.18-1.63-.76-2.65-3.14-2.65-5.06 0-4.12 3-7.9 8.65-7.9 4.54 0 8.07 3.24 8.07 7.56 0 4.51-2.84 8.14-6.79 8.14-1.33 0-2.57-.69-3-1.51l-.82 3.12c-.3 1.15-1.11 2.59-1.65 3.47C9.37 23.8 10.65 24 12 24c6.63 0 12-5.37 12-12S18.63 0 12 0z"/></svg>
                <span>Pin it</span>
              </a>
            </div>
            <div class="printable-details">
              <span class="eyebrow">EMOTIONAL WELLNESS</span>
              <h2>Mood Tracker</h2>
              <p>Colour in one circle a day and watch your month take shape. A 5-colour key &mdash; Great, Good, Okay, Low and Awful &mdash; makes patterns easy to spot, with room for notes as you go. This free 4-page pack includes a black &amp; white outline version, a how-to-print page and a filled example.</p>
              <ul class="feature-bullets">
                <li class="feature-bullet">
                  <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="20 6 9 17 4 12"/></svg>
                  <span>5-Colour mood key</span>
                </li>
                <li class="feature-bullet">
                  <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="20 6 9 17 4 12"/></svg>
                  <span>Colour-in mood month</span>
                </li>
                <li class="feature-bullet">
                  <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="20 6 9 17 4 12"/></svg>
                  <span>Black &amp; white outline version</span>
                </li>
              </ul>
              <div class="printable-cta-group">
                <a href="https://tickandbloom.com/wp-content/uploads/2026/10/mood-tracker-v2-a4.pdf" class="btn btn-primary" download="mood-tracker-v2-a4.pdf">Download A4</a> <a href="https://tickandbloom.com/wp-content/uploads/2026/10/mood-tracker-v2-letter.pdf" class="btn btn-primary" download="mood-tracker-v2-letter.pdf">Download US Letter</a>
                <a href="<?php echo esc_url( home_url( '/simple-daily-mood-tracking-guide/' ) ); ?>" class="btn btn-outline">Read guide </a>
              </div>
            </div>
          </article>

          <!-- Printable 5: Weekly Planner --> <article class="printable-large-card"> <div class="card-media"> <img src="https://tickandbloom.com/wp-content/uploads/2026/10/weekly-planner-a4-pdf-480.webp" alt="Preview of the Weekly Planner printable pack" class="card-img" width="480" height="679" loading="lazy" data-pin-description="Free weekly planner printable PDF pack. A week-at-a-glance sheet with top 3 priorities and a weekly focus, in colour and black and white. Prints on A4 or US Letter."> </div> <div class="printable-details"> <span class="eyebrow">WEEKLY PLANNING</span> <h2>Weekly Planner</h2> <p>See your whole week at a glance: set your top 3 priorities, choose one gentle focus, then plan each day in its own column. The free 4-page pack includes the weekly sheet in colour and a black &amp; white ink-saver copy, plus a how-to-print page and a filled example.</p> <ul class="feature-bullets"> <li class="feature-bullet"> <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="20 6 9 17 4 12"/></svg> <span>Top 3 priorities &amp; weekly focus</span> </li> <li class="feature-bullet"> <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="20 6 9 17 4 12"/></svg> <span>Colour + black &amp; white sheets</span> </li> <li class="feature-bullet"> <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="20 6 9 17 4 12"/></svg> <span>Filled example page included</span> </li> </ul> <div class="printable-cta-group"> <a href="https://tickandbloom.com/wp-content/uploads/2026/10/weekly-planner-a4.pdf" class="btn btn-primary" download="weekly-planner-a4.pdf">Download A4</a> <a href="https://tickandbloom.com/wp-content/uploads/2026/10/weekly-planner-letter.pdf" class="btn btn-primary" download="weekly-planner-letter.pdf">Download US Letter</a> <a href="https://tickandbloom.com/weekly-planner-printable-free/" class="btn btn-outline">Read guide </a> </div> </div> </article> <!-- Printable 6: Daily Planner --> <article class="printable-large-card"> <div class="card-media"> <img src="https://tickandbloom.com/wp-content/uploads/2026/10/daily-planner-a4-pdf-724x1024.jpg" alt="Preview of the Daily Planner printable pack" class="card-img" width="724" height="1024" loading="lazy" data-pin-description="Free daily planner printable PDF pack. An hourly daily sheet with a Top 3 list, a water droplet row and mood dots, in colour and black and white. Prints on A4 or US Letter."> </div> <div class="printable-details"> <span class="eyebrow">DAILY PLANNING</span> <h2>Daily Planner</h2> <p>Plan one day at a time with an hourly schedule, a Top 3 list for today, a water droplet row to colour per glass and a quick mood check-in. The free 4-page pack includes the daily sheet in colour and a black &amp; white ink-saver copy, plus a how-to-print page and a filled example.</p> <ul class="feature-bullets"> <li class="feature-bullet"> <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="20 6 9 17 4 12"/></svg> <span>Hourly schedule &amp; Top 3 today</span> </li> <li class="feature-bullet"> <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="20 6 9 17 4 12"/></svg> <span>Water &amp; mood trackers on the page</span> </li> <li class="feature-bullet"> <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="20 6 9 17 4 12"/></svg> <span>Filled example page included</span> </li> </ul> <div class="printable-cta-group"> <a href="https://tickandbloom.com/wp-content/uploads/2026/10/daily-planner-a4.pdf" class="btn btn-primary" download="daily-planner-a4.pdf">Download A4</a> <a href="https://tickandbloom.com/wp-content/uploads/2026/10/daily-planner-letter.pdf" class="btn btn-primary" download="daily-planner-letter.pdf">Download US Letter</a> <a href="https://tickandbloom.com/daily-planner-printable-for-students/" class="btn btn-outline">Read guide </a> </div> </div> </article> <!-- Printable 7: Budget Tracker --> <article class="printable-large-card"> <div class="card-media"> <img src="https://tickandbloom.com/wp-content/uploads/2026/10/budget-tracker-a4-pdf-724x1024.jpg" alt="Preview of the Budget Tracker printable pack" class="card-img" width="724" height="1024" loading="lazy" data-pin-description="Free budget tracker printable PDF pack. A monthly budget overview with planned vs actual columns, an expense tracker and a savings goal page. Prints on A4 or US Letter."> </div> <div class="printable-details"> <span class="eyebrow">MONTHLY BUDGET</span> <h2>Budget Tracker</h2> <p>A calm monthly money plan: list your income, fixed expenses and spending with planned vs actual columns, then check the difference at a glance. The free 6-page pack adds an expense tracker page and a savings goal page, plus a black &amp; white copy, a how-to-print page and a filled example.</p> <ul class="feature-bullets"> <li class="feature-bullet"> <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="20 6 9 17 4 12"/></svg> <span>Planned vs actual columns</span> </li> <li class="feature-bullet"> <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="20 6 9 17 4 12"/></svg> <span>Expense tracker &amp; savings goal pages</span> </li> <li class="feature-bullet"> <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="20 6 9 17 4 12"/></svg> <span>Filled example page included</span> </li> </ul> <div class="printable-cta-group"> <a href="https://tickandbloom.com/wp-content/uploads/2026/10/budget-tracker-a4.pdf" class="btn btn-primary" download="budget-tracker-a4.pdf">Download A4</a> <a href="https://tickandbloom.com/wp-content/uploads/2026/10/budget-tracker-letter.pdf" class="btn btn-primary" download="budget-tracker-letter.pdf">Download US Letter</a> <a href="https://tickandbloom.com/monthly-budget-planner-printable/" class="btn btn-outline">Read guide </a> </div> </div> </article> <!-- Printable 8: Meal Planner --> <article class="printable-large-card"> <div class="card-media"> <img src="https://tickandbloom.com/wp-content/uploads/2026/10/meal-planner-a4-pdf-724x1024.jpg" alt="Preview of the Meal Planner printable pack" class="card-img" width="724" height="1024" loading="lazy" data-pin-description="Free meal planner printable PDF pack. A weekly meal grid with a grocery list and a pantry staples checklist. Prints on A4 or US Letter."> </div> <div class="printable-details"> <span class="eyebrow">MEAL PLANNING</span> <h2>Meal Planner</h2> <p>Plan breakfasts, lunches and dinners for the whole week in one grid, then build your grocery list from the plan. The free 6-page pack includes a grocery list page and a pantry staples checklist, plus a black &amp; white copy of the grid, a how-to-print page and a filled example.</p> <ul class="feature-bullets"> <li class="feature-bullet"> <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="20 6 9 17 4 12"/></svg> <span>Weekly breakfast, lunch &amp; dinner grid</span> </li> <li class="feature-bullet"> <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="20 6 9 17 4 12"/></svg> <span>Grocery list &amp; pantry checklist</span> </li> <li class="feature-bullet"> <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="20 6 9 17 4 12"/></svg> <span>Filled example page included</span> </li> </ul> <div class="printable-cta-group"> <a href="https://tickandbloom.com/wp-content/uploads/2026/10/meal-planner-a4.pdf" class="btn btn-primary" download="meal-planner-a4.pdf">Download A4</a> <a href="https://tickandbloom.com/wp-content/uploads/2026/10/meal-planner-letter.pdf" class="btn btn-primary" download="meal-planner-letter.pdf">Download US Letter</a> <a href="https://tickandbloom.com/weekly-meal-planner-printable/" class="btn btn-outline">Read guide </a> </div> </div> </article>
        </div>
        <!-- Printable 9: Kids Habit Tracker --> <article class="printable-large-card"> <div class="card-media"> <img src="https://tickandbloom.com/wp-content/uploads/2026/10/kids-habit-tracker-preview.jpg" alt="Preview of the Kids Habit Tracker printable pack" class="card-img" width="800" height="1132" loading="lazy" data-pin-description="Free kids habit tracker printable PDF pack. A monthly habit grid made for children, with an instructions page and a filled example. Prints on A4 or US Letter."> </div> <div class="printable-details"> <span class="eyebrow">HABITS FOR KIDS</span> <h2>Kids Habit Tracker — 4-Page Pack</h2> <p>A monthly habit grid made for kids — big friendly boxes to tick, colour and celebrate. This free 4-page pack includes an instructions page and a filled example, in A4 and US Letter.</p> <ul class="feature-bullets"> <li class="feature-bullet"> <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="20 6 9 17 4 12"/></svg> <span>Free 4-page pack</span> </li> <li class="feature-bullet"> <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="20 6 9 17 4 12"/></svg> <span>Instructions page included</span> </li> <li class="feature-bullet"> <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="20 6 9 17 4 12"/></svg> <span>Filled example page included</span> </li> </ul> <div class="printable-cta-group"> <a href="https://tickandbloom.com/wp-content/uploads/2026/10/kids-habit-tracker-a4.pdf" class="btn btn-primary" download="kids-habit-tracker-a4.pdf">Download A4</a> <a href="https://tickandbloom.com/wp-content/uploads/2026/10/kids-habit-tracker-letter.pdf" class="btn btn-primary" download="kids-habit-tracker-letter.pdf">Download US Letter</a> <a href="<?php echo esc_url( home_url( '/habit-tracker-for-kids-free-printable-parents-guide/')); ?>" class="btn btn-outline">Read guide </a></div> </div> </article> <!-- Printable 10: Kids Morning Routine --> <article class="printable-large-card"> <div class="card-media"> <img src="https://tickandbloom.com/wp-content/uploads/2026/10/kids-morning-routine-preview.jpg" alt="Preview of the Kids Morning Routine printable pack" class="card-img" width="800" height="1132" loading="lazy" data-pin-description="Free kids morning routine printable PDF pack. A calm school-morning checklist made for children, with a filled example. Prints on A4 or US Letter."> </div> <div class="printable-details"> <span class="eyebrow">MORNINGS FOR KIDS</span> <h2>Kids Morning Routine — 4-Page Pack</h2> <p>A calm school-morning checklist made for kids — simple steps they can tick off themselves, from getting dressed to out the door on time. This free 4-page pack includes a filled example, in A4 and US Letter.</p> <ul class="feature-bullets"> <li class="feature-bullet"> <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="20 6 9 17 4 12"/></svg> <span>Free 4-page pack</span> </li> <li class="feature-bullet"> <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="20 6 9 17 4 12"/></svg> <span>Simple tick-off steps</span> </li> <li class="feature-bullet"> <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="20 6 9 17 4 12"/></svg> <span>Filled example page included</span> </li> </ul> <div class="printable-cta-group"> <a href="https://tickandbloom.com/wp-content/uploads/2026/10/kids-morning-routine-a4.pdf" class="btn btn-primary" download="kids-morning-routine-a4.pdf">Download A4</a> <a href="https://tickandbloom.com/wp-content/uploads/2026/10/kids-morning-routine-letter.pdf" class="btn btn-primary" download="kids-morning-routine-letter.pdf">Download US Letter</a> <a href="<?php echo esc_url( home_url( '/morning-routine-checklist-for-kids-printable/')); ?>" class="btn btn-outline">Read guide </a></div> </div> </article> <!-- Printable 11: 75 Soft Challenge Tracker --><article class="printable-large-card"><div class="card-media"><img src="https://tickandbloom.com/wp-content/uploads/2026/11/75-soft-cover-01.png" alt="Preview of the 75 Soft Challenge Tracker printable pack" class="card-img" width="993" height="1404" loading="lazy" data-pin-description="Free 75 Soft Challenge Tracker printable pack. A 75-day challenge tracker built around four gentle daily rules — move, eat well, drink water and read — with dated grids for Days 1–75, weekly check-ins, a reading log and reflection pages. This free 16-page pack includes a filled example, in A4 and US Letter."></div><div class="printable-details"><span class="eyebrow">75-DAY CHALLENGE</span><h2>75 Soft Challenge Tracker — 16-Page Pack</h2><p>A 75-day challenge tracker built around four gentle daily rules — move, eat well, drink water and read — with dated grids for Days 1–75, weekly check-ins, a reading log and reflection pages. This free 16-page pack includes a filled example, in A4 and US Letter.</p><ul class="feature-bullets"><li class="feature-bullet"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="20 6 9 17 4 12"/></svg><span>Free 16-page pack</span></li><li class="feature-bullet"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="20 6 9 17 4 12"/></svg><span>Dated grids Days 1–75</span></li><li class="feature-bullet"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="20 6 9 17 4 12"/></svg><span>Filled example page included</span></li></ul><div class="printable-cta-group"><a href="https://tickandbloom.com/wp-content/uploads/2026/11/75-soft-challenge-tracker-a4.pdf" class="btn btn-primary" download="75-soft-challenge-tracker-a4.pdf">Download A4</a><a href="https://tickandbloom.com/wp-content/uploads/2026/11/75-soft-challenge-tracker-letter.pdf" class="btn btn-primary" download="75-soft-challenge-tracker-letter.pdf">Download US Letter</a> <a href="https://tickandbloom.com/75-soft-challenge-printable/" class="btn btn-outline">Read guide </a></div></div></article><!-- Printing Tips Section -->
        <!-- Printable 12: 75 Medium Challenge Tracker --><article class="printable-large-card"><div class="card-media"><img src="https://tickandbloom.com/wp-content/uploads/2026/11/75-medium-cover-01.png" alt="Preview of the 75 Medium Challenge Tracker printable pack" class="card-img" width="800" height="1132" loading="lazy" data-pin-description="Free 75 Medium Challenge Tracker printable pack. A 75-day challenge tracker for the steadier Medium routine — one 45-minute workout, eating plan, water, reading and a daily pause — with dated grids for Days 1–75, weekly check-ins, a reading log and reflection pages. This free 16-page pack includes a filled example, in A4 and US Letter."></div><div class="printable-details"><span class="eyebrow">75-DAY CHALLENGE</span><h2>75 Medium Challenge Tracker — 16-Page Pack</h2><p>A 75-day challenge tracker for the steadier Medium routine — one 45-minute workout, eating plan, water, reading and a daily pause — with dated grids for Days 1–75, weekly check-ins, a reading log and reflection pages. This free 16-page pack includes a filled example, in A4 and US Letter.</p><ul class="feature-bullets"><li class="feature-bullet"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="20 6 9 17 4 12"/></svg><span>Free 16-page pack</span></li><li class="feature-bullet"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="20 6 9 17 4 12"/></svg><span>Dated grids Days 1–75</span></li><li class="feature-bullet"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="20 6 9 17 4 12"/></svg><span>Filled example page included</span></li></ul><div class="printable-cta-group"><a href="https://tickandbloom.com/wp-content/uploads/2026/11/75-medium-challenge-tracker-a4.pdf" class="btn btn-primary" download="75-medium-challenge-tracker-a4.pdf">Download A4</a><a href="https://tickandbloom.com/wp-content/uploads/2026/11/75-medium-challenge-tracker-letter.pdf" class="btn btn-primary" download="75-medium-challenge-tracker-letter.pdf">Download US Letter</a> <a href="https://tickandbloom.com/75-medium-challenge-printable/" class="btn btn-outline">Read guide </a></div></div></article>
<!-- Printable 13: 66-Day Habit Challenge Tracker --><article class="printable-large-card"><div class="card-media"><img src="https://tickandbloom.com/wp-content/uploads/2026/11/66-day-habit-challenge-tracker-printable.jpg" alt="Preview of the 66-Day Habit Challenge Tracker printable pack" class="card-img" width="1058" height="1497" loading="lazy"></div><div class="printable-details">
	<span class="eyebrow">66-DAY CHALLENGE</span><h2>
	66-Day Habit Challenge Tracker &mdash; 16-Page Pack
	</h2><p>
	A 66-day challenge tracker for one habit, tracked daily in three 22-day stages, with dated grids for Days 1–66, stage reviews, weekly check-ins and reflection pages. This free 16-page pack includes a filled example, in A4 and US Letter.
	</p><ul class="feature-bullets">
	<li class="feature-bullet"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="20 6 9 17 4 12"/></svg><span>Free 16-page pack</span></li>
	<li class="feature-bullet"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="20 6 9 17 4 12"/></svg><span>Dated grids Days 1–66</span></li>
	<li class="feature-bullet"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="20 6 9 17 4 12"/></svg><span>Filled example page included</span></li>
	</ul><div class="printable-cta-group">
	<a href="https://tickandbloom.com/wp-content/uploads/2026/11/66-day-habit-challenge-tracker-a4.pdf" class="btn btn-primary" download="66-day-habit-challenge-tracker-a4.pdf">Download A4</a><a href="https://tickandbloom.com/wp-content/uploads/2026/11/66-day-habit-challenge-tracker-letter.pdf" class="btn btn-primary" download="66-day-habit-challenge-tracker-letter.pdf">Download US Letter</a> <a href="https://tickandbloom.com/66-day-habit-challenge-printable/" class="btn btn-outline">Read guide </a>
	</div>
	</div></article>
        <section class="story-box story-box-mt">
                    <h2>How to get the best print at home</h2>
          <div class="values-grid values-grid-mt">
            <div class="value-card">
              <h3>Paper Weight</h3>
              <p>For a truly premium stationery feel, we recommend 100gsm or 120gsm uncoated paper. Standard 80gsm copy paper works perfectly too, with zero bleed if you use ballpoint pens or pencils.</p>
            </div>
            <div class="value-card">
              <h3>Printer Settings</h3>
              <p>In your print dialogue, choose <strong>Scale: 100%</strong> or <strong>Fit to Printable Area</strong>. Our files are designed with generous safety margins that fit both British A4 and US Letter paper.</p>
            </div>
            <div class="value-card">
              <h3>Display Ideas</h3>
              <p>Keep your active tracker visible where your routine happens: clipped to a wooden clipboard on your bedside table, pinned to a pinboard above your desk, or folded inside your daily journal.</p>
            </div>
          </div>
        </section>
      </div>
    </section>

<?php
get_footer();
