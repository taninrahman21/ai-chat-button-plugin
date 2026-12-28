<?php
/**
 * Plugin Name:       My Chat Button
 * Description:       Shows a floating WhatsApp chat button on every page.
 * Version:           0.2.0
 * Requires at least: 5.8
 * Requires PHP:      7.4
 * License:           GPL-2.0-or-later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       my-chat-button
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * All settings live in one option, as an array.
 */
function mychatbtn_defaults() {
	return array(
		'enabled'  => 1,
		'number'   => '',
		'message'  => '',
		'color'    => '#1c7c54',
		'side'     => 'right',
		'greeting' => '',
		'intro'    => '',
	);
}

function mychatbtn_get_settings() {
	return wp_parse_args( get_option( 'mychatbtn_settings', array() ), mychatbtn_defaults() );
}

/**
 * Text used when the greeting or short line is left empty.
 */
function mychatbtn_default_text( $key ) {
	return 'greeting' === $key
		? __( 'Hi there!', 'my-chat-button' )
		: __( 'Have a question? Send us a message.', 'my-chat-button' );
}

/**
 * The button shows only when it is turned on and a number is saved.
 */
function mychatbtn_is_shown( $s ) {
	return ! empty( $s['enabled'] ) && '' !== $s['number'];
}

/**
 * Clean every value before it is saved.
 */
function mychatbtn_sanitize( $input ) {
	$input    = is_array( $input ) ? $input : array();
	$defaults = mychatbtn_defaults();

	$color = isset( $input['color'] ) ? sanitize_hex_color( $input['color'] ) : '';
	$side  = isset( $input['side'] ) ? $input['side'] : '';

	return array(
		'enabled'  => empty( $input['enabled'] ) ? 0 : 1,
		// Keep digits only. wa.me wants the country code with no "+" or spaces.
		'number'   => isset( $input['number'] ) ? substr( preg_replace( '/\D/', '', $input['number'] ), 0, 15 ) : '',
		'message'  => isset( $input['message'] ) ? sanitize_textarea_field( $input['message'] ) : '',
		'color'    => $color ? $color : $defaults['color'],
		'side'     => in_array( $side, array( 'left', 'right' ), true ) ? $side : $defaults['side'],
		'greeting' => isset( $input['greeting'] ) ? mb_substr( sanitize_text_field( $input['greeting'] ), 0, 60 ) : '',
		'intro'    => isset( $input['intro'] ) ? mb_substr( sanitize_text_field( $input['intro'] ), 0, 120 ) : '',
	);
}

/**
 * Register the setting, the section and the fields.
 */
function mychatbtn_register_settings() {
	register_setting(
		'mychatbtn',
		'mychatbtn_settings',
		array(
			'type'              => 'array',
			'sanitize_callback' => 'mychatbtn_sanitize',
			'default'           => mychatbtn_defaults(),
		)
	);

	add_settings_section( 'mychatbtn_main', '', '__return_false', 'mychatbtn' );

	$fields = array(
		'enabled'  => __( 'Show the button', 'my-chat-button' ),
		'number'   => __( 'WhatsApp number', 'my-chat-button' ),
		'message'  => __( 'First message (optional)', 'my-chat-button' ),
		'color'    => __( 'Button color', 'my-chat-button' ),
		'side'     => __( 'Side of the screen', 'my-chat-button' ),
		'greeting' => __( 'Greeting', 'my-chat-button' ),
		'intro'    => __( 'Short line under the greeting', 'my-chat-button' ),
	);
	foreach ( $fields as $key => $label ) {
		add_settings_field(
			'mychatbtn_' . $key,
			$label,
			'mychatbtn_field',
			'mychatbtn',
			'mychatbtn_main',
			array(
				'key'       => $key,
				'label_for' => 'mychatbtn_' . $key,
			)
		);
	}
}
add_action( 'admin_init', 'mychatbtn_register_settings' );

/**
 * Print one field. Every value is escaped here.
 */
function mychatbtn_field( $args ) {
	$s    = mychatbtn_get_settings();
	$key  = $args['key'];
	$id   = 'mychatbtn_' . $key;
	$name = 'mychatbtn_settings[' . $key . ']';

	switch ( $key ) {
		case 'enabled':
			printf( '<input type="checkbox" id="%s" name="%s" value="1" %s>', esc_attr( $id ), esc_attr( $name ), checked( 1, $s['enabled'], false ) );
			break;

		case 'number':
			printf( '<input type="text" id="%s" name="%s" value="%s" class="regular-text" inputmode="tel" placeholder="12025550123">', esc_attr( $id ), esc_attr( $name ), esc_attr( $s['number'] ) );
			echo '<p class="description">' . esc_html__( 'Include the country code. Digits only, no + or spaces. If empty, the button is hidden.', 'my-chat-button' ) . '</p>';
			break;

		case 'message':
			printf( '<textarea id="%s" name="%s" rows="3" class="large-text">%s</textarea>', esc_attr( $id ), esc_attr( $name ), esc_textarea( $s['message'] ) );
			break;

		case 'color':
			printf( '<input type="color" id="%s" name="%s" value="%s">', esc_attr( $id ), esc_attr( $name ), esc_attr( $s['color'] ) );
			break;

		case 'side':
			echo '<select id="' . esc_attr( $id ) . '" name="' . esc_attr( $name ) . '">';
			echo '<option value="left" ' . selected( 'left', $s['side'], false ) . '>' . esc_html__( 'Left', 'my-chat-button' ) . '</option>';
			echo '<option value="right" ' . selected( 'right', $s['side'], false ) . '>' . esc_html__( 'Right', 'my-chat-button' ) . '</option>';
			echo '</select>';
			break;

		case 'greeting':
		case 'intro':
			printf(
				'<input type="text" id="%s" name="%s" value="%s" class="regular-text" maxlength="%d" placeholder="%s">',
				esc_attr( $id ),
				esc_attr( $name ),
				esc_attr( $s[ $key ] ),
				'greeting' === $key ? 60 : 120,
				esc_attr( mychatbtn_default_text( $key ) )
			);
			echo '<p class="description">' . esc_html__( 'Shown in the small panel. Leave empty to use the text in grey.', 'my-chat-button' ) . '</p>';
			break;
	}
}

