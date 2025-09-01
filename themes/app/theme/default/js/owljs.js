jQuery(document).ready(function(){
        jQuery('.owlTwo').owlCarousel({
        loop:true,
        margin:10,
        autoplay: true,
        responsiveClass:true,
        responsive:{
            0:{
                items:1,
                nav:true
            },
            600:{
                items:3,
                nav:false
            },
            1000:{
                items:3.5,
                nav:false
            }
        }
    });
        
    jQuery('.owlTestimonial').owlCarousel({
        loop:true,
        margin:10,
        autoplay: true,
        responsiveClass:true,
        responsive:{
            0:{
                items:1,
                nav:true
            },
            600:{
                items:3,
                nav:false
            },
            1000:{
                items:3,
                nav:false,
                loop:false
            }
        }
    });
  jQuery(".owlOne").owlCarousel({
    loop:true,
    margin:0,
    responsiveClass:true,
    nav : true,
    navText : [],
    autoplay: true,  
    responsive:{
        0:{
            items:1,
            nav:true
        },
        600:{
            items:1,
            nav:true
        },
        1000:{
            items:1,
        }
    }
});
   jQuery(".owlcareer").owlCarousel({
    loop:true,
    margin:0,
    responsiveClass:true,
    nav : true,
    navText : [],
    autoplay: true,  
    responsive:{
        0:{
            items:1,
            nav:true
        },
        600:{
            items:1,
            nav:false
        },
        1000:{
            items:4,
        }
    }
});
   jQuery(".casecaro").owlCarousel({
    loop:true,
    margin:0,
    responsiveClass:true,
    nav : true,
    navText : [],
    autoplay: true,  
    responsive:{
        0:{
            items:1,
            nav:true
        },
        600:{
            items:1,
            nav:false
        },
        1000:{
            items:1.5,
        }
    }
});
   jQuery('.owlOtherJobs').owlCarousel({
        loop:true,
        margin:10,
        responsiveClass:true,
        responsive:{
            0:{
                items:1,
                nav:true
            },
            600:{
                items:1,
                nav:true
            },
            1000:{
                items:2,
                nav:true,
                loop:true
            }
        }
    });
      jQuery('.owlThree').owlCarousel({
        loop:true,
        responsiveClass:true,
        nav: true,
        responsive:{
            0:{
                items:1,
                nav:false
            },
            600:{
                items:3,
                nav:true
            },
            1000:{
                items:4,
                loop:false
            }
        }
    });
      jQuery('.myOwl').owlCarousel({
        loop:true,
        margin:10,
        responsiveClass:true,
        nav: true,
        responsive:{
            0:{
                items:1,
                nav:false
            },
            600:{
                items:3,
                nav:true
            },
            1000:{
                items:3,
                loop:true
            }
        }
    });
});


 