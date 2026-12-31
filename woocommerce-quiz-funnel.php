<?php
/**
 * Plugin Name:       WooCommerce Quiz Funnel
 * Plugin URI:        https://creativesolutiondev.com
 * Description:       A product-finder quiz for WooCommerce. Visitors answer a few questions and get matched product recommendations, with optional email capture before results.
 * Version:           1.0.0
 * Author:            Jasmeet Saini
 * Author URI:        https://creativesolutiondev.com
 * License:           GPL-2.0-or-later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       woo-quiz-funnel
 * Domain Path:       /languages
 * Requires at least: 6.5
 * Requires PHP:      7.4
 * WC requires at least: 8.0
 * WC tested up to:   9.4
 *
 * @package WooQuizFunnel
 */

defined( 'ABSPATH' ) || exit;

define( 'WQF_VERSION', '1.0.0' );
define( 'WQF_PLUGIN_FILE', __FILE__ );
define( 'WQF_PLUGIN_DIR', plugin_dir_path( __FILE__ ) );
define( 'WQF_PLUGIN_URL', plugin_dir_url( __FILE__ ) );
define( 'WQF_OPTION', 'woo_quiz_funnel_settings' );
define( 'WQF_DB_VERSION_OPTION', 'woo_quiz_funnel_db_version' );

/**
 * Declare compatibility with WooCommerce High-Performance Order Storage.
 */
add_action(
	'before_woocommerce_init',
	static function () {
		if ( class_exists( \Automattic\WooCommerce\Utilities\FeaturesUtil::class ) ) {
			\Automattic\WooCommerce\Utilities\FeaturesUtil::declare_compatibility( 'custom_order_tables', WQF_PLUGIN_FILE, true );
		}
	}
);

/**
 * Default settings, including a clearly labelled skincare example quiz.
 * Replace the example questions with your own in WooCommerce > Quiz Funnel.
 *
 * @return array
 */
function wqf_default_settings() {
	return array(
		'accent_color'    => '#7a1738',
		'start_text'      => __( 'Start the quiz', 'woo-quiz-funnel' ),
		'results_heading' => __( 'Your matches', 'woo-quiz-funnel' ),
		'email_capture'   => 0,
		'questions'       => array(
			array(
				'text'    => __( 'Example: what is your skin type?', 'woo-quiz-funnel' ),
				'answers' => array(
					array( 'label' => __( 'Dry', 'woo-quiz-funnel' ), 'slug' => 'dry-skin', 'type' => 'tag', 'weight' => 2 ),
					array( 'label' => __( 'Oily', 'woo-quiz-funnel' ), 'slug' => 'oily-skin', 'type' => 'tag', 'weight' => 2 ),
					array( 'label' => __( 'Sensitive', 'woo-quiz-funnel' ), 'slug' => 'sensitive-skin', 'type' => 'tag', 'weight' => 2 ),
					array( 'label' => __( 'Combination', 'woo-quiz-funnel' ), 'slug' => 'combination-skin', 'type' => 'tag', 'weight' => 2 ),
				),
			),
			array(
				'text'    => __( 'Example: what is your main concern?', 'woo-quiz-funnel' ),
				'answers' => array(
					array( 'label' => __( 'Acne and breakouts', 'woo-quiz-funnel' ), 'slug' => 'acne', 'type' => 'category', 'weight' => 3 ),
					array( 'label' => __( 'Dullness', 'woo-quiz-funnel' ), 'slug' => 'brightening', 'type' => 'category', 'weight' => 3 ),
					array( 'label' => __( 'Fine lines', 'woo-quiz-funnel' ), 'slug' => 'anti-ageing', 'type' => 'category', 'weight' => 3 ),
					array( 'label' => __( 'Dryness and flaking', 'woo-quiz-funnel' ), 'slug' => 'hydration', 'type' => 'category', 'weight' => 3 ),
				),
			),
			array(
				'text'    => __( 'Example: what is your budget?', 'woo-quiz-funnel' ),
				'answers' => array(
					array( 'label' => __( 'Under 25', 'woo-quiz-funnel' ), 'slug' => 'budget', 'type' => 'tag', 'weight' => 1 ),
					array( 'label' => __( '25 to 50', 'woo-quiz-funnel' ), 'slug' => 'mid-range', 'type' => 'tag', 'weight' => 1 ),
					array( 'label' => __( 'Premium, best results first', 'woo-quiz-funnel' ), 'slug' => 'premium', 'type' => 'tag', 'weight' => 1 ),
				),
			),
		),
	);
}

