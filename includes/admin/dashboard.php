<?php
/**
 * Dashboard of DigiFusion: where to change the site, the plugins that go with the theme, help.
 *
 * @package DigiFusion
 */

defined( 'ABSPATH' ) || exit;

// phpcs:disable WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound -- Template included from a method: its variables are local.

$dashboard = DigiFusion_Dashboard::get_instance();
$has_pro   = function_exists( 'digifusion_has_pro_access' ) && digifusion_has_pro_access();
$actions   = array(
	array(
		'title' => __( 'Colors, fonts and layout', 'digifusion' ),
		'text'  => __( 'Pick the colors, the fonts and the widths that every page of the site uses.', 'digifusion' ),
		'url'   => admin_url( 'customize.php' ),
	),
	array(
		'title' => __( 'Site identity', 'digifusion' ),
		'text'  => __( 'Set the logo, the site title, the tagline and the icon of the browser tab.', 'digifusion' ),
		'url'   => admin_url( 'customize.php?autofocus[section]=title_tagline' ),
	),
	array(
		'title' => __( 'Menus', 'digifusion' ),
		'text'  => __( 'Choose the links of the header menu and where each menu appears.', 'digifusion' ),
		'url'   => admin_url( 'nav-menus.php' ),
	),
);
if ( $has_pro ) {
	$actions[] = array(
		'title' => __( 'Site Builder', 'digifusion' ),
		'text'  => __( 'Design the header, the footer and the templates of archives, posts and shop pages with blocks.', 'digifusion' ),
		'url'   => admin_url( 'edit.php?post_type=digi_builder' ),
	);
}
$plugins = array(
	'digiblocks'   => __( 'Describe your site and its agent builds the pages with blocks you can change by hand.', 'digifusion' ),
	'digicommerce' => __( 'Sell digital products, services and courses from your own WordPress site.', 'digifusion' ),
);
$states  = array(
	'active'        => __( 'Active', 'digifusion' ),
	'inactive'      => __( 'Installed, not active', 'digifusion' ),
	'not_installed' => __( 'Not installed', 'digifusion' ),
);
$config  = $dashboard->get_plugins();
?>
<div class="digifusion-sheet">
	<div class="digifusion-sheet-body">
		<section class="digifusion-sheet-section">
			<h2><?php esc_html_e( 'Shape your site', 'digifusion' ); ?></h2>
			<p class="description"><?php esc_html_e( 'Most changes happen in the Customizer, which shows the site as you change it.', 'digifusion' ); ?></p>
			<ul class="digifusion-list">
				<?php foreach ( $actions as $action ) : ?>
					<li>
						<div>
							<h3><?php echo esc_html( $action['title'] ); ?></h3>
							<p><?php echo esc_html( $action['text'] ); ?></p>
						</div>
						<a class="digifusion-button-secondary" href="<?php echo esc_url( $action['url'] ); ?>"><?php esc_html_e( 'Open', 'digifusion' ); ?></a>
					</li>
				<?php endforeach; ?>
			</ul>
		</section>

		<section class="digifusion-sheet-section">
			<h2><?php esc_html_e( 'Plugins made for DigiFusion', 'digifusion' ); ?></h2>
			<p class="description"><?php esc_html_e( 'Both are free on WordPress.org and take the colors and fonts of the theme.', 'digifusion' ); ?></p>
			<ul class="digifusion-list">
				<?php
				foreach ( $plugins as $key => $text ) :
					$state = $dashboard->get_plugin_status( $key );
					?>
					<li>
						<div>
							<h3><?php echo esc_html( $config[ $key ]['name'] ); ?></h3>
							<p><?php echo esc_html( $text ); ?></p>
						</div>
						<div class="digifusion-list-action">
							<span class="digifusion-plugin-state" data-plugin-state><?php echo esc_html( $states[ $state ] ); ?></span>
							<?php if ( 'not_installed' === $state && current_user_can( 'install_plugins' ) ) : ?>
								<button type="button" class="digifusion-button-secondary" data-plugin="<?php echo esc_attr( $key ); ?>" data-plugin-action="install"><?php esc_html_e( 'Install', 'digifusion' ); ?></button>
							<?php elseif ( 'inactive' === $state && current_user_can( 'activate_plugins' ) ) : ?>
								<button type="button" class="digifusion-button-secondary" data-plugin="<?php echo esc_attr( $key ); ?>" data-plugin-action="activate"><?php esc_html_e( 'Activate', 'digifusion' ); ?></button>
							<?php else : ?>
								<a class="digifusion-button-secondary" href="<?php echo esc_url( $config[ $key ]['learn_more_url'] ); ?>" target="_blank" rel="noopener noreferrer"><?php esc_html_e( 'Learn more', 'digifusion' ); ?></a>
							<?php endif; ?>
						</div>
					</li>
				<?php endforeach; ?>
			</ul>
			<p class="digifusion-list-message" data-plugin-message role="status" hidden></p>
		</section>

		<?php if ( ! $dashboard->is_digifusion_pro_active() && ! get_user_meta( get_current_user_id(), 'digifusion_hide_upgrade', true ) ) : ?>
			<aside class="digifusion-upgrade" aria-label="<?php esc_attr_e( 'DigiFusion Pro', 'digifusion' ); ?>">
				<p class="digifusion-upgrade-title"><?php esc_html_e( 'DigiFusion Pro', 'digifusion' ); ?></p>
				<p><?php esc_html_e( 'For sites that want to build their own header, footer and shop pages.', 'digifusion' ); ?></p>
				<p class="digifusion-upgrade-price"><?php esc_html_e( 'In DigiBundle with 13 other Pro products, from $129 a year, with a full refund within 30 days.', 'digifusion' ); ?></p>
				<a class="digifusion-button" href="https://digihold.me/pricing/?utm_source=digifusion&amp;utm_medium=dashboard" target="_blank" rel="noopener noreferrer"><?php esc_html_e( 'See DigiBundle', 'digifusion' ); ?></a>
				<a class="digifusion-upgrade-hide" href="<?php echo esc_url( wp_nonce_url( admin_url( 'admin-post.php?action=digifusion_hide_upgrade' ), 'digifusion_hide_upgrade' ) ); ?>"><?php esc_html_e( 'Hide this box', 'digifusion' ); ?></a>
			</aside>
		<?php endif; ?>

		<section class="digifusion-sheet-section">
			<h2><?php esc_html_e( 'Help', 'digifusion' ); ?></h2>
			<ul class="digifusion-list">
				<li>
					<div>
						<h3><?php esc_html_e( 'Documentation', 'digifusion' ); ?></h3>
						<p><?php esc_html_e( 'Guides for every screen of the theme, from the first setup to the Site Builder.', 'digifusion' ); ?></p>
					</div>
					<a class="digifusion-button-secondary" href="https://digihold.me/docs/digifusion/" target="_blank" rel="noopener noreferrer"><?php esc_html_e( 'Read the guides', 'digifusion' ); ?></a>
				</li>
				<li>
					<div>
						<h3><?php esc_html_e( 'Support', 'digifusion' ); ?></h3>
						<p><?php esc_html_e( 'Write to us when something does not work as you expect.', 'digifusion' ); ?></p>
					</div>
					<a class="digifusion-button-secondary" href="<?php echo esc_url( digifusion_support_url() ); ?>" target="_blank" rel="noopener noreferrer"><?php esc_html_e( 'Get support', 'digifusion' ); ?></a>
				</li>
				<li>
					<div>
						<h3><?php esc_html_e( 'Community', 'digifusion' ); ?></h3>
						<p><?php esc_html_e( 'Ask other people who build with DigiHold themes and plugins on Facebook.', 'digifusion' ); ?></p>
					</div>
					<a class="digifusion-button-secondary" href="https://www.facebook.com/groups/digihold" target="_blank" rel="noopener noreferrer"><?php esc_html_e( 'Join the group', 'digifusion' ); ?></a>
				</li>
			</ul>
		</section>
	</div>
</div>
