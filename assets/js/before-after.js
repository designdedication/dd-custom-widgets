class DDBeforeAfterHandler extends elementorModules.frontend.handlers.Base {
	getDefaultSettings() {
		return {
			selectors: {
				container: '.dd-ba-container',
				handle: '.dd-ba-handle'
			}
		};
	}

	getDefaultElements() {
		const selectors = this.getSettings( 'selectors' );
		return {
			$container: this.$element.find( selectors.container ),
			$handle: this.$element.find( selectors.handle )
		};
	}

	bindEvents() {
		const container = this.elements.$container[0];
		if ( !container ) return;

		const handle = this.elements.$handle[0];
		const orientation = container.getAttribute( 'data-orientation' ) || 'horizontal';
		const initialOffset = parseFloat( container.getAttribute( 'data-offset' ) ) || 50;

		let isDragging = false;

		const updatePosition = ( percent ) => {
			percent = Math.max( 0, Math.min( 100, percent ) );
			container.style.setProperty( '--ba-offset', `${percent}%` );
		};

		updatePosition( initialOffset );

		const getPercent = ( e ) => {
			const rect = container.getBoundingClientRect();
			const clientX = ( e.touches && e.touches.length > 0 ) ? e.touches[0].clientX : e.clientX;
			const clientY = ( e.touches && e.touches.length > 0 ) ? e.touches[0].clientY : e.clientY;

			if ( orientation === 'horizontal' ) {
				const x = clientX - rect.left;
				return ( x / rect.width ) * 100;
			}
			const y = clientY - rect.top;
			return ( y / rect.height ) * 100;
		};

		const onStart = ( e ) => {
			isDragging = true;
			container.classList.add( 'dd-ba-dragging' );
			e.stopPropagation();
			if ( e.cancelable ) { e.preventDefault(); }
			updatePosition( getPercent( e ) );
		};

		const onMove = ( e ) => {
			if ( !isDragging ) return;
			e.stopPropagation();
			if ( e.cancelable ) { e.preventDefault(); }
			updatePosition( getPercent( e ) );
		};

		const onEnd = ( e ) => {
			if ( isDragging ) {
				isDragging = false;
				container.classList.remove( 'dd-ba-dragging' );
				e.stopPropagation();
			}
		};

		handle.addEventListener( 'mousedown', onStart );
		handle.addEventListener( 'touchstart', onStart, { passive: false } );

		window.addEventListener( 'mousemove', onMove, { capture: true } );
		window.addEventListener( 'touchmove', onMove, { passive: false, capture: true } );

		window.addEventListener( 'mouseup', onEnd, { capture: true } );
		window.addEventListener( 'touchend', onEnd, { capture: true } );

		container.addEventListener( 'click', ( e ) => {
			if ( e.target.closest( '.dd-ba-handle' ) ) return;
			updatePosition( getPercent( e ) );
		} );

		this.destroyEvents = () => {
			handle.removeEventListener( 'mousedown', onStart );
			handle.removeEventListener( 'touchstart', onStart );
			window.removeEventListener( 'mousemove', onMove, { capture: true } );
			window.removeEventListener( 'touchmove', onMove, { capture: true } );
			window.removeEventListener( 'mouseup', onEnd, { capture: true } );
			window.removeEventListener( 'touchend', onEnd, { capture: true } );
		};
	}

	onDestroy() {
		if ( this.destroyEvents ) { this.destroyEvents(); }
		super.onDestroy();
	}
}

jQuery( window ).on( 'elementor/frontend/init', () => {
	const addHandler = ( $element ) => {
		elementorFrontend.elementsHandler.addHandler( DDBeforeAfterHandler, { $element } );
	};
	elementorFrontend.hooks.addAction( 'frontend/element_ready/dd_before_after.default', addHandler );
} );