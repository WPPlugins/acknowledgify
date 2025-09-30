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

// Section Headers
define( 'ACKNOWLEDGIFY_SECTION_FREELANCER', "Freelancer\n" );
define( 'ACKNOWLEDGIFY_SECTION_TEAM', "Team\n" );
define( 'ACKNOWLEDGIFY_SECTION_PROJECT_CREDITS', "\nProject Credits\n" );

// Freelancer Labels
define( 'ACKNOWLEDGIFY_LABEL_FREELANCER_NAME', 'Freelancer' );
define( 'ACKNOWLEDGIFY_LABEL_FREELANCER_WEBSITE', 'Website' );
define( 'ACKNOWLEDGIFY_LABEL_FREELANCER_EMAIL', 'Email' );
define( 'ACKNOWLEDGIFY_LABEL_FREELANCER_LOCATION', 'Location' );
define( 'ACKNOWLEDGIFY_LABEL_FREELANCER_PROJECT', 'Project' );
define( 'ACKNOWLEDGIFY_LABEL_FREELANCER_ROLE', 'Role' );
define( 'ACKNOWLEDGIFY_LABEL_FREELANCER_THANKS_TO', 'Thanks To' );

// Define constants for Freelancer setting keys
define( 'ACKNOWLEDGIFY_FREELANCER_NAME', 'freelancer_name' );
define( 'ACKNOWLEDGIFY_FREELANCER_WEBSITE', 'freelancer_website' );
define( 'ACKNOWLEDGIFY_FREELANCER_EMAIL', 'freelancer_email' );
define( 'ACKNOWLEDGIFY_FREELANCER_LOCATION', 'freelancer_location' );
define( 'ACKNOWLEDGIFY_FREELANCER_PROJECT', 'freelancer_project' );
define( 'ACKNOWLEDGIFY_FREELANCER_ROLE', 'freelancer_role' );
define( 'ACKNOWLEDGIFY_FREELANCER_THANKS_TO', 'freelancer_thanks_to' );


// Agency Labels
define( 'ACKNOWLEDGIFY_LABEL_AGENCY_NAME', 'Agency' );
define( 'ACKNOWLEDGIFY_LABEL_AGENCY_WEBSITE', 'Website' );
define( 'ACKNOWLEDGIFY_LABEL_AGENCY_CONTACT', 'Contact' );
define( 'ACKNOWLEDGIFY_LABEL_AGENCY_LOCATION', 'Location' );
define( 'ACKNOWLEDGIFY_LABEL_AGENCY_PROJECT', 'Project' );
define( 'ACKNOWLEDGIFY_LABEL_AGENCY_DESIGN', 'Design' );
define( 'ACKNOWLEDGIFY_LABEL_AGENCY_DEVELOPMENT', 'Development' );
define( 'ACKNOWLEDGIFY_LABEL_AGENCY_SEO', 'SEO & Performance' );
define( 'ACKNOWLEDGIFY_LABEL_AGENCY_HOSTING', 'Hosting & Maintenance' );
define( 'ACKNOWLEDGIFY_LABEL_AGENCY_THANKS', 'Special Thanks' );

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

// Define Alert Message
define( 'ACKNOWLEDGIFY_MSG_SELECT_FILE', 'Please select a JSON file to import.' );
define( 'ACKNOWLEDGIFY_MSG_UPLOAD_VALID_JSON', 'Please upload a valid JSON file.' );
define( 'ACKNOWLEDGIFY_MSG_IMPORT_SUCCESS', 'Import successful!' );
define( 'ACKNOWLEDGIFY_MSG_IMPORT_FAILED', 'Import failed. Check the console for details.' );
define( 'ACKNOWLEDGIFY_MSG_INVALID_JSON', 'Invalid JSON file. Please check the file format.' );