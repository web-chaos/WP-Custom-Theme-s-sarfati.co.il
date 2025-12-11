(function($) {

        var Defaults = $.fn.select2.amd.require('select2/defaults');

        $.extend(Defaults.defaults, {
            dropdownPosition: 'auto'
        });

        var AttachBody = $.fn.select2.amd.require('select2/dropdown/attachBody');

        var _positionDropdown = AttachBody.prototype._positionDropdown;

        AttachBody.prototype._positionDropdown = function() {

            var $window = $(window);

            var isCurrentlyAbove = this.$dropdown.hasClass('select2-dropdown--above');
            var isCurrentlyBelow = this.$dropdown.hasClass('select2-dropdown--below');

            var newDirection = null;

            var offset = this.$container.offset();

            offset.bottom = offset.top + this.$container.outerHeight(false);

            var container = {
                height: this.$container.outerHeight(false)
            };

            container.top = offset.top;
            container.bottom = offset.top + container.height;

            var dropdown = {
                height: this.$dropdown.outerHeight(false)
            };

            var viewport = {
                top: $window.scrollTop(),
                bottom: $window.scrollTop() + $window.height()
            };

            var enoughRoomAbove = viewport.top < (offset.top - dropdown.height);
            var enoughRoomBelow = viewport.bottom > (offset.bottom + dropdown.height);

            var css = {
                left: offset.left,
                top: container.bottom
            };

            // Determine what the parent element is to use for calciulating the offset
            var $offsetParent = this.$dropdownParent;

            // For statically positoned elements, we need to get the element
            // that is determining the offset
            if ($offsetParent.css('position') === 'static') {
                $offsetParent = $offsetParent.offsetParent();
            }

            var parentOffset = $offsetParent.offset();

            css.top -= parentOffset.top
            css.left -= parentOffset.left;

            var dropdownPositionOption = this.options.get('dropdownPosition');

            if (dropdownPositionOption === 'above' || dropdownPositionOption === 'below') {
                newDirection = dropdownPositionOption;
            } else {

                if (!isCurrentlyAbove && !isCurrentlyBelow) {
                    newDirection = 'below';
                }

                if (!enoughRoomBelow && enoughRoomAbove && !isCurrentlyAbove) {
                    newDirection = 'above';
                } else if (!enoughRoomAbove && enoughRoomBelow && isCurrentlyAbove) {
                    newDirection = 'below';
                }

            }

            if (newDirection == 'above' ||
                (isCurrentlyAbove && newDirection !== 'below')) {
                css.top = container.top - parentOffset.top - dropdown.height;
            }

            if (newDirection != null) {
                this.$dropdown
                    .removeClass('select2-dropdown--below select2-dropdown--above')
                    .addClass('select2-dropdown--' + newDirection);
                this.$container
                    .removeClass('select2-container--below select2-container--above')
                    .addClass('select2-container--' + newDirection);
            }

            this.$dropdownContainer.css(css);

        };

    })(window.jQuery);