/**
 * Read settings merged with defaults.
 *
 * @return array
 */
function wqf_get_settings() {
	$saved = get_option( WQF_OPTION, array() );
	if ( ! is_array( $saved ) ) {
		$saved = array();
	}
	return array_merge( wqf_default_settings(), $saved );
}

/**
 * Leads table name.
 *
 * @return string
 */
function wqf_leads_table() {
	global $wpdb;
	return $wpdb->prefix . 'woo_quiz_funnel_leads';
}

/**
 * Create the leads table.
 */
function wqf_create_table() {
	global $wpdb;
	require_once ABSPATH . 'wp-admin/includes/upgrade.php';
	$table           = wqf_leads_table();
	$charset_collate = $wpdb->get_charset_collate();
	$sql             = "CREATE TABLE {$table} (
		id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
		email VARCHAR(191) NOT NULL,
		result_slug VARCHAR(191) NOT NULL DEFAULT '',
		answers LONGTEXT NULL,
		consent TINYINT(1) NOT NULL DEFAULT 0,
		created_at DATETIME NOT NULL,
		PRIMARY KEY (id),
		KEY email (email),
		KEY created_at (created_at)
	) {$charset_collate};";
	dbDelta( $sql );
	update_option( WQF_DB_VERSION_OPTION, WQF_VERSION );
}

/**
 * Activation: defaults plus leads table.
 */
function wqf_activate() {
	if ( false === get_option( WQF_OPTION, false ) ) {
		add_option( WQF_OPTION, wqf_default_settings() );
	}
	wqf_create_table();
}
register_activation_hook( __FILE__, 'wqf_activate' );

/**
 * Make sure the table exists after updates too.
 */
add_action(
	'admin_init',
	static function () {
		if ( WQF_VERSION !== get_option( WQF_DB_VERSION_OPTION ) ) {
			wqf_create_table();
		}
	}
);

/**
 * Register front-end assets and the block.
 */
function wqf_register_assets() {
	wp_register_style( 'woo-quiz-funnel', WQF_PLUGIN_URL . 'assets/quiz.css', array(), WQF_VERSION );
	wp_register_script( 'woo-quiz-funnel', WQF_PLUGIN_URL . 'assets/quiz.js', array(), WQF_VERSION, true );
	wp_localize_script(
		'woo-quiz-funnel',
		'wqfData',
		array(
			'ajaxUrl' => admin_url( 'admin-ajax.php' ),
			'nonce'   => wp_create_nonce( 'wqf_submit' ),
			'i18n'    => array(
				'back'        => __( 'Back', 'woo-quiz-funnel' ),
				'next'        => __( 'Next', 'woo-quiz-funnel' ),
				'seeResults'  => __( 'See my matches', 'woo-quiz-funnel' ),
				'stepOf'      => __( 'Step %1$d of %2$d', 'woo-quiz-funnel' ),
				'emailTitle'  => __( 'Where should we send your results?', 'woo-quiz-funnel' ),
				'emailLabel'  => __( 'Email address', 'woo-quiz-funnel' ),
				'consent'     => __( 'Email me my results and occasional product tips. I can unsubscribe at any time.', 'woo-quiz-funnel' ),
				'skip'        => __( 'Skip and see results', 'woo-quiz-funnel' ),
				'loading'     => __( 'Finding your matches...', 'woo-quiz-funnel' ),
				'noProducts'  => __( 'No matching products are in stock right now. Please check back soon.', 'woo-quiz-funnel' ),
				'error'       => __( 'Something went wrong. Please try again.', 'woo-quiz-funnel' ),
				'addToCart'   => __( 'Add to cart', 'woo-quiz-funnel' ),
				'viewProduct' => __( 'View product', 'woo-quiz-funnel' ),
				'restart'     => __( 'Retake the quiz', 'woo-quiz-funnel' ),
				'emailError'  => __( 'Please enter a valid email address and tick the consent box, or skip.', 'woo-quiz-funnel' ),
			),
		)
	);

	if ( function_exists( 'register_block_type' ) && file_exists( WQF_PLUGIN_DIR . 'block.json' ) ) {
		register_block_type(
			WQF_PLUGIN_DIR . 'block.json',
			array( 'render_callback' => 'wqf_render_quiz' )
		);
	}
}
add_action( 'init', 'wqf_register_assets' );