/**
 * Add Settings > Chat Button. Only administrators (manage_options) see it.
 */
function mychatbtn_add_page() {
	add_options_page(
		__( 'Chat Button', 'my-chat-button' ),
		__( 'Chat Button', 'my-chat-button' ),
		'manage_options',
		'mychatbtn',
		'mychatbtn_render_page'
	);
}
add_action( 'admin_menu', 'mychatbtn_add_page' );

function mychatbtn_render_page() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}
	?>
	<div class="wrap">
		<h1><?php echo esc_html( get_admin_page_title() ); ?></h1>
		<form action="options.php" method="post">
			<?php
			settings_fields( 'mychatbtn' ); // Adds the nonce and the hidden fields.
			do_settings_sections( 'mychatbtn' );
			submit_button();
			?>
		</form>
	</div>
	<?php
}

/**
 * Load the CSS and JS only on pages where the button is shown.
 */
function mychatbtn_enqueue() {
	$s = mychatbtn_get_settings();
	if ( ! mychatbtn_is_shown( $s ) ) {
		return;
	}

	$ver   = '0.2.0';
	$color = sanitize_hex_color( $s['color'] ) ? $s['color'] : '#1c7c54';

	wp_enqueue_style( 'mychatbtn', plugins_url( 'assets/chat-button.css', __FILE__ ), array(), $ver );
	wp_add_inline_style( 'mychatbtn', '.mychatbtn{--mychatbtn-color:' . $color . '}' );

	wp_enqueue_script(
		'mychatbtn',
		plugins_url( 'assets/chat-button.js', __FILE__ ),
		array(),
		$ver,
		array(
			'in_footer' => true,
			'strategy'  => 'defer',
		)
	);
}
add_action( 'wp_enqueue_scripts', 'mychatbtn_enqueue' );

/**
 * Print the button and its panel in the footer.
 */
function mychatbtn_show_button() {
	$s = mychatbtn_get_settings();
	if ( ! mychatbtn_is_shown( $s ) ) {
		return;
	}

	$url = 'https://wa.me/' . $s['number'];
	if ( '' !== $s['message'] ) {
		$url .= '?text=' . rawurlencode( $s['message'] );
	}

	$side     = ( 'left' === $s['side'] ) ? 'left' : 'right';
	$greeting = '' !== $s['greeting'] ? $s['greeting'] : mychatbtn_default_text( 'greeting' );
	$intro    = '' !== $s['intro'] ? $s['intro'] : mychatbtn_default_text( 'intro' );
	?>
	<div class="mychatbtn mychatbtn--<?php echo esc_attr( $side ); ?>">
		<div class="mychatbtn__panel" id="mychatbtn-panel" role="region" aria-labelledby="mychatbtn-title">
			<p class="mychatbtn__title" id="mychatbtn-title"><?php echo esc_html( $greeting ); ?></p>
			<p class="mychatbtn__text"><?php echo esc_html( $intro ); ?></p>
			<a class="mychatbtn__start" href="<?php echo esc_url( $url ); ?>" target="_blank" rel="noopener noreferrer"><?php esc_html_e( 'Start a chat', 'my-chat-button' ); ?></a>
		</div>
		<button class="mychatbtn__toggle" type="button" aria-expanded="false" aria-controls="mychatbtn-panel" aria-label="<?php esc_attr_e( 'Chat with us', 'my-chat-button' ); ?>">
			<svg class="mychatbtn__icon-chat" viewBox="0 0 24 24" width="26" height="26" aria-hidden="true" focusable="false"><path d="M4 5.5A2.5 2.5 0 0 1 6.5 3h11A2.5 2.5 0 0 1 20 5.5v8a2.5 2.5 0 0 1-2.5 2.5H10l-4.5 4v-4A2.5 2.5 0 0 1 4 13.5z" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/></svg>
			<svg class="mychatbtn__icon-close" viewBox="0 0 24 24" width="22" height="22" aria-hidden="true" focusable="false"><path d="M6 6l12 12M18 6L6 18" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg>
		</button>
	</div>
	<?php
}
add_action( 'wp_footer', 'mychatbtn_show_button' );
