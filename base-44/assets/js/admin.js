/**
 * Admin: media pickers for the project meta box.
 */
( function ( $ ) {
	'use strict';

	$( function () {
		var $type = $( '#b44_media_type' );
		var $galleryIds = $( '#b44_gallery_ids' );
		var $galleryPreview = $( '#b44-gallery-preview' );
		var $posterIds = $( '#b44_video_poster' );
		var $posterPreview = $( '#b44-poster-preview' );

		function toggleGroups() {
			var type = $type.val();
			$( '[data-b44-field="gallery"]' ).toggle( type === 'gallery' );
			$( '[data-b44-field="video"]' ).toggle( type === 'video' );
		}

		$type.on( 'change', toggleGroups );
		toggleGroups();

		function renderGallery( ids ) {
			$galleryPreview.empty();

			ids.forEach( function ( id ) {
				var attachment = wp.media.attachment( id );
				attachment.fetch().done( function () {
					var url = attachment.get( 'sizes' ) && attachment.get( 'sizes' ).thumbnail
						? attachment.get( 'sizes' ).thumbnail.url
						: attachment.get( 'url' );

					$( '<li>' )
						.attr( 'data-id', id )
						.append( $( '<img>' ).attr( { src: url, alt: '' } ) )
						.appendTo( $galleryPreview );
				} );
			} );
		}

		var galleryFrame;

		$( '#b44-gallery-add' ).on( 'click', function ( event ) {
			event.preventDefault();

			if ( ! galleryFrame ) {
				galleryFrame = wp.media( {
					title: 'انتخاب تصاویر گالری',
					button: { text: 'افزودن به گالری' },
					library: { type: 'image' },
					multiple: true
				} );

				galleryFrame.on( 'select', function () {
					var selection = galleryFrame.state().get( 'selection' );
					var ids = ( $galleryIds.val() || '' ).split( ',' ).filter( Boolean );

					selection.each( function ( item ) {
						var id = String( item.id );
						if ( ids.indexOf( id ) === -1 ) {
							ids.push( id );
						}
					} );

					$galleryIds.val( ids.join( ',' ) );
					renderGallery( ids );
				} );
			}

			galleryFrame.open();
		} );

		$( '#b44-gallery-clear' ).on( 'click', function ( event ) {
			event.preventDefault();
			$galleryIds.val( '' );
			$galleryPreview.empty();
		} );

		$galleryPreview.on( 'click', 'li', function () {
			var id = String( $( this ).data( 'id' ) );
			var ids = ( $galleryIds.val() || '' ).split( ',' ).filter( function ( value ) {
				return value && value !== id;
			} );

			$galleryIds.val( ids.join( ',' ) );
			$( this ).remove();
		} );

		var posterFrame;

		$( '#b44-poster-select' ).on( 'click', function ( event ) {
			event.preventDefault();

			if ( ! posterFrame ) {
				posterFrame = wp.media( {
					title: 'انتخاب تصویر پوستر',
					button: { text: 'استفاده به‌عنوان پوستر' },
					library: { type: 'image' },
					multiple: false
				} );

				posterFrame.on( 'select', function () {
					var attachment = posterFrame.state().get( 'selection' ).first().toJSON();
					var sizes = attachment.sizes || {};
					var url = sizes.medium ? sizes.medium.url : attachment.url;

					$posterIds.val( attachment.id );
					$posterPreview.empty().append( $( '<img>' ).attr( { src: url, alt: '' } ) );
				} );
			}

			posterFrame.open();
		} );

		$( '#b44-poster-clear' ).on( 'click', function ( event ) {
			event.preventDefault();
			$posterIds.val( '' );
			$posterPreview.empty();
		} );
	} );
}( jQuery ) );
