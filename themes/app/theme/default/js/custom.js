function getURLVar(key) {
    var value = [];

    var query = String(document.location).split('?');

    if (query[1]) {
        var part = query[1].split('&');

        for (i = 0; i < part.length; i++) {
            var data = part[i].split('=');

            if (data[0] && data[1]) {
                value[data[0]] = data[1];
            }
        }

        if (value[key]) {
            return value[key];
        } else {
            return '';
        }
    }
}

$(document).ready(function () {

    var query = String(document.location);

    if (query.indexOf('filter') != -1) {
        $('html, body').animate({
            scrollTop: $("#column-left").offset().top
        }, 2000);
    }
    // Highlight any found errors
    $('.text-danger').each(function () {
        var element = $(this).parent().parent();

        if (element.hasClass('form-group')) {
            element.addClass('has-error');
        }
    });

    // Currency
    $('#form-currency .currency-select').on('click', function (e) {
        e.preventDefault();

        $('#form-currency input[name=\'code\']').val($(this).attr('name'));

        $('#form-currency').submit();
    });

    // Language
    $('#form-language .language-select').on('click', function (e) {
        e.preventDefault();

        $('#form-language input[name=\'code\']').val($(this).attr('name'));

        $('#form-language').submit();
    });

    /* Search */
    $('.searchForm button.header-search-button').on('click', function () {
        var url = $('base').attr('href') + 'index.php?route=product/search';

        var value = $(this).parents('.searchForm').find('input[name=\'search\']').val();
        var category = $('.searchForm .dropdown-select').attr('data-id');
        if (value) {
            url += '&search=' + encodeURIComponent(value);
        }
        if (category) {
            url += '&category_id=' + category + '&sub_category=1';
        }

        location = url;
    });

    $('.searchForm input[name=\'search\']').on('keydown', function (e) {
        if (e.keyCode == 13) {
            $(this).parent().find('button').trigger('click');
        }
    });

    // Menu
    $('#menu .dropdown-menu').each(function () {
        var menu = $('#menu').offset();
        var dropdown = $(this).parent().offset();

        var i = (dropdown.left + $(this).outerWidth()) - (menu.left + $('#menu').outerWidth());

        if (i > 0) {
            $(this).css('margin-left', '-' + (i + 10) + 'px');
        }
    });

    // Product List
    $('#list-view').click(function () {
        $('#content .product-grid > .clearfix').remove();

        $('#content .row > .product-grid').attr('class', 'product-layout product-list col-xs-12');
        $('#grid-view').removeClass('active');
        $('#list-view').addClass('active');

        localStorage.setItem('display', 'list');
    });

    // Product Grid
    $('#grid-view').click(function () {
        // What a shame bootstrap does not take into account dynamically loaded columns
        var cols = $('#column-right, #column-left').length;

        if (cols == 2) {
            $('#content .product-list').attr('class', 'product-layout product-grid col-lg-6 col-md-6 col-sm-12 col-xs-12');
        } else if (cols == 1) {
            $('#content .product-list').attr('class', 'product-layout product-grid col-lg-4 col-md-4 col-sm-6 col-xs-12');
        } else {
            $('#content .product-list').attr('class', 'product-layout product-grid col-lg-3 col-md-3 col-sm-6 col-xs-12');
        }

        $('#list-view').removeClass('active');
        $('#grid-view').addClass('active');

        localStorage.setItem('display', 'grid');
    });

    if (localStorage.getItem('display') == 'list') {
        $('#list-view').trigger('click');
        $('#list-view').addClass('active');
    } else {
        $('#grid-view').trigger('click');
        $('#grid-view').addClass('active');
    }

    // Checkout
    $(document).on('keydown', '#collapse-checkout-option input[name=\'email\'], #collapse-checkout-option input[name=\'password\']', function (e) {
        if (e.keyCode == 13) {
            $('#collapse-checkout-option #button-login').trigger('click');
        }
    });

    // tooltips on hover
    $('[data-toggle=\'tooltip\']').tooltip({container: 'body'});

    // Makes tooltips work on ajax generated content
    // $(document).ajaxStop(function() {
    // 	$('[data-toggle=\'tooltip\']').tooltip({container: 'body'});
    // });
});

