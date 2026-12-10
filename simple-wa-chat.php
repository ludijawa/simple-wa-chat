<?php
/**
 * Plugin Name: Simple WA Chat
 * Description: Tombol chat WhatsApp mengambang dengan pengaturan di backend.
 * Version: 1.0.0
 * Requires PHP: 8.3
 * Requires at least: 6.0
 * Author: Ludijawa
 * License: GPL-2.0-or-later
 * Text Domain: simple-wa-chat
 */

declare(strict_types=1);

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

final class Simple_WA_Chat {

	private const OPTION = 'swc_options';

	public function __construct() {
		add_action( 'admin_menu', [ $this, 'add_menu' ] );
		add_action( 'admin_init', [ $this, 'register_settings' ] );
		add_action( 'admin_enqueue_scripts', [ $this, 'admin_assets' ] );
		add_action( 'wp_footer', [ $this, 'render_button' ] );
		add_action( 'wp_enqueue_scripts', [ $this, 'front_assets' ] );
	}

	/** Default pengaturan */
	private function defaults(): array {
		return [
			'enabled'  => 1,
			'number'   => '',
			'message'  => 'Halo, saya ingin bertanya.',
			'label'    => 'Chat dengan kami',
			'position' => 'right',
			'color'    => '#25D366',
			'show_label' => 1,
			'mobile_only' => 0,
			'exclude_ids' => '',
		];
	}

	private function options(): array {
		return wp_parse_args( (array) get_option( self::OPTION, [] ), $this->defaults() );
	}

	/* ---------------- Backend ---------------- */

	public function add_menu(): void {
		add_options_page(
			'Simple WA Chat',
			'WA Chat',
			'manage_options',
			'simple-wa-chat',
			[ $this, 'settings_page' ]
		);
	}

	public function register_settings(): void {
		register_setting( 'swc_group', self::OPTION, [
			'type'              => 'array',
			'sanitize_callback' => [ $this, 'sanitize' ],
			'default'           => $this->defaults(),
		] );
	}

	public function sanitize( mixed $input ): array {
		$input = is_array( $input ) ? $input : [];
		$d     = $this->defaults();

		$position = $input['position'] ?? $d['position'];
		$color    = sanitize_hex_color( (string) ( $input['color'] ?? '' ) );

		return [
			'enabled'     => empty( $input['enabled'] ) ? 0 : 1,
			'number'      => preg_replace( '/\D+/', '', (string) ( $input['number'] ?? '' ) ),
			'message'     => sanitize_textarea_field( (string) ( $input['message'] ?? '' ) ),
			'label'       => sanitize_text_field( (string) ( $input['label'] ?? '' ) ),
			'position'    => in_array( $position, [ 'left', 'right' ], true ) ? $position : 'right',
			'color'       => $color ?: $d['color'],
			'show_label'  => empty( $input['show_label'] ) ? 0 : 1,
			'mobile_only' => empty( $input['mobile_only'] ) ? 0 : 1,
			'exclude_ids' => preg_replace( '/[^0-9,]/', '', (string) ( $input['exclude_ids'] ?? '' ) ),
		];
	}

	public function admin_assets( string $hook ): void {
		if ( $hook !== 'settings_page_simple-wa-chat' ) {
			return;
		}
		wp_enqueue_style( 'wp-color-picker' );
		wp_enqueue_script( 'wp-color-picker' );
		wp_add_inline_script( 'wp-color-picker', 'jQuery(function($){$(".swc-color").wpColorPicker();});' );
	}

	public function settings_page(): void {
		if ( ! current_user_can( 'manage_options' ) ) {
			return;
		}
		$o = $this->options();
		$n = self::OPTION;
		?>
		<div class="wrap">
			<h1>Pengaturan WA Chat</h1>
			<form method="post" action="options.php">
				<?php settings_fields( 'swc_group' ); ?>
				<table class="form-table" role="presentation">
					<tr>
						<th scope="row">Aktifkan</th>
						<td><label><input type="checkbox" name="<?php echo esc_attr( $n ); ?>[enabled]" value="1" <?php checked( $o['enabled'], 1 ); ?>> Tampilkan tombol di website</label></td>
					</tr>
					<tr>
						<th scope="row"><label for="swc_number">Nomor WhatsApp</label></th>
						<td>
							<input id="swc_number" type="text" class="regular-text" name="<?php echo esc_attr( $n ); ?>[number]" value="<?php echo esc_attr( $o['number'] ); ?>" placeholder="6281234567890">
							<p class="description">Format internasional tanpa +, spasi, atau tanda hubung. Contoh: 6281234567890.</p>
						</td>
					</tr>
					<tr>
						<th scope="row"><label for="swc_message">Pesan Awal</label></th>
						<td><textarea id="swc_message" class="large-text" rows="3" name="<?php echo esc_attr( $n ); ?>[message]"><?php echo esc_textarea( $o['message'] ); ?></textarea></td>
					</tr>
					<tr>
						<th scope="row"><label for="swc_label">Teks Tombol</label></th>
						<td><input id="swc_label" type="text" class="regular-text" name="<?php echo esc_attr( $n ); ?>[label]" value="<?php echo esc_attr( $o['label'] ); ?>"></td>
					</tr>
					<tr>
						<th scope="row">Tampilkan Teks</th>
						<td><label><input type="checkbox" name="<?php echo esc_attr( $n ); ?>[show_label]" value="1" <?php checked( $o['show_label'], 1 ); ?>> Tampilkan teks di samping ikon</label></td>
					</tr>
					<tr>
						<th scope="row"><label for="swc_position">Posisi</label></th>
						<td>
							<select id="swc_position" name="<?php echo esc_attr( $n ); ?>[position]">
								<option value="right" <?php selected( $o['position'], 'right' ); ?>>Kanan bawah</option>
								<option value="left" <?php selected( $o['position'], 'left' ); ?>>Kiri bawah</option>
							</select>
						</td>
					</tr>
					<tr>
						<th scope="row">Warna</th>
						<td><input type="text" class="swc-color" name="<?php echo esc_attr( $n ); ?>[color]" value="<?php echo esc_attr( $o['color'] ); ?>" data-default-color="#25D366"></td>
					</tr>
					<tr>
						<th scope="row">Hanya Mobile</th>
						<td><label><input type="checkbox" name="<?php echo esc_attr( $n ); ?>[mobile_only]" value="1" <?php checked( $o['mobile_only'], 1 ); ?>> Sembunyikan di desktop</label></td>
					</tr>
					<tr>
						<th scope="row"><label for="swc_ex">Sembunyikan di ID Halaman</label></th>
						<td>
							<input id="swc_ex" type="text" class="regular-text" name="<?php echo esc_attr( $n ); ?>[exclude_ids]" value="<?php echo esc_attr( $o['exclude_ids'] ); ?>" placeholder="12,45,78">
							<p class="description">ID post/halaman dipisah koma.</p>
						</td>
					</tr>
				</table>
				<?php submit_button(); ?>
			</form>
		</div>
		<?php
	}

