<?php
/**
 * Settings: Courses → Settings.
 */

defined( 'ABSPATH' ) || exit;

function vfc_defaults() {
	return array(
		'live'            => 0,
		'lead_endpoint'   => '',
		'turnstile_site'  => '',
		'turnstile_secret' => '',
		'gate_after'      => 4,
		'gate_enabled'    => 1,
		'wide_lessons'    => 1,
		'hub_coming'      => "Forward Deployed Engineering | AI Engineering | fde | Ship AI systems inside real customer teams, from scoping to production.\nAI for Business Analysts | AI for Business | data | Use AI to clean data, find insights and build reports faster.\nQuantum Machine Learning | Emerging Tech | quantum | Qubits, quantum circuits and where they meet machine learning.\nAI Evals for Everyone | AI Engineering | ml | Test AI outputs for quality, accuracy and safety before users see them.\nPrompt Engineering | Generative AI | genai | Write prompts that get reliable, useful answers from any AI model.\nAI Product Management | Product Management | product | Plan, build and launch AI features people actually use.\nModel Context Protocol (MCP) | AI Engineering | mcp | Connect AI models to your tools and data with the MCP standard.\nAI Automation | AI for Business | ops | Automate repetitive work with AI agents and no-code workflows.",
		'hub_faq'         => "Q: Are these courses really free?\nA: Yes. Every lesson, the final assessment and the certificate are free. There is no card, trial or subscription. You share your name and email once to unlock the full lessons, and that is where your certificate is sent.\n\nQ: Is the certificate free too?\nA: Yes. Pass the final assessment with 70% or more and your certificate arrives by email, with your name, a credential ID and a verification link you can add to LinkedIn. Many platforms make the course free and charge for the certificate; here both are free.\n\nQ: How long does a course take?\nA: Most take about two hours. Lessons are short and self-paced, and your progress is saved in your browser, so you can stop and pick up where you left off.\n\nQ: Do I need any experience?\nA: No. The courses are written for students, working professionals and anyone curious about the topic. If a course needs something first, such as basic Python, its page says so.\n\nQ: Can I verify or share my certificate?\nA: Yes. Every certificate has its own ID and a public page you can open, add to LinkedIn or send to an employer. Anyone can check it on the verify page with that ID.\n\nQ: What if I don't pass the final assessment?\nA: You can try again. Each attempt picks a fresh set of questions, so go back over the lessons you found hard and retake it when you're ready.\n\nQ: Will more courses be added?\nA: Yes. New free courses are added regularly, and the ones marked Coming soon are next. Each one comes with its own certificate.",
		'base_slug'       => 'free-courses',
		'brand'           => 'Varsity',
		'provider'        => 'Varsity by InterviewBit',
		'issuer'          => 'Varsity by InterviewBit',
		'nav_badge'       => 'New',
		'programme_url'   => '',
		'programme_label' => 'Explore Varsity programmes',
		'roles'           => "Student\nWorking professional\nFreelancer / Job seeker\nOther",
		'consent_text'    => 'I agree that Varsity by InterviewBit and Scaler may contact me by email, phone or WhatsApp about their programmes.',
	);
}

/**
 * One-time update of saved settings that still hold an old default (0.12.0):
 * provider "InterviewBit Varsity" and consent texts that did not name Varsity
 * by InterviewBit. Values someone typed themselves are left alone.
 */
add_action( 'init', function () {
	if ( (int) get_option( 'vfc_settings_rev' ) >= 2 ) {
		return;
	}
	$o = get_option( 'vfc_settings' );
	if ( is_array( $o ) ) {
		$d = vfc_defaults();
		if ( isset( $o['provider'] ) && 'InterviewBit Varsity' === $o['provider'] ) {
			$o['provider'] = $d['provider'];
		}
		$old_consent = array(
			'I agree that Scaler may contact me by email, phone or WhatsApp about its programs.',
			'I agree that Scaler and InterviewBit Varsity may contact me by email, phone or WhatsApp about their programs.',
		);
		if ( isset( $o['consent_text'] ) && in_array( $o['consent_text'], $old_consent, true ) ) {
			$o['consent_text'] = $d['consent_text'];
		}
		update_option( 'vfc_settings', $o );
	}
	update_option( 'vfc_settings_rev', 2 );
}, 1 );