// Cart add remove functions
var cart = {
    'addAccount': function (product_id, quantity) {
        $.ajax({
            url: 'index.php?route=checkout/cart/aadd',
            type: 'post',
            data: 'product_id=' + product_id + '&quantity=' + (typeof (quantity) != 'undefined' ? quantity : 1),
            dataType: 'json',
            beforeSend: function () {
                $('#cart > button').button('loading');
            },
            complete: function () {
                $('#cart > button').button('reset');
            },
            success: function (json) {
                $('.alert-dismissible, .text-danger').remove();

                if (json['redirect']) {
                    location = json['redirect'];
                }

                if (json['success']) {
                    //$('#alert-message').html('<div class="alert alert-success alert-dismissible"><i class="fa fa-check-circle"></i> ' + json['success'] + ' <button type="button" class="close" data-dismiss="alert">&times;</button></div>');

                    // Need to set timeout otherwise it wont update the total
                    setTimeout(function () {
                        $('#header-cart .cart-total-container').html('<span id="cart-total" class="cart-total-mobile">' + json['total'] + '</span>');
                    }, 100);
                    location = 'index.php?route=account/account';
                    //$('html, body').animate({ scrollTop: 0 }, 'slow');

                    //$('#cart > ul').load('index.php?route=common/cart/info ul li');
                }
            },
            error: function (xhr, ajaxOptions, thrownError) {
                alert(thrownError + "\r\n" + xhr.statusText + "\r\n" + xhr.responseText);
            }
        });
    },

    'add': function (product_id, quantity) {
        var formdata = '';
        if ($("form#options-form").length) {
            formdata = $("form#options-form").serialize();
        }
        $.ajax({
            url: 'index.php?route=checkout/cart/add',
            type: 'post',
            data: formdata + '&product_id=' + product_id + '&quantity=' + (typeof (quantity) != 'undefined' ? quantity : 1),
            dataType: 'json',
            beforeSend: function () {
                $('#cart > button').button('loading');
            },
            complete: function () {
                $('#cart > button').button('reset');
            },
            success: function (json) {
                $('.alert-dismissible, .text-danger').remove();

                if (json['redirect']) {
                    location = json['redirect'];
                }

                if (json['success']) {
                    $('#alert-message').html(`<div class="alert alert-success alert-dismissible"><i class="fa fa-check-circle"></i> ` + json['success'] + ` <button type="button" class="close" data-dismiss="modal" aria-label="Close">&times;</button></div>`);
                    $("#message-modal").modal('show');
                    // Need to set timeout otherwise it wont update the total
                    setTimeout(function () {
                        $('#cart-total').text(json['total']);
                    }, 100);
                    setTimeout(function () {
                        $("#message-modal").modal('hide');
                    }, 5000);

//                    $('html, body').animate({scrollTop: 0}, 'slow');

//                    $('#cart > ul').load('index.php?route=common/cart/info ul li');
                }
            },
            error: function (xhr, ajaxOptions, thrownError) {
                alert(thrownError + "\r\n" + xhr.statusText + "\r\n" + xhr.responseText);
            }
        });
    },
    'update': function (key, quantity) {
        $.ajax({
            url: 'index.php?route=checkout/cart/edit',
            type: 'post',
            data: 'key=' + key + '&quantity=' + (typeof (quantity) != 'undefined' ? quantity : 1),
            dataType: 'json',
            beforeSend: function () {
                //	$('#cart > button').button('loading');
            },
            complete: function () {
                //$('#cart > button').button('reset');
            },
            success: function (json) {
                // Need to set timeout otherwise it wont update the total
                setTimeout(function () {
                    $('#cart .cart-total-container').html('<span id="cart-total"> ' + json['total'] + '</span>');
                }, 100);

                if (getURLVar('route') == 'checkout/cart' || getURLVar('route') == 'checkout/checkout') {
                    location = 'index.php?route=checkout/cart';
                } else {
                    $('#cart > ul').load('index.php?route=common/cart/info ul li');
                }
            },
            error: function (xhr, ajaxOptions, thrownError) {
                alert(thrownError + "\r\n" + xhr.statusText + "\r\n" + xhr.responseText);
            }
        });
    },
    'remove': function (key) {
        $.ajax({
            url: 'index.php?route=checkout/cart/remove',
            type: 'post',
            data: 'key=' + key,
            dataType: 'json',
            beforeSend: function () {
                $('#cart > button').button('loading');
            },
            complete: function () {
                $('#cart > button').button('reset');
            },
            success: function (json) {
                // Need to set timeout otherwise it wont update the total
                setTimeout(function () {
                    $('#cart .cart-total-container').html('<span id="cart-total"> ' + json['total'] + '</span>');
                }, 100);

                if (getURLVar('route') == 'checkout/cart' || getURLVar('route') == 'checkout/checkout') {
                    location = 'index.php?route=checkout/cart';
                } else {
                    location = 'index.php?route=checkout/cart';
                    //$('#cart > ul').load('index.php?route=common/cart/info ul li');
                }
            },
            error: function (xhr, ajaxOptions, thrownError) {
                alert(thrownError + "\r\n" + xhr.statusText + "\r\n" + xhr.responseText);
            }
        });
    },
    'removeAccount': function (key) {
        $.ajax({
            url: 'index.php?route=checkout/cart/remove',
            type: 'post',
            data: 'key=' + key,
            dataType: 'json',
            beforeSend: function () {
                $('#cart > button').button('loading');
            },
            complete: function () {
                $('#cart > button').button('reset');
            },
            success: function (json) {
                // Need to set timeout otherwise it wont update the total
                setTimeout(function () {
                    $('#cart .cart-total-container').html('<span id="cart-total"> ' + json['total'] + '</span>');
                }, 100);
                location = 'index.php?route=account/account';
            },
            error: function (xhr, ajaxOptions, thrownError) {
                alert(thrownError + "\r\n" + xhr.statusText + "\r\n" + xhr.responseText);
            }
        });
    }
}

