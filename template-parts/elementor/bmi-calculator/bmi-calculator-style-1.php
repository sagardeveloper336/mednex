<?php
/**
 * BMI Calculator — Style 1.
 *
 * @var array $data {
 *     @type string $widget_id               Elementor widget instance ID.
 *     @type bool   $show_header             Whether to render the eyebrow/heading.
 *     @type string $eyebrow                 Eyebrow text.
 *     @type string $heading                 Heading text.
 *     @type string $desc                    Description text.
 *     @type string $heading_tag             Heading HTML tag.
 *     @type string $default_unit            'metric' or 'imperial'.
 *     @type string $metric_units_label      Label for the metric radio option.
 *     @type string $imperial_units_label    Label for the imperial radio option.
 *     @type float  $default_metric_weight   Default weight (kg) prefilled in metric mode.
 *     @type float  $default_metric_height   Default height (cm) prefilled in metric mode.
 *     @type float  $default_imperial_weight Default weight (lb) prefilled in imperial mode.
 *     @type float  $default_imperial_height Default height (decimal ft) prefilled in imperial mode.
 *     @type string $button_text             Calculate button label.
 *     @type string $result_template         Result string with {bmi}/{status} placeholders.
 *     @type string $error_message           Validation error text.
 *     @type string $label_underweight       Status label for BMI < 18.5.
 *     @type string $label_normal            Status label for BMI 18.5–24.9.
 *     @type string $label_overweight        Status label for BMI 25–29.9.
 *     @type string $label_obese             Status label for BMI >= 30.
 * }
 *
 * @package mednex
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$field_labels = array(
	'metric'   => array(
		'weight' => esc_html__( 'Weight (kg)', 'mednex' ),
		'height' => esc_html__( 'Height (cm)', 'mednex' ),
	),
	'imperial' => array(
		'weight' => esc_html__( 'Weight (lb)', 'mednex' ),
		'height' => esc_html__( 'Height (ft, e.g. 5.6)', 'mednex' ),
	),
);

$defaults = array(
	'metric'   => array(
		'weight' => $data['default_metric_weight'],
		'height' => $data['default_metric_height'],
	),
	'imperial' => array(
		'weight' => $data['default_imperial_weight'],
		'height' => $data['default_imperial_height'],
	),
);

$status_labels = array(
	'underweight' => $data['label_underweight'],
	'normal'      => $data['label_normal'],
	'overweight'  => $data['label_overweight'],
	'obese'       => $data['label_obese'],
);

$unit_name   = 'mednex-bmi-unit-' . $data['widget_id'];
$heading_tag = $data['heading_tag'];
$is_imperial = 'imperial' === $data['default_unit'];
?>
<div
	class="mednex-bmi-calculator mednex-bmi-calculator-style-1"
	data-mednex-bmi-calculator
	data-default-unit="<?php echo esc_attr( $data['default_unit'] ); ?>"
	data-field-labels='<?php echo esc_attr( wp_json_encode( $field_labels ) ); ?>'
	data-defaults='<?php echo esc_attr( wp_json_encode( $defaults ) ); ?>'
	data-status-labels='<?php echo esc_attr( wp_json_encode( $status_labels ) ); ?>'
	data-result-template="<?php echo esc_attr( $data['result_template'] ); ?>"
	data-error-message="<?php echo esc_attr( $data['error_message'] ); ?>"
>
	<?php if ( $data['show_header'] && ( $data['eyebrow'] || $data['heading'] || $data['desc'] ) ) : ?>
		<div class="mednex-bmi-calculator-header">
			<?php if ( $data['eyebrow'] ) : ?>
				<span class="mednex-bmi-calculator-eyebrow"><?php echo esc_html( $data['eyebrow'] ); ?></span>
			<?php endif; ?>
			<?php if ( $data['heading'] ) : ?>
				<<?php echo tag_escape( $heading_tag ); ?> class="mednex-bmi-calculator-heading <?php echo esc_attr( mednex_heading_animation_class( $data['heading_animation'] ) ); ?>"><?php echo esc_html( $data['heading'] ); ?></<?php echo tag_escape( $heading_tag ); ?>>
			<?php endif; ?>
			<?php if ( $data['desc'] ) : ?>
				<div class="mednex-bmi-calculator-desc"><?php echo esc_html( $data['desc'] ); ?></div>
			<?php endif; ?>
		</div>
	<?php endif; ?>

	<div class="mednex-bmi-calculator-units" role="radiogroup" aria-label="<?php esc_attr_e( 'Unit System', 'mednex' ); ?>">
		<label>
			<input type="radio" name="<?php echo esc_attr( $unit_name ); ?>" value="metric" <?php checked( ! $is_imperial ); ?>>
			<span><?php echo esc_html( $data['metric_units_label'] ); ?></span>
		</label>
		<label>
			<input type="radio" name="<?php echo esc_attr( $unit_name ); ?>" value="imperial" <?php checked( $is_imperial ); ?>>
			<span><?php echo esc_html( $data['imperial_units_label'] ); ?></span>
		</label>
	</div>

	<div class="mednex-bmi-calculator-fields">
		<input
			type="number"
			class="mednex-bmi-calculator-input"
			data-field="weight"
			min="0"
			step="0.1"
			inputmode="decimal"
			value="<?php echo esc_attr( $defaults[ $data['default_unit'] ]['weight'] ); ?>"
			placeholder="<?php echo esc_attr( $field_labels[ $data['default_unit'] ]['weight'] ); ?>"
			aria-label="<?php echo esc_attr( $field_labels[ $data['default_unit'] ]['weight'] ); ?>"
		>
		<input
			type="number"
			class="mednex-bmi-calculator-input"
			data-field="height"
			min="0"
			step="0.1"
			inputmode="decimal"
			value="<?php echo esc_attr( $defaults[ $data['default_unit'] ]['height'] ); ?>"
			placeholder="<?php echo esc_attr( $field_labels[ $data['default_unit'] ]['height'] ); ?>"
			aria-label="<?php echo esc_attr( $field_labels[ $data['default_unit'] ]['height'] ); ?>"
		>
	</div>

	<button type="button" class="mednex-bmi-calculator-btn"><?php echo esc_html( $data['button_text'] ); ?></button>

	<div class="mednex-bmi-calculator-result" aria-live="polite"></div>
</div>
