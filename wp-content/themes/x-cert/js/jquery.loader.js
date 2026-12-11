jQuery(window).bind('load', function() {
	jQuery('.foreground').toggle('slow');
});

(function($) {
	jQuery(window).load(function($) {
		if (jQuery.cookie('the_cookie') == 0) {
			styleSwitch(0)
		}

		function styleSwitch(cookie) {
			if (cookie == 0) {
				jQuery('#style-mobile').remove();
				jQuery('#skeleton-mobile').remove();
				jQuery('.switcher').text("Responsive Version");
				jQuery.cookie('the_cookie', 0);
			} else {
				jQuery('head').append('<link rel="stylesheet" href="<?php echo base_path().path_to_theme() ?>/css/style-mobile.css" media="screen" id="style-mobile">');
				jQuery('head').append('<link rel="stylesheet" href="<?php echo base_path().path_to_theme() ?>/css/skeleton-mobile.css" media="screen" id="skeleton-mobile">');
				jQuery('.switcher').text("Desktop Version only");
				jQuery.cookie('the_cookie', 1);
			}
		}

		jQuery('.switcher').click(function() {
			styleSwitch(jQuery.cookie('the_cookie') == 0 ? 1 : 0);
			location.reload();
		});
	});
})(jQuery);

// Параметр jQuery "затеняет" глобальную переменную: колбэк получает тот экземпляр
// jQuery, на котором он был зарегистрирован (1.8.3), а не перезаписанный WordPress-ом (3.7.1).
jQuery(document).ready(function (jQuery) {
	jQuery("#isotope-options .option-set li a[data-option-value='.show-all']").addClass("selected");

	// Sticky menu
	if ((jQuery(window).width() > 995) && (jQuery('#header .stickup').length)) {
		jQuery('#header .stickup').tmStickUp({});
	}

	// Contact form validation
	var my_form_id = new tFormer('contact-site-form', {
		fields: {
			name: {
				rules: "*"
			},
			mail: {
				rules: "* @"
			},
			subject: {
				rules: "*"
			},
			message: {
				rules: "*"
			}
		}
	});

	// Contact form tooltips
	jQuery(".contact-form .form-item-name").append('<div class="error-message">Обязательное поле!</div>');
	jQuery(".contact-form .form-item-mail").append('<div class="error-message">Введите корректный E-mail!</div>');
	jQuery(".contact-form .form-item-subject").append('<div class="error-message">Обязательное поле!</div>');
	jQuery(".contact-form .form-item-agree").append('<div class="error-message">Обязательное поле!</div>');
	jQuery(".contact-form .form-item-message .form-textarea-wrapper").append('<div class="error-message">Обязательное поле!</div>');

	jQuery(".contact-form input[type='reset']").on("click", function($) {
		jQuery(this).parents(".contact-form").find(".error").removeClass("error");
	})

	/* Search (Toggle) */
	jQuery(".dd-search.block-search-form").append('<span class="search-button fa fa-search"></span>');
	jQuery('span.search-button').click(function(){
		jQuery('.dd-search .block-content').toggleClass('active');
		jQuery('.dd-search span.search-button').toggleClass('active');
	});
	jQuery(document).on('click', function () {
		if (jQuery('.dd-search .block-content').hasClass('active')) {
			jQuery('.dd-search .block-content').removeClass('active');
		}
		if (jQuery('.dd-search span.search-button').hasClass('active')) {
			jQuery('.dd-search span.search-button').removeClass('active');
		}
	})
	jQuery('#block-search-form .block-content, span.search-button').on('click touchstart', function(e){
		e.stopPropagation();
	});
});

// Back to Top Button
jQuery(window).load(function() {
	jQuery().UItoTop({
		easingType: 'easeOutQuart',
		containerID: 'backtotop'
	});
})

// Mobile menu
jQuery(window).load(function() {
	jQuery('#superfish-1').mobileMenu();
})