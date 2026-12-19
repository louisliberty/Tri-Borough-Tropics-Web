<?php
/**
 * Starter guides and pages. Created only when the owner presses the button in
 * Appearance > Launch checklist.
 */

defined( 'ABSPATH' ) || exit;

function tbt_guide_defaults() {
	return array(
		'guide_soil'  => array( 'title' => 'Living soil 101', 'text' => 'Build a no-till bed you can reuse run after run.', 'slot' => 'soil_mix' ),
		'guide_water' => array( 'title' => 'Water only, really?', 'text' => 'How we feed the soil instead of the plant.', 'slot' => 'watering' ),
		'guide_cure'  => array( 'title' => 'Dry, cure, store', 'text' => 'Our slow-cure routine and why we store in TerpLoc bags.', 'slot' => 'cure' ),
		'guide_ny'    => array( 'title' => 'Growing at home in NY', 'text' => 'What the law allows: plant limits, safety and the rules for adults 21+.', 'slot' => 'bud' ),
	);
}

/** Turn a light outline into block markup: "## " heading, "- " list item, anything else a paragraph. */
function tbt_blocks( $text ) {
	$out  = '';
	$list = array();
	$end  = function () use ( &$out, &$list ) {
		if ( $list ) {
			$out .= "<!-- wp:list -->\n<ul class=\"wp-block-list\">";
			foreach ( $list as $li ) {
				$out .= "<!-- wp:list-item -->\n<li>$li</li>\n<!-- /wp:list-item -->";
			}
			$out .= "</ul>\n<!-- /wp:list -->\n\n";
			$list = array();
		}
	};
	foreach ( array_filter( array_map( 'trim', explode( "\n", $text ) ) ) as $line ) {
		if ( 0 === strpos( $line, '- ' ) ) {
			$list[] = substr( $line, 2 );
			continue;
		}
		$end();
		if ( 0 === strpos( $line, '## ' ) ) {
			$out .= "<!-- wp:heading -->\n<h2 class=\"wp-block-heading\">" . substr( $line, 3 ) . "</h2>\n<!-- /wp:heading -->\n\n";
		} else {
			$out .= "<!-- wp:paragraph -->\n<p>$line</p>\n<!-- /wp:paragraph -->\n\n";
		}
	}
	$end();
	return trim( $out );
}

