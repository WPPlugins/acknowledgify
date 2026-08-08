<?php
/**
 * Admin Settings for Acknowledgify Plugin.
 *
 * This file outputs the settings page under Settings > Acknowledgify.
 * It includes a tabbed interface for General, humans.txt, Meta Tags, and Footer Link settings.
 *
 * @package Acknowledgify
 */

// Define a namespace for the Admin_settings
namespace Acknowledgify\Admin;

use Acknowledgify\Includes\Helper;
use Acknowledgify\Includes\Humans_txt;

// Exit if accessed directly.
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// Load constants
require_once plugin_dir_path( __FILE__ ) . '../includes/constants.php';

class Settings {
	/**
	 * Renders the Acknowledgify Settings Page.
	 */
	public static function render_settings_page() {
		// Retrieve saved settings.
		$options = get_option( 'acknowledgify_settings' );
		?>
		<div class="wrap">
			<h1><?php esc_html_e( 'Acknowledgify Settings', 'acknowledgify' ); ?></h1>
			<!-- Tab Navigation -->
			<h2 class="nav-tab-wrapper">
				<a href="#tab-general" class="nav-tab nav-tab-active"><?php esc_html_e( 'General', 'acknowledgify' ); ?></a>
				<?php if(Helper::get_setting('enable_humans_txt', 0)) { ?><a href="#tab-humans" class="nav-tab"><?php esc_html_e( 'humans.txt', 'acknowledgify' ); ?></a><?php }?>
				<?php if(Helper::get_setting('enable_meta_tags', 0)) { ?><a href="#tab-meta" class="nav-tab"><?php esc_html_e( 'Meta Tags', 'acknowledgify' ); ?></a><?php }?>
				<?php if(Helper::get_setting('enable_footer_link', 0)) { ?><a href="#tab-footer" class="nav-tab"><?php esc_html_e( 'Footer Link', 'acknowledgify' ); ?></a><?php }?>
			</h2>

			<form method="post" action="options.php">
				<?php
					settings_fields( 'acknowledgify_options_group' );
					do_settings_sections( 'acknowledgify_settings' );
					
					// Add nonce for security
					wp_nonce_field( 'acknowledgify_settings_nonce', 'acknowledgify_nonce' );
				?>

				<div id="acknowledgify_content">
					
					<!-- General Settings Tab -->
					<div id="tab-general" class="ack-tab-content" style="display:block;">
						<h2><?php esc_html_e( 'General Settings', 'acknowledgify' ); ?></h2>
						<p><?php esc_html_e( 'Please select which option you would like to activate for this website.', 'acknowledgify' ); ?></p>
						<table class="form-table">
							<tr>
								<th scope="row"><?php esc_html_e( 'Enable humans.txt', 'acknowledgify' ); ?></th>
								<td>
									<input type="checkbox" name="acknowledgify_settings[enable_humans_txt]" id="acknowledgify_enable_humans_txt" value="1" class="toggle" <?php echo Helper::get_setting('enable_humans_txt', 0) ? 'checked' : ''; ?> data-toggle="<?php echo esc_attr(Helper::get_setting('enable_humans_txt', 0), 1); ?>">
									<label for="acknowledgify_enable_humans_txt"></label>
								</td>
							</tr>
							<tr>
								<th scope="row"><?php esc_html_e( 'Enable Meta Tags', 'acknowledgify' ); ?></th>
								<td>
									<input type="checkbox" name="acknowledgify_settings[enable_meta_tags]" id="acknowledgify_enable_meta_tags" value="1" class="toggle" <?php echo Helper::get_setting('enable_meta_tags', 0) ? 'checked' : ''; ?> data-toggle="<?php echo esc_attr(Helper::get_setting('enable_meta_tags', 0), 1); ?>">
									<label for="acknowledgify_enable_meta_tags"></label>
								</td>
							</tr>
							<tr>
								<th scope="row"><?php esc_html_e( 'Enable Footer Link', 'acknowledgify' ); ?></th>
								<td>
									<input type="checkbox" name="acknowledgify_settings[enable_footer_link]" id="acknowledgify_enable_footer_link" value="1" class="toggle" <?php echo Helper::get_setting('enable_footer_link', 0) ? 'checked' : ''; ?> data-toggle="<?php echo esc_attr(Helper::get_setting('enable_footer_link', 0), 1); ?>"> 
									<label for="acknowledgify_enable_footer_link"></label>
								</td>
							</tr>
						</table>
						<hr>
						<h2><?php esc_html_e('Export/Import Settings', 'acknowledgify'); ?></h2>
						<p><?php esc_html_e('Use this feature to export your current plugin settings and import them to another website, ensuring a consistent configuration.', 'acknowledgify'); ?>
						</p>

						<h3><?php esc_html_e('Export Settings', 'acknowledgify'); ?></h3>
						<p><?php esc_html_e('Click the button below to download your current settings.', 'acknowledgify'); ?></p>
						<!-- Export Button (this will redirect and trigger export) -->
						<button id="acknowledgify_export_button" name="acknowledgify_export_button" class="ack-button">
							<?php esc_html_e('Export Settings', 'acknowledgify'); ?>
						</button>

						<!-- Import Section -->
						<h3><?php esc_html_e('Import Settings', 'acknowledgify'); ?></h3>

						<!-- File Input for Import -->
						<input type="file" id="acknowledgify_import_file" class="regular-text" accept=".json" />

						<br>

						<!-- Import Settings Button -->
						<button id="acknowledgify_import_settings_button" class="ack-button" style="margin: 20px 0;" type="button">
							<?php esc_html_e('Import Settings', 'acknowledgify'); ?>
						</button>
					</div>
					
					<!-- humans.txt Settings Tab -->
					<div id="tab-humans" class="ack-tab-content" style="display:none;">
						<h2><?php esc_html_e( 'humans.txt Template Settings', 'acknowledgify' ); ?></h2>
						
						<table class="form-table">
							<tr>
								<th scope="row"><?php esc_html_e( 'Select Template', 'acknowledgify' ); ?></th>
								<td>
									<select name="acknowledgify_settings[humans_template]" id="humans_template_selector">
										<?php
										$template_labels = array(
											'freelancer' => __( 'Freelancer Template', 'acknowledgify' ),
											'agency'     => __( 'Agency Template', 'acknowledgify' ),
											'custom'     => __( 'Custom Template', 'acknowledgify' ),
										);
										$template_current = Helper::get_setting( 'humans_template' );
										foreach ( Helper::get_allowed_values()['humans_template'] as $template_value ) {
											printf(
												'<option value="%1$s" %2$s>%3$s</option>',
												esc_attr( $template_value ),
												selected( $template_current, $template_value, false ),
												esc_html( $template_labels[ $template_value ] ?? $template_value )
											);
										}
										?>
									</select>
								</td>
							</tr>
						</table>
						<p id="acknowledgify_humans_txt_link">
							<span></span>
							<a href="<?php echo esc_url(home_url('/humans.txt')); ?>" target="_blank"><?php esc_html_e('Click here to view the humans.txt file', 'acknowledgify'); ?></a>
						</p>
						<hr>
						<!-- Freelancer Template Form -->
						<div id="template-freelancer" style="display:none; margin-top:20px;">
							
							<h3><?php esc_html_e( 'Freelancer Template', 'acknowledgify' ); ?></h3>
							<p><?php esc_html_e('Fill in the fields below to generate your humans.txt file. Only the fields you complete will be included in the final file—anything left blank will not be shown.', 'acknowledgify') ?></p>
							<table class="form-table">
								<tr>
									<th><h3><?php esc_html_e( 'Freelancer', 'acknowledgify' ); ?></h3></th>
								</tr>
								<tr>
									<th><?php esc_html_e( 'Freelancer', 'acknowledgify' ); ?></th>
									<td>
										<input type="text" name="acknowledgify_settings[freelancer_name]" id="freelancer_name" value="<?php echo esc_attr( Helper::get_setting('freelancer_name', '' )); ?>" class="regular-text" />
									</td>
								</tr>
								<tr>
									<th><?php esc_html_e( 'Website', 'acknowledgify' ); ?></th>
									<td>
										<input type="url" name="acknowledgify_settings[freelancer_website]" id="freelancer_website" value="<?php echo esc_attr( Helper::get_setting('freelancer_website', '') ); ?>" class="regular-text" />
									</td>
								</tr>
								<tr>
									<th><?php esc_html_e( 'Email', 'acknowledgify' ); ?></th>
									<td>
										<input type="email" name="acknowledgify_settings[freelancer_email]" id="freelancer_email" value="<?php echo esc_attr( Helper::get_setting('freelancer_email', '') ); ?>" class="regular-text" />
									</td>
								</tr>
								<tr>
									<th><?php esc_html_e( 'Location', 'acknowledgify' ); ?></th>
									<td>
										<input type="text" name="acknowledgify_settings[freelancer_location]" id="freelancer_location" value="<?php echo esc_attr( Helper::get_setting('freelancer_location', '') ); ?>" class="regular-text" />
									</td>
								</tr>
								<tr>
									<th><h3><?php esc_html_e( 'Project Credits', 'acknowledgify' ); ?></h3></th>
								</tr>
								<tr>
									<th><?php esc_html_e( 'Project', 'acknowledgify' ); ?></th>
									<td>
										<input type="text" name="acknowledgify_settings[freelancer_project]" id="freelancer_project" value="<?php echo esc_attr( Helper::get_setting('freelancer_project', '' )); ?>" class="regular-text" />
									</td>
								</tr>
								<tr>
									<th><?php esc_html_e( 'Role', 'acknowledgify' ); ?></th>
									<td>
										<input type="text" name="acknowledgify_settings[freelancer_role]" id="freelancer_role" value="<?php echo esc_attr( Helper::get_setting('freelancer_role', '') ); ?>" class="regular-text" />
									</td>
								</tr>
								<tr>
									<th><?php esc_html_e( 'Thanks To', 'acknowledgify' ); ?></th>
									<td>
										<input type="text" name="acknowledgify_settings[freelancer_thanks_to]" id="freelancer_thanks_to" value="<?php echo esc_attr( Helper::get_setting('freelancer_thanks_to', '') ); ?>" class="regular-text" />
									</td>
								</tr>
								<tr>
									<th><?php esc_html_e( 'Preview', 'acknowledgify' ); ?></th>
									<td>
										<textarea id="freelancer_preview" rows="11" cols="50" class="large-text code" readonly></textarea>
									</td>
								</tr>
							</table>
						</div>

						<!-- Agency Template Form -->
						<div id="template-agency" style="display:none; margin-top:20px;">
							
							<h3><?php esc_html_e( 'Agency Template', 'acknowledgify' ); ?></h3>
							<p><?php esc_html_e('Fill in the fields below to generate your humans.txt file. Only the fields you complete will be included in the final file—anything left blank will not be shown.', 'acknowledgify') ?></p>
							<table class="form-table">
								<tr>
									<th><h3><?php esc_html_e( 'Team', 'acknowledgify' ); ?></h3></th>
								</tr>
								<tr>
									<th><?php esc_html_e( 'Agency', 'acknowledgify' ); ?></th>
									<td>
										<input type="text" name="acknowledgify_settings[agency_name]" id="agency_name" value="<?php echo esc_attr( Helper::get_setting('agency_name', '') ); ?>" class="regular-text" />
									</td>
								</tr>
								<tr>
									<th><?php esc_html_e( 'Website', 'acknowledgify' ); ?></th>
									<td>
										<input type="url" name="acknowledgify_settings[agency_website]" id="agency_website" value="<?php echo esc_attr( Helper::get_setting('agency_website', home_url()) ); ?>" class="regular-text" />
									</td>
								</tr>
								<tr>
									<th><?php esc_html_e( 'Contact', 'acknowledgify' ); ?></th>
									<td>
										<input type="email" name="acknowledgify_settings[agency_contact]" id="agency_contact" value="<?php echo esc_attr( Helper::get_setting('agency_contact', '') ); ?>" class="regular-text" />
									</td>
								</tr>
								<tr>
									<th><?php esc_html_e( 'Location', 'acknowledgify' ); ?></th>
									<td>
										<input type="text" name="acknowledgify_settings[agency_location]" id="agency_location" value="<?php echo esc_attr( Helper::get_setting('agency_location', '') ); ?>" class="regular-text" />
									</td>
								</tr>
								<tr>
									<th><h3><?php esc_html_e( 'Project Credits', 'acknowledgify' ); ?></h3></th>
								</tr>
								<tr>
									<th><?php esc_html_e( 'Project', 'acknowledgify' ); ?></th>
									<td>
										<input type="text" name="acknowledgify_settings[agency_project]" id="agency_project" value="<?php echo esc_attr( Helper::get_setting('agency_project', '') ); ?>" class="regular-text" />
									</td>
								</tr>
								<tr>
									<th><?php esc_html_e( 'Design', 'acknowledgify' ); ?></th>
									<td>
										<input type="text" name="acknowledgify_settings[agency_design]" id="agency_design" value="<?php echo esc_attr( Helper::get_setting('agency_design', '') ); ?>" class="regular-text" />
									</td>
								</tr>
								<tr>
									<th><?php esc_html_e( 'Development', 'acknowledgify' ); ?></th>
									<td>
										<input type="text" name="acknowledgify_settings[agency_development]" id="agency_development" value="<?php echo esc_attr( Helper::get_setting('agency_development', '') ); ?>" class="regular-text" />
									</td>
								</tr>
								<tr>
									<th><?php esc_html_e( 'SEO & Performance', 'acknowledgify' ); ?></th>
									<td>
										<input type="text" name="acknowledgify_settings[agency_seo]" id="agency_seo" value="<?php echo esc_attr( Helper::get_setting('agency_seo', '') ); ?>" class="regular-text" />
									</td>
								</tr>
								<tr>
									<th><?php esc_html_e( 'Hosting & Maintenance', 'acknowledgify' ); ?></th>
									<td>
										<input type="text" name="acknowledgify_settings[agency_hosting]" id="agency_hosting" value="<?php echo esc_attr( Helper::get_setting('agency_hosting', '') ); ?>" class="regular-text" />
									</td>
								</tr>
								<tr>
									<th><?php esc_html_e( 'Special Thanks', 'acknowledgify' ); ?></th>
									<td>
										<input type="text" name="acknowledgify_settings[agency_thanks]" id="agency_thanks" value="<?php echo esc_attr( Helper::get_setting('agency_thanks', '') ); ?>" class="regular-text" />
									</td>
								</tr>
								<tr>
									<th><?php esc_html_e( 'Preview', 'acknowledgify' ); ?></th>
									<td>
										<textarea id="agency_preview" rows="14" cols="50" class="large-text code" readonly></textarea>
									</td>
								</tr>
							</table>
						</div>

						<!-- Custom Template Form -->
						<div id="template-custom" style="display:none; margin-top:20px;">
							<h3><?php esc_html_e( 'Custom Template', 'acknowledgify' ); ?></h3>
							<table class="form-table">
								<tr>
								<th><?php esc_html_e( 'Recommended Choices', 'acknowledgify' ); ?></th>
									<td>
										<!-- Helper control for the copy-paste button below; not a stored setting. -->
										<select id="custom_selector">
											<optgroup label="<?php esc_attr_e( 'Team & Credits', 'acknowledgify' ); ?>">
												<option value="name"><?php esc_html_e( 'Individual or Company Name', 'acknowledgify' ); ?></option>
												<option value="role"><?php esc_html_e( 'Role/Contribution', 'acknowledgify' ); ?></option>
												<option value="website"><?php esc_html_e( 'Website/Portfolio', 'acknowledgify' ); ?></option>
												<option value="contact"><?php esc_html_e( 'Contact Info', 'acknowledgify' ); ?></option>
												<option value="location"><?php esc_html_e( 'Location (Optional)', 'acknowledgify' ); ?></option>
											</optgroup>
											<optgroup label="<?php esc_attr_e( 'Project Information', 'acknowledgify' ); ?>">
												<option value="project"><?php esc_html_e( 'Project Name', 'acknowledgify' ); ?></option>
												<option value="type"><?php esc_html_e( 'Project Type', 'acknowledgify' ); ?></option>
												<option value="date"><?php esc_html_e( 'Completion Date', 'acknowledgify' ); ?></option>
											</optgroup>
											<optgroup label="<?php esc_attr_e( 'Technologies Used', 'acknowledgify' ); ?>">
												<option value="cms"><?php esc_html_e( 'CMS or Framework', 'acknowledgify' ); ?></option>
												<option value="frontend"><?php esc_html_e( 'Frontend Stack', 'acknowledgify' ); ?></option>
												<option value="backend"><?php esc_html_e( 'Backend Stack', 'acknowledgify' ); ?></option>
												<option value="hosting"><?php esc_html_e( 'Hosting Provider', 'acknowledgify' ); ?></option>
												<option value="security"><?php esc_html_e( 'Security & Performance Tools', 'acknowledgify' ); ?></option>
											</optgroup>
											<optgroup label="<?php esc_attr_e( 'Licensing & Copyright', 'acknowledgify' ); ?>">
												<option value="copyright"><?php esc_html_e( 'Copyright Holder', 'acknowledgify' ); ?></option>
												<option value="license"><?php esc_html_e( 'License Type', 'acknowledgify' ); ?></option>
											</optgroup>
											<optgroup label="<?php esc_attr_e( 'Acknowledgments & Special Thanks', 'acknowledgify' ); ?>">
												<option value="thanks"><?php esc_html_e( 'People or Teams', 'acknowledgify' ); ?></option>
												<option value="powered"><?php esc_html_e( 'Frameworks & Tools', 'acknowledgify' ); ?></option>
											</optgroup>
											<optgroup label="<?php esc_attr_e( 'Last Updated', 'acknowledgify' ); ?>">
												<option value="update"><?php esc_html_e( 'Update Date', 'acknowledgify' ); ?></option>
											</optgroup>
											
										</select>
										<div class="ack-desc">
											<p><?php esc_html_e('Copy and paste this into the text field.', 'acknowledgify') ?></p>
											<p class="custom_choice_info" id="custom_name"><code><?php esc_html_e('Name: [Your Name or Agency Name]', 'acknowledgify') ?></code></p>
											<p class="custom_choice_info" id="custom_role"><code><?php esc_html_e('Role: [Web Developer, Designer, SEO Expert]', 'acknowledgify') ?></code></p>
											<p class="custom_choice_info" id="custom_website"><code><?php esc_html_e('Website: [Your URL]', 'acknowledgify') ?></code></p>
											<p class="custom_choice_info" id="custom_contact"><code><?php esc_html_e('Contact Info: [Your Contact Email]', 'acknowledgify') ?></code></p>
											<p class="custom_choice_info" id="custom_location"><code><?php esc_html_e('Location: [City, Country]', 'acknowledgify') ?></code></p>
											<p class="custom_choice_info" id="custom_project"><code><?php esc_html_e('Project: [Client or Website Name]', 'acknowledgify') ?></code></p>
											<p class="custom_choice_info" id="custom_type"><code><?php esc_html_e('Type: [E-commerce, Portfolio, Corporate Site]', 'acknowledgify') ?></code></p>
											<p class="custom_choice_info" id="custom_date"><code><?php esc_html_e('Date: [YYYY-MM-DD]', 'acknowledgify') ?></code></p>
											<p class="custom_choice_info" id="custom_cms"><code><?php esc_html_e('CMS: [WordPress, Laravel, etc.]', 'acknowledgify') ?></code></p>
											<p class="custom_choice_info" id="custom_frontend"><code><?php esc_html_e('Frontend: [HTML, CSS, JavaScript, Tailwind, React, etc.]', 'acknowledgify') ?></code></p>
											<p class="custom_choice_info" id="custom_backend"><code><?php esc_html_e('Backend: [PHP, Node.js, Python, Ruby]', 'acknowledgify') ?></code></p>
											<p class="custom_choice_info" id="custom_hosting"><code><?php esc_html_e('Hosting: [Provider Name]', 'acknowledgify') ?></code></p>
											<p class="custom_choice_info" id="custom_security"><code><?php esc_html_e('Security & Performance: [SSL, CDN, Caching, etc]', 'acknowledgify') ?></code></p>
											<p class="custom_choice_info" id="custom_copyright"><code><?php esc_html_e('Copyright: [Year] [Your Name / Client Name]', 'acknowledgify') ?></code></p>
											<p class="custom_choice_info" id="custom_license"><code><?php esc_html_e('License: [All Rights Reserved / MIT / GPL]', 'acknowledgify') ?></code></p>
											<p class="custom_choice_info" id="custom_thanks"><code><?php esc_html_e('Thanks To: [Colleagues, Mentors, Open Source Community]', 'acknowledgify') ?></code></p>
											<p class="custom_choice_info" id="custom_powered"><code><?php esc_html_e('Powered By: [React, Tailwind, Laravel, Figma]', 'acknowledgify') ?></code></p>
											<p class="custom_choice_info" id="custom_update"><code><?php esc_html_e('Last Updated: [YYYY-MM-DD]', 'acknowledgify') ?></code></p>
										</div>
										<P><button id="copyPasteButton" style="margin-top: 5px;"><?php esc_html_e('Copy & Paste', 'acknowledgify') ?></button><p>
									</td>
								</tr>
								<tr>
									<th><?php esc_html_e( 'Custom Template Content', 'acknowledgify' ); ?></th>
									<td>
										<textarea name="acknowledgify_settings[humans_custom_content]" id="custom_template_content" rows="8" cols="50" class="large-text code"><?php echo esc_textarea( Helper::get_setting('humans_custom_content', '') ); ?></textarea>
									</td>
								</tr>
								<tr>
									<th><?php esc_html_e( 'Preview', 'acknowledgify' ); ?></th>
									<td>
										<textarea id="custom_preview" rows="8" cols="50" class="large-text code" readonly></textarea>
									</td>
								</tr>
							</table>
						</div>
					</div>		

					<!-- Meta Tags Settings Tab -->
					<div id="tab-meta" class="ack-tab-content" style="display:none;">
						<h3><?php esc_html_e( 'Meta Tags Settings', 'acknowledgify' ); ?></h3>
						<p><?php esc_html_e('Fill in the fields below to generate your meta tags. Only the fields you complete will be included—anything left blank will not be shown.', 'acknowledgify') ?></p>
						<table class="form-table">
							<tr>
								<th scope="row"><?php esc_html_e( 'Author Name', 'acknowledgify' ); ?></th>
								<td>
									<input type="text" name="acknowledgify_settings[meta_author]" value="<?php echo esc_attr( Helper::get_setting('meta_author', '') ); ?>" class="regular-text" />
								</td>
							</tr>
							<tr>
								<th scope="row"><?php esc_html_e( 'Designer Name', 'acknowledgify' ); ?></th>
								<td>
									<input type="text" name="acknowledgify_settings[meta_designer]" value="<?php echo esc_attr( Helper::get_setting('meta_designer', '') ); ?>" class="regular-text" />
								</td>
							</tr>
							<tr>
								<th scope="row"><?php esc_html_e( 'Developer Name', 'acknowledgify' ); ?></th>
								<td>
									<input type="text" name="acknowledgify_settings[meta_developer]" value="<?php echo esc_attr( Helper::get_setting('meta_developer', '') ); ?>" class="regular-text" />
								</td>
							</tr>
							<tr>
								<th scope="row"><?php esc_html_e( 'Copyright Name', 'acknowledgify' ); ?></th>
								<td>
									<input type="text" name="acknowledgify_settings[meta_copyright]" value="<?php echo esc_attr( Helper::get_setting('meta_copyright', '') ); ?>" class="regular-text" />
								</td>
							</tr>
							<tr>
								<th scope="row"><?php esc_html_e( 'Owner Name', 'acknowledgify' ); ?></th>
								<td>
									<input type="text" name="acknowledgify_settings[meta_owner]" value="<?php echo esc_attr( Helper::get_setting('meta_owner', '') ); ?>" class="regular-text" />
								</td>
							</tr>
							<tr>
								<th scope="row"><?php esc_html_e( 'Publisher Name', 'acknowledgify' ); ?></th>
								<td>
									<input type="text" name="acknowledgify_settings[meta_publisher]" value="<?php echo esc_attr( Helper::get_setting('meta_publisher', '') ); ?>" class="regular-text" />
								</td>
							</tr>
							<tr>
								<th scope="row"><?php esc_html_e( 'Managed By', 'acknowledgify' ); ?></th>
								<td>
									<input type="text" name="acknowledgify_settings[meta_manage]" value="<?php echo esc_attr( Helper::get_setting('meta_manage', '') ); ?>" class="regular-text" />
								</td>
							</tr>
							<tr>
								<th scope="row"><?php esc_html_e( 'Powered By', 'acknowledgify' ); ?></th>
								<td>
									<input type="text" name="acknowledgify_settings[meta_power]" value="<?php echo esc_attr( Helper::get_setting('meta_power', '') ); ?>" class="regular-text" />
								</td>
							</tr><tr>
								<th scope="row"><?php esc_html_e( 'Acknowledgment', 'acknowledgify' ); ?></th>
								<td>
									<input type="text" name="acknowledgify_settings[meta_acknowledgment]" value="<?php echo esc_attr( Helper::get_setting('meta_acknowledgment', '') ); ?>" class="regular-text" />
								</td>
							</tr>
						</table>
					</div>		

					<!-- Footer Link Settings Tab -->
					<div id="tab-footer" class="ack-tab-content" style="display:none;">
						<h3><?php esc_html_e( 'Footer Link Settings', 'acknowledgify' ); ?></h3>
						<table class="form-table">
							<tr>
								<th scope="row"><?php esc_html_e( 'Display Text', 'acknowledgify' ); ?></th>
								<td>
									<input type="text" name="acknowledgify_settings[footer_link_text]" value="<?php echo esc_attr( Helper::get_setting('footer_link_text') ); ?>" class="regular-text" />
									<div class="ack-desc">
										<p><?php
										printf(
											/* translators: %1$s to %5$s are HTML tag names, for example <strong>. */
											esc_html__( 'You can use %1$s, %2$s, %3$s, %4$s, and %5$s tags.', 'acknowledgify' ),
											esc_html( '<strong>' ),
											esc_html( '<em>' ),
											esc_html( '<b>' ),
											esc_html( '<i>' ),
											esc_html( '<u>' )
										);
										?></p>
										<p><code>Made by &lt;em&gt;Acknowledgify&lt;/em&gt;</code></p>
										<p><?php
										printf(
											/* translators: %1$s and %2$s are HTML tag names, for example <span>. */
											esc_html__( 'You can use CSS classes for %1$s and %2$s elements.', 'acknowledgify' ),
											esc_html( '<span>' ),
											esc_html( '<div>' )
										);
										?></p>
										<p><code>Made by &lt;div class="ack-desc"&gt;Acknowledgify&lt;/div&gt;</code></p>
									</div>
								</td>
							</tr>
							<tr>
								<th scope="row"><?php esc_html_e( 'Link URL', 'acknowledgify' ); ?></th>
								<td>
									<input type="url" name="acknowledgify_settings[footer_link_url]" value="<?php echo esc_attr( Helper::get_setting('footer_link_url') ); ?>" class="regular-text" />
								</td>
							</tr>
							<tr>
								<th scope="row"><?php esc_html_e( 'Placement Options', 'acknowledgify' ); ?></th>
								<td>
									<select name="acknowledgify_settings[footer_placement_options]" id = "placement-options">
										<?php
										$placement_labels = array(
											'auto_insert' => __( 'Auto-insert', 'acknowledgify' ),
											'shortcode'   => __( 'Shortcode', 'acknowledgify' ),
											'php_snippet' => __( 'PHP Snippet', 'acknowledgify' ),
										);
										$placement_current = Helper::get_setting( 'footer_placement_options' );
										foreach ( Helper::get_allowed_values()['footer_placement_options'] as $placement_value ) {
											printf(
												'<option value="%1$s" %2$s>%3$s</option>',
												esc_attr( $placement_value ),
												selected( $placement_current, $placement_value, false ),
												esc_html( $placement_labels[ $placement_value ] ?? $placement_value )
											);
										}
										?>
									</select>
								</td>
							</tr>
							<tr>
								<th scope="row"><?php esc_html_e( 'Link styling', 'acknowledgify' ); ?></th>
								<td>
									<select name="acknowledgify_settings[footer_style_mode]" id="style-mode">
										<?php
										$style_labels = array(
											'plugin'   => __( 'Style in Acknowledgify', 'acknowledgify' ),
											'external' => __( 'Style with my own CSS', 'acknowledgify' ),
										);
										$style_current = Helper::get_setting( 'footer_style_mode' );
										foreach ( Helper::get_allowed_values()['footer_style_mode'] as $style_value ) {
											printf(
												'<option value="%1$s" %2$s>%3$s</option>',
												esc_attr( $style_value ),
												selected( $style_current, $style_value, false ),
												esc_html( $style_labels[ $style_value ] ?? $style_value )
											);
										}
										?>
									</select>
									<div class="ack-desc" id="style-mode-external-help">
										<p><?php
										printf(
											/* translators: %1$s is the CSS class .ack-footer-link, %2$s is the Custom CSS Class field name. */
											esc_html__( 'Acknowledgify will output no inline styles. Target %1$s, plus anything you enter in %2$s, from your theme, page builder or CSS plugin.', 'acknowledgify' ),
											'.ack-footer-link',
											esc_html__( 'Custom CSS Class', 'acknowledgify' )
										);
										?></p>
									</div>
								</td>
							</tr>
							<tr id="text-colour-section">
								<th scope="row"><?php esc_html_e( 'Text Colour', 'acknowledgify' ); ?></th>
								<td>
									<input type="text" name="acknowledgify_settings[footer_text_color]" value="<?php echo esc_attr( Helper::get_setting('footer_text_color') ); ?>" class="regular-text ack-color-picker" />
								</td>
							</tr>
							<tr id="bg-colour-section">
								<th scope="row"><?php esc_html_e( 'Background Colour', 'acknowledgify' ); ?></th>
								<td>
									<input type="text" name="acknowledgify_settings[footer_bg_color]" value="<?php echo esc_attr( Helper::get_setting('footer_bg_color') ); ?>" class="regular-text ack-color-picker" />
									<div class="ack-desc">
										<p><?php esc_html_e( 'Leave empty for no background.', 'acknowledgify' ); ?></p>
									</div>
								</td>
							</tr>
							<tr id="alignment-section">
								<th scope="row"><?php esc_html_e( 'Alignment', 'acknowledgify' ); ?></th>
								<td>
									<select name="acknowledgify_settings[footer_alignment]">
										<?php
										$alignment_labels = array(
											'inherit' => __( 'Theme default', 'acknowledgify' ),
											'left'    => __( 'Left', 'acknowledgify' ),
											'center'  => __( 'Centre', 'acknowledgify' ),
											'right'   => __( 'Right', 'acknowledgify' ),
										);
										$alignment_current = Helper::get_setting( 'footer_alignment' );
										foreach ( Helper::get_allowed_values()['footer_alignment'] as $alignment_value ) {
											printf(
												'<option value="%1$s" %2$s>%3$s</option>',
												esc_attr( $alignment_value ),
												selected( $alignment_current, $alignment_value, false ),
												esc_html( $alignment_labels[ $alignment_value ] ?? $alignment_value )
											);
										}
										?>
									</select>
								</td>
							</tr>
							<tr id="font-size-section">
								<th scope="row"><?php esc_html_e( 'Font Size', 'acknowledgify' ); ?></th>
								<td>
									<select name="acknowledgify_settings[footer_font_size]">
										<?php
										$font_size_current = Helper::get_setting( 'footer_font_size' );
										foreach ( Helper::get_allowed_values()['footer_font_size'] as $font_size_value ) {
											printf(
												'<option value="%1$s" %2$s>%1$s</option>',
												esc_attr( $font_size_value ),
												selected( $font_size_current, $font_size_value, false )
											);
										}
										?>
									</select>
								</td>
							</tr>
							<tr>
								<th scope="row"><?php esc_html_e( 'Custom CSS Class', 'acknowledgify' ); ?></th>
								<td>
									<input type="text" name="acknowledgify_settings[footer_custom_class]" value="<?php echo esc_attr( Helper::get_setting('footer_custom_class', '') ); ?>" class="regular-text" />
								</td>
							</tr>
							
							<tr id="shortcode-section">
								<th scope="row"><?php esc_html_e( 'Shortcode instructions', 'acknowledgify' ); ?></th>
								<td>
									<div class="ack-desc">
										<p><?php esc_html_e( 'You can also use this shortcode in your content (post, page, post type...):', 'acknowledgify' ); ?></p>
										<p><code>[acknowledgify_madeby_footer]</code></p>
									</div>
								</td>
							</tr>
							<tr id="php-section">
								<th scope="row"><?php esc_html_e( 'PHP Snippet instructions', 'acknowledgify' ); ?></th>
								<td >
									<div class="ack-desc">
										<p><?php
										printf(
											/* translators: %s is a theme file name, for example header.php. */
											esc_html__( 'Copy and paste this function into your theme (e.g. %s) to enable your breadcrumbs:', 'acknowledgify' ),
											'header.php'
										);
										?></p>
										<p><code>&lt;?php if (function_exists(&#039;acknowledgify_display_madeby_footer&#039;)) { echo acknowledgify_display_madeby_footer(); } ?&gt;</code></p>
										<p><?php esc_html_e( 'This function accepts 1 parameter: true/false for echo/return Default:true.', 'acknowledgify' ); ?></p>
									</div>
								</td>
							</tr>
						</table>
					</div>		
				</div>

				<?php submit_button(); ?>
			</form>
		</div>
		<?php
	}
	
	/**
	 * Enqueue Admin Scripts
	 */
	public static function enqueue_admin_scripts( $hook ) {
		$plugin_url = plugin_dir_url( __FILE__ );

		// Only load scripts on the Acknowledgify settings page
		if ( $hook !== 'settings_page_acknowledgify' ) {
			return;
		}

		// Define plugin version for cache busting
		$plugin_version = defined( 'ACKNOWLEDGIFY_VERSION' ) ? ACKNOWLEDGIFY_VERSION : '1.0.0';

		//Settings page styles
		wp_register_style('acknowledgify-admin-settings', plugins_url('../assets/css/acknowledgify-admin-settings.css', __FILE__), [], ACKNOWLEDGIFY_VERSION);
		wp_enqueue_style('acknowledgify-admin-settings');

		// Enqueue WordPress color picker
		wp_enqueue_style( 'wp-color-picker' );

		// Enqueue Acknowledgify script with explicit versioning
		wp_enqueue_script( 
			'acknowledgify-color-picker', 
			$plugin_url . 'js/custom-color-picker.js', 
			[ 'wp-color-picker', 'jquery' ], 
			$plugin_version,  // Explicit version number
			true 
		);
		
		// Localize script for translation support
		wp_localize_script( 'acknowledgify-color-picker', 'acknowledgifyL10n', [
			'color_picker_label' => __( 'Choose a color', 'acknowledgify' ),
			'invalid_color'      => __( 'Invalid color selected. Please try again or refresh the page.', 'acknowledgify' ),
		] );

		// Enqueue the admin settings script. wp-a11y lets injected notices be
		// announced to screen readers.
		wp_enqueue_script(
			'admin-settings-script',
			$plugin_url . 'js/admin-settings.js',
			[ 'jquery', 'wp-a11y' ],
			$plugin_version,  // Explicit version number
			true
		);

		// Translated labels shared by the humans.txt output and the live preview.
		$labels = Humans_txt::get_labels();

		// Pass the PHP constants to JavaScript
		wp_localize_script( 'admin-settings-script', 'acknowledgify_vars', array(
			// Admin URL
			'admin_url' => admin_url('admin-post.php'),
			'nonce'         => wp_create_nonce('acknowledgify_settings_nonce'),
			'import_action' => ACKNOWLEDGIFY_IMPORT_ACTION,
			'export_action' => ACKNOWLEDGIFY_EXPORT_ACTION,

			// Add humans.txt header text
			'HEADER_FIXED' => ACKNOWLEDGIFY_HUMANS_TXT_HEADER,
			
			// Add freelancer specific labels
			'FREELANCER_HEADER' => $labels['section_freelancer'] . "\n",
			'FREELANCER_LABEL' => $labels['freelancer_name'],
			'WEBSITE_LABEL' => $labels['freelancer_website'],
			'EMAIL_LABEL' => $labels['freelancer_email'],
			'LOCATION_LABEL' => $labels['freelancer_location'],
			'PROJECT_CREDITS_HEADER' => "\n" . $labels['section_project_credits'] . "\n",
			'PROJECT_LABEL' => $labels['freelancer_project'],
			'ROLE_LABEL' => $labels['freelancer_role'],
			'THANKS_TO_LABEL' => $labels['freelancer_thanks_to'],

			// Add agency specific labels
			'AGENCY_HEADER' => $labels['section_team'] . "\n",
			'AGENCY_LABEL' => $labels['agency_name'],
			'AGENCY_WEBSITE_LABEL' => $labels['agency_website'],
			'AGENCY_CONTACT_LABEL' => $labels['agency_contact'],
			'AGENCY_LOCATION_LABEL' => $labels['agency_location'],
			'AGENCY_PROJECT_LABEL' => $labels['agency_project'],
			'AGENCY_DESIGN_LABEL' => $labels['agency_design'],
			'AGENCY_DEVELOPMENT_LABEL' => $labels['agency_development'],
			'AGENCY_SEO_LABEL' => $labels['agency_seo'],
			'AGENCY_HOSTING_LABEL' => $labels['agency_hosting'],
			'AGENCY_THANKS_LABEL' => $labels['agency_thanks'],

			// Alert Message
			'MSG_SELECT_FILE' => __('Please select a JSON file to import.', 'acknowledgify'),
			'MSG_IMPORT_SUCCESS' => __('Import successful!', 'acknowledgify'),
			'MSG_IMPORT_FAILED' => __('Import failed. Check the console for details.', 'acknowledgify'),
			'MSG_INVALID_JSON' => __('Invalid JSON file. Please check the file format.', 'acknowledgify'),
			'MSG_DISMISS' => __('Dismiss this notice.', 'acknowledgify'),
		));
	}

	/**
	 * Sanitize a settings array against the known key allow-list.
	 *
	 * Shared by the settings form and the import handler so that both produce
	 * identical option contents for identical input. Unrecognised keys are
	 * dropped by construction: the returned array is built from a fixed set of
	 * keys rather than copied from the input.
	 *
	 * @param array $input Raw settings, from a form post or a decoded import file.
	 * @return array Sanitized settings.
	 */
	public static function sanitize_settings( $input ) {
		if ( ! is_array( $input ) ) {
			return array();
		}

		$defaults = Helper::get_defaults();

		// Sanitize settings
		$new_input = array();

		// General Settings.
		$new_input['enable_humans_txt']  = empty( $input['enable_humans_txt'] ) ? 0 : 1;
		$new_input['enable_meta_tags']   = empty( $input['enable_meta_tags'] ) ? 0 : 1;
		$new_input['enable_footer_link'] = empty( $input['enable_footer_link'] ) ? 0 : 1;

		// humans.txt Settings.
		$new_input['humans_template']       = self::sanitize_choice( $input['humans_template'] ?? null, 'humans_template' );
		$new_input['humans_custom_content'] = wp_kses_post( $input['humans_custom_content'] ?? '' );

		// Freelancer Template Fields.
		$new_input['freelancer_name'] = sanitize_text_field( $input['freelancer_name'] ?? '' );
		$new_input['freelancer_website']    = esc_url_raw( $input['freelancer_website'] ?? '' );
		$new_input['freelancer_email']      = sanitize_email( $input['freelancer_email'] ?? '' );
		$new_input['freelancer_location']   = sanitize_text_field( $input['freelancer_location'] ?? '' );
		$new_input['freelancer_project']    = sanitize_text_field( $input['freelancer_project'] ?? '' );
		$new_input['freelancer_role']       = sanitize_text_field( $input['freelancer_role'] ?? '' );
		$new_input['freelancer_thanks_to']  = sanitize_text_field( $input['freelancer_thanks_to'] ?? '' );
		
		// Agency Template Fields.
		$new_input['agency_name']      = sanitize_text_field( $input['agency_name'] ?? '' );
		$new_input['agency_website']     = esc_url_raw( $input['agency_website'] ?? '' );
		$new_input['agency_contact']     = sanitize_email( $input['agency_contact'] ?? '' );
		$new_input['agency_location']    = sanitize_text_field( $input['agency_location'] ?? '' );
		$new_input['agency_project']     = sanitize_text_field( $input['agency_project'] ?? '' );
		$new_input['agency_design']      = sanitize_text_field( $input['agency_design'] ?? '' );
		$new_input['agency_development'] = sanitize_text_field( $input['agency_development'] ?? '' );
		$new_input['agency_seo']         = sanitize_text_field( $input['agency_seo'] ?? '' );
		$new_input['agency_hosting']     = sanitize_text_field( $input['agency_hosting'] ?? '' );
		$new_input['agency_thanks']      = sanitize_text_field( $input['agency_thanks'] ?? '' );

		// Meta Tags Settings.
		$new_input['meta_author']         = sanitize_text_field( $input['meta_author'] ?? '' );
		$new_input['meta_designer']       = sanitize_text_field( $input['meta_designer'] ?? '' );
		$new_input['meta_developer']      = sanitize_text_field( $input['meta_developer'] ?? '' );
		$new_input['meta_copyright']      = sanitize_text_field( $input['meta_copyright'] ?? '' );
		$new_input['meta_owner']          = sanitize_text_field( $input['meta_owner'] ?? '' );
		$new_input['meta_publisher']      = sanitize_text_field( $input['meta_publisher'] ?? '' );
		$new_input['meta_manage']         = sanitize_text_field( $input['meta_manage'] ?? '' );
		$new_input['meta_power']          = sanitize_text_field( $input['meta_power'] ?? '' );
		$new_input['meta_acknowledgment'] = sanitize_text_field( $input['meta_acknowledgment'] ?? '' );

		// Footer Link Settings.
		$new_input['footer_link_text']    = sanitize_text_field( $input['footer_link_text'] ?? $defaults['footer_link_text'] );
		$new_input['footer_link_url']     = esc_url_raw( $input['footer_link_url'] ?? $defaults['footer_link_url'] );
		$new_input['footer_custom_class'] = sanitize_text_field( $input['footer_custom_class'] ?? '' );

		// sanitize_hex_color() returns null for anything malformed, which would
		// otherwise be stored and then printed into an inline style attribute.
		$color = sanitize_hex_color( $input['footer_text_color'] ?? '' );
		$new_input['footer_text_color'] = ( null === $color || '' === $color )
			? $defaults['footer_text_color']
			: $color;

		// Background is optional: an empty value means no background is emitted,
		// so it must stay empty rather than falling back to a default colour.
		$bg_color = sanitize_hex_color( (string) ( $input['footer_bg_color'] ?? '' ) );
		$new_input['footer_bg_color'] = ( null === $bg_color ) ? '' : $bg_color;

		// Fixed-choice settings: anything outside the permitted set becomes the
		// default. footer_font_size is interpolated into an inline style
		// attribute by Footer_Link, so free text must never reach it.
		$new_input['footer_font_size']         = self::sanitize_choice( $input['footer_font_size'] ?? null, 'footer_font_size' );
		$new_input['footer_placement_options'] = self::sanitize_choice( $input['footer_placement_options'] ?? null, 'footer_placement_options' );
		$new_input['footer_style_mode']        = self::sanitize_choice( $input['footer_style_mode'] ?? null, 'footer_style_mode' );
		$new_input['footer_alignment']         = self::sanitize_choice( $input['footer_alignment'] ?? null, 'footer_alignment' );

		return $new_input;
	}

	/**
	 * Sanitize a fixed-choice setting against its allow-list.
	 *
	 * @param mixed  $value Raw incoming value.
	 * @param string $key   Setting key, used to look up permitted values.
	 * @return string A permitted value, or the setting's default.
	 */
	private static function sanitize_choice( $value, $key ) {
		$allowed = Helper::get_allowed_values();
		$default = Helper::get_default( $key );

		if ( ! isset( $allowed[ $key ] ) ) {
			return sanitize_text_field( (string) $value );
		}

		$value = is_scalar( $value ) ? sanitize_text_field( (string) $value ) : '';

		return in_array( $value, $allowed[ $key ], true ) ? $value : $default;
	}
	public static function acknowledgify_export_settings() {
		if ( ! current_user_can('manage_options') ) {
			wp_die(esc_html__('You do not have permission to export settings.', 'acknowledgify'), 403);
		}
		if ( ! isset( $_SERVER['REQUEST_METHOD'] ) || 'GET' !== $_SERVER['REQUEST_METHOD'] ) {
			wp_die(esc_html__('Invalid request method.', 'acknowledgify'), 405);
		}
		if ( ! isset($_GET['acknowledgify_nonce']) ||
			 ! wp_verify_nonce( sanitize_text_field( wp_unslash($_GET['acknowledgify_nonce']) ), 'acknowledgify_settings_nonce') ) {
			wp_die(esc_html__('Security check failed.', 'acknowledgify'), 403);
		}		
		
		// Prevent output buffering issues
		if (ob_get_length()) {
			ob_end_clean();
		}
	
		// Retrieve plugin settings
		$settings = get_option('acknowledgify_settings', array());
	
		// Encode once. Measuring one encoder's output while echoing another's
		// produces a wrong Content-Length whenever the two differ in byte
		// length, which truncates the download.
		$json_data = wp_json_encode( $settings, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES );

		if ( false === $json_data ) {
			wp_die( esc_html__( 'Error exporting settings.', 'acknowledgify' ) );
		}

		// Set headers for JSON file
		header( 'Content-Type: application/json; charset=utf-8' );
		header( 'Content-Disposition: attachment; filename="acknowledgify-settings.json"' );
		header( 'Content-Length: ' . strlen( $json_data ) );
		header( 'Pragma: no-cache' );
		header( 'Expires: 0' );

		// Send JSON response. Already encoded above; escaping would corrupt it.
		// phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
		echo $json_data;
		exit;
    }

	/**
	 * Transient key prefix for the notice shown after an import reloads the page.
	 */
	const IMPORT_NOTICE_TRANSIENT = 'acknowledgify_import_notice';

	/**
	 * Per-user transient key for the pending import notice.
	 *
	 * Scoped to the current user so a second administrator browsing any admin
	 * screen cannot consume the notice meant for whoever ran the import.
	 *
	 * @return string
	 */
	private static function import_notice_key() {
		return self::IMPORT_NOTICE_TRANSIENT . '_' . get_current_user_id();
	}

	/**
	 * Handle a settings import.
	 *
	 * Every failure path returns the same JSON shape -- a data.message string
	 * alongside an accurate HTTP status -- so the client can report the real
	 * reason instead of guessing.
	 */
	public static function acknowledgify_import_settings() {
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_send_json_error( array( 'message' => __( 'Permission denied.', 'acknowledgify' ) ), 403 );
		}

		if ( ! isset( $_SERVER['REQUEST_METHOD'] ) || 'POST' !== $_SERVER['REQUEST_METHOD'] ) {
			wp_send_json_error( array( 'message' => __( 'Invalid request method.', 'acknowledgify' ) ), 405 );
		}

		if ( ! isset( $_POST['acknowledgify_nonce'] ) ||
			! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['acknowledgify_nonce'] ) ), 'acknowledgify_settings_nonce' ) ) {
			wp_send_json_error( array( 'message' => __( 'Security check failed.', 'acknowledgify' ) ), 403 );
		}

		// Read the payload once. It is a JSON document, so it cannot be passed
		// through a string sanitiser before decoding without corrupting the
		// serialisation format itself. The decoded values are sanitized per
		// field by sanitize_settings() below, which also applies the key
		// allow-list.
		// phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- JSON payload; sanitized per field after decoding.
		$raw_settings = isset( $_POST['settings'] ) ? wp_unslash( $_POST['settings'] ) : '';

		if ( ! is_string( $raw_settings ) || '' === trim( $raw_settings ) ) {
			wp_send_json_error( array( 'message' => __( 'No settings provided.', 'acknowledgify' ) ), 400 );
		}

		$settings = json_decode( $raw_settings, true );

		if ( JSON_ERROR_NONE !== json_last_error() || ! is_array( $settings ) ) {
			wp_send_json_error(
				array( 'message' => __( 'Invalid JSON format. Please check your file.', 'acknowledgify' ) ),
				400
			);
		}

		// Run through the same sanitiser the settings form uses, which applies
		// the key allow-list and the correct per-field treatment -- including
		// wp_kses_post() for the multi-line Custom template, which the previous
		// blanket sanitize_text_field() collapsed to a single line.
		$sanitized_array = self::sanitize_settings( $settings );

		// A file with no keys we recognise is not an Acknowledgify export.
		$recognised = array_intersect( array_keys( $settings ), array_keys( $sanitized_array ) );

		if ( empty( $recognised ) ) {
			wp_send_json_error(
				array( 'message' => __( 'No recognised Acknowledgify settings found in this file.', 'acknowledgify' ) ),
				400
			);
		}

		update_option( 'acknowledgify_settings', $sanitized_array );

		// The client reloads so the form shows the imported values; carry the
		// notice across that reload.
		set_transient(
			self::import_notice_key(),
			array(
				'type'    => 'success',
				'message' => sprintf(
					/* translators: %d is the number of settings imported. */
					_n(
						'Settings imported successfully. %d setting was applied.',
						'Settings imported successfully. %d settings were applied.',
						count( $recognised ),
						'acknowledgify'
					),
					count( $recognised )
				),
			),
			MINUTE_IN_SECONDS
		);

		wp_send_json_success(
			array( 'message' => __( 'Settings imported and saved successfully.', 'acknowledgify' ) )
		);
	}

	/**
	 * Render the post-import admin notice, if one is pending.
	 */
	public static function render_import_notice() {
		$notice = get_transient( self::import_notice_key() );

		if ( empty( $notice['message'] ) ) {
			return;
		}

		delete_transient( self::import_notice_key() );

		$class = ( isset( $notice['type'] ) && 'success' === $notice['type'] )
			? 'notice notice-success is-dismissible'
			: 'notice notice-error is-dismissible';

		printf(
			'<div class="%1$s"><p>%2$s</p></div>',
			esc_attr( $class ),
			esc_html( $notice['message'] )
		);
	}
}