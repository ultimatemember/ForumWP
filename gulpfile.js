/**
 * ForumWP dependencies
 *
 * @type {Gulp}
 */
const { src, dest, parallel } = require( 'gulp' );
const sass        = require( 'gulp-sass' );
const uglify      = require( 'gulp-uglify' );
const cleanCSS    = require( 'gulp-clean-css' );
const rename      = require( 'gulp-rename' );

sass.compiler = require( 'node-sass' );

function js( path ) {
	return src( ['assets/' + path + '/js/*.js', '!assets/' + path + '/js/*.min.js'] )
		.pipe( uglify() )
		.pipe( rename( { suffix: '.min' } ) )
		.pipe( dest( 'assets/' + path + '/js' ) );
}

function css( path ) {
	return src( 'assets/' + path + '/sass/*.sass' )
		.pipe( sass().on( 'error', sass.logError ) )
		.pipe( dest( 'assets/' + path + '/css' ) );
}

function min_css( path ) {
	return src( 'assets/' + path + '/sass/*.sass' )
		.pipe( sass().on( 'error', sass.logError ) )
		.pipe( cleanCSS() )
		.pipe( rename( { suffix: '.min' } ) )
		.pipe( dest( 'assets/' + path + '/css' ) );
}

exports.admin_js = js( 'admin' );
exports.admin_css = css( 'admin' );
exports.admin_min_css = min_css( 'admin' );
exports.front_js = js( 'front' );
exports.front_css = css( 'front' );
exports.front_min_css = min_css( 'front' );

function admin() {
	parallel( js( 'admin' ), css( 'admin' ), min_css( 'admin' ) );
}

function front() {
	parallel( js( 'front' ), css( 'front' ), min_css( 'front' ) );
}

exports.admin = admin;
exports.front = front;

function defaultTask( done ) {
	parallel( admin, front );
	done();
}
exports.default = defaultTask;