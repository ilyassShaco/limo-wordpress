"use strict";

jQuery( function() {

	initEvents();

	initStyles();
	initCollapseMenu();	
	initScrollReveal();
	checkScrollAnimation();
	initHeadroom();
	initTracks();
});

jQuery(window).on('scroll', function (event) {

	checkNavbar();
	checkGoTop();
	checkScrollAnimation();
}).scroll();

jQuery(window).on('load', function(){

	initMasonry();
	initParallax();
});

jQuery(window).on("resize", function () {

	setResizeStyles();
}).resize();

/* Navbar menu initialization */
function initCollapseMenu() {

	var navbar = jQuery('.lte-navbar-items'),
		navbar_custom_mobile = jQuery('.lte-navbar-items-custom.navbar-mobile'),
		navbar_custom = jQuery('.lte-navbar-items-custom'),
		navbar_toggle = jQuery('.lte-navbar-toggle'),
		navbar_wrapper = jQuery("#lte-nav-wrapper");

    navbar_wrapper.on('click', '.lte-navbar-toggle', function (e) {

        navbar_toggle.toggleClass('collapsed');
        navbar.toggleClass('collapse');
        navbar_wrapper.toggleClass('mob-visible');
    });

	// Anchor mobile menu
	navbar.on('click', '.menu-item-type-custom > a', function(e) {

		var el = jQuery(this);

		if ( jQuery(this).attr('href') != '#pll_switcher' && typeof jQuery(this).attr('href') !== 'undefined' && jQuery(this).attr('href') !== '#' && jQuery(this).attr('href').indexOf("#") != -1 && 
			( ( el.closest('li').hasClass('menu-item-has-children') && e.target.tagName != 'A') || 
			  ( !el.closest('li').hasClass('menu-item-has-children') && e.target.tagName == 'A'))  )  {

	        navbar_toggle.addClass('collapsed');
	        navbar.addClass('collapse');
	        navbar_wrapper.removeClass('mob-visible');
    	}  	    
    });

	function closeMobileMenu($menu) {
		if (!$menu || !$menu.length) return;
		$menu.removeClass('show');
		jQuery('body').removeClass('lte-mobile-menu-open');
	}

	jQuery('#lte-nav-wrapper').each(function(i) {
		var $wrapper = jQuery(this);
		var $menu = $wrapper.find('.lte-navbar-custom-mobile');
		if ($menu.length) {
			var id = 'lte-nav-mobile-' + i;
			$wrapper.attr('data-lte-nav-id', id);
			$menu.attr('data-lte-nav-id', id).addClass('lte-mobile-menu-in-body').appendTo('body');
		}
	});

	navbar_custom.on('click', '.menu-item-type-custom > a', function(e) {
		
		var el = jQuery(this);

		if ( jQuery(this).attr('href') != '#pll_switcher' && typeof jQuery(this).attr('href') !== 'undefined' && jQuery(this).attr('href') !== '#' && jQuery(this).attr('href').indexOf("#") != -1 && 
			( ( el.closest('li').hasClass('menu-item-has-children') && e.target.tagName != 'A') || 
			  ( !el.closest('li').hasClass('menu-item-has-children') && e.target.tagName == 'A'))  )  {

	        closeMobileMenu(jQuery(this).closest('.lte-navbar-custom-mobile'));
    	}  	    
    });

    navbar.on('click', '.menu-item-has-children > a', function(e) {

    	var el = jQuery(this);

    	if (!el.closest('.lte-navbar-items').hasClass('collapse')) {

    		if ((el.attr('href') === undefined || el.attr('href') === '#') || e.target.tagName == 'A') {

		    	el.next().toggleClass('show');
		    	el.parent().toggleClass('show');

		    	return false;
		    }
	    }
    });

    navbar_custom_mobile.on('click', '.menu-item-has-children > a', function(e) {

    	var el = jQuery(this);

    	if (!el.closest('.lte-navbar-items-custom').hasClass('collapse')) {

    		if ((el.attr('href') === undefined || el.attr('href') === '#') || e.target.tagName == 'A') {

		    	el.next().toggleClass('show');
		    	el.parent().toggleClass('show');

		    	return false;
		    }
	    }
    });    

    jQuery('.lte-navbar-toggle-custom').on('click', function(e) {

    	var id = jQuery(this).closest('#lte-nav-wrapper').attr('data-lte-nav-id');
    	if (id) {
    		jQuery('.lte-navbar-custom-mobile[data-lte-nav-id="' + id + '"]').addClass('show');
    		jQuery('body').addClass('lte-mobile-menu-open');
    	}
    });

    jQuery('.lte-navbar-close').on('click', function(e) {

    	closeMobileMenu(jQuery(this).closest('.lte-navbar-custom-mobile'));
    });

    var lastWidth;
    jQuery(window).on("resize", function () {

    	checkNavbar();

    	var winWidth = jQuery(window).width(),
    		winHeight = jQuery(window).height();

       	lastWidth = winWidth;
    });	
}

/* Affix navbar */
function initAffix() {

	const header = document.querySelector("#lte-nav-wrapper.lte-affix");
	if (!header) return;
    
    const adminBar = document.querySelector('#wpadminbar');
    const adminBarHeight = adminBar ? adminBar.offsetHeight : 0;

    const finalOffset = 37;

    const headroom = new Headroom(header, {
        offset: finalOffset,
        tolerance: {
            up: 10,
            down: 0
        },
        classes: {
            initial: "headroom",
            pinned: "headroom--pinned",
            unpinned: "headroom--unpinned",
            top: "headroom--top",
            notTop: "headroom--not-top"
        }
    });
    
    headroom.init();	
}


/* Affix navbar */
function initHeadroom() {

	var topbar = document.querySelector('.lte-topbar-block');
	var navbar = document.querySelector("#lte-nav-wrapper.lte-affix");
	var navbar_wrapper = document.querySelector("#lte-nav-affix-wrapper");
	

	if (!navbar) return;

	if (topbar) {
		document.body.classList.add('has-topbar');
	} else {
		document.body.classList.remove('has-topbar');
	}	
    
	var topbarHeight = topbar ? topbar.offsetHeight : 0;
	var navbarHeight = navbar_wrapper.offsetHeight;
	var offset = topbarHeight + navbarHeight;

	var headroom = new Headroom(navbar, {
	offset: offset,
	tolerance: { up: 5, down: 0 },
	classes: {
	  initial: 'headroom',
	  pinned: 'headroom--pinned',
	  unpinned: 'headroom--unpinned',
	  top: 'headroom--top',
	  notTop: 'headroom--not-top'
	}
	});
    
    headroom.init();	
}


