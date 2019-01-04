/**
 * ForumWP dependencies
 *
 * @type {Gulp}
 */

var gulp = require('gulp')
, uglify = require('gulp-uglify'),
  rename = require("gulp-rename");

// task
gulp.task( 'default', function () {
    gulp.src(['assets/js/*.js', '!assets/js/*.min.js']) // path to your files
        .pipe( uglify() )
        .pipe( rename({ suffix: '.min' }) )
        .pipe( gulp.dest( 'assets/js/' ) );
});