/**
 * Turn what an editor pastes into the icon field into Font Awesome classes.
 *
 * Accepts the classes ("fa-light fa-house-heart") or the whole HTML snippet
 * copied from fontawesome.com (`<i class="fa-light fa-house-heart"></i>`).
 * Keeps only class-like words (letters, digits, dashes), like render.php.
 *
 * @param {string} value What was typed or pasted.
 * @return {string} The classes, separated by single spaces.
 */
export function iconClasses( value = '' ) {
	const fromHtml = value.match( /class\s*=\s*["']([^"']*)["']/i );
	const classes = fromHtml ? fromHtml[ 1 ] : value;

	return classes
		.split( /\s+/ )
		.filter( ( word ) => /^[a-z0-9-]+$/.test( word ) )
		.join( ' ' );
}
