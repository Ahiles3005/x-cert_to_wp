


$(document).ready(function () {

    let settings = {
        "basePath": "\/",
        "pathPrefix": "",
        "ajaxPageState": {
            "theme": "theme1047",
            "theme_token": "q66gHZh6Zl7U-CjhO4Rp7fgIxoZ5hgDwY9Q32F3Y0og",
            "js": {
                "0": 1,
                "sites\/all\/modules\/flexslider\/assets\/js\/flexslider.load.js": 1,
                "sites\/all\/modules\/addthis\/addthis.js": 1,
                "sites\/all\/modules\/jquery_update\/replace\/jquery\/1.8\/jquery.min.js": 1,
                "misc\/jquery-extend-3.4.0.js": 1,
                "misc\/jquery.once.js": 1,
                "misc\/drupal.js": 1,
                "sites\/all\/modules\/tipsy\/javascripts\/jquery.tipsy.js": 1,
                "sites\/all\/modules\/tipsy\/javascripts\/tipsy.js": 1,
                "sites\/all\/modules\/fb_likebox\/fb_likebox.js": 1,
                "sites\/all\/modules\/tm_shortcodes\/js\/jquery.easypiechart.js": 1,
                "sites\/all\/modules\/tm_shortcodes\/js\/jquery.appear.js": 1,
                "sites\/all\/modules\/tm_shortcodes\/js\/shortcodes.js": 1,
                "sites\/all\/modules\/tm_lazyload\/js\/jquery.lazyloader.js": 1,
                "public:\/\/languages\/ru_6kTCkiyu2uvrYOb0jLyrtRV9wQgDE8tkGMZmMElHebo.js": 1,
                "sites\/all\/libraries\/colorbox\/jquery.colorbox-min.js": 1,
                "sites\/all\/modules\/colorbox\/js\/colorbox.js": 1,
                "sites\/all\/modules\/popup-7.x-1.4\/popup\/popup.js": 1,
                "sites\/all\/modules\/tm_animate\/js\/wow.js": 1,
                "sites\/all\/libraries\/flexslider\/jquery.flexslider-min.js": 1,
                "sites\/all\/modules\/tm_block_bg\/js\/tm_block_bg_video.js": 1,
                "sites\/all\/modules\/tm_block_bg\/js\/jquery.mb.YTPlayer.js": 1,
                "sites\/all\/modules\/tm_block_bg\/js\/tm-parallax.js": 1,
                "sites\/all\/libraries\/superfish\/jquery.hoverIntent.minified.js": 1,
                "sites\/all\/libraries\/superfish\/sftouchscreen.js": 1,
                "sites\/all\/libraries\/superfish\/superfish.js": 1,
                "sites\/all\/libraries\/easing\/jquery.easing.js": 1,
                "sites\/all\/libraries\/superfish\/supersubs.js": 1,
                "sites\/all\/modules\/superfish\/superfish.js": 1,
                "sites\/all\/themes\/theme1047\/js\/theme1047.core.js": 1,
                "sites\/all\/themes\/theme1047\/js\/jquery.loader.js": 1,
                "sites\/all\/themes\/theme1047\/js\/jquery.mobilemenu.js": 1,
                "sites\/all\/themes\/theme1047\/js\/jquery.debouncedresize.js": 1,
                "sites\/all\/themes\/theme1047\/js\/jquery.easing.js": 1,
                "sites\/all\/themes\/theme1047\/js\/jquery.ui.totop.js": 1,
                "sites\/all\/themes\/theme1047\/js\/jquery.cookie.js": 1,
                "sites\/all\/themes\/theme1047\/js\/jquery.fancybox.js": 1,
                "sites\/all\/themes\/theme1047\/js\/new-scripts.js": 1,
                "sites\/all\/themes\/theme1047\/js\/tm-stick-up.js": 1,
                "sites\/all\/themes\/theme1047\/js\/tformer.js": 1,
                "sites\/all\/themes\/theme1047\/js\/device.min.js": 1,
                "sites\/all\/themes\/theme1047\/js\/jquery.mousewheel.min.js": 1,
                "sites\/all\/themes\/theme1047\/js\/jquery.maskedinput.min.js": 1,
                "sites\/all\/themes\/theme1047\/js\/migrate.js": 1,
                "sites\/all\/themes\/theme1047\/js\/tm-parallax.js": 1
            },
            "css": {
                "modules\/system\/system.base.css": 1,
                "modules\/system\/system.menus.css": 1,
                "modules\/system\/system.messages.css": 1,
                "modules\/system\/system.theme.css": 1,
                "sites\/all\/modules\/tipsy\/stylesheets\/tipsy.css": 1,
                "sites\/all\/modules\/date\/date_api\/date.css": 1,
                "modules\/field\/theme\/field.css": 1,
                "modules\/node\/node.css": 1,
                "modules\/poll\/poll.css": 1,
                "modules\/search\/search.css": 1,
                "sites\/all\/modules\/tm_shortcodes\/css\/shortcodes.css": 1,
                "modules\/user\/user.css": 1,
                "sites\/all\/modules\/views\/css\/views.css": 1,
                "sites\/all\/modules\/tm_lazyload\/css\/tm_lazyload.css": 1,
                "sites\/all\/modules\/cctags\/cctags.css": 1,
                "sites\/all\/libraries\/colorbox\/example1\/colorbox.css": 1,
                "sites\/all\/modules\/ctools\/css\/ctools.css": 1,
                "sites\/all\/modules\/panels\/css\/panels.css": 1,
                "sites\/all\/modules\/popup-7.x-1.4\/popup\/popup.css": 1,
                "sites\/all\/modules\/tm_animate\/css\/animate.css": 1,
                "sites\/all\/modules\/tm_font_awesome\/css\/font-awesome.css": 1,
                "sites\/all\/modules\/flexslider\/assets\/css\/flexslider_img.css": 1,
                "sites\/all\/libraries\/flexslider\/flexslider.css": 1,
                "sites\/all\/modules\/dismiss\/css\/dismiss.base.css": 1,
                "sites\/all\/modules\/tm_block_bg\/css\/tm_block_bg.css": 1,
                "sites\/all\/libraries\/superfish\/css\/superfish.css": 1,
                "sites\/all\/themes\/theme1047\/css\/boilerplate.css": 1,
                "sites\/all\/themes\/theme1047\/css\/style.css": 1,
                "sites\/all\/themes\/theme1047\/css\/maintenance-page.css": 1,
                "sites\/all\/themes\/theme1047\/css\/skeleton.css": 1,
                "sites\/all\/themes\/theme1047\/css\/custom.css": 1
            }
        },
        "colorbox": {
            "opacity": "0.85",
            "current": "{current} \u0438\u0437 {total}",
            "previous": "\u00ab \u041f\u0440\u0435\u0434\u044b\u0434\u0443\u0449\u0438\u0439",
            "next": "\u0421\u043b\u0435\u0434\u0443\u044e\u0449\u0438\u0439 \u00bb",
            "close": "\u0417\u0430\u043a\u0440\u044b\u0442\u044c",
            "maxWidth": "98%",
            "maxHeight": "98%",
            "fixed": true,
            "mobiledetect": false,
            "mobiledevicewidth": "480px"
        },
        "popup": {
            "effects": {
                "show": {
                    "default": "this.body.show();",
                    "fade": "\n        if (this.opacity){\n          this.body.fadeTo(\u0027medium\u0027,this.opacity);\n        }else{\n          this.body.fadeIn(\u0027medium\u0027);\n        }",
                    "slide-down": "this.body.slideDown(\u0027medium\u0027)",
                    "slide-down-fade": "\n        this.body.animate(\n          {\n            height:\u0027show\u0027,\n            opacity:(this.opacity ? this.opacity : \u0027show\u0027)\n          }, \u0027medium\u0027\n        );"
                },
                "hide": {
                    "default": "this.body.hide();",
                    "fade": "this.body.fadeOut(\u0027medium\u0027);",
                    "slide-down": "this.body.slideUp(\u0027medium\u0027);",
                    "slide-down-fade": "\n        this.body.animate(\n          {\n            height:\u0027hide\u0027,\n            opacity:\u0027hide\u0027\n          }, \u0027medium\u0027\n        );"
                }
            },
            "linger": "250",
            "delay": "0"
        },
        "tipsy": {
            "custom_selectors": [{
                "selector": ".tipsy",
                "options": {
                    "fade": 1,
                    "gravity": "w",
                    "trigger": "hover",
                    "delayIn": "0",
                    "delayOut": "0",
                    "opacity": "0.8",
                    "offset": "0",
                    "html": 0,
                    "tooltip_content": {
                        "source": "attribute",
                        "selector": "title"
                    }
                }
            }]
        },
        "flexslider": {
            "optionsets": {
                "default": {
                    "namespace": "flex-",
                    "selector": ".slides \u003E li",
                    "easing": "swing",
                    "direction": "horizontal",
                    "reverse": false,
                    "smoothHeight": false,
                    "startAt": 0,
                    "animationSpeed": 600,
                    "initDelay": 0,
                    "useCSS": true,
                    "touch": true,
                    "video": false,
                    "keyboard": true,
                    "multipleKeyboard": false,
                    "mousewheel": 0,
                    "controlsContainer": ".flex-control-nav-container",
                    "sync": "",
                    "asNavFor": "",
                    "itemWidth": 0,
                    "itemMargin": 0,
                    "minItems": 0,
                    "maxItems": 0,
                    "move": 0,
                    "animation": "fade",
                    "slideshow": true,
                    "slideshowSpeed": "7000",
                    "directionNav": true,
                    "controlNav": false,
                    "prevText": "",
                    "nextText": "",
                    "pausePlay": false,
                    "pauseText": "Pause",
                    "playText": "Play",
                    "randomize": false,
                    "thumbCaptions": false,
                    "thumbCaptionsBoth": false,
                    "animationLoop": true,
                    "pauseOnAction": true,
                    "pauseOnHover": false,
                    "manualControls": ""
                },
                "content_slider": {
                    "namespace": "flex-",
                    "selector": ".slides \u003E li",
                    "easing": "swing",
                    "direction": "horizontal",
                    "reverse": false,
                    "smoothHeight": false,
                    "startAt": 0,
                    "animationSpeed": 600,
                    "initDelay": 0,
                    "useCSS": true,
                    "touch": true,
                    "video": false,
                    "keyboard": true,
                    "multipleKeyboard": false,
                    "mousewheel": 0,
                    "controlsContainer": ".flex-control-nav-container",
                    "sync": "",
                    "asNavFor": "",
                    "itemWidth": 0,
                    "itemMargin": 0,
                    "minItems": 0,
                    "maxItems": 0,
                    "move": 0,
                    "animation": "fade",
                    "slideshow": false,
                    "slideshowSpeed": "7000",
                    "directionNav": false,
                    "controlNav": true,
                    "prevText": "Previous",
                    "nextText": "Next",
                    "pausePlay": false,
                    "pauseText": "Pause",
                    "playText": "Play",
                    "randomize": false,
                    "thumbCaptions": false,
                    "thumbCaptionsBoth": false,
                    "animationLoop": true,
                    "pauseOnAction": true,
                    "pauseOnHover": false,
                    "manualControls": ""
                }
            },
            "instances": {
                "flexslider-1": "default",
                "flexslider-2": "content_slider"
            }
        },
        "dismiss": {
            "fadeout": 0
        },
        "superfish": {
            "1": {
                "id": "1",
                "sf": {
                    "animation": {
                        "opacity": "show",
                        "height": ["show", "easeOutCubic"]
                    },
                    "speed": "\u0027fast\u0027",
                    "autoArrows": false,
                    "dropShadows": false,
                    "disableHI": false
                },
                "plugins": {
                    "touchscreen": {
                        "mode": "useragent_custom",
                        "useragent": "iphone|android|ipad"
                    },
                    "supposition": false,
                    "bgiframe": false,
                    "supersubs": {
                        "minWidth": "12",
                        "maxWidth": "27",
                        "extraWidth": 1
                    }
                }
            }
        }
    }


    function _flexslider_init(id, optionset) {
        $('#' + id).each(function() {
            if ($(this).data('flexslider-initialized')) {
                return;
            }
            $(this).data('flexslider-initialized', true);

            // Remove width/height attributes
            $(this).find('ul.slides > li *').removeAttr('width').removeAttr('height');

            if (optionset) {
                $(this).flexslider($.extend(optionset, {
                    start: function(slider) {
                        slider.trigger('start', [slider]);
                    },
                    before: function(slider) {
                        slider.trigger('before', [slider]);
                    },
                    after: function(slider) {
                        slider.trigger('after', [slider]);
                    },
                    end: function(slider) {
                        slider.trigger('end', [slider]);
                    },
                    added: function(slider) {
                        slider.trigger('added', [slider]);
                    },
                    removed: function(slider) {
                        slider.trigger('removed', [slider]);
                    },
                    init: function(slider) {
                        slider.trigger('init', [slider]);
                    }
                }));
            } else {
                $(this).flexslider();
            }
        });
    }

    _flexslider_init('flexslider-1',settings.flexslider.optionsets.default)
})