/* Navbar attributes with dependency on resolution and scroll status */
function checkNavbar() {

	var navbar = jQuery('.lte-navbar-items'),
		scroll = jQuery(window).scrollTop(),
    	navBar = jQuery('.lte-navbar'),
    	topBar = jQuery('.lte-topbar-block'),
    	navbar_toggle = jQuery('.lte-navbar-toggle'),
    	navbar_wrapper = jQuery("#lte-nav-wrapper"),
	    slideDiv = jQuery('.slider-full'),
	    navbarMargin = jQuery('#lte-nav-wrapper > .elementor > .elementor-element').css('margin-bottom'),
	    winWidth = jQuery(window).width(),
    	winHeight = jQuery(window).height(),
    	headerWrapper = jQuery('.lte-header-wrapper'),
		navbar_mobile_width = navbar.data('mobile-screen-width');

   	if ( winWidth < navbar_mobile_width ) {

		navbar.addClass('navbar-mobile').removeClass('navbar-desktop');
		navbar_wrapper.addClass('lte-navwrapper-mobile').removeClass('lte-navwrapper-desktop');
	}
		else {

		navbar.addClass('navbar-desktop').removeClass('navbar-mobile');
		navbar_wrapper.addClass('lte-navwrapper-desktop').removeClass('lte-navwrapper-mobile');
	}


	topBar.addClass('inited');
	navbar_wrapper.addClass('inited');
	jQuery('#lte-nav-affix-wrapper').addClass('inited').css('margin-bottom', navbarMargin);

	if ( typeof navbarMargin !== 'undefined' && navbarMargin != '0' && navbarMargin != '0px' ) {

		jQuery('.lte-page-header').addClass('lte-navbar-margin');
	}

	if ( topBar.length ) {

		navBar.data('offset-top', topBar.height());
	}

    if (winWidth > navbar_mobile_width && navbar_toggle.is(':hidden')) {

        navbar.addClass('collapse');
        navbar_toggle.addClass('collapsed');
        navbar_wrapper.removeClass('mob-visible');
    }

    jQuery("#lte-nav-wrapper.navbar-layout-transparent + .lte-page-header, #lte-nav-wrapper.navbar-layout-transparent + .main-wrapper").css('margin-top', '-' + navbar_wrapper.height() + 'px');

	initMenuHoverDelay();
}

function initMenuHoverDelay() {

	var menuSelector = '.lte-navbar-items-custom .lte-ul-nav',
		itemSelector = 'li.menu-item-has-children, li.page_item_has_children',
		delay = 400;

	function clearCloseTimer($item) {

		var timer = $item.data('lte-hover-delay-timer');
		if (timer) {

			clearTimeout(timer);
			$item.removeData('lte-hover-delay-timer');
		}
	}

	function closeBranch($item) {

		clearCloseTimer($item);
		$item.removeClass('sfHover');

		$item.find(itemSelector).each(function() {

			var $child = jQuery(this);
			clearCloseTimer($child);
			$child.removeClass('sfHover');
		});
	}

	jQuery(menuSelector).each(function() {

		var $menu = jQuery(this),
			$navbar = $menu.closest('.lte-navbar-items-custom'),
			isDesktop = $navbar.hasClass('navbar-desktop');

		if (isDesktop) {

			if ($menu.data('lteHoverDelayInit')) return;

			$menu
				.on('mouseenter.lteHoverDelay', itemSelector, function() {

					var $item = jQuery(this);

					clearCloseTimer($item);
					$item.parents(itemSelector).each(function() {

						clearCloseTimer(jQuery(this));
					});

					$item.siblings(itemSelector).each(function() {

						closeBranch(jQuery(this));
					});

					$item.addClass('sfHover');
					$item.parents(itemSelector).addClass('sfHover');
				})
				.on('mouseleave.lteHoverDelay', itemSelector, function() {

					var $item = jQuery(this),
						timer = setTimeout(function() {

							closeBranch($item);
						}, delay);

					$item.data('lte-hover-delay-timer', timer);
				})
				.on('focusin.lteHoverDelay', itemSelector + ' > a', function() {

					var $item = jQuery(this).parent();
					clearCloseTimer($item);
					$item.addClass('sfHover');
					$item.parents(itemSelector).addClass('sfHover');
				})
				.on('focusout.lteHoverDelay', itemSelector + ' > a', function() {

					var $item = jQuery(this).parent(),
						timer = setTimeout(function() {

							closeBranch($item);
						}, delay);

					$item.data('lte-hover-delay-timer', timer);
				});

			$menu.data('lteHoverDelayInit', true);
		}
			else {

			if (!$menu.data('lteHoverDelayInit')) return;

			$menu.off('.lteHoverDelay');
			$menu.find(itemSelector).each(function() {

				closeBranch(jQuery(this));
			});
			$menu.removeData('lteHoverDelayInit');
		}
	});
}

function initSuperfishMenu() {

	if (typeof jQuery.fn.superfish !== 'function') return;

	jQuery('.lte-navbar-items-custom .lte-ul-nav').each(function() {

		var $menu = jQuery(this),
			$navbar = $menu.closest('.lte-navbar-items-custom');

		if ( $navbar.hasClass('navbar-desktop') ) {

			if ( !$menu.hasClass('sf-js-enabled') ) {

				$menu.superfish({
					delay: 1200
				});
			}
		}
			else
		if ( $menu.hasClass('sf-js-enabled') ) {

			$menu.superfish('destroy');
		}
	});
}


