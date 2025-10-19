$( document ).ready(function() {

  /**
   * OWL carousel for slider
   */
    $('.slider-main').owlCarousel({
        loop:true,
        // margin:20,
        // responsiveClass:true,
        nav:false,
        dots:false,
        items:1,
        autoplay:true,
        autoplayTimeout:3000,
        autoplayHoverPause:false,
    })

    $('.slider-posts').owlCarousel({
        loop:false,
        margin:20,
        responsiveClass:true,
        nav:true,
        dots:false,
        responsive:{
            0:{
                items:1,
            },
            1000:{
                items:3,
            }
        }
    })

    $('.slider-carousel').owlCarousel({
        loop:true,
        animateOut: 'fadeOut',
        margin:10,
        nav:true,
        dots:false,
        items:1,
    })

  /**
   * Sub menu
   */
    if ($(window).width() > 991) {
        $("li.menu-item").hover(function () {
            $(this).find(" > .sub-menu").show();
  
        }, function () {
            $(this).find(".sub-menu").hide();
        }); 
    }
    
  /**
   * Mobile menu
   */
    $( "#mobile-button" ).on( "click", function() {
        $(this).toggleClass('active-button');
        $('#head #site-navigation').toggleClass('show-menu');
    } );

   /**
   * Right menu
   */
    $( "#desktop-button" ).on( "click", function() {
        $('.subsidiary-menu').toggleClass('active');
        $('.overlay').fadeIn();
    } );

    $( ".subsidiary-menu .close" ).on( "click", function() {
        $('.subsidiary-menu').toggleClass('active');
        $('.overlay').fadeOut();
    } );

    /**
    * Scroll to id on click href
    */
    $(document).on('click', 'a[href^="#"]', function (event) {
        event.preventDefault();
    
        $('html, body').animate({
            scrollTop: $($.attr(this, 'href')).offset().top - 100
        }, 300);
    });

    /**
    * Scroll to id on page load with hash in url
    */
    var hash = window.location.hash;

    if(hash.length > 0) {
        $(function(){
            $('html,body').animate({scrollTop: $(hash).offset().top - 200}, 300); 
        }); 
    }

    /**
    * Create table of contents
    */
    var i = 1;
    var headings = $('#content h2');

    $(headings ).each(function() {
      $( this ).attr('id', 'heading' + i);
      $('.table-of-contents .table-content').append('<li><a href="#'+ this.id +'">'+ this.innerHTML +'</a></li>');
      i++;
    });

    if(headings.length == 0) {
        $('.table-container').hide();
        $('#content').addClass('space-top'); 
        $('.post-header').addClass('padding-bot'); 
    }

    /**
     * Show more authors
     */
    $( "#authors .more-button" ).not(".home #authors .more-button").on( "click", function() {
        $(this).fadeOut();
        $('.authors-container').addClass('show-authors');
    } );

    /**
     * Show/hide search form
     */
    $( "#search-run" ).on( "click", function() {
        $('.search-box').fadeIn();
    } );
    $( "#close-form" ).on( "click", function() {
        $('.search-box').fadeOut();
    } );

    /**
     * Init animations
     */
    AOS.init({
        duration: 1000,
        once: true
    });

    /**
     * Wrap tables
     */
    $( ".single-post .entry-content table" ).wrap( "<div class='table-wrap'></div>" );

});