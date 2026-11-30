<?php
/**
 * Customizer control: a grouped list of Google Fonts.
 *
 * @package SmokyTheme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * A select element with the fonts grouped by category.
 */
class SmokyTheme_Font_Control extends WP_Customize_Control {

	/**
	 * Control type.
	 *
	 * @var string
	 */
	public $type = 'smokytheme_font';

	/**
	 * Fonts shown first.
	 *
	 * @var string[]
	 */
	private $popular = array( 'Inter', 'Roboto', 'Open Sans', 'Montserrat', 'Lato', 'Poppins', 'Noto Sans', 'Raleway', 'Rubik', 'Oswald', 'Lora', 'Merriweather', 'Playfair Display', 'Noto Serif' );

	/**
	 * Prints the control.
	 */
	public function render_content() {
		$catalog    = SmokyTheme_Fonts::catalog();
		$categories = SmokyTheme_Fonts::categories();
		$groups     = array();

		foreach ( $catalog as $family => $data ) {
			$groups[ $data[0] ][] = $family;
		}
		?>
		<label>
			<span class="customize-control-title"><?php echo esc_html( $this->label ); ?></span>
			<select <?php $this->link(); ?>>
				<option value="system" <?php selected( $this->value(), 'system' ); ?>><?php esc_html_e( 'System font (fastest)', 'smokytheme' ); ?></option>
				<optgroup label="<?php esc_attr_e( 'Popular', 'smokytheme' ); ?>">
					<?php foreach ( $this->popular as $family ) : ?>
						<?php if ( isset( $catalog[ $family ] ) ) : ?>
							<option value="<?php echo esc_attr( $family ); ?>" <?php selected( $this->value(), $family ); ?>><?php echo esc_html( $family ); ?></option>
						<?php endif; ?>
					<?php endforeach; ?>
				</optgroup>
				<?php foreach ( $categories as $code => $label ) : ?>
					<?php if ( ! empty( $groups[ $code ] ) ) : ?>
						<optgroup label="<?php echo esc_attr( $label ); ?>">
							<?php foreach ( $groups[ $code ] as $family ) : ?>
								<option value="<?php echo esc_attr( $family ); ?>" <?php selected( $this->value(), $family ); ?>><?php echo esc_html( $family ); ?></option>
							<?php endforeach; ?>
						</optgroup>
					<?php endif; ?>
				<?php endforeach; ?>
			</select>
		</label>
		<?php
	}
}