/**
 * Render the quiz. Used by the shortcode and the block.
 *
 * Only question and answer labels are sent to the browser. Slugs and
 * weights stay on the server, and scoring happens in the AJAX handler.
 *
 * @return string
 */
function wqf_render_quiz() {
	if ( ! class_exists( 'WooCommerce' ) ) {
		if ( current_user_can( 'manage_options' ) ) {
			return '<p>' . esc_html__( 'WooCommerce Quiz Funnel needs WooCommerce to be active.', 'woo-quiz-funnel' ) . '</p>';
		}
		return '';
	}

	$settings  = wqf_get_settings();
	$questions = array();
	foreach ( (array) $settings['questions'] as $question ) {
		$labels = array();
		foreach ( (array) $question['answers'] as $answer ) {
			$labels[] = $answer['label'];
		}
		if ( '' !== $question['text'] && count( $labels ) >= 2 ) {
			$questions[] = array(
				'text'    => $question['text'],
				'answers' => $labels,
			);
		}
	}
	if ( empty( $questions ) ) {
		return '';
	}

	wp_enqueue_style( 'woo-quiz-funnel' );
	wp_enqueue_script( 'woo-quiz-funnel' );

	$config = array(
		'startText'      => $settings['start_text'],
		'resultsHeading' => $settings['results_heading'],
		'emailCapture'   => ! empty( $settings['email_capture'] ),
		'questions'      => $questions,
	);
	$accent = sanitize_hex_color( $settings['accent_color'] );
	if ( ! $accent ) {
		$accent = '#7a1738';
	}

	return sprintf(
		'<div class="wqf" style="--wqf-accent:%1$s" data-wqf="%2$s"><div class="wqf-live" aria-live="polite"></div><div class="wqf-body"></div></div>',
		esc_attr( $accent ),
		esc_attr( wp_json_encode( $config ) )
	);
}
add_shortcode( 'woo_quiz_funnel', 'wqf_render_quiz' );

/**
 * Score answers, find products, optionally store a lead.
 */
