(function() {
	tinymce.PluginManager.add( 'fmwp_image_attach', function( editor, url ) {
		// Add Button to Visual Editor Toolbar
		editor.addButton( 'fmwp_image_attach', {
			title: 'Attach Image',
			cmd: 'fmwp_image_attach',
		});
		// editor.addCommand( 'fmwp_image_attach', function() {
		// 	// console.log('upload and insert content');
		// 	// return;
		// });
	});
})();