/**
 * Acknowledgify settings screen.
 *
 * Written against the DOM directly rather than through jQuery selectors on
 * hard-coded ids: everything is found by data attribute, so adding a field or
 * a template does not mean editing this file.
 *
 * @package Acknowledgify
 */

( function ( wp, config ) {
	'use strict';

	if ( ! config ) {
		return;
	}

	var i18n = config.i18n || {};

	/**
	 * Announce a message to screen readers, if wp.a11y is available.
	 *
	 * @param {string} message Text to announce.
	 */
	function announce( message ) {
		if ( wp && wp.a11y && wp.a11y.speak ) {
			wp.a11y.speak( message );
		}
	}

	/**
	 * Substitute a single %s in a translated string.
	 *
	 * @param {string} template String containing %s.
	 * @param {string} value    Replacement.
	 * @return {string} Result.
	 */
	function format( template, value ) {
		return String( template || '' ).replace( '%s', value );
	}

	/**
	 * Resolve placeholder tokens for the preview.
	 *
	 * The same registry PHP uses is passed down as a resolved map, so the
	 * preview shows exactly what the file will contain without a round trip
	 * to the server. Unknown tokens are left visible so a typo is obvious.
	 *
	 * @param {string} text Raw field value.
	 * @return {string} Text with known tokens replaced.
	 */
	function resolveTokens( text ) {
		if ( ! text || text.indexOf( '%%' ) === -1 ) {
			return text || '';
		}

		var tokens = config.tokens || {};

		return text.replace(
			/%%([A-Za-z0-9_]+)%%/g,
			function ( match, name ) {
				var key = name.toLowerCase();

				return Object.prototype.hasOwnProperty.call( tokens, key ) ? tokens[ key ] : match;
			}
		);
	}

	/**
	 * Read a field by id and return its trimmed, token-resolved value.
	 *
	 * @param {string} id Element id.
	 * @return {string} Value.
	 */
	function fieldValue( id ) {
		var el = document.getElementById( id );

		return el ? resolveTokens( el.value ).trim() : '';
	}

	/**
	 * Format one "Label: value" line, or nothing when the value is empty.
	 *
	 * @param {string} label Label text.
	 * @param {string} value Field value.
	 * @return {string} Line including trailing newline, or ''.
	 */
	function line( label, value ) {
		if ( ! value ) {
			return '';
		}

		return label + ': ' + value + '\n';
	}

	// ---------------------------------------------------------------------
	// Tabs
	// ---------------------------------------------------------------------

	/**
	 * Wire up the tab list.
	 *
	 * The tabs were plain anchors switched with a click handler: no ARIA
	 * roles, no arrow-key movement, and the active tab was lost on save
	 * because options.php redirects without the fragment. The active tab is
	 * now carried in the referer the Settings API redirects back to.
	 */
	function initTabs() {
		var tabs = Array.prototype.slice.call( document.querySelectorAll( '[data-ack-tab]' ) );

		if ( ! tabs.length ) {
			return;
		}

		var referer = document.querySelector( 'input[name="_wp_http_referer"]' );

		function activate( tab, focus ) {
			tabs.forEach(
				function ( candidate ) {
					var isCurrent = candidate === tab;
					var panel     = document.getElementById( candidate.getAttribute( 'aria-controls' ) );

					candidate.classList.toggle( 'nav-tab-active', isCurrent );
					candidate.setAttribute( 'aria-selected', isCurrent ? 'true' : 'false' );
					candidate.setAttribute( 'tabindex', isCurrent ? '0' : '-1' );

					if ( panel ) {
							panel.hidden = ! isCurrent;
					}
				}
			);

			if ( focus ) {
				tab.focus();
			}

			var slug = tab.getAttribute( 'data-ack-tab' );

			// Saving posts to options.php, which redirects back to whatever is
			// in _wp_http_referer. Putting the tab there is what makes the tab
			// survive a save.
			if ( referer && config.pageUrl ) {
				referer.value = config.pageUrl + '&ack_tab=' + encodeURIComponent( slug );
			}

			/*
			 * Reflect the tab in the query string, not in a fragment.
			 *
			 * A fragment of #ack-tab-<slug> matched the id of the tab anchor
			 * itself, and browsers carry fragments through a redirect. Saving
			 * therefore landed on ...&ack_tab=general#ack-tab-general, the
			 * browser performed fragment navigation to a focusable anchor and
			 * focused it, and because that is not pointer focus the
			 * :focus-visible ring appeared on the tab after every save.
			 *
			 * ack_tab is what the server reads anyway, so it is the honest
			 * thing to put in the address bar, and a copied URL still reopens
			 * the right tab.
			 */
			if ( window.history && window.history.replaceState && config.pageUrl ) {
				window.history.replaceState(
					null,
					'',
					config.pageUrl + '&ack_tab=' + encodeURIComponent( slug )
				);
			}
		}

		tabs.forEach(
			function ( tab, index ) {
				tab.addEventListener(
					'click',
					function ( event ) {
						event.preventDefault();
						activate( tab, false );
					}
				);

				tab.addEventListener(
					'keydown',
					function ( event ) {
						var target = null;

						switch ( event.key ) {
							case 'ArrowRight':
							case 'ArrowDown':
								target = tabs[ ( index + 1 ) % tabs.length ];
									break;
							case 'ArrowLeft':
							case 'ArrowUp':
								target = tabs[ ( index - 1 + tabs.length ) % tabs.length ];
								break;
							case 'Home':
								target = tabs[ 0 ];
								break;
							case 'End':
								target = tabs[ tabs.length - 1 ];
								break;
							default:
								return;
						}

						event.preventDefault();
						activate( target, true );
					}
				);
			}
		);

		// ack_tab in the query string is the single source of truth for which
		// tab is open, and the server has already applied it, so there is
		// nothing to reconcile here.
		var active = document.querySelector( '[data-ack-tab][aria-selected="true"]' );

		if ( active ) {
			activate( active, false );
		}
	}

	// ---------------------------------------------------------------------
	// Feature toggles
	// ---------------------------------------------------------------------

	/**
	 * Reflect a feature toggle immediately, without waiting for a save.
	 *
	 * Every tab is always visible now. What changes live is the "Off" badge on
	 * the tab and the notice at the top of the panel, so flipping a switch has
	 * a visible effect straight away.
	 */
	function initFeatureToggles() {
		var toggles = document.querySelectorAll( '[data-ack-feature]' );

		function sync( toggle ) {
			var key = toggle.getAttribute( 'data-ack-feature' );
			var on  = toggle.checked;

			document.querySelectorAll( '[data-ack-state-for="' + key + '"]' ).forEach(
				function ( badge ) {
					badge.hidden = on;
				}
			);

			document.querySelectorAll( '[data-ack-off-notice="' + key + '"]' ).forEach(
				function ( notice ) {
					notice.hidden = on;
				}
			);
		}

		toggles.forEach(
			function ( toggle ) {
				toggle.addEventListener(
					'change',
					function () {
						sync( toggle );
					}
				);

				sync( toggle );
			}
		);
	}

	// ---------------------------------------------------------------------
	// humans.txt template switching
	// ---------------------------------------------------------------------

	/**
	 * Show the fields for the selected template and hide the rest.
	 */
	function initTemplates() {
		var selector = document.getElementById( 'ack-humans-template' );

		if ( ! selector ) {
			return;
		}

		function sync() {
			var selected = selector.value;

			document.querySelectorAll( '[data-ack-template]' ).forEach(
				function ( block ) {
					block.hidden = block.getAttribute( 'data-ack-template' ) !== selected;
				}
			);

			// The Custom template is free text, so the guided credit rows do
			// not apply to it.
			document.querySelectorAll( '[data-ack-credits-section]' ).forEach(
				function ( section ) {
					section.hidden = section.getAttribute( 'data-ack-credits-section' ) !== selected;
				}
			);

			updatePreview();
		}

		selector.addEventListener( 'change', sync );
		sync();
	}

	// ---------------------------------------------------------------------
	// Credits repeater
	// ---------------------------------------------------------------------

	/**
	 * Renumber every credit row so field names stay a dense 0..n sequence and
	 * the labels a screen reader reads match what is on screen.
	 *
	 * @param {Element} container The repeater root.
	 */
	function renumberCredits( container ) {
		var rows      = container.querySelectorAll( '[data-ack-credit-row]' );
		var empty     = container.querySelector( '[data-ack-credits-empty]' );
		var addButton = container.querySelector( '[data-ack-credits-add]' );
		var max       = parseInt( container.getAttribute( 'data-ack-max' ), 10 ) || 20;

		rows.forEach(
			function ( row, index ) {
				var number = String( index + 1 );

				row.setAttribute( 'data-ack-credit-row', String( index ) );

				var legend = row.querySelector( 'legend' );

				if ( legend ) {
						legend.textContent = format( i18n.creditNumber, number );
				}

				var removeLabel = row.querySelector( '.ack-credit__remove .screen-reader-text' );

				if ( removeLabel ) {
					removeLabel.textContent = format( i18n.removeCredit, number );
				}

				[ 'role', 'name', 'url' ].forEach(
					function ( field ) {
						var input        = row.querySelector( '.ack-credit__field--' + field + ' input' );
						var label        = row.querySelector( '.ack-credit__field--' + field + ' label' );
						var templateName = container.getAttribute( 'data-ack-credits' );
						var id           = 'ack-credit-' + templateName + '-' + index + '-' + field;

						if ( ! input ) {
								return;
						}

						input.id   = id;
						input.name = 'acknowledgify_settings[' + templateName + '_credits][' + index + '][' + field + ']';

						if ( label ) {
							label.setAttribute( 'for', id );
						}
					}
				);
			}
		);

		if ( empty ) {
			empty.hidden = rows.length > 0;
		}

		if ( addButton ) {
			addButton.disabled = rows.length >= max;
		}
	}

	/**
	 * Wire up add and remove for the credits repeater.
	 */
	function initCreditList( container ) {

		if ( ! container ) {
			return;
		}

		var rowsWrap  = container.querySelector( '[data-ack-credits-rows]' );
		var template  = container.querySelector( '[data-ack-credits-template]' );
		var addButton = container.querySelector( '[data-ack-credits-add]' );
		var max       = parseInt( container.getAttribute( 'data-ack-max' ), 10 ) || 20;

		if ( ! rowsWrap || ! template || ! addButton ) {
			return;
		}

		addButton.addEventListener(
			'click',
			function () {
				if ( rowsWrap.querySelectorAll( '[data-ack-credit-row]' ).length >= max ) {
					announce( i18n.maxReached );

					return;
				}

				var row = template.content.firstElementChild.cloneNode( true );

				rowsWrap.appendChild( row );
				renumberCredits( container );

				// Move focus into the new row so a keyboard user is not left at
				// the button wondering whether anything happened.
				var firstInput = row.querySelector( 'input' );

				if ( firstInput ) {
					firstInput.focus();
				}

				announce( i18n.creditAdded );
				updatePreview();
			}
		);

		rowsWrap.addEventListener(
			'click',
			function ( event ) {
				var button = event.target.closest( '.ack-credit__remove' );

				if ( ! button ) {
					return;
				}

				event.preventDefault();

				var row = button.closest( '[data-ack-credit-row]' );

				if ( ! row ) {
					return;
				}

				row.remove();
				renumberCredits( container );
				announce( i18n.creditRemoved );
				updatePreview();

				// Focus has just been destroyed along with the row, so put it
				// somewhere sensible rather than back at the top of the document.
				var remaining = rowsWrap.querySelectorAll( '.ack-credit__remove' );

				if ( remaining.length ) {
					remaining[ remaining.length - 1 ].focus();
				} else {
					addButton.focus();
				}
			}
		);

		rowsWrap.addEventListener( 'input', updatePreview );

		renumberCredits( container );
	}

	/**
	 * Initialize independent lists and explicit non-destructive copying.
	 */
	function initCredits() {
		document.querySelectorAll( '[data-ack-credits]' ).forEach( initCreditList );
		document.querySelectorAll( '[data-ack-credits-copy]' ).forEach(
			function ( button ) {
				button.addEventListener(
					'click',
					function () {
						var targetName = button.getAttribute( 'data-ack-credits-copy' );
						var sourceName = 'agency' === targetName ? 'freelancer' : 'agency';
						var target     = document.querySelector( '[data-ack-credits="' + targetName + '"]' );
						var source     = document.querySelector( '[data-ack-credits="' + sourceName + '"]' );
						if ( ! target || ! source ) {
							return;
						}
						function values( row ) {
								return [ 'role', 'name', 'url' ].map(
									function ( field ) {
											return row.querySelector( '.ack-credit__field--' + field + ' input' ).value;
									}
								);
						}
						var known     = Array.from( target.querySelectorAll( '[data-ack-credit-row]' ) ).map(
							function ( row ) {
								return JSON.stringify( values( row ) );
							}
						);
						var additions = [];
						source.querySelectorAll( '[data-ack-credit-row]' ).forEach(
							function ( row ) {
								var fields = values( row );
								var key    = JSON.stringify( fields );
								if ( fields.some(
									function ( value ) {
										return value.trim(); }
								) && known.indexOf( key ) === -1 ) {
									additions.push( fields );
									known.push( key );
								}
							}
						);
						var rows = target.querySelector( '[data-ack-credits-rows]' );
						var max  = parseInt( target.getAttribute( 'data-ack-max' ), 10 ) || 20;
						if ( rows.children.length + additions.length > max ) {
								showNotice( 'error', i18n.copyTooMany );
								return;
						}
						additions.forEach(
							function ( fields ) {
								var row = target.querySelector( '[data-ack-credits-template]' ).content.firstElementChild.cloneNode( true );
								[ 'role', 'name', 'url' ].forEach(
									function ( field, index ) {
										row.querySelector( '.ack-credit__field--' + field + ' input' ).value = fields[ index ];
									}
								);
								rows.appendChild( row );
							}
						);
						renumberCredits( target );
						updatePreview();
						announce( i18n.creditsCopied );
					}
				);
			}
		);
	}

	/**
	 * Collect the credit rows currently on screen as humans.txt lines.
	 *
	 * @return {string} Zero or more lines.
	 */
	function creditLines() {
		var selector = document.getElementById( 'ack-humans-template' );
		var section  = selector ? document.querySelector( '[data-ack-credits-section="' + selector.value + '"]' ) : null;

		if ( ! section || section.hidden ) {
			return '';
		}

		var output = '';

		section.querySelectorAll( '[data-ack-credit-row]' ).forEach(
			function ( row ) {
				var role = row.querySelector( '.ack-credit__field--role input' );
				var name = row.querySelector( '.ack-credit__field--name input' );
				var url  = row.querySelector( '.ack-credit__field--url input' );

				var roleValue = role ? resolveTokens( role.value ).trim() : '';
				var nameValue = name ? resolveTokens( name.value ).trim() : '';
				var urlValue  = url ? resolveTokens( url.value ).trim() : '';

				if ( ! roleValue || ! nameValue ) {
						return;
				}

				output += roleValue + ': ' + nameValue + ( urlValue ? ' (' + urlValue + ')' : '' ) + '\n';
			}
		);

		return output;
	}

	// ---------------------------------------------------------------------
	// Live preview
	// ---------------------------------------------------------------------

	/**
	 * Rebuild the preview from the current form state.
	 *
	 * Mirrors Humans_txt::get_body() exactly, including where credit rows sit
	 * within the Project Credits section.
	 */
	function updatePreview() {
		var output   = document.querySelector( '[data-ack-preview]' );
		var selector = document.getElementById( 'ack-humans-template' );
		var preview  = config.preview || {};

		if ( ! output || ! selector || ! preview.sections ) {
			return;
		}

		var template = selector.value;
		var section  = preview.sections[ template ];
		var text     = preview.header || '';

		if ( ! section ) {
			output.value = text;

			return;
		}

		if ( 'custom' === template ) {
			var source = document.getElementById( section.sourceId );

			output.value = text + ( source ? resolveTokens( source.value ) : '' );

			return;
		}

		var identity = '';

		( section.identity || [] ).forEach(
			function ( field ) {
				identity += line( field.label, fieldValue( field.id ) );
			}
		);

		if ( identity ) {
			text += section.identityLabel + '\n' + identity;
		}

		var credits = '';

		( section.before || [] ).forEach(
			function ( field ) {
				credits += line( field.label, fieldValue( field.id ) );
			}
		);

		credits += creditLines();

		( section.after || [] ).forEach(
			function ( field ) {
				credits += line( field.label, fieldValue( field.id ) );
			}
		);

		if ( credits ) {
			text += '\n\n' + section.creditsLabel + '\n' + credits;
		}

		output.value = text;
	}

	/**
	 * Recalculate the preview whenever any field it reads changes.
	 */
	function initPreviewBindings() {
		var preview  = config.preview || {};
		var sections = preview.sections || {};
		var ids      = [];

		Object.keys( sections ).forEach(
			function ( key ) {
				var section = sections[ key ];

				[ 'identity', 'before', 'after' ].forEach(
					function ( group ) {
						( section[ group ] || [] ).forEach(
							function ( field ) {
								ids.push( field.id );
							}
						);
					}
				);

				if ( section.sourceId ) {
					ids.push( section.sourceId );
				}
			}
		);

		ids.forEach(
			function ( id ) {
				var el = document.getElementById( id );

				if ( el ) {
						el.addEventListener( 'input', updatePreview );
				}
			}
		);

		updatePreview();
	}

	// ---------------------------------------------------------------------
	// Footer link: placement and styling controls
	// ---------------------------------------------------------------------

	/**
	 * Show the instructions for the chosen placement, and show the styling
	 * controls only when the plugin is doing the styling.
	 *
	 * Styling used to be tied to Auto-insert, which meant a site that styled
	 * its link and then switched placement silently lost the styling. The two
	 * settings are now independent.
	 */
	function initFooterControls() {
		var placement = document.getElementById( 'ack-footer-placement-options' );
		var styleMode = document.getElementById( 'ack-footer-style-mode' );

		if ( placement ) {
			var syncPlacement = function () {
				document.querySelectorAll( '[data-ack-placement]' ).forEach(
					function ( block ) {
						block.hidden = block.getAttribute( 'data-ack-placement' ) !== placement.value;
					}
				);
			};

			placement.addEventListener( 'change', syncPlacement );
			syncPlacement();
		}

		if ( styleMode ) {
			var syncStyle = function () {
				var usesPluginStyling = 'external' !== styleMode.value;
				var rows              = [ 'ack-row-text-colour', 'ack-row-bg-colour', 'ack-row-alignment', 'ack-row-font-size' ];

				rows.forEach(
					function ( id ) {
						var row = document.getElementById( id );

						if ( row ) {
								row.hidden = ! usesPluginStyling;
						}
					}
				);

				var help = document.getElementById( 'ack-row-external-help' );

				if ( help ) {
					help.hidden = usesPluginStyling;
				}
			};

			styleMode.addEventListener( 'change', syncStyle );
			syncStyle();
		}
	}

	// ---------------------------------------------------------------------
	// Notices
	// ---------------------------------------------------------------------

	/**
	 * Show a real WordPress admin notice.
	 *
	 * Replaces the browser alert() dialogs, which did not match wp-admin and
	 * were not announced to screen readers.
	 *
	 * @param {string} type    'success' or 'error'.
	 * @param {string} message Notice text.
	 */
	function showNotice( type, message ) {
		var existing = document.querySelectorAll( '.acknowledgify-notice' );

		existing.forEach(
			function ( node ) {
				node.remove();
			}
		);

		var notice = document.createElement( 'div' );

		notice.className = 'notice acknowledgify-notice is-dismissible ' +
			( 'success' === type ? 'notice-success' : 'notice-error' );
		notice.setAttribute( 'role', 'status' );

		var paragraph = document.createElement( 'p' );

		paragraph.textContent = message;
		notice.appendChild( paragraph );

		var dismiss = document.createElement( 'button' );

		dismiss.type      = 'button';
		dismiss.className = 'notice-dismiss';

		var dismissLabel = document.createElement( 'span' );

		dismissLabel.className   = 'screen-reader-text';
		dismissLabel.textContent = i18n.dismiss || '';
		dismiss.appendChild( dismissLabel );
		dismiss.addEventListener(
			'click',
			function () {
				notice.remove();
			}
		);

		notice.appendChild( dismiss );

		var wrap    = document.querySelector( '.acknowledgify-wrap' );
		var heading = wrap ? wrap.querySelector( 'h1' ) : null;

		if ( heading && heading.parentNode ) {
			heading.parentNode.insertBefore( notice, heading.nextSibling );
		} else if ( wrap ) {
			wrap.insertBefore( notice, wrap.firstChild );
		}

		window.scrollTo( { top: 0, behavior: 'smooth' } );
		announce( message );
	}

	/**
	 * Pull a message out of a server response, whatever shape it arrived in.
	 *
	 * @param {Object} payload  Parsed response body.
	 * @param {string} fallback Message to use when none is present.
	 * @return {string} Message.
	 */
	function responseMessage( payload, fallback ) {
		if ( payload && payload.data && payload.data.message ) {
			return payload.data.message;
		}

		if ( payload && typeof payload.data === 'string' && payload.data ) {
			return payload.data;
		}

		return fallback;
	}

	// ---------------------------------------------------------------------
	// Export and import
	// ---------------------------------------------------------------------

	/**
	 * Wire up the export and import buttons.
	 */
	function initTransfer() {
		var exportButton = document.getElementById( 'acknowledgify_export_button' );
		var importButton = document.getElementById( 'acknowledgify_import_settings_button' );
		var fileInput    = document.getElementById( 'acknowledgify_import_file' );

		if ( exportButton ) {
			exportButton.addEventListener(
				'click',
				function ( event ) {
					event.preventDefault();

					window.location.href = config.adminPost +
					'?action=' + encodeURIComponent( config.exportAction ) +
					'&acknowledgify_nonce=' + encodeURIComponent( config.nonce );
				}
			);
		}

		if ( ! importButton || ! fileInput ) {
			return;
		}

		importButton.addEventListener(
			'click',
			function ( event ) {
				event.preventDefault();

				var file = fileInput.files && fileInput.files[ 0 ];

				if ( ! file ) {
					showNotice( 'error', i18n.selectFile );
					fileInput.focus();

					return;
				}

				/*
				* No MIME type check. Browsers report .json inconsistently, often
				* as an empty string or text/plain, so a client-side check rejects
				* valid files while providing no security benefit. The server
				* decodes and validates instead.
				*/
				var reader = new FileReader();

				reader.onload = function ( loadEvent ) {
					var body = new URLSearchParams();

					body.append( 'settings', loadEvent.target.result );
					body.append( 'acknowledgify_nonce', config.nonce );

					importButton.disabled = true;

					window.fetch(
						config.adminPost + '?action=' + encodeURIComponent( config.importAction ),
						{
							method: 'POST',
							credentials: 'same-origin',
							headers: { 'Content-Type': 'application/x-www-form-urlencoded; charset=UTF-8' },
							body: body.toString()
						}
					)
					.then(
						function ( response ) {
							return response.json().catch(
								function () {
									return null;
								}
							);
						}
					)
					.then(
						function ( payload ) {
							// A 2xx response is not proof of success:
							// wp_send_json_error() returns 200 with success:false
							// unless it is given a status code.
							if ( payload && payload.success ) {
									window.location.href = config.pageUrl;

									return;
							}

							importButton.disabled = false;
							showNotice( 'error', responseMessage( payload, i18n.importFailed ) );
						}
					)
					.catch(
						function () {
							importButton.disabled = false;
							showNotice( 'error', i18n.importFailed );
						}
					);
				};

				reader.onerror = function () {
					showNotice( 'error', i18n.readFailed );
				};

				reader.readAsText( file );
			}
		);
	}

	// ---------------------------------------------------------------------
	// Colour pickers
	// ---------------------------------------------------------------------

	/**
	 * Initialise the WordPress colour pickers, and keep the preview in step.
	 */
	function initColorPickers() {
		if ( ! window.jQuery || ! window.jQuery.fn.wpColorPicker ) {
			return;
		}

		window.jQuery( '.ack-color-picker' ).wpColorPicker();
	}

	// ---------------------------------------------------------------------

	function boot() {
		initTabs();
		initFeatureToggles();
		initTemplates();
		initCredits();
		initPreviewBindings();
		initFooterControls();
		initTransfer();
		initColorPickers();
	}

	// The script is enqueued in the footer, so parsing normally finishes
	// before DOMContentLoaded. The readyState check covers the case where it
	// does not, for instance if a plugin adds defer to every script.
	if ( 'loading' === document.readyState ) {
		document.addEventListener( 'DOMContentLoaded', boot );
	} else {
		boot();
	}
}( window.wp, window.acknowledgifyAdmin ) );