function wqf_handle_submit() {
	check_ajax_referer( 'wqf_submit', 'nonce' );

	if ( ! class_exists( 'WooCommerce' ) ) {
		wp_send_json_error( array( 'message' => __( 'WooCommerce is not active.', 'woo-quiz-funnel' ) ), 400 );
	}

	$settings = wqf_get_settings();

	// Answer indexes, for example [0, 2, 1]. Nothing else is trusted.
	$raw_answers = isset( $_POST['answers'] ) ? sanitize_text_field( wp_unslash( $_POST['answers'] ) ) : '[]';
	$answers     = json_decode( $raw_answers, true );
	if ( ! is_array( $answers ) ) {
		$answers = array();
	}

	$scores = array(); // "type:slug" => total weight.
	$picked = array(); // Human-readable picks for the lead record.
	foreach ( (array) $settings['questions'] as $q_index => $question ) {
		if ( ! isset( $answers[ $q_index ] ) ) {
			continue;
		}
		$a_index = absint( $answers[ $q_index ] );
		if ( ! isset( $question['answers'][ $a_index ] ) ) {
			continue;
		}
		$answer = $question['answers'][ $a_index ];
		$key    = $answer['type'] . ':' . $answer['slug'];
		$weight = max( 1, min( 10, absint( $answer['weight'] ) ) );
		if ( ! isset( $scores[ $key ] ) ) {
			$scores[ $key ] = 0;
		}
		$scores[ $key ] += $weight;
		$picked[]        = array(
			'question' => $question['text'],
			'answer'   => $answer['label'],
		);
	}

	// Highest score wins. Ties keep the earliest answer order.
	$winner_type = '';
	$winner_slug = '';
	$best        = 0;
	foreach ( $scores as $key => $score ) {
		if ( $score > $best ) {
			$best = $score;
			list( $winner_type, $winner_slug ) = explode( ':', $key, 2 );
		}
	}

	$products = array();
	if ( '' !== $winner_slug ) {
		$args = array(
			'status'       => 'publish',
			'stock_status' => 'instock',
			'limit'        => 4,
			'orderby'      => 'popularity',
			'order'        => 'DESC',
		);
		if ( 'tag' === $winner_type ) {
			$args['tag'] = array( $winner_slug );
		} else {
			$args['category'] = array( $winner_slug );
		}
		$products = wc_get_products( $args );
	}
	if ( empty( $products ) ) {
		// Fallback: best sellers, so the quiz never ends on an empty page.
		$products = wc_get_products(
			array(
				'status'       => 'publish',
				'stock_status' => 'instock',
				'limit'        => 4,
				'orderby'      => 'popularity',
				'order'        => 'DESC',
			)
		);
	}

	// Optional lead capture. Stored only with a valid email and consent.
	if ( ! empty( $settings['email_capture'] ) ) {
		$email   = isset( $_POST['email'] ) ? sanitize_email( wp_unslash( $_POST['email'] ) ) : '';
		$consent = isset( $_POST['consent'] ) && '1' === sanitize_text_field( wp_unslash( $_POST['consent'] ) );
		if ( '' !== $email && is_email( $email ) && $consent ) {
			global $wpdb;
			$wpdb->insert( // phpcs:ignore WordPress.DB.DirectDatabaseQuery
				wqf_leads_table(),
				array(
					'email'       => $email,
					'result_slug' => $winner_slug,
					'answers'     => wp_json_encode( $picked ),
					'consent'     => 1,
					'created_at'  => current_time( 'mysql' ),
				),
				array( '%s', '%s', '%s', '%d', '%s' )
			);
		}
	}

	$cards = array();
	foreach ( $products as $product ) {
		if ( ! $product instanceof WC_Product || ! $product->is_visible() ) {
			continue;
		}
		$image_id  = $product->get_image_id();
		$image_url = $image_id ? wp_get_attachment_image_url( $image_id, 'woocommerce_thumbnail' ) : wc_placeholder_img_src( 'woocommerce_thumbnail' );
		$cards[]   = array(
			'name'          => $product->get_name(),
			'permalink'     => $product->get_permalink(),
			'priceHtml'     => wp_kses_post( $product->get_price_html() ),
			'imageUrl'      => $image_url ? esc_url_raw( $image_url ) : '',
			'addToCartUrl'  => $product->is_purchasable() && $product->is_in_stock() ? $product->add_to_cart_url() : '',
			'addToCartText' => $product->add_to_cart_text(),
		);
	}

	wp_send_json_success( array( 'products' => $cards ) );
}
add_action( 'wp_ajax_wqf_submit', 'wqf_handle_submit' );
add_action( 'wp_ajax_nopriv_wqf_submit', 'wqf_handle_submit' );

/**
 * Capability needed to manage the quiz.
 *
 * @return string
 */
function wqf_capability() {
	return class_exists( 'WooCommerce' ) ? 'manage_woocommerce' : 'manage_options';
}

/**
 * Admin menu: WooCommerce > Quiz Funnel.
 */
function wqf_admin_menu() {
	if ( class_exists( 'WooCommerce' ) ) {
		add_submenu_page(
			'woocommerce',
			__( 'Quiz Funnel', 'woo-quiz-funnel' ),
			__( 'Quiz Funnel', 'woo-quiz-funnel' ),
			wqf_capability(),
			'woo-quiz-funnel',
			'wqf_render_admin_page'
		);
	} else {
		add_options_page(
			__( 'Quiz Funnel', 'woo-quiz-funnel' ),
			__( 'Quiz Funnel', 'woo-quiz-funnel' ),
			'manage_options',
			'woo-quiz-funnel',
			'wqf_render_admin_page'
		);
	}
}
add_action( 'admin_menu', 'wqf_admin_menu' );

/**
 * Save settings from the admin form.
 */
