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

/** A share as a percent with one decimal. */
function justice_divorce_pct( int $part, int $whole ): string {
	return number_format( 100 * $part / $whole, 1, '.', ',' ) . '%';
}

/**
 * Lawyers who were members of the Israel Bar, by Bar district, August 2019: the latest official breakdown found.
 * Source: State Comptroller, annual report 70B (2020), chapter on the Israel Bar Association, page 2066, chart 2,
 * "on the Bar's data". The six bars add up to 68,442; the report's text says "about 68,500".
 */
function justice_divorce_lawyers_2019(): array {
	return array(
		'תל אביב' => 26596,
		'מרכז'    => 17964,
		'חיפה'    => 9369,
		'ירושלים' => 7170,
		'דרום'    => 4067,
		'צפון'    => 3276,
	);
}

/** Sub-district to district (Central Bureau of Statistics districts). Judea and Samaria has no Bar district. */
function justice_divorce_nafa_district(): array {
	return array(
		'ירושלים'       => 'ירושלים',
		'צפת'           => 'צפון',
		'כנרת'          => 'צפון',
		'עפולה'         => 'צפון',
		'נצרת'          => 'צפון',
		'עכו'           => 'צפון',
		'גולן'          => 'צפון',
		'חיפה'          => 'חיפה',
		'חדרה'          => 'חיפה',
		'השרון'         => 'מרכז',
		'פתח תקווה'     => 'מרכז',
		'רמלה'          => 'מרכז',
		'רחובות'        => 'מרכז',
		'תל אביב'       => 'תל אביב',
		'רמת גן'        => 'תל אביב',
		'חולון'         => 'תל אביב',
		'אשקלון'        => 'דרום',
		'באר שבע'       => 'דרום',
		'יהודה ושומרון' => '',
	);
}

/** Couples divorced in 2025 by district: the sums of the sub-districts. */
function justice_divorce_district_sums( array $rows ): array {
	$map                  = justice_divorce_nafa_district();
	$out                  = array_fill_keys( array_keys( justice_divorce_lawyers_2019() ), 0 );
	$out['יהודה ושומרון'] = 0;
	foreach ( $rows as $r ) {
		$d = $map[ $r['name'] ];
		$out[ '' === $d ? 'יהודה ושומרון' : $d ] += $r['sum'];
	}
	return $out;
}

/** Files opened in the rabbinical courts in 2025 (data.gov.il dataset 865, updated 22.2.2026). */
function justice_divorce_files_2025(): array {
	return array(
		'גירושין'              => 3718,
		'בקשה משותפת לגירושין' => 5326,
		'אישור הסכם גירושין'   => 5363,
	);
}

