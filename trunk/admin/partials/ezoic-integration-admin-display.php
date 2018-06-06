<?php

/**
 * Provide a admin area view for the plugin
 *
 * This file is used to markup the admin-facing aspects of the plugin.
 *
 * @link       https://ezoic.com
 * @since      1.0.0
 *
 * @package    Ezoic_Integration
 * @subpackage Ezoic_Integration/admin/partials
 */
?>

<!-- This file should primarily consist of HTML with a little bit of PHP. -->
<?php if ( $type == 'not_integrated' ) :?>
<div class="updated" style="padding: 0; margin: 0; border: none; background: none;">
	<div class="ezoic_activate">
		<div class="ez_logo">ezoic</div>
		<div class="ez_button_container">
			<div class="ez_button_border">
				<a href="https://svc.ezoic.com/join.php" class="ez_button" ><?php esc_attr_e( 'Create your Ezoic account', 'ezoic' ); ?></a>
			</div>
		</div>
		<div class="ez_description"><?php _e('<strong>Almost done</strong> - Create your ezoic account and optimize your site!', 'ezoic');?></div>
	</div>
</div>
<?php elseif ( $type == 'no_placeholders' ) :?>
<div class="updated" style="padding: 0; margin: 0; border: none; background: none;">
	<div class="ezoic_activate">
		<div class="ez_logo">ezoic</div>
		<div class="ez_button_container">
			<div class="ez_button_border">
				<a href="https://svc.ezoic.com/join.php" class="ez_button" ><?php esc_attr_e( 'Create placeholders for your site', 'ezoic' ); ?></a>
			</div>
		</div>
		<div class="ez_description"><?php _e('<strong>Whoops</strong> - Looks like you haven\'t added placeholders for your site!', 'ezoic');?></div>
	</div>
</div>
<?php endif;?>