/* Check GoTop Visibility */
function checkGoTop() {

	var gotop = jQuery('.lte-go-top'),
		scrollBottom = jQuery(document).height() - jQuery(window).height() - jQuery(window).scrollTop();

	if ( gotop.length ) {

		if ( jQuery(window).scrollTop() > 400 ) {

			gotop.addClass('show');
		}
			else {

			gotop.removeClass('show');
    	}

    	if ( scrollBottom < 50 ) {

    		gotop.addClass('scroll-bottom');
    	}
    		else {

    		gotop.removeClass('scroll-bottom');
   		}
	}	
}

/* All keyboard and mouse events */
function initEvents() {

	initSearch();
	initRentalDatepicker();
	initRentalFormCascade();

	(function() {

		if ( !document.body.classList.contains('elementor-editor-active') ) {

			var cursor = jQuery(".lte-hover-cursor");
			if (!cursor.length) return;
			var x = 0, y = 0, scheduled = false;
			jQuery(window).on("mousemove", function(e) {
				x = e.clientX;
				y = e.clientY;
				if (scheduled) return;
				scheduled = true;
				requestAnimationFrame(function() {
					scheduled = false;
					cursor.css("transform", "translate(" + x + "px, " + y + "px) translate(-50%, -50%)");
				});
			});
		}
	})();

	jQuery('.lte-video-paused').each(function() {

		const container = jQuery(this);
		const video = container.find('video').get(0);

		video.addEventListener('loadedmetadata', function() {
			video.pause();
		});

		video.pause();

		jQuery(this).on('mouseenter', function() {
			video.play();
		});

		jQuery(this).on('mouseleave', function() {
			video.pause();
		});
	});	

	jQuery('.swipebox.photo, .swipebox.lte-photo').magnificPopup({type:'image', gallery: { enabled: true }, titleSrc: 'title'});
	jQuery('.swipebox.lte-video-popup').magnificPopup({type:'iframe'});
	jQuery('.magnific-popup-link').magnificPopup({type:'ajax'});
	
	//jQuery('.woocommerce-ordering select, .variations select').select2({minimumResultsForSearch: Infinity});

	jQuery('.swipebox-gallery').each(function() {

		jQuery(this).magnificPopup({type:'image', delegate: '.lte-gallery', gallery: { enabled: true }});
	});
	
	if (!/Mobi/.test(navigator.userAgent) && jQuery(window).width() > 768) {

		jQuery('.matchHeight').matchHeight();
		jQuery('.items-matchHeight article').matchHeight();
	}	

	jQuery('.lte-sidebar-filter').on('click', function() {

		jQuery(this).parent().toggleClass('lte-show');
	});

	jQuery('.lte-sidebar-close').on('click', function() {

		jQuery(this).parent().parent().removeClass('lte-show');
	});

	jQuery('.lte-sidebar-overlay').on('click', function() {

		jQuery(this).parent().removeClass('lte-show');
	});

	jQuery('.lte-events-sc .lte-item').on('mouseover', function(i, el) {

		if ( jQuery('.lte-alt-backgrounds').length ) {

			jQuery('.lte-alt-backgrounds img:not(#lte-events-alt-bg-' + jQuery(this).data('id') + ')').stop().fadeOut(400);
			jQuery('.lte-alt-backgrounds #lte-events-alt-bg-' + jQuery(this).data('id')).stop().fadeIn(400);
		}
	});


	/* Scrolling to navbar from "go top" button in footer */
    jQuery('.lte-go-top').on('click', function() {

	    jQuery('html, body').animate({ scrollTop: 0 }, 1200);

	    return false;
	});

	// WooCommerce grid-list toggle
	jQuery('.gridlist-toggle').on('click', 'a', function() {

		jQuery('.matchHeight').matchHeight();
	});

	jQuery('.woocommerce').on('click', 'div.quantity > span', function(e) {

		var f = jQuery(this).siblings('input'),
			step = 1,
			fixed = 0,
			val;

		if ( jQuery(f).is("[step]") ) {

			step = parseFloat(jQuery(f).attr('step'));
		}

		if ( step != 1 ) fixed = 1;

		if (jQuery(this).hasClass('lte-more')) {

			val = parseFloat(f.val()) + step;
		}
			else {
			val = parseFloat(f.val()) - step;

		}
		
		f.val(val);

		e.preventDefault();

		jQuery(this).siblings('input').change();

		return false;
	});

	if ( jQuery('.lte-mouse-move-object').length )  {

		jQuery('.lte-mouse-move-object').each(function(i, el) {

			jQuery('body').on('mousemove', function(e){

				jQuery(el)[0].style.WebkitTransform = 'translate3d(' 
				+ '-' + (((e.pageX - jQuery(this).offset().left) / jQuery(el).width()) * 20) + 'px, '
				+ '-' + (((e.pageY - jQuery(this).offset().left) / jQuery(el).height()) * 10) + 'px, 0)';
			});
		});
	}

	if ( jQuery('.lte-hover-links.lte-layout-popup').length )  {

		jQuery('.lte-hover-links.lte-layout-popup .lte-inner').each(function() {
			var $container = jQuery(this);

			$container.on('mousemove', function(e){
				$container.find('.lte-mouse-move-inner').each(function(i, el) {

					var vw = window.innerWidth || document.documentElement.clientWidth;
					var vh = window.innerHeight || document.documentElement.clientHeight;

					var relX = e.clientX / vw - 0.5; // -0.5 .. 0.5
					var relY = e.clientY / vh - 0.5;  // -0.5 .. 0.5

					var maxOffsetX = 25;
					var maxOffsetY = 25;

					var offsetX = -relX * 2 * maxOffsetX;
					var offsetY = -relY * 2 * maxOffsetY;

					jQuery(el)[0].style.WebkitTransform = 'translate3d(' 
					+ offsetX + 'px, '
					+ offsetY + 'px, 0)';
				});
			});
		});
	}

	(function($){
		var $targets = $('[data-mouse-factor-x]');
		if(!$targets.length) return;

		var items = [];
		$targets.each(function(){
			var $el = $(this);
			items.push({
				$el: $el,
				fx: parseFloat($el.data('mouse-factor-x')) || 0,
				fy: parseFloat($el.data('mouse-factor-y')) || 0,
				tx: 0,
				ty: 0,
				vx: 0,
				vy: 0
			});
		});

		var friction = 0.12;

		$('body').on('mousemove', function(e){
			for(var i=0;i<items.length;i++){
				var it = items[i];
				var rect = it.$el[0].getBoundingClientRect();
				var w = rect.width || 1, h = rect.height || 1;
				var offsetX = (e.clientX - rect.left) / w;
				var offsetY = (e.clientY - rect.top) / h;
				it.tx = offsetX * it.fx;
				it.ty = offsetY * it.fy;
			}
		});

		function raf(){
			for(var i=0;i<items.length;i++){
				var it = items[i];
				it.vx += (it.tx - it.vx) * friction;
				it.vy += (it.ty - it.vy) * friction;
				it.$el[0].style.transform = 'translate3d('+it.vx+'px,'+it.vy+'px,0)';
			}
			requestAnimationFrame(raf);
		}
		requestAnimationFrame(raf);
	})(jQuery);

	jQuery(function (jQuery) {

	    var elements = jQuery('.lte-mouse-move.elementor-element');

	    elements.each(function () {
	        var el = jQuery(this);
	        if (typeof el.data('range') === 'undefined') el.data('range', 80);
	        if (typeof el.data('ratio') === 'undefined') el.data('ratio', 0.1);
	        if (typeof el.data('maxspeed') === 'undefined') el.data('maxspeed', 800);
	        if (typeof el.data('consume') === 'undefined') el.data('consume', 20);
	        el.data('pos', { x: 0, y: 0 });
	    });

	    var lastX = null, lastY = null;
	    var vx = 0, vy = 0;

	    jQuery(document).on('mousemove', function (e) {
	        if (lastX === null) {
	            lastX = e.clientX;
	            lastY = e.clientY;
	            return;
	        }
	        vx += e.clientX - lastX;
	        vy += e.clientY - lastY;
	        lastX = e.clientX;
	        lastY = e.clientY;
	    });

	    function clamp(v, min, max) {
	        return v < min ? min : (v > max ? max : v);
	    }

	    var prev = performance.now();

	    function tick(now) {
	        var dt = (now - prev) / 1000;
	        prev = now;

	        elements.each(function () {
	            var el = this;
	            var $el = jQuery(this);

	            var range = parseFloat($el.data('range')) || 80;
	            var ratio = parseFloat($el.data('ratio')) || 0.5;
	            var maxSpeed = parseFloat($el.data('maxspeed')) || 800;
	            var consume = parseFloat($el.data('consume')) || 20;

	            var take = Math.min(1, consume * dt);
	            var stepX = vx * take;
	            var stepY = vy * take;
	            vx -= stepX;
	            vy -= stepY;

	            var len = Math.hypot(stepX, stepY);
	            var maxStep = maxSpeed * dt;
	            if (len > maxStep && len > 0) {
	                var k = maxStep / len;
	                stepX *= k;
	                stepY *= k;
	            }

	            var pos = $el.data('pos') || { x: 0, y: 0 };
	            pos.x = clamp(pos.x + stepX * ratio, -range / 2, range / 2);
	            //pos.y = clamp(pos.y + stepY * ratio, -range / 2, range / 2);
	            $el.data('pos', pos);

	            el.style.setProperty('background-position', 'calc(50% + ' + pos.x + 'px) calc(50% + ' + pos.y + 'px)', 'important');
	        });

	        requestAnimationFrame(tick);
	    }

	    requestAnimationFrame(tick);
	});

	jQuery(function (jQuery) {
		jQuery('.e-n-tabs-heading').each(function () {
			var $head = jQuery(this);
			if (!$head.children('.tab-ink').length) {
				$head.prepend('<span class="tab-ink" aria-hidden="true"></span>');
			}
			var $ink = $head.children('.tab-ink');
			
			function moveInk() {
			    var $active = $head.find('.e-n-tab-title[aria-selected="true"]').first();
			    if (!$active.length) $active = $head.find('.e-n-tab-title').first();

			    var left = $active.position().left;
			    var width = $active.outerWidth();
			    var radius = '0';

			    if ($active.is(':first-of-type')) radius = '50px 0 0 50px';
			    else if ($active.is(':last-of-type')) radius = '0 50px 50px 0';

			    $ink.css({
			        width: width + 'px',
			        transform: 'translateX(' + left + 'px)',
			        borderRadius: radius
			    });
			}

			moveInk();

			$head.on('click', '.e-n-tab-title', function () {
				setTimeout(moveInk, 0);
			});

			new ResizeObserver(moveInk).observe(this);
			new MutationObserver(moveInk).observe(this, {
				attributes: true,
				subtree: true,
				attributeFilter: ['aria-selected']
			});
		});
	});

 
 	jQuery('.lte-bg-scroll-zoom:not(.lte-inited)').each(function() {

 		jQuery(this).data('lte-init-zoom', parseInt(jQuery(this).css('background-size'))).addClass('lte-inited');
 	});

	jQuery(window).scroll(function (event) {
	    
	    var scroll = jQuery(window).scrollTop();  

	 	jQuery('.lte-bg-scroll-zoom.lte-inited').each(function() {

	 		if ( jQuery(this).data('lte-init-zoom') != 'cover' ) {

	 			jQuery(this).css('background-size', ((jQuery(this).data('lte-init-zoom')) + scroll / 70) + '%');
	 		}
	 	});
	  
	}).scroll();

	jQuery('.lte-services-sc.lte-layout-promo .lte-item')
	.on('mouseover', function(i, el) {

		jQuery(this).siblings().removeClass('lte-active');
		jQuery(this).addClass('lte-active');
		jQuery(this).parent().parent().find('.lte-bg-item.lte-active').removeClass('lte-active');
		jQuery(this).parent().parent().find('.lte-bg-item-' + jQuery(this).data('id')).addClass('lte-active');
	});

	jQuery('.lte-events-sc.lte-events-layout-grid .lte-item')
	.on('mouseover', function(i, el) {

		var height = jQuery(this).find('.lte-excerpt').height();

		jQuery(this).find('.lte-event-pre').css(  { '-webkit-transform' : 'translateY(-' + height + 'px)', 'transform' : 'translateY(-' + height + 'px)' } );
	})
	.on('mouseout', function(i, el) {

		var height = 0;

		jQuery(this).find('.lte-event-pre').css(  { '-webkit-transform' : 'translateY(-' + height + 'px)', 'transform' : 'translateY(-' + height + 'px)' } );
	});

	if ( jQuery('.lte-particles-ripples').length ) {

	    jQuery('.lte-particles-ripples').ripples({
	        resolution: 512,
	        dropRadius: 20,
	        perturbance: 0.04,
	    });

		setInterval(function() {

			if ( !document.hidden ) {

				var $el = jQuery('.lte-particles-ripples');
				var x = Math.random() * $el.outerWidth();
				var y = Math.random() * $el.outerHeight();
				var dropRadius = 20;
				var strength = 0.04 + Math.random() * 0.04;

				$el.ripples('drop', x, y, dropRadius, strength);
			}
		}, 400);	    
	}	


	jQuery('.lte-image-corners').on('mousemove', function (event, el) {

		el = jQuery(this);

		const offset = el.offset();
		const width = el.outerWidth();
		const height = el.outerHeight();

		const x = event.pageX - offset.left;
		const y = event.pageY - offset.top;

		el.removeClass('hover-left-top hover-right-top hover-right-bottom hover-left-bottom');

		if (x < width / 2 && y < height / 2) {
		  el.addClass('hover-left-top');
		} else if (x >= width / 2 && y < height / 2) {
		  el.addClass('hover-right-top');
		} else if (x >= width / 2 && y >= height / 2) {
		  el.addClass('hover-right-bottom');
		} else if (x < width / 2 && y >= height / 2) {
		  el.addClass('hover-left-bottom');
		}
	}).on('mouseleave', function (i, el) {
		jQuery(this).removeClass('hover-left-top hover-right-top hover-right-bottom hover-left-bottom');
	});	

	if (
		typeof Lenis !== 'undefined' &&
		!document.body.classList.contains('elementor-editor-active')
	) {
		var lenis = new Lenis({
			duration: 1.2,
			easing: function (t) { return Math.min(1, 1.001 - Math.pow(2, -10 * t)); },
			orientation: 'vertical',
			smoothWheel: true,
			wheelMultiplier: 1,
			touchMultiplier: 2,
			autoRaf: true,
//			anchors: true
		});
	}
}

