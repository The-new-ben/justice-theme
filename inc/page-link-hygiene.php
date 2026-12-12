<?php
/**
 * Page link hygiene (HAD-953, Ben 12.12.2026), for one page at a time.
 *
 * Ben on /divorce-lawyer/: "the same address linked again and again is not good, also to Nevo, and above all never link
 * competitors; only Adv. Maya Rotenberg. One link per address at most." The page prints twelve tools, and every tool
 * printed its own source list, footer line and next-step links, so the same law, the same lawyer search and the same
 * profile were linked up to 37 times, and the price list printed 27 other offices by name and domain.
 *
 * Scope: ONLY a page whose practice-landing config carries 'link_hygiene' => true (today: divorce-lawyer). Every other
 * page renders exactly as before; justice_theme_lean_page_on() is false there.
 *
 * What it does on that page, in the server HTML and again in the browser after a tool re-renders:
 *  - an address is linked once (the first place it appears); repeats keep their text without the link;
 *  - nevo.co.il once on the whole page; any other private site once per site;
 *  - official sites (gov.il, the courts, the Knesset, CBS, NII, data.gov.il, Bank of Israel) once per document, and a
 *    downloaded document (a ruling file, a spreadsheet, a PDF) stays as a text citation;
 *  - other offices, portals and indexes: no link, and the price list names them by kind only ("פרסום של משרד עורכי
 *    דין, נבדק 31.10.2026"); the full source list stays in the registry in the repo;
 *  - the tools' own source lists point to the one sources chapter at the end of the page, which prints each source once;
 *  - the share-link notice and the tool footer line print once.
 *
 * @package JusticeTheme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** True only while the one switched-on page renders. */
function justice_theme_lean_page_on(): bool {
	return ! empty( $GLOBALS['justice_theme_lean_page'] );
}

/** Hosts of other offices, portals and indexes that the price list and the duration table quoted (never linked, never named). */
function justice_theme_lean_competitor_hosts(): array {
	static $hosts = null;
	if ( null !== $hosts ) {
		return $hosts;
	}
	$hosts = array( 'psakdin.co.il', 'takdin.co.il', 'portal.takdin.co.il', 'midrag.co.il', 'oferadv.co.il', 'ekulyo-law.co.il' );
	$reg   = function_exists( 'justice_tools_registry' ) ? justice_tools_registry() : array();
	foreach ( justice_theme_lean_market_sources( $reg ) as $s ) {
		$h = justice_theme_lean_host( (string) ( $s['url'] ?? '' ) );
		if ( '' !== $h && ! justice_theme_lean_is_own_or_official( $h ) ) {
			$hosts[] = $h;
		}
	}
	$hosts = array_values( array_unique( $hosts ) );
	return $hosts;
}

function justice_theme_lean_host( string $url ): string {
	$h = strtolower( (string) wp_parse_url( $url, PHP_URL_HOST ) );
	return (string) preg_replace( '/^www\./', '', $h );
}

function justice_theme_lean_is_official( string $host ): bool {
	return (bool) preg_match( '/(^|\.)gov\.il$/', $host ) || in_array( $host, array( 'boi.org.il', 'knesset.gov.il' ), true );
}

function justice_theme_lean_is_own_or_official( string $host ): bool {
	return justice_theme_lean_is_official( $host ) || in_array( $host, array( 'rotenberglaw.co.il', 'jus-tice.co.il', 'jus-tice.com' ), true );
}

/** Every market and duration source of the divorce price list (reg.fl_mechiron), as stored. */
function justice_theme_lean_market_sources( array $reg ): array {
	$out = array();
	$m   = $reg['fl_mechiron'] ?? array();
	foreach ( (array) ( $m['market'] ?? array() ) as $row ) {
		foreach ( (array) ( $row['sources'] ?? array() ) as $s ) {
			$out[] = $s;
		}
	}
	foreach ( (array) ( $m['durations'] ?? array() ) as $row ) {
		foreach ( (array) ( $row['sources'] ?? array() ) as $s ) {
			$out[] = $s;
		}
	}
	return $out;
}

