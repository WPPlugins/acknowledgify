<?php
// Prevent direct access
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

// Get the site URL
$site_url = get_site_url();

// General Settings
define( 'ACKNOWLEDGIFY_IMPORT_ACTION', "acknowledgify_import" );
define( 'ACKNOWLEDGIFY_EXPORT_ACTION', "acknowledgify_export" );

// Humans.txt header
define( 'ACKNOWLEDGIFY_HUMANS_TXT_HEADER', "# humans.txt for {$site_url}\n# This file acknowledges the people behind this website\n# More about humans.txt: http://humanstxt.org/\n\n" );

// Section headers and field labels are translatable and therefore cannot live
// here: constants are evaluated at file load, before the text domain is
// available. See Humans_txt::get_labels().

// Define constants for Freelancer setting keys
define( 'ACKNOWLEDGIFY_FREELANCER_NAME', 'freelancer_name' );
define( 'ACKNOWLEDGIFY_FREELANCER_WEBSITE', 'freelancer_website' );
define( 'ACKNOWLEDGIFY_FREELANCER_EMAIL', 'freelancer_email' );
define( 'ACKNOWLEDGIFY_FREELANCER_LOCATION', 'freelancer_location' );
define( 'ACKNOWLEDGIFY_FREELANCER_PROJECT', 'freelancer_project' );
define( 'ACKNOWLEDGIFY_FREELANCER_ROLE', 'freelancer_role' );
define( 'ACKNOWLEDGIFY_FREELANCER_THANKS_TO', 'freelancer_thanks_to' );


// Define constants for Agency setting keys
define( 'ACKNOWLEDGIFY_AGENCY_NAME', 'agency_name' );
define( 'ACKNOWLEDGIFY_AGENCY_WEBSITE', 'agency_website' );
define( 'ACKNOWLEDGIFY_AGENCY_CONTACT', 'agency_contact' );
define( 'ACKNOWLEDGIFY_AGENCY_LOCATION', 'agency_location' );
define( 'ACKNOWLEDGIFY_AGENCY_PROJECT', 'agency_project' );
define( 'ACKNOWLEDGIFY_AGENCY_DESIGN', 'agency_design' );
define( 'ACKNOWLEDGIFY_AGENCY_DEVELOPMENT', 'agency_development' );
define( 'ACKNOWLEDGIFY_AGENCY_SEO', 'agency_seo' );
define( 'ACKNOWLEDGIFY_AGENCY_HOSTING', 'agency_hosting' );
define( 'ACKNOWLEDGIFY_AGENCY_THANKS', 'agency_thanks' );

// Meta Fields Keys
define( 'ACKNOWLEDGIFY_META_AUTHOR', 'meta_author' );
define( 'ACKNOWLEDGIFY_META_DESIGNER', 'meta_designer' );
define( 'ACKNOWLEDGIFY_META_DEVELOPER', 'meta_developer' );
define( 'ACKNOWLEDGIFY_META_COPYRIGHT', 'meta_copyright' );
define( 'ACKNOWLEDGIFY_META_OWNER', 'meta_owner' );
define( 'ACKNOWLEDGIFY_META_PUBLISHER', 'meta_publisher' );
define( 'ACKNOWLEDGIFY_META_MANAGE', 'meta_manage' );
define( 'ACKNOWLEDGIFY_META_POWER', 'meta_power' );
define( 'ACKNOWLEDGIFY_META_ACKNOWLEDGMENT', 'meta_acknowledgment' );

// Define constants for each meta tag label
define( 'ACKNOWLEDGIFY_META_LABEL_AUTHOR', 'author' );
define( 'ACKNOWLEDGIFY_META_LABEL_DESIGNER', 'designer' );
define( 'ACKNOWLEDGIFY_META_LABEL_DEVELOPER', 'developer' );
define( 'ACKNOWLEDGIFY_META_LABEL_COPYRIGHT', 'copyright' );
define( 'ACKNOWLEDGIFY_META_LABEL_OWNER', 'owner' );
define( 'ACKNOWLEDGIFY_META_LABEL_PUBLISHER', 'publisher' );
define( 'ACKNOWLEDGIFY_META_LABEL_MANAGE', 'managed-by' );
define( 'ACKNOWLEDGIFY_META_LABEL_POWER', 'powered-by' );
define( 'ACKNOWLEDGIFY_META_LABEL_ACKNOWLEDGMENT', 'acknowledgment' );

// Alert messages formerly defined here were unused: the translated strings are
// built inline in Settings::enqueue_admin_scripts() and passed to JavaScript.