var voucher = {
    'add': function () {

    },
    'remove': function (key) {
        $.ajax({
            url: 'index.php?route=checkout/cart/remove',
            type: 'post',
            data: 'key=' + key,
            dataType: 'json',
            beforeSend: function () {
                //$('#cart > button').button('loading');
            },
            complete: function () {
                //$('#cart > button').button('reset');
            },
            success: function (json) {
                // Need to set timeout otherwise it wont update the total
                setTimeout(function () {
                    $('#cart .cart-total-container').html('<span id="cart-total"> ' + json['total'] + '</span>');
                }, 100);

                if (getURLVar('route') == 'checkout/cart' || getURLVar('route') == 'checkout/checkout') {
                    location = 'index.php?route=checkout/cart';
                } else {
                    $('#cart > ul').load('index.php?route=common/cart/info ul li');
                }
            },
            error: function (xhr, ajaxOptions, thrownError) {
                alert(thrownError + "\r\n" + xhr.statusText + "\r\n" + xhr.responseText);
            }
        });
    }
}

var wishlist = {
    'add': function (product_id) {
        $.ajax({
            url: 'index.php?route=account/wishlist/add',
            type: 'post',
            data: 'product_id=' + product_id,
            dataType: 'json',
            success: function (json) {
                $('.alert-dismissible').remove();

                if (json['redirect']) {
                    location = json['redirect'];
                }

                if (json['success']) {
                    //$('#content').parent().before('<div class="alert alert-success alert-dismissible"><i class="fa fa-check-circle"></i> ' + json['success'] + ' <button type="button" class="close" data-dismiss="alert">&times;</button></div>');
                    $('#alert-message').html(`<div class="alert alert-success alert-dismissible"><i class="fa fa-check-circle"></i> ` + json['success'] + ` <button type="button" class="close" data-dismiss="modal" aria-label="Close" >&times;</button></div>`);
                    $("#message-modal").modal('show');
                    setTimeout(function () {
                        $("#message-modal").modal('hide');
                    }, 5000);
                }

                $('#wishlist-total span').html(json['total']);
                $('#wishlist-total').attr('title', json['total']);

//                $('html, body').animate({scrollTop: 0}, 'slow');
            },
            error: function (xhr, ajaxOptions, thrownError) {
                alert(thrownError + "\r\n" + xhr.statusText + "\r\n" + xhr.responseText);
            }
        });
    },
    'remove': function () {

    }
}

