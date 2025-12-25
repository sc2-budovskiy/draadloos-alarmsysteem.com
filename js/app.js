/**
 * Created by MAX on 16.07.2018.
 */
var slickConfigProduct = {
    arrows: false, /*Стрелки навигации*/
    dots: true, /*Точки навигации*/
    autoplay: true, /*Автопрокрутка*/
    infinite: true,
    variableWidth: false,
    fade: false,
    autoplaySpeed: 5000, /*Интервал смены слайдов*/
    speed: 1000, /*Скорость анимации*/
    lazyLoad: 'progressive', /*Ленивая загрузка 'ondemand' or 'progressive'*/
    waitForAnimate: true, /*Ждать окончания анимации*/
    slidesToShow: 1,
    slidesToScroll: 1
};
$(document).ready(function () {

    new WOW().init();

    /*Преобразование img в svg*/
    function imgToSvgConvert(element) {
        var $img = $(element);
        var imgID = $img.attr('id');
        var imgClass = $img.attr('class');
        var imgURL = $img.attr('src');
        $.get(imgURL, function (data) {
            // Get the SVG tag, ignore the rest
            var $svg = $(data).find('svg');
            // Add replaced image's ID to the new SVG
            if (typeof imgID !== 'undefined') {
                $svg = $svg.attr('id', imgID);
            }
            // Add replaced image's classes to the new SVG
            if (typeof imgClass !== 'undefined') {
                $svg = $svg.attr('class', imgClass + ' replaced-svg');
            }
            // Remove any invalid XML tags as per http://validator.w3.org
            $svg = $svg.removeAttr('xmlns:a');
            // Replace image with new SVG
            $img.replaceWith($svg);
        }, 'xml');
    }

    $('img.svg').each(function () {
        imgToSvgConvert($(this));
    });

    /*Выпадающие меню Select инициализация*/
    if ($('.selectpicker').length) {
        $('.selectpicker').selectpicker();
    }

    /*Выбор языка по Hover*/
    if ($('.langSelect').length) {
        $('.langSelect .dropdown-toggle').on('mouseenter', function () {
            $(this).trigger('click');
        });
		$('.langSelect select').change(function(){
			if($(this).val()) {
				location.href = $(this).val();
			}
		});
    }

    /*Закрытие меню амбухера, при нажатии на крестик*/
    if ($('.closeBurger').length) {
        $('.closeBurger').on('click', function () {
            if ($(this).closest('.navbar-collapse').hasClass('show')) {
                $(this).closest('.navbar-collapse').removeClass('show');
            }
        });
    }

    /*Слайдер Главная Секция1 и однотипные*/
    if ($('.headerSlider').length) {
        $('.headerSlider').on('init', function(event, slick){
            $(this).closest('.mainPageSection1').css('opacity', 1);
        });
        $('.headerSlider').slick({
            arrows: false, /*Стрелки навигации*/
            dots: true, /*Точки навигации*/
            autoplay: true, /*Автопрокрутка*/
            infinite: true,
            variableWidth: false,
            fade: true,
            autoplaySpeed: 5000, /*Интервал смены слайдов*/
            speed: 1000, /*Скорость анимации*/
            lazyLoad: 'progressive', /*Ленивая загрузка 'ondemand' or 'progressive'*/
            waitForAnimate: true, /*Ждать окончания анимации*/
            slidesToShow: 1,
            slidesToScroll: 1
        });
    }

    /*Слайдер Главная Секция2 и однотипные*/
    if ($('.section2Slider, .section5Slider, .section9Slider').length) {
        $('.section2Slider, .section5Slider, .section9Slider').slick({
            arrows: true, /*Стрелки навигации*/
            dots: false, /*Точки навигации*/
            autoplay: true, /*Автопрокрутка*/
            infinite: true,
            variableWidth: false,
            fade: false,
            autoplaySpeed: 5000, /*Интервал смены слайдов*/
            speed: 2000, /*Скорость анимации*/
            lazyLoad: 'ondemand', /*Ленивая загрузка 'ondemand' or 'progressive'*/
            waitForAnimate: true, /*Ждать окончания анимации*/
            slidesToShow: 1,
            slidesToScroll: 1
        });

    }

    /*Слайдер Компоненты (слайдер внутри элемента) и однотипные*/
    if ($('.componentSlider').length) {
        $('.componentSlider').slick({
            arrows: true, /*Стрелки навигации*/
            dots: false, /*Точки навигации*/
            autoplay: false, /*Автопрокрутка*/
            infinite: true,
            fade: false,
            autoplaySpeed: 5000, /*Интервал смены слайдов*/
            speed: 1000, /*Скорость анимации*/
            lazyLoad: 'progressive', /*Ленивая загрузка 'ondemand' or 'progressive'*/
            waitForAnimate: true, /*Ждать окончания анимации*/
            slidesToShow: 1,
            slidesToScroll: 1
        });
    }

    /*Слайдер выше футера под формой и однотипные*/
    if ($('.section11Slider').length) {
        $('.section11Slider').slick({
            arrows: false, /*Стрелки навигации*/
            dots: false, /*Точки навигации*/
            autoplay: true, /*Автопрокрутка*/
            infinite: true,
            fade: false,
            variableWidth: true,
            autoplaySpeed: 5000, /*Интервал смены слайдов*/
            speed: 1000, /*Скорость анимации*/
            lazyLoad: 'progressive', /*Ленивая загрузка 'ondemand' or 'progressive'*/
            waitForAnimate: true, /*Ждать окончания анимации*/
            slidesToShow: 8,
            slidesToScroll: 2
        });
    }

    /*Слайдер Другие продукты*/
    if ($('.otherProducts').length) {
        $('.otherProducts').slick({
            arrows: false, /*Стрелки навигации*/
            dots: false, /*Точки навигации*/
            autoplay: true, /*Автопрокрутка*/
            infinite: true,
            fade: false,
            variableWidth: false,
            autoplaySpeed: 2000, /*Интервал смены слайдов*/
            speed: 2000, /*Скорость анимации*/
            lazyLoad: 'progressive', /*Ленивая загрузка 'ondemand' or 'progressive'*/
            waitForAnimate: true, /*Ждать окончания анимации*/
            slidesToShow: 8,
            slidesToScroll: 1,
            responsive: [
                {
                    breakpoint: 768,
                    settings: {
                        variableWidth: true
                    }
                }
            ]
        });
    }

    /*Popup формы, чекбокс "Даю согласие..." выключать Submit при отрицательном*/
    if ($('.personalDataCheckbox, .orderConfirmCheckbox').length) {
        //$('.personalDataCheckbox, .orderConfirmCheckbox').prop("checked", true);
        $('.personalDataCheckbox, .orderConfirmCheckbox').change(function () {
            if (!this.checked) {
                $(this).closest('form').find('input[type="submit"]').attr("disabled", true);
            } else {
                $(this).closest('form').find('input[type="submit"]').attr("disabled", false);
            }
        });
    }

    /*Выпадашка корзины в топ меню*/
    if ($('.cartBlock').length) {
        $('.cartBlock').on('mouseenter', function () {
            $('.cartPopup').addClass('show');
        });
        /*Если кликнули мимо выпадашки, то закрыть*/
        $(document).click(function (event) {
            if (!$(event.target).closest('.cartPopup').length) {
                if ($('.cartPopup').hasClass('show')) {
                    $('.cartPopup').removeClass('show');
                }
            }
        });
    }

    /*Слайдер на странице Продукта*/
    if ($('.productSlider1').length) {
        $('.productSlider1').slick(slickConfigProduct);
		if($(".demo").length) {
			$(".demo").magnifierRentgen();
		}
    }

    /*Читать далее, развернуть-свернуть*/
    if ($('.readMoreWrapper').length) {
        $('.readMore').on('click', function () {
            if (!$(this).closest('.tab-pane.active').hasClass('uncollapsed')) {
                $(this).closest('.tab-pane.active').addClass('uncollapsed');
                $(this).hide();
                $(this).closest('.readMoreWrapper').find('.rollUp').show();
            }
        });
        $('.rollUp').on('click', function () {
            if ($(this).closest('.tab-pane.active').hasClass('uncollapsed')) {
                $(this).closest('.tab-pane.active').removeClass('uncollapsed');
                $(this).hide();
                $(this).closest('.readMoreWrapper').find('.readMore').show();
            }
        });
    }

    /*- и + количества товара*/
    if ($('.changeCount').length) {
        $('.changeCount input').keydown(function (e) {
            // Allow: backspace, delete, tab, escape, enter and .
            if ($.inArray(e.keyCode, [46, 8, 9, 27, 13, 110]) !== -1 ||
                // Allow: Ctrl+A, Command+A
                (e.keyCode === 65 && (e.ctrlKey === true || e.metaKey === true)) ||
                // Allow: home, end, left, right, down, up
                (e.keyCode >= 35 && e.keyCode <= 40)) {
                // let it happen, don't do anything
                return;
            }
            // Ensure that it is a number and stop the keypress
            if ((e.shiftKey || (e.keyCode < 48 || e.keyCode > 57)) && (e.keyCode < 96 || e.keyCode > 105)) {
                e.preventDefault();
            }
        });
        /*Decrement Product Count*/
        $('.changeCount .dec').on('click', function () {
            var val = $(this).closest('tr').find('.changeCount input').val();
            if (val > 1) {
                $(this).closest('tr').find('.changeCount input').val(--val);
            }
			$(this).closest('tr').find('.changeCount input').trigger("change");
        });
        /*Increment Product Count*/
        $('.changeCount .inc').on('click', function () {
            var val = $(this).closest('tr').find('.changeCount input').val();
            $(this).closest('tr').find('.changeCount input').val(++val);
			$(this).closest('tr').find('.changeCount input').trigger("change");
        });
    }
	
    $('.quantity-block .minus').on('click', function () {
		var obj = $(this).closest('.quantity-block').find('.product-cnt');
        var val = obj.val();
        if (val > 1) {
            obj.val(--val);
        }
		obj.trigger("change");
    });
    $('.quantity-block .plus').on('click', function () {
        var obj = $(this).closest('.quantity-block').find('.product-cnt');
        var val = obj.val();
        obj.val(++val);
		obj.trigger("change");
    });
	
	$(document).on("change", ".changeCount input", function(){
		$(".update_cart").removeAttr("disabled");
		var form = $(this).closest("form");
		form.submit();
	});

    /*Слайдер внизу на странице оформления заказа*/
    if ($('.reorderSlider').length) {
        $('.reorderSlider').slick({
            arrows: true, /*Стрелки навигации*/
            dots: false, /*Точки навигации*/
            autoplay: true, /*Автопрокрутка*/
            infinite: true,
            variableWidth: false,
            fade: false,
            autoplaySpeed: 5000, /*Интервал смены слайдов*/
            speed: 1000, /*Скорость анимации*/
            lazyLoad: 'progressive', /*Ленивая загрузка 'ondemand' or 'progressive'*/
            waitForAnimate: true, /*Ждать окончания анимации*/
            slidesToShow: 3,
            slidesToScroll: 1,
            responsive: [
                {
                    breakpoint: 992,
                    settings: {
                        slidesToShow: 4
                    }
                },
                {
                    breakpoint: 768,
                    settings: {
                        slidesToShow: 3
                    }
                },
                {
                    breakpoint: 576,
                    settings: {
                        slidesToShow: 2
                    }
                },
                {
                    breakpoint: 480,
                    settings: {
                        slidesToShow: 1
                    }
                }
            ]
        });
    }

    /*Mask for Phone*/
    /*if ($('.form-group input[name="user-phone"]').length) {
        $('.form-group input[name="user-phone"]').mask("9 (999) 999-99-99");
    }*/

    /*Change Color on Slider Main Page and Product Page*/
    if ($('input[name="changeColor"]').length) {
        //$('input[name="changeColor"]').prop("checked", false);
        $('input[name="changeColor"]').change(function () {
            console.log('Change color 1');
            if (this.checked) {
                $(this).closest('.colorSelect').find($('label.black')).removeClass('active');
                $(this).closest('.colorSelect').find($('label.white')).addClass('active');
                $(this).closest('.container-fluid').find('.section2Slider.black').removeClass('show');
                $(this).closest('.container-fluid').find('.section2Slider.white').addClass('show');
                $(this).closest('.container-fluid').find('.productSlider1.black').removeClass('show');
                $(this).closest('.container-fluid').find('.productSlider1.white').addClass('show');
				if($(this).hasClass("change-product-color"))
				{
					var val = $(".sel-white").attr("data-val");
					var name = $(this).attr("data-name");
					$("input[name='" + name + "']").val(val);
				}
            } else {
                $(this).closest('.colorSelect').find($('label.white')).removeClass('active');
                $(this).closest('.colorSelect').find($('label.black')).addClass('active');
                $(this).closest('.container-fluid').find('.section2Slider.white').removeClass('show');
                $(this).closest('.container-fluid').find('.section2Slider.black').addClass('show');
                $(this).closest('.container-fluid').find('.productSlider1.white').removeClass('show');
                $(this).closest('.container-fluid').find('.productSlider1.black').addClass('show');
				if($(this).hasClass("change-product-color"))
				{
					var val = $(".sel-black").attr("data-val");
					var name = $(this).attr("data-name");
					$("input[name='" + name + "']").val(val);
				}
            }
			if($(this).closest('.container-fluid').find('.productSlider1')) {
				$(this).closest('.container-fluid').find('.productSlider1').slick("unslick").slick(slickConfigProduct);
			}
        });
    }

	$(".subscribe-btn").click(function(){
		var parent = $(this).closest(".searchForm");
		parent.find(".mailpoet_text").val(parent.find(".subscribe-email").val());
		parent.find(".mailpoet_submit").click();
		parent.find(".subscribe-email").val("");
	});
	
	//checkout page
	$(".billing-address-1,.billing-address-2").change(function(){
        $("#billing_address_1").val($(".billing-address-1").val() + ", " + $(".billing-address-2").val());
    });
    $(".shipping-address-1,.shipping-address-2").change(function(){
        $("#shipping_address_1").val($(".shipping-address-1").val() + ", " + $(".shipping-address-2").val());
    });
	$("#payment_address_shipping_address").click(function () {
        $("#ship-to-different-address-checkbox").click();
    });

	/*Wizard*/
    /*Принудительная установка radiobutton в no Heeft u een huisdier (groter dan 20kg)?*/
    jQuery('input[name="heavy-animals"]').prop('checked', true);
    /*Если выбрать "no" то motiondetection нужно поставить кол-во в 0, а glasprotect поставить 3*/
    jQuery('body').on('change', 'input[name="heavy-animals"]', function () {
        wizard_heavy_animals_calculate();
        wizard_total_calculate();
    });

    function wizard_heavy_animals_calculate() {
        let value = jQuery('input[name="heavy-animals"]:checked').val();
        if (value == 'yes') {
            jQuery('.wizard-category .items-wrapper .item').each(function (ind, val) {
                let title = jQuery(this).find('.title').text();
                title = title.toLowerCase();
                if (title.indexOf('motion') >= 0) {
                    console.log(title);
                    console.log('motioin Yes');
                    jQuery(this).find('.quantity input').val(0);
                }
                if (title.indexOf('glass') >= 0) {
                    console.log(title);
                    console.log('glass Yes');
                    jQuery(this).find('.quantity input').val(3);
                }
            });
        }
    }

    /*Слайдер на странице Wizard*/
    if (jQuery('.wizard-slider').length) {
        var slickElement = jQuery('.wizard-slider');
        slickElement.on('init', function () {
            jQuery(this).css('visibility', 'visible');
            //console.log('INIT wizard-slider');
        });
        jQuery('.wizard-category .wizard-slider').slick({
            arrows: true, /*Стрелки навигации*/
            dots: false, /*Точки навигации*/
            autoplay: false, /*Автопрокрутка*/
            infinite: false,
            variableWidth: false,
            fade: false,
            autoplaySpeed: 5000, /*Интервал смены слайдов*/
            speed: 1000, /*Скорость анимации*/
            lazyLoad: 'progressive', /*Ленивая загрузка 'ondemand' or 'progressive'*/
            waitForAnimate: true, /*Ждать окончания анимации*/
            slidesToShow: 4,
            slidesToScroll: 1,
            responsive: [
                {
                    breakpoint: 768,
                    settings: {
                        slidesToShow: 3
                    }
                },
                {
                    breakpoint: 576,
                    settings: {
                        slidesToShow: 2,
						slidesToScroll: 1,
						speed: 200,
						touchThreshold: 10,//100
						swipeToSlide: true
                    }
                },
				{
                    breakpoint: 375,
                    settings: {
                        slidesToShow: 1,
						speed: 200
                    }
                }
            ]
        });
		jQuery('.wizard-plan .wizard-slider').slick({
            arrows: true, /*Стрелки навигации*/
            dots: false, /*Точки навигации*/
            autoplay: false, /*Автопрокрутка*/
            infinite: false,
            variableWidth: false,
            fade: false,
            autoplaySpeed: 5000, /*Интервал смены слайдов*/
            speed: 1000, /*Скорость анимации*/
            lazyLoad: 'progressive', /*Ленивая загрузка 'ondemand' or 'progressive'*/
            waitForAnimate: true, /*Ждать окончания анимации*/
            slidesToShow: 3,
            slidesToScroll: 1,
            responsive: [
                {
                    breakpoint: 992,
                    settings: {
                        slidesToShow: 2
                    }
                },
                {
                    breakpoint: 576,
                    settings: {
                        slidesToShow: 1
                    }
                }
            ]
        });
    }

    /*Выбор плана в Wizard*/
    jQuery('body').on('click', '.wizard-plan .item', function () {
            //console.log('plan click');
            jQuery(this).closest('.items-block').find('.item').removeClass('active');
            jQuery(this).addClass('active');
            let selected_plan = jQuery(this).find('.title').text();
            jQuery('.wizard-plan .selected-plan').text(selected_plan);
            let targetplan = jQuery(this).data('target');
            //console.log(targetplan);
           /* if (targetplan == 'all') {
                $('.wizard-category .wizard-slider').slick('slickUnfilter');
            } else {*/
                $('.wizard-category .wizard-slider').slick('slickUnfilter');
                $('.wizard-category .wizard-slider').slick('slickFilter', '[data-value="'+targetplan+'"]');
            /*}*/
            /*Прячем секции в которых нет продуктов для выбранного плана, нет смысла такие показывать*/
            $('.wizard-category').each(function() {
                $(this).removeClass('bg-gray');
                if($(this).find('.wizard-slider .item-wrapper').length == 0) {
                    $(this).hide();
                } else {
                    $(this).show();
                }
            });
            $('.wizard-category:visible:even').addClass('bg-gray');
            jQuery('.wizard-slider').slick("refresh");
            wizard_heavy_animals_calculate();
            wizard_total_calculate();
			jQuery(".w-product-info").tooltip();
    });

    /*Ф-ция подсчета общей суммы*/
    function wizard_total_calculate() {
        //console.log('Calculate total: ' + jQuery('.wizard-category .items-wrapper .item-wrapper:visible .item').length);
        let total_price = 0;
        jQuery('.wizard-category .items-wrapper .item-wrapper:visible .item').each(function (index, value) {
            let price = parseFloat(jQuery(this).find('.real-price').text());
            let count = jQuery(this).find('.product-cnt').val();
            total_price += price*count;
            let id = jQuery(this).data('id');
            //console.log('ID: ' + id + ' Цена: ' + price + ' Количество: ' + count);
        });
		total_price = total_price.toFixed(2);
        //console.log('Total: ' + total_price);
        jQuery('.wizard-total .amount').text(total_price);
    }

    /*Триггер нажатия на первый план при инициализации*/
    jQuery('.wizard-plan .item.active').trigger('click');

    /*Заменяем обработчик на свой, у нас можно ставить минимальное число товаров 0*/
    $('body').on('click', '.quantity-block-wizard .minus', function (event) {
        var obj = $(this).closest('.quantity-block-wizard').find('.product-cnt');
        var val = obj.val();
        if (val > 0) {
            obj.val(--val);
        }
        obj.trigger("change");
        wizard_total_calculate();
    });
    $('body').on('click', '.quantity-block-wizard .plus', function (event) {
        var obj = $(this).closest('.quantity-block-wizard').find('.product-cnt');
        var val = obj.val();
        obj.val(++val);
        obj.trigger("change");
        wizard_total_calculate();
    });
	
	/*$(document).on('change', '.quantity-block-wizard .product-cnt', function() {
		wizard_total_calculate();
	});*/

    /*Выбор цвет товара в элементе слайдера*/
    jQuery('body').on('change', '.wizard-section .wizard-product-color', function () {
        //console.log('Change color 2');
        if (this.checked) {
            jQuery(this).closest('.item').find('.img-wrapper.black').removeClass('show');
            jQuery(this).closest('.item').find('.img-wrapper.white').addClass('show');
            if($(this).hasClass("wizard-product-color"))
            {
                var val = $(".sel-white").attr("data-val");
                var name = $(this).attr("data-name");
                $("input[name='" + name + "']").val(val);
            }
        } else {
            jQuery(this).closest('.item').find('.img-wrapper.white').removeClass('show');
            jQuery(this).closest('.item').find('.img-wrapper.black').addClass('show');
            if($(this).hasClass("wizard-product-color"))
            {
                var val = $(".sel-black").attr("data-val");
                var name = $(this).attr("data-name");
                $("input[name='" + name + "']").val(val);
            }
        }
    });

    /*Загрузить еще справа от пунктов Toevoegen*/
    jQuery('body').on('click', '.wizard-category .item-another', function () {
        //console.log('Read More');
        let targetplan = jQuery(this).data('target');
        //console.log(targetplan);
        jQuery(this).closest('.items-block').find('.wizard-slider').slick('slickUnfilter');
        jQuery(this).closest('.items-block').find('.wizard-slider').slick('slickFilter', '[data-value="'+targetplan+'"]');

        wizard_heavy_animals_calculate();
        wizard_total_calculate();
    });

    /*Добавление в Корзину в Wizard*/
    jQuery('body').on('click', '#wizard_add_to_cart', function () {
        let products = [];
        /*Добавляем выбранные продукты в массив*/
        jQuery('.wizard-category:visible .items-wrapper .item').each(function (index, value) {
            let id = jQuery(this).data('id');
            let count = jQuery(this).find('.product-cnt').val();
            let addon_name = jQuery(this).find('.addon').attr('name');
            let addon_value = jQuery(this).find('.addon').val();
            if (count > 0) {
                products.push({ id: id, count: count, addon_name: addon_name, addon_value: addon_value });
            }
        });

        //console.log(products);
        let dataProducts = {
            action: 'wizard_add_to_cart',
            data: products
        };

        jQuery.ajax({
            type: 'POST',
            url: ajax_object.url,
            data: dataProducts,
            dataType: 'json',
            beforeSend: function() {
            },
            success: function (responseData, textStatus, jqXHR) {
                //console.log(responseData);
                if (typeof(responseData) != "undefined" && responseData !== null && responseData != 'fail') {
                    document.location.href = "/checkout/";
                }
            },
            error: function (responseData, textStatus, errorThrown) {
                //console.log('FAIL FILTERS');
                //console.log(responseData);
                //console.log(textStatus);
                //console.log(errorThrown);
            }
        });
    });
    /*END Wizard*/


    /*Clear Cart Очистка Корзины*/
    jQuery('body').on('click', '#empty_cart', function () {
        var dataFilters = {
            action: 'empty_cart',
            data: true
        };
        jQuery.ajax({
            type: 'POST',
            url: ajax_object.url,
            data: dataFilters,
            dataType: 'json',
            beforeSend: function() {
            },
            success: function (responseData, textStatus, jqXHR) {
                //console.log(responseData);
                if (typeof(responseData) != "undefined" && responseData !== null && responseData != 'fail') {
                    document.location.href = "/checkout/";
                }
            },
            error: function (responseData, textStatus, errorThrown) {
                //console.log('FAIL EMPTY CART');
                //(responseData);
                //console.log(textStatus);
                //console.log(errorThrown);
            }
        });
    });
    /*END Clear Cart Очистка Корзины*/

	jQuery(".tooltip-label").tooltip();
	jQuery(".w-product-info").tooltip();
});