function initRentalDatepicker() {

	if (typeof jQuery.fn.datepicker !== 'function') return;

	jQuery('form.lte-rental-search .lte-datepicker').each(function() {
		
		var $input = jQuery(this);
		if ($input.data('hasDatepicker')) return;

		$input.datepicker({
			dateFormat: 'yy-mm-dd',
			minDate: 0
		});
	});
}

function initRentalFormCascade() {

	var $forms = jQuery('form.lte-rental-search');
	if (!$forms.length) return;

	$forms.each(function() {
		var $form = jQuery(this);
		var $classSelect = $form.find('select[name="class"]');
		var $modelSelect = $form.find('select[name="model"]');
		if (!$classSelect.length || !$modelSelect.length) return;

		var $options = $modelSelect.find('option');
		var selectedModel = $modelSelect.val();

		function modelMatchesClass($option, classId) {
			if (!classId) return true;
			var classes = String($option.attr('data-class') || '');
			if (!classes) return false;
			var list = classes.split(',');
			return list.indexOf(String(classId)) !== -1;
		}

		function syncModels() {
			var classId = $classSelect.val();
			var hasSelectedVisible = false;

			$options.each(function() {
				var $opt = jQuery(this);
				var val = $opt.val();

				if (!val) {
					$opt.prop('hidden', false).prop('disabled', false);
					return;
				}

				var visible = modelMatchesClass($opt, classId);
				$opt.prop('hidden', !visible).prop('disabled', !visible);

				if (visible && val === selectedModel) {
					hasSelectedVisible = true;
				}
			});

			if (!hasSelectedVisible) {
				$modelSelect.val('');
				selectedModel = '';
			}
		}

		$classSelect.on('change', syncModels);
		$modelSelect.on('change', function() {
			selectedModel = jQuery(this).val();
		});

		syncModels();
	});
}

