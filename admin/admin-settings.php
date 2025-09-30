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
										<option value="freelancer" <?php selected( Helper::get_setting('humans_template', ''), 'freelancer' ); ?>><?php esc_html_e( 'Freelancer Template', 'acknowledgify' ); ?></option>
										<option value="agency" <?php selected( Helper::get_setting('humans_template', ''), 'agency' ); ?>><?php esc_html_e( 'Agency Template', 'acknowledgify' ); ?></option>
										<option value="custom" <?php selected( Helper::get_setting('humans_template', ''), 'custom' ); ?>><?php esc_html_e( 'Custom Template', 'acknowledgify' ); ?></option>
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
										<select name="acknowledgify_settings[custom]" id="custom_selector">
											<optgroup label="<?php esc_attr_e( 'Team & Credits', 'acknowledgify' ); ?>">
												<option value="name" <?php selected( Helper::get_setting('custom', ''), 'name' ); ?>><?php esc_html_e( 'Individual or Company Name', 'acknowledgify' ); ?></option>
												<option value="role" <?php selected( Helper::get_setting('custom', ''), 'role' ); ?>><?php esc_html_e( 'Role/Contribution', 'acknowledgify' ); ?></option>
												<option value="website" <?php selected( Helper::get_setting('custom', ''), 'website' ); ?>><?php esc_html_e( 'Website/Portfolio', 'acknowledgify' ); ?></option>
												<option value="contact" <?php selected( Helper::get_setting('custom', ''), 'contact' ); ?>><?php esc_html_e( 'Contact Info', 'acknowledgify' ); ?></option>
												<option value="location" <?php selected( Helper::get_setting('custom', ''), 'location' ); ?>><?php esc_html_e( 'Location (Optional)', 'acknowledgify' ); ?></option>
											</optgroup>
											<optgroup label="<?php esc_attr_e( 'Project Information', 'acknowledgify' ); ?>">
												<option value="project" <?php selected( Helper::get_setting('custom', ''), 'project' ); ?>><?php esc_html_e( 'Project Name', 'acknowledgify' ); ?></option>
												<option value="type" <?php selected( Helper::get_setting('custom', ''), 'type' ); ?>><?php esc_html_e( 'Project Type', 'acknowledgify' ); ?></option>
												<option value="date" <?php selected( Helper::get_setting('custom', ''), 'date' ); ?>><?php esc_html_e( 'Completion Date', 'acknowledgify' ); ?></option>
											</optgroup>
											<optgroup label="<?php esc_attr_e( 'Technologies Used', 'acknowledgify' ); ?>">
												<option value="cms" <?php selected( Helper::get_setting('custom', ''), 'cms' ); ?>><?php esc_html_e( 'CMS or Framework', 'acknowledgify' ); ?></option>
												<option value="frontend" <?php selected( Helper::get_setting('custom', ''), 'frontend' ); ?>><?php esc_html_e( 'Frontend Stack', 'acknowledgify' ); ?></option>
												<option value="backend" <?php selected( Helper::get_setting('custom', ''), 'backend' ); ?>><?php esc_html_e( 'Backend Stack', 'acknowledgify' ); ?></option>
												<option value="hosting" <?php selected( Helper::get_setting('custom', ''), 'hosting' ); ?>><?php esc_html_e( 'Hosting Provider', 'acknowledgify' ); ?></option>
												<option value="security" <?php selected( Helper::get_setting('custom', ''), 'security' ); ?>><?php esc_html_e( 'Security & Performance Tools', 'acknowledgify' ); ?></option>
											</optgroup>
											<optgroup label="<?php esc_attr_e( 'Licensing & Copyright', 'acknowledgify' ); ?>">
												<option value="copyright" <?php selected( Helper::get_setting('custom', ''), 'copyright' ); ?>><?php esc_html_e( 'Copyright Holder', 'acknowledgify' ); ?></option>
												<option value="license" <?php selected( Helper::get_setting('custom', ''), 'license' ); ?>><?php esc_html_e( 'License Type', 'acknowledgify' ); ?></option>
											</optgroup>
											<optgroup label="<?php esc_attr_e( 'Acknowledgments & Special Thanks', 'acknowledgify' ); ?>">
												<option value="thanks" <?php selected( Helper::get_setting('custom', ''), 'thanks' ); ?>><?php esc_html_e( 'People or Teams', 'acknowledgify' ); ?></option>
												<option value="powered" <?php selected( Helper::get_setting('custom', ''), 'powered' ); ?>><?php esc_html_e( 'Frameworks & Tools', 'acknowledgify' ); ?></option>
											</optgroup>
											<optgroup label="<?php esc_attr_e( 'Last Updated', 'acknowledgify' ); ?>">
												<option value="update" <?php selected( Helper::get_setting('custom', ''), 'update' ); ?>><?php esc_html_e( 'Update Date', 'acknowledgify' ); ?></option>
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
									<input type="text" name="acknowledgify_settings[footer_link_text]" value="<?php echo esc_attr( Helper::get_setting('footer_link_text', 'Made by Acknowledgify') ); ?>" class="regular-text" />
									<div class="ack-desc">
										<p>You can use &lt;strong&gt;, &lt;em&gt;, &lt;b&gt;, &lt;i&gt;, and &lt;u&gt; tags.</p>
										<p><code>Made by &lt;em&gt;Acknowledgify&lt;/em&gt;</code></p>
										<p>You can use CSS classes for &lt;span&gt; and &lt;div&gt; elements.</p>
										<p><code>Made by &lt;div class="ack-desc"&gt;Acknowledgify&lt;/div&gt;</code></p>
									</div>
								</td>
							</tr>
							<tr>
								<th scope="row"><?php esc_html_e( 'Link URL', 'acknowledgify' ); ?></th>
								<td>
									<input type="url" name="acknowledgify_settings[footer_link_url]" value="<?php echo esc_attr( Helper::get_setting('footer_link_url', 'https://acknowledgify.com') ); ?>" class="regular-text" />
								</td>
							</tr>
							<tr>
								<th scope="row"><?php esc_html_e( 'Placement Options', 'acknowledgify' ); ?></th>
								<td>
									<select name="acknowledgify_settings[footer_placement_options]" id = "placement-options">
										<option value="auto_insert" <?php selected( Helper::get_setting('footer_placement_options', ''), 'auto_insert' ); ?>>Auto-insert</option>
										<option value="shortcode" <?php selected( Helper::get_setting('footer_placement_options', ''), 'shortcode' ); ?>>Shortcode</option>
										<option value="php_snippet" <?php selected( Helper::get_setting('footer_placement_options', ''), 'php_snippet' ); ?>>PHP Snippet</option>
									</select>
								</td>
							</tr>
							<tr id="text-colour-section">
								<th scope="row"><?php esc_html_e( 'Text Colour', 'acknowledgify' ); ?></th>
								<td>
									<input type="text" name="acknowledgify_settings[footer_text_color]" value="<?php echo esc_attr( Helper::get_setting('footer_text_color', '#000000') ); ?>" class="regular-text ack-color-picker" />
								</td>
							</tr>
							<tr id="font-size-section">
								<th scope="row"><?php esc_html_e( 'Font Size', 'acknowledgify' ); ?></th>
								<td>
									<select name="acknowledgify_settings[footer_font_size]">
										<option value="8px" <?php selected( Helper::get_setting('footer_font_size', ''), '8px' ); ?>>8px</option>
										<option value="9px" <?php selected( Helper::get_setting('footer_font_size', ''), '9px' ); ?>>9px</option>
										<option value="10px" <?php selected( Helper::get_setting('footer_font_size', ''), '10px' ); ?>>10px</option>
										<option value="11px" <?php selected( Helper::get_setting('footer_font_size', ''), '11px' ); ?>>11px</option>
										<option value="12px" <?php selected( Helper::get_setting('footer_font_size', ''), '12px' ); ?>>12px</option>
										<option value="14px" <?php selected( Helper::get_setting('footer_font_size', ''), '14px' ); ?>>14px</option>
										<option value="16px" <?php selected( Helper::get_setting('footer_font_size', ''), '16px' ); ?>>16px</option>
										<option value="18px" <?php selected( Helper::get_setting('footer_font_size', ''), '18px' ); ?>>18px</option>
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
										<p>You can also use this shortcode in your content (post, page, post type...):</p>
										<p><code>[acknowledgify_madeby_footer]</code></p>
									</div>
								</td>
							</tr>
							<tr id="php-section">
								<th scope="row"><?php esc_html_e( 'PHP Snippet instructions', 'acknowledgify' ); ?></th>
								<td >
									<div class="ack-desc">
										<p>Copy and paste this function into your theme (e.g. header.php) to enable your breadcrumbs:</p>
										<p><code>&lt;?php if (function_exists(&#039;acknowledgify_display_madeby_footer&#039;)) { echo acknowledgify_display_madeby_footer(); } ?&gt;</code></p>
										<p>This function accepts 1 parameter: true/false for echo/return Default:true.</p>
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

		// Enqueue the admin settings script
		wp_enqueue_script( 
			'admin-settings-script', 
			$plugin_url . 'js/admin-settings.js', 
			[ 'jquery' ], 
			$plugin_version,  // Explicit version number
			true 
		);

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
			'FREELANCER_HEADER' => ACKNOWLEDGIFY_SECTION_FREELANCER,
			'FREELANCER_LABEL' => ACKNOWLEDGIFY_LABEL_FREELANCER_NAME, 
			'WEBSITE_LABEL' => ACKNOWLEDGIFY_LABEL_FREELANCER_WEBSITE,
			'EMAIL_LABEL' => ACKNOWLEDGIFY_LABEL_FREELANCER_EMAIL,
			'LOCATION_LABEL' => ACKNOWLEDGIFY_LABEL_FREELANCER_LOCATION,
			'PROJECT_CREDITS_HEADER' => ACKNOWLEDGIFY_SECTION_PROJECT_CREDITS,
			'PROJECT_LABEL' => ACKNOWLEDGIFY_LABEL_FREELANCER_PROJECT,
			'ROLE_LABEL' => ACKNOWLEDGIFY_LABEL_FREELANCER_ROLE,
			'THANKS_TO_LABEL' => ACKNOWLEDGIFY_LABEL_FREELANCER_THANKS_TO,

			// Add agency specific labels
			'AGENCY_HEADER' => ACKNOWLEDGIFY_SECTION_TEAM,
			'AGENCY_LABEL' => ACKNOWLEDGIFY_LABEL_AGENCY_NAME,
			'AGENCY_WEBSITE_LABEL' => ACKNOWLEDGIFY_LABEL_AGENCY_WEBSITE,
			'AGENCY_CONTACT_LABEL' => ACKNOWLEDGIFY_LABEL_AGENCY_CONTACT,
			'AGENCY_LOCATION_LABEL' => ACKNOWLEDGIFY_LABEL_AGENCY_LOCATION,
			'AGENCY_PROJECT_LABEL' => ACKNOWLEDGIFY_LABEL_AGENCY_PROJECT,
			'AGENCY_DESIGN_LABEL' => ACKNOWLEDGIFY_LABEL_AGENCY_DESIGN,
			'AGENCY_DEVELOPMENT_LABEL' => ACKNOWLEDGIFY_LABEL_AGENCY_DEVELOPMENT,
			'AGENCY_SEO_LABEL' => ACKNOWLEDGIFY_LABEL_AGENCY_SEO,
			'AGENCY_HOSTING_LABEL' => ACKNOWLEDGIFY_LABEL_AGENCY_HOSTING,
			'AGENCY_THANKS_LABEL' => ACKNOWLEDGIFY_LABEL_AGENCY_THANKS,

			// Alert Message
			'MSG_SELECT_FILE' => __('Please select a JSON file to import.', 'acknowledgify'),
			'MSG_UPLOAD_VALID_JSON' => __('Please upload a valid JSON file.', 'acknowledgify'),
			'MSG_IMPORT_SUCCESS' => __('Import successful!', 'acknowledgify'),
			'MSG_IMPORT_FAILED' => __('Import failed. Check the console for details.', 'acknowledgify'),
			'MSG_INVALID_JSON' => __('Invalid JSON file. Please check the file format.', 'acknowledgify'),
		));
	}

	/**
	 * Validate and sanitize settings before saving.
	 */
	public static function validate_and_save_settings( $input ) {
		// Ensure input is an array to prevent errors
		if ( ! is_array( $input ) ) {
			return [];
		}

		// Verify nonce before processing (only if the request is from an admin page)
		if ( isset( $_POST['acknowledgify_nonce'] ) ) {
			$nonce = sanitize_text_field(wp_unslash( $_POST['acknowledgify_nonce'] ));

			if ( ! wp_verify_nonce( $nonce, 'acknowledgify_settings_nonce' ) ) {
				wp_die( esc_html__( 'Security check failed.', 'acknowledgify' ) );
			}
		}

		// Sanitize settings
		$new_input = array();
		
		// General Settings.
		$new_input['enable_humans_txt']  = isset( $input['enable_humans_txt'] ) ? $input['enable_humans_txt'] : 0;
		$new_input['enable_meta_tags']   = isset( $input['enable_meta_tags'] )   ? $input['enable_meta_tags'] : 0;
		$new_input['enable_footer_link'] = isset( $input['enable_footer_link'] ) ? $input['enable_footer_link'] : 0;

		// humans.txt Settings.
		$new_input['humans_template']       = sanitize_text_field( $input['humans_template'] ?? 'freelancer' );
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
		$new_input['footer_link_text']    = sanitize_text_field( $input['footer_link_text'] ?? 'Made by Acknowledgify' );
		$new_input['footer_link_url']     = esc_url_raw( $input['footer_link_url'] ?? 'https://youragency.com' );
		$new_input['footer_text_color']   = sanitize_hex_color( $input['footer_text_color'] ?? '#000000' );
		$new_input['footer_font_size']    = sanitize_text_field( $input['footer_font_size'] ?? '16px' );
		$new_input['footer_custom_class'] = sanitize_text_field( $input['footer_custom_class'] ?? '' );
		$new_input['footer_placement_options'] = sanitize_text_field( $input['footer_placement_options'] ?? 'auto_insert' );

		return $new_input;
	}
	public static function acknowledgify_export_settings() {
		if ( ! current_user_can('manage_options') ) {
			wp_die(esc_html__('You do not have permission to export settings.', 'acknowledgify'), 403);
		}
		if ( $_SERVER['REQUEST_METHOD'] !== 'GET' ) {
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
	
		// Convert settings to JSON
		$json_data = json_encode($settings, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES);
	
		if ($json_data === false) {
			wp_die('Error exporting settings.');
		}
	
		// Set headers for JSON file
		header('Content-Type: application/json');
		header('Content-Disposition: attachment; filename="acknowledgify-settings.json"');
		header('Content-Length: ' . strlen($json_data));
		header('Pragma: no-cache');
		header('Expires: 0');
	
		// Send JSON response
		// Ignore WordPress.Security.EscapeOutput.OutputNotEscaped
		echo wp_json_encode($settings, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES);
		exit;
    }

	public static function acknowledgify_import_settings() {
		if ( ! current_user_can('manage_options') ) {
			wp_send_json_error(['message' => __('Permission denied.', 'acknowledgify')], 403);
		}
		if ( $_SERVER['REQUEST_METHOD'] !== 'POST' ) {
			wp_send_json_error(['message' => __('Invalid request method.', 'acknowledgify')], 405);
		}
		
		if ( ! isset($_POST['acknowledgify_nonce']) ||
			! wp_verify_nonce( sanitize_text_field( wp_unslash($_POST['acknowledgify_nonce']) ), 'acknowledgify_settings_nonce') ) {
			wp_send_json_error(['message' => __('Security check failed.', 'acknowledgify')], 403);
		}
		
		// Check if 'settings' exists and is not empty
		if (isset($_POST['settings']) && !empty($_POST['settings'])) {
        
			// Sanitize at the point of assignment (to avoid PHPCS error)
			$raw_settings = sanitize_textarea_field(wp_unslash($_POST['settings'])); 
	
			// Decode the JSON string
			$settings = json_decode($raw_settings, true);
	
			// Validate JSON format
			if (json_last_error() === JSON_ERROR_NONE && is_array($settings)) {
	
				// Sanitize each setting deeply
				$sanitized_array = array_map(function($item) {
					return is_array($item) ? array_map('sanitize_text_field', $item) : sanitize_text_field($item);
				}, $settings);
	
				// Update WordPress option
				update_option('acknowledgify_settings', $sanitized_array);
	
				// Return success response
				wp_send_json_success([
					'message' => 'Settings imported and saved successfully.'
				]);
			} else {
				// Invalid JSON format
				wp_send_json_error('Invalid JSON format. Please check your file.');
			}
		} else {
			// No settings provided
			wp_send_json_error('No settings provided.');
		}
	}
}