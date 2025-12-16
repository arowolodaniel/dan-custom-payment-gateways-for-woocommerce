<?php
/**
 * DAN Custom Payment Gateways for WooCommerce - Upgrade options class
 *
 * @version 1.0.0
 * @since   1.0.0
 * @author  DAN
 * @package dan-cpgw
 */

if (!defined('ABSPATH')) {
	exit; // Exit if accessed directly.
}

if (!class_exists('Alg_WC_Custom_Payment_Upgrades')):

	/**
	 * Input Fields Class.
	 */
	class Alg_WC_Custom_Payment_Upgrades
	{

		/**
		 * Constructor.
		 *
		 * @version 2.1.0
		 * @since   2.1.0
		 */
		public function __construct()
		{
			add_action('admin_init', array($this, 'save_options'));

			add_action('admin_notices', array($this, 'show_review_notice'));

			add_action('wp_ajax_cpgw_dismiss_review_notice', array($this, 'cpgw_dismiss_review_notice'));

			add_action('alg_cpg_upgrade_content', array($this, 'show_content'));
		}

		public function save_options()
		{
			if (!get_option('img_cpg_install_date')) {
				update_option('img_cpg_install_date', current_time('timestamp'));
			}

			if (!get_option('img_cpg_orders')) {
				update_option('img_cpg_orders', 0);
			}
		}

		public function show_review_notice()
		{
			if (!current_user_can('manage_options')) {
				return;
			}

			if (isset($_GET['page']) && ('wc-orders' === $_GET['page'] || 'wc-settings' === $_GET['page'])) {
				// Skip if already dismissed
				if (get_option('cpgw_review_notice_dismissed')) {
					return;
				}

				if (get_option('img_cpg_orders', 0) < 10) {
					return;
				}

				$nonce = wp_create_nonce('cpgw_dismiss_notice_nonce');

				?>

				<div class="notice notice-success is-dismissible cpgw-review-notice">
					<p>
						🎉 <strong>Congratulations!</strong> You have successfully received 10 orders using <strong>Custom Payment Gateways
							for WooCommerce</strong> 🎉<br><br>
						We hope it has been helpful! Would you consider taking a moment to <a
							href="https://wordpress.org/support/plugin/custom-payment-gateways-woocommerce/reviews/?rate=5#new-post"
							target="_blank">leave us a 5-star review</a>?<br>
						Your feedback keeps us going 💖
					</p>
				</div>
				<script>
					(function ($) {
						$(document).on('click', '.cpgw-review-notice .notice-dismiss', function () {
							$.post(ajaxurl, {
								action: 'cpgw_dismiss_review_notice',
								_nonce: '<?php echo esc_js($nonce); ?>'
							});
						});
					})(jQuery);
				</script>

				<?php
			}
		}

		public function cpgw_dismiss_review_notice()
		{
			if (!isset($_POST['_nonce']) || !wp_verify_nonce($_POST['_nonce'], 'cpgw_dismiss_notice_nonce')) {
				wp_send_json_error('Invalid nonce', 403);
			}

			if (!current_user_can('manage_options')) {
				wp_send_json_error('Unauthorized', 403);
			}

			update_option('cpgw_review_notice_dismissed', 1);
			wp_send_json_success('Notice dismissed');
		}

		public function show_content()
		{
			?>
			<div class="cpgw-upgrade-page">
				<h1>🎉 DAN Custom Payment Gateways for WooCommerce</h1>
				<p>Thank you for using DAN Custom Payment Gateways for WooCommerce!</p>

				<h2>✨ Features Included</h2>
				<ul>
					<li>✅ Unlimited Custom Payment Gateways (up to 50)</li>
					<li>✅ Unlimited Custom Fields per Gateway (up to 20)</li>
					<li>✅ Unlimited Fees per Gateway (up to 20)</li>
					<li>✅ Conditional logic based on Order amount</li>
					<li>✅ Shipping Method Conditions</li>
					<li>✅ Custom Icons</li>
					<li>✅ Default Order Status</li>
					<li>✅ And much more...</li>
				</ul>

				<h2>📚 Support</h2>
				<p>For support, feature requests, or bug reports, please visit:</p>
				<p><a href="https://github.com/arowolodaniel/dan-custom-payment-gateways-for-wooCommerce" target="_blank"
						class="button button-primary">GitHub Repository →</a></p>
			</div>
			<style>
				.cpgw-upgrade-page {
					max-width: 1080px;
					padding: 20px 0;
				}

				.cpgw-upgrade-page ul {
					list-style: none;
					padding-left: 0;
				}

				.cpgw-upgrade-page li {
					padding: 8px 0;
					font-size: 16px;
				}

				.woocommerce-save-button {
					display: none;
				}
			</style>
			<?php
		}

	}

endif;

return new Alg_WC_Custom_Payment_Upgrades();