/** The neutral name of a quoted publisher, by kind; never the office's name. */
function justice_theme_lean_source_label( string $url, string $read_on = '' ): string {
	$h = justice_theme_lean_host( $url );
	if ( in_array( $h, array( 'midrag.co.il', 'kamaze.co.il', 'xn--8dbacwhj3a.co.il', 'service.spetz.co.il', 'd.co.il', 'jdn.co.il', 'portal.takdin.co.il' ), true ) ) {
		$label = 'פרסום באתר מחירונים';
	} elseif ( in_array( $h, array( 'eshoshan.co.il', 'expertv.co.il', 'horizon.org.il', 'soulpsy.co.il' ), true ) ) {
		$label = 'פרסום של נותן שירות מקצועי';
	} elseif ( in_array( $h, array( 'muskam.co.il', 'hamegasheret.co.il', 'carmironen-law.co.il' ), true ) ) {
		$label = 'פרסום של משרד גישור';
	} else {
		$label = 'פרסום של משרד עורכי דין';
	}
	if ( preg_match( '/^(\d{4})-(\d{2})-(\d{2})$/', $read_on, $d ) ) {
		$label .= ', נבדק ' . (int) $d[3] . '.' . (int) $d[2] . '.' . $d[1];
	}
	return $label;
}

/** Remove "(a.co.il, b.co.il)" lists of other offices' domains from a sentence. */
function justice_theme_lean_strip_domain_lists( string $text ): string {
	$dom = '(?:[a-z0-9-]+\.)+(?:co\.il|org\.il|com)';
	return (string) preg_replace( '/\s*\(' . $dom . '(?:,\s*' . $dom . ')*\)/u', '', $text );
}

/**
 * The registry the tools hand to the browser on the switched-on page: the price list's other offices lose their name,
 * address and link, so a re-render in the browser cannot print them again. Off the page it returns the input untouched.
 */
function justice_theme_lean_registry( array $reg ): array {
	if ( ! justice_theme_lean_page_on() || empty( $reg['fl_mechiron'] ) ) {
		return $reg;
	}
	$fix = static function ( array $sources ): array {
		foreach ( $sources as $i => $s ) {
			$h = justice_theme_lean_host( (string) ( $s['url'] ?? '' ) );
			// HAD-953 (Ben, 12.12.2026, "no spam"): her own price lists are counted like the rest; each of her addresses is
			// linked once in the page's own text, not in every row of the table.
			if ( '' === $h || ( justice_theme_lean_is_own_or_official( $h ) && 'rotenberglaw.co.il' !== $h ) ) {
				continue;
			}
			$sources[ $i ]['name_he'] = justice_theme_lean_source_label( (string) $s['url'], (string) ( $s['read_on'] ?? '' ) );
			$sources[ $i ]['url']     = '';
			$sources[ $i ]['link']    = false;
			unset( $sources[ $i ]['quote_he'] );
		}
		return $sources;
	};
	$m = $reg['fl_mechiron'];
	foreach ( array( 'market', 'durations' ) as $k ) {
		foreach ( (array) ( $m[ $k ] ?? array() ) as $j => $row ) {
			if ( isset( $row['sources'] ) && is_array( $row['sources'] ) ) {
				$m[ $k ][ $j ]['sources'] = $fix( $row['sources'] );
			}
		}
	}
	foreach ( (array) ( $m['official'] ?? array() ) as $j => $row ) {
		if ( isset( $row['note_he'] ) && is_string( $row['note_he'] ) ) {
			$m['official'][ $j ]['note_he'] = justice_theme_lean_strip_domain_lists( $row['note_he'] );
		}
	}
	$reg['fl_mechiron'] = $m;
	return $reg;
}

/** The link rules, shared by the server pass and the browser pass (printed as JSON for the latter). */
function justice_theme_lean_rules( string $self_path ): array {
	return array(
		'self'        => $self_path,
		'competitors' => justice_theme_lean_competitor_hosts(),
		'onePerSite'  => array( 'nevo.co.il' ),
	);
}