function tbt_starter_bodies() {
	return array(
		'guide_soil' => '
Living soil is a bed you keep, not a bag you toss. This guide covers how we build ours and what we do between runs.
## What goes in our mix
[Base mix and brand, container size, and how much of each ingredient you use.]
## Building the bed
- [Step 1: what you lay down first]
- [Step 2: mixing and wetting]
- [Step 3: how long you let it rest before planting]
## Cover crop and mulch
[What you sow, when, and what you mulch with.]
## Between runs
[What you do with roots, what you top-dress with, and how long you wait.]
## What we would do differently
[One or two mistakes worth saving someone else from.]',
		'guide_water' => '
“Water only” sounds too simple. The idea is to feed the soil ahead of time, so plain water is enough during the run.
## Why we went water only
[Your reason, in your words.]
## Our water
[Where it comes from, whether you filter it, and whether you check pH.]
## How much, how often
[Your routine by container size and stage, and how you tell it is time.]
## When plain water is not enough
[The signs you look for and what you top-dress with.]',
		'guide_cure' => '
The slow part is the part most people rush. Here is our routine from harvest to storage.
## Dry
[Temperature, humidity, how you hang, and how many days it usually takes.]
## Trim
[Wet or dry, and why.]
## Cure
[What you cure in, how you check humidity, and how long.]
## Store
We store in TerpLoc bags from Grove Bags. [Why you chose them and how you use them.]
Keep it locked up, away from anyone under 21 and away from pets.',
		'guide_ny' => '
Adults 21 and over can grow cannabis at home in New York. These are the main rules, from the state Office of Cannabis Management (OCM). This is general information, not legal advice. Last checked December 18, 2026.
## How many plants
- Per person: up to 3 mature and 3 immature plants at one time.
- Per home: no more than 6 mature and 6 immature plants, 12 in total, however many adults live there.
A mature plant is one with buds you can see. An immature plant has none.
## How much you can keep
- At home: up to 5 pounds of trimmed cannabis, or the equivalent in concentrates.
- On you: up to 3 ounces of cannabis and 24 grams of concentrates, within the state.
## Keep it out of sight and locked down
- Take steps to keep plants out of public view.
- Limit access, and guard against theft.
- Store trimmed, dried cannabis out of sight and out of reach of children and pets.
## Mind the smell
You are expected to take reasonable steps so odor does not become a nuisance to neighbors. Indoors, OCM suggests a carbon filter.
## Grow safely
- Have an electrician look at an indoor setup.
- Keep the area clean and ventilated, and control moisture and mold.
- Do not use flammable materials to make extracts.
## If you rent
Check your lease first. OCM’s home-grow overview says a landlord can only refuse or penalize a tenant over growing if they would risk losing federal benefits, while its page for landlords says they can ban growing. Ask OCM or a tenant lawyer if this affects you.
## You can’t sell it
Selling, trading or bartering homegrown cannabis is illegal. That is why nothing on this site is for sale.
## Read the source
<a href="https://cannabis.ny.gov/system/files/documents/2024/07/homecultivationoverview.pdf">OCM home cultivation overview (PDF)</a>
<a href="https://cannabis.ny.gov/landlords">OCM information for landlords</a>',
		'story' => '
[Grower’s name] started Tri Borough Tropics [X years ago] with one tent and a bag of living soil.
## How it started
[What got you growing, and where in Queens or the city you began.]
## Why living soil
[What you tried before, and what changed.]
## The room today
[Tent size, lights and how many plants you run. New York allows up to 12 per household.]
## What you will find here
Grow guides, the gear we use, and what is working in the room. State compliant. Nothing for sale.',
		'disclosure' => '
Some links on this site are affiliate links. If you buy through one, we may earn a commission, at no extra cost to you.
## Our affiliate partners
- <a href="https://acinfinity.com/?ref=lgvz-j4xfeoy" target="_blank" rel="sponsored noopener">AC Infinity</a>: 15% off with code URBANGARDEN
- <a href="https://buildasoil.com/?ref=bthbplpu" target="_blank" rel="sponsored noopener">BuildASoil</a>: 5% off with code URBANGARDEN
You buy from them, not from us. Their prices, shipping and returns are theirs.
## What we don’t do
We don’t sell anything on this site, and we don’t take orders. Homegrown cannabis can’t be sold in New York.',
	);
}

function tbt_create_starter_content() {
	$ids    = (array) get_option( 'tbt_starter_ids', array() );
	$bodies = tbt_starter_bodies();
	$make   = function ( $key, $args ) use ( &$ids, $bodies ) {
		if ( ! empty( $ids[ $key ] ) ) {
			return;
		}
		$id = wp_insert_post( wp_slash( $args + array( 'post_content' => isset( $bodies[ $key ] ) ? tbt_blocks( $bodies[ $key ] ) : '' ) ) );
		if ( $id && ! is_wp_error( $id ) ) {
			$ids[ $key ] = $id;
		}
	};

	// Newest first on the Guides page, in the order of the homepage cards.
	$age = 0;
	foreach ( tbt_guide_defaults() as $key => $guide ) {
		$make( $key, array( 'post_type' => 'post', 'post_status' => 'draft', 'post_title' => $guide['title'], 'post_excerpt' => $guide['text'], 'post_date' => wp_date( 'Y-m-d H:i:s', time() - 60 * ++$age ) ) );
	}
	$make( 'story', array( 'post_type' => 'page', 'post_status' => 'draft', 'post_title' => 'Our story' ) );
	$make( 'disclosure', array( 'post_type' => 'page', 'post_status' => 'publish', 'post_title' => 'Affiliate disclosure' ) );

	// Only set up the front page and Guides page on a site that has not chosen its own.
	if ( 'page' !== get_option( 'show_on_front' ) ) {
		$make( 'home', array( 'post_type' => 'page', 'post_status' => 'publish', 'post_title' => 'Home' ) );
		$make( 'guides', array( 'post_type' => 'page', 'post_status' => 'publish', 'post_title' => 'Grow guides' ) );
		if ( ! empty( $ids['home'] ) && ! empty( $ids['guides'] ) ) {
			update_option( 'page_on_front', $ids['home'] );
			update_option( 'page_for_posts', $ids['guides'] );
			update_option( 'show_on_front', 'page' );
		}
	}
	update_option( 'tbt_starter_ids', $ids );
}
