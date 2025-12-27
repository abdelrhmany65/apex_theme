(function ($) {
    "use strict";

    // Spinner
    var spinner = function () {
        setTimeout(function () {
            if ($('#spinner').length > 0) {
                $('#spinner').removeClass('show');
            }
        }, 1);
    };
    spinner();
    
    
    // Initiate the wowjs
    new WOW().init();


    // Sticky Navbar
    $(window).scroll(function () {
        if ($(this).scrollTop() > 300) {
            $('.sticky-top').addClass('shadow-sm').css('top', '0px');
        } else {
            $('.sticky-top').removeClass('shadow-sm').css('top', '-100px');
        }
    });
    
    
    // Back to top button
    $(window).scroll(function () {
        if ($(this).scrollTop() > 300) {
            $('.back-to-top').fadeIn('slow');
        } else {
            $('.back-to-top').fadeOut('slow');
        }
    });
    $('.back-to-top').click(function () {
        $('html, body').animate({scrollTop: 0}, 1500, 'easeInOutExpo');
        return false;
    });


    // Testimonials carousel
    $(".testimonial-carousel").owlCarousel({
        autoplay: true,
        smartSpeed: 1000,
        items: 1,
        dots: false,
        loop: true,
        nav: true,
        navText : [
            '<i class="bi bi-chevron-left"></i>',
            '<i class="bi bi-chevron-right"></i>'
        ]
    });

    $('#apex-appointment-ajax-form').on('submit', function (e) {
    e.preventDefault(); 

    var $form = $(this);
    var $submitBtn = $('#submit-btn');
    var $responseMsg = $('#form-response');
    
    $submitBtn.prop('disabled', true).find('.spinner-border').removeClass('d-none');
    $submitBtn.find('.btn-text').text('Sending...');

    $.ajax({
url: ajax_obj.ajax_url, 
        type: 'POST',
        data: $form.serialize(),
        success: function (response) {
            if (response.success) {
                $responseMsg.html('<div class="alert alert-success">' + response.data + '</div>');
                $form[0].reset(); 
            } else {
                $responseMsg.html('<div class="alert alert-danger">' + response.data + '</div>');
            }
        },
        error: function () {
            $responseMsg.html('<div class="alert alert-danger">Internal Server Error. Please try again.</div>');
        },
        complete: function () {

            $submitBtn.prop('disabled', false).find('.spinner-border').addClass('d-none');
            $submitBtn.find('.btn-text').text('Get Appointment');
        }
    });
});

    
})(jQuery);

