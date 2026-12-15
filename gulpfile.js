/*
  Ultimate Member - Wall Lib dependencies
*/

const { src, dest, parallel } = require( 'gulp' );
const sass        = require( 'gulp-sass' )( require( 'sass' ) );
const uglify      = require( 'gulp-uglify' );
const cleanCSS    = require( 'gulp-clean-css' );
const rename      = require( 'gulp-rename' );
const path        = require( 'path' );
const fs          = require( 'fs' );

// Find the folder that contains the "ultimate-member" plugin (wp-content/plugins),
// so wall.sass can "@import 'ultimate-member/assets/css/...'" from any location.
function findPluginsDir() {
	let dir = __dirname;
	while ( true ) {
		if ( fs.existsSync( path.join( dir, 'ultimate-member', 'assets', 'css' ) ) ) {
			return dir;
		}
		const parent = path.dirname( dir );
		if ( parent === dir ) {
			return process.env.UM_PLUGINS_DIR || '..';
		}
		dir = parent;
	}
}
const sassOptions = { includePaths: [ findPluginsDir() ] };

function defaultTask( done ) {
	src(['src/assets/js/*.js','!src/assets/js/*.min.js'])
		.pipe( uglify() )
		.pipe( rename({ suffix: '.min' }) )
		.pipe( dest( 'src/assets/js/' ) );

	// full CSS files
	src(['src/assets/css/*.sass'])
		.pipe( sass( sassOptions ).on( 'error', sass.logError ) )
		.pipe( dest( 'src/assets/css/' ) );
	// min CSS files
	src(['src/assets/css/*.sass'])
		.pipe( sass( sassOptions ).on( 'error', sass.logError ) )
		.pipe( cleanCSS() )
		.pipe( rename( { suffix: '.min' } ) )
		.pipe( dest( 'src/assets/css/' ) );

	done();
}
exports.default = defaultTask;