/**
 * Decide one link. Returns true to keep it. $state carries what was already linked.
 *
 * @param string $href  The href as printed.
 * @param array  $rules From justice_theme_lean_rules().
 * @param array  $state Seen addresses and sites.
 */
function justice_theme_lean_keep_link( string $href, array $rules, array &$state ): bool {
	$href = html_entity_decode( trim( $href ), ENT_QUOTES, 'UTF-8' );
	if ( '' === $href || '#' === $href[0] || preg_match( '/^(mailto|tel|javascript):/i', $href ) ) {
		return true;
	}
	$host = justice_theme_lean_host( $href );
	if ( '' === $host || 'jus-tice.co.il' === $host ) {
		$path = (string) wp_parse_url( $href, PHP_URL_PATH );
		$q    = (string) wp_parse_url( $href, PHP_URL_QUERY );
		$key  = 'in:' . ( '' === $path ? '/' : $path ) . ( '' !== $q ? '?' . $q : '' );
		if ( ( '' === $path ? '/' : $path ) === $rules['self'] && '' === $q ) {
			return false;
		}
		if ( isset( $state[ $key ] ) ) {
			return false;
		}
		$state[ $key ] = 1;
		return true;
	}
	if ( in_array( $host, $rules['competitors'], true ) ) {
		return false;
	}
	$url = strtok( $href, '#' );
	if ( justice_theme_lean_is_official( $host ) ) {
		// A downloaded document (a ruling file, a spreadsheet, a PDF) stays as a text citation.
		if ( preg_match( '#/BlobFolder/dynamiccollectorresultitem/|/Home/Download|/download/|\.(pdf|docx?|xlsx?|csv|txt)(\?|$)#i', $url ) ) {
			return false;
		}
		if ( isset( $state[ 'url:' . $url ] ) ) {
			return false;
		}
		$state[ 'url:' . $url ] = 1;
		return true;
	}
	if ( 'rotenberglaw.co.il' === $host ) {
		if ( isset( $state[ 'url:' . $url ] ) ) {
			return false;
		}
		$state[ 'url:' . $url ] = 1;
		return true;
	}
	// nevo.co.il and every other private site: one link per site.
	if ( preg_match( '/\.(pdf|docx?|xlsx?|csv)(\?|$)/i', $url ) || isset( $state[ 'site:' . $host ] ) ) {
		return false;
	}
	$state[ 'site:' . $host ] = 1;
	return true;
}

/** A link that is not kept: prose keeps its words; a button or card keeps working by click, without being a link. */
function justice_theme_lean_unlink( string $attrs, string $inner, string $href ): string {
	$is_ui = (bool) preg_match( '/\bclass\s*=|\bdata-act\s*=/i', $attrs );
	if ( ! $is_ui ) {
		return '<span class="jt-ref">' . $inner . '</span>';
	}
	$new   = preg_match( '/\btarget\s*=\s*["\']_blank/i', $attrs ) ? ' data-jt-new="1"' : '';
	$attrs = (string) preg_replace( '/\s(href|target|rel)\s*=\s*("[^"]*"|\'[^\']*\'|[^\s>]+)/i', '', $attrs );
	return '<a' . $attrs . ' data-jt-go="' . esc_attr( html_entity_decode( $href, ENT_QUOTES, 'UTF-8' ) ) . '"' . $new . ' role="link" tabindex="0">' . $inner . '</a>';
}