function vfc_opt( $key ) {
	$opts = wp_parse_args( get_option( 'vfc_settings', array() ), vfc_defaults() );
	if ( 'consent_text' === $key && 'I agree that Scaler may contact me by email, phone or WhatsApp about its programs.' === $opts[ $key ] ) {
		return vfc_defaults()['consent_text']; // saved before v0.3.3 with the old default
	}
	return isset( $opts[ $key ] ) ? $opts[ $key ] : null;
}

/** True when visitors (not just editors) may see course pages. */
function vfc_is_live() {
	return (bool) vfc_opt( 'live' );
}

add_action( 'admin_init', function () {
	register_setting(
		'vfc_settings',
		'vfc_settings',
		array( 'sanitize_callback' => 'vfc_sanitize_settings' )
	);
} );

function vfc_sanitize_settings( $in ) {
	$d   = vfc_defaults();
	$out = array();
	$out['live']            = empty( $in['live'] ) ? 0 : 1;
	$out['gate_enabled']    = empty( $in['gate_enabled'] ) ? 0 : 1;
	$out['wide_lessons']    = empty( $in['wide_lessons'] ) ? 0 : 1;
	$out['hub_coming']      = sanitize_textarea_field( $in['hub_coming'] ?? $d['hub_coming'] );
	$out['hub_faq']         = sanitize_textarea_field( $in['hub_faq'] ?? $d['hub_faq'] );
	$out['lead_endpoint']   = esc_url_raw( trim( $in['lead_endpoint'] ?? '' ) );
	$out['turnstile_site']  = sanitize_text_field( trim( $in['turnstile_site'] ?? '' ) );
	$out['turnstile_secret'] = sanitize_text_field( trim( $in['turnstile_secret'] ?? '' ) );
	$out['gate_after']      = max( 0, min( 50, absint( $in['gate_after'] ?? $d['gate_after'] ) ) );
	$slug                   = sanitize_title( $in['base_slug'] ?? $d['base_slug'] );
	$out['base_slug']       = $slug ? $slug : $d['base_slug'];
	$out['brand']           = sanitize_text_field( $in['brand'] ?? $d['brand'] );
	$out['provider']        = sanitize_text_field( $in['provider'] ?? $d['provider'] );
	$out['issuer']          = sanitize_text_field( $in['issuer'] ?? $d['issuer'] );
	$out['nav_badge']       = substr( sanitize_text_field( $in['nav_badge'] ?? $d['nav_badge'] ), 0, 12 );
	$out['programme_url']   = esc_url_raw( trim( $in['programme_url'] ?? '' ) );
	$out['programme_label'] = sanitize_text_field( $in['programme_label'] ?? $d['programme_label'] );
	$out['roles']           = sanitize_textarea_field( $in['roles'] ?? $d['roles'] );
	$out['consent_text']    = sanitize_text_field( $in['consent_text'] ?? $d['consent_text'] );

	// Slug change needs new rewrite rules.
	$old = get_option( 'vfc_settings', array() );
	if ( ( $old['base_slug'] ?? $d['base_slug'] ) !== $out['base_slug'] ) {
		update_option( 'vfc_flush_rewrite', 1 );
	}
	return $out;
}

add_action( 'admin_menu', function () {
	add_submenu_page(
		'edit.php?post_type=vfc_course',
		'Free Courses settings',
		'Settings',
		'manage_options',
		'vfc-settings',
		'vfc_render_settings_page'
	);
} );

