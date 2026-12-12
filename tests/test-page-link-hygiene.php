<?php
/**
 * HAD-953: link hygiene on /divorce-lawyer/ only (one link per address, nevo once, no competitor link or name,
 * the tools' repeated lines once), and nothing changes when the switch is off.
 *
 * Run: php tests/test-page-link-hygiene.php
 */
declare(strict_types=1);

define( 'ABSPATH', __DIR__ . '/' );
define( 'JUSTICE_THEME_DIR', dirname( __DIR__ ) );
function wp_parse_url( $u, $c = -1 ) { return parse_url( $u, $c ); }
function wp_json_encode( $d, $f = 0 ) { return json_encode( $d, $f ); }
function esc_attr( $t ) { return htmlspecialchars( (string) $t, ENT_QUOTES, 'UTF-8' ); }
function wp_strip_all_tags( $t ) { return strip_tags( (string) $t ); }
function justice_tools_registry() { static $r = null; if ( null === $r ) { $r = json_decode( (string) file_get_contents( JUSTICE_THEME_DIR . '/assets/data/justice-tools-registry.json' ), true ); } return $r; }
require_once dirname( __DIR__ ) . '/inc/page-link-hygiene.php';

$failures = 0;
function check( bool $ok, string $what ): void {
	global $failures;
	if ( ! $ok ) {
		$failures++;
		fwrite( STDERR, "FAIL: {$what}\n" );
	}
}
function hrefs( string $html ): array {
	$html = (string) preg_replace( '#<script\b.*?</script>#is', '', $html );
	preg_match_all( '#<a\b[^>]*\bhref="([^"]*)"#i', $html, $m );
	return $m[1];
}

$foot = '<p class="jtool-foot">מידע כללי, לא ייעוץ משפטי. מה שהקלדתם לא נשמר אצלנו. החישוב נבנה על ידי צוות Jus-Tice.</p>';
$html = '<article class="practice-landing">'
	. '<p><a href="https://www.nevo.co.il/law_html/law00/72138.htm">חוק יחסי ממון</a> ו<a href="https://www.nevo.co.il/law_html/law00/71532.htm">חוק המזונות</a> ושוב <a href="https://www.nevo.co.il/law_html/law00/72138.htm">חוק יחסי ממון</a></p>'
	. '<p><a href="https://www.gov.il/he/service/request-divorce-by-consent">גירושין בהסכמה</a> <a href="https://www.gov.il/he/service/request-divorce-by-consent">שוב</a> <a href="https://www.gov.il/BlobFolder/dynamiccollectorresultitem/decision1/he/1.docx">פסק דין</a></p>'
	. '<p><a href="https://www.sayag-law.co.il/x/">משרד אחר</a> <a href="https://www.psakdin.co.il/Files/1.pdf">פסק דין</a></p>'
	. '<p><a href="https://rotenberglaw.co.il/family-lawyer-price-list">מחירון</a> <a href="https://rotenberglaw.co.il/family-lawyer-price-list">שוב</a> <a href="https://rotenberglaw.co.il/2025-divorce-attorney-prices">אחר</a></p>'
	. '<p><a href="/child-support/">מזונות</a> <a href="https://jus-tice.co.il/child-support/">שוב</a> <a href="/divorce-lawyer/">העמוד עצמו</a> <a href="#mekorot">עוגן</a> <a href="#mekorot">עוגן</a></p>'
	. '<a class="button" href="/lawyers/advocate-maya-rotenberg/">פרופיל</a><a class="button" href="/lawyers/advocate-maya-rotenberg/">פרופיל שוב</a>'
	. '<ul class="jt72-srcs"><li>משרד עו&quot;ד אייל סייג <span dir="ltr">sayag-law.co.il</span>: <bdi>300</bdi> ₪</li></ul>'
	. '<p>לפי שני משרדי עורכי דין (oferadv.co.il, ekulyo-law.co.il) הפתיחה פטורה.</p>'
	. $foot . $foot
	. '<p class="jtool-scope" data-jtool-shared hidden style="margin:12px 24px 0 !important">נפתח מקישור שיתוף. התשובות נטענו מהקישור ולא נשמרו אצלנו, והחישוב רץ שוב עם הנתונים העדכניים.</p>'
	. '</article>';
$out = justice_theme_link_hygiene( $html, '/divorce-lawyer/' );
$h   = hrefs( $out );
$count = array_count_values( $h );