/** The text replacements for the price list's other offices: "name <span dir=ltr>host</span>", then the bare name. */
function justice_theme_lean_name_map(): array {
	$reg = function_exists( 'justice_tools_registry' ) ? justice_tools_registry() : array();
	$map = array();
	foreach ( justice_theme_lean_market_sources( $reg ) as $s ) {
		$url = (string) ( $s['url'] ?? '' );
		$h   = justice_theme_lean_host( $url );
		$nm  = (string) ( $s['name_he'] ?? '' );
		if ( '' === $h || '' === $nm || justice_theme_lean_is_own_or_official( $h ) ) {
			continue;
		}
		$label = justice_theme_lean_source_label( $url, (string) ( $s['read_on'] ?? '' ) );
		foreach ( array_unique( array( htmlspecialchars( $nm, ENT_QUOTES, 'UTF-8' ), str_replace( '&#039;', '&#39;', htmlspecialchars( $nm, ENT_QUOTES, 'UTF-8' ) ), htmlspecialchars( $nm, ENT_NOQUOTES, 'UTF-8' ), $nm ) ) as $esc ) {
			$map[ $esc . ' <span dir="ltr">' . $h . '</span>' ] = $label;
			$map[ $esc ] = $label;
		}
	}
	uksort(
		$map,
		static function ( $a, $b ) {
			return strlen( $b ) <=> strlen( $a );
		}
	);
	return $map;
}

/** One combined, de-duplicated list of the tools' sources (each law, rule or service once), for the sources chapter. */
function justice_theme_lean_combined_sources( array $items ): string {
	if ( empty( $items ) ) {
		return '';
	}
	return '<p>מקורות המחשבונים והמחוללים בעמוד, כל מקור פעם אחת:</p><ol class="jt-tool-sources-list">' . implode( '', $items ) . '</ol>';
}

/**
 * The server pass over the page's main article HTML. Scripts and styles are left as they are (the tools' data blocks
 * are already lean, see justice_theme_lean_registry()).
 *
 * @param string $html      The article HTML.
 * @param string $self_path The page path, e.g. /divorce-lawyer/.
 */
/**
 * HAD-953 (Ben, 12.12.2026, "link after link"): the price list prints its sources once per group, under the table, not
 * in a column on every row; the three main groups (the two courts' fees and the lawyers' fees) are open tables, not
 * accordions; and the market "אמצע" is named for what it is, the median of the publications' midpoints
 * (machshevon-engine.js, mgMarket).
 *
 * @param string $html Part of the page.
 * @return string
 */
function justice_theme_lean_price_groups( string $html ): string {
	if ( false === strpos( $html, 'jt72-group' ) ) {
		return $html;
	}
	$html = str_replace( '<small>אמצע: ', '<small>חציון הפרסומים: ', $html );
	$flat = array( 'אגרות בית הדין הרבני', 'אגרות בית המשפט לענייני משפחה', 'שכר טרחה של עורכי דין לגירושין ולדיני משפחה' );
	return (string) preg_replace_callback(
		'#<details class="jt72-group"( open)?><summary>(.*?)</summary>(.*?)</details>#s',
		static function ( $g ) use ( $flat ) {
			$body  = $g[3];
			$names = array();
			$dates = array();
			$count = 0;
			if ( preg_match_all( '#<td class="jt72-c-src"[^>]*>(.*?)</td>#s', $body, $cells ) ) {
				foreach ( $cells[1] as $cell ) {
					$text = trim( (string) preg_replace( '/\s+/u', ' ', wp_strip_all_tags( $cell ) ) );
					if ( preg_match( '/^(?:ועוד )?(\d+|אחד) פרסומים?|^פרסום אחד/u', $text, $c ) ) {
						$count += ctype_digit( (string) ( $c[1] ?? '' ) ) ? (int) $c[1] : 1;
						continue;
					}
					$name = trim( (string) preg_replace( '/,.*$/u', '', $text ) );
					if ( '' !== $name ) {
						$names[ $name ] = 1;
					}
				}
			}
			if ( preg_match_all( '#<td class="jt72-c-date"[^>]*>([^<]*)</td>#', $body, $d ) ) {
				foreach ( $d[1] as $one ) {
					if ( '' !== trim( $one ) ) {
						$dates[ trim( $one ) ] = 1;
					}
				}
			}
			// A header goes only with its cells: a table whose source cells are not jt72-c-src (the duration table)
			// keeps its columns as they are.
			if ( false !== strpos( $body, 'jt72-c-src' ) ) {
				$body = (string) preg_replace( '#<th scope="col">(?:המקור|המקורות)</th>#u', '', $body );
				$body = (string) preg_replace( '#<td class="jt72-c-src"[^>]*>.*?</td>#s', '', $body );
			}
			if ( false !== strpos( $body, 'jt72-c-date' ) ) {
				$body = (string) preg_replace( '#<th scope="col">נבדק</th>#u', '', $body );
				$body = (string) preg_replace( '#<td class="jt72-c-date"[^>]*>.*?</td>#s', '', $body );
			}
			$src  = array();
			if ( $names ) {
				$src[] = implode( '; ', array_keys( $names ) );
			}
			if ( $count > 0 ) {
				$src[] = $count . ' פרסומים של משרדים, מגשרים ומחירונים';
			}
			$line = '';
			if ( $src ) {
				$dl   = array_keys( $dates );
				$line = '<p class="jt72-src">המקור: ' . implode( '; ', $src ) . '.' . ( $dl ? ' ' . ( 1 === count( $dl ) ? 'נבדק ' . $dl[0] : 'נבדק ' . implode( ' ו-', $dl ) ) . '.' : '' ) . '</p>';
			}
			$title = trim( wp_strip_all_tags( (string) preg_replace( '#<span class="jt72-kind[^"]*">.*?</span>|<small>.*?</small>#s', '', $g[2] ) ) );
			if ( in_array( $title, $flat, true ) ) {
				return '<div class="jt72-group jt72-group--flat"><p class="jt72-group__title">' . $g[2] . '</p>' . $body . $line . '</div>';
			}
			return '<details class="jt72-group"' . $g[1] . '><summary>' . $g[2] . '</summary>' . $body . $line . '</details>';
		},
		$html
	);
}