function initSearchPopup() {
	var $wrap = jQuery('#lte-search-popup-wrap');
	if (!$wrap.length) return;
	var $form = $wrap.find('.lte-search-popup-form');
	var $input = $wrap.find('.lte-search-popup-input');

	jQuery(document).on('click', '.lte-top-search-ico', function (e) {
		e.preventDefault();
		$wrap.removeClass('is-closing').addClass('is-open').attr('aria-hidden', 'false');
		setTimeout(function () { $input.focus(); }, 80);
	});

	function closeSearchPopup() {
		$wrap.addClass('is-closing');
		setTimeout(function () {
			$wrap.removeClass('is-open is-closing').attr('aria-hidden', 'true');
		}, 550);
	}

	$wrap.find('.lte-search-popup-overlay, .lte-search-popup-close').on('click', function () {
		closeSearchPopup();
	});

	$wrap.find('.lte-search-popup-box').on('click', function (e) {
		e.stopPropagation();
	});

	$form.on('submit', function (e) {
		e.preventDefault();
		var q = jQuery.trim($input.val());
		if (!q) return false;
		var base = (jQuery('.lte-top-search-wrapper').data('base-href')) || $form.attr('action') || '';
		var source = jQuery('.lte-top-search-wrapper').data('source');
		var url = base + (base.indexOf('?') >= 0 ? '&' : '?') + 's=' + encodeURIComponent(q);
		if (source === 'woocommerce') url += '&post_type=product';
		window.location = url;
		return false;
	});

	jQuery(document).on('keydown', function (e) {
		if (e.keyCode === 27 && $wrap.hasClass('is-open') && !$wrap.hasClass('is-closing')) {
			closeSearchPopup();
		}
	});
}

