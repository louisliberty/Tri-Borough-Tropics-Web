<?php
/**
 * Every editable text and picture on the site, with its default.
 * Anything in [square brackets] is a fact the owner still has to supply.
 */

defined( 'ABSPATH' ) || exit;

function tbt_text_schema() {
	return array(
		'grower' => array( 'Grower & contact', array(
			'grower_name'   => array( 'Grower’s name', '[Grower’s name]', 'text' ),
			'grower_role'   => array( 'Role', 'Founder & head grower', 'text' ),
			'years_ago'     => array( 'When it started, e.g. “in 2019” or “five years ago”', '[X years ago]', 'text' ),
			'contact_email' => array( 'Public email address', '[email address]', 'text' ),
			'instagram_url' => array( 'Instagram link', 'https://www.instagram.com/tri_borough_tropics_nyc/', 'url' ),
			'instagram_at'  => array( 'Instagram handle', '@tri_borough_tropics_nyc', 'text' ),
		) ),
		'gear' => array( 'Gear we use', array(
			'ac_list'  => array( 'AC Infinity: what we use (one per line)', "[Grow tent, size]\n[Inline fan + carbon filter kit]\n[LED grow light]\n[Controller]", 'textarea' ),
			'bas_list' => array( 'BuildASoil: what we use (one per line)', "[Living soil base mix]\n[Amendment / top-dress]\n[Cover crop seed]\n[Worm castings]", 'textarea' ),
		) ),
		'grove' => array( 'Grove Bags block', array(
			'grove_kicker'  => array( 'Small label', 'How we store it', 'text' ),
			'grove_heading' => array( 'Heading', 'Cured and stored in TerpLoc, by Grove Bags.', 'text' ),
			'grove_text'    => array( 'Text', 'After the slow dry, everything we grow is cured and stored in TerpLoc bags made by Grove Bags.', 'textarea' ),
		) ),
		'signup' => array( 'Newsletter signup', array(
			'form_action' => array( 'Form address (URL) from your email provider. Empty = “Signup opens soon”.', '', 'url' ),
			'form_field'  => array( 'Name of the provider’s email field', 'email_address', 'text' ),
		) ),
	);
}

/**
 * Picture slots: label, default file, alt text, crop focus, source note, level.
 * Level: 'ok' = likely the grower's own, confirm. 'license' = needs a license or
 * permission. 'stop' = resolve before launch. 'empty' = no picture supplied yet.
 */
function tbt_image_schema() {
	return array(
		'portrait'   => array( 'Grower portrait', '', 'Portrait of the grower', '50% 30%', 'Empty. Add a portrait (square works best).', 'empty' ),
		'logo_ac'    => array( 'AC Infinity logo', '', 'AC Infinity', '', 'Empty. Use the logo file from their affiliate media kit and follow their logo rules.', 'empty' ),
		'logo_bas'   => array( 'BuildASoil logo', '', 'BuildASoil', '', 'Empty. Use the logo file from their affiliate media kit and follow their logo rules.', 'empty' ),
		'hero'       => array( 'Top photo', 'hero', 'Close-up of a frosty, living-soil-grown plant in flower', '50% 30%', 'Looks like the grower’s own photo. Confirm.', 'ok' ),
		'growroom'   => array( 'Grow room', 'growroom', 'Fabric pots of living soil mulched with straw under hooded grow lights', '50% 60%', 'Looks like a stock photo, and the plant count does not fit a New York home grow. Replace it with a real photo of this grow.', 'stop' ),
		'soil'       => array( 'Living soil', 'soil-hand', 'A hand holding a scoop of dark living soil mixed with perlite', '50% 50%', 'Looks like a stock or supplier photo. Needs a license or a replacement.', 'license' ),
		'cure'       => array( 'Open storage bag', 'open-bag', 'Cured flower inside an open storage bag', '50% 42%', 'Looks like a stock photo. Needs a license or a replacement.', 'license' ),
		'bud'        => array( 'Bud held up close', 'bud-close', 'A dried bud held in wooden tongs', '62% 45%', 'Looks like a stock photo. Needs a license or a replacement.', 'license' ),
		'ac_photo'   => array( 'AC Infinity product photo', 'ac-tent', 'An AC Infinity grow tent with inline fan, carbon filter, LED light, clip fan and controller', '62% 38%', 'AC Infinity’s marketing image. Confirm the affiliate program allows it.', 'license' ),
		'bas_photo'  => array( 'BuildASoil product photo', 'bas-bag', 'A bag of BuildASoil 3.0 Recipe living soil', '50% 50%', 'BuildASoil’s product image. Confirm the affiliate program allows it.', 'license' ),
		'soil_mix'   => array( 'Guide: Living soil 101', 'soil-mix', 'Mixing a living-soil bed with worm castings and amendments', '50% 50%', 'Looks AI-generated or stock, and shows a greenhouse, not a city grow. Confirm the source or replace it.', 'license' ),
		'watering'   => array( 'Guide: Water only', 'watering', 'Watering a young plant in a mulched living-soil pot', '50% 45%', 'Looks AI-generated or stock. Confirm the source or replace it.', 'license' ),
		'grove'      => array( 'Grove Bags photo', 'grove-bags', 'Two black Grove Bags TerpLoc pouches with a window showing cured flower', '50% 50%', 'Grove Bags’ generic product image. Get their permission, or use a photo of your own bags.', 'license' ),
		'run_1'      => array( 'Follow the run 1', 'chemfire', 'Chem Fire bud, grown in living soil', '50% 40%', 'Looks like the grower’s own photo. Confirm.', 'ok' ),
		'run_2'      => array( 'Follow the run 2', 'purple', 'A purple phenotype in late flower', '50% 30%', 'Looks like the grower’s own photo. Confirm.', 'ok' ),
		'run_3'      => array( 'Follow the run 3', 'seedling', 'A young seedling rising from dark soil', '50% 50%', 'Looks like a stock photo. Needs a license or a replacement.', 'license' ),
		'run_4'      => array( 'Follow the run 4', 'jars', 'Tri Borough Tropics jars and packaging', '50% 50%', 'Packaged jars can read as products for sale, beside “Nothing for sale”. Swap it for a grow photo.', 'stop' ),
	);
}

/** The two affiliate partners. Links and codes are fixed here on purpose. */
function tbt_partners() {
	return array(
		'ac'  => array(
			'name'  => 'AC Infinity',
			'off'   => '15%',
			'code'  => 'URBANGARDEN',
			'url'   => 'https://acinfinity.com/?ref=lgvz-j4xfeoy',
			'text'  => 'The tents, fans and lights that keep our room dialed in. Quiet, smart and built to run 24/7.',
			'logo'  => 'logo_ac',
			'photo' => 'ac_photo',
			'list'  => 'ac_list',
		),
		'bas' => array(
			'name'  => 'BuildASoil',
			'off'   => '5%',
			'code'  => 'URBANGARDEN',
			'url'   => 'https://buildasoil.com/?ref=bthbplpu',
			'text'  => 'Where our living soil starts. Base mixes, amendments and cover crop seed for a bed you can reuse for years.',
			'logo'  => 'logo_bas',
			'photo' => 'bas_photo',
			'list'  => 'bas_list',
		),
	);
}