/**
 * HAD-953 (Ben, 12.12.2026): no outside link hides in a box the reader has to open (a <details> accordion). Such a link
 * becomes a plain citation; the address keeps its one link where the page's open text or the sources chapter names it.
 * Links to this site and in-page anchors are left alone.
 *
 * @param string $html Part of the page.
 * @return string
 */
function justice_theme_lean_unlink_in_boxes( string $html ): string {
	$tokens = preg_split( '#(<details\b[^>]*>|</details>)#i', $html, -1, PREG_SPLIT_DELIM_CAPTURE );
	if ( ! is_array( $tokens ) ) {
		return $html;
	}
	$depth = 0;
	foreach ( $tokens as $k => $t ) {
		if ( 1 === $k % 2 ) {
			$depth = max( 0, $depth + ( '</' === substr( $t, 0, 2 ) ? -1 : 1 ) );
			continue;
		}
		if ( $depth < 1 || false === stripos( $t, '<a' ) ) {
			continue;
		}
		$tokens[ $k ] = (string) preg_replace_callback(
			'#<a\b([^>]*)>(.*?)</a>#is',
			static function ( $m ) {
				if ( ! preg_match( '/\bhref\s*=\s*("([^"]*)"|\'([^\']*)\')/i', $m[1], $h ) ) {
					return $m[0];
				}
				$href = '' !== ( $h[2] ?? '' ) ? $h[2] : ( $h[3] ?? '' );
				if ( ! preg_match( '#^(https?:)?//#i', $href ) ) {
					return $m[0];
				}
				$host = justice_theme_lean_host( html_entity_decode( $href, ENT_QUOTES, 'UTF-8' ) );
				if ( in_array( $host, array( 'jus-tice.co.il', 'jus-tice.com' ), true ) ) {
					return $m[0];
				}
				return justice_theme_lean_unlink( $m[1], $m[2], $href );
			},
			$t
		);
	}
	return implode( '', $tokens );
}

