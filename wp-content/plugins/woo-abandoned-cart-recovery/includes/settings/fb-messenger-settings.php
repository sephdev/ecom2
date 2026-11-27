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

class FB_Messenger_Settings extends Admin_Settings {

	protected static $instance = null;

	public function __construct() {

	}

	public static function get_instance() {

		if ( null == self::$instance ) {
			self::$instance = new self;
		}

		return self::$instance;
	}

	public function setting_page() {
		?>
        <div class="vi-ui bottom attached tab segment tab-admin" data-tab="third">
            <table class="wacv-table">
				<?php
				$this->get_pro_version( __( 'App ID', 'woo-abandoned-cart-recovery' ) );
				$this->get_pro_version( __( 'App secret', 'woo-abandoned-cart-recovery' ) );
				$this->get_pro_version( __( 'Language', 'woo-abandoned-cart-recovery' ) );
				$this->get_pro_version( __( 'Valid OAuth redirected URls:', 'woo-abandoned-cart-recovery' ) );
				$this->get_pro_version( __( 'Callback Webhooks URL', 'woo-abandoned-cart-recovery' ) );
				$this->get_pro_version( __( 'Verify Token', 'woo-abandoned-cart-recovery' ) );
				?>
            </table>

            <table class='wacv-table'>
                <tr>
                    <td class="col-1" valign="top">
                    </td>
                    <td class="col-2">
                        <div class="vi-ui styled accordion wacv-accor">
                            <div class="title">
                                <i class="dropdown icon"></i>
								<?php esc_html_e( 'Config and Submit Facebook app', 'woo-abandoned-cart-recovery' ) ?>
                            </div>
                            <div class="content">
                                <ul>
                                    <li>
                                        <iframe width="560" height="315" src="https://www.youtube.com/embed/LVtyEFMsIzA"
                                                frameborder="0" allow="autoplay; encrypted-media"
                                                allowfullscreen></iframe>
                                    </li>
                                    <li>
										<?php esc_html_e( "1 - ", 'woo-abandoned-cart-recovery' ) ?>
                                        <a target="_blank"
                                           href="https://drive.google.com/file/d/1tOkJddm3rAsm-orfcfUkpKkoAylcnpDT/view?usp=sharing">
											<?php esc_html_e( 'Download attachment file', "woo-abandoned-cart-recovery" ) ?>
                                        </a>
                                    </li>
                                    <li>
										<?php esc_html_e( "2 - Create facebook application at ", 'woo-abandoned-cart-recovery' ) ?>
                                        <a target="_blank" href="https://developers.facebook.com">https://developers.facebook.com</a>
                                    </li>
                                    <li>
										<?php esc_html_e( "3 - At the Dashboard, add apps: Facebook login, Webhooks, Messenger.", 'woo-abandoned-cart-recovery' ) ?>
                                    </li>
                                    <li>
										<?php esc_html_e( "4 -  Go to Settings > Basic. Copy App ID, App secret into App ID, app secret input field above.", 'woo-abandoned-cart-recovery' ) ?>
                                    </li>
                                    <li>
										<?php esc_html_e( "5 - Copy 'Valid OAuth redirected URls:' field to Facebook login > Settings in your app.", 'woo-abandoned-cart-recovery' ) ?>
                                    </li>
                                    <li>
										<?php esc_html_e( "6 - Copy 'Callback Webhooks URL' & 'Verify Token' field to Webhooks > Page.", 'woo-abandoned-cart-recovery' ) ?>
                                    </li>
                                    <li>
										<?php esc_html_e( "7 - Go to Messenger > Settings > Webhooks, click button 'Edit event', select 'messages', 'messaging_postbacks', 'messaging_optins', 'messaging_checkout_updates', 'message_echoes'.", 'woo-abandoned-cart-recovery' ) ?>
                                    </li>
                                    <li>
										<?php esc_html_e( "8 - Click 'Save settings' button.", 'woo-abandoned-cart-recovery' ) ?>
                                    </li>
                                    <li>
										<?php esc_html_e( "9 - Click 'Login Facebook' button.", 'woo-abandoned-cart-recovery' ) ?>
                                    </li>
                                    <li>
										<?php esc_html_e( "10 - Select active page and turn on test mode.", 'woo-abandoned-cart-recovery' ) ?>
                                    </li>
                                    <li>
										<?php esc_html_e( "11 - Add rule to send messages and save settings", 'woo-abandoned-cart-recovery' ) ?>
                                    </li>
                                    <li>
										<?php esc_html_e( "12 - Submit your app to Facebook, see video above", 'woo-abandoned-cart-recovery' ) ?>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </td>
                    <td class="col-3"></td>
                </tr>
            </table>
        </div>
		<?php
	}

