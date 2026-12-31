// Menú móvil: los submenús empiezan plegados y se abren con un botón junto al enlace.
document.querySelectorAll( '.dss-header__nav .menu-item-has-children > a' ).forEach( ( link ) => {
	const button = document.createElement( 'button' );
	button.type = 'button';
	button.className = 'tx-sub-toggle';
	button.setAttribute( 'aria-label', `Submenú de ${ link.textContent.trim() }` );
	button.setAttribute( 'aria-expanded', 'false' );
	button.addEventListener( 'click', () => button.setAttribute( 'aria-expanded', String( button.getAttribute( 'aria-expanded' ) !== 'true' ) ) );
	link.after( button );
} );