function vfc_render_settings_page() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}
	$o = wp_parse_args( get_option( 'vfc_settings', array() ), vfc_defaults() );
	$f = function ( $k ) {
		return 'vfc_settings[' . $k . ']';
	};
	?>
	<div class="wrap">
		<h1>Free Courses settings</h1>
		<?php if ( ! vfc_is_live() ) : ?>
			<div class="notice notice-warning"><p><strong>Preview mode.</strong> Course pages are visible only to logged-in editors, return 404 to everyone else, and are noindexed and kept out of sitemaps.</p></div>
		<?php endif; ?>
		<form method="post" action="options.php">
			<?php settings_fields( 'vfc_settings' ); ?>
			<table class="form-table" role="presentation">
				<tr><th scope="row">Go live</th><td><label><input type="checkbox" name="<?php echo esc_attr( $f( 'live' ) ); ?>" value="1" <?php checked( $o['live'], 1 ); ?>> Show courses to everyone and allow indexing</label></td></tr>
				<tr><th scope="row"><label for="vfc-ep">Lead form endpoint</label></th><td><input id="vfc-ep" class="regular-text code" type="url" name="<?php echo esc_attr( $f( 'lead_endpoint' ) ); ?>" value="<?php echo esc_attr( $o['lead_endpoint'] ); ?>" placeholder="https://script.google.com/macros/s/.../exec"><p class="description">Apps Script web app URL that writes leads to the Google Sheet.</p></td></tr>
				<tr><th scope="row"><label for="vfc-ts-site">Captcha (Cloudflare Turnstile)</label></th><td><input id="vfc-ts-site" class="regular-text code" name="<?php echo esc_attr( $f( 'turnstile_site' ) ); ?>" value="<?php echo esc_attr( $o['turnstile_site'] ); ?>" placeholder="Site key"><br><input id="vfc-ts-secret" class="regular-text code" type="password" autocomplete="off" name="<?php echo esc_attr( $f( 'turnstile_secret' ) ); ?>" value="<?php echo esc_attr( $o['turnstile_secret'] ); ?>" placeholder="Secret key" style="margin-top:6px"><p class="description">Free at dash.cloudflare.com → Turnstile → Add widget (domain www.interviewbit.com, mode Managed). Paste both keys to turn the captcha on; leave empty to turn it off. Most learners never see a puzzle.</p></td></tr>
				<tr><th scope="row">Lead gate</th><td><label><input type="checkbox" name="<?php echo esc_attr( $f( 'gate_enabled' ) ); ?>" value="1" <?php checked( $o['gate_enabled'], 1 ); ?>> Ask for the form before the rest of a lesson</label><br><label>Show the first <input type="number" min="0" max="50" style="width:70px" name="<?php echo esc_attr( $f( 'gate_after' ) ); ?>" value="<?php echo esc_attr( $o['gate_after'] ); ?>"> blocks (paragraphs, headings…) before the form</label></td></tr>
				<tr><th scope="row">Search engines</th><td><p class="description">Once live, the free courses page and each course page are indexable. Lesson pages (<code>/&lt;course&gt;/&lt;lesson&gt;/</code>, final assessments included) are always noindex, follow and stay out of the sitemap. Certificate and verify pages are always noindex, nofollow.</p></td></tr>
				<tr><th scope="row">Lesson layout</th><td><label><input type="checkbox" name="<?php echo esc_attr( $f( 'wide_lessons' ) ); ?>" value="1" <?php checked( $o['wide_lessons'], 1 ); ?>> Wide lessons: use the full screen width on large screens (text column up to 800px)</label><p class="description">Untick to go back to the 1240px layout from 0.8.0.</p></td></tr>
				<tr><th scope="row"><label for="vfc-slug">URL base</label></th><td><code><?php echo esc_html( home_url( '/' ) ); ?></code><input id="vfc-slug" type="text" name="<?php echo esc_attr( $f( 'base_slug' ) ); ?>" value="<?php echo esc_attr( $o['base_slug'] ); ?>"><code>/</code></td></tr>
				<tr><th scope="row"><label for="vfc-brand">Brand on certificate card</label></th><td><input id="vfc-brand" type="text" name="<?php echo esc_attr( $f( 'brand' ) ); ?>" value="<?php echo esc_attr( $o['brand'] ); ?>"></td></tr>
				<tr><th scope="row"><label for="vfc-navb">Header menu badge</label></th><td><input id="vfc-navb" type="text" maxlength="12" name="<?php echo esc_attr( $f( 'nav_badge' ) ); ?>" value="<?php echo esc_attr( $o['nav_badge'] ); ?>"><p class="description">Small animated tag next to the header menu item that links to the free courses page, on every blog page (e.g. New, Free). Leave empty to hide it.</p></td></tr>
				<tr><th scope="row"><label for="vfc-issuer">Certificate issuer</label></th><td><input id="vfc-issuer" type="text" name="<?php echo esc_attr( $f( 'issuer' ) ); ?>" value="<?php echo esc_attr( $o['issuer'] ); ?>"><p class="description">Shown as the issuer on the certificate verification page and in certificate emails, instead of the site name.</p></td></tr>
				<tr><th scope="row"><label for="vfc-prov">Course provider (schema)</label></th><td><input id="vfc-prov" type="text" name="<?php echo esc_attr( $f( 'provider' ) ); ?>" value="<?php echo esc_attr( $o['provider'] ); ?>"></td></tr>
				<tr><th scope="row"><label for="vfc-pu">Default programme link</label></th><td><input id="vfc-pu" class="regular-text" type="url" name="<?php echo esc_attr( $f( 'programme_url' ) ); ?>" value="<?php echo esc_attr( $o['programme_url'] ); ?>"><br><input class="regular-text" type="text" name="<?php echo esc_attr( $f( 'programme_label' ) ); ?>" value="<?php echo esc_attr( $o['programme_label'] ); ?>"><p class="description">Used when a course has no programme link of its own. Add UTMs here.</p></td></tr>
				<tr><th scope="row"><label for="vfc-hub-coming">Coming soon cards</label></th><td><textarea id="vfc-hub-coming" rows="9" class="large-text" name="<?php echo esc_attr( $f( 'hub_coming' ) ); ?>"><?php echo esc_textarea( $o['hub_coming'] ); ?></textarea><p class="description">One card per line: <code>Course name | Category | picture | short description</code> (picture: agentic, fde, genai, ml, product, data, marketing, ops, quantum, mcp or default; description optional). A card disappears by itself once a published course has the same name. Leave empty for none.</p></td></tr>
				<tr><th scope="row"><label for="vfc-hub-faq">Free courses page FAQ</label></th><td><textarea id="vfc-hub-faq" rows="12" class="large-text" name="<?php echo esc_attr( $f( 'hub_faq' ) ); ?>"><?php echo esc_textarea( $o['hub_faq'] ); ?></textarea><p class="description">Shown at the bottom of the free courses page. Start each question with <code>Q:</code> and its answer with <code>A:</code>, with a blank line between questions. Leave empty to hide the section.</p></td></tr>
				<tr><th scope="row"><label for="vfc-roles">"I am a…" options</label></th><td><textarea id="vfc-roles" rows="5" class="regular-text" name="<?php echo esc_attr( $f( 'roles' ) ); ?>"><?php echo esc_textarea( $o['roles'] ); ?></textarea><p class="description">One per line.</p></td></tr>
				<tr><th scope="row"><label for="vfc-consent">Consent text</label></th><td><input id="vfc-consent" class="large-text" type="text" name="<?php echo esc_attr( $f( 'consent_text' ) ); ?>" value="<?php echo esc_attr( $o['consent_text'] ); ?>"></td></tr>
			</table>
			<?php submit_button(); ?>
		</form>
	</div>
	<?php
}