var compare = {
    'add': function (product_id) {
        $.ajax({
            url: 'index.php?route=product/compare/add',
            type: 'post',
            data: 'product_id=' + product_id,
            dataType: 'json',
            success: function (json) {
                $('.alert-dismissible').remove();

                if (json['success']) {
                    $('#alert-message').html('<div class="alert alert-success alert-dismissible"><i class="fa fa-check-circle"></i> ' + json['success'] + ' <button type="button" class="close" data-dismiss="alert">&times;</button></div>');

                    $('#compare-total').html(json['total']);

                    $('html, body').animate({scrollTop: 0}, 'slow');
                }
            },
            error: function (xhr, ajaxOptions, thrownError) {
                alert(thrownError + "\r\n" + xhr.statusText + "\r\n" + xhr.responseText);
            }
        });
    },
    'remove': function () {

    }
}

/* Agree to Terms */
$(document).delegate('.agree', 'click', function (e) {
    e.preventDefault();

    $('#modal-agree').remove();

    var element = this;

    $.ajax({
        url: $(element).attr('href'),
        type: 'get',
        dataType: 'html',
        success: function (data) {
            html = '<div id="modal-agree" class="modal">';
            html += '  <div class="modal-dialog">';
            html += '    <div class="modal-content">';
            html += '      <div class="modal-header">';
            html += '        <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>';
            html += '        <h4 class="modal-title">' + $(element).text() + '</h4>';
            html += '      </div>';
            html += '      <div class="modal-body">' + data + '</div>';
            html += '    </div>';
            html += '  </div>';
            html += '</div>';

            $('body').append(html);

            $('#modal-agree').modal('show');
        }
    });
});

//// Autocomplete */
//(function ($) {
//    $.fn.autocomplete = function (option) {
//        return this.each(function () {
//            this.timer = null;
//            this.items = new Array();
//
//            $.extend(this, option);
//
//            $(this).attr('autocomplete', 'off');
//
//            // Focus
//            $(this).on('focus', function () {
//                this.request();
//            });
//
//            // Blur
//            $(this).on('blur', function () {
//                setTimeout(function (object) {
//                    object.hide();
//                }, 200, this);
//            });
//
//            // Keydown
//            $(this).on('keydown', function (event) {
//                switch (event.keyCode) {
//                    case 27: // escape
//                        this.hide();
//                        break;
//                    default:
//                        this.request();
//                        break;
//                }
//            });
//
//            // Click
//            this.click = function (event) {
//                event.preventDefault();
//
//                value = $(event.target).parent().attr('data-value');
//
//                if (value && this.items[value]) {
//                    this.select(this.items[value]);
//                }
//            }
//
//            // Show
//            this.show = function () {
//                var pos = $(this).position();
//
//                $(this).siblings('ul.dropdown-menu').css({
//                    top: pos.top + $(this).outerHeight(),
//                    left: pos.left
//                });
//
//                $(this).siblings('ul.dropdown-menu').show();
//            }
//
//            // Hide
//            this.hide = function () {
//                $(this).siblings('ul.dropdown-menu').hide();
//            }
//
//            // Request
//            this.request = function () {
//                clearTimeout(this.timer);
//
//                this.timer = setTimeout(function (object) {
//                    object.source($(object).val(), $.proxy(object.response, object));
//                }, 200, this);
//            }
//
//            // Response
//            this.response = function (json) {
//                html = '';
//
//                if (json.length) {
//                    for (i = 0; i < json.length; i++) {
//                        this.items[json[i]['value']] = json[i];
//                    }
//
//                    for (i = 0; i < json.length; i++) {
//                        if (!json[i]['category']) {
//                            html += '<li data-value="' + json[i]['value'] + '"><a href="#">' + json[i]['label'] + '</a></li>';
//                        }
//                    }
//
//                    // Get all the ones with a categories
//                    var category = new Array();
//
//                    for (i = 0; i < json.length; i++) {
//                        if (json[i]['category']) {
//                            if (!category[json[i]['category']]) {
//                                category[json[i]['category']] = new Array();
//                                category[json[i]['category']]['name'] = json[i]['category'];
//                                category[json[i]['category']]['item'] = new Array();
//                            }
//
//                            category[json[i]['category']]['item'].push(json[i]);
//                        }
//                    }
//
//                    for (i in category) {
//                        html += '<li class="dropdown-header">' + category[i]['name'] + '</li>';
//
//                        for (j = 0; j < category[i]['item'].length; j++) {
//                            html += '<li data-value="' + category[i]['item'][j]['value'] + '"><a href="#">&nbsp;&nbsp;&nbsp;' + category[i]['item'][j]['label'] + '</a></li>';
//                        }
//                    }
//                }
//
//                if (html) {
//                    this.show();
//                } else {
//                    this.hide();
//                }
//
//                $(this).siblings('ul.dropdown-menu').html(html);
//            }
//
//            $(this).after('<ul class="dropdown-menu"></ul>');
//            $(this).siblings('ul.dropdown-menu').delegate('a', 'click', $.proxy(this.click, this));
//
//        });
//    }
//})(window.jQuery);
//