function wqf_save_settings() {
	if ( ! current_user_can( wqf_capability() ) ) {
		wp_die( esc_html__( 'You do not have permission to do this.', 'woo-quiz-funnel' ) );
	}
	check_admin_referer( 'wqf_save_settings' );

	$raw = isset( $_POST['wqf'] ) && is_array( $_POST['wqf'] ) ? wp_unslash( $_POST['wqf'] ) : array(); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput

	$settings                    = wqf_default_settings();
	$accent                      = isset( $raw['accent_color'] ) ? sanitize_hex_color( $raw['accent_color'] ) : '';
	$settings['accent_color']    = $accent ? $accent : '#7a1738';
	$settings['start_text']      = isset( $raw['start_text'] ) ? sanitize_text_field( $raw['start_text'] ) : $settings['start_text'];
	$settings['results_heading'] = isset( $raw['results_heading'] ) ? sanitize_text_field( $raw['results_heading'] ) : $settings['results_heading'];
	$settings['email_capture']   = ! empty( $raw['email_capture'] ) ? 1 : 0;

	$questions = array();
	$raw_qs    = isset( $raw['questions'] ) && is_array( $raw['questions'] ) ? array_slice( $raw['questions'], 0, 6 ) : array();
	foreach ( $raw_qs as $raw_q ) {
		if ( ! is_array( $raw_q ) ) {
			continue;
		}
		$text    = isset( $raw_q['text'] ) ? sanitize_text_field( $raw_q['text'] ) : '';
		$answers = array();
		$raw_as  = isset( $raw_q['answers'] ) && is_array( $raw_q['answers'] ) ? array_slice( $raw_q['answers'], 0, 6 ) : array();
		foreach ( $raw_as as $raw_a ) {
			if ( ! is_array( $raw_a ) ) {
				continue;
			}
			$label = isset( $raw_a['label'] ) ? sanitize_text_field( $raw_a['label'] ) : '';
			$slug  = isset( $raw_a['slug'] ) ? sanitize_title( $raw_a['slug'] ) : '';
			if ( '' === $label || '' === $slug ) {
				continue;
			}
			$type      = isset( $raw_a['type'] ) && 'tag' === $raw_a['type'] ? 'tag' : 'category';
			$weight    = isset( $raw_a['weight'] ) ? max( 1, min( 10, absint( $raw_a['weight'] ) ) ) : 1;
			$answers[] = array(
				'label'  => $label,
				'slug'   => $slug,
				'type'   => $type,
				'weight' => $weight,
			);
		}
		if ( '' !== $text && count( $answers ) >= 2 ) {
			$questions[] = array(
				'text'    => $text,
				'answers' => $answers,
			);
		}
	}
	if ( ! empty( $questions ) ) {
		$settings['questions'] = $questions;
	}

	update_option( WQF_OPTION, $settings );

	wp_safe_redirect( add_query_arg( array( 'page' => 'woo-quiz-funnel', 'wqf_saved' => '1' ), admin_url( 'admin.php' ) ) );
	exit;
}
add_action( 'admin_post_wqf_save_settings', 'wqf_save_settings' );

/**
 * Export leads as CSV.
 */