check( 1 === count( preg_grep( '#nevo\.co\.il#', $h ) ), 'nevo.co.il is linked once on the page' );
check( 1 === ( $count['https://www.gov.il/he/service/request-divorce-by-consent'] ?? 0 ), 'an official service page is linked once' );
check( 0 === count( preg_grep( '#BlobFolder#', $h ) ), 'a downloaded ruling file stays as text' );
check( 0 === count( preg_grep( '#sayag-law|psakdin#', $h ) ), 'no link to another office or an index' );
check( 2 === count( preg_grep( '#rotenberglaw\.co\.il#', $h ) ), "one link per address on Maya's site" );
check( 1 === count( preg_grep( '#child-support#', $h ) ), 'an internal address once, relative or absolute' );
check( 0 === count( preg_grep( '#^/divorce-lawyer/$#', $h ) ), 'no link from the page to itself' );
check( 2 === ( $count['#mekorot'] ?? 0 ), 'in-page anchors are left alone' );
check( 1 === ( $count['/lawyers/advocate-maya-rotenberg/'] ?? 0 ) && false !== strpos( $out, 'data-jt-go="/lawyers/advocate-maya-rotenberg/"' ), 'a repeated button keeps working by click, without a second link' );
check( false === strpos( $out, 'sayag' ) && false === strpos( $out, 'סייג' ) && false === strpos( $out, 'oferadv' ), 'other offices are not named' );
check( false !== strpos( $out, 'פרסום אחד על' ) || false !== strpos( $out, 'פרסום של משרד עורכי דין' ), 'the price list names the publisher by kind' );
check( 1 === substr_count( $out, $foot ), 'the tool footer line prints once' );
check( false === strpos( $out, 'hidden style="margin:12px 24px 0 !important">נפתח' ) && false !== strpos( $out, 'data-jt-text="נפתח מקישור שיתוף' ), 'the share-link notice has its words only when shown' );
check( false !== strpos( $out, '<script id="jt-link-hygiene">' ), 'the browser pass is printed with the page' );

// HAD-953 (Ben, 12.12.2026): no link in a box the reader has to open; a sources box with one count line is that line.
$box = '<article class="practice-landing"><details class="jt72-group" open><summary>אגרות</summary><table><tr><td><a href="https://www.gov.il/he/departments/rabbinical_courts">בתי הדין</a></td></tr></table></details>'
	. '<table><tr id="jt72-row-lawyer_consult"><td class="jt72-c-item" data-th="הפריט">פגישת ייעוץ</td><td class="jt72-c-src"><details class="jt72-srcbox"><summary>3 מקורות</summary><ul class="jt72-srcs"><li><a href="https://rotenberglaw.co.il/2025-divorce-attorney-prices" target="_blank" rel="noopener">משרד עו&quot;ד מאיה רוטנברג</a>: <bdi>500</bdi> ₪</li><li>משרד עו&quot;ד מאיה רוטנברג (27.1.2025): <bdi>750</bdi> ₪</li><li>פרסום באתר מחירונים, נבדק 31.10.2026</li></ul></details></td></tr></table>'
	. '<details><summary>עוד</summary><p><a href="/child-custody-guide/">משמורת</a> <a href="#mekorot">עוגן</a></p></details>'
	. '<p><a href="https://www.gov.il/he/departments/rabbinical_courts">בתי הדין הרבניים</a></p></article>';
$bo = justice_theme_link_hygiene( $box, '/divorce-lawyer/' );
$bh = hrefs( $bo );
check( 1 === count( preg_grep( '#rabbinical_courts#', $bh ) ) && false !== strpos( $bo, '<span class="jt-ref">בתי הדין</span>' ), 'an outside link inside an accordion is text; the open text keeps the one link' );
check( in_array( '/child-custody-guide/', $bh, true ) && in_array( '#mekorot', $bh, true ), 'links to this site and anchors inside an accordion stay' );
check( false === strpos( $bo, 'jt72-srcbox' ) && false !== strpos( $bo, '<span class="jt72-srcn">3 פרסומים, נבדקו 31.10.2026</span>' ) && false === strpos( $bo, 'רוטנברג' ), "a price row shows its count line, not an accordion; her name is counted, not repeated" );
$GLOBALS['justice_theme_lean_page'] = true;
$own = 0;
foreach ( justice_theme_lean_market_sources( justice_theme_lean_registry( justice_tools_registry() ) ) as $s ) {
	if ( false !== strpos( (string) ( $s['url'] ?? '' ), 'rotenberglaw' ) || false !== strpos( (string) ( $s['name_he'] ?? '' ), 'רוטנברג' ) ) {
		$own++;
	}
}
check( 0 === $own, "on the page, the price list does not repeat Maya's office row after row; her addresses are linked in the text" );
unset( $GLOBALS['justice_theme_lean_page'] );

