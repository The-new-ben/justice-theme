<?php
/**
 * HAD-953: the divorce-by-sub-district block adds up to the source, uses one navy hue, names no lawyer count it
 * cannot source, and stays light.
 *
 * Run: php tests/test-divorce-district-map.php
 */
declare(strict_types=1);

define( 'ABSPATH', __DIR__ . '/' );
function esc_html( $t ) { return htmlspecialchars( (string) $t, ENT_QUOTES, 'UTF-8' ); }
require_once dirname( __DIR__ ) . '/inc/divorce-district-map.php';

$failures = 0;
function check( bool $ok, string $what ): void {
	global $failures;
	if ( ! $ok ) {
		$failures++;
		fwrite( STDERR, "FAIL: {$what}\n" );
	}
}

$sum = 0;
$seen = array();
foreach ( justice_divorce_nafot_data() as $d ) {
	$sum += array_sum( $d[3] );
	$seen[] = $d[1] . ':' . $d[2];
}
check( $sum + justice_divorce_nafot_unassigned() === justice_divorce_nafot_total(), 'tiles plus unassigned equal the 2025 total (11,093)' );
check( 11093 === justice_divorce_nafot_total(), 'the 2025 total is the dataset sum' );
check( count( $seen ) === count( array_unique( $seen ) ), 'no two tiles share a grid cell' );

$h = justice_divorce_nafot_shortcode();
check( 1 === substr_count( $h, '<svg' ), 'one inline map' );
check( substr_count( $h, '<title' ) === count( justice_divorce_nafot_data() ) + 1, 'every tile has its own title' );
check( false !== strpos( $h, '<table>' ) && false !== strpos( $h, '<caption>' ), 'a server-printed table with a caption' );
check( 4 === substr_count( $h, '<a ' ), 'four source links: datasets 863 and 865, the Comptroller report, the CBS table' );
$rows = array();
foreach ( justice_divorce_nafot_data() as $d ) {
	$rows[] = array( 'name' => $d[0], 'sum' => array_sum( $d[3] ) );
}
$ds = justice_divorce_district_sums( $rows );
check( array_sum( $ds ) + justice_divorce_nafot_unassigned() === 11093, 'districts plus Judea and Samaria plus unassigned equal 11,093' );
check( count( justice_divorce_nafa_district() ) === count( justice_divorce_nafot_data() ), 'every sub-district has a district' );
check( 68442 === array_sum( justice_divorce_lawyers_2019() ), 'the six Bar districts add up to 68,442 (chart 2)' );
check( 1643 === $ds['דרום'] && 939 === $ds['ירושלים'] && 3142 === $ds['מרכז'], 'district sums as hand-checked' );
check( false !== strpos( $h, 'זוגות לכל 1,000 עורכי דין' ) && false !== strpos( $h, '404' ), 'the ratio column is printed (South about 404)' );
check( false !== strpos( $h, 'אוגוסט 2019' ), 'the lawyers year is stated openly' );
check( false === strpos( $h, '47.3' ), 'no unsourced divorce percentage' );
check( false !== strpos( $h, 'לא מצאנו נתון רשמי' ), 'the missing lawyer count says so' );
check( false === strpos( $h, 'אין נתון' ), 'never "אין נתון"' );
check( false === strpos( $h, '—' ) && false === strpos( $h, '–' ), 'no long dash' );
check( strlen( $h ) < 40000, 'under the 40 KB budget (' . strlen( $h ) . ' bytes)' );
foreach ( array( '#C9A', '#B8860B', '#D4AF37', 'gradient', 'cream', '#F5F0E6' ) as $bad ) {
	check( false === stripos( $h, $bad ), "no default-AI palette ({$bad})" );
}
check( false !== strpos( $h, '11,093' ), 'the national total is printed' );

if ( $failures ) {
	fwrite( STDERR, "{$failures} failure(s)\n" );
	exit( 1 );
}
echo "divorce district map: ok (" . strlen( $h ) . " bytes)\n";
