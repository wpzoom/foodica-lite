/**
 * Theme functions file
 */
(function ($) {
    'use strict';

    var $window = $(window);


    /**
    * Document ready (jQuery)
    */
    $(function () {

        var wpzoomLazyLoadImagesInitEvent = function () {

            var event = document.createEvent('Event');
            var bodyEl = document.querySelector('body');

            event.initEvent('jetpack-lazy-images-load', true, true);
            bodyEl.dispatchEvent(event);

        };

        /**
         * Activate superfish menu.
         */
        $('.sf-menu').superfish({
            'speed': 'fast',
            'delay' : 0,
            'animation': {
                'height': 'show'
            }
        });

       /**
        * SlickNav
        */

       $('#menu-main-slide').slicknav({
           prependTo:'.navbar-header-main',
           allowParentLinks: true,
           closedSymbol: "",
           openedSymbol: ""
           }
       );

       /* Tag Cloud fix */
       $('.tag-cloud-link:has(.post_count)').addClass('has_sub');


        /**
         * Responsive videos in posts.
         *
         * Block embeds (.wp-has-aspect-ratio) are sized by WordPress core through
         * the 'responsive-embeds' theme support, so they are skipped here. This
         * only handles videos core leaves alone: classic editor embeds and
         * iframes pasted as HTML. Each one keeps the ratio of its own
         * width/height attributes, falling back to 16:9.
         */
        document.querySelectorAll(
            '.entry-content iframe[src*="youtube.com"],' +
            '.entry-content iframe[src*="youtube-nocookie.com"],' +
            '.entry-content iframe[src*="player.vimeo.com"]'
        ).forEach(function (iframe) {
            if (iframe.closest('.wp-has-aspect-ratio')) {
                return;
            }

            var width = iframe.getAttribute('width') || '';
            var height = iframe.getAttribute('height') || '';
            var ratio = '16 / 9';

            if (/^\d+$/.test(width) && /^\d+$/.test(height) && parseInt(height, 10) > 0) {
                ratio = width + ' / ' + height;
            }

            iframe.style.width = '100%';
            iframe.style.height = 'auto';
            iframe.style.aspectRatio = ratio;
        });


        /**
         * Search form in header.
         */
        $(".sb-search").sbSearch();


        /**
         * Recipe Index infinite loading support.
         */
        var $folioitems = $('.foodica-index');
        if (typeof wpz_currPage != 'undefined' && wpz_currPage < wpz_maxPages) {
            $('.navigation').empty().append('<a class="btn btn-primary" id="load-more" href="#">' + zoomOptions.index_infinite_load_txt + '</a>');

            $('#load-more').on('click', function (e) {
                e.preventDefault();
                if (wpz_currPage < wpz_maxPages) {
                    $(this).text(zoomOptions.index_infinite_loading_txt);
                    wpz_currPage++;

                    $.get(wpz_pagingURL.replace('%#%', wpz_currPage), function (data) {
                        var $newItems = $('.foodica-index article', data);

                        $newItems.addClass('hidden').hide();
                        $folioitems.append($newItems);
                        $folioitems.find('article.hidden').fadeIn().removeClass('hidden');

                        if ((wpz_currPage + 1) <= wpz_maxPages) {
                            $('#load-more').text(zoomOptions.index_infinite_load_txt);
                        } else {
                            $('#load-more').animate({height: 'hide', opacity: 'hide'}, 'slow', function () {
                                $(this).remove();
                            });
                        }

                        //trigger jetpack lazy images event
                        $( 'body' ).trigger( 'jetpack-lazy-images-load');
                        wpzoomLazyLoadImagesInitEvent();
                    });
                }
            });
        }



    });

    $window.on('load', function() {

        /**
         * Activate main slider.
         */
        $('#slider').sllider();


    });


    $.fn.sllider = function() {
        return this.each(function () {
            var $this = $(this);

            var $slides = $this.find('.slide');

            if ($slides.length <= 1) {
                $slides.addClass('is-selected');

                return;
            }

            var flky = new Flickity('.slides', {
                cellAlign: 'center',
                contain: true,
                percentPosition: false,
                //prevNextButtons: false,
                pageDots: true,
                wrapAround: true,
                accessibility: true
            });
        });
    };


    $.fn.sbSearch = function() {
       return this.each(function() {
           new UISearch( this );
       });
    };

})(jQuery);