// Off the switched page nothing changes.
unset( $GLOBALS['justice_theme_lean_page'] );
$reg = justice_tools_registry();
check( justice_theme_lean_registry( $reg ) === $reg, 'the registry is untouched when the switch is off' );
$GLOBALS['justice_theme_lean_page'] = true;
$lean = justice_theme_lean_registry( $reg );
$names = array();
foreach ( justice_theme_lean_market_sources( $lean ) as $s ) {
	if ( false === strpos( (string) ( $s['url'] ?? '' ), 'rotenberglaw' ) ) {
		$names[] = (string) ( $s['name_he'] ?? '' ) . ' ' . (string) ( $s['url'] ?? '' );
	}
}
check( 0 === count( preg_grep( '/סייג|מידרג|sayag|midrag|lawdin|חורף/u', $names ) ), 'on the page, the browser data names no other office' );
unset( $GLOBALS['justice_theme_lean_page'] );

/* ---------- HAD-953: price groups print one source line, the main ones are open tables ---------- */
$pg = justice_theme_lean_price_groups( '<details class="jt72-group" open><summary><span class="jt72-kind">רשמי</span> אגרות בית הדין הרבני <small>(2)</small></summary><table><thead><tr><th scope="col">הפריט</th><th scope="col">הסכום</th><th scope="col">המקור</th><th scope="col">נבדק</th></tr></thead><tbody><tr><td class="jt72-c-item">תביעת גירושין</td><td class="jt72-c-amt">457</td><td class="jt72-c-src" data-th="המקור"><span class="jt-ref">תקנות הדיינים (אגרות)</span>, התוספת</td><td class="jt72-c-date">14.10.2026</td></tr><tr><td class="jt72-c-item">תביעה רכושית</td><td class="jt72-c-amt">596</td><td class="jt72-c-src" data-th="המקור"><span class="jt-ref">תקנות הדיינים (אגרות)</span>, פרט 3</td><td class="jt72-c-date">14.10.2026</td></tr></tbody></table></details><details class="jt72-group"><summary><span class="jt72-kind">שוק</span> טוען רבני <small>(2)</small></summary><table><tbody><tr><td class="jt72-c-item">ליווי</td><td class="jt72-c-amt">6,000; <small>אמצע: 9,000</small></td><td class="jt72-c-src"><span class="jt72-srcn">2 פרסומים, נבדקו 31.10.2026</span></td><td class="jt72-c-date">31.10.2026</td></tr></tbody></table></details>' );
check( false === strpos( $pg, 'jt72-c-src' ) && false === strpos( $pg, '<th scope="col">המקור</th>' ) && 1 === substr_count( $pg, '<p class="jt72-src">המקור: תקנות הדיינים (אגרות). נבדק 14.10.2026.</p>' ), 'a price group prints its source once, under the table, not on every row' );
check( false !== strpos( $pg, 'jt72-group--flat' ) && 1 === substr_count( $pg, '<details' ) && false !== strpos( $pg, '2 פרסומים של משרדים, מגשרים ומחירונים' ) && false !== strpos( $pg, 'חציון הפרסומים: 9,000' ), 'the main group is an open table, a minor one stays closed with one count line, and the middle is named the median' );

$dur = justice_theme_lean_price_groups( '<details class="jt72-group"><summary>כמה זמן לוקחים גירושין, לפי המסלול</summary><table><thead><tr><th scope="col">המסלול</th><th scope="col">הזמן</th><th scope="col">המקורות</th></tr></thead><tbody><tr><td>בהסכמה</td><td>חודש</td><td data-th="המקורות">חוק</td></tr></tbody></table></details>' );
check( 3 === substr_count( $dur, '<th scope="col">' ) && 3 === substr_count( $dur, '<td' ), 'a table without jt72 source cells keeps its headers and its cells together' );
$practice = (string) file_get_contents( dirname( __DIR__ ) . '/inc/practice-landing.php' );
check( 1 === substr_count( $practice, "'link_hygiene'" ), 'exactly one page has the switch' );

if ( $failures ) {
	fwrite( STDERR, "page link hygiene: {$failures} failure(s)\n" );
	exit( 1 );
}
echo "page link hygiene: ok\n";