function wqf_export_leads() {
	if ( ! current_user_can( wqf_capability() ) ) {
		wp_die( esc_html__( 'You do not have permission to do this.', 'woo-quiz-funnel' ) );
	}
	check_admin_referer( 'wqf_export_leads' );

	global $wpdb;
	$table = wqf_leads_table();
	$leads = $wpdb->get_results( "SELECT email, result_slug, answers, consent, created_at FROM {$table} ORDER BY created_at DESC", ARRAY_A ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery, WordPress.DB.PreparedSQL

	nocache_headers();
	header( 'Content-Type: text/csv; charset=utf-8' );
	header( 'Content-Disposition: attachment; filename=quiz-funnel-leads.csv' );
	$out = fopen( 'php://output', 'w' );
	fputcsv( $out, array( 'email', 'result_slug', 'answers', 'consent', 'created_at' ) );
	foreach ( (array) $leads as $lead ) {
		fputcsv( $out, array( $lead['email'], $lead['result_slug'], $lead['answers'], $lead['consent'], $lead['created_at'] ) );
	}
	fclose( $out );
	exit;
}
add_action( 'admin_post_wqf_export_leads', 'wqf_export_leads' );

/**
 * Admin settings page plus leads list.
 */
function wqf_render_admin_page() {
	if ( ! current_user_can( wqf_capability() ) ) {
		wp_die( esc_html__( 'You do not have permission to do this.', 'woo-quiz-funnel' ) );
	}
	$settings  = wqf_get_settings();
	$questions = (array) $settings['questions'];
	// Always show 6 question slots.
	while ( count( $questions ) < 6 ) {
		$questions[] = array( 'text' => '', 'answers' => array() );
	}
	?>
	<div class="wrap">
		<h1><?php esc_html_e( 'WooCommerce Quiz Funnel', 'woo-quiz-funnel' ); ?></h1>
		<p>
			<?php esc_html_e( 'Add the quiz to any page with the shortcode', 'woo-quiz-funnel' ); ?>
			<code>[woo_quiz_funnel]</code>
			<?php esc_html_e( 'or the Quiz Funnel block. Each answer points to a product category or tag slug. The answer with the highest total weight wins, and up to 4 in-stock products from that category or tag are recommended.', 'woo-quiz-funnel' ); ?>
		</p>
		<?php if ( isset( $_GET['wqf_saved'] ) ) : // phpcs:ignore WordPress.Security.NonceVerification.Recommended ?>
			<div class="notice notice-success is-dismissible"><p><?php esc_html_e( 'Settings saved.', 'woo-quiz-funnel' ); ?></p></div>
		<?php endif; ?>

		<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
			<input type="hidden" name="action" value="wqf_save_settings" />
			<?php wp_nonce_field( 'wqf_save_settings' ); ?>

			<table class="form-table" role="presentation">
				<tr>
					<th scope="row"><label for="wqf-accent"><?php esc_html_e( 'Accent colour', 'woo-quiz-funnel' ); ?></label></th>
					<td><input type="color" id="wqf-accent" name="wqf[accent_color]" value="<?php echo esc_attr( $settings['accent_color'] ); ?>" /></td>
				</tr>
				<tr>
					<th scope="row"><label for="wqf-start"><?php esc_html_e( 'Start button text', 'woo-quiz-funnel' ); ?></label></th>
					<td><input type="text" class="regular-text" id="wqf-start" name="wqf[start_text]" value="<?php echo esc_attr( $settings['start_text'] ); ?>" /></td>
				</tr>
				<tr>
					<th scope="row"><label for="wqf-heading"><?php esc_html_e( 'Results heading', 'woo-quiz-funnel' ); ?></label></th>
					<td><input type="text" class="regular-text" id="wqf-heading" name="wqf[results_heading]" value="<?php echo esc_attr( $settings['results_heading'] ); ?>" /></td>
				</tr>
				<tr>
					<th scope="row"><?php esc_html_e( 'Email capture', 'woo-quiz-funnel' ); ?></th>
					<td>
						<label>
							<input type="checkbox" name="wqf[email_capture]" value="1" <?php checked( ! empty( $settings['email_capture'] ) ); ?> />
							<?php esc_html_e( 'Ask for an email before showing results (visitors can skip). Leads are stored on this site only.', 'woo-quiz-funnel' ); ?>
						</label>
					</td>
				</tr>
			</table>

			<h2><?php esc_html_e( 'Questions (up to 6)', 'woo-quiz-funnel' ); ?></h2>
			<p class="description"><?php esc_html_e( 'The example questions below are a skincare demo. Replace them with your own, using real category or tag slugs from Products > Categories and Products > Tags. A question needs at least 2 complete answers to appear. Leave a question blank to remove it.', 'woo-quiz-funnel' ); ?></p>

			<?php foreach ( $questions as $qi => $question ) : ?>
				<fieldset style="border:1px solid #dcdcde;padding:12px 16px;margin:0 0 16px;background:#fff;">
					<legend><strong><?php echo esc_html( sprintf( /* translators: %d: question number. */ __( 'Question %d', 'woo-quiz-funnel' ), $qi + 1 ) ); ?></strong></legend>
					<p>
						<input type="text" class="large-text" name="wqf[questions][<?php echo esc_attr( $qi ); ?>][text]" value="<?php echo esc_attr( $question['text'] ); ?>" placeholder="<?php esc_attr_e( 'Question text', 'woo-quiz-funnel' ); ?>" />
					</p>
					<table class="widefat striped">
						<thead>
							<tr>
								<th><?php esc_html_e( 'Answer label', 'woo-quiz-funnel' ); ?></th>
								<th><?php esc_html_e( 'Category or tag slug', 'woo-quiz-funnel' ); ?></th>
								<th><?php esc_html_e( 'Type', 'woo-quiz-funnel' ); ?></th>
								<th><?php esc_html_e( 'Weight (1-10)', 'woo-quiz-funnel' ); ?></th>
							</tr>
						</thead>
						<tbody>
						<?php
						$answers = (array) $question['answers'];
						while ( count( $answers ) < 4 ) {
							$answers[] = array( 'label' => '', 'slug' => '', 'type' => 'category', 'weight' => 1 );
						}
						foreach ( $answers as $ai => $answer ) :
							$base = 'wqf[questions][' . $qi . '][answers][' . $ai . ']';
							?>
							<tr>
								<td><input type="text" name="<?php echo esc_attr( $base ); ?>[label]" value="<?php echo esc_attr( $answer['label'] ); ?>" /></td>
								<td><input type="text" name="<?php echo esc_attr( $base ); ?>[slug]" value="<?php echo esc_attr( $answer['slug'] ); ?>" placeholder="e.g. hydration" /></td>
								<td>
									<select name="<?php echo esc_attr( $base ); ?>[type]">
										<option value="category" <?php selected( 'category', $answer['type'] ); ?>><?php esc_html_e( 'Category', 'woo-quiz-funnel' ); ?></option>
										<option value="tag" <?php selected( 'tag', $answer['type'] ); ?>><?php esc_html_e( 'Tag', 'woo-quiz-funnel' ); ?></option>
									</select>
								</td>
								<td><input type="number" min="1" max="10" step="1" style="width:70px" name="<?php echo esc_attr( $base ); ?>[weight]" value="<?php echo esc_attr( $answer['weight'] ); ?>" /></td>
							</tr>
						<?php endforeach; ?>
						</tbody>
					</table>
				</fieldset>
			<?php endforeach; ?>

			<?php submit_button( __( 'Save quiz settings', 'woo-quiz-funnel' ) ); ?>
		</form>

		<hr />
		<h2><?php esc_html_e( 'Leads', 'woo-quiz-funnel' ); ?></h2>
		<?php
		global $wpdb;
		$table = wqf_leads_table();
		$leads = $wpdb->get_results( "SELECT email, result_slug, created_at FROM {$table} ORDER BY created_at DESC LIMIT 50", ARRAY_A ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery, WordPress.DB.PreparedSQL
		if ( empty( $leads ) ) :
			?>
			<p><?php esc_html_e( 'No leads yet. Turn on email capture above and leads will appear here.', 'woo-quiz-funnel' ); ?></p>
		<?php else : ?>
			<p>
				<a class="button" href="<?php echo esc_url( wp_nonce_url( admin_url( 'admin-post.php?action=wqf_export_leads' ), 'wqf_export_leads' ) ); ?>">
					<?php esc_html_e( 'Export all leads as CSV', 'woo-quiz-funnel' ); ?>
				</a>
			</p>
			<table class="widefat striped">
				<thead>
					<tr>
						<th><?php esc_html_e( 'Email', 'woo-quiz-funnel' ); ?></th>
						<th><?php esc_html_e( 'Result', 'woo-quiz-funnel' ); ?></th>
						<th><?php esc_html_e( 'Date', 'woo-quiz-funnel' ); ?></th>
					</tr>
				</thead>
				<tbody>
				<?php foreach ( $leads as $lead ) : ?>
					<tr>
						<td><?php echo esc_html( $lead['email'] ); ?></td>
						<td><?php echo esc_html( $lead['result_slug'] ); ?></td>
						<td><?php echo esc_html( $lead['created_at'] ); ?></td>
					</tr>
				<?php endforeach; ?>
				</tbody>
			</table>
		<?php endif; ?>
	</div>
	<?php
}
