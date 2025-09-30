/* global console */ ;
(function ($) {
    "use strict";

    $(document).ready(function(){
        // Tab navigation: show selected tab and hide others.
        $('.nav-tab-wrapper a').click(function(e){
            e.preventDefault();
            $('.nav-tab-wrapper a').removeClass('nav-tab-active');
            $(this).addClass('nav-tab-active');
            var target = $(this).attr('href');
            $('.ack-tab-content').hide();
            $(target).show();
        });

        //Returns a formatted string for a field and its non-empty value.
        function formatNonEmptyField(label, value) {
            if (!value) return '';
        
            return `${label}: ${value}\n`;
        }

        //Check in General Settings
        $('#acknowledgify_enable_humans_txt, #acknowledgify_enable_meta_tags, #acknowledgify_enable_footer_link').on('change', function() {
            $(this).attr('data-toggle', $(this).is(':checked') ? '1' : '0');
        });

        // Toggle template forms based on the humans.txt template selection.
        function toggleTemplateForms(){
            var template = $('#humans_template_selector').val();
            $('#template-freelancer, #template-agency, #template-custom').hide();
            if( template === 'freelancer' ){
                $('#template-freelancer').show();
            } else if( template === 'agency' ){
                $('#template-agency').show();
            } else if( template === 'custom' ){
                $('#template-custom').show();
            }
        }
        $('#humans_template_selector').on('change', toggleTemplateForms);
        toggleTemplateForms();

        // Update Freelancer preview.
        function updateFreelancerPreview(){
            var preview = acknowledgify_vars.HEADER_FIXED;
            var freelancer_content = "";
            var project_credits_content = "";

            freelancer_content += formatNonEmptyField(acknowledgify_vars.FREELANCER_LABEL, $('#freelancer_name').val().trim());
            freelancer_content += formatNonEmptyField(acknowledgify_vars.WEBSITE_LABEL, $('#freelancer_website').val().trim());
            freelancer_content += formatNonEmptyField(acknowledgify_vars.EMAIL_LABEL, $('#freelancer_email').val().trim());
            freelancer_content += formatNonEmptyField(acknowledgify_vars.LOCATION_LABEL, $('#freelancer_location').val().trim());
            if(freelancer_content != ''){
                preview += acknowledgify_vars.FREELANCER_HEADER;
                preview += freelancer_content;
            }

            project_credits_content += formatNonEmptyField(acknowledgify_vars.PROJECT_LABEL, $('#freelancer_project').val().trim());
            project_credits_content += formatNonEmptyField(acknowledgify_vars.ROLE_LABEL, $('#freelancer_role').val().trim());
            project_credits_content += formatNonEmptyField(acknowledgify_vars.THANKS_TO_LABEL, $('#freelancer_thanks_to').val().trim());
            if(project_credits_content != ''){
                preview += acknowledgify_vars.PROJECT_CREDITS_HEADER;
                preview += project_credits_content;
            }

            $('#freelancer_preview').val(preview);
        }
        $('#freelancer_name, #freelancer_website, #freelancer_email, #freelancer_location, #freelancer_project, #freelancer_role, #freelancer_thanks_to')
            .on('input', updateFreelancerPreview);
        updateFreelancerPreview();

        // Update Agency preview.
        function updateAgencyPreview(){
            var preview = acknowledgify_vars.HEADER_FIXED;
            var team_content = "";
            var project_credits_content = "";
            
            team_content += formatNonEmptyField(acknowledgify_vars.AGENCY_LABEL, $('#agency_name').val().trim());
            team_content += formatNonEmptyField(acknowledgify_vars.AGENCY_WEBSITE_LABEL, $('#agency_website').val().trim());
            team_content += formatNonEmptyField(acknowledgify_vars.AGENCY_CONTACT_LABEL, $('#agency_contact').val().trim());
            team_content += formatNonEmptyField(acknowledgify_vars.AGENCY_LOCATION_LABEL, $('#agency_location').val().trim());
            if(team_content != ''){
                preview += acknowledgify_vars.AGENCY_HEADER;
                preview += team_content;
            }           

            project_credits_content += formatNonEmptyField(acknowledgify_vars.AGENCY_PROJECT_LABEL, $('#agency_project').val().trim());
            project_credits_content += formatNonEmptyField(acknowledgify_vars.AGENCY_DESIGN_LABEL, $('#agency_design').val().trim());
            project_credits_content += formatNonEmptyField(acknowledgify_vars.AGENCY_DEVELOPMENT_LABEL, $('#agency_development').val().trim());
            project_credits_content += formatNonEmptyField(acknowledgify_vars.AGENCY_SEO_LABEL, $('#agency_seo').val().trim());
            project_credits_content += formatNonEmptyField(acknowledgify_vars.AGENCY_HOSTING_LABEL, $('#agency_hosting').val().trim());
            project_credits_content += formatNonEmptyField(acknowledgify_vars.AGENCY_THANKS_LABEL, $('#agency_thanks').val().trim());
            if(project_credits_content != ''){
                preview += acknowledgify_vars.PROJECT_CREDITS_HEADER;
                preview += project_credits_content;
            }

            $('#agency_preview').val(preview);
        }
        $('#agency_name, #agency_website, #agency_contact, #agency_location, #agency_project, #agency_design, #agency_development, #agency_seo, #agency_hosting, #agency_thanks')
            .on('input', updateAgencyPreview);
        updateAgencyPreview();

        // Update Custom preview.
        function updateCustomPreview(){
            var preview = acknowledgify_vars.HEADER_FIXED;
            preview += $('#custom_template_content').val();
            $('#custom_preview').val(preview);
        }
        $('#custom_template_content').on('input', updateCustomPreview);
        updateCustomPreview();

        // Handles the change of the section when a new placement option is selected.
        function onPlacementOptionChange(){
            var template = $('#placement-options').val();

            $('#shortcode-section, #php-section').hide();
            $('#text-colour-section, #font-size-section').hide();

            switch(template)
            {
                case 'auto_insert':
                    //Display text color and font size only when Auto-Insert mode is enabled.
                    $('#text-colour-section, #font-size-section').show();
                    break;
                case 'shortcode':
                    $('#shortcode-section').show();
                    break;
                case 'php_snippet':
                    $('#php-section').show();
                    break;
            }
        }

        $('#placement-options').on('change', onPlacementOptionChange);
        onPlacementOptionChange();

        // Handles the change of the section when a new custom template option is selected.
        function onCustomTemplateOptionChange () {
            var selectedOption = $('#custom_selector option:selected');
            var optgroupLabel = selectedOption.closest('optgroup').attr('label');
            $('.custom_choice_info').hide();
            $('#custom_' + selectedOption.val()).show();
        }
        $('#custom_selector').on('change', onCustomTemplateOptionChange);
        onCustomTemplateOptionChange();

        // Handles copying the content from customchoiceinfo and pasting it into customtemplatecontent.
        function copyToCustomTemplateContent (event) {
            event.preventDefault();

            var selectedOption = $('#custom_selector');
            var contentToCopy = $('#custom_' + selectedOption.val()).text().trim();

            let templateContent = $('#custom_template_content');
            templateContent.val(templateContent.val() + contentToCopy + '\n');
            updateCustomPreview();
        }
        $('#copyPasteButton').on('click', copyToCustomTemplateContent);

        $('#acknowledgify_export_button').on('click', function(e) {
            e.preventDefault();            
			window.location.href = 
                acknowledgify_vars.admin_url + 
                "?action=" + acknowledgify_vars.export_action + 
                "&acknowledgify_nonce=" + encodeURIComponent(acknowledgify_vars.nonce);
        });

        // Handle file selection for import
        $('#acknowledgify_import_button').on('click', function(e) {
            e.preventDefault();
            $('#acknowledgify_import_input').click(); // Trigger file selection
        });

        // Handle import when the "Import Settings" button is clicked
        $('#acknowledgify_import_settings_button').on('click', function(e) {
            //e.preventDefault();
    
            let fileInput = $('#acknowledgify_import_file')[0];
            let file = fileInput.files[0];
    
            if (!file) {
                alert(acknowledgify_vars.MSG_SELECT_FILE);
                return;
            }
    
            // Ensure file is a JSON file
            if (file.type !== "application/json") {
                alert(acknowledgify_vars.MSG_UPLOAD_VALID_JSON);
                return;
            }
    
            let reader = new FileReader();
    
            reader.onload = function(event) {
                try {
                    let jsonData = JSON.parse(event.target.result);
    
                    // Send data to server via AJAX
                    $.ajax({
                        url: acknowledgify_vars.admin_url + "?action=" + acknowledgify_vars.import_action,
                        type: 'POST',
						data: { 
                            settings: JSON.stringify(jsonData),
                            acknowledgify_nonce: acknowledgify_vars.nonce
                        },
                        success: function(response) {
                            alert(acknowledgify_vars.MSG_IMPORT_SUCCESS);
                            location.reload();
                        },
                        error: function(xhr, status, error) {
                            console.error('Import failed:', error, xhr.responseText);
                            alert(acknowledgify_vars.MSG_IMPORT_FAILED);
                        }
                    });
                } catch (err) {
                    alert(acknowledgify_vars.MSG_INVALID_JSON);
                    console.error('Parsing error:', err);
                }
            };
    
            reader.readAsText(file);
        });
    });
})(jQuery, window, document);