function initSearch() {

	if (jQuery('#lte-search-popup-wrap').length) {
		initSearchPopup();
		return;
	}

    let searchHandler = function(event){

        if (jQuery(event.target).is(".lte-top-search-wrapper, .lte-top-search-wrapper *")) return;
        jQuery(document).off("click", searchHandler);
        jQuery('.lte-top-search-wrapper').removeClass('show-field');
        jQuery('.lte-navbar-items').removeClass('muted');
    }

	let search_href = jQuery('.lte-top-search-wrapper').data('base-href'),
		search_soruce = jQuery('.lte-top-search-wrapper').data('source');


	jQuery('.lte-top-search-ico').on('click', function (e) {

		e.preventDefault();
		jQuery(this).parent().toggleClass('show-field');
		jQuery('.lte-navbar-items').toggleClass('muted');

        if (jQuery(this).parent().hasClass('show-field')) {

        	jQuery(document).on("click", searchHandler);
        }
        	else {

        	jQuery(document).off("click", searchHandler);
        }
	});

	jQuery('.lte-nav-search .lte-header').on('click', function(e) {

		jQuery(this).prev().find('.lte-top-search-ico').click();

		return false;
	});

    jQuery('.lte-top-search-ico-close').on('click', function (e) {

		jQuery(this).parent().toggleClass('show-field');
		jQuery('.lte-navbar-items').toggleClass('muted');    	

		return false;
    });


	jQuery('#lte-top-search-ico-mobile').on('click', function() {

		if ( search_soruce == 'woocommerce' ) {

			window.location = search_href + '?s=' + jQuery(this).next().val() + '&post_type=product';
		}
			else {

			window.location = search_href + '?s=' + jQuery(this).next().val();
		}

		return false;
	});	

	jQuery('.lte-top-search-wrapper input').on('keypress', function (e) {

		if (e.which == 13) {

			if ( search_soruce == 'woocommerce' ) {
			
				window.location = search_href + '?s=' + jQuery(this).val() + '&post_type=product';
			}
				else {

				window.location = search_href + '?s=' + jQuery(this).val();
			}

			return false;
		}
	});	
}

function lteUrlDecode(str) {

   return decodeURIComponent((str+'').replace(/\+/g, '%20'));
}

/* Parallax initialization */
function initParallax() {

	// Only for desktop
	if (/Mobi/.test(navigator.userAgent)) return false;

	jQuery('.lte-parallax').parallax("50%", 0.2);	

	jQuery('section.lte-parallax-yes, .elementor-element.lte-parallax-yes, div.lte-parallax-yes > .elementor-column-wrap').each(function(i, el) {

		var val = jQuery(el).attr('class').match(/lte-bg-parallax-value-(\S+)/); 
		if ( val === null ) var val = [0, 0.6];

		jQuery(el).parallax("50%", parseFloat(val[1]));	
	});	

	if ( jQuery('.lte-parallax-image').length ) {

		var id =  'lte-p-id' + Math.floor(Math.random() * 100000);
		jQuery('.lte-parallax-image').closest('.elementor-widget-wrap').attr('id', id );

		var parallaxInstance = new Parallax(document.getElementById(id));				
	}

	if ( jQuery('.lte-parallax-slider-sc').length ) {

		var parallaxInstance = new Parallax(document.getElementById('lte-parallax-slider-sc-wrap'));
	}

	if (typeof jQuery().paroller === "function") {

		jQuery("[data-paroller-factor]").paroller();

		setTimeout(function() { window.dispatchEvent(new Event('resize')); }, 400);	
	}
}

