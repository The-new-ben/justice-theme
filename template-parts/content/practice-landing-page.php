<?php
/**
 * Practice landing page for English slug page routes.
 *
 * @package JusticeTheme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$args   = wp_parse_args(
	$args ?? array(),
	array(
		'page_id' => get_the_ID(),
		'config'  => null,
	)
);
$page_id = (int) $args['page_id'];
$config  = is_array( $args['config'] ) ? $args['config'] : array();

if ( empty( $config ) ) {
	return;
}

$term_slug       = sanitize_title( $config['term_slug'] ?? '' );
$term            = $term_slug && taxonomy_exists( 'practice-areas' ) ? get_term_by( 'slug', $term_slug, 'practice-areas' ) : null;
$title           = ! empty( $config['display_title'] )
	? (string) $config['display_title']
	: ( $term instanceof WP_Term ? $term->name : ( $config['title'] ?? get_the_title( $page_id ) ) );
$keyword         = $config['keyword'] ?? $title;
$summary         = ! empty( $config['summary'] )
	? (string) $config['summary']
	: ( $term instanceof WP_Term ? $term->description : '' );
$summary         = wp_trim_words( wp_strip_all_tags( $summary ), 40, '' );
$supporting      = is_array( $config['supporting'] ?? null ) ? $config['supporting'] : array();
$lawyer_archive  = get_post_type_archive_link( 'justice_lawyer' ) ?: home_url( '/lawyers/' );
$lawyer_url      = $term_slug ? add_query_arg( 'area', $term_slug, $lawyer_archive ) : $lawyer_archive;
$featured_lawyer = null;

if ( ! empty( $config['featured_lawyer'] ) && function_exists( 'justice_theme_get_connected_lawyer_by_slug' ) ) {
	$featured_lawyer = justice_theme_get_connected_lawyer_by_slug( (string) $config['featured_lawyer'] );
}

$area_lawyer_posts = function_exists( 'justice_theme_get_practice_firms' )
	? justice_theme_get_practice_firms( $term_slug, 6, false, 'criminal-law' === $term_slug )
	: array();
$has_area_lawyers = ! empty( $area_lawyer_posts );

$articles = null;
if ( post_type_exists( 'articles' ) ) {
	$article_args = array(
		'post_type'      => 'articles',
		'post_status'    => 'publish',
		'posts_per_page' => 6,
		'no_found_rows'  => true,
	);

	if ( $term_slug && taxonomy_exists( 'practice-areas' ) ) {
		$article_args['tax_query'] = array(
			array(
				'taxonomy' => 'practice-areas',
				'field'    => 'slug',
				'terms'    => $term_slug,
			),
		);
	}

	$articles = new WP_Query( $article_args );
}
// HAD-953 (Ben, 12.12.2026): one link per address, no competitor links or names, the tools' repeated lines once.
// Only a page whose config says 'link_hygiene' (today /divorce-lawyer/); every other page renders as before.
$justice_lean = ! empty( $config['link_hygiene'] ) && function_exists( 'justice_theme_link_hygiene' );
if ( $justice_lean ) {
	$GLOBALS['justice_theme_lean_page'] = true;
	ob_start();
}
?>

<article <?php post_class( 'practice-landing legal-pillar' ); ?>>
	<section class="legal-pillar-hero section">
		<div class="container legal-pillar-hero__grid">
			<div>
				<p class="section-header__eyebrow"><?php esc_html_e( 'תחום משפטי', 'justice-theme' ); ?></p>
				<h1><?php echo esc_html( $title ); ?></h1>
				<?php if ( $summary ) : ?>
					<p><?php echo esc_html( wp_strip_all_tags( $summary ) ); ?></p>
				<?php endif; ?>
				<?php
				// HAD-953 (Ben, 12.12.2026): nothing to click between the heading and the opening paragraphs; with
				// 'hero_actions' => 'after_card' the same two buttons follow the featured lawyer's card instead.
				$justice_actions_after_card = 'after_card' === ( $config['hero_actions'] ?? '' );
				ob_start();
				?>
				<div class="legal-pillar-hero__actions">
					<a class="button button--gold" href="#practice-lead-form"><?php esc_html_e( 'קבלת הכוונה ראשונית', 'justice-theme' ); ?></a>
					<?php if ( $has_area_lawyers ) : ?>
					<a class="button button--ghost" href="<?php echo esc_url( $lawyer_url ); ?>"><?php esc_html_e( 'חיפוש עורכי דין בתחום', 'justice-theme' ); ?></a>
					<?php endif; ?>
				</div>
				<?php
				$justice_hero_actions = (string) ob_get_clean();
				if ( ! $justice_actions_after_card ) {
					echo $justice_hero_actions; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
				}
				?>
			</div>

			<?php
			// HAD-953 (Ben, 12.12.2026: the page opens with its text, not with a list of links): a config may turn the panel off.
			if ( false !== ( $config['hero_panel'] ?? true ) ) :
				?>
			<aside class="legal-pillar-hero__panel" aria-label="<?php esc_attr_e( 'מסלול מהיר', 'justice-theme' ); ?>">
				<strong><?php echo esc_html( $keyword ); ?></strong>
				<ul>
					<?php
					$justice_quick_path = is_array( $config['quick_path'] ?? null ) && ! empty( $config['quick_path'] )
						? $config['quick_path']
						: array(
							__( 'להבין את הבעיה המשפטית ואת רמת הדחיפות.', 'justice-theme' ),
							__( 'לקרוא מדריכים ממוקדים למצב שלכם, צעד אחר צעד.', 'justice-theme' ),
							__( 'להשאיר פנייה מסודרת לעיון מקצועי.', 'justice-theme' ),
						);
					foreach ( $justice_quick_path as $justice_quick_line ) :
						if ( is_array( $justice_quick_line ) && ! empty( $justice_quick_line['url'] ) ) :
							?>
							<li><a href="<?php echo esc_url( home_url( $justice_quick_line['url'] ) ); ?>"><?php echo esc_html( $justice_quick_line['label'] ?? '' ); ?></a></li>
						<?php else : ?>
							<li><?php echo esc_html( is_array( $justice_quick_line ) ? ( $justice_quick_line['label'] ?? '' ) : $justice_quick_line ); ?></li>
						<?php endif; ?>
					<?php endforeach; ?>
				</ul>
			</aside>
			<?php endif; ?>
		</div>
	</section>

	<?php
	// Keyword-specific context strip — signals topical relevance to Googlebot.
	// Each practice area has its own signals; generic text is removed.
	$practice_signals = array(
		'family-law'          => array(
			array( 'icon' => '&#9878;', 'label' => 'גירושין', 'text' => 'הסכם גירושין, גט, חלוקת רכוש ופנסיה' ),
			array( 'icon' => '&#9829;', 'label' => 'ילדים', 'text' => 'מזונות 919/15, משמורת, זמני שהות' ),
			array( 'icon' => '&#9993;', 'label' => 'ייצוג', 'text' => 'בית דין רבני, בית משפט משפחה, גישור' ),
		),
		'criminal-law'        => array(
			array( 'icon' => '&#9878;', 'label' => 'חקירה', 'text' => 'זכויות נחקר, שתיקה, עיכוב הליכים' ),
			array( 'icon' => '&#9877;', 'label' => 'הגנה', 'text' => 'כתב אישום, שימוע, עסקת טיעון' ),
			array( 'icon' => '&#9993;', 'label' => 'ייצוג', 'text' => 'מעצר, דיון, ערעור, מחיקת רישום פלילי' ),
		),
		'medical-malpractice' => array(
			array( 'icon' => '&#9877;', 'label' => 'רשלנות', 'text' => 'אבחון שגוי, ניתוח, לידה, הרדמה' ),
			array( 'icon' => '&#9878;', 'label' => 'הוכחה', 'text' => 'חוות דעת מומחה, תיק רפואי, קשר סיבתי' ),
			array( 'icon' => '&#9993;', 'label' => 'פיצויים', 'text' => 'כאב וסבל, אובדן כושר, הוצאות עתידיות' ),
		),
		'real-estate-law'     => array(
			array( 'icon' => '&#9878;', 'label' => 'עסקה', 'text' => 'חוזה מכר, בדיקת טאבו, נסח רישום' ),
			array( 'icon' => '&#9877;', 'label' => 'מיסוי', 'text' => 'מס רכישה, מס שבח, פטורים' ),
			array( 'icon' => '&#9993;', 'label' => 'ליווי', 'text' => 'מו"מ, חתימה, רישום זכויות בטאבו' ),
		),
		'inheritance'         => array(
			array( 'icon' => '&#9878;', 'label' => 'ירושה', 'text' => 'צו ירושה, חלוקת עיזבון, יורשים' ),
			array( 'icon' => '&#9877;', 'label' => 'צוואה', 'text' => 'כתיבת צוואה, קיום צוואה, התנגדות' ),
			array( 'icon' => '&#9993;', 'label' => 'ניהול', 'text' => 'מנהל עיזבון, חלוקת נכסים, מסים' ),
		),
	);
	$signals = empty( $config['hide_signals'] ) ? ( $practice_signals[ $term_slug ] ?? $practice_signals['family-law'] ) : array();
	?>
	

	<?php if ( ! empty( $signals ) ) : ?>
	<section class="practice-signals section" aria-label="<?php echo esc_attr( sprintf( '%s: תחומי עיסוק', $title ) ); ?>">
		<div class="container practice-signals__grid">
			<?php foreach ( $signals as $signal ) : ?>
			<div class="practice-signals__item">
				<span class="practice-signals__icon" aria-hidden="true"><?php echo $signal['icon']; // phpcs:ignore ?></span>
				<strong class="practice-signals__label"><?php echo esc_html( $signal['label'] ); ?></strong>
				<p class="practice-signals__text"><?php echo esc_html( $signal['text'] ); ?></p>
			</div>
			<?php endforeach; ?>
		</div>
	</section>
	<?php endif; ?>

	<section class="legal-pillar-body section">
		<div class="container legal-pillar-body__grid">

			<div class="legal-pillar-content entry-content">
				<?php
				// Render full Gutenberg pillar content as the primary body,
				// FIRST inside the content column: the user and Googlebot must
				// land on the article's answer, not on link chrome. The
				// supporting-guides box moved below the article (2026-07-14,
				// google-god-mode audit: first relevant paragraph sat three
				// viewports down).
				$page_raw_content = $page_id > 0 ? get_post_field( 'post_content', $page_id ) : '';
				if ( trim( wp_strip_all_tags( $page_raw_content ) ) ) :
					?>
					<div class="practice-landing__pillar-content">
						<?php
					$justice_body_html = apply_filters( 'the_content', $page_raw_content );
					if ( function_exists( 'justice_theme_inject_after_section' ) && function_exists( 'justice_theme_midfold_block_html' ) ) {
						$justice_body_html = justice_theme_inject_after_section(
							$justice_body_html,
							justice_theme_midfold_block_html( $term_slug, $title ) . ( $justice_actions_after_card ? $justice_hero_actions : '' ),
							isset( $config['midfold_after_sections'] ) ? max( 0, (int) $config['midfold_after_sections'] ) : 2
						);
					}
					echo $justice_body_html; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
					?>
					</div>
				<?php endif; ?>

				<?php
				// Cluster hub (the DOWN half of hub-and-spoke). The the_content filter that
				// appends it on ordinary pillars never fires here because this template
				// applies the filter outside the loop, so criminal/malpractice/inheritance
				// spokes had no link from their own pillar (Screaming Frog 18.9.2026: the
				// criminal pillar linked 7 of 25 spokes, 119 orphans site-wide). Rendered
				// explicitly. The family-law pillar joined on 20.9.2026 by owner approval.
				if ( $page_id > 0 && function_exists( 'justice_theme_render_cluster_hub_links' ) && function_exists( 'justice_theme_cluster_for_slug' ) ) {
					$justice_hub_cluster = justice_theme_cluster_for_slug( justice_theme_cluster_post_slug( $page_id ) );
					if ( $justice_hub_cluster && 'pillar' === $justice_hub_cluster['role'] ) {
						echo justice_theme_render_cluster_hub_links( $page_id ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
					}
				}
				?>

				<?php if ( ! empty( $supporting ) ) : ?>
					<div class="legal-pillar-topic-box practice-landing__topics">
						<h2><?php esc_html_e( 'מדריכים קשורים', 'justice-theme' ); ?></h2>
						<div class="legal-pillar-topic-grid">
							<?php foreach ( $supporting as $item ) : ?>
								<?php if ( empty( $item['label'] ) ) : ?>
									<?php continue; ?>
								<?php endif; ?>
								<a href="<?php echo esc_url( home_url( $item['url'] ?? '#' ) ); ?>"><?php echo esc_html( $item['label'] ); ?></a>
							<?php endforeach; ?>
						</div>
					</div>
				<?php endif; ?>
			</div>

			
			<aside class="legal-pillar-sidebar<?php echo esc_attr( 'criminal-law' === $term_slug ? ' legal-pillar-sidebar--flow' : '' ); ?>" id="practice-lead-form">
				<h2><?php esc_html_e( 'צריכים הכוונה?', 'justice-theme' ); ?></h2>
				<p><?php esc_html_e( 'השאירו פרטים קצרים. המטרה היא להפוך שאלה כללית לפנייה מסודרת עם תחום, עיר ודחיפות.', 'justice-theme' ); ?></p>
				<p class="legal-pillar-sidebar__disclosure"><?php esc_html_e( 'הפנייה נשלחת דרך Jus-Tice לצורך מיון ראשוני ובדיקת התאמה. לפני התקשרות, ודאו מול עורך הדין מי יטפל בפועל ומה כולל שכר הטרחה.', 'justice-theme' ); ?></p>
				<?php
				get_template_part( 'template-parts/forms/lead-form', null, array(
					'lead_area' => 'criminal-law' === $term_slug ? 'criminal-law' : '',
				) );
				?>
			</aside>
		</div>
	</section>



	<?php if ( $articles && $articles->have_posts() ) : ?>
		<section class="legal-pillar-articles section">
			<div class="container">
				<div class="section-header section-header--split">
					<div>
						<p class="section-header__eyebrow"><?php esc_html_e( 'מדריכים משפטיים', 'justice-theme' ); ?></p>
						<h2><?php esc_html_e( 'מאמרים מחוברים לתחום', 'justice-theme' ); ?></h2>
					</div>
					<a class="button button--ghost" href="<?php echo esc_url( justice_theme_public_url( (string) get_post_type_archive_link( 'articles' ) ) ); ?>"><?php esc_html_e( 'כל המאמרים', 'justice-theme' ); ?></a>
				</div>
				<div class="article-grid">
					<?php while ( $articles->have_posts() ) : $articles->the_post(); ?>
						<?php get_template_part( 'template-parts/cards/article-card' ); ?>
					<?php endwhile; ?>
				</div>
			</div>
		</section>
		<?php wp_reset_postdata(); ?>
	<?php endif; ?>

	<?php if ( ! empty( $area_lawyer_posts ) ) : ?>
		<section class="legal-pillar-lawyers section">
			<div class="container">
				<div class="section-header section-header--split">
					<div>
						<p class="section-header__eyebrow"><?php esc_html_e( 'נבדקו ונמצאו מובילים', 'justice-theme' ); ?></p>
						<h2><?php echo esc_html( sprintf( 'משרדי עורכי דין מובילים ב%s', $term instanceof WP_Term ? $term->name : $title ) ); ?></h2>
					</div>
					<a class="button button--primary" href="<?php echo esc_url( $lawyer_url ); ?>"><?php esc_html_e( 'לכל המשרדים במפה', 'justice-theme' ); ?></a>
				</div>
				<div class="lawyers-grid">
					<?php
					foreach ( $area_lawyer_posts as $area_lawyer_post ) :
						$GLOBALS['post'] = $area_lawyer_post; // phpcs:ignore WordPress.WP.GlobalVariablesOverride.Prohibited
						setup_postdata( $area_lawyer_post );
						get_template_part( 'template-parts/cards/lawyer-card', null, array( 'office_card' => true ) );
					endforeach;
					wp_reset_postdata();
					?>
				</div>
			</div>
		</section>
	<?php elseif ( $featured_lawyer instanceof WP_Post ) : ?>
		<section class="legal-pillar-lawyers section">
			<div class="container">
				<div class="section-header section-header--split">
					<div>
						<p class="section-header__eyebrow"><?php esc_html_e( 'פרופיל מקצועי מחובר', 'justice-theme' ); ?></p>
						<h2><?php echo esc_html( sprintf( 'פרופיל מקצועי בתחום %s', $title ) ); ?></h2>
					</div>
					<a class="button button--primary" href="<?php echo esc_url( justice_theme_public_permalink( $featured_lawyer->ID ) ); ?>"><?php esc_html_e( 'כניסה לפרופיל', 'justice-theme' ); ?></a>
				</div>
				<div class="lawyers-grid lawyers-grid--single">
					<?php
					$GLOBALS['post'] = $featured_lawyer; // phpcs:ignore WordPress.WP.GlobalVariablesOverride.Prohibited
					setup_postdata( $featured_lawyer );
					get_template_part( 'template-parts/cards/lawyer-card', null, array( 'office_card' => true ) );
					wp_reset_postdata();
					?>
				</div>
			</div>
		</section>
	<?php else : ?>
		<!-- justice-monitor: pillar-lawyers-band EMPTY for term '<?php echo esc_html( $term_slug ); ?>' — loud-failure marker, journey-monitor asserts this never ships silently -->
	<?php endif; ?>


	<section class="practice-hub-cta section">
		<div class="container practice-hub-cta__panel">
			<div>
				<p class="section-header__eyebrow"><?php esc_html_e( 'שלב הבא', 'justice-theme' ); ?></p>
				<h2><?php esc_html_e( 'לא בטוחים מאיפה להתחיל?', 'justice-theme' ); ?></h2>
				<?php if ( $has_area_lawyers ) : ?>
				<p><?php esc_html_e( 'אפשר להתחיל מקריאת מדריך, מחיפוש עורך דין לפי תחום או מהשארת פנייה קצרה שתעזור למיין את הנושא.', 'justice-theme' ); ?></p>
				<?php else : ?>
				<p><?php esc_html_e( 'אפשר להתחיל מקריאת מדריך או מהשארת פנייה קצרה שתעזור למיין את הנושא ולבדוק התאמה.', 'justice-theme' ); ?></p>
				<?php endif; ?>
			</div>
			<div class="practice-hub-cta__actions">
				<a class="button button--gold" href="#practice-lead-form"><?php esc_html_e( 'השארת פנייה', 'justice-theme' ); ?></a>
				<?php if ( $has_area_lawyers ) : ?>
				<a class="button button--ghost" href="<?php echo esc_url( $lawyer_url ); ?>"><?php esc_html_e( 'חיפוש עורכי דין', 'justice-theme' ); ?></a>
				<?php endif; ?>
			</div>
		</div>
	</section>
	<?php if ( ! empty( $config['reviewed_by'] ) ) : ?>
		<section class="legal-pillar-reviewed section">
			<div class="container">
				<?php
				// HAD-532: the reviewer's line covers what she reviewed. A tool or a team-written block in the body is
				// credited to the Jus-Tice team, never folded into her review (truth gate; the HAD-498 rule).
				$justice_team_parts = function_exists( 'justice_theme_practice_landing_team_parts' ) && $page_id > 0
					? justice_theme_practice_landing_team_parts( (string) get_post_field( 'post_content', $page_id ) )
					: array();
				$justice_reviewed_blocks = function_exists( 'justice_theme_practice_landing_has_reviewed_blocks' ) && $page_id > 0
					&& justice_theme_practice_landing_has_reviewed_blocks( (string) get_post_field( 'post_content', $page_id ) );
				?>
				<?php if ( empty( $justice_team_parts ) ) : ?>
				<p class="eeat-reviewed-footer"><strong>התוכן בעמוד נבדק על ידי <?php echo esc_html( $config['reviewed_by'] ); ?></strong></p>
				<?php elseif ( $justice_reviewed_blocks ) : ?>
				<p class="eeat-reviewed-footer"><strong>הפרקים המסומנים "נבדק על ידי <?php echo esc_html( $config['reviewed_by'] ); ?>" הם הטקסט שעבר את בדיקתה.</strong> שאר העמוד, <?php echo esc_html( implode( ' ו', $justice_team_parts ) ); ?>: צוות Jus-Tice, מול המקורות שמצוינים בהם.</p>
				<?php else : ?>
				<p class="eeat-reviewed-footer"><strong>הטקסט במדריך נבדק על ידי <?php echo esc_html( $config['reviewed_by'] ); ?>.</strong> <?php echo esc_html( implode( ' ו', $justice_team_parts ) ); ?>: צוות Jus-Tice, מול המקורות שמצוינים בהם.</p>
				<?php endif; ?>
				<?php
				$justice_reviewer_schema = array(
					'@context' => 'https://schema.org',
					'@type'    => 'Person',
					'name'     => $config['reviewed_by'],
					'jobTitle' => ! empty( $config['reviewed_by_title'] ) ? $config['reviewed_by_title'] : 'עורך דין',
				);
				if ( ! empty( $config['reviewed_by_sameas'] ) ) {
					$justice_reviewer_schema['sameAs'] = array( $config['reviewed_by_sameas'] );
				} else {
					$justice_reviewer_schema['worksFor'] = array( '@type' => 'Organization', 'name' => 'Jus-Tice' );
				}
			?>
			<script type="application/ld+json"><?php echo wp_json_encode( $justice_reviewer_schema, JSON_UNESCAPED_UNICODE ); ?></script>
			</div>
		</section>
	<?php endif; ?>

</article>
<?php
if ( $justice_lean ) {
	$justice_lean_html = (string) ob_get_clean();
	unset( $GLOBALS['justice_theme_lean_page'] );
	echo justice_theme_link_hygiene( $justice_lean_html, (string) wp_parse_url( get_permalink( $page_id ), PHP_URL_PATH ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
}
