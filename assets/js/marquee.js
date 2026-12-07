(function () {
	"use strict";

	function setDuration( container ) {
		var tracks = container.querySelectorAll( '.dd-marquee-track' );
		if ( ! tracks.length ) { return; }

		var isVertical = container.classList.contains( 'dd-marquee-vertical' );
		var speed = parseFloat( container.getAttribute( 'data-dd-marquee-speed' ) ) || 5;
		var total = 0;
		tracks.forEach( function ( track ) {
			total += isVertical ? track.scrollHeight : track.scrollWidth;
		} );

		var pxPerSecond = speed * 10;
		var duration = total / pxPerSecond;

		tracks.forEach( function ( track ) {
			track.style.animationDuration = duration + 's';
		} );
	}

	function initAll( scope ) {
		var root = scope || document;
		var containers = root.querySelectorAll ? root.querySelectorAll( '.dd-marquee-container' ) : [];
		containers.forEach ? containers.forEach( setDuration ) : Array.prototype.forEach.call( containers, setDuration );
	}

	if ( window.elementorFrontend && window.elementorFrontend.hooks ) {
		jQuery( window ).on( 'elementor/frontend/init', function () {
			elementorFrontend.hooks.addAction( 'frontend/element_ready/dd_marquee.default', function ( $scope ) {
				initAll( $scope[0] );
			} );
		} );
	} else {
		document.addEventListener( 'DOMContentLoaded', function () {
			initAll( document );
		} );
	}
})();