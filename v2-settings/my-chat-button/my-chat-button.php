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
		'enabled' => 1,
		'number'  => '',
		'message' => '',
		'color'   => '#1c7c54',
		'side'    => 'right',
	);
}

function mychatbtn_get_settings() {
	return wp_parse_args( get_option( 'mychatbtn_settings', array() ), mychatbtn_defaults() );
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
		'enabled' => empty( $input['enabled'] ) ? 0 : 1,
		// Keep digits only. wa.me wants the country code with no "+" or spaces.
		'number'  => isset( $input['number'] ) ? substr( preg_replace( '/\D/', '', $input['number'] ), 0, 15 ) : '',
		'message' => isset( $input['message'] ) ? sanitize_textarea_field( $input['message'] ) : '',
		'color'   => $color ? $color : $defaults['color'],
		'side'    => in_array( $side, array( 'left', 'right' ), true ) ? $side : $defaults['side'],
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
		'enabled' => __( 'Show the button', 'my-chat-button' ),
		'number'  => __( 'WhatsApp number', 'my-chat-button' ),
		'message' => __( 'First message (optional)', 'my-chat-button' ),
		'color'   => __( 'Button color', 'my-chat-button' ),
		'side'    => __( 'Side of the screen', 'my-chat-button' ),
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
 * Print the button in the footer of every page.
 */
function mychatbtn_show_button() {
	$s = mychatbtn_get_settings();

	if ( empty( $s['enabled'] ) || '' === $s['number'] ) {
		return;
	}

	$url = 'https://wa.me/' . $s['number'];
	if ( '' !== $s['message'] ) {
		$url .= '?text=' . rawurlencode( $s['message'] );
	}

	$side  = ( 'left' === $s['side'] ) ? 'left' : 'right';
	$color = sanitize_hex_color( $s['color'] ) ? $s['color'] : '#1c7c54';
	$style = 'position:fixed;' . $side . ':24px;bottom:24px;z-index:9999;padding:16px 24px;border-radius:99px;background:' . $color . ';color:#fff;text-decoration:none';

	printf(
		'<a href="%s" target="_blank" rel="noopener noreferrer" style="%s">%s</a>',
		esc_url( $url ),
		esc_attr( $style ),
		esc_html__( 'Chat with us', 'my-chat-button' )
	);
}
add_action( 'wp_footer', 'mychatbtn_show_button' );
