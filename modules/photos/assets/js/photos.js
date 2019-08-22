jQuery( document ).ready( function($) {

	$( document ).on( 'fmwp_create_topic', function() {
		fmwp_image_plupload( {
			'post_type': 'topic',
			'nonce': fmwp_front_data.nonce,
		}, {
			filters: {
				mime_types: [
					{ title: "Image files", extensions: "jpg,jpeg,gif,png" },
				],
				prevent_duplicates: true
			}
		} );
	}).on( 'fmwp_edit_topic', function() {
		fmwp_image_plupload( {
			'post_type': 'topic',
			'nonce': fmwp_front_data.nonce,
		}, {
			filters: {
				mime_types: [
					{ title: "Image files", extensions: "jpg,jpeg,gif,png" },
				],
				prevent_duplicates: true
			}
		} );
	});


	$( document ).on( 'fmwp_create_reply', function() {
		fmwp_image_plupload( {
			'post_type': 'reply',
			'nonce': fmwp_front_data.nonce,
		}, {
			filters: {
				mime_types: [
					{ title: "Image files", extensions: "jpg,jpeg,gif,png" },
				],
				prevent_duplicates: true
			}
		} );
	}).on( 'fmwp_edit_reply', function() {
		fmwp_image_plupload( {
			'post_type': 'reply',
			'nonce': fmwp_front_data.nonce,
		}, {
			filters: {
				mime_types: [
					{ title: "Image files", extensions: "jpg,jpeg,gif,png" },
				],
				prevent_duplicates: true
			}
		} );
	});


} );


function fmwp_image_plupload( args, options ) {
	if ( ! plupload ) {
		console.log( 'Need plupload script' );
		return;
	}

	args = jQuery.extend( {
		'name': 'file',
		'action': 'upload_files_plupload',
		'nonce': ''
	}, args );

	options = options || { };

	var $button;
	if ( args.post_type === 'topic' ) {
		$button = jQuery( '#fmwp-topic-popup-wrapper' ).find( '.mce-i-fmwp_image_attach' ).parents('button');
	} else if ( args.post_type === 'reply' ) {
		$button = jQuery( '#fmwp-reply-popup-wrapper' ).find( '.mce-i-fmwp_image_attach' ).parents('button');
	}

	if ( $button.data('fmwp-uploader-init') ) {
		return;
	}

    $button.data('fmwp-uploader-init', 1);

	var $errorlist = jQuery( '#fmwp_attach_image_errorlist' );

	var uploadURL = wp.ajax.settings.url + '?action=fmwp_attach_image&nonce=' + fmwp_front_data.nonce;

	var uploaderOptions = jQuery.extend({
		browse_button: $button.get( 0 ), // you can pass in id...
		container: $button.parents('.wp-editor-container').get(0),
		url: uploadURL,
		max_retries: 1,
		multipart: true,
		multi_selection: false,
		filters: {
			max_file_size: '10mb',
			mime_types: [
				{ title: "Image files", extensions: "jpg,jpeg,gif,png" },
			],
			prevent_duplicates: true
		},
		init: {
			Error: function ( up, err ) {
				$errorlist.html( '<p>Error! ' + err.message + '</p>' );
			},
			FileFiltered: function ( up, file ) {
				$errorlist.empty();
				//up.removeFile( file );
			},
			FilesAdded: function ( up, files ) {
				up.start();
			},
			FileUploaded: function ( up, file, result ) {
				if ( result.status === 200 && result.response ) {

					var response = JSON.parse( result.response );

					if ( ! response.data ) {
						$errorlist.append( '<p>Error! Wrong file upload server response.</p>' );
					} else if ( response.data.error ) {
						console.error( response.data.error );
					} else if ( response.data.handle_upload ) {
						if ( args.post_type === 'topic' ) {
							tinymce.get( 'fmwptopiccontent' ).execCommand( 'mceInsertContent', false, '<p><img src="' + response.data.handle_upload.url + '" data-fmwp-replace-link="' + response.data.handle_upload.url + '"/></p>' );
						} else if ( args.post_type === 'reply' ) {
							tinymce.get( 'fmwpreplycontent' ).execCommand( 'mceInsertContent', false, '<p><img src="' + response.data.handle_upload.url + '" data-fmwp-replace-link="' + response.data.handle_upload.url + '"/></p>' );
						}
					}

				} else {
					console.error( 'File was not loaded, Status Code %s', [ result.status ] );
				}

				up.removeFile( file );
			},
			UploadProgress: function ( up, file ) {
				jQuery( '#' + file.id ).find( 'b' ).html( '<span>' + file.percent + '%</span>' );
			}
		}
	}, options );

	var uploader = new plupload.Uploader( uploaderOptions );

	uploader.init();

	return uploader;
}