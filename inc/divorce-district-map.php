<?php
/**
 * Divorce by sub-district (נפה), 2025 (HAD-953): a server-printed tile map and table for /divorce-lawyer/.
 *
 * Shortcode: [justice_divorce_nafot]
 *
 * The numbers: Jewish couples divorced in the rabbinical courts in 2025, by the couple's last place of residence.
 * Source: the Rabbinical Courts Administration, data.gov.il dataset 863 (updated 17.2.2026), re-read through the
 * API on 12.12.2026: 108 rows, 11,093 couples. Each named settlement is mapped to its sub-district by the
 * Population Authority list of settlements (data.gov.il). Three Judea and Samaria sub-districts are shown as one tile.
 * Counts, not rates: the source counts Jewish couples only, so a rate over all residents would mislead.
 *
 * Palette: one hue, the site's own navy ramp (#E3ECF6 to #0E2E4F) on white, ink #1E2A36, the site's Assistant/Heebo
 * face. Why not the default AI look: no cream, gold, gradient or emoji; the colours are the jtool verdict navy that
 * every calculator on the page already uses, stepped light to dark for magnitude only.
 *
 * @package JusticeTheme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * The tiles: name, column (0 = the coast, west), row (0 = the north), couples in 2025, and the settlements counted.
 * Each settlement figure is the dataset's own row for 2025.
 */
function justice_divorce_nafot_data(): array {
	return array(
		array( 'עכו', 1, 0, array( 'נהרייה' => 99, 'כרמיאל' => 50, 'עכו' => 33, 'מעלות-תרשיחא' => 22 ) ),
		array( 'צפת', 2, 0, array( 'צפת' => 74, 'קריית שמונה' => 39, 'חצור הגלילית' => 23 ) ),
		array( 'גולן', 3, 0, array( 'קצרין' => 17 ) ),
		array( 'חיפה', 0, 1, array( 'חיפה' => 259, 'קריית אתא' => 93, 'קריית ביאליק' => 66, 'קריית מוצקין' => 55, 'טירת כרמל' => 46, 'קריית ים' => 43, 'קריית טבעון' => 27, 'נשר' => 19, 'רכסים' => 13 ) ),
		array( 'נצרת', 1, 1, array( 'נוף הגליל' => 20 ) ),
		array( 'כנרת', 2, 1, array( 'טבריה' => 90 ) ),
		array( 'חדרה', 0, 2, array( 'חדרה' => 165, 'פרדס חנה-כרכור' => 80, 'חריש' => 78, 'אור עקיבא' => 46, 'זכרון יעקב' => 37, 'בנימינה-גבעת עדה' => 31, 'עתלית' => 15, 'קיסריה' => 11 ) ),
		array( 'עפולה', 1, 2, array( 'עפולה' => 97, 'יקנעם עילית' => 48, 'בית שאן' => 46, 'מגדל העמק' => 31, 'רמת ישי' => 11 ) ),
		array( 'השרון', 0, 3, array( 'נתניה' => 372, 'כפר יונה' => 51, 'קדימה-צורן' => 43, 'אבן יהודה' => 26, 'תל מונד' => 24, 'בת חפר' => 11 ) ),
		array( 'יהודה ושומרון', 1, 3, array( 'מעלה אדומים' => 69, 'ביתר עילית' => 59, 'מודיעין עילית' => 48, 'גבעת זאב' => 37, 'אריאל' => 27, 'אלפי מנשה' => 23, 'אורנית' => 22, 'קרני שומרון' => 21, 'בית אל' => 11, 'כפר אדומים' => 10, 'גבע בנימין' => 10, 'קדומים' => 10 ) ),
		array( 'תל אביב', 0, 4, array( 'תל אביב-יפו' => 593, 'הרצליה' => 184, 'רמת השרון' => 97 ) ),
		array( 'רמת גן', 1, 4, array( 'רמת גן' => 265, 'בני ברק' => 162, 'קריית אונו' => 81, 'גבעתיים' => 71, 'אור יהודה' => 54 ) ),
		array( 'פתח תקווה', 2, 4, array( 'פתח תקווה' => 356, 'ראש העין' => 183, 'כפר סבא' => 134, 'רעננה' => 124, 'הוד השרון' => 105, 'יהוד-מונוסון' => 55, 'אלעד' => 52, 'גני תקווה' => 47, 'גבעת שמואל' => 31, 'צור יצחק' => 11, 'כוכב יאיר צור יגאל' => 11 ) ),
		array( 'חולון', 0, 5, array( 'חולון' => 276, 'בת ים' => 164, 'אזור' => 15 ) ),
		array( 'רמלה', 1, 5, array( 'מודיעין-מכבים-רעות' => 160, 'רמלה' => 119, 'באר יעקב' => 80, 'לוד' => 78, 'שוהם' => 26, 'בית דגן' => 21 ) ),
		array( 'ירושלים', 2, 5, array( 'ירושלים' => 691, 'בית שמש' => 173, 'מבשרת ציון' => 48, 'צור הדסה' => 16, 'קריית יערים' => 11 ) ),
		array( 'רחובות', 0, 6, array( 'ראשון לציון' => 377, 'רחובות' => 264, 'יבנה' => 133, 'נס ציונה' => 83, 'גדרה' => 52, 'גן יבנה' => 50, 'מזכרת בתיה' => 33, 'קריית עקרון' => 19, 'בני עי"ש' => 11 ) ),
		array( 'אשקלון', 0, 7, array( 'אשדוד' => 366, 'אשקלון' => 297, 'קריית גת' => 120, 'שדרות' => 73, 'קריית מלאכי' => 64 ) ),
		array( 'באר שבע', 1, 7, array( 'באר שבע' => 339, 'נתיבות' => 101, 'אילת' => 101, 'דימונה' => 75, 'אופקים' => 49, 'ערד' => 22, 'מיתר' => 16, 'עומר' => 10, 'ירוחם' => 10 ) ),
	);
}

