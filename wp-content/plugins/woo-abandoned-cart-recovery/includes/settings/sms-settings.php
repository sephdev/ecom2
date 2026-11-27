<?php
/**
 * Created by PhpStorm.
 * User: Villatheme-Thanh
 * Date: 08-06-19
 * Time: 2:35 PM
 */

namespace WACV\Inc\Settings;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class SMS_Settings extends Admin_Settings {

	protected static $instance = null;

	public static function get_instance() {

		if ( null == self::$instance ) {
			self::$instance = new self;
		}

		return self::$instance;
	}

	public function setting_page() {
		?>
        <div class="vi-ui bottom attached tab segment tab-admin" data-tab="fourth">
            <h4><?php esc_html_e( 'Routee config', 'woo-abandoned-cart-recovery' ) ?></h4>
            <table class="wacv-table">
				<?php
				$this->get_pro_version( __( 'App ID', 'woo-abandoned-cart-recovery' ) );
				$this->get_pro_version( __( 'App secret', 'woo-abandoned-cart-recovery' ) );
				?>
            </table>

            <h4><?php esc_html_e( 'Bitly config', 'woo-abandoned-cart-recovery' ) ?></h4>
            <table class="wacv-table">
				<?php
				$this->get_pro_version( __( 'Access token', 'woo-abandoned-cart-recovery' ) );
				?>
                <tr>
                    <td class="col-1" valign="top">
                    </td>
                    <td class="col-2">
                        <div class="vi-ui styled accordion wacv-accor">
                            <div class="title">
                                <i class="dropdown icon"></i>
								<?php esc_html_e( 'Config guide', 'woo-abandoned-cart-recovery' ) ?>
                            </div>
                            <div class="content">
                                <ul>
                                    <li><?php _e( '1. Create a routee\'s account at ', 'woo-abandoned-cart-recovery' ) ?>
                                        <a href="https://www.routee.net/">https://www.routee.net/</a></li>
                                    <li><?php _e( '2. Login routee\'s account ', 'woo-abandoned-cart-recovery' ) ?></li>
                                    <li><?php _e( '3. Copy app id & app secret to input fields above', 'woo-abandoned-cart-recovery' ) ?></li>
                                    <!--                                    <li><img width="100%" src="-->
									<?php //echo WACV_IMAGES . 'routee-guide.jpg' ?><!--"></li>-->
                                    <li><?php _e( '4. Create an bitly\'s account at ', 'woo-abandoned-cart-recovery' ) ?>
                                        <a href="https://bitly.com/">https://bitly.com/</a></li>
                                    <li><?php _e( '5. Login bitly\'s account ', 'woo-abandoned-cart-recovery' ) ?></li>
                                    <li><?php _e( '6. Go to Settings > Edit profile > Generic Access Token, enter your password & click \'Generate Token\' ', 'woo-abandoned-cart-recovery' ) ?></li>
                                    <li><?php _e( '7. Copy your access token to access token field & save settings', 'woo-abandoned-cart-recovery' ) ?></li>
                                </ul>
                            </div>
                        </div>
                    </td>
                </tr>
            </table>
            <hr>

            <h4><?php esc_html_e( 'SMS for Abandoned Cart', 'woo-abandoned-cart-recovery' ) ?></h4>
            <table class="wacv-table">
				<?php
				$this->get_pro_version( __( 'Enable', 'woo-abandoned-cart-recovery' ) );
				?>
            </table>
            <hr>

            <h4><?php esc_html_e( 'SMS for Abandoned Order', 'woo-abandoned-cart-recovery' ) ?></h4>
            <table class="wacv-table">
				<?php
				$this->get_pro_version( __( 'Enable', 'woo-abandoned-cart-recovery' ) );
				$this->get_pro_version( __( 'Order status', 'woo-abandoned-cart-recovery' ) );
				?>
            </table>
        </div>
		<?php
	}

	//Messenger rule


}