jQuery(document).ready(function () {

    // jQuery('.owlThree').owlCarousel({
    // loop:false,
    // margin:10,
    // nav:true,
    // mouseDrag:false, 
    // responsive:{
    // 	0:{
    // 			items:1,
    // 			nav:true,
    // 			loop:false
    // 	},
    // 	600:{
    // 			items:3,
    // 			nav:false, 
    // 			loop:false
    // 	},
    // 	1000:{
    // 			items:4,
    // 			nav:true,
    // 			loop:false
    // 		}
    // 	}
    // });

    $('.owlOtherJobs').owlCarousel({
        center: true,
        items: 1,
        loop: false,
        loop: true
    });

});

$(function () {
    // Card's slider
    var $carousel = $('.slider-for');

    $carousel
            .slick({
                slidesToShow: 1,
                slidesToScroll: 1,
                arrows: true,
                fade: true,
                adaptiveHeight: true,
                asNavFor: '.slider-nav'
            })

    $('.slider-nav').slick({
        slidesToShow: 4,
        slidesToScroll: 1,
        asNavFor: '.slider-for',
        dots: false,
        arrows: true,
        centerMode: false,
        focusOnSelect: true,
        variableWidth: true,
        responsive: [

            {
                breakpoint: 480,
                settings: {
                    slidesToShow: 2,
                    slidesToScroll: 1
                }
            }
        ]
    });

});

