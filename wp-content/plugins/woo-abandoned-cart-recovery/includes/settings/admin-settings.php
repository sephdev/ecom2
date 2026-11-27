<?php
/**
 * Created by PhpStorm.
 * User: Villatheme-Thanh
 * Date: 29-03-19
 * Time: 8:44 AM
 */

namespace WACV\Inc\Settings;

use WACV\Inc\Data;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Admin_Settings {

	public static $params;

	protected static $instance = null;

	public function __construct() {
		add_action( 'admin_init', array( $this, 'save_params' ), 1 );
		add_action( 'admin_menu', array( $this, 'admin_menu_page' ), 40 );
	}

	public static function get_instance() {

		if ( null == self::$instance ) {
			self::$instance = new self;
		}

		return self::$instance;
	}

	public function admin_menu_page() {
		add_submenu_page(
			'wacv_sections',
			__( 'Settings', 'woo-abandoned-cart-recovery' ),
			__( 'Settings', 'woo-abandoned-cart-recovery' ),
			apply_filters( 'wacv_change_role', 'manage_options' ),
			'wacv_settings',
			array( $this, 'display_settings' )
		);
	}

	public function display_settings() {
		do_action( 'wacv_before_settings' );
		?>
        <div id="wacv-admin-settings">
            <div class="wacv-header">
                <h1 class="vi-ui header"><?php esc_html_e( 'Settings', 'woo-abandoned-cart-recovery' ) ?></h1>
            </div>

            <div id="wacv-settings-container">
                <form class="vi-ui form" method="post">
					<?php echo ent2ncr( self::set_nonce() ); ?>
                    <div class="vi-ui top attached tabular menu">
                        <a class="active item" data-tab="first">
							<?php esc_html_e( 'General', 'woo-abandoned-cart-recovery' ) ?>
                        </a>
                        <a class="item" data-tab="second">
							<?php esc_html_e( 'Email', 'woo-abandoned-cart-recovery' ) ?>
                        </a>
                        <a class="item" data-tab="third">
							<?php esc_html_e( 'Facebook messenger', 'woo-abandoned-cart-recovery' ) ?>
                        </a>
                        <a class="item" data-tab="fourth">
							<?php esc_html_e( 'SMS', 'woo-abandoned-cart-recovery' ) ?>
                        </a>
                        <a class="item" data-tab="fifth">
							<?php esc_html_e( 'Email popup', 'woo-abandoned-cart-recovery' ) ?>
                        </a>
                    </div>
					<?php
					General_Settings::get_instance()->setting_page();
					Email_Settings::get_instance()->setting_page();
					FB_Messenger_Settings::get_instance()->setting_page();
					SMS_Settings::get_instance()->setting_page();
					Email_Popup_Settings::get_instance()->setting_page();
					?>
                    <div class="">
                        <button type="submit" class="vi-ui button labeled icon primary wacv-btn wacv-save-settings"
                                name="action" value="save_params">
                            <i class="send icon"></i>
							<?php esc_html_e( 'Save settings', 'woo-abandoned-cart-recovery' ) ?>
                        </button>

                    </div>
                </form>
            </div>
        </div>
		<?php
		do_action( 'villatheme_support_woo-abandoned-cart-recovery', get_current_screen()->id );
	}

	protected static function set_nonce() {
		return wp_nonce_field( 'woo_abandoned_settings', '_woo_abandoned_cart_nonce' );
	}

	public function get_option_for_select( $filed ) {
		$options = array();
		$include = self::get_field( $filed );

		if ( is_array( $include ) && count( $include ) > 0 ) {
			$products = wc_get_products( array( 'include' => $include ) );
			foreach ( $products as $product ) {
				$options[ $product->get_id() ] = $product->get_name();
			}
		}

		return $options;
	}

	public static function get_field( $field ) {

		if ( ! self::$params ) {
			self::$params = Data::get_params();
		}

		return self::$params[ $field ];
	}

	public function get_categories() {
		$option = array();
		$args   = array(
			'taxonomy'   => "product_cat",
			'hide_empty' => 0,
			'orderby'    => 'name',
		);

		$categories = get_terms( $args );
		if ( count( $categories ) > 0 ) {
			foreach ( $categories as $category ) {
				$option[ $category->term_id ] = $category->name;
			}
		}

		return $option;
	}

	public function text_option( $field_name, $label = '', $units = '', $multi = false ) {
		$set_name = $this->set_field( $field_name, $multi );
//		$set_unit = $this->set_field( $field_name . '_unit', $multi );
		$class = 'wacv-' . str_replace( '_', '-', $field_name );
		$col   = ! empty( $units ) ? 9 : 12;
		?>
        <tr>
            <td class="col-1">
                <label class=""><?php esc_html_e( $label ) ?></label>
            </td>
            <td class="col-2">
                <div>
                    <input type="text"
                           name="<?php echo $set_name ?>"
                           value="<?php echo esc_html( stripslashes( self::get_field( $field_name ) ) ) ?>"
                           class="<?php echo $class ?> vlt-input vlt-border vlt-none-shadow vlt-round ">
                </div>
            </td>
            <td class="col-3"></td>
        </tr>
		<?php
	}

	public function set_field( $name, $multi = false ) {
		return $multi ? "wacv_params[$name][]" : "wacv_params[$name]";
	}

	public function text_option_read_only( $value, $label = '', $name = '', $class = '', $sub_icon = '', $tooltip = '', $multi = false ) {
		?>
        <tr>
            <td class="col-1">
                <label class=""><?php esc_html_e( $label ) ?></label>
            </td>
            <td class="col-2">
                <div class="wacv-input-readonly-block">

                    <input type="text" value="<?php echo $value ?>" readonly="readonly"
                           class="wacv-readonly <?php echo $class . '-input' ?>"
						<?php if ( $name )
							echo "name='wacv_params[$name]'" ?> >
                    <span class="wacv-copy-icon">
                        <i class="copy outline icon"></i>
                    </span>


                </div>
            </td>
            <td class="col-3">
				<?php if ( $sub_icon ) { ?>
                    <span class="wacv-suffix-icon <?php echo $class ?>" data-tooltip="<?php echo $tooltip ?>">
                             <i class="<?php echo $sub_icon ?> icon"></i>
                        </span>
				<?php } ?>
            </td>
        </tr>
		<?php
	}

	public function number_option( $field_name, $label = '', $explain = '', $units = '', $multi = false, $min = 1, $max = 1000, $required = true ) {
		$set_name = $this->set_field( $field_name, $multi );
		$set_unit = $this->set_field( $field_name . '_unit', $multi );
		$class    = 'wacv-' . str_replace( '_', '-', $field_name );
		$col      = ! empty( $units ) ? 11 : 12;
		?>
        <tr>
            <td class="col-1">
                <label><?php esc_html_e( $label ) ?></label>
				<?php if ( $explain )
					echo '<span class="wacv-explain-group" data-tooltip="' . $explain . '" data-variation="wide"><i class="question circle icon "></i></span>' ?>
            </td>
            <td class="col-2">
                <div class="vlt-col s<?php echo $col ?>">
                    <input type="number" <?php echo $required ? 'required' : '' ?>
                           min="<?php echo $min ?>" max="<?php echo $max ?>"
                           name="<?php echo $set_name ?>"
                           value="<?php echo( self::get_field( $field_name ) ) ?>"
                           class="<?php echo $class ?>">
                </div>

            </td>
            <td>
                <div>
					<?php
					if ( ! empty( $units ) && is_array( $units ) ) {
						echo "<select name='$set_unit' class='wacv-unit'>";
						foreach ( $units as $unit ) {
							$selected = self::get_field( $field_name . '_unit' ) == $unit ? 'selected' : '';
							echo "<option $selected >$unit</option>";
						}
						echo "</select>";
					} elseif ( ! empty( $units ) ) {
						echo "<div type='text' class='wacv-unit'>$units</div>";
					}
					?>
                </div>
            </td>
        </tr>
		<?php
	}

	public function textarea_option( $field_name, $label = '', $unit = '', $multi = false ) {
		$set_name = $this->set_field( $field_name, $multi );
		$class    = 'wacv-' . str_replace( '_', '-', $field_name );
		?>
        <div>
            <div>
                <label><?php esc_html_e( $label ) ?></label>
            </div>
            <div>
                <div>
                    <textarea rows="3" class="<?php echo $class ?> vlt-textarea vlt-none-shadow vlt-round vlt-border"
                              name="<?php echo $set_name ?>"><?php echo( self::get_field( $field_name ) ) ?></textarea>
                </div>
                <div><?php echo $unit ?><span> </span></div>
            </div>
        </div>
		<?php
	}

	public function select_option( $field_name, $option = array(), $label = '', $units = '', $multi = false ) {
		$set_name = $this->set_field( $field_name, $multi );
		$class    = 'wacv-' . str_replace( '_', '-', $field_name );
		$col      = ! empty( $units ) ? 9 : 12;

		?>
        <tr>
            <td class="col-1">
                <label><?php esc_html_e( $label ) ?></label>
            </td>
            <td class="col-2">
                <div>
                    <select <?php echo $multi ? 'multiple' : '' ?>
                            class="<?php echo $class ?>"
                            name="<?php echo $set_name ?>">
						<?php
						if ( count( $option ) > 0 && is_array( $option ) ) {
							foreach ( $option as $value => $view ) {
								if ( is_array( self::get_field( $field_name ) ) ) {
									$selected = in_array( $value, self::get_field( $field_name ) ) ? 'selected' : '';
								} else {
									$selected = self::get_field( $field_name ) == $value ? 'selected' : '';
								}
								echo "<option value='$value' $selected>$view</option>";
							}
						} ?>
                    </select>
                </div>
            </td>
            <td class="col-3"></td>
        </tr>
		<?php
	}

	public function checkbox_option( $field_name, $label = '', $explain = '', $subffix = '' ) {
		$set_name = $this->set_field( $field_name );
		$class    = 'wacv-' . str_replace( '_', '-', $field_name );
		?>
        <tr class="">
            <td class="col-1">
                <label><?php esc_html_e( $label ) ?> </label>
				<?php if ( $explain )
					echo '<span class="wacv-explain-group" data-tooltip="' . $explain . '" data-variation="wide"><i class="question circle icon "></i></span>' ?>
            </td>
            <td class="col-2">
                <div class="vi-ui toggle checkbox">
                    <input type="checkbox" <?php checked( self::get_field( $field_name ), 1 ) ?>
                           value="1"
                           name="<?php echo $set_name ?>"
                           class="<?php echo $class ?>">
                    <label><?php esc_html_e( $subffix ) ?></label>
                </div>
            </td>
            <td class="col-3"></td>
        </tr>
		<?php
	}

	public function color_field( $field_name, $label = '', $explain = '', $suffix = '' ) {
		$set_name = $this->set_field( $field_name );
		$class    = 'wacv-' . str_replace( '_', '-', $field_name );
		?>
        <tr class="">
            <td class="col-1">
                <label><?php esc_html_e( $label ) ?> </label>
				<?php if ( $explain )
					echo '<span class="wacv-explain-group" data-tooltip="' . $explain . '" data-variation="wide"><i class="question circle icon "></i></span>' ?>
            </td>
            <td class="col-2">
                <div class="">
                    <input type="text" value="<?php echo( self::get_field( $field_name ) ) ?>"
                           name="<?php echo $set_name ?>"
                           class="<?php echo $class ?> wacv-color-picker">
                    <label><?php esc_html_e( $suffix ) ?></label>
                </div>
            </td>
            <td class="col-3"></td>
        </tr>
		<?php
	}

	public function template_popup( $field_name, $label = '', $explain = '', $suffix = '' ) {
		$set_name = $this->set_field( $field_name );
		$class    = 'wacv-' . str_replace( '_', '-', $field_name );
		$value    = self::get_field( $field_name );
		?>
        <tr class="">
            <td class="col-1">
                <label><?php esc_html_e( $label ) ?> </label>
				<?php if ( $explain )
					echo '<span class="wacv-explain-group" data-tooltip="' . $explain . '" data-variation="wide"><i class="question circle icon "></i></span>' ?>
            </td>
            <td class="col-2">
                <table class="<?php echo $class ?>">
                    <tr>
                        <td>
                            <div class="wacv-select-popup-temp <?php echo $value == 'template-1' ? 'selected' : ''; ?>">
                                <div class="template-1">
                                    <p class="title">Title</p>
                                    <p class="desc">Description</p>
                                    <p class="email">Email</p>
                                    <p class="atc-btn">Add to Cart</p>
                                </div>
                                <input type="radio" value="template-1" name="<?php echo $set_name ?>"
                                       class="<?php echo $class . '-input' ?>" <?php checked( $value, 'template-1' ) ?>>
                            </div>
                        </td>
                        <td>
                            <div class="wacv-select-popup-temp <?php echo $value == 'template-2' ? 'selected' : ''; ?>">
                                <div class="template-2">
                                    <p class="title">Title</p>
                                    <p class="desc">Description</p>
                                    <div style="display: flex">
                                        <p class="email">Email</p>
                                        <p class="atc-btn">Add to Cart</p>
                                    </div>
                                </div>
                                <input type="radio" value="template-2" name="<?php echo $set_name ?>"
                                       class="<?php echo $class . '-input' ?>" <?php checked( $value, 'template-2' ) ?>>
                            </div>
                        </td>
                        <label><?php esc_html_e( $suffix ) ?></label>
                    </tr>
                </table>
            </td>
            <td class="col-3"></td>
        </tr>

		<?php
	}

	public function get_pro_version( $title ) {
		?>
        <tr>
            <td class="col-1">
                <label class=""><?php esc_html_e( $title ) ?></label>
            </td>
            <td class="col-2">
                <a href="<?php echo esc_url( WACV_PRO_URL ) ?>" class="vi-ui button"
                   style=" color:white;background-color: #a2a2a2" target="_blank">
					<?php esc_html_e( 'Unlock this feature', 'woo-abandoned-cart-recovery' ) ?>
                </a>
            </td>
            <td class="col-3"></td>
        </tr>
		<?php
	}

	public function save_params() {
		if ( isset( $_POST['wacv_params'] ) ) {
			if ( ! wp_verify_nonce( $_POST['_woo_abandoned_cart_nonce'], 'woo_abandoned_settings' ) ) {
				return;
			}
			if ( ! current_user_can( 'manage_options' ) ) { //apply_filters( 'wacv_change_role',
				wp_safe_redirect( $_POST['_wp_http_referer'] );
				exit;
			}

			$data     = wc_clean( $_POST['wacv_params'] );
			$new_data = array();

			if ( isset( $data['email_rules'] ) ) {
				$email_rule = $data['email_rules'];

				$count = count( $email_rule['time_to_send'] );
				for ( $i = 0; $i < $count; $i ++ ) {
					$email_rule['sort'] [ $i ] = intval( $email_rule['time_to_send'] [ $i ] ) * intval( Data::get_instance()->case_unit( $email_rule['unit'] [ $i ] ) );
				}

				asort( $email_rule['sort'] );
				$j             = 1;
				$email_fn_rule = array();

				foreach ( $email_rule['sort'] as $k => $v ) {
					$email_fn_rule['send_time'][]    = $j;
					$email_fn_rule['time_to_send'][] = $email_rule['time_to_send'] [ $k ];
					$email_fn_rule['unit'][]         = $email_rule['unit'] [ $k ];
					$email_fn_rule['template'][]     = $email_rule['template'] [ $k ];
					$j ++;
				}

				$new_data['email_rules'] = $email_fn_rule;
			}


			if ( isset( $data['messenger_rules'] ) ) {
				$messenger_rules = $data['messenger_rules'];

				$count = count( $messenger_rules['time_to_send'] );
				for ( $i = 0; $i < $count; $i ++ ) {
					$messenger_rules['sort'] [ $i ] = intval( $messenger_rules['time_to_send'] [ $i ] ) * Data::get_instance()->case_unit( $messenger_rules['unit'] [ $i ] );
				}

				asort( $messenger_rules['sort'] );
				$j                 = 1;
				$messenger_fn_rule = array();

				foreach ( $messenger_rules['sort'] as $k => $v ) {
					$messenger_fn_rule['send_time'][]    = $j;
					$messenger_fn_rule['time_to_send'][] = $messenger_rules['time_to_send'] [ $k ];
					$messenger_fn_rule['unit'][]         = $messenger_rules['unit'] [ $k ];
					$messenger_fn_rule['message'][]      = $messenger_rules['message'] [ $k ];
					$j ++;
				}

				$new_data['messenger_rules'] = $messenger_fn_rule;
			}

			$data = ( wp_parse_args( $new_data, $data ) );

			update_option( 'wacv_params', $data );
			Data::$params = '';
		}
	}
}
