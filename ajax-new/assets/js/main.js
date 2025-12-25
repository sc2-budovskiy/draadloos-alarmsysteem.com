jQuery( document ).ready( function( $ ) {
	$( ".main-menu .menu-wrapper > li.menu-item-has-children > a" ).on( "click" , function(e) {
		e.preventDefault();
	});

	new Swiper("#section_header .swiper", {
		effect: "fade",
		fadeEffect: { crossFade: true },
		loop: true,
		autoplay: {
			delay: 10000,
		},
		speed: 900,
		navigation: {
			nextEl: ".swiper-button-next",
			prevEl: ".swiper-button-prev",
		},
		keyboard: {
			enabled: true,
			onlyInViewport: true,
		},
	});

	var ico2 =	new Swiper("#section_app .swiper", {
					slidesPerView: 4,
					slidesPerGroup: 1,
					spaceBetween: 20,
					speed: 1000,
					navigation: {
						nextEl: ".swiper-button-next",
						prevEl: ".swiper-button-prev",
					},
					keyboard: {
						enabled: true,
						onlyInViewport: true,
					},
					breakpoints: {
						100: {
							slidesPerView: 1,
							spaceBetween: 10,
						},
						576: {
							slidesPerView: 1,
							spaceBetween: 10,
						},
						768: {
							slidesPerView: 2,
							spaceBetween: 15,
						},
						992: {
							slidesPerView: 3,
							spaceBetween: 20,
						},
						1200: {
							slidesPerView: 3,
							spaceBetween: 20,
						}
					}
				});

	ico2.
		on( "touchStart" , function() {
			$( "#section_otra_cosa .swiper-wrapper" ).addClass( "apretado" );
		}).
		on( "touchEnd" , function() {
			$( "#section_otra_cosa .swiper-wrapper" ).removeClass( "apretado" );
		});

	var togg =	new Swiper("#section_toggle .swiper", {
		effect: "fade",
		fadeEffect: { crossFade: true },
		speed: 800,
		allowTouchMove: false,
	});

	var adv =	new Swiper("#section_advantages .swiper", {
		speed: 800,
		spaceBetween: 30,
		loop: true,
		autoplay: {
			delay: 1500,
		},
		navigation: {
		prevEl: "#section_advantages .prev",
		nextEl: "#section_advantages .next",
		},
		breakpoints: {
			100: {
				direction: "horizontal",
				slidesPerView: 1,
			},
			533: {
				direction: "horizontal",
				slidesPerView: 2,
				spaceBetween: 15,
			},
			766: {
				direction: "horizontal",
				slidesPerView: 2,
				spaceBetween: 15,
			},
			991: {
				direction: "vertical",
				slidesPerView: "auto",
			},
			1199: {
				direction: "vertical",
				slidesPerView: "auto",
			},
		}
	});

	if( $( "#toggle_switch" ).is( ":checked" ) ) {
		$( "#toggle_switch_wrapper .black" ).css( "display" , "block" );
	} else {
		$( "#toggle_switch_wrapper .white" ).css( "display" , "block" );
	}

	$( "#toggle_switch" ).on( "click" , function() {
			if( $( this ).is( ":checked" ) ) {
				togg.slideTo(0);
				$( this ).siblings( ".white" ).hide( 50 );
				$( this ).siblings( ".black" ).show( 50 );
			} else {
				togg.slideTo(1);
				$( this ).siblings( ".black" ).hide( 50 );
				$( this ).siblings( ".white" ).show( 50 );
			}
		});

	new Swiper("#section_slider_one .swiper", {
		effect: "fade",
		fadeEffect: { crossFade: true },
		loop: true,
		autoplay: {
			delay: 4000,
		},
		speed: 900,
		navigation: {
			nextEl: ".swiper-button-next",
			prevEl: ".swiper-button-prev",
		},
		keyboard: {
			enabled: true,
			onlyInViewport: true,
		},
	});

	$( "#section_design .animarker" ).scrollClass({
		delay: 100, 
		threshold: 50, 
		offsetTop: 80, 
		callback: function () { 
			$( this ).parent().addClass( "evento" );
		}
	});

	$( "#section_app .animarker" ).scrollClass({
		delay: 100, 
		threshold: 50, 
		offsetTop: 80, 
		callback: function () { 
			$( this ).parent().addClass( "op-1" );
		}
	});

	$( "#section_shop .color-toggle" ).on( "click" , function( e ) {
		e.stopPropagation();
		$( this ).siblings(".img-wrapper").find( ".img" ).toggleClass( "op-none" );
		$( this ).children().toggleClass( "op-none" );
		$( this ).parent().toggleClass( "alt" );
	});

	$( ".main-menu .menu-wrapper > li" ).on( "click" , function( e ) {
		e.stopPropagation();
		$( this ).siblings( "li" ).removeClass( "clicked" );
		$( this ).toggleClass( "clicked" );
	});

	$( ".top-bar .hamburger-button" ).on( "click" , function() {
		$( this ).toggleClass( "clicked" );
		$( ".main-menu" ).toggleClass( "show" );
	});

	$(".subscribe-btn").click(function(){
		var parent = $(this).closest(".subscription");
		parent.find(".mailpoet_text").val(parent.find(".subscribe-email").val());
		parent.find(".mailpoet_submit").click();
		parent.find(".subscribe-email").val("");
	});

});