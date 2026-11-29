/**
 * ACF Gallery & Repeater Addon - Frontend JavaScript
 * Handles carousels, lightbox, accordion, tabs, and masonry
 */
(function($) {
    'use strict';

    $(document).ready(function() {
        initCarousels();
        initLightboxes();
        initAccordions();
        initTabs();
        initMasonry();
    });

    /**
     * Initialize Carousels
     */
    function initCarousels() {
        $('.agrfuxd-carousel').each(function() {
            var $carousel = $(this);
            var $track = $carousel.find('.agrfuxd-carousel-track');
            var $slides = $track.find('.agrfuxd-carousel-slide');
            var $dots = $carousel.find('.agrfuxd-carousel-dot');

            var autoplay = $carousel.data('autoplay') === true || $carousel.data('autoplay') === 'true';
            var speed = parseInt($carousel.data('speed')) || 3000;
            var slidesToShow = parseInt($carousel.data('slides-to-show')) || 3;
            var carouselHeight = parseInt($carousel.data('carousel-height')) || 400;

            var currentSlide = 0;
            var totalSlides = $slides.length;
            var totalPages = Math.ceil(totalSlides / slidesToShow);
            var autoplayInterval = null;

            // Set CSS variable for slides
            $carousel.css('--agrfuxd-slides', slidesToShow);

            function setEqualHeight() {
                // Use configured carousel height as exact height
                $carousel.find('.agrfuxd-carousel-wrapper').css({
                    'height': carouselHeight + 'px',
                    'min-height': carouselHeight + 'px'
                });

                // Set the carousel figure to match the height
                $carousel.find('.agrfuxd-carousel-figure').css('height', carouselHeight + 'px');
            }

            // Wait for images to load before setting height
            var imagesLoaded = 0;
            var totalImages = $slides.find('img').length;

            $slides.find('img').each(function() {
                var $img = $(this);
                if (this.complete) {
                    // Image already loaded
                    imagesLoaded++;
                    if (imagesLoaded === totalImages) {
                        setEqualHeight();
                    }
                } else {
                    // Wait for image to load
                    $img.on('load', function() {
                        imagesLoaded++;
                        if (imagesLoaded === totalImages) {
                            setEqualHeight();
                        }
                    });
                }
            });

            // Also set immediately with fallback
            setTimeout(function() {
                setEqualHeight();
            }, 100);

            function goToSlide(index) {
                if (index < 0) index = totalPages - 1;
                if (index >= totalPages) index = 0;

                currentSlide = index;

                // Calculate proper translation
                // Each page shows 'slidesToShow' slides
                // Each slide is 100/slidesToShow percent wide
                // To show page N, we translate by N * 100 percent
                var translateX = -(index * 100);
                $track.css('transform', 'translateX(' + translateX + '%)');

                // Update dots
                $dots.removeClass('active');
                $dots.eq(index).addClass('active');
            }

            // Navigation
            $carousel.find('.agrfuxd-carousel-prev').on('click', function(e) {
                e.preventDefault();
                goToSlide(currentSlide - 1);
                resetAutoplay();
            });

            $carousel.find('.agrfuxd-carousel-next').on('click', function(e) {
                e.preventDefault();
                goToSlide(currentSlide + 1);
                resetAutoplay();
            });

            // Dots
            $dots.on('click', function(e) {
                e.preventDefault();
                goToSlide($(this).data('index'));
                resetAutoplay();
            });

            // Autoplay
            function startAutoplay() {
                if (autoplay && totalPages > 1) {
                    autoplayInterval = setInterval(function() {
                        goToSlide(currentSlide + 1);
                    }, speed);
                }
            }

            function stopAutoplay() {
                if (autoplayInterval) {
                    clearInterval(autoplayInterval);
                    autoplayInterval = null;
                }
            }

            function resetAutoplay() {
                stopAutoplay();
                startAutoplay();
            }

            // Touch/Swipe support
            var touchStartX = 0;
            var touchEndX = 0;

            $carousel.on('touchstart', function(e) {
                touchStartX = e.touches[0].clientX;
            });

            $carousel.on('touchend', function(e) {
                touchEndX = e.changedTouches[0].clientX;
                handleSwipe();
            });

            function handleSwipe() {
                var diff = touchStartX - touchEndX;
                if (Math.abs(diff) > 50) {
                    if (diff > 0) {
                        goToSlide(currentSlide + 1);
                    } else {
                        goToSlide(currentSlide - 1);
                    }
                    resetAutoplay();
                }
            }

            // Pause on hover
            $carousel.on('mouseenter', stopAutoplay);
            $carousel.on('mouseleave', startAutoplay);

            // Start
            startAutoplay();

            // Recalculate on window resize
            var resizeTimer;
            $(window).on('resize', function() {
                clearTimeout(resizeTimer);
                resizeTimer = setTimeout(function() {
                    setEqualHeight();
                }, 250);
            });
        });
    }

    /**
     * Initialize Lightboxes
     */
    function initLightboxes() {
        var currentGallery = null;
        var currentIndex = 0;
        var images = [];
        var scrollPosition = 0;
        var isLocked = false;

        // Disable Elementor's lightbox for our galleries
        $('.agrfuxd-lightbox-trigger').attr('data-elementor-open-lightbox', 'no');

        /**
         * Lock/unlock page scrolling.
         *
         * Locking only ever adds styles we own (a body class plus an inline
         * "top"), and unlocking only ever removes them. We never read the
         * computed overflow/position off <body> and write it back: on themes
         * that ship "body { overflow-x: hidden }" that round trip re-applies
         * "overflow: hidden" to the body after closing and leaves the page
         * unscrollable.
         */
        function lockScroll() {
            if (isLocked) {
                return;
            }
            isLocked = true;
            scrollPosition = $(window).scrollTop();
            $('body').addClass('agrfuxd-scroll-locked').css('top', -scrollPosition + 'px');
        }

        function unlockScroll() {
            if (!isLocked) {
                return;
            }
            isLocked = false;

            // Drop our own lock, plus any scroll lock Elementor's lightbox may
            // have applied on the same click before we stopped it.
            $('body')
                .removeClass('agrfuxd-scroll-locked elementor-lightbox-prevent-scroll dialog-prevent-scroll')
                .css({
                    'top': '',
                    'overflow': '',
                    'position': '',
                    'width': ''
                });

            $(window).scrollTop(scrollPosition);
        }

        // Open lightbox
        $(document).on('click', '.agrfuxd-lightbox-trigger', function(e) {
            e.preventDefault();
            e.stopPropagation(); // Prevent Elementor's lightbox
            e.stopImmediatePropagation(); // Stop all other handlers

            var $trigger = $(this);
            var galleryId = $trigger.data('gallery');

            // Collect the gallery's triggers only. A bare [data-gallery] match
            // also picks up the lightbox modal itself, which has no href - that
            // added a phantom slide at the end of the strip and made the counter
            // read one too high.
            images = [];
            $('a.agrfuxd-lightbox-trigger[data-gallery="' + galleryId + '"]').each(function() {
                images.push({
                    url: $(this).attr('href'),
                    title: $(this).find('img').attr('alt') || '',
                    caption: $(this).closest('figure').find('figcaption').text() || ''
                });
            });

            currentGallery = galleryId;
            openLightbox(parseInt($trigger.data('index'), 10) || 0);
        });

        function openLightbox(index) {
            var $lightbox = $('#' + currentGallery + '-lightbox');

            if (!$lightbox.length || !images.length) {
                return;
            }

            // Wrap around both ends
            if (index < 0) {
                index = images.length - 1;
            }
            if (index >= images.length) {
                index = 0;
            }

            var image = images[index];
            currentIndex = index;

            // Bind the load handler before setting src, and cover the case where
            // the browser serves the image from cache (or the src is unchanged)
            // and never fires "load" - without this the image stays at opacity 0.
            var $img = $lightbox.find('.agrfuxd-lightbox-image');
            $img.removeClass('is-loaded');
            $img.one('load', function() {
                $(this).addClass('is-loaded');
            });
            $img.attr('src', image.url).attr('alt', image.title);
            if ($img[0] && $img[0].complete) {
                $img.addClass('is-loaded');
            }

            $lightbox.find('.agrfuxd-lightbox-title').text(image.title);
            $lightbox.find('.agrfuxd-lightbox-caption').text(image.caption);
            $lightbox.find('.agrfuxd-lightbox-counter').text((index + 1) + ' / ' + images.length);

            // Update thumbnail active state
            $lightbox.find('.agrfuxd-lightbox-thumb').removeClass('is-active');
            $lightbox.find('.agrfuxd-lightbox-thumb').eq(index).addClass('is-active');

            // Arrows are pointless on a single-image gallery
            $lightbox.find('.agrfuxd-lightbox-nav').toggleClass('agrfuxd-is-hidden', images.length < 2);

            if (!$lightbox.hasClass('is-open')) {
                $lightbox.attr('aria-hidden', 'false').addClass('is-open');
                lockScroll();
            }
        }

        function closeLightbox() {
            $('.agrfuxd-lightbox').attr('aria-hidden', 'true').removeClass('is-open');
            unlockScroll();
            currentGallery = null;
            images = [];
        }

        // Close lightbox
        $(document).on('click', '.agrfuxd-lightbox-close, .agrfuxd-lightbox-overlay', function(e) {
            e.preventDefault();
            closeLightbox();
        });

        // Navigation
        $(document).on('click', '.agrfuxd-lightbox-prev', function(e) {
            e.preventDefault();
            openLightbox(currentIndex - 1);
        });

        $(document).on('click', '.agrfuxd-lightbox-next', function(e) {
            e.preventDefault();
            openLightbox(currentIndex + 1);
        });

        // Thumbnail navigation
        $(document).on('click', '.agrfuxd-lightbox-thumb', function(e) {
            e.preventDefault();
            openLightbox(parseInt($(this).data('index'), 10) || 0);
        });

        // Keyboard navigation
        $(document).on('keydown', function(e) {
            if ($('.agrfuxd-lightbox.is-open').length) {
                if (e.key === 'Escape' || e.keyCode === 27) {
                    e.preventDefault();
                    closeLightbox();
                }
                if (e.key === 'ArrowLeft' || e.keyCode === 37) {
                    e.preventDefault();
                    openLightbox(currentIndex - 1);
                }
                if (e.key === 'ArrowRight' || e.keyCode === 39) {
                    e.preventDefault();
                    openLightbox(currentIndex + 1);
                }
            }
        });
    }

    /**
     * Initialize Accordions
     */
    function initAccordions() {
        $(document).on('click', '.agrfuxd-accordion-header', function() {
            var $header = $(this);
            var $item = $header.parent();
            var $accordion = $item.parent();
            var multiple = $accordion.data('multiple') !== false;

            if (!multiple) {
                $accordion.find('.agrfuxd-accordion-item').not($item).removeClass('active');
                $accordion.find('.agrfuxd-accordion-content').not($header.next()).slideUp(300);
            }

            $item.toggleClass('active');
            $header.next().slideToggle(300);
        });
    }

    /**
     * Initialize Tabs
     */
    function initTabs() {
        $(document).on('click', '.agrfuxd-tab-button', function(e) {
            e.preventDefault();

            var $button = $(this);
            var $tabs = $button.closest('.agrfuxd-tabs');
            var index = $button.index();

            $tabs.find('.agrfuxd-tab-button').removeClass('active');
            $button.addClass('active');

            $tabs.find('.agrfuxd-tab-panel').removeClass('active');
            $tabs.find('.agrfuxd-tab-panel').eq(index).addClass('active');
        });
    }

    /**
     * Initialize Masonry
     */
    function initMasonry() {
        if (typeof $.fn.masonry !== 'function') {
            // Fallback to CSS grid if Masonry not available
            $('.agrfuxd-masonry').css({
                'display': 'grid',
                'grid-template-columns': 'repeat(auto-fill, minmax(250px, 1fr))',
                'grid-gap': '15px'
            });
            return;
        }

        $('.agrfuxd-masonry').each(function() {
            var $masonry = $(this);

            // Wait for images to load
            $masonry.imagesLoaded(function() {
                $masonry.masonry({
                    itemSelector: '.agrfuxd-masonry-item',
                    columnWidth: '.agrfuxd-masonry-item',
                    percentPosition: true,
                    transitionDuration: '0.3s'
                });
            });
        });
    }

})(jQuery);