jQuery(document).ready(function($){
	console.log('DOMContentLoaded');

    // var gallerylinks = document.querySelectorAll('.article-content_gallery .swiper-slide a');
    // gallerylinks.forEach(function(link) {
    //     var fancyboxValue = link.getAttribute('data-fancybox');
    //     if (fancyboxValue) {
    //         console.log(fancyboxValue)
    //         Fancybox.bind('[data-fancybox="' + fancyboxValue + '"]', {
    //             Toolbar: {
    //                 display: {
    //                     left: [],
    //                     middle: ['prev', 'infobar', 'next'],
    //                     right: ['close'],
    //                 },
    //             },
    //         }) 
    //     }
    // });

       

    // $('[data-fancybox="gallery0"]').fancybox({
	// 		buttons: [
	// 			// "slideShow",
	// 			// "thumbs",
	// 			// "zoom",
	// 			// "fullScreen",
	// 			// "share",
	// 			'close',
	// 		],
	// 		loop: false,
	// 		protect: true,
	// 	})


    // var gallerylinks = document.querySelectorAll('.article-content_gallery .swiper-slide a');
    // gallerylinks.forEach(function(link) {
    //     var fancyboxValue = link.getAttribute('data-fancybox');
    //     if (fancyboxValue) {
    //          $('[data-fancybox="' + fancyboxValue + '"]').fancybox({
    //     		buttons: [
    //     			// "slideShow",
    //     			// "thumbs",
    //     			// "zoom",
    //     			// "fullScreen",
    //     			// "share",
    //     			'close',
    //     		],
    //     		loop: false,
    //     		protect: true,
    //     	})
    //     }
    // });



    document.addEventListener( 'wpcf7invalid', function( event ) {
        setTimeout( function() {
            $('.wpcf7-not-valid').eq(0).focus();
        }, 100);
    }, false );

        $(".single-post__scroll").click(function (e){
            e.preventDefault();

            var href = $(this).attr( 'href' );
            var header = $('.header').outerHeight();
            $('html, body').animate({
                scrollTop: $(href).offset().top - header
            }, 1000);
        });


    const section = $("section");
    const nav = $(".menu");
    const navHeight = nav.outerHeight(); // получаем высоту навигации
    const obj = document.querySelectorAll('.statistics__column-count');
    // window.addEventListener("orientationchange", () => {
    //     navHeight = nav.outerHeight();
    // }, false);

    function animateValue(obj, start, end, duration) {
      let startTimestamp = null;
      const step = (timestamp) => {
        if (!startTimestamp) startTimestamp = timestamp;
        const progress = Math.min((timestamp - startTimestamp) / duration, 1);
        obj.innerHTML = Math.floor(progress * (end - start) + start);
        if (progress < 1) {
          window.requestAnimationFrame(step);
        }
      };
      window.requestAnimationFrame(step);
    }

    

    $(window).on("scroll", () => {
        if ( $(this).innerWidth() < 1199 ){
            const position = $(this).scrollTop();
            section.each(function () {
                const top = $(this).offset().top - navHeight,
                      bottom = top + $(this).outerHeight();
                if ( position >= top && position <= bottom && $(this).hasClass("statistics-section") ) {

                    function sarfati_couter(selector) {
                        $(selector).each(function () {
                            $(this).prop('Counter',0).animate({
                                // Counter: $(this).text()
                                Counter: $(this).parent().data('counter')
                            }, {
                                duration: 1500,
                                easing: 'swing',
                                step: function (now) {
                                    $(this).text(Math.ceil(now).toString().replace(/(\d)(?=(\d\d\d)+(?!\d))/g, "$1,"));
                                }
                            });
                        });
                    }

                    sarfati_couter('.count');

                    // if( !$('body').hasClass('safari') ) {
                    //     $(this).addClass("active");
                    // } else {
                    //     obj.forEach( (item) => {
                    //         if( item.dataset.user && parseInt(item.children[0].lastChild.textContent) == 0 ) animateValue(item.children[0].lastChild, 0, item.dataset.user, 1500);
                    //         if( item.dataset.exp && parseInt(item.children[0].lastChild.textContent) == 0 ) animateValue(item.children[0].lastChild, 0, item.dataset.exp, 1500);
                    //         if( item.dataset.proj && parseInt(item.children[0].lastChild.textContent) == 0 ) animateValue(item.children[0].lastChild, 0, item.dataset.proj, 1500);
                    //         if( item.dataset.apart && parseInt(item.children[0].lastChild.textContent) == 0 ) animateValue(item.children[0].lastChild, 0, item.dataset.apart, 1500);
                    //     } );
                    // }

                }
            });
        }
    });

    if( $('.single-page__twocolumns--inner').length > 0 ){
        $(".single-page__twocolumns--more").click(function () {
            if($(".single-page__twocolumns--inner").hasClass("open")) {
                $(this).find('span').text("קראו עוד");
                $(this).removeClass('open');
            } else {
                $(this).find('span').text("סגירה");
                $(this).addClass('open');
            }

            $(".single-page__twocolumns--inner").toggleClass("open");
        });
    }




    $('.menu .sub-menu a').click(function(event) {
        var id = $(this).attr("href").split('#');
        if( id[1] ){
            var offset = 100;
            var target = $('#' + id[1]).offset().top - offset;
            $('html, body').animate({scrollTop:target}, 1000);
            $('.hamburger').removeClass('on');
            $('.overlay').removeClass('open');
            $('.mobile-menu').removeClass('open');
            $('body').removeClass('hidden');
            event.preventDefault();
        }
    });



// setTimeout( function(){

//                         var myHash = location.hash;

//                         console.log(location.hash);

//                         location.hash = '';

//                         if(myHash[1] != undefined ){ 

//                             $('html, body').animate({ scrollTop: $(myHash[1]).offset().top - 100}, 1000);

//                         };

//                     }, 1000 );  







    $(window).on('load', function(){
    var hash = location.hash;
    if(hash != '' && !$('body').hasClass('home') ){
        setTimeout( function(){
            $('html, body').animate({ scrollTop: $(hash).offset().top}, 1000);
            location.hash = '';
        }, 1000 );
       }
    });

    function scrollBtn(){
        var btn = $('.scroll-up');
        btn.removeClass('active');
        if ( $(this).scrollTop() > 250 ){
            btn.addClass('active')
        }   
    }


    $('.scroll-up').click(function() {
        $('html, body').animate({scrollTop: 0},500);
        return false;
    });



    jQuery(window).scroll(scrollBtn);



    $( window ).scroll(function(){

        let headerWidth = $('.header').outerHeight();

        if ( $(window).scrollTop() >= headerWidth ) {

            $('.header').addClass('sticky');

        } else {

            $('.header').removeClass('sticky');

        }

    });





    // $(document).on( 'click', '.project-section__form a', function(e){
    //     e.preventDefault();
    //     $(this).parent().toggleClass( 'open' );
    //     $('body').toggleClass( 'hiddenn' );
    // } );

    $(document).on('click', '.project-section__form a', function (e) {
        e.preventDefault()
        var $parent = $(this).parent()
        var isOpen = $parent.toggleClass('open').hasClass('open')

        var isHidden = isOpen ? false : true
        var tabindex = isOpen ? '0' : '-1'

		$(this).attr('aria-expanded', isOpen)
        $('body').toggleClass('hiddenn')

        $('.project-section__form form.wpcf7-form').attr('aria-hidden', isHidden)

        $('.project-section__form form.wpcf7-form input').attr('tabindex', tabindex)
    })

    setTimeout(function() {
        var checkboxesProjectFormCheckbox = document.querySelectorAll(
            '.project-section__form input[type="checkbox"]'
        )
        if (checkboxesProjectFormCheckbox.length > 0) {
            checkboxesProjectFormCheckbox.forEach(function (checkbox) {
                checkbox.setAttribute('role', 'checkbox')
                checkbox.setAttribute('aria-checked', 'false')
            })
        }


        var checkboxesProjectForm = document.querySelector('.project-section__form form.wpcf7-form');

        if (checkboxesProjectForm) {
            checkboxesProjectForm.setAttribute('aria-hidden', 'true')
            var checkboxesProjectFormInputs = checkboxesProjectForm.querySelectorAll('input')
            checkboxesProjectFormInputs.forEach(function(input) {
                input.setAttribute('tabindex', '-1');
            });
        }

        var checkboxChange = document.querySelector('.project-section__form input[type="checkbox"]');
        if (checkboxChange) {
            checkboxChange.setAttribute('aria-checked', checkboxChange.checked)
            checkboxChange.addEventListener('change', function() {
                checkboxChange.setAttribute('aria-checked', checkboxChange.checked);
            });
        }
    },3500);


    setTimeout(function () {
        var checkboxesFormCheckbox = document.querySelectorAll(
            'form.wpcf7-form input[type="checkbox"]'
        )

        if (checkboxesFormCheckbox.length > 0) {

            checkboxesFormCheckbox.forEach(function (checkbox) {
                checkbox.setAttribute('role', 'checkbox')
                checkbox.setAttribute('aria-checked', 'false')
                checkbox.setAttribute('tabindex', '0')
            })

            document.addEventListener('change', function (event) {
                if (event.target.matches('form.wpcf7-form input[type="checkbox"]')) {
                    var checkbox = event.target
                    if (checkbox.checked) {
                        checkbox.setAttribute('aria-checked', 'true')
                        checkbox.setAttribute('tabindex', '-1')
                    } else {
                        checkbox.setAttribute('aria-checked', 'false')
                        checkbox.setAttribute('tabindex', '0')
                    }
                }
            })
        }
    }, 3500)



    $(document).on( 'click', '.hamburger', function(e){

        e.preventDefault();



        $('.overlay').addClass('open');

        $('.mobile-menu').addClass('open');

        $('body').addClass('hidden');

    } );



    $(document).on( 'click', '.overlay, .hamburger-close', function(e){

        e.preventDefault();



        $('.hamburger').removeClass('on');

        $('.overlay').removeClass('open');

        $('.mobile-menu').removeClass('open');

        $('body').removeClass('hidden');

    } );



    $('.mobile-menu .menu > li > a').click(function(e) {

        if ($(this).attr('href') === '#') {

            e.preventDefault();

            $('.mobile-menu .sub-menu').slideUp();



            $(this).next().find( '.submenumob-image' ).remove();

            $(this).next().append( '<div class="submenumob-image"><img src="' + $(this).next().find('li:first-child a').data('image') + '" /></div>' );

            

            console.log($(this).next().find('li:first-child a').data('image'));

            // console.log($(this).find('.sub-menu > li:first-child a').data('image'));

            $(this).next().slideToggle();

        }

    });



    if( $('#fullpage').length > 0 ){

        // var attached = false;

        // fullPageIntroInit();

        // $(window).resize( function() {

        //     fullPageIntroInit();

        // });

    }





    // $(window).on('resize', function() {

    //     console.log("resize");

    //     if ($(window).width() <= 1199) {

    //         console.log("not fullpage");

    //         $.fn.fullpage.destroy('all');

    //     }

    //     if ($(window).width() > 1200) {

    //         console.log("fullpage");

    //         fullPageIntroInit();

    //     }

    // });

  

    

        



    

        

    function fullPageIntroInit(){

        if( $(this).width() > 1199 ) {

            if(!attached){



                if( $('#fullpage').length > 0 ){

                    $('#fullpage').fullpage({

                        // autoScrolling: !0,

                        autoScrolling:true,

                        anchors: ['firstPage', 'secondPage', 'thirdPage', 'fourthPage', 'fifthPage', 'sixPage', 'sevenPage', 'eightPage', 'footer'],
                        navigation: true,
                        navigationPosition: 'right',

                        // menu: '#menu',

                        scrollOverflow: false,

                        scrollingSpeed: 1000,

                        responsiveWidth: 1200,

                        // responsiveWidth: 992,

                        licenseKey: 'DAE1DA86-A52B47C9-B3C303FF-AD6AA5DE',

                        onLeave: function(origin, destination, direction) {

                            // console.log(destination.isFirst);

                            // console.log(destination);



                            if ( !destination.isFirst ) {

                                $('.header').addClass('sticky');

                                const video = document.getElementsByTagName('video')[0];
                                if (video) {
                                    if (!video.hasAttribute('pause')) {
                                        document.getElementsByTagName('video')[0].play();
                                    } 
                                }

                                

                            } else {

                                $('.header').removeClass('sticky');
                                const video = document.getElementsByTagName('video')[0]
                                if (video) {
                                    if (!video.hasAttribute('pause')) {
                                        document.getElementsByTagName('video')[0].play()
                                    }
                                }
                                // document.getElementsByTagName('video')[0].play();

                            }



                            // if ( $('body').hasClass('safari') && destination.index === 2 ) {
                            if ( destination.index === 2 ) {

                                // obj.forEach( (item) => {
                                //     if( item.dataset.user && parseInt(item.children[0].lastChild.textContent) == 0 ) animateValue(item.children[0].lastChild, 0, item.dataset.user, 1500);
                                //     if( item.dataset.exp && parseInt(item.children[0].lastChild.textContent) == 0 ) animateValue(item.children[0].lastChild, 0, item.dataset.exp, 1500);
                                //     if( item.dataset.proj && parseInt(item.children[0].lastChild.textContent) == 0 ) animateValue(item.children[0].lastChild, 0, item.dataset.proj, 1500);
                                //     if( item.dataset.apart && parseInt(item.children[0].lastChild.textContent) == 0 ) animateValue(item.children[0].lastChild, 0, item.dataset.apart, 1500);
                                // } );

                                function sarfati_couter(selector) {
                                    $(selector).each(function () {
                                        $(this).prop('Counter',0).animate({
                                            Counter: $(this).parent().data('counter')
                                        }, {
                                            duration: 1500,
                                            easing: 'swing',
                                            step: function (now) {
                                                $(this).text(Math.ceil(now).toString().replace(/(\d)(?=(\d\d\d)+(?!\d))/g, "$1,"));
                                            }
                                        });
                                    });
                                }

                                sarfati_couter('.count');

                            }

                            if ( destination.index === 6 ) {

                                document.querySelector('.home-quote__image video').play();

                            }



                        },
                        afterRender: function(){
                            var menuLinks = document.querySelectorAll('#fp-nav a');
                            var sections = document.querySelectorAll('#fullpage > section');

                            if (menuLinks.length === sections.length) {
                                sections.forEach(function(section, index) {
                                    var ariaLabel = section.getAttribute('data-aria-label');
                                    var menuLink = menuLinks[index];
                                    menuLink.setAttribute('aria-label', ariaLabel);
                                });
                            }
                            console.log("The resulting DOM structure is ready");
                        },

                    });

                }

                attached = true;

            }

        } else {

            if(attached){

                attached = false;

                $.fn.fullpage.destroy('all');

            }

        }

    }

    

    if ( $('.section-home').length > 0 ) {

        $('body').css('overflow', 'hidden');

        $('.header.header__front').css('opacity', '0');

        $('.sticky-contact').css('opacity', '0');

        setTimeout(() => {

            window.scrollTo(0, 0);



            let ww = window.innerWidth;

            if( ww > 1200 ){

                // $.fn.fullpage.setAllowScrolling(false);

            }

        }, 500)



        setTimeout(() => {

            $('body').css('overflow', '');

            $('.header.header__front').css('opacity', '1');

            $('.sticky-contact').css('opacity', '1');

            

            let ww = window.innerWidth;

            if( ww > 1200 ){

                // $.fn.fullpage.setAllowScrolling(true);

            }



            document.getElementsByTagName('video')[0].play();



        }, 1000);



        document.getElementsByTagName('video')[0].onended = function () {

            this.load();

            this.play();

        };

    }



    
 var isRTL = $('html').attr('dir') === 'rtl';


    if( $('.post__section .post-grid').length > 0 ){


       

        $('.post__section .post-grid').slick({


            infinite: true,
            autoplay: true,
            autoplaySpeed: 2500,
			pauseOnHover:false,

            slidesToShow: 4,

            slidesToScroll: 1,

            rtl: isRTL,

            dots: false,

            arrows: true,
            prevArrow:'<button type="button" class="slick-prev"><svg xmlns="http://www.w3.org/2000/svg" width="45.414" height="38.415" viewBox="0 0 45.414 38.415"><g transform="translate(44 1.414) rotate(90)"><line y1="41.517" transform="translate(17.793 1.483)" fill="none" stroke="#fff" stroke-linecap="square" stroke-width="2"/><line x1="17.793" y1="17.793" transform="translate(17.793)" fill="none" stroke="#fff" stroke-linecap="square" stroke-width="2"/><line y1="17.793" x2="17.793" fill="none" stroke="#fff" stroke-linecap="square" stroke-width="2"/></g></svg></button>',
            nextArrow: '<button type="button" class="slick-next"><svg xmlns="http://www.w3.org/2000/svg" width="45.414" height="38.415" viewBox="0 0 45.414 38.415"><g transform="translate(44.414 1.414) rotate(90)"><line y2="41.517" transform="translate(17.793 0)" fill="none" stroke="#fff" stroke-linecap="square" stroke-width="2"/><line x1="17.793" y2="17.793" transform="translate(17.793 25.207)" fill="none" stroke="#fff" stroke-linecap="square" stroke-width="2"/><line x2="17.793" y2="17.793" transform="translate(0 25.207)" fill="none" stroke="#fff" stroke-linecap="square" stroke-width="2"/></g></svg></button>',
            responsive: [

                {

                    breakpoint: 993,

                    settings: {

                        slidesToShow: 3,

                        slidesToScroll: 1,

                        centerMode: true,

                    }

                },

                {

                    breakpoint: 700,

                    settings: {

                        slidesToShow: 2,

                        slidesToScroll: 1,

                        centerMode: true,

                    }

                },

                {

                    breakpoint: 576,

                    settings: {

                        slidesToShow: 1,

                        slidesToScroll: 1,
centerPadding:'60px',
                        centerMode: true,

                    }

                },

                {

                    breakpoint: 380,

                    infinite: true,
centerPadding:'20px',
                    settings: {

                        slidesToShow: 1,

                        slidesToScroll: 1,

                        centerMode: true,

                    }

                },
                {

                    breakpoint: 300,

                    infinite: true,
centerPadding:'20px',
                    settings: {

                        slidesToShow: 1,

                        slidesToScroll: 1,

                        centerMode: true,

                    }

                }

            ]

        });

    }







    if( $('.js-slick-three-desc.additional-gallery').length > 0 ){
        $('.js-slick-three-desc.additional-gallery').slick({
            infinite: true,
            autoplay: false,
            autoplaySpeed: 2500,
            pauseOnHover:false,
            slidesToShow: 1,
            slidesToScroll: 1,
            rtl: isRTL,
            dots: true,
            swipe: false,
            arrows: true,
            prevArrow:'<button type="button" class="slick-prev"><svg xmlns="http://www.w3.org/2000/svg" width="45.414" height="38.415" viewBox="0 0 45.414 38.415"><g transform="translate(44 1.414) rotate(90)"><line y1="41.517" transform="translate(17.793 1.483)" fill="none" stroke="#fff" stroke-linecap="square" stroke-width="2"/><line x1="17.793" y1="17.793" transform="translate(17.793)" fill="none" stroke="#fff" stroke-linecap="square" stroke-width="2"/><line y1="17.793" x2="17.793" fill="none" stroke="#fff" stroke-linecap="square" stroke-width="2"/></g></svg></button>',
            nextArrow: '<button type="button" class="slick-next"><svg xmlns="http://www.w3.org/2000/svg" width="45.414" height="38.415" viewBox="0 0 45.414 38.415"><g transform="translate(44.414 1.414) rotate(90)"><line y2="41.517" transform="translate(17.793 0)" fill="none" stroke="#fff" stroke-linecap="square" stroke-width="2"/><line x1="17.793" y2="17.793" transform="translate(17.793 25.207)" fill="none" stroke="#fff" stroke-linecap="square" stroke-width="2"/><line x2="17.793" y2="17.793" transform="translate(0 25.207)" fill="none" stroke="#fff" stroke-linecap="square" stroke-width="2"/></g></svg></button>',
        });

         $('.js-slick-three-mob.additional-gallery__mobile').slick({
            infinite: true,
            autoplay: false,
            autoplaySpeed: 2500,
            pauseOnHover:false,
            slidesToShow: 1,
            slidesToScroll: 1,
            rtl: isRTL,
            arrows: true,
            prevArrow:'<button type="button" class="slick-prev"><svg xmlns="http://www.w3.org/2000/svg" width="45.414" height="38.415" viewBox="0 0 45.414 38.415"><g transform="translate(44 1.414) rotate(90)"><line y1="41.517" transform="translate(17.793 1.483)" fill="none" stroke="#fff" stroke-linecap="square" stroke-width="2"/><line x1="17.793" y1="17.793" transform="translate(17.793)" fill="none" stroke="#fff" stroke-linecap="square" stroke-width="2"/><line y1="17.793" x2="17.793" fill="none" stroke="#fff" stroke-linecap="square" stroke-width="2"/></g></svg></button>',
            nextArrow: '<button type="button" class="slick-next"><svg xmlns="http://www.w3.org/2000/svg" width="45.414" height="38.415" viewBox="0 0 45.414 38.415"><g transform="translate(44.414 1.414) rotate(90)"><line y2="41.517" transform="translate(17.793 0)" fill="none" stroke="#fff" stroke-linecap="square" stroke-width="2"/><line x1="17.793" y2="17.793" transform="translate(17.793 25.207)" fill="none" stroke="#fff" stroke-linecap="square" stroke-width="2"/><line x2="17.793" y2="17.793" transform="translate(0 25.207)" fill="none" stroke="#fff" stroke-linecap="square" stroke-width="2"/></g></svg></button>',
            centerMode: true,
        });
    }

    if( $('.js-slick-three-desc').length > 0 ){

        $('.js-slick-three-desc:not(.additional-gallery)').slick({
            infinite: false,
            autoplay: true,
            autoplaySpeed: 2500,
            pauseOnHover:false,
            slidesToShow: 1,
            slidesToScroll: 1,
            rtl: isRTL,
            dots: true,
            swipe: false,
            arrows: true,
            prevArrow:'<button type="button" class="slick-prev"><svg xmlns="http://www.w3.org/2000/svg" width="45.414" height="38.415" viewBox="0 0 45.414 38.415"><g transform="translate(44 1.414) rotate(90)"><line y1="41.517" transform="translate(17.793 1.483)" fill="none" stroke="#fff" stroke-linecap="square" stroke-width="2"/><line x1="17.793" y1="17.793" transform="translate(17.793)" fill="none" stroke="#fff" stroke-linecap="square" stroke-width="2"/><line y1="17.793" x2="17.793" fill="none" stroke="#fff" stroke-linecap="square" stroke-width="2"/></g></svg></button>',
            nextArrow: '<button type="button" class="slick-next"><svg xmlns="http://www.w3.org/2000/svg" width="45.414" height="38.415" viewBox="0 0 45.414 38.415"><g transform="translate(44.414 1.414) rotate(90)"><line y2="41.517" transform="translate(17.793 0)" fill="none" stroke="#fff" stroke-linecap="square" stroke-width="2"/><line x1="17.793" y2="17.793" transform="translate(17.793 25.207)" fill="none" stroke="#fff" stroke-linecap="square" stroke-width="2"/><line x2="17.793" y2="17.793" transform="translate(0 25.207)" fill="none" stroke="#fff" stroke-linecap="square" stroke-width="2"/></g></svg></button>',

        });

        const $slickItems = $('body:not(.home) .js-slick-three-desc .col .item');
        $slickItems.hover(function(){
            const $items = $(this).parents('.col').find('.item');
            $items.removeClass('active');
            $(this).addClass('active');
        }, function(){ });


        $('.js-slick-three-mob:not(.additional-gallery__mobile)').slick({
            infinite: false,
            autoplay: true,
            autoplaySpeed: 2500,
            pauseOnHover:false,
            slidesToShow: 1,
            slidesToScroll: 1,
            rtl: isRTL,
            arrows: true,
            prevArrow:'<button type="button" class="slick-prev"><svg xmlns="http://www.w3.org/2000/svg" width="45.414" height="38.415" viewBox="0 0 45.414 38.415"><g transform="translate(44 1.414) rotate(90)"><line y1="41.517" transform="translate(17.793 1.483)" fill="none" stroke="#fff" stroke-linecap="square" stroke-width="2"/><line x1="17.793" y1="17.793" transform="translate(17.793)" fill="none" stroke="#fff" stroke-linecap="square" stroke-width="2"/><line y1="17.793" x2="17.793" fill="none" stroke="#fff" stroke-linecap="square" stroke-width="2"/></g></svg></button>',
            nextArrow: '<button type="button" class="slick-next"><svg xmlns="http://www.w3.org/2000/svg" width="45.414" height="38.415" viewBox="0 0 45.414 38.415"><g transform="translate(44.414 1.414) rotate(90)"><line y2="41.517" transform="translate(17.793 0)" fill="none" stroke="#fff" stroke-linecap="square" stroke-width="2"/><line x1="17.793" y2="17.793" transform="translate(17.793 25.207)" fill="none" stroke="#fff" stroke-linecap="square" stroke-width="2"/><line x2="17.793" y2="17.793" transform="translate(0 25.207)" fill="none" stroke="#fff" stroke-linecap="square" stroke-width="2"/></g></svg></button>',
            centerMode: true,
        });

    }

    



    $(document).on( 'click', '.homescreen__button', function(e){

        e.preventDefault();

       /* if ( $(window).innerWidth() > 1199 ){
            fullpage_api.moveTo(2);
        } else {
            $('html, body').animate({
                scrollTop: $("#project-section").offset().top
            }, 1000);
        }*/
		
		$('html, body').animate({
                scrollTop: $("#project-section").offset().top
            }, 1000);

        

    } );



	



    // if( $('.single-post__slider').length > 0 ){

    //     var spSlider = new Swiper('.single-post__slider', {

    //         loop: true,

    //         // centeredSlides: true,

    //         slidesPerView: 'auto',

    //         speed: 700,

    //         mousewheel: false,

    //         grabCursor: true,

    //         pagination: {

    //             el: '.swiper-pagination',

    //             type: 'bullets',

    //             clickable: true

    //         },

    //         spaceBetween : 20,

    //         breakpoints :{

    //             768:{

    //                 spaceBetweenSlides: 20

    //             }

    //         },

    //     });

    // }

    

    if( $('.recommendations__slider').length > 0 ){

        var recSlider = new Swiper('.recommendations__slider', {

            // loop: true,

            slidesPerView: 2,
            autoplay: {
            delay: 2500,
				disableOnInteraction: false,
                pauseOnMouseEnter: false,
            },

            speed: 700,

            mousewheel: false,

            grabCursor: true,

            navigation: {

                nextEl: '.swiper-button-next',

                prevEl: '.swiper-button-prev',

            },
            a11y: {
                prevSlideMessage: 'שקופית קודמת',
                nextSlideMessage: 'שקופית הבאה',
                slideRole: false,
                slideLabelMessage: false
            },

            spaceBetween : 16,

            breakpoints :{

                769:{

                    spaceBetween: 16,

                    slidesPerView: 2,

                },

                200:{

                    slidesPerView: 1,

                    spaceBetween: 16

                }

            },

        });

    }

    if( $('.urban_why_choose_us__slider').length > 0 ){

        var recSlider = new Swiper('.urban_why_choose_us__slider', {

            // loop: true,
            slidesPerView: 3,
            autoplay: {
            delay: 2500,
                disableOnInteraction: false,
                pauseOnMouseEnter: false,
            },

            speed: 700,

            mousewheel: false,

            grabCursor: true,

            navigation: {

                nextEl: '.swiper-button-next',

                prevEl: '.swiper-button-prev',

            },
            a11y: {
                prevSlideMessage: 'שקופית קודמת',
                nextSlideMessage: 'שקופית הבאה',
                slideRole: false,
                slideLabelMessage: false
            },

            spaceBetween : 16,

            breakpoints :{
                1200:{

                    spaceBetween: 16,

                    slidesPerView: 3,

                },

                769:{

                    spaceBetween: 16,

                    slidesPerView: 2,

                },

                300:{

                    slidesPerView: 1,

                    spaceBetween: 16

                }

            },

        });

    }



    if( $('#additional-gallery').length > 0 ){

        var additionalGallery = new Swiper('#additional-gallery', {

            // loop: true,

            slidesPerView: 3,

            speed: 700,
            autoplay: {
            delay: 2500,
				disableOnInteraction: false,
    pauseOnMouseEnter: false,
          },

            mousewheel: false,

            grabCursor: true,
            navigation: {

                nextEl: '.swiper-button-next',

                prevEl: '.swiper-button-prev',

            },
            a11y: {
                prevSlideMessage: 'שקופית קודמת',
                nextSlideMessage: 'שקופית הבאה',
                slideRole: false,
                slideLabelMessage: false
            },

            pagination: {

                el: '.swiper-pagination',

                type: 'bullets',

                clickable: true,
                renderBullet: function (index, className) {
                    return `<span class="${className}" aria-label="מעבר  לשקיפות  ${
                        index + 1
                    }"></span>`
                },

            },

            spaceBetween : 15,

        });

    }


    if( $('.promo__slider').length > 0 ){
        function updSwiperPagination() {
            this.el.querySelector(".promo__swiper-counter").innerHTML = '<span class="count">' + (this.realIndex + 1) + '</span>/<span class="total">' + this.el.querySelectorAll(".swiper-slide").length + "</span>";
        }

        var promo__slider = new Swiper('.promo__slider', {
            // loop: true,
            slidesPerView:1,
            speed: 700,
            // autoplay: {
            //     delay: 2500,
            //     disableOnInteraction: false,
            //     pauseOnMouseEnter: false,
            // },
            mousewheel: false,
            grabCursor: true,
            navigation: {
                nextEl: '.swiper-button-next',
                prevEl: '.swiper-button-prev',
            },
            a11y: {
                prevSlideMessage: 'שקופית קודמת',
                nextSlideMessage: 'שקופית הבאה',
                slideRole: false,
                slideLabelMessage: false
            },
            on: {
                init: updSwiperPagination,
                slideChange: updSwiperPagination
            },
            spaceBetween : 0,
        });
    }


    if( $('#single-project__mainslider').length > 0 ){

        function updSwiperNumericPagination() {

            this.el.querySelector(".swiper-counter").innerHTML = '<span class="count">' + (this.realIndex + 1) + '</span>/<span class="total">' + this.el.querySelectorAll(".swiper-slide").length + "</span>";

        }



        var project__mainslider = new Swiper('#single-project__mainslider', {

            // loop: true,

            slidesPerView:1,

            speed: 700,
            autoplay: {
            delay: 2500,
				disableOnInteraction: false,
                pauseOnMouseEnter: false,
            },

            mousewheel: false,

            grabCursor: true,

            navigation: {

                nextEl: '.swiper-button-next',

                prevEl: '.swiper-button-prev',

            },
            a11y: {
                prevSlideMessage: 'שקופית קודמת',
                nextSlideMessage: 'שקופית הבאה',
                slideRole: false,
                slideLabelMessage: false
            },

            on: {

                init: updSwiperNumericPagination,

                slideChange: updSwiperNumericPagination

            },

            spaceBetween : 0,

            breakpoints :{

                768:{

                    spaceBetweenSlides: 16

                }

            },

        });

    }





    if( $('#content_gallery').length > 0 ){

        var content_gallery = new Swiper('#content_gallery', {

            // loop: true,

            slidesPerView: 1,

            speed: 700,
            autoplay: {
            delay: 2500,
				disableOnInteraction: false,
                pauseOnMouseEnter: false,
            },
            navigation: {
                nextEl: '.swiper-button-next',
                prevEl: '.swiper-button-prev',
            },
            a11y: {
                prevSlideMessage: 'שקופית קודמת',
                nextSlideMessage: 'שקופית הבאה',
                slideRole: false,
                slideLabelMessage: false
            },

            mousewheel: false,

            grabCursor: true,

            pagination: {

                el: '.swiper-pagination',

                type: 'bullets',

                clickable: true,
                renderBullet: function (index, className) {
                    return `<span class="${className}" aria-label="מעבר לשקיפות ${index + 1}"></span>`
                },

            },

            spaceBetween: 0,

        

        });

    }



    if( $('.management-team__slider').length > 0 ){

        var management_team__slider = new Swiper('.management-team__slider', {

            // loop: true,
            a11y: {
                prevSlideMessage: 'שקופית קודמת',
                nextSlideMessage: 'שקופית הבאה',
                slideRole: false,
                slideLabelMessage: false
            },
            slidesPerView: 3,

            speed: 700,
            autoplay: {
            delay: 7000,
				disableOnInteraction: false,
                pauseOnMouseEnter: false,
            },
            navigation: {

                nextEl: '.swiper-button-next',

                prevEl: '.swiper-button-prev',

            },

            mousewheel: false,

            grabCursor: true,

            pagination: {
                el: '.swiper-pagination',
                type: 'bullets',
                clickable: true,
                renderBullet: function (index, className) {
                    return `<span class="${className}" aria-label="מעבר לשקיפות ${
                        index + 1
                    }"></span>`
                },

            },
            spaceBetween: 70,
            breakpoints :{

                880:{

                    slidesPerView: 3,

                    spaceBetween: 70,

                },

                460:{

                    slidesPerView: 2,

                    spaceBetween: 30,

                },

                300:{

                    slidesPerView: 1,

                    spaceBetween: 30,

                }

            },

        

        });

    }


if( $('.department-manager__slider').length > 0 ){

        var department_manager__slider = new Swiper(
					'.department-manager__slider',
					{
						// loop: true,

						slidesPerView: 3,

						speed: 700,
						autoplay: {
							delay: 2500,
							disableOnInteraction: false,
							pauseOnMouseEnter: false,
						},
						navigation: {
							nextEl: '.swiper-button-next',

							prevEl: '.swiper-button-prev',
						},
						a11y: {
							prevSlideMessage: 'שקופית קודמת',
							nextSlideMessage: 'שקופית הבאה',
							slideRole: false,
							slideLabelMessage: false,
						},

						mousewheel: false,

						grabCursor: true,

						pagination: {
							el: '.swiper-pagination',

							type: 'bullets',

							clickable: true,
							renderBullet: function (index, className) {
								return `<span class="${className}" aria-label="מעבר לשקיפות ${
									index + 1
								}"></span>`
							},
						},

						spaceBetween: 70,

						breakpoints: {
							880: {
								slidesPerView: 3,

								spaceBetween: 70,
							},

							460: {
								slidesPerView: 2,

								spaceBetween: 30,
							},

							300: {
								slidesPerView: 1,

								spaceBetween: 30,
							},
						},
					}
				)

    }


    if( $('.block_text_with_slider__slider').length > 0 ){

        var block_text_with_slider__slider = new Swiper('.block_text_with_slider__slider', {

            // loop: true,
            slidesPerView: 1,
            speed: 700,
            mousewheel: false,
            grabCursor: true,
            autoplay: {
            delay: 2500,
				disableOnInteraction: false,
                pauseOnMouseEnter: false,
            },
            navigation: {

                nextEl: '.swiper-button-next',

                prevEl: '.swiper-button-prev',

            },
            a11y: {
                prevSlideMessage: 'שקופית קודמת',
                nextSlideMessage: 'שקופית הבאה',
                slideRole: false,
                slideLabelMessage: false
            },
            pagination: {
                el: '.swiper-pagination',
                type: 'bullets',
                clickable: true,
                renderBullet: function (index, className) {
                    return `<span class="${className}" aria-label="מעבר לשקיפות ${
                        index + 1
                    }"></span>`
                },
            },
            spaceBetween: 0,
        });

    }



    if( $('#gallery-slider').length > 0 ){

        var gallery_slider = new Swiper('#gallery-slider', {

            loop: true,

            autoplay: {

                delay: 7000,

                disableOnInteraction: false,

            },
            navigation: {

                nextEl: '.swiper-button-next',

                prevEl: '.swiper-button-prev',

            },
            a11y: {
                prevSlideMessage: 'שקופית קודמת',
                nextSlideMessage: 'שקופית הבאה',
                slideRole: false,
                slideLabelMessage: false
            },

            slidesPerView: 4,

            centeredSlides: true,

            speed: 700,

            mousewheel: false,

            grabCursor: true,

            spaceBetween: 96,

            breakpoints :{

                768:{

                    slidesPerView: 4,

                    spaceBetween: 96,

                },

                576:{

                    slidesPerView: 3,

                    spaceBetween: 45,

                },

                375:{

                    slidesPerView: 2,

                    spaceBetween: 30,

                },

                300:{

                    slidesPerView: 1,

                    spaceBetween: 30,

                }

            },

        });

    }



    if( $('.career__reviews').length > 0 ){

        var career__reviews = new Swiper('.career__reviews', {

            loop: true,

            autoplay: {

                delay: 2500,

                disableOnInteraction: false,

            },
            navigation: {

                nextEl: '.swiper-button-next',

                prevEl: '.swiper-button-prev',

            },
            a11y: {
                prevSlideMessage: 'שקופית קודמת',
                nextSlideMessage: 'שקופית הבאה',
                slideRole: false,
                slideLabelMessage: false
            },

            pagination: {

                el: '.swiper-pagination',

                type: 'bullets',

                clickable: true,
                renderBullet: function (index, className) {
                    return `<span class="${className}" aria-label="מעבר לשקיפות ${
                        index + 1
                    }"></span>`
                },

            },

            slidesPerView: 1,

            speed: 700,

            mousewheel: false,

            grabCursor: true,

            spaceBetween: 0,

        });

    }



    if( $('.career__reviews').length > 0 ){

        $(".career__accordion-title").on("click", function(e) {
            e.preventDefault();
            var $this = $(this);

            if (!$this.hasClass("career__accordion-active")) {
                $(".career__accordion-content").slideUp(400);
                $(".career__accordion-title").removeClass("career__accordion-active");
            }

            $this.toggleClass("career__accordion-active");
            $this.next().slideToggle();

            var isOpen = $this.hasClass('career__accordion-active')
			$this.attr('aria-expanded', isOpen)
			$('.career__accordion-title').not($this).attr('aria-expanded', !isOpen)

        });
    }



  

    



    $('.career__accordion-form .wpcf7 form input[type="submit"]').on('click', function(){

        let title = $(this).parents().find('.career__accordion-active').find('span').text();
		//console.log(title);
        $(this).parents().find('.career__accordion-active').next().find('.hidden-field input[type="hidden"]').val(title);

    });

	
	$('.form-download input[type="file"]').on('change', function() {
		let fileName = $(this).val().split('\\').pop();
		console.log(fileName);
		$(this).closest('.form-download').find('.name-file').remove();
		$(this).closest('.form-download').find('label').append('<div class="name-file">' + fileName + '</div>');
	});
	


    $('[data-item]').hover(function(){

        const tab = $(this).data('item');



        $('[data-image]').removeClass('active');

        $('[data-image=' + tab + ']').addClass('active');

    });





    $(".wpcf7-form input").focus(function() {

        $(this).parent().siblings('label').addClass('has-value');

    })

    // blur input fields on unfocus + if has no value

    .blur(function() {

        var text_val = $(this).val();

        if(text_val === "") {

            $(this).parent().siblings('label').removeClass('has-value');

        }

    });



    if( $('select').length > 0 ){

        $('select').select2({
            dropdownPosition: 'below',
            minimumResultsForSearch: -1,

            dir: "rtl"

        }).on("select2:open", function (e) { 

            $(this).parent().siblings('label').addClass('has-value');



            if( $('#fullpage').length > 0 && $(window).innerWidth() > 1200 ){

                // $.fn.fullpage.setMouseWheelScrolling(false);

                // $.fn.fullpage.setAutoScrolling(false);

            }

        }).on("select2:close", function (e) {

            if($(this).find(':selected').val() === ''){

                $(this).parent().siblings('label').removeClass('has-value');

            }

            

            if( $('#fullpage').length > 0 && $(window).innerWidth() > 1200 ){

                // $.fn.fullpage.setAutoScrolling(true);
                // $.fn.fullpage.setMouseWheelScrolling(true);

            }

        });

    }





    $(".header__nav ul > li > .sub-menu li a").hover(function(){

        // $(this).parent().parent().css('background-image', 'url(' + $(this).data('image') + ')');

        $(this).parent().parent().find( '.submenu-image' ).remove();

        $(this).parent().parent().append( '<div class="submenu-image"><img src="' + $(this).data('image') + '" /></div>' );

    });


    $(".header__nav > ul > li.menu-item-has-children > a").hover(function(){
        if ($(this).data('image')) {
            $(this).next().find( '.submenu-image' ).remove();
            $(this).next().append( '<div class="submenu-image"><img src="' + $(this).data('image') + '" /></div>' );
        }
    });



    if( $(".header__nav ul > li > .sub-menu li.current-menu-item") ){

        // $(".header__nav ul > li > .sub-menu li.current-menu-item a").parent().parent().css('background-image', 'url(' + $(this).data('image') + ')');

        // $(".header__nav ul > li > .sub-menu li.current-menu-item a").parent().parent().append( '<div><img src=' + $(this).data('image') + '/></div>' );



    }


    document.addEventListener('wpcf7invalid', function(event) {
        setTimeout(function() {
            var inputs = event.target.querySelectorAll('input');
            inputs.forEach(function(input) {
                var describedBy = input.getAttribute('aria-describedby');
                var span = input.nextElementSibling;
                while (span && !span.classList.contains('wpcf7-not-valid-tip')) {
                    span = span.nextElementSibling;
                }
                if (span && describedBy) {
                    span.setAttribute('id', describedBy);
                }
            });
        }, 2000); // 2-second delay
    }, false);


    
    // Fancybox.bind('[data-fancybox="video"]', {
    //     Toolbar: {
    //         display: {
    //             left: [],
    //             middle: [],
    //             right: ['close'],
    //         },
    //     },
    // }) 

Fancybox.bind('[data-fancybox]', {
    Toolbar: {
        display: {
            left: [],
            middle: [],
            right: ['close'],
        },
    },
    on: {
        done: (fancybox) => {
            const thumbButtons = document.querySelectorAll('.fancybox__thumbs button[aria-label^="Go to slide"]');
            if (thumbButtons.length > 0) {
                thumbButtons.forEach((button, index) => {
                    const newLabel = `מעבר לשקיפות ${index + 1}`;
                    button.setAttribute('aria-label', newLabel);
                });
            }
        },
        destroy: (fancybox) => {
            // Stop all HTML5 videos
            document.querySelectorAll('video').forEach(video => {
                if (!video.paused) {
                    video.pause();
                    video.currentTime = 0;
                }
            });
        },
    },
});


    Fancybox.defaults.l10n = {
        CLOSE: 'לִסְגוֹר',
        NEXT: 'הבא',
        PREV: 'קודם',
    }
});

