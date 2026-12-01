/*
 * Author: Michael Finkenberger
 * @since V2.6.0.0
 * Last change in plugin version: 2.6.1.2
 * Previous changes recorded:
 * - 2.6.1.2: Correction to display the refresh button correctly
 * Date: 01.12.2026
 * Tested with the latest plugin version
*/



( function ( window, document, $ ) {
	'use strict';

	let legacyCollectorInitialized = false;
	const SCREEN_READY_EVENT = 'foodle:democracy-screen-ready';
	const REFRESH_TABLE_EVENT = 'foodle:refresh-table';

	function parseConfig( screen ) {
		const node = screen.querySelector( '.foodle_democracy_config_js' );
		if ( ! node ) {
			return null;
		}

		try {
			return JSON.parse( node.textContent );
		} catch ( error ) {
			console.warn( 'Foodle: invalid Democracy configuration', error );
			return null;
		}
	}

	function addRefreshButton( screen, poll, config ) {
		if ( ! config.open ) {
			return;
		}

		const isResult = poll.classList.contains( 'democracy-results' );
		const hasVoted = poll.classList.contains( 'democracy-voted' );
		const enabled = isResult && (
			( hasVoted && config.refreshVoted ) ||
			( ! hasVoted && config.refreshNotVoted )
		);

		const button = screen.querySelector( '.democracy-refresh-button' );
		if ( ! enabled || ! button || ! button.hidden ) {
			return;
		}

		const target = screen.querySelector( '.dem-poll-info' );
		if ( ! target ) {
			return;
		}

		// Democracy lays out the result info as a flex column.
		button.style.cssText = 'margin:5px 0 0 auto;align-self:flex-end;width:fit-content;max-width:100%;box-shadow:5px 5px 5px SteelBlue;font-size:.65em';
		button.append( document.createTextNode( config.refreshText + '\u00a0\u00a0' ) );

		if ( config.refreshImage ) {
			const image = document.createElement( 'img' );
			image.src = config.refreshImage;
			image.width = 18;
			image.alt = '';
			button.append( image );
		}

		target.append( button );
		button.hidden = false;
		button.disabled = false;
		// Democracy measures the screen before Foodle adds this button.
		// Let the result screen grow so its controls stay inside its layout box.
		screen.style.height = 'auto';
	}

	/**
	 * Execute the existing Foodle table refresh implementation. Keeping this
	 * behind an event decouples the Democracy integration from the table code.
	 */
	function handleRefreshTable( event ) {
		const sortCalls = Array.isArray( event.detail?.sortCalls )
			? event.detail.sortCalls
			: [];

		if ( typeof window.mf_sw_foodle_sort_js !== 'function' ) {
			return;
		}

		sortCalls.forEach( function ( call ) {
			if ( ! document.getElementById( 'mf_sw_foodle_sort_content_' + call.token ) ) {
				return;
			}

			window.mf_sw_foodle_sort_js(
				call.token,
				call.gl_ajshow_date,
				call.gl_ajshow_category,
				call.gl_ajdem_categories,
				call.gl_maxlines_single_summary,
				call.gl_ajanswerlist,
				call.gl_ajcategorysort,
				call.gl_ajblocksort,
				call.gl_ajsolo,
				call.gl_maxcount,
				call.gl_ajcomments
			);
		} );
	}

	function initializeScreen( screen, poll, config ) {
		if ( ! config.showPoll ) {
			const shortcode = poll.closest( '.dem-poll-shortcode' );
			const archive = poll.closest( '.dem-elem-wrap' );
			( shortcode || archive || poll ).hidden = true;
			return;
		}

		if ( ! poll.previousElementSibling?.matches( '#foodle-democracy-top-spacing-' + config.pollId ) ) {
			const spacing = document.createElement( 'p' );
			spacing.className = 'foodle-democracy-top-spacing';
			spacing.id = 'foodle-democracy-top-spacing-' + config.pollId;
			poll.before( spacing );
		}

		const isVoting = !! screen.querySelector( '.dem-vote' );
		const hasVoted = !! screen.querySelector( '.dem-voted-this' );
		poll.classList.toggle( 'democracy-voting', isVoting );
		poll.classList.toggle( 'democracy-results', ! isVoting );
		poll.classList.toggle( 'democracy-voted', hasVoted );
		poll.classList.toggle( 'democracy-not-voted', ! hasVoted );

		screen.querySelectorAll( '.dem-label, .dem__radio_label' ).forEach( function ( label ) {
			if ( label.innerHTML.includes( '••' ) ) {
				label.innerHTML = label.innerHTML.replace( '••', '' );
			}
		} );

		screen.querySelectorAll( '.dem-voted-this .dem-label' ).forEach( function ( label ) {
			if ( ! label.querySelector( '.democracy-your-vote' ) ) {
				const note = document.createElement( 'div' );
				note.className = 'democracy-your-vote';
				note.textContent = '(' + config.youVotedText + ')';
				label.append( note );
			}
		} );

		if ( config.disableVote ) {
			screen.querySelectorAll( '[data-dem-act="vote"]' ).forEach( function ( button ) {
				button.disabled = true;
				button.setAttribute( 'aria-disabled', 'true' );
			} );
		}

		addRefreshButton( screen, poll, config );

		if ( typeof window.foodle_radio === 'function' ) {
			window.foodle_radio();
		}

		// Compatibility only. Democracy Poll 6.5's collectAnsw() is module-local
		// and cannot be replaced from window scope.
		if ( ! legacyCollectorInitialized && typeof window.foodle_change_demCollectAnsw === 'function' ) {
			window.foodle_change_demCollectAnsw();
			legacyCollectorInitialized = true;
		}

		window.setTimeout( function () {
			const bars = $( '.foodle-fill-' + config.pollId );
			if ( typeof bars.foodle_adjust_bar_graph === 'function' ) {
				bars.foodle_adjust_bar_graph(
					config.participationRate,
					'(' + config.usersVoted + '/' + config.usersConcerned + ')',
					config.usersConcerned,
					config.unexpectedVoters
				);
			}
		}, 50 );
	}

	function handleScreenReady( event ) {
		const { screen, poll, config } = event.detail || {};
		if ( ! screen || ! poll || ! config ) {
			return;
		}

		initializeScreen( screen, poll, config );
		requestTableRefresh( screen, poll, config );
	}

	function requestTableRefresh( screen, poll, config ) {
		screen.dispatchEvent( new CustomEvent( REFRESH_TABLE_EVENT, {
			bubbles: true,
			detail: {
				screen,
				poll,
				config,
				sortCalls: Array.isArray( config.sortCalls ) ? config.sortCalls : []
			}
		} ) );
	}

	/**
	 * Democracy 6.5 collects checked checkboxes OR one checked radio button.
	 * For Foodle's mixed screens, mirror the selected radio into a temporary
	 * checked checkbox before Democracy's own target listener collects values.
	 */
	function bridgeMixedAnswers( event ) {
		const action = event.target.closest( '[data-dem-act="vote"]' );
		const screen = action?.closest( '.dem_screen_js' );
		if ( ! screen ) {
			return;
		}

		screen.querySelectorAll( '.foodle_mixed_answer_bridge_js' ).forEach( node => node.remove() );
		const radio = screen.querySelector( 'input[type="radio"]:checked' );
		const checkbox = screen.querySelector( 'input[type="checkbox"]:checked' );
		if ( ! radio || ! checkbox ) {
			return;
		}

		const bridge = document.createElement( 'input' );
		bridge.type = 'checkbox';
		bridge.checked = true;
		bridge.value = radio.value;
		bridge.hidden = true;
		bridge.className = 'foodle_mixed_answer_bridge_js';
		screen.append( bridge );
		window.setTimeout( () => bridge.remove(), 0 );
	}

	/**
	 * This marker is emitted by the dem_vote_screen and dem_result_screen PHP
	 * filters. connectedCallback also runs for markup inserted through
	 * innerHTML, unlike an embedded executable <script> element.
	 */
	class FoodleDemocracyScreen extends HTMLElement {
		connectedCallback() {
			// Let Democracy finish installing the screen and binding its actions.
			queueMicrotask( () => this.notifyScreenReady() );
		}

		notifyScreenReady() {
			if ( ! this.isConnected || this._foodleEventDispatched ) {
				return;
			}

			const screen = this.closest( '.dem_screen_js' );
			// Ignore Democracy's hidden cache templates. If a template is copied
			// into the live screen, its newly parsed marker will connect again.
			if ( ! screen || this.closest( '.dem_screen_cache_js' ) ) {
				return;
			}

			const config = parseConfig( screen );
			if ( ! config ) {
				return;
			}

			const poll = screen.closest( '#democracy-' + config.pollId );
			if ( ! poll ) {
				return;
			}

			this._foodleEventDispatched = true;
			screen.dispatchEvent( new CustomEvent( SCREEN_READY_EVENT, {
				bubbles: true,
				detail: { screen, poll, config }
			} ) );
		}
	}

	// Install consumers before defining the custom element: define() upgrades
	// markers already present in the initial document synchronously.
	document.addEventListener( SCREEN_READY_EVENT, handleScreenReady );
	document.addEventListener( REFRESH_TABLE_EVENT, handleRefreshTable );
	document.addEventListener( 'click', bridgeMixedAnswers, true );

	function registerScreenMarker() {
		if ( ! window.customElements.get( 'foodle-democracy-screen' ) ) {
			window.customElements.define( 'foodle-democracy-screen', FoodleDemocracyScreen );
		}
	}

	if ( document.readyState === 'loading' ) {
		document.addEventListener( 'DOMContentLoaded', registerScreenMarker, { once: true } );
	} else {
		registerScreenMarker();
	}
} )( window, document, window.jQuery );