/* Adding custom classes to elements */
function initStyles() {


	jQuery('select.lte-select, select.wpcf7-select, aside select,.woocommerce-ordering select, .variations select').wrap('<div class="select-wrap"></div>')
	
	jQuery('.wpcf7-checkbox').parent().addClass('margin-none');

	jQuery('input[type="submit"], button[type="submit"]').not('.lte-btn').addClass('lte-btn');
	jQuery('#send_comment').removeClass('btn-xs');
	jQuery('#searchsubmit').removeClass('lte-btn');
	jQuery('blockquote').append('<span class="lte-triangle"></span>');

	jQuery('table:not([class])').addClass('lte-table');
	jQuery('ul:not([class]), ol:not([class])').addClass('lte-list');

	jQuery('.lte-sidebar-header .lte-header-widget').each(function(i, el) {

		jQuery(el).clone().removeClass('lte-header-widget').addClass('lte-header-watermark').insertAfter(el);
	});

	jQuery('.current-menu-ancestor, .current-menu-item, .current-menu-parent, .current_page_parent, .current_page_item').addClass('lte-active');

	// WooCommerce styles
	jQuery('.woocommerce .button').addClass('lte-btn btn-main').removeClass('button');	
	jQuery('.woocommerce-message .lte-btn, .woocommerce-info .lte-btn').addClass('btn-xs');
	jQuery('.woocommerce .price_slider_amount .lte-btn').removeClass('btn-main color-hover-white').addClass('btn btn-black btn-xs');
	jQuery('.woocommerce .checkout-button').removeClass('btn-black color-hover-white').addClass('btn btn-black color-hover-main');
	jQuery('button.single_add_to_cart_button').removeClass('btn-xs color-hover-white').addClass('color-hover-main');
	jQuery('.woocommerce .coupon .lte-btn').removeClass('color-hover-white').addClass('color-hover-main');
	jQuery('.woocommerce .product .wc-label-new').closest('.product').addClass('lte-wc-new');
	jQuery('.widget_product_search button').removeClass('lte-btn btn-xs');
	jQuery('.woocommerce .product_meta span').each(function(i, el) {

		jQuery(el).html(jQuery(el).html().replace(/\,/gi, '<span class="lte-coma">,</span>'));
	});

	// Cart quanity change
	jQuery('.woocommerce div.quantity,.woocommerce-page div.quantity').append('<span class="lte-more"></span><span class="lte-less"></span>');
	jQuery(document).off('updated_wc_div').on('updated_wc_div', function () {

		jQuery('.woocommerce div.quantity,.woocommerce-page div.quantity').append('<span class="lte-more"></span><span class="lte-less"></span>');
		initStyles();
	});

	jQuery('.input-group-append .lte-btn').removeClass('btn-xs');

	jQuery(".woocommerce *:not(.lte-btn-wrap) > .lte-btn").wrap('<span class="lte-btn-wrap"></span');

	jQuery(".container .wpcf7-submit").removeClass('btn-xs').wrap('<span class="lte-btn-wrap"></span');

	jQuery('.blog-post .nav-links > a').wrapInner('<span></span>');
	jQuery('.blog-post .nav-links > a[rel="next"]').wrap('<span class="next"></span>');
	jQuery('.blog-post .nav-links > a[rel="prev"]').wrap('<span class="prev"></span>');

	jQuery('.lte-background-no-img').each(function() {

		var rx = Math.floor((Math.random() * 1200)) + 'px',
			ry = Math.floor((Math.random() * 900)) + 'px';

		jQuery(this).css('background-position', rx + ' ' + ry);
	});

	var overlays = jQuery('*[class*="lte-overlay-wrapper-"]')
	.each(function (i, el) {

		var overlay = this.className.match(/lte-overlay-wrapper-(\S+)/);

		if ( jQuery(this).hasClass('elementor-column') ) {

			jQuery(el).children('.elementor-column-wrap').prepend('<div class="lte-background-overlay lte-overlay-' + overlay[1] + '"></div>');
		}
			else {

			jQuery(el).prepend('<div class="lte-background-overlay lte-overlay-' + overlay[1] + '"></div>');
		}
	});


	jQuery('.lte-footer-wrapper_').each(function(i, el) {

		const wrapper = el;
		const gradient = wrapper.querySelector('.elementor-element.lte-background-black');

		if (!gradient) return;

		const enableSmoothTransition = false;

		let isFirstMove = true;
		let animationFrame = null;
		let currentX = 50;
		let currentY = 50;
		let startTime = null;
		let targetX = 50;
		let targetY = 50;
		let startX = 50;
		let startY = 50;

		wrapper.addEventListener("mouseenter", () => {
			currentX = 50;
			currentY = 50;
			isFirstMove = true;
			if (animationFrame) {
				cancelAnimationFrame(animationFrame);
				animationFrame = null;
			}
			gradient.style.background = `radial-gradient(circle closest-corner at 50% 50%, var(--second), var(--black))`;
		});

		const animate = () => {
			if (!startTime) return;

			const now = performance.now();
			const elapsed = now - startTime;
			const duration = 1400;
			const progress = Math.min(elapsed / duration, 1);
			
			const easeOut = 1 - Math.pow(1 - progress, 3);

			currentX = startX + (targetX - startX) * easeOut;
			currentY = startY + (targetY - startY) * easeOut;

			gradient.style.background = `radial-gradient(circle closest-corner 
				at ${currentX}% ${currentY}%,
				var(--second), var(--black))`;

			if (progress < 1) {
				animationFrame = requestAnimationFrame(animate);
			} else {
				currentX = targetX;
				currentY = targetY;
				animationFrame = null;
				startTime = null;
			}
		};

		wrapper.addEventListener("mousemove", (e) => {
			const rect = wrapper.getBoundingClientRect();
			const x = ((e.clientX - rect.left) / wrapper.clientWidth) * 100;
			const y = ((e.clientY - rect.top) / wrapper.clientHeight) * 100;

			if (enableSmoothTransition) {
				targetX = x;
				targetY = y;

				if (isFirstMove) {
					isFirstMove = false;
					startX = currentX;
					startY = currentY;
					startTime = performance.now();
					if (!animationFrame) {
						animationFrame = requestAnimationFrame(animate);
					}
				} else {
					if (!animationFrame) {
						currentX = targetX;
						currentY = targetY;
						gradient.style.background = `radial-gradient(circle closest-corner 
							at ${currentX}% ${currentY}%,
							var(--second), var(--black))`;
					}
				}
			} else {
				gradient.style.background = `radial-gradient(circle closest-corner 
					at ${x}% ${y}%,
					var(--second), var(--black))`;
			}
		});

		wrapper.addEventListener("mouseleave", () => {
			if (animationFrame) {
				cancelAnimationFrame(animationFrame);
				animationFrame = null;
			}

			if (enableSmoothTransition) {
				startX = currentX;
				startY = currentY;
				targetX = 50;
				targetY = 50;
				startTime = performance.now();
				isFirstMove = false;
				
				const animateBack = () => {
					if (!startTime) return;

					const now = performance.now();
					const elapsed = now - startTime;
					const duration = 1400;
					const progress = Math.min(elapsed / duration, 1);
					
					const easeOut = 1 - Math.pow(1 - progress, 3);

					currentX = startX + (targetX - startX) * easeOut;
					currentY = startY + (targetY - startY) * easeOut;

					gradient.style.background = `radial-gradient(circle closest-corner 
						at ${currentX}% ${currentY}%,
						var(--second), var(--black))`;

					if (progress < 1) {
						animationFrame = requestAnimationFrame(animateBack);
					} else {
						currentX = targetX;
						currentY = targetY;
						animationFrame = null;
						startTime = null;
						gradient.style.removeProperty("background");
					}
				};
				
				animationFrame = requestAnimationFrame(animateBack);
			} else {
				gradient.style.removeProperty("background");
			}
		});
	});



	var header_icon_class = jQuery('#lte-header-icon').data('icon');

	jQuery('.wp-searchform .lte-btn').removeClass('lte-btn');

	// Settings copyrights overlay for non-default heights
	var copyrights = jQuery('.copyright-block.copyright-layout-copyright-transparent'),
		footer = jQuery('#lte-widgets-footer + .copyright-block-transparent'),
		widgets_footer = jQuery('#lte-widgets-footer'),
		footerHeight = footer.outerHeight();

	widgets_footer.css('padding-bottom', 0 + footerHeight + 'px');
	footer.css('margin-top', '-' + 0 + (footerHeight - -2) + 'px');
	copyrights.css('margin-top', '-' + (copyrights.outerHeight()) + 'px')

	var bodyStyles = window.getComputedStyle(document.body);
	var niceScrollConf = {cursorcolor:bodyStyles.getPropertyValue('--main'),cursorborder:"0px",background:"#fff",cursorwidth: "5px",cursorborderradius: "6px",autohidemode:false};

	jQuery('.lte-price-sc.lte-scroll-yes .lte-filter-item').niceScroll(niceScrollConf);
	jQuery('.lte-multi-menu').niceScroll(niceScrollConf);

	jQuery(document).on('click', '.elementor-tab-title', function() {
		
	    var $tabs = jQuery(this).closest('.elementor-tabs');
	    var index = jQuery(this).index();
	    
	    $tabs.find('.elementor-tab-content').removeClass('lte-fade-active');
	    $tabs.find('.elementor-tab-content').eq(index).addClass('lte-fade-active');
	});
}

