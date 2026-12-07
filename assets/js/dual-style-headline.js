class DDDualStyleHeadlineHandler extends elementorModules.frontend.handlers.Base {
	getDefaultSettings() {
		return {
			selectors: {
				container: '.dd-dsh-container'
			}
		};
	}

	getDefaultElements() {
		return {
			$container: this.$element.find( this.getSettings( 'selectors' ).container )
		};
	}

	bindEvents() {
		this.observer = new IntersectionObserver( ( entries ) => {
			entries.forEach( entry => {
				if ( entry.isIntersecting ) {
					this.elements.$container.addClass( 'is-animated' );
					this.observer.unobserve( entry.target );
				}
			} );
		}, {
			threshold: 0.1
		} );
	}

	onInit() {
		super.onInit();
		if ( this.elements.$container.length && this.elements.$container[0].className.indexOf( 'dd-dsh-anim-' ) !== -1 ) {
			this.observer.observe( this.elements.$container[0] );
		}
	}
}

jQuery( window ).on( 'elementor/frontend/init', () => {
	const addHandler = ( $element ) => {
		elementorFrontend.elementsHandler.addHandler( DDDualStyleHeadlineHandler, { $element } );
	};
	elementorFrontend.hooks.addAction( 'frontend/element_ready/dd_dual_style_headline.default', addHandler );
} );