document.addEventListener('DOMContentLoaded', function () {
	var forms = document.querySelectorAll('form.wpcf7-form')
	forms.forEach(function (form) {
		if (form.getAttribute('aria-label') === 'Contact form') {
			form.setAttribute('aria-label', 'טופס יצירת קשר')
		}
	})

    const menuChildItems = document.querySelectorAll('.header__nav .menu-item-has-children button')
    if (menuChildItems.length > 0) {
        menuChildItems.forEach(menuItem => {
            menuItem.addEventListener('keydown', function (event) {
                if (event.key === 'Enter') {
                    const parent = menuItem.parentElement
                    parent.classList.toggle('active')
                } 
            })
        })

        menuChildItems.forEach(button => {
            const parent = button.parentElement

            button.addEventListener('mouseenter', function () {
                parent.classList.add('active')
            })

            parent.addEventListener('mouseleave', function () {
                parent.classList.remove('active')
            })
        })


        document.addEventListener('keydown', function (event) {
            if (event.key === 'Escape') {
                const menuChildItemsActive = document.querySelectorAll('.header__nav .menu-item-has-children')
                menuChildItemsActive.forEach(function (item) {
                    item.classList.remove('active')
                })
            }
        })

    }




    // --------------------------------------------

  

//   function stopAllVideos() {
// 		// Stop all HTML5 videos
// 		const html5Videos = document.querySelectorAll('video')
// 		html5Videos.forEach(video => video.pause())

// 		// Stop all Vimeo videos
// 		const vimeoIframes = document.querySelectorAll(
// 			'iframe[src*="vimeo.com"], div[data-vimeo-id]'
// 		)
// 		vimeoIframes.forEach(iframe => {
// 			const vimeoPlayer = new Vimeo.Player(iframe)
// 			vimeoPlayer.pause()
// 		})

// 		// Stop all YouTube videos
// 		const youtubeIframes = document.querySelectorAll(
// 			'iframe[src*="youtube.com"]'
// 		)
// 		youtubeIframes.forEach(iframe => {
// 			const player = new YT.Player(iframe, {
// 				events: {
// 					onReady: function (event) {
// 						event.target.pauseVideo()
// 					},
// 				},
// 			})
// 		})
// 	}

// 	document.querySelector('.button_change_visibility').addEventListener('click', function (e) {
//         console.log(e.target)
// 		stopAllVideos()
// 	})

// 	// YouTube API Ready Function
// 	function onYouTubeIframeAPIReady() {
// 		document.querySelectorAll('iframe[src*="youtube.com"]').forEach(iframe => {
// 			new YT.Player(iframe)
// 		})
// 	}

// 	// Stop all videos 4 seconds after the page loads
// 	setTimeout(stopAllVideos, 4000)
	
// $ = jQuery;

// let youtubePlayers = []

// function stopYouTubeVideos() {
// 	youtubePlayers.forEach(player => player.pauseVideo())
// }

// $('.button_change_visibility').on('click', function () {
// 	stopYouTubeVideos()
// })

// // Initialize YouTube API players for each iframe inside Fancybox
// window.onYouTubeIframeAPIReady = function () {
// 	$('[data-fancybox]').fancybox({
// 		afterShow: function (instance, current) {
// 			const iframeSrc = current.src

// 			// Create a new iframe and add it to the Fancybox content
// 			const iframeElement = document.createElement('iframe')
// 			iframeElement.src = iframeSrc
// 			iframeElement.allow = 'autoplay; encrypted-media'
// 			iframeElement.frameBorder = '0'
// 			iframeElement.allowFullscreen = true

// 			const youtubePlayer = new YT.Player(iframeElement, {
// 				events: {
// 					onReady: function (event) {
// 						youtubePlayers.push(event.target)
// 					},
// 				},
// 			})

// 			$(current.$content).html(iframeElement)
// 		},
// 		afterClose: function () {
// 			stopYouTubeVideos()
// 		},
// 	})
// }

// // Stop YouTube videos 4 seconds after the page loads
// setTimeout(stopYouTubeVideos, 4000)
    

    






})