jQuery(document).ready(function () {
    // 	if($(window).width() <= 800) {

    // 	// jQuery("li.nav-item.dropdown:first-child a.nav-link.dropdown-toggle").attr("data-toggle","dropdown")
    // }
    jQuery("button.navbar-toggler").click(function () {
        jQuery("#mobile-search-div").hide();
    });
    jQuery("span.top.mobile-search-btn").click(function () {
        jQuery(".navbar-collapse.menuDiv.collapse").removeClass("show");
    });
    if (jQuery(window).width() <= 800) {
        jQuery("li.nav-item.dropdown a.nav-link.dropdown-toggle").removeAttr("href");
        jQuery(".secondlevel ul li .submenulink").css("display", "none");
        jQuery("li.nav-item.dropdown.about-drop .dropdown-menu").css("display", "none");
        jQuery("li.nav-item.dropdown.product-drop .secondlevel").css("display", "none");

        jQuery("li.nav-item.dropdown.product-drop a.nav-link.dropdown-toggle").click(function () {
            jQuery(this).next(".secondlevel").slideToggle();
        });

        jQuery("li.nav-item.dropdown.about-drop a.nav-link.dropdown-toggle").click(function () {
            jQuery(this).next(".dropdown-menu").slideToggle();
        });

        jQuery("li.nav-item.dropdown.product-drop .secondlevel ul li a").click(function () {
            jQuery(".secondlevel ul li .submenulink").slideToggle();
        });
    } else {
        $("#home-categories a.home-categories").on('click', function () {
            console.log("yess");
            $("#categories-menu .secondlevel").show();
            $("#categories-menu .secondlevel li").hide();
            $("#categories-menu .secondlevel li#parent-cat" + $(this).data('category')).show();
            $('html, body').animate({
                scrollTop: $("#categories-menu").offset().top - 60
            }, 1000);
        });
        $(document).mouseup(function (e) {
            var container = $("#categories-menu .secondlevel");

            if (!container.is(e.target) && container.has(e.target).length === 0) {
                container.hide();
                $("#categories-menu .secondlevel li").css("display", "");
                $("#categories-menu .secondlevel").css("display", "");
            }
        });
    }

});



//$(function () {
//    $("#search_products_desktop").autocomplete({
//        highlight: true,
//        minLength: 1,
//        source: function (request, response) {
//            var cat_id = $("#search-desktop .dropdown-select").attr('data-id');
//            if (typeof cat_id === "undefined") {
//                cat_id = '';
//            }
//            $.ajax({
//                url: 'index.php?route=common/search/products&category_id=' + cat_id + '&search=' + request.term,
//                type: 'get',
//                dataType: 'json',
//                success: function (data) {
//                    response(data);
//                }
//            });
//        }, select: function (event, ui) {
//            event.preventDefault();
//            if ($.trim(ui.item.product_id) != 'none')
//            {
//                $(this).val(ui.item.name);
//            } else
//            {
//                $(this).val("");
//            }
//        }, focus: function (event, ui) {
//            event.preventDefault();
//            if ($.trim(ui.item.product_id) != 'none')
//            {
//                $(this).val(ui.item.name);
//            } else
//            {
//                $(this).val("");
//            }
//        },
//    }).autocomplete("instance")._renderItem = function (ul, item) {
//
//        var a = $("<div>" + item.name + "</div>");
//        var term = this.term.split(' ').join('|');
//        var re = new RegExp("(" + term + ")", "gi");
//        var t = item.name.replace(re, "<strong class='highlight'>$1</strong>");
//        return $("<li class='auto_search_product' onclick='goto(`" + item.href + "`)'></li>")
//                .data("item.autocomplete", item.name)
//                .append("<a> <img src='" + item.image + "'/> <span> " + t + "</span></a>")
//                .prependTo(ul);
//
//    };
//
//    ///Search For Mobile
//    $("#mobile-search-div .search_products_input").autocomplete({
//        highlight: true,
//        minLength: 1,
//        source: function (request, response) {
//            var cat_id = $("#mobile-search-div .dropdown-select").attr('data-id');
//            if (typeof cat_id === "undefined") {
//                cat_id = '';
//            }
//
//            $.ajax({
//                url: 'index.php?route=common/search/products&category_id=' + cat_id + '&search=' + request.term,
//                type: 'get',
//                dataType: 'json',
//                success: function (data) {
//                    console.log(data);
//                    response(data);
//                }
//            });
//        }, select: function (event, ui) {
//            event.preventDefault();
//            if ($.trim(ui.item.product_id) != 'none')
//            {
//                $(this).val(ui.item.name);
//            } else
//            {
//                $(this).val("");
//            }
//        }, focus: function (event, ui) {
//            event.preventDefault();
//            if ($.trim(ui.item.product_id) != 'none')
//            {
//                $(this).val(ui.item.name);
//            } else
//            {
//                $(this).val("");
//            }
//        }
//    }).autocomplete("instance")._renderItem = function (ul, item) {
//
//        var a = $("<div>" + item.name + "</div>");
//        var term = this.term.split(' ').join('|');
//        var re = new RegExp("(" + term + ")", "gi");
//        var t = item.name.replace(re, "<strong class='highlight'>$1</strong>");
//        return $("<li class='auto_search_product' onclick='goto(`" + item.href + "`)'></li>")
//                .data("item.autocomplete", item.name)
//                .append("<a> <img src='" + item.image + "'/> <span> " + t + "</span></a>")
//                .prependTo(ul);
//
//    };
//
//
//});
function goto(location) {
    if (location) {
        window.location.replace(location);
    }
}