	/* ---------------- Frontend ---------------- */

	private function should_show( array $o ): bool {
		if ( ! $o['enabled'] || $o['number'] === '' || is_admin() ) {
			return false;
		}
		if ( $o['exclude_ids'] !== '' && is_singular() ) {
			$ids = array_map( 'intval', explode( ',', $o['exclude_ids'] ) );
			if ( in_array( get_queried_object_id(), $ids, true ) ) {
				return false;
			}
		}
		return true;
	}

	public function front_assets(): void {
		$o = $this->options();
		if ( ! $this->should_show( $o ) ) {
			return;
		}
		$side   = $o['position'] === 'left' ? 'left' : 'right';
		$color  = esc_attr( $o['color'] );
		$mobile = $o['mobile_only'] ? '@media(min-width:769px){.swc-btn{display:none!important}}' : '';

		$css = ".swc-btn{position:fixed;bottom:20px;{$side}:20px;z-index:99999;display:flex;align-items:center;gap:8px;"
			. "background:{$color};color:#fff!important;padding:12px 16px;border-radius:50px;text-decoration:none!important;"
			. "font:600 14px/1 sans-serif;box-shadow:0 4px 12px rgba(0,0,0,.25);transition:transform .2s}"
			. ".swc-btn:hover{transform:scale(1.06)}.swc-btn svg{width:26px;height:26px;fill:#fff}{$mobile}";

		wp_register_style( 'swc-front', false, [], '1.0.0' );
		wp_enqueue_style( 'swc-front' );
		wp_add_inline_style( 'swc-front', $css );
	}

	public function render_button(): void {
		$o = $this->options();
		if ( ! $this->should_show( $o ) ) {
			return;
		}
		$url = add_query_arg(
			[ 'text' => rawurlencode( $o['message'] ) ],
			'https://wa.me/' . $o['number']
		);
		// add_query_arg tidak meng-encode ulang nilai yang sudah di-encode dengan benar
		?>
		<a class="swc-btn" href="<?php echo esc_url( $url ); ?>" target="_blank" rel="noopener noreferrer" aria-label="<?php echo esc_attr( $o['label'] ?: 'WhatsApp' ); ?>">
			<svg viewBox="0 0 32 32" aria-hidden="true"><path d="M16 3C9 3 3.3 8.7 3.3 15.7c0 2.3.6 4.4 1.7 6.3L3 29l7.2-1.9a12.7 12.7 0 0 0 5.8 1.4c7 0 12.7-5.7 12.7-12.7S23 3 16 3zm0 23.2c-1.9 0-3.7-.5-5.3-1.5l-.4-.2-4.3 1.1 1.2-4.2-.3-.4a10.4 10.4 0 1 1 9.1 5.2zm5.7-7.8c-.3-.2-1.9-.9-2.2-1-.3-.1-.5-.2-.7.2-.2.3-.8 1-1 1.2-.2.2-.4.2-.7.1-.3-.2-1.3-.5-2.5-1.5-.9-.8-1.5-1.8-1.7-2.1-.2-.3 0-.5.1-.6l.5-.5c.1-.2.2-.3.3-.5.1-.2 0-.4 0-.5l-1-2.3c-.2-.6-.5-.5-.7-.5h-.6c-.2 0-.5.1-.8.4-.3.3-1 1-1 2.4s1.1 2.8 1.2 3c.2.2 2.1 3.2 5.1 4.5.7.3 1.300.5 1.700.6.7.2 1.400.2 1.900.1.6-.1 1.900-.8 2.100-1.500.3-.7.3-1.400.2-1.500-.1-.2-.3-.2-.6-.4z"/></svg>
			<?php if ( $o['show_label'] && $o['label'] !== '' ) : ?>
				<span><?php echo esc_html( $o['label'] ); ?></span>
			<?php endif; ?>
		</a>
		<?php
	}
}

if ( version_compare( PHP_VERSION, '8.3', '<' ) ) {
	add_action( 'admin_notices', static function (): void {
		echo '<div class="notice notice-error"><p>Simple WA Chat membutuhkan PHP 8.3 atau lebih baru.</p></div>';
	} );
	return;
}

new Simple_WA_Chat();