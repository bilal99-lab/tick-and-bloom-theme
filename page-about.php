<?php
defined( 'ABSPATH' ) || exit;
/**
 * Template Name: About
 *
 * @package Tick_Bloom
 */
get_header();
?>
<header class="tb-page-head tb-grid-bg">
  <div class="tb-narrow">
    <h1 class="tb-article__title"><?php esc_html_e( 'Paper habits, made simple', 'tick-bloom' ); ?></h1>
    <p class="tb-lead"><?php esc_html_e( 'Tick & Bloom is a small independent site making free printable trackers and planners.', 'tick-bloom' ); ?></p>
  </div>
</header>

<div class="tb-narrow tb-article__body">
  <div class="tb-prose">
    <h2><?php esc_html_e( 'Why paper', 'tick-bloom' ); ?></h2>
    <p><?php esc_html_e( 'Most habit apps come with notifications, streak badges and subscriptions. Opening one to tick a glass of water often turns into ten minutes of scrolling. A printed page on the fridge asks for nothing. It is there when you are ready, and every tick stays visible.', 'tick-bloom' ); ?></p>
    <p><?php esc_html_e( 'That is what we make: printable packs for habits, challenges, kids, meals, money and reading, each with a short guide on how to use it.', 'tick-bloom' ); ?></p>

    <h2><?php esc_html_e( 'What you will find here', 'tick-bloom' ); ?></h2>
    <p><?php esc_html_e( 'Habit trackers for a month, a year or a 66-day challenge. Trackers for 75 Soft and 75 Medium. Morning routine charts, chore charts and habit trackers for kids. Weekly planners, meal planners, budget planners and reading logs. Most downloads are small packs of five to ten pages: the main tracker, plus the planning and review pages that help it last past the second week.', 'tick-bloom' ); ?></p>

    <h2><?php esc_html_e( 'How each printable is made', 'tick-bloom' ); ?></h2>
    <p><?php esc_html_e( 'Every pack is designed from scratch for paper. Before it goes live we check every page at A4 and US Letter size to make sure nothing is cut off, that the boxes are big enough for a pen, and that the low-ink version is still easy to read in black and white. Pages for children use short words and pictures, so they can follow them with little help.', 'tick-bloom' ); ?></p>
    <p><?php esc_html_e( 'When we find a mistake, or a reader tells us about one, we fix the file and replace it. The article that goes with each printable is updated at the same time.', 'tick-bloom' ); ?></p>

    <h2><?php esc_html_e( 'What we will not do', 'tick-bloom' ); ?></h2>
    <p><?php esc_html_e( 'We will not ask for your email before a download, sell your details, or put a printable behind a paywall. We do not accept payment for links or reviews. The site may show advertising to cover its costs; ads never decide what we write or recommend.', 'tick-bloom' ); ?></p>
    <p><?php esc_html_e( 'Our guides are about everyday habits and planning. They are not medical, financial or professional advice, and we say so where it matters.', 'tick-bloom' ); ?></p>

    <h2><?php esc_html_e( 'Get in touch', 'tick-bloom' ); ?></h2>
    <p><?php
      printf(
        /* translators: %s: email link */
        esc_html__( 'Found a printing problem, or have an idea for a printable? Email us at %s. We read every message.', 'tick-bloom' ),
        '<a href="mailto:hello@tickandbloom.com">hello@tickandbloom.com</a>'
      );
    ?></p>
  </div>

  <ul class="tb-values">
    <li class="tb-step"><span class="tb-step__num" style="background:var(--tb-mint)">1</span><h3><?php esc_html_e( 'Always free', 'tick-bloom' ); ?></h3><p><?php esc_html_e( 'Every printable downloads straight away. No email, no account, no paywall.', 'tick-bloom' ); ?></p></li>
    <li class="tb-step"><span class="tb-step__num" style="background:var(--tb-lemon)">2</span><h3><?php esc_html_e( 'Made to be printed', 'tick-bloom' ); ?></h3><p><?php esc_html_e( 'A4 and US Letter in every download, plus low-ink versions for home printers.', 'tick-bloom' ); ?></p></li>
    <li class="tb-step"><span class="tb-step__num" style="background:var(--tb-coral)">3</span><h3><?php esc_html_e( 'Honest advice', 'tick-bloom' ); ?></h3><p><?php esc_html_e( 'No invented reviews or big promises. Habits take time, and our guides say so.', 'tick-bloom' ); ?></p></li>
  </ul>

  <div class="tb-cta-box">
    <h2 class="tb-h2"><?php esc_html_e( 'Find a printable to start with', 'tick-bloom' ); ?></h2>
    <p class="tb-lead"><?php esc_html_e( 'Habit trackers, 75 Soft, kids routines, meal planners and more.', 'tick-bloom' ); ?></p>
    <a class="tb-btn tb-btn--blue tb-btn--lg" href="<?php echo esc_url( home_url( '/free-printables/' ) ); ?>"><?php esc_html_e( 'Browse free printables', 'tick-bloom' ); ?></a>
  </div>
</div>
<?php
get_footer();