	//Messenger rule

	public function send_messenger_rules_settings() {
		$data = self::get_field( 'messenger_rules' );
//		check( Data::get_instance()->params );
		?>
        <tr class="vlt-row vlt-margin-top">

            <td class="vlt-third col-1">
                <label><?php esc_html_e( 'Send to messenger rules', 'woo-abandoned-cart-recovery' ) ?></label>
            </td>

            <td class="vlt-twothird col-2">
                <table class="wacv-messenger-rules-table vi-ui celled table">
                    <thead>
                    <tr>
                        <th class="cols-1"><?php esc_html_e( 'Send after', 'woo-abandoned-cart-recovery' ); ?></th>
                        <th class="cols-2"><?php esc_html_e( 'Unit', 'woo-abandoned-cart-recovery' ); ?></th>
                        <th class="cols-3"><?php esc_html_e( 'Message', 'woo-abandoned-cart-recovery' ); ?></th>
                        <th class="cols-4"><?php esc_html_e( 'Action', 'woo-abandoned-cart-recovery' ); ?></th>
                    </tr>
                    </thead>
                    <tbody class="wacv-table-row-target-mess">
					<?php
					if ( isset( $data['time_to_send'] ) ) {
						$loop = count( $data['time_to_send'] );

						for ( $i = 0; $i < $loop; $i ++ ) { ?>
                            <tr class="wacv-table-row-target-mess" data-index="<?php echo $i ?>">
                                <td class="vlt-padding-small wacv-messenger-time">
                                    <input type="number" name="wacv_params[messenger_rules][time_to_send][]"
                                           class="vlt-input vlt-border vlt-none-shadow vlt-round"
                                           value="<?php echo $data['time_to_send'][ $i ] ?>" min="1">
                                </td>
                                <td class="vlt-padding-small wacv-messenger-unit">
                                    <select name="wacv_params[messenger_rules][unit][]"
                                            class="vlt-input vlt-border vlt-none-shadow vlt-round">
                                        <option value="minutes" <?php echo $data['unit'][ $i ] == 'minutes' ? 'selected' : ''; ?>><?php esc_html_e( 'minutes', 'woo-abandoned-cart-recovery' ); ?></option>
                                        <option value="hours" <?php echo $data['unit'][ $i ] == 'hours' ? 'selected' : ''; ?>><?php esc_html_e( 'hours', 'woo-abandoned-cart-recovery' ); ?></option>
                                    </select>
                                </td>
                                <td class="vlt-padding-small">
                                    <input type="text" value="<?php echo $data['message'][ $i ] ?>"
                                           name="wacv_params[messenger_rules][message][]"
                                           class="vlt-input vlt-border vlt-none-shadow vlt-round">
                                </td>
                                <td align="center" class="vlt-padding-small">
                                    <button class="wacv-delete-messenger-rule vi-ui small icon red button"
                                            type="button">
                                        <i class="trash icon"> </i>
                                    </button>
                                </td>
                            </tr>
						<?php }
					} ?>
                    </tbody>
                </table>
                <button type="button" class="wacv-add-messenger-rule vi-ui small icon green button">
					<?php esc_html_e( 'Add rule', 'woo-abandoned-cart-recovery' ); ?>
                </button>

            </td>
            <td class="col-3"></td>
        </tr>

		<?php
	}
}