function setNavigation() {
    var curr_page = $("#curr_page").val();

    $("#navbarSupportedContent ul a").each(function () {
        var href = $(this).attr('href');
        if (curr_page === href) {
            $(this).closest('li').addClass('active');
        }
    });
}
setNavigation();

// Home Page Testimonials
$(document).ready(function () {
    $('.owl-carousel').owlCarousel({
        loop: true,
        margin: 10,
        autoplay: true,
        responsiveClass: true,
        responsive: {
            0: {
                items: 1,
                nav: true
            },
            600: {
                items: 1,
                nav: false
            },
            1000: {
                items: 2.5,
                nav: true,
                loop: true,
                margin: 20
            }
        }
    })
});
function contactus() {

    $.ajax({
        url: 'index.php?route=information/contact',
        data: $("form#contact-form").serialize(),
        type: 'post',
        dataType: 'json',
        async: false,
        beforeSend: function () {
            $(".contact-errors").remove();
        },
        complete: function () {

        },
        success: function (data) {
            if (data.error) {
                $.each(data.error, function (key, err) {
                    $("#" + key).after('<p class="text-left text-danger contact-errors">' + err + '</p>');
                });
            } else {
                $("form#contact-form").append(`<div class="alert alert-success alert-dismissible mt-3"><i class="fa fa-check-circle"></i> ` + data.success + `</div>`);
                $("form#contact-form").trigger('reset');
                setTimeout(function () {
                    $("form#contact-form .alert.alert-success").remove();
                }, 5000);
            }
        },
        error: function () {
        }
    });
}
function requestData(item) {

    $.ajax({
        url: item.attr('href'),
        data: 'ajax_data=true',
//        dataType: 'html',
        type: 'get',
        async: false,
        beforeSend: function (xhr) {
            $("#filter-seajax").show();
        }, complete: function (jqXHR, textStatus) {
            $(document).ready(function () {
                $('html, body').animate({
                    scrollTop: $("article#page-data section").last().offset().top
                }, 1000);
            });
            setTimeout(function () {
                $("#filter-seajax").hide();
            }, 1000);
        }, success: function (data, textStatus, jqXHR) {
            console.log("Status: " + textStatus);
            console.log("jqXHR: " + jqXHR);
            $("article#page-data").replaceWith(data);
        }, error: function (jqXHR, textStatus, errorThrown) {
            console.log(errorThrown);
        }
    });
}

function vimeoVideo(item) {
    var video_html = ` <video controls preload="none" poster="` + item.attr('data-thumb') + `"  id="bVideo">
                        <source src="` + item.attr('data-vimeo') + `" type="video/mp4">
                    </video>`;
//    $("#video-popup .modal-body").html(`<iframe src="https://player.vimeo.com/video/` + item.attr('data-vimeo') + `" width="100%" height="100%" frameborder="0" webkitallowfullscreen mozallowfullscreen allowfullscreen></iframe>`);
    $("#bVideo").replaceWith(video_html);
    $("#video-popup").modal('show');
    //   var bVideo = document.getElementById("bVideo");
    // bVideo.addEventListener("click", playPause, false);
}

function playPause() {
    var el = document.getElementById("playButton");
    if (bVideo.paused) {
        bVideo.play();
        el.className = "";
    } else {

        bVideo.pause();
        el.className = "playButton";
    }
}
function closee() {
        bVideo.pause();

}