function justice_theme_link_hygiene( string $html, string $self_path ): string {
	$rules = justice_theme_lean_rules( $self_path );
	$state = array();
	$names = justice_theme_lean_name_map();
	$parts = preg_split( '#(<script\b[^>]*>.*?</script>|<style\b[^>]*>.*?</style>)#is', $html, -1, PREG_SPLIT_DELIM_CAPTURE );
	if ( ! is_array( $parts ) ) {
		return $html;
	}

	// 1. The tools' own source lists: collected once, replaced by a pointer to the sources chapter.
	$collected = array();
	$seen_src  = array();
	foreach ( $parts as $i => $part ) {
		if ( 1 === $i % 2 ) {
			continue;
		}
		$parts[ $i ] = (string) preg_replace_callback(
			'#(<details class="jtool-sources" id="[^"]+"><summary>[^<]*</summary>)<ul>(.*?)</ul>(</details>)#s',
			static function ( $m ) use ( &$collected, &$seen_src ) {
				if ( preg_match_all( '#<li>(.*?)</li>#s', $m[2], $li ) ) {
					foreach ( $li[1] as $item ) {
						$key = trim( wp_strip_all_tags( (string) preg_replace( '#:.*$#s', '', $item ) ) );
						$key = (string) preg_replace( '/\s+/u', ' ', $key );
						if ( '' === $key || isset( $seen_src[ $key ] ) ) {
							continue;
						}
						$seen_src[ $key ] = 1;
						$collected[]      = '<li>' . $item . '</li>';
					}
				}
				// The tool's dated stamp now points to the one sources chapter, so the list is not printed again here.
				return '';
			},
			$part
		);
	}

	foreach ( $parts as $i => $part ) {
		if ( 1 === $i % 2 ) {
			continue;
		}
		// 2. The combined list goes where the page content marks it.
		if ( false !== strpos( $part, '<div class="jt-tool-sources" id="mekorot-klim"></div>' ) ) {
			$part = str_replace( '<div class="jt-tool-sources" id="mekorot-klim"></div>', '<div class="jt-tool-sources" id="mekorot-klim">' . justice_theme_lean_combined_sources( $collected ) . '</div>', $part );
		}
		// 3. Other offices by kind only, and in the price list one line per row for them ("ועוד 4 פרסומים...").
		$part = (string) preg_replace( '#href="\#(jtool-[a-z-]+)-sources"#', 'href="#mekorot"', $part );
		$part = strtr( $part, $names );
		$part = justice_theme_lean_strip_domain_lists( $part );
		$part = (string) preg_replace_callback(
			'#<tr id="jt72-row-[^"]+"><td class="jt72-c-item"[^>]*>([^<]*).*?</tr>#s',
			static function ( $row ) {
				$item = trim( $row[1] );
				return (string) preg_replace_callback(
					'#(<ul class="jt72-srcs">)(.*?)(</ul>)#s',
					static function ( $m ) use ( $item ) {
				$keep = '';
				$n    = 0;
				$date = '';
				if ( preg_match_all( '#<li>(.*?)</li>#s', $m[2], $li ) ) {
					foreach ( $li[1] as $one ) {
						// HAD-953: her own price lists are counted too (the table comes from the tools' snapshot, so this is
						// where her name stops repeating row after row; her addresses are linked once in the page text).
						if ( preg_match( '/^(?:<(?:a|span)\b[^>]*>)?משרד עו(?:&quot;|")ד מאיה רוטנברג/u', $one ) ) {
							$n++;
							continue;
						}
						if ( preg_match( '/^פרסום (?:של|באתר)[^,:]*(?:, נבדק ([0-9.]+))?/u', $one, $d ) ) {
							$n++;
							$date = $d[1] ?? $date;
							continue;
						}
						$keep .= '<li>' . $one . '</li>';
					}
				}
				if ( $n > 0 ) {
					$keep .= '<li>' . ( '' === $keep ? '' : 'ועוד ' ) . ( 1 === $n ? 'פרסום אחד' : $n . ' פרסומים' ) . ( '' !== $date ? ', ' . ( 1 === $n ? 'נבדק ' : 'נבדקו ' ) . $date : '' ) . '</li>';
				}
				return $m[1] . $keep . $m[3];
					},
					$row[0]
				);
			},
			$part
		);
		// HAD-953: a sources box left with one line ("8 פרסומים, נבדקו ...") is printed as that line, not as an accordion.
		$part = (string) preg_replace( '#<details class="jt72-srcbox"><summary>[^<]*</summary><ul class="jt72-srcs"><li>((?:(?!</li>).)*)</li></ul></details>#s', '<span class="jt72-srcn">$1</span>', $part );
		$part = justice_theme_lean_price_groups( $part );
		$part = justice_theme_lean_unlink_in_boxes( $part );
		$parts[ $i ] = $part;
	}

	// 4. Links, in page order (the combined list is now in place, so its links compete in order too).
	foreach ( $parts as $i => $part ) {
		if ( 1 === $i % 2 ) {
			continue;
		}
		$parts[ $i ] = (string) preg_replace_callback(
			'#<a\b([^>]*)>(.*?)</a>#is',
			static function ( $m ) use ( $rules, &$state ) {
				if ( ! preg_match( '/\bhref\s*=\s*("([^"]*)"|\'([^\']*)\')/i', $m[1], $h ) ) {
					return $m[0];
				}
				$href = '' !== ( $h[2] ?? '' ) ? $h[2] : ( $h[3] ?? '' );
				return justice_theme_lean_keep_link( $href, $rules, $state ) ? $m[0] : justice_theme_lean_unlink( $m[1], $m[2], $href );
			},
			$part
		);
	}

	$html = implode( '', $parts );

	// 5. Lines every tool printed: the footer line once; the share-link notice gets its words only when a share link opened.
	$foot  = '<p class="jtool-foot">מידע כללי, לא ייעוץ משפטי. מה שהקלדתם לא נשמר אצלנו. החישוב נבנה על ידי צוות Jus-Tice.</p>';
	$first = strpos( $html, $foot );
	if ( false !== $first ) {
		$html = substr( $html, 0, $first + strlen( $foot ) ) . str_replace( $foot, '', substr( $html, $first + strlen( $foot ) ) );
	}
	$html = str_replace(
		'<p class="jtool-scope" data-jtool-shared hidden style="margin:12px 24px 0 !important">נפתח מקישור שיתוף. התשובות נטענו מהקישור ולא נשמרו אצלנו, והחישוב רץ שוב עם הנתונים העדכניים.</p>',
		'<p class="jtool-scope" data-jtool-shared hidden data-jt-text="נפתח מקישור שיתוף. התשובות נטענו מהקישור ולא נשמרו אצלנו, והחישוב רץ שוב עם הנתונים העדכניים." style="margin:12px 24px 0 !important"></p>',
		$html
	);

	return $html . justice_theme_link_hygiene_script( $rules );
}

