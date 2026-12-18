(function ($) {
	'use strict';
	$(function () {
		var $t = $('.testimonial-carousel');
		if ($t.length && $.fn.owlCarousel) {
			$t.owlCarousel({ items: 1, dots: true, autoplay: true, smartSpeed: 800, loop: $t.children().length > 1 });
		}
	});
})(jQuery);