/* Styles reloaded then page has been resized */
function setResizeStyles() {

	var videos = jQuery('.blog-post article.format-video iframe'),
		container = jQuery('.blog-post'),
		bodyWidth = jQuery(window).outerWidth(),
		contentWrapper = jQuery('.lte-content-wrapper.lte-footer-parallax'),
		footerWrapper = jQuery('.lte-content-wrapper.lte-footer-parallax + .lte-footer-wrapper');

		contentWrapper.css('margin-bottom', footerWrapper.outerHeight() + 'px');

	jQuery.each(videos, function(i, el) {

		var height = jQuery(el).height(),
			width = jQuery(el).width(),
			containerW = jQuery(container).width(),
			ratio = containerW / width;

		jQuery(el).css('width', width * ratio);
		jQuery(el).css('height', height * ratio);
	});

	jQuery('.lte-services-sc.lte-layout-tabs').each(function(i, el) {

		var wrapper = jQuery(el)

		if ( !wrapper.hasClass('hasHeight') ) {

			wrapper.css('height', wrapper.height());
			wrapper.addClass('hasHeight');
		}
	});

	document.documentElement.style.setProperty( '--fullwidth', bodyWidth + 'px' );
}

/* Starting countUp function */
/*
function checkCountUp() {

	if (jQuery(".lte-countup-animation").length){

		jQuery('.lte-countup-animation').counterUp();
	}
}
*/
/* 
	Scroll Reveal Initialization
	Catches the classes: lte-sr-fade_in lte-sr-text_el lte-sr-delay-200 lte-sr-duration-300 lte-sr-sequences-100
*/
function initScrollReveal() {

	if (/Mobi/.test(navigator.userAgent) || jQuery(window).width() < 768) return false;

	window.sr = ScrollReveal();

	var srAnimations = {
		zoom_in: {
			
			opacity : 1,
			scale    : 0.01,
			origin: 'bottom',
		},
		zoom_in_large: {
			
			opacity : 0,
			scale    : 5.01,
		},		
		fade_in: {
			distance: 1,
			opacity : 0,
			scale : 1,
		},
		slide_from_left: {
			distance: '50%',
			origin: 'left',
			scale    : 1,
		},
		slide_from_right: {
			distance: '50%',
			origin: 'right',			
			scale    : 1,
		},
		slide_from_top: {
			distance: '50%',
			origin: 'top',			
			scale    : 1,
		},
		slide_from_bottom: {
			distance: '50%',
			origin: 'bottom',			
			scale    : 1,
		},
		slide_rotate: {
			rotate: { x: 0, y: 0, z: 360 },		
		},		
	};

	var srElCfg = {

		block: [''],
		items: ['article', '.item'],
		text_el: ['.heading', '.lte-btn', '.lte-btn-wrap', 'p', 'ul', 'img'],
		list_el: ['li']
	};


	/*
		Parsing elements class to get variables
	*/
	jQuery('.lte-sr').each(function() {

		var el = jQuery(this),
			srClass = el.attr('class');

		var srId = srClass.match(/lte-sr-id-(\S+)/),
			srEffect = srClass.match(/lte-sr-effect-(\S+)/),
			srEl = srClass.match(/lte-sr-el-(\S+)/),
			srDelay = srClass.match(/lte-sr-delay-(\d+)/),
			srDuration = srClass.match(/lte-sr-duration-(\d+)/),
			srSeq = srClass.match(/lte-sr-sequences-(\d+)/); 

		var cfg = srAnimations[srEffect[1]];

		var srConfig = {

			delay : parseInt(srDelay[1]),
			duration : parseInt(srDuration[1]),
			distance : '200px',
			easing   : 'ease-in-out',
			afterReveal: function (domEl) { jQuery(domEl).css('transition', 'all .3s ease'); }
		}			

		cfg = jQuery.extend({}, cfg, srConfig);

		var initedEls = [];
		jQuery.each(srElCfg[srEl[1]], function(i, e) {

			initedEls.push('.lte-sr-id-' + srId[1] + ' ' + e);
		});

		sr.reveal(initedEls.join(','), cfg, parseInt(srSeq[1]));
	});
}



/* Masonry initialization */
function initMasonry() {

	jQuery('.masonry').masonry({
	  itemSelector: '.item',
	  columnWidth:  '.item'
	});		

	jQuery('.gallery-inner, .gallery-page').masonry({
	  itemSelector: '.mdiv',
	  columnWidth:  '.mdiv'
	});			
}

/* Scroll animation used for homepages */
function checkScrollAnimation() {

	var scrollBlock = jQuery('.ltx-check-scroll:not(.done)');
    if (scrollBlock.length) {

    	jQuery.each(scrollBlock, function(i, el) {

		    var scrollTop = scrollBlock.offset().top - window.innerHeight;
		    if ( jQuery(window).scrollTop() >= scrollTop ) {

		    	scrollBlock.addClass('done');
		    }  
    	});
	}

	var scroll = jQuery(window).scrollTop();
}


setTimeout(function() { if ( typeof Pace !== 'undefined' ) { Pace.stop(); }  }, 3000);	


/* jPlayer tracks init */
function initTracks() {

	var tracks = jQuery('.lte-tracks-player');

	if ( tracks.length ) {

		jQuery(tracks).each(function(i, el) {

			var playerWrapper = jQuery(el),
				player = jQuery(el).find('.jp-jplayer'),
				tracks = jQuery(el).data('items');

			var Playlist = new jPlayerPlaylist({
			  jPlayer: "#" + player.attr('id'),
			  cssSelectorAncestor: "#" + playerWrapper.attr('id')
			}, [
   
			], {
			  playlistOptions: {
			    enableRemoveControls: true
			  },
			  swfPath: "/js",
			  supplied: "mp3",
			  smoothPlayBar: true,
			  keyEnabled: false,
			  audioFullScreen: false
			});

			jQuery(tracks).each(function(t, track) {

				Playlist.add({
			      title: track.title,
			      artist: track.artist,
			      poster: track.poster,
			      mp3: track.file,
			    });
			});
		});
	}
}