/** Lawyers against divorces by district: two bars per district, a table, the caveats, files opened, the rate. */
function justice_divorce_districts_html( array $rows ): string {
	$total   = justice_divorce_nafot_total();
	$lawyers = justice_divorce_lawyers_2019();
	$lt      = array_sum( $lawyers );
	$sums    = justice_divorce_district_sums( $rows );
	$ratio   = array();
	foreach ( $lawyers as $d => $n ) {
		$ratio[ $d ] = (int) round( 1000 * $sums[ $d ] / $n );
	}
	arsort( $ratio );

	$scale = 50.0;
	$bars  = '';
	$trs   = '';
	foreach ( array_keys( $ratio ) as $d ) {
		$g_txt = justice_divorce_pct( $sums[ $d ], $total );
		$l_txt = justice_divorce_pct( $lawyers[ $d ], $lt );
		$g_w   = round( 100 * ( 100 * $sums[ $d ] / $total ) / $scale, 1 );
		$l_w   = round( 100 * ( 100 * $lawyers[ $d ] / $lt ) / $scale, 1 );
		$g_tip = 'מחוז ' . $d . ': ' . justice_divorce_nafot_n( $sums[ $d ] ) . ' זוגות התגרשו ב-2025, ' . $g_txt . ' מהגירושין בארץ';
		$l_tip = 'מחוז ' . $d . ': ' . justice_divorce_nafot_n( $lawyers[ $d ] ) . ' עורכי דין רשומים באוגוסט 2019, ' . $l_txt . ' מעורכי הדין';
		$bars .= '<li><span class="jt-mahoz__name">' . esc_html( $d ) . '</span>'
			. '<span class="jt-mahoz__track" title="' . esc_html( $g_tip ) . '"><span class="jt-mahoz__fill jt-mahoz__fill--g" style="width:' . $g_w . '%"></span><span class="jt-mahoz__val">' . esc_html( $g_txt ) . '</span></span>'
			. '<span class="jt-mahoz__track" title="' . esc_html( $l_tip ) . '"><span class="jt-mahoz__fill jt-mahoz__fill--l" style="width:' . $l_w . '%"></span><span class="jt-mahoz__val">' . esc_html( $l_txt ) . '</span></span></li>';
		$trs  .= '<tr><th scope="row">' . esc_html( $d ) . '</th><td>' . esc_html( justice_divorce_nafot_n( $ratio[ $d ] ) ) . '</td><td>' . esc_html( justice_divorce_nafot_n( $sums[ $d ] ) ) . '</td><td>' . esc_html( $g_txt ) . '</td><td>' . esc_html( justice_divorce_nafot_n( $lawyers[ $d ] ) ) . '</td><td>' . esc_html( $l_txt ) . '</td></tr>';
	}
	$js   = $sums['יהודה ושומרון'];
	$un   = justice_divorce_nafot_unassigned();
	$trs .= '<tr><th scope="row">יהודה ושומרון</th><td></td><td>' . esc_html( justice_divorce_nafot_n( $js ) ) . '</td><td>' . esc_html( justice_divorce_pct( $js, $total ) ) . '</td><td colspan="2" class="jt-mahoz__note">אין מחוז נפרד בנתוני הלשכה</td></tr>';
	$trs .= '<tr><th scope="row">לא שויכו לנפה</th><td></td><td>' . esc_html( justice_divorce_nafot_n( $un ) ) . '</td><td>' . esc_html( justice_divorce_pct( $un, $total ) ) . '</td><td colspan="2" class="jt-mahoz__note">יישובים קטנים שבתי הדין לא פירטו בנפרד</td></tr>';

	$keys  = array_keys( $ratio );
	$hi    = $keys[0];
	$lo    = $keys[ count( $keys ) - 1 ];
	$all   = (int) round( 1000 * $total / $lt );
	$files = justice_divorce_files_2025();

	$css = '.jt-mahoz{margin:2rem 0 0}.jt-mahoz ol{list-style:none;margin:0;padding:0}'
		. '.jt-mahoz ol li{display:grid;grid-template-columns:4.5rem 1fr;column-gap:.5rem;row-gap:2px;margin:0 0 .6rem}'
		. '.jt-mahoz__name{grid-row:1/3;align-self:center;font-weight:700;font-size:.9375rem}'
		. '.jt-mahoz__track{display:flex;align-items:center;gap:.35rem;min-height:14px}'
		. '.jt-mahoz__fill{display:block;height:12px;border-start-end-radius:4px;border-end-end-radius:4px}'
		. '.jt-mahoz__fill--g{background:#2F64A3}.jt-mahoz__fill--l{background:#7B8794}'
		. '.jt-mahoz__val{font-size:.8125rem;font-variant-numeric:tabular-nums;white-space:nowrap}'
		. '.jt-mahoz__key{display:flex;flex-wrap:wrap;gap:.25rem 1rem;list-style:none;margin:.5rem 0 0;padding:0;font-size:.875rem}'
		. '.jt-mahoz__key li{display:flex;align-items:center;gap:.35rem}.jt-mahoz__key i{display:inline-block;width:14px;height:10px;border-radius:2px}'
		. '.jt-mahoz th,.jt-mahoz td{padding:.4rem .3rem}.jt-mahoz thead th{font-size:.8125rem}.jt-mahoz td{font-variant-numeric:tabular-nums;white-space:nowrap}.jt-mahoz td.jt-mahoz__note{white-space:normal;color:#4E5D6C;font-size:.875rem}';

	$h  = '<div class="jt-mahoz"><style>' . $css . '</style>';
	$h .= '<h3 id="orchei-din-mul-gerushin">עורכי דין מול גירושין: כמה זוגות מתגרשים לכל אלף עורכי דין בכל מחוז</h3>';
	$h .= '<p>לכל מחוז שני פסים. הפס הכחול הוא החלק של המחוז מכל הזוגות שהתגרשו ב-2025, והפס האפור הוא החלק שלו מכל עורכי הדין הרשומים בלשכה. כשהפס הכחול ארוך מהאפור, מתגרשים במחוז יותר זוגות ביחס למספר עורכי הדין הרשומים בו.</p>';
	$h .= '<figure><ol aria-label="חלק המחוז מהגירושין ומעורכי הדין">' . $bars . '</ol>';
	$h .= '<ul class="jt-mahoz__key" aria-label="מקרא"><li><i style="background:#2F64A3"></i>חלק מהזוגות שהתגרשו, 2025</li><li><i style="background:#7B8794"></i>חלק מעורכי הדין הרשומים, אוגוסט 2019</li></ul>';
	$h .= '<figcaption>מקורות: עורכי הדין לפי <a href="https://library.mevaker.gov.il/sites/DigitalLibrary/Documents/2020/70b/2020-70b-402-Lishka.pdf">דוח מבקר המדינה 70ב, הפרק על לשכת עורכי הדין</a>, תרשים 2, לפי נתוני הלשכה מאוגוסט 2019; הגירושין לפי מאגר 863 של הנהלת בתי הדין הרבניים. נבדק 12.12.2026.</figcaption></figure>';
	$h .= '<div class="jt-nafot__wrap"><table><caption>זוגות שהתגרשו ועורכי דין רשומים, לפי מחוז</caption><thead><tr><th scope="col">מחוז</th><th scope="col">זוגות לכל 1,000 עורכי דין</th><th scope="col">זוגות שהתגרשו, 2025</th><th scope="col">מכלל הגירושין</th><th scope="col">עורכי דין רשומים, 2019</th><th scope="col">מכלל עורכי הדין</th></tr></thead><tbody>' . $trs . '</tbody>';
	$h .= '<tfoot><tr><th scope="row">סך הכול</th><td>' . esc_html( justice_divorce_nafot_n( $all ) ) . '</td><td>' . esc_html( justice_divorce_nafot_n( $total ) ) . '</td><td>100%</td><td>' . esc_html( justice_divorce_nafot_n( $lt ) ) . '</td><td>100%</td></tr></tfoot></table></div>';
	$h .= '<p>במחוז ' . esc_html( $hi ) . ' התגרשו ב-2025 כ-' . esc_html( justice_divorce_nafot_n( $ratio[ $hi ] ) ) . ' זוגות לכל 1,000 עורכי דין רשומים, ובמחוז ' . esc_html( $lo ) . ' כ-' . esc_html( justice_divorce_nafot_n( $ratio[ $lo ] ) ) . ' בלבד. בארץ כולה היחס הוא כ-' . esc_html( justice_divorce_nafot_n( $all ) ) . ' זוגות לכל 1,000 עורכי דין.</p>';
	$h .= '<p>הספירה כוללת את כל עורכי הדין הרשומים במחוז בכל התחומים, ולא רק מי שעובד כעו"ד לגירושין; על מספר עורכי הדין לענייני משפחה בכל מחוז לא מצאנו נתון רשמי. עורך דין נספר במחוז שבו הוא רשום בלשכה ולא לפי מקום המגורים של לקוחותיו, וזוג רשאי לבחור עורך דין ממחוז אחר. הגירושין הם של זוגות יהודים שהתגרשו בבתי הדין הרבניים, ונתוני עורכי הדין הם מאוגוסט 2019, שש שנים לפני נתוני הגירושין, ולכן היחס הוא בקירוב. מחוזות הלשכה בנויים לפי מחוזות בתי המשפט והנפות לפי חלוקת הלמ"ס, כך שהגבולות קרובים אבל אינם זהים, ובנתוני הלשכה אין מחוז נפרד ליהודה ושומרון.</p>';
	$h .= '<h4>תיקי גירושין מול זוגות שהתגרשו</h4>';
	$h .= '<p>ב-2025 נפתחו בבתי הדין הרבניים ' . esc_html( justice_divorce_nafot_n( $files['גירושין'] ) ) . ' תיקי גירושין, ' . esc_html( justice_divorce_nafot_n( $files['בקשה משותפת לגירושין'] ) ) . ' בקשות משותפות לגירושין ו-' . esc_html( justice_divorce_nafot_n( $files['אישור הסכם גירושין'] ) ) . ' בקשות לאישור הסכם גירושין, ובאותה שנה התגרשו בהם ' . esc_html( justice_divorce_nafot_n( $total ) ) . ' זוגות. אי אפשר לחסר את המספרים זה מזה, כי לאותו זוג יכולים להיפתח כמה תיקים, ותיק שנפתח בשנה אחת יכול להסתיים בגט בשנה אחרת או בשלום בית. לפי בית דין אזורי לא מצאנו פרסום פתוח של התיקים שנפתחו. המקור: <a href="https://data.gov.il/dataset/865">מאגר 865 של הנהלת בתי הדין הרבניים</a>, עודכן 22.2.2026, נבדק 12.12.2026.</p>';
	$h .= '<h4>מהו אחוז הגירושין בישראל?</h4>';
	$h .= '<p>לשנת 2026 לא מצאנו נתון רשמי. הנתון הרשמי האחרון הוא לשנת 2024: לפי הלמ"ס התגרשו 8.8 מכל 1,000 נשואים ונשואות בני 15 ומעלה, כלומר פחות מאחוז אחד מהנשואים בשנה אחת (<a href="https://www.cbs.gov.il/he/publications/LochutTlushim/2025/divorce_all.pdf">הלמ"ס, גירושין: נתונים נבחרים לפי דת</a>, פורסם 15.9.2026, נבדק 12.12.2026).</p>';
	$h .= '</div>';
	return $h;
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
		$trs .= '<tr><th scope="row">' . esc_html( $name ) . '</th><td>' . esc_html( justice_divorce_nafot_n( $r['sum'] ) ) . '</td><td class="jt-nafot__pc">' . esc_html( justice_divorce_pct( $r['sum'], justice_divorce_nafot_total() ) ) . '</td><td class="jt-nafot__towns">' . esc_html( implode( ', ', $towns ) ) . '</td></tr>';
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
		. '.jt-nafot__pc{font-variant-numeric:tabular-nums;white-space:nowrap}.jt-nafot__towns{color:#4E5D6C;font-size:.875rem}.jt-nafot tfoot th,.jt-nafot tfoot td{font-weight:700;border-bottom:0}';

	$total = justice_divorce_nafot_total();
	$un    = justice_divorce_nafot_unassigned();

	$h  = '<section class="jt-nafot" aria-labelledby="gerushin-lefi-ezor"><style>' . $css . '</style>';
	$h .= '<h3 id="gerushin-lefi-ezor">גירושין לפי אזור: כמה זוגות התגרשו בכל נפה ב-2025</h3>';
	$h .= '<p>המפה מציגה כמה זוגות יהודים התגרשו בבית הדין הרבני ב-2025, לפי הנפה של מקום המגורים האחרון של בני הזוג. כל משבצת היא נפה אחת, מצפון לדרום, וגוון כהה יותר מסמן יותר זוגות. אלה מספרים מוחלטים ולא שיעור, ולכן נפה גדולה וצפופה תיראה כהה יותר גם בלי שיעור גירושין גבוה יותר.</p>';
	$h .= '<figure><svg viewBox="0 0 ' . $vw . ' ' . $vh . '" role="img" aria-labelledby="jt-nafot-title jt-nafot-desc" xmlns="http://www.w3.org/2000/svg"><title id="jt-nafot-title">זוגות שהתגרשו בבית הדין הרבני ב-2025, לפי נפה</title><desc id="jt-nafot-desc">משבצת לכל נפה, מסודרת בערך לפי מקומה בארץ. הנתונים המלאים בטבלה שמתחת למפה.</desc>' . $tiles . '</svg>';
	$h .= '<ul class="jt-nafot__legend" aria-label="מקרא: זוגות שהתגרשו">' . $legend . '</ul>';
	$h .= '<figcaption>מקור: הנהלת בתי הדין הרבניים, <a href="https://data.gov.il/dataset/863">מאגר 863 ב-data.gov.il</a>, עודכן 17.2.2026, נבדק 12.12.2026. השיוך לנפה לפי רשימת היישובים של רשות האוכלוסין וההגירה.</figcaption></figure>';
	$h .= '<div class="jt-nafot__wrap"><table><caption>זוגות שהתגרשו בבית הדין הרבני ב-2025, לפי נפה</caption><thead><tr><th scope="col">נפה</th><th scope="col">זוגות</th><th scope="col">אחוז מכלל הארץ</th><th scope="col">הערים והיישובים שנספרו</th></tr></thead><tbody>' . $trs . '</tbody>';
	$h .= '<tfoot><tr><th scope="row">לא שויכו לנפה</th><td>' . esc_html( justice_divorce_nafot_n( $un ) ) . '</td><td class="jt-nafot__pc">' . esc_html( justice_divorce_pct( $un, $total ) ) . '</td><td class="jt-nafot__towns">יישובים קטנים שבתי הדין לא פירטו בנפרד, ואפרתה</td></tr><tr><th scope="row">סך הכול בארץ</th><td>' . esc_html( justice_divorce_nafot_n( $total ) ) . '</td><td class="jt-nafot__pc">100%</td><td></td></tr></tfoot></table></div>';
	$h .= '<p>מתוך ' . esc_html( justice_divorce_nafot_n( $total ) ) . ' הזוגות, ' . esc_html( justice_divorce_nafot_n( $un ) ) . ' לא שויכו לנפה, רובם מיישובים קטנים שבתי הדין הרבניים לא פירטו בנפרד. גירושין של זוגות שאינם יהודים אינם נספרים כאן, ולכן בנפות עם רוב ערבי, כמו נצרת ועכו, המספר מציג רק חלק מהתמונה.</p>';
	$h .= justice_divorce_districts_html( $rows );
	$h .= '</section>';
	return $h;
}

if ( function_exists( 'add_shortcode' ) ) {
	add_shortcode( 'justice_divorce_nafot', 'justice_divorce_nafot_shortcode' );
}