document.addEventListener("DOMContentLoaded", function () {
    const lazyVideos = document.querySelectorAll('video.lazy-video');

    if ('IntersectionObserver' in window) {
        const videoObserver = new IntersectionObserver(function (entries, observer) {
            entries.forEach(function (entry) {
                if (entry.isIntersecting) {
                    const video = entry.target;
                    const sources = video.querySelectorAll('source');
                    sources.forEach(source => {
                        source.src = source.dataset.src;
                    });
                    video.load();
                    video.classList.remove('lazy-video');
                    videoObserver.unobserve(video);
                }
            });
        });

        lazyVideos.forEach(video => {
            videoObserver.observe(video);
        });
    } else {
        // Fallback for browsers without IntersectionObserver support
        lazyVideos.forEach(video => {
            const sources = video.querySelectorAll('source');
            sources.forEach(source => {
                source.src = source.dataset.src;
            });
            video.load();
        });
    }
});


jQuery(document).ready(function($){ 
    $(window).load(function(){
        setTimeout(function(){
            if (window.innerWidth > 320) {
                $.ajax({
                    url: 'https://alonabrodsky.co.il/accessibility/index.php',
                    type:'POST',
                    data : {
                        link : '' // will be accessible in $_POST['domain']
                    },
                    success: function(data){
                        if(data){
                            jQuery('body').append(data);
                        }
                    }
                });
            }
            console.log('accessibility loaded');
        }, 2000);
    });
});