/**
 * The browser pass: the same rules after a tool re-renders its result, plus the click for a button that is no longer a
 * link, and the share-link notice's words when the tool shows it. One small inline script, this page only.
 */
function justice_theme_link_hygiene_script( array $rules ): string {
	// The browser never gets the other offices' hosts (their names must not be printed, not even in a script); the
	// tools' browser data no longer carries their addresses, so a re-render cannot link them anyway.
	$rules['competitors'] = array();
	$js = '(function(){var R=' . wp_json_encode( $rules, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP ) . ';'
		. 'var root=document.querySelector("article.practice-landing");if(!root)return;'
		. 'function host(u){try{return new URL(u,location.href).hostname.replace(/^www\\./,"").toLowerCase()}catch(e){return""}}'
		. 'function off(h){return /(^|\\.)gov\\.il$/.test(h)||h==="boi.org.il"}'
		. 'function keep(a,S){var raw=a.getAttribute("href")||"";if(!raw||raw.charAt(0)==="#"||/^(mailto|tel|javascript):/i.test(raw))return true;var u;try{u=new URL(raw,location.href)}catch(e){return true}var h=u.hostname.replace(/^www\\./,"").toLowerCase();if(h!=="jus-tice.co.il"&&h!=="jus-tice.com"&&a.closest&&a.closest("details"))return false;'
		. 'if(h==="jus-tice.co.il"){var k="in:"+u.pathname+u.search;if(u.pathname===R.self&&!u.search)return false;if(S[k])return false;S[k]=1;return true}'
		. 'if(R.competitors.indexOf(h)>-1)return false;var url=u.href.split("#")[0];'
		. 'if(off(h)){if(/\\/BlobFolder\\/dynamiccollectorresultitem\\/|\\/Home\\/Download|\\/download\\/|\\.(pdf|docx?|xlsx?|csv|txt)(\\?|$)/i.test(url))return false;if(S["url:"+url])return false;S["url:"+url]=1;return true}'
		. 'if(h==="rotenberglaw.co.il"){if(S["url:"+url])return false;S["url:"+url]=1;return true}'
		. 'if(/\\.(pdf|docx?|xlsx?|csv)(\\?|$)/i.test(url)||S["site:"+h])return false;S["site:"+h]=1;return true}'
		. 'function unlink(a){var href=a.getAttribute("href");if(a.hasAttribute("class")||a.hasAttribute("data-act")){a.setAttribute("data-jt-go",href);if(a.getAttribute("target")==="_blank")a.setAttribute("data-jt-new","1");a.removeAttribute("href");a.removeAttribute("target");a.removeAttribute("rel");a.setAttribute("role","link");a.setAttribute("tabindex","0")}else{var s=document.createElement("span");s.className="jt-ref";while(a.firstChild)s.appendChild(a.firstChild);a.parentNode.replaceChild(s,a)}}'
		. 'function pass(){var S={};var L=root.querySelectorAll("a[href]");for(var i=0;i<L.length;i++){if(!keep(L[i],S))unlink(L[i])}}'
		. 'var t=0;function later(){clearTimeout(t);t=setTimeout(pass,250)}'
		. 'function go(e){var el=e.target.closest&&e.target.closest("[data-jt-go]");if(!el||!root.contains(el))return;if(e.type==="keydown"&&e.key!=="Enter")return;e.preventDefault();var u=el.getAttribute("data-jt-go");if(el.getAttribute("data-jt-new"))window.open(u,"_blank","noopener");else location.href=u}'
		. 'document.addEventListener("click",go);document.addEventListener("keydown",go);'
		. 'function words(){var N=root.querySelectorAll("[data-jtool-shared][data-jt-text]");for(var i=0;i<N.length;i++){if(!N[i].hidden&&!N[i].textContent)N[i].textContent=N[i].getAttribute("data-jt-text")}}'
		. 'new MutationObserver(function(m){var c=false;for(var i=0;i<m.length;i++){if(m[i].type==="childList")c=true}if(c)later();words()}).observe(root,{childList:true,subtree:true,attributes:true,attributeFilter:["hidden"]});'
		. 'if(document.readyState==="loading")document.addEventListener("DOMContentLoaded",function(){pass();words()});else{pass();words()}})();';
	$css = 'article.practice-landing .jt-ref{text-decoration:none!important;color:inherit!important;border:0!important;background:none!important;cursor:text}'
		. 'article.practice-landing .jt72-src{font-size:.92em;color:#3d4a5c;margin:6px 0 16px}'
		. 'article.practice-landing .jt72-group__title{font-weight:800;margin:18px 0 6px}'
		. 'article.practice-landing .jt72-srcn{font-size:.92em}'
		// HAD-953: on a phone each cell drew its own bottom border, which read as a line under "חציון" and "ועוד מע"מ";
		// the row keeps one line, and a long note wraps instead of running past the edge.
		. '@media (max-width:760px){article.practice-landing .jt72-price td{border-bottom:0!important;max-width:100%;min-width:0}'
		. 'article.practice-landing .jt72-price tr{white-space:normal!important}'
		. 'article.practice-landing .jt72-price td small{white-space:normal!important;overflow-wrap:anywhere}}';
	return '<style id="jt-lean-css">' . $css . '</style><script id="jt-link-hygiene">' . $js . '</script>';
}
