



// top menu


(function($) { "use strict";

	$(function() {
		var header = $(".start-style");
		$(window).scroll(function() {    
			var scroll = $(window).scrollTop();
		
			if (scroll >= 10) {
				header.removeClass('start-style').addClass("scroll-on");
			} else {
				header.removeClass("scroll-on").addClass('start-style');
			}
		});
	});		
		
	//Animation
	
	$(document).ready(function() {
		$('body.hero-anime').removeClass('hero-anime');
	});

	//Menu On Hover

	
		
	$('body').on('mouseenter mouseleave','.nav-item',function(e){
			if ($(window).width() > 991) {
				var _d=$(e.target).closest('.nav-item');_d.addClass('show');
				setTimeout(function(){
				_d[_d.is(':hover')?'addClass':'removeClass']('show');
				},1);
			}
	});	
	
	//Switch light/dark
	
  })(jQuery);

  jQuery(function() { 
    // Card's slider
    var carousel = jQuery('.slider-for');

    carousel.slick({
      slidesToShow: 1,
      slidesToScroll: 1,
      arrows: false,
      fade: true,
      adaptiveHeight: true,
      asNavFor: '.slider-nav'
    })

    jQuery('.slider-nav').slick({
      slidesToShow: 4,
      slidesToScroll: 1,
      asNavFor: '.slider-for',
      dots: false,
      arrows: false,
      centerMode: false,
      focusOnSelect: true,
      variableWidth: true,
      focusOnSelect: true
    });
  });

  jQuery(function(){

      jQuery('.shop-products-content .product-box .thumbnail').viewbox({
         navButtons: false
      });

      jQuery('section.related-products .product-box .thumbnail').viewbox({
         navButtons: false
      });

      jQuery('section.detailSec .slider-for .slick-slide .thumbnail').viewbox({
      	navButtons: true
      });

   });

  

// Select all links with hashes
$('nav a[href*="#"]')
  // Remove links that don't actually link to anything
  .not('[href="#"]')
  .not('[href="#0"]')
  .click(function(event) {
    // On-page links
    if (
      location.pathname.replace(/^\//, '') == this.pathname.replace(/^\//, '') 
      && 
      location.hostname == this.hostname
    ) {
      // Figure out element to scroll to
      var target = $(this.hash);
      target = target.length ? target : $('[name=' + this.hash.slice(1) + ']');
      // Does a scroll target exist?
      if (target.length) {
        // Only prevent default if animation is actually gonna happen
        event.preventDefault();
        $('html, body').animate({
          scrollTop: target.offset().top
        }, 1000, function() {
          // Callback after animation
          // Must change focus!
          var $target = $(target);
          $target.focus();
          if ($target.is(":focus")) { // Checking if the target was focused
            return false;
          } else {
            $target.attr('tabindex','-1'); // Adding tabindex for elements not focusable
            $target.focus(); // Set focus again
          };
        });
      }
    }
  });

  $("#menu-toggle").click(function(e) {
    e.preventDefault();
    $("#wrapper").toggleClass("toggled");
  });

jQuery(document).ready(function() {
  setTimeout(function() {
    jQuery("section#checkout-page .form-group input.form-control").after('<div class="line"></div>'); 
  },1000);
jQuery('.viewbox-container').not(':last').remove();
});

jQuery(document).ready(function() {
jQuery("a.thumbnail").click(function() {
        jQuery('.viewbox-container').not(':last').remove();
    }) 
});
$(document).ready(function(){
    $("[data-parent='#accordion']").on("click", function(){
        var trigger = $(this);
        $(".panel-collapse.collapse.show").each(function(){
            if( trigger.attr("href") != ("#"+$(this).attr("id")) ){
            $(this).removeClass("show");
            } // condition returns false on iteration on div to be opened
        });   
    });
});
$(document).ready(function(){
$('.carousel-inner').each(function() {

if ($(this).children('div').length === 1) $(this).siblings('.carousel-indicators, .carousel-control-prev, .carousel-control-next').hide();

})

});
