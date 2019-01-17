/**
 * ForumWP dependencies
 *
 * @type {Gulp}
 */

var gulp        = require( 'gulp' ),
	sass        = require( 'gulp-sass' ),
	uglify      = require( 'gulp-uglify' ),
	cleanCSS    = require( 'gulp-clean-css' ),
	rename      = require( 'gulp-rename' );

gulp.task( 'minify-admin-js', function () {
	return gulp.src( ['assets/admin/js/*.js', '!assets/admin/js/*.min.js'] )
			   .pipe( uglify() )
			   .pipe( rename( { suffix: '.min' } ) )
			   .pipe( gulp.dest( 'assets/admin/js' ) );
});

gulp.task( 'compile-admin-css', function () {
	sass.compiler = require( 'node-sass' );

	return gulp.src( 'assets/admin/sass/*.sass' )
			   .pipe( sass().on( 'error', sass.logError ) )
			   .pipe( gulp.dest( 'assets/admin/css' ) );
});

gulp.task( 'minify-admin-css', ['compile-admin-css'], function () {
	return gulp.src( [ 'assets/admin/css/*.css', '!assets/admin/css/*.min.css' ] )
			   .pipe( cleanCSS() )
			   .pipe( rename( { suffix: '.min' } ) )
			   .pipe( gulp.dest( 'assets/admin/css' ) );
});

gulp.task( 'admin', ['minify-admin-js', 'minify-admin-css'] );


gulp.task( 'minify-front-js', function () {
	return gulp.src( ['assets/front/js/*.js', '!assets/front/js/*.min.js'] )
		.pipe( uglify() )
		.pipe( rename( { suffix: '.min' } ) )
		.pipe( gulp.dest( 'assets/front/js' ) );
});

gulp.task( 'compile-front-css', function () {
	sass.compiler = require( 'node-sass' );

	return gulp.src( 'assets/front/sass/*.sass' )
		.pipe( sass().on( 'error', sass.logError ) )
		.pipe( gulp.dest( 'assets/front/css' ) );
});

gulp.task( 'minify-front-css', ['compile-front-css'], function () {
	return gulp.src( [ 'assets/front/css/*.css', '!assets/front/css/*.min.css' ] )
		.pipe( cleanCSS() )
		.pipe( rename( { suffix: '.min' } ) )
		.pipe( gulp.dest( 'assets/front/css' ) );
});

gulp.task( 'front', ['minify-front-js', 'minify-front-css'] );

gulp.task( 'default', ['admin', 'front'] );