/**
 * Base 44 — front-end interactions.
 *
 * 1. Sticky header + scroll progress
 * 2. Mobile navigation
 * 3. Reveal on scroll
 * 4. Portfolio category filtering (AJAX, degrades to real archive links)
 * 5. Lightbox / zoom viewer
 * 6. Inquiry form (AJAX with inline validation, degrades to a normal POST)
 * 7. Phase 2 hook: B44.registerScrollScene()
 */
( function () {
	'use strict';

	var doc = document;
	var data = window.b44Data || {};
	var reduceMotion = window.matchMedia( '(prefers-reduced-motion: reduce)' ).matches;

	/* Public namespace for the Phase 2 scroll experience. */
	var B44 = window.B44 = window.B44 || {};
	var scenes = [];

	B44.registerScrollScene = function ( scene ) {
		if ( typeof scene === 'function' ) {
			scenes.push( scene );
		}
	};

	B44.heroPortal = function () {
		return doc.getElementById( 'hero-portal' );
	};

	function faDigits( value ) {
		var map = { 0: '۰', 1: '۱', 2: '۲', 3: '۳', 4: '۴', 5: '۵', 6: '۶', 7: '۷', 8: '۸', 9: '۹' };
		return String( value ).replace( /[0-9]/g, function ( digit ) {
			return map[ digit ];
		} );
	}

	function clamp( value, min, max ) {
		return Math.min( max, Math.max( min, value ) );
	}

	/* ----------------------------------------------------------------------
	   1. Header state + scroll progress (+ scene callbacks)
	   ---------------------------------------------------------------------- */
	var header = doc.querySelector( '[data-b44-header]' );
	var progress = doc.querySelector( '[data-b44-progress]' );
	var ticking = false;

	function onScrollFrame() {
		var y = window.pageYOffset || doc.documentElement.scrollTop;

		if ( header ) {
			header.classList.toggle( 'is-stuck', y > 8 );
		}

		if ( progress ) {
			var height = doc.documentElement.scrollHeight - window.innerHeight;
			progress.style.width = ( height > 0 ? clamp( ( y / height ) * 100, 0, 100 ) : 0 ) + '%';
		}

		scenes.forEach( function ( scene ) {
			try {
				scene( y );
			} catch ( error ) {
				/* A broken scene must never take the page down. */
			}
		} );

		ticking = false;
	}

	function requestScrollFrame() {
		if ( ! ticking ) {
			ticking = true;
			window.requestAnimationFrame( onScrollFrame );
		}
	}

	window.addEventListener( 'scroll', requestScrollFrame, { passive: true } );
	window.addEventListener( 'resize', requestScrollFrame );
	onScrollFrame();

	/* ----------------------------------------------------------------------
	   2. Mobile navigation
	   ---------------------------------------------------------------------- */
	var burger = doc.querySelector( '[data-b44-burger]' );
	var nav = doc.querySelector( '[data-b44-nav]' );

	if ( burger && nav ) {
		var setNav = function ( open ) {
			nav.classList.toggle( 'is-open', open );
			burger.setAttribute( 'aria-expanded', open ? 'true' : 'false' );
			doc.body.classList.toggle( 'b44-locked', open );
		};

		burger.addEventListener( 'click', function () {
			setNav( ! nav.classList.contains( 'is-open' ) );
		} );

		nav.addEventListener( 'click', function ( event ) {
			if ( event.target.closest( 'a' ) ) {
				setNav( false );
			}
		} );

		doc.addEventListener( 'keydown', function ( event ) {
			if ( 'Escape' === event.key && nav.classList.contains( 'is-open' ) ) {
				setNav( false );
				burger.focus();
			}
		} );
	}

	/* ----------------------------------------------------------------------
	   3. Reveal on scroll
	   ---------------------------------------------------------------------- */
	var revealObserver = null;

	if ( ! reduceMotion && 'IntersectionObserver' in window ) {
		revealObserver = new IntersectionObserver( function ( entries ) {
			entries.forEach( function ( entry ) {
				if ( entry.isIntersecting ) {
					entry.target.classList.add( 'is-revealed' );
					revealObserver.unobserve( entry.target );
				}
			} );
		}, { rootMargin: '0px 0px -8% 0px', threshold: 0.08 } );
	}

	function observeReveals( root ) {
		var nodes = ( root || doc ).querySelectorAll( '[data-b44-reveal]' );

		Array.prototype.forEach.call( nodes, function ( node ) {
			if ( node.classList.contains( 'is-revealed' ) ) {
				return;
			}
			if ( revealObserver ) {
				revealObserver.observe( node );
			} else {
				node.classList.add( 'is-revealed' );
			}
		} );
	}

	observeReveals( doc );

	/* ----------------------------------------------------------------------
	   4. Portfolio filtering
	   ---------------------------------------------------------------------- */
	var grid = doc.querySelector( '[data-b44-grid]' );
	var filterBar = doc.querySelector( '[data-b44-filter]' );
	var isArchive = doc.body.classList.contains( 'post-type-archive-portfolio' ) ||
		doc.body.classList.contains( 'tax-portfolio_category' );

	if ( grid && filterBar && data.ajaxUrl ) {
		filterBar.addEventListener( 'click', function ( event ) {
			var button = event.target.closest( '[data-b44-filter-btn]' );

			if ( ! button || ! filterBar.contains( button ) ) {
				return;
			}

			event.preventDefault();

			var term = button.getAttribute( 'data-term' ) || '';
			var buttons = filterBar.querySelectorAll( '[data-b44-filter-btn]' );

			Array.prototype.forEach.call( buttons, function ( item ) {
				var active = item === button;
				item.classList.toggle( 'is-active', active );
				item.setAttribute( 'aria-current', active ? 'true' : 'false' );
			} );

			grid.classList.add( 'is-loading' );

			var body = new URLSearchParams();
			body.append( 'action', 'b44_filter_portfolio' );
			body.append( 'nonce', data.nonce );
			body.append( 'term', term );

			fetch( data.ajaxUrl, {
				method: 'POST',
				credentials: 'same-origin',
				headers: { 'Content-Type': 'application/x-www-form-urlencoded; charset=UTF-8' },
				body: body.toString()
			} )
				.then( function ( response ) {
					return response.json();
				} )
				.then( function ( result ) {
					grid.classList.remove( 'is-loading' );

					if ( result && result.success && result.data && typeof result.data.html === 'string' ) {
						grid.innerHTML = result.data.html;
						observeReveals( grid );

						if ( isArchive && button.getAttribute( 'href' ) ) {
							window.history.replaceState( {}, '', button.getAttribute( 'href' ) );
						}
					}
				} )
				.catch( function () {
					grid.classList.remove( 'is-loading' );
				} );
		} );
	}

	/* ----------------------------------------------------------------------
	   5. Lightbox
	   ---------------------------------------------------------------------- */
	var lb = doc.querySelector( '[data-b44-lightbox-root]' );

	if ( lb ) {
		var stage = lb.querySelector( '[data-b44-lb-stage]' );
		var titleEl = lb.querySelector( '[data-b44-lb-title]' );
		var metaEl = lb.querySelector( '[data-b44-lb-meta]' );
		var countEl = lb.querySelector( '[data-b44-lb-count]' );
		var linkEl = lb.querySelector( '[data-b44-lb-link]' );
		var textEl = lb.querySelector( '[data-b44-lb-text]' );
		var descEl = lb.querySelector( '[data-b44-lb-desc]' );
		var prevBtn = lb.querySelector( '[data-b44-lb-prev]' );
		var nextBtn = lb.querySelector( '[data-b44-lb-next]' );
		var zoomBtn = lb.querySelector( '[data-b44-lb-zoom]' );
		var items = [];
		var index = 0;
		var lastFocus = null;
		var zoomed = false;
		/* Project list handed over by the 3D gallery, so prev/next walk the gallery. */
		var group = null;
		var groupIndex = 0;

		function focusables() {
			return lb.querySelectorAll( 'button, [href], input, select, textarea, [tabindex]:not([tabindex="-1"])' );
		}

		function setZoom( value ) {
			zoomed = value;
			var media = stage.querySelector( '.b44-lightbox__media' );

			if ( media ) {
				media.classList.toggle( 'is-zoomed', zoomed );
			}
			if ( zoomBtn ) {
				zoomBtn.setAttribute( 'aria-pressed', zoomed ? 'true' : 'false' );
			}
		}

		function render() {
			var item = items[ index ];

			stage.innerHTML = '';
			setZoom( false );

			if ( ! item ) {
				return;
			}

			if ( 'image' === item.type ) {
				var img = doc.createElement( 'img' );
				img.className = 'b44-lightbox__media';
				img.src = item.src;
				img.alt = item.alt || '';
				if ( item.width ) {
					img.width = item.width;
				}
				if ( item.height ) {
					img.height = item.height;
				}
				img.addEventListener( 'click', function () {
					setZoom( ! zoomed );
				} );
				stage.appendChild( img );
			} else if ( 'embed' === item.type ) {
				var holder = doc.createElement( 'div' );
				holder.className = 'b44-lightbox__embed';
				holder.innerHTML = item.html || '';
				stage.appendChild( holder );
			} else if ( 'file' === item.type ) {
				var video = doc.createElement( 'video' );
				video.className = 'b44-lightbox__video';
				video.src = item.src;
				video.controls = true;
				video.playsInline = true;
				if ( item.poster ) {
					video.poster = item.poster;
				}
				stage.appendChild( video );
			}

			if ( countEl ) {
				if ( group ) {
					var label = 'پروژه ' + faDigits( groupIndex + 1 ) + ' از ' + faDigits( group.length );
					if ( items.length > 1 ) {
						label += ' · تصویر ' + faDigits( index + 1 ) + ' از ' + faDigits( items.length );
					}
					countEl.textContent = label;
				} else {
					countEl.textContent = items.length > 1
						? faDigits( index + 1 ) + ' از ' + faDigits( items.length )
						: '';
				}
			}

			var single = items.length <= 1 && ! group;
			if ( prevBtn ) {
				prevBtn.hidden = single;
			}
			if ( nextBtn ) {
				nextBtn.hidden = single;
			}
			if ( zoomBtn ) {
				zoomBtn.hidden = 'image' !== item.type;
			}
		}

		function applyHeaders( payload ) {
			if ( titleEl ) {
				titleEl.textContent = payload.title || '';
			}
			if ( metaEl ) {
				metaEl.textContent = payload.client || '';
			}
			if ( linkEl ) {
				linkEl.href = payload.url || '#';
			}

			var notes = ( payload.notes || '' ).trim();

			if ( textEl ) {
				textEl.hidden = ! notes;
			}
			if ( descEl ) {
				descEl.textContent = notes;
			}
		}

		function open( payload, startIndex, groupList, groupStart ) {
			if ( ! payload || ! payload.items || ! payload.items.length ) {
				return;
			}

			group = ( groupList && groupList.length > 1 ) ? groupList : null;
			groupIndex = group ? clamp( groupStart || 0, 0, group.length - 1 ) : 0;

			items = payload.items;
			index = clamp( startIndex || 0, 0, items.length - 1 );
			lastFocus = doc.activeElement;

			applyHeaders( payload );

			lb.hidden = false;
			lb.setAttribute( 'aria-hidden', 'false' );
			doc.body.classList.add( 'b44-locked' );

			render();

			var closeBtn = lb.querySelector( '[data-b44-lb-close]' );
			if ( closeBtn ) {
				closeBtn.focus();
			}

			doc.dispatchEvent( new CustomEvent( 'b44:lightbox-open', { detail: payload } ) );
		}

		function close() {
			lb.hidden = true;
			lb.setAttribute( 'aria-hidden', 'true' );
			doc.body.classList.remove( 'b44-locked' );
			stage.innerHTML = '';
			items = [];
			index = 0;
			group = null;
			groupIndex = 0;
			setZoom( false );

			if ( lastFocus && typeof lastFocus.focus === 'function' ) {
				lastFocus.focus();
			}

			doc.dispatchEvent( new CustomEvent( 'b44:lightbox-close' ) );
		}

		function step( direction ) {
			if ( group ) {
				var nextItem = index + direction;

				if ( nextItem >= 0 && nextItem < items.length ) {
					index = nextItem;
					render();
					return;
				}

				var guard = 0;

				do {
					groupIndex = ( groupIndex + direction + group.length ) % group.length;
					items = group[ groupIndex ].items || [];
					guard++;
				} while ( ! items.length && guard < group.length );

				index = 0;
				applyHeaders( group[ groupIndex ] );
				render();
				return;
			}

			if ( items.length < 2 ) {
				return;
			}
			index = ( index + direction + items.length ) % items.length;
			render();
		}

		doc.addEventListener( 'click', function ( event ) {
			var trigger = event.target.closest( '[data-b44-lightbox]' );

			if ( ! trigger ) {
				return;
			}

			var raw = trigger.getAttribute( 'data-b44-lightbox' );

			if ( ! raw ) {
				return;
			}

			event.preventDefault();

			var payload;
			try {
				payload = JSON.parse( raw );
			} catch ( error ) {
				return;
			}

			var start = parseInt( trigger.getAttribute( 'data-b44-lightbox-index' ) || '0', 10 );
			open( payload, isNaN( start ) ? 0 : start );
		} );

		lb.addEventListener( 'click', function ( event ) {
			if ( event.target.closest( '[data-b44-lb-close]' ) ) {
				close();
				return;
			}
			if ( event.target.closest( '[data-b44-lb-next]' ) ) {
				step( 1 );
				return;
			}
			if ( event.target.closest( '[data-b44-lb-prev]' ) ) {
				step( -1 );
				return;
			}
			if ( event.target.closest( '[data-b44-lb-zoom]' ) ) {
				setZoom( ! zoomed );
			}
		} );

		doc.addEventListener( 'keydown', function ( event ) {
			if ( lb.hidden ) {
				return;
			}

			if ( 'Escape' === event.key ) {
				event.preventDefault();
				close();
				return;
			}

			/* RTL reading order: left arrow advances. */
			if ( 'ArrowLeft' === event.key ) {
				event.preventDefault();
				step( 1 );
			} else if ( 'ArrowRight' === event.key ) {
				event.preventDefault();
				step( -1 );
			} else if ( 'Tab' === event.key ) {
				var focusable = Array.prototype.filter.call( focusables(), function ( node ) {
					return ! node.hidden && node.offsetParent !== null;
				} );

				if ( ! focusable.length ) {
					return;
				}

				var first = focusable[ 0 ];
				var last = focusable[ focusable.length - 1 ];

				if ( event.shiftKey && doc.activeElement === first ) {
					event.preventDefault();
					last.focus();
				} else if ( ! event.shiftKey && doc.activeElement === last ) {
					event.preventDefault();
					first.focus();
				}
			}
		} );

		/* The 3D gallery opens this viewer with the whole gallery as a sequence. */
		B44.openLightbox = function ( payload, startIndex, groupList, groupStart ) {
			open( payload, startIndex, groupList, groupStart );
		};
	}

	/* ----------------------------------------------------------------------
	   6. Inquiry form
	   ---------------------------------------------------------------------- */
	var form = doc.querySelector( '[data-b44-form]' );

	if ( form && data.ajaxUrl ) {
		var statusEl = form.querySelector( '[data-b44-status]' );
		var submitBtn = form.querySelector( '[data-b44-submit]' );
		var submitLabel = form.querySelector( '[data-b44-submit-label]' );
		var fileInput = form.querySelector( '[data-b44-file]' );
		var maxBytes = parseInt( data.maxFileBytes, 10 ) || 8 * 1024 * 1024;
		var maxMbLabel = Math.max( 1, Math.floor( maxBytes / 1048576 ) );

		function setStatus( message, kind ) {
			if ( ! statusEl ) {
				return;
			}

			statusEl.innerHTML = '';

			if ( ! message ) {
				return;
			}

			var notice = doc.createElement( 'span' );
			notice.className = 'b44-form__notice b44-form__notice--' + ( 'ok' === kind ? 'ok' : 'err' );
			notice.textContent = message;
			statusEl.appendChild( notice );
		}

		function clearErrors() {
			var nodes = form.querySelectorAll( '[data-b44-error-for]' );

			Array.prototype.forEach.call( nodes, function ( node ) {
				node.textContent = '';
				var field = node.closest( '.b44-field' );
				if ( field ) {
					field.classList.remove( 'has-error' );
				}
			} );
		}

		function showErrors( errors ) {
			if ( ! errors ) {
				return;
			}

			Object.keys( errors ).forEach( function ( name ) {
				var target = form.querySelector( '[data-b44-error-for="' + name + '"]' );

				if ( target ) {
					target.textContent = errors[ name ];
					var field = target.closest( '.b44-field' );
					if ( field ) {
						field.classList.add( 'has-error' );
					}
				}
			} );

			var firstError = form.querySelector( '.has-error input, .has-error select, .has-error textarea' );
			if ( firstError ) {
				firstError.focus();
			}
		}

		if ( fileInput ) {
			fileInput.addEventListener( 'change', function () {
				var file = fileInput.files && fileInput.files[ 0 ];
				var hint = fileInput.parentNode.querySelector( '.b44-field__hint' );

				if ( ! file ) {
					return;
				}

				if ( file.size > maxBytes ) {
					showErrors( { b44_file: 'حجم فایل بیشتر از ' + faDigits( maxMbLabel ) + ' مگابایت است.' } );
					fileInput.value = '';
					return;
				}

				clearErrors();

				if ( hint ) {
					hint.textContent = file.name + ' — ' + faDigits( ( file.size / 1048576 ).toFixed( 1 ) ) + ' مگابایت';
				}
			} );
		}

		form.addEventListener( 'submit', function ( event ) {
			event.preventDefault();

			clearErrors();
			setStatus( '', 'ok' );

			var payload = new FormData( form );
			payload.append( 'action', 'b44_submit_inquiry' );

			if ( submitBtn ) {
				submitBtn.disabled = true;
			}
			if ( submitLabel ) {
				submitLabel.textContent = data.i18n && data.i18n.sending ? data.i18n.sending : '…';
			}

			fetch( data.ajaxUrl, {
				method: 'POST',
				credentials: 'same-origin',
				body: payload
			} )
				.then( function ( response ) {
					return response.json();
				} )
				.then( function ( result ) {
					if ( submitBtn ) {
						submitBtn.disabled = false;
					}
					if ( submitLabel ) {
						submitLabel.textContent = 'ارسال درخواست';
					}

					if ( result && result.success ) {
						form.reset();
						setStatus( result.data && result.data.message ? result.data.message : 'درخواست شما ثبت شد.', 'ok' );
						var hint = form.querySelector( '.b44-field--file .b44-field__hint' );
						if ( hint && data.inquiryNote ) {
							hint.textContent = data.inquiryNote;
						}
					} else {
						var info = ( result && result.data ) || {};
						showErrors( info.errors );
						setStatus( info.message || 'ارسال ناموفق بود. لطفاً دوباره تلاش کنید.', 'err' );
					}
				} )
				.catch( function () {
					if ( submitBtn ) {
						submitBtn.disabled = false;
					}
					if ( submitLabel ) {
						submitLabel.textContent = 'ارسال درخواست';
					}
					setStatus( 'ارتباط برقرار نشد. لطفاً از تلگرام پیام دهید.', 'err' );
				} );
		} );
	}

	/* ----------------------------------------------------------------------
	   7. Scroll scene — one pinned run: the camera pushes into the laptop
	      display, the portfolio corridor inside it takes the frame, then the
	      section releases into the rest of the page.
	   ---------------------------------------------------------------------- */
	var heroSection = doc.querySelector( '[data-b44-hero]' );
	var g3d = doc.querySelector( '[data-b44-g3d]' );

	if ( g3d && ( reduceMotion || ! ( 'transformStyle' in doc.documentElement.style ) ) ) {
		g3d.classList.add( 'b44-g3d--flat' );

		if ( heroSection ) {
			heroSection.classList.add( 'hero-section--flat' );
		}
	}

	/* No gallery yet: the hero is only the push into the display. */
	if ( heroSection && ! g3d ) {
		heroSection.classList.add( 'hero-section--solo' );
	}

	if ( g3d && ! g3d.classList.contains( 'b44-g3d--flat' ) && heroSection && ! reduceMotion ) {
		var hall = g3d.querySelector( '[data-b44-g3d-hall]' );
		var frames = Array.prototype.slice.call( g3d.querySelectorAll( '[data-b44-g3d-frame]' ) );
		var filterWrap = g3d.querySelector( '[data-b44-g3d-filters]' );
		var spacing = window.innerWidth < 780 ? 320 : 430;
		var startDepth = 460;
		var visible = frames.slice();
		var depth = startDepth;
		var sceneTop = 0;
		var sceneSpan = 1;
		var focusTimer = 0;

		/* Timeline over the pinned run: the display fills the frame first,
		   the corridor is revealed as it does, then it travels to the end. */
		var ENTRY_END = 0.34;
		var REVEAL_START = 0.2;
		var REVEAL_END = 0.32;

		var targetP = 0;
		var shownP = 0;
		var sceneTicking = false;

		function measureScene() {
			var rect = heroSection.getBoundingClientRect();
			sceneTop = rect.top + ( window.pageYOffset || doc.documentElement.scrollTop );
			sceneSpan = Math.max( 1, heroSection.offsetHeight - window.innerHeight );
		}

		function paintCorridor( travel ) {
			g3d.style.setProperty( '--g3d', travel.toFixed( 4 ) );

			var cam = travel * depth;
			hall.style.setProperty( '--cam', cam.toFixed( 1 ) + 'px' );

			visible.forEach( function ( frame, i ) {
				var z = -( startDepth + i * spacing ) + cam;
				var opacity = z > 140 ? 0 : ( z > -180 ? clamp( ( 140 - z ) / 320, 0, 1 ) : 1 );

				frame.style.opacity = opacity.toFixed( 2 );
				frame.style.pointerEvents = opacity > 0.25 ? 'auto' : 'none';
			} );
		}

		function paintScene( p ) {
			var push = clamp( p / ENTRY_END, 0, 1 );
			var reveal = clamp( ( p - REVEAL_START ) / ( REVEAL_END - REVEAL_START ), 0, 1 );

			heroSection.style.setProperty( '--push', push.toFixed( 4 ) );
			g3d.style.setProperty( '--in', reveal.toFixed( 4 ) );
			g3d.classList.toggle( 'is-live', reveal > 0.5 );

			paintCorridor( clamp( ( p - ENTRY_END ) / ( 1 - ENTRY_END ), 0, 1 ) );
		}

		/* Ease toward the scroll position instead of snapping to each notch. */
		function sceneTick() {
			var delta = targetP - shownP;

			if ( Math.abs( delta ) < 0.0004 ) {
				shownP = targetP;
				paintScene( shownP );
				sceneTicking = false;
				return;
			}

			shownP += delta * 0.15;
			paintScene( shownP );
			window.requestAnimationFrame( sceneTick );
		}

		function aimScene( y ) {
			var p = clamp( ( y - sceneTop ) / sceneSpan, 0, 1 );

			if ( Math.abs( p - targetP ) < 0.0002 ) {
				return;
			}

			targetP = p;

			if ( ! sceneTicking ) {
				sceneTicking = true;
				window.requestAnimationFrame( sceneTick );
			}
		}

		function layoutGallery() {
			spacing = window.innerWidth < 780 ? 320 : 430;

			visible.forEach( function ( frame, i ) {
				frame.style.setProperty( '--i', i );
				frame.style.setProperty( '--side', ( 0 === i % 2 ) ? -1 : 1 );
				frame.style.setProperty( '--z', -( startDepth + i * spacing ) + 'px' );
			} );

			/* Stop exactly when the last frame passes the camera, so the
			   corridor ends on a project instead of an empty hall. */
			depth = startDepth + Math.max( 0, visible.length - 1 ) * spacing + 180;
		}

		layoutGallery();
		measureScene();

		B44.registerScrollScene( aimScene );

		window.addEventListener( 'resize', function () {
			measureScene();
			layoutGallery();
			targetP = shownP = clamp( ( ( window.pageYOffset || 0 ) - sceneTop ) / sceneSpan, 0, 1 );
			paintScene( shownP );
		} );

		/* A restored scroll position must not show the unpushed frame. */
		targetP = shownP = clamp( ( ( window.pageYOffset || doc.documentElement.scrollTop ) - sceneTop ) / sceneSpan, 0, 1 );
		paintScene( shownP );

		/* Gentle pointer parallax on desktop only. */
		if ( window.matchMedia( '(hover: hover) and (pointer: fine)' ).matches ) {
			var pointerX = 0;
			var pointerY = 0;
			var targetX = 0;
			var targetY = 0;
			var tiltFrame = 0;

			var tilt = function () {
				pointerX += ( targetX - pointerX ) * 0.08;
				pointerY += ( targetY - pointerY ) * 0.08;
				hall.style.setProperty( '--tilt-y', ( pointerX * 3 ).toFixed( 2 ) + 'deg' );
				hall.style.setProperty( '--tilt-x', ( -pointerY * 2 ).toFixed( 2 ) + 'deg' );

				tiltFrame = ( Math.abs( targetX - pointerX ) > 0.002 || Math.abs( targetY - pointerY ) > 0.002 )
					? window.requestAnimationFrame( tilt )
					: 0;
			};

			window.addEventListener( 'mousemove', function ( event ) {
				targetX = ( event.clientX / window.innerWidth - 0.5 ) * 2;
				targetY = ( event.clientY / window.innerHeight - 0.5 ) * 2;

				if ( ! tiltFrame ) {
					tiltFrame = window.requestAnimationFrame( tilt );
				}
			}, { passive: true } );
		}

		/* Category chips re-hang the corridor with the matching frames. */
		if ( filterWrap ) {
			filterWrap.addEventListener( 'click', function ( event ) {
				var chip = event.target.closest( '[data-b44-g3d-filter]' );

				if ( ! chip ) {
					return;
				}

				var term = chip.getAttribute( 'data-term' ) || '';

				Array.prototype.forEach.call( filterWrap.querySelectorAll( '[data-b44-g3d-filter]' ), function ( item ) {
					var active = item === chip;
					item.classList.toggle( 'is-active', active );
					item.setAttribute( 'aria-pressed', active ? 'true' : 'false' );
				} );

				visible = frames.filter( function ( frame ) {
					if ( ! term ) {
						return true;
					}

					return ( frame.getAttribute( 'data-terms' ) || '' ).split( ' ' ).indexOf( term ) !== -1;
				} );

				frames.forEach( function ( frame ) {
					frame.classList.toggle( 'is-out', visible.indexOf( frame ) === -1 );
				} );

				layoutGallery();
				paintScene( shownP );
			} );
		}

		/* Click a frame: pull it toward the camera, then open the viewer. */
		g3d.addEventListener( 'click', function ( event ) {
			var frame = event.target.closest( '[data-b44-g3d-frame]' );

			if ( ! frame || ! B44.openLightbox ) {
				return;
			}

			event.preventDefault();
			event.stopPropagation();

			var payload;

			try {
				payload = JSON.parse( frame.getAttribute( 'data-b44-lightbox' ) || '' );
			} catch ( error ) {
				return;
			}

			var sequence = [];

			visible.forEach( function ( item ) {
				try {
					var parsed = JSON.parse( item.getAttribute( 'data-b44-lightbox' ) || '' );

					if ( parsed && parsed.items && parsed.items.length ) {
						sequence.push( parsed );
					}
				} catch ( error ) {
					/* Skip a frame with a broken payload. */
				}
			} );

			var startIndex = sequence.map( function ( item ) {
				return item.url;
			} ).indexOf( payload.url );

			frame.classList.add( 'is-focus' );
			window.clearTimeout( focusTimer );
			focusTimer = window.setTimeout( function () {
				frame.classList.remove( 'is-focus' );
				B44.openLightbox( payload, 0, sequence, startIndex < 0 ? 0 : startIndex );
			}, 360 );
		} );
	}

	/* Smooth in-page anchors that respect the sticky header. */
	doc.addEventListener( 'click', function ( event ) {
		var link = event.target.closest( 'a[href^="#"]' );

		if ( ! link ) {
			return;
		}

		var id = link.getAttribute( 'href' );

		if ( ! id || '#' === id || '#page' === id ) {
			if ( '#page' === id ) {
				event.preventDefault();
				window.scrollTo( { top: 0, behavior: reduceMotion ? 'auto' : 'smooth' } );
			}
			return;
		}

		var target = doc.querySelector( id );

		if ( ! target ) {
			return;
		}

		event.preventDefault();

		/* The gallery lives inside the pinned hero: aim at the point where the
		   corridor is already open instead of the section's top edge. */
		var scene = doc.querySelector( '[data-b44-hero]' );

		if ( scene && scene.contains( target ) && ! scene.classList.contains( 'hero-section--flat' ) ) {
			var sceneTop = scene.getBoundingClientRect().top + window.pageYOffset;
			var sceneSpan = Math.max( 1, scene.offsetHeight - window.innerHeight );

			window.scrollTo( { top: sceneTop + sceneSpan * 0.42, behavior: reduceMotion ? 'auto' : 'smooth' } );
			return;
		}

		var offset = header ? header.offsetHeight + 8 : 0;
		var top = target.getBoundingClientRect().top + window.pageYOffset - offset;

		window.scrollTo( { top: top, behavior: reduceMotion ? 'auto' : 'smooth' } );

		if ( ! target.hasAttribute( 'tabindex' ) ) {
			target.setAttribute( 'tabindex', '-1' );
		}
		target.focus( { preventScroll: true } );
	} );

	/* Signal to Phase 2 scenes that the hero is laid out. */
	window.addEventListener( 'load', function () {
		doc.dispatchEvent( new CustomEvent( 'b44:ready' ) );
	} );
}() );