/** Couples the source did not tie to a sub-district: "שאר הישובים" (1,263) and Efrata (13, listed without one). */
function justice_divorce_nafot_unassigned(): int {
	return 1263 + 13;
}

/** The national total for 2025 in the same dataset. */
function justice_divorce_nafot_total(): int {
	return 11093;
}

/** The five steps of the scale: [lowest value, fill, text ink]. */
function justice_divorce_nafot_steps(): array {
	return array(
		array( 0, '#E3ECF6', '#1E2A36' ),
		array( 150, '#B7CCE6', '#1E2A36' ),
		array( 400, '#7AA0CF', '#1E2A36' ),
		array( 700, '#2F64A3', '#FFFFFF' ),
		array( 1000, '#0E2E4F', '#FFFFFF' ),
	);
}

/** The step for a value. */
function justice_divorce_nafot_step( int $n ): array {
	$out = justice_divorce_nafot_steps()[0];
	foreach ( justice_divorce_nafot_steps() as $s ) {
		if ( $n >= $s[0] ) {
			$out = $s;
		}
	}
	return $out;
}

/** Hebrew number with a thousands comma. */
function justice_divorce_nafot_n( int $n ): string {
	return number_format( $n, 0, '.', ',' );
}

/** The block. */
function justice_divorce_nafot_shortcode( $atts = array() ): string {
	$rows = array();
	foreach ( justice_divorce_nafot_data() as $d ) {
		$rows[] = array(
			'name'  => $d[0],
			'col'   => $d[1],
			'row'   => $d[2],
			'sum'   => array_sum( $d[3] ),
			'towns' => $d[3],
		);
	}

	$w    = 88;
	$gap  = 4;
	$cols = 4;
	$max  = 0;
	foreach ( $rows as $r ) {
		$max = max( $max, $r['row'] );
	}
	$vw = $cols * ( $w + $gap ) - $gap;
	$vh = ( $max + 1 ) * ( $w + $gap ) - $gap;

	$tiles = '';
	foreach ( $rows as $r ) {
		$step  = justice_divorce_nafot_step( $r['sum'] );
		$x     = $r['col'] * ( $w + $gap );
		$y     = $r['row'] * ( $w + $gap );
		$top   = array_slice( array_keys( $r['towns'] ), 0, 3 );
		$label = 'נפת ' . $r['name'] . ': ' . justice_divorce_nafot_n( $r['sum'] ) . ' זוגות התגרשו בבית הדין הרבני ב-2025 (' . implode( ', ', $top ) . ( count( $r['towns'] ) > 3 ? ' ועוד' : '' ) . ')';
		if ( 'יהודה ושומרון' === $r['name'] ) {
			$label = 'יהודה ושומרון (שלוש נפות): ' . justice_divorce_nafot_n( $r['sum'] ) . ' זוגות התגרשו בבית הדין הרבני ב-2025 (' . implode( ', ', $top ) . ' ועוד)';
		}
		$name_lines = 'יהודה ושומרון' === $r['name'] ? array( 'יהודה', 'ושומרון' ) : array( $r['name'] );
		$text       = '';
		$ty         = count( $name_lines ) > 1 ? 30 : 38;
		foreach ( $name_lines as $i => $line ) {
			$text .= '<text x="' . ( $x + $w / 2 ) . '" y="' . ( $y + $ty + $i * 14 ) . '" class="jt-nafot__t">' . esc_html( $line ) . '</text>';
		}
		$text  .= '<text x="' . ( $x + $w / 2 ) . '" y="' . ( $y + 66 ) . '" class="jt-nafot__v">' . esc_html( justice_divorce_nafot_n( $r['sum'] ) ) . '</text>';
		$tiles .= '<g fill="' . $step[2] . '"><title>' . esc_html( $label ) . '</title><rect x="' . $x . '" y="' . $y . '" width="' . $w . '" height="' . $w . '" rx="4" fill="' . $step[1] . '"/>' . $text . '</g>';
	}

	$legend = '';
	$steps  = justice_divorce_nafot_steps();
	foreach ( $steps as $i => $s ) {
		$hi      = isset( $steps[ $i + 1 ] ) ? justice_divorce_nafot_n( $steps[ $i + 1 ][0] - 1 ) : '';
		$range   = '' === $hi ? justice_divorce_nafot_n( $s[0] ) . ' ומעלה' : ( 0 === $s[0] ? 'עד ' . $hi : justice_divorce_nafot_n( $s[0] ) . ' עד ' . $hi );
		$legend .= '<li><span class="jt-nafot__sw" style="background:' . $s[1] . '"></span>' . esc_html( $range ) . '</li>';
	}

	usort(
		$rows,
		function ( $a, $b ) {
			return $b['sum'] <=> $a['sum'];
		}
	);
	$trs = '';
	foreach ( $rows as $r ) {
		$towns = array();
		foreach ( $r['towns'] as $t => $n ) {
			$towns[] = $t . ' ' . justice_divorce_nafot_n( $n );
		}
		$name = 'יהודה ושומרון' === $r['name'] ? 'יהודה ושומרון (שלוש נפות)' : $r['name'];
		$trs .= '<tr><th scope="row">' . esc_html( $name ) . '</th><td>' . esc_html( justice_divorce_nafot_n( $r['sum'] ) ) . '</td><td class="jt-nafot__towns">' . esc_html( implode( ', ', $towns ) ) . '</td></tr>';
	}

	$css = '.jt-nafot{margin:1.5rem 0;color:#1E2A36;font-family:"Assistant","Heebo",system-ui,sans-serif}'
		. '.jt-nafot figure{margin:0 0 1rem}.jt-nafot svg{display:block;width:100%;max-width:400px;height:auto;margin:0 auto}'
		. '.jt-nafot__t{font:600 12px "Assistant","Heebo",sans-serif;text-anchor:middle}.jt-nafot__v{font:700 17px "Assistant","Heebo",sans-serif;text-anchor:middle;font-variant-numeric:tabular-nums}'
		. '.jt-nafot g:hover rect{stroke:#1866B4;stroke-width:2}'
		. '.jt-nafot__legend{display:flex;flex-wrap:wrap;gap:.25rem 1rem;justify-content:center;list-style:none;margin:.75rem 0 0;padding:0;font-size:.875rem}'
		. '.jt-nafot__legend li{display:flex;align-items:center;gap:.35rem}.jt-nafot__sw{width:14px;height:14px;border-radius:3px;border:1px solid #D9E3EC}'
		. '.jt-nafot figcaption{font-size:.875rem;color:#4E5D6C;margin-top:.5rem;text-align:center}'
		. '.jt-nafot__wrap{overflow-x:auto}.jt-nafot table{width:100%;border-collapse:collapse;font-size:.9375rem}'
		. '.jt-nafot caption{text-align:right;font-weight:700;margin-bottom:.4rem}'
		. '.jt-nafot th,.jt-nafot td{border-bottom:1px solid #D9E3EC;padding:.45rem .5rem;text-align:right;vertical-align:top}'
		. '.jt-nafot thead th{color:#4E5D6C;font-weight:600;font-size:.875rem}.jt-nafot td:nth-child(2){font-variant-numeric:tabular-nums;font-weight:700;white-space:nowrap}'
		. '.jt-nafot__towns{color:#4E5D6C;font-size:.875rem}.jt-nafot tfoot th,.jt-nafot tfoot td{font-weight:700;border-bottom:0}';

	$total = justice_divorce_nafot_total();
	$un    = justice_divorce_nafot_unassigned();

	$h  = '<section class="jt-nafot" aria-labelledby="gerushin-lefi-ezor"><style>' . $css . '</style>';
	$h .= '<h3 id="gerushin-lefi-ezor">גירושין לפי אזור: כמה זוגות התגרשו בכל נפה ב-2025</h3>';
	$h .= '<p>המפה מציגה כמה זוגות יהודים התגרשו בבית הדין הרבני ב-2025, לפי הנפה של מקום המגורים האחרון של בני הזוג. כל משבצת היא נפה אחת, מצפון לדרום, וגוון כהה יותר מסמן יותר זוגות. אלה מספרים מוחלטים ולא שיעור, ולכן נפה גדולה וצפופה תיראה כהה יותר גם בלי שיעור גירושין גבוה יותר.</p>';
	$h .= '<figure><svg viewBox="0 0 ' . $vw . ' ' . $vh . '" role="img" aria-labelledby="jt-nafot-title jt-nafot-desc" xmlns="http://www.w3.org/2000/svg"><title id="jt-nafot-title">זוגות שהתגרשו בבית הדין הרבני ב-2025, לפי נפה</title><desc id="jt-nafot-desc">משבצת לכל נפה, מסודרת בערך לפי מקומה בארץ. הנתונים המלאים בטבלה שמתחת למפה.</desc>' . $tiles . '</svg>';
	$h .= '<ul class="jt-nafot__legend" aria-label="מקרא: זוגות שהתגרשו">' . $legend . '</ul>';
	$h .= '<figcaption>מקור: הנהלת בתי הדין הרבניים, <a href="https://data.gov.il/dataset/863">מאגר 863 ב-data.gov.il</a>, עודכן 17.2.2026, נבדק 12.12.2026. השיוך לנפה לפי רשימת היישובים של רשות האוכלוסין וההגירה.</figcaption></figure>';
	$h .= '<div class="jt-nafot__wrap"><table><caption>זוגות שהתגרשו בבית הדין הרבני ב-2025, לפי נפה</caption><thead><tr><th scope="col">נפה</th><th scope="col">זוגות</th><th scope="col">הערים והיישובים שנספרו</th></tr></thead><tbody>' . $trs . '</tbody>';
	$h .= '<tfoot><tr><th scope="row">לא שויכו לנפה</th><td>' . esc_html( justice_divorce_nafot_n( $un ) ) . '</td><td class="jt-nafot__towns">יישובים קטנים שבתי הדין לא פירטו בנפרד, ואפרתה</td></tr><tr><th scope="row">סך הכול בארץ</th><td>' . esc_html( justice_divorce_nafot_n( $total ) ) . '</td><td></td></tr></tfoot></table></div>';
	$h .= '<p>מתוך ' . esc_html( justice_divorce_nafot_n( $total ) ) . ' הזוגות, ' . esc_html( justice_divorce_nafot_n( $un ) ) . ' לא שויכו לנפה, רובם מיישובים קטנים שבתי הדין הרבניים לא פירטו בנפרד. גירושין של זוגות שאינם יהודים אינם נספרים כאן, ולכן בנפות עם רוב ערבי, כמו נצרת ועכו, המספר מציג רק חלק מהתמונה.</p>';
	$h .= '<h4>כמה עורכי דין לענייני משפחה יש בכל אזור</h4><p>לא מצאנו נתון רשמי על מספר עורכי הדין לענייני משפחה בכל נפה או מחוז. לשכת עורכי הדין מחולקת למחוזות, אבל לא מצאנו פרסום פתוח של מספר החברים בכל מחוז לפי תחום עיסוק.</p>';
	$h .= '</section>';
	return $h;
}

if ( function_exists( 'add_shortcode' ) ) {
	add_shortcode( 'justice_divorce_nafot', 'justice_divorce_nafot_shortcode' );
}
