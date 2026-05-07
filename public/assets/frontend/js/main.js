$('.testimonial-owl-carousel').owlCarousel({
    loop: true,
    margin: 20,
    nav: false,
    dots: true,
    autoplay: true,
    autoplayTimeout: 6000,
    autoplayHoverPause: true,
    responsive: {
        0: {
            items: 1
        },
        768: {
            items: 2
        },
        1000: {
            items: 3
        }
    }
});

$('.patient-carousel').owlCarousel({
    loop: true,
    margin: 20,
    nav: false,
    dots: true,
    autoplay: true,
    autoplayTimeout: 4000,
    smartSpeed: 800,

    responsive: {
        0: {
            items: 1
        },
        600: {
            items: 2
        },
        1000: {
            items: 4
        }
    }
});

$(document).ready(function(){
    $(".clinic-carousel").owlCarousel({
        loop: true,
        margin: 20,
        nav: true,
        dots: false,

        autoplay: true,
        autoplayTimeout: 4000,
        autoplayHoverPause: true,

        smartSpeed: 5000,   // ⭐ smooth transition speed
        fluidSpeed: 3000,   // ⭐ smoother drag
        autoplaySpeed: 5000,

        responsive:{
            0:{ items:1 },
            576:{ items:2 },
            768:{ items:3 },
            992:{ items:3 }
        }
    });

    $(".service-gallery-carousel").owlCarousel({
        loop: true,
        margin: 24,
        nav: true,
        dots: true,
        autoplay: true,
        autoplayTimeout: 4200,
        autoplayHoverPause: true,
        smartSpeed: 750,
        responsive: {
            0: {
                items: 1
            },
            768: {
                items: 2
            },
            1200: {
                items: 3
            }
        }
    });

    $(".kids-service-inline-gallery").owlCarousel({
        loop: true,
        margin: 18,
        nav: true,
        dots: true,
        autoplay: true,
        autoplayTimeout: 3600,
        autoplayHoverPause: true,
        smartSpeed: 700,
        responsive: {
            0: {
                items: 1
            },
            576: {
                items: 2
            },
            1200: {
                items: 4
            }
        }
    });

    $(".family-service-highlights-carousel").owlCarousel({
        loop: true,
        margin: 24,
        nav: true,
        dots: true,
        autoplay: true,
        autoplayTimeout: 6500,
        autoplayHoverPause: true,
        smartSpeed: 700,
        responsive: {
            0: {
                items: 1
            },
            576: {
                items: 2
            },
            1200: {
                items: 4
            }
        }
    });

    $('.service-gallery-lightbox').each(function () {
        if (typeof lightGallery === 'function') {
            lightGallery(this, {
                selector: '.service-gallery-link'
            });
        }
    });

    $('.about-gallery-lightbox').each(function () {
        if (typeof lightGallery === 'function') {
            lightGallery(this, {
                selector: '.about-gallery-link'
            });
        }
    });
});


const galleryElement = document.getElementById('gallery');
if (galleryElement && typeof lightGallery === 'function') {
    try {
        lightGallery(galleryElement, {
            selector: '.gallery-item'
        });
    } catch (error) {
        console.warn('LightGallery failed to initialize:', error);
    }
}

const toggler = document.querySelector('.nav-toggler');
if (toggler) {
    toggler.addEventListener('click', function() {
        this.classList.toggle('active');
    });
}

const mainNav = document.getElementById('mainNav');
if (mainNav && toggler) {
    mainNav.addEventListener('hidden.bs.collapse', function() {
        toggler.classList.remove('active');
    });
}

$(document).on('click', '.play-btn, .video-thumbnail', function () {
    let videoId = $(this).data('video');

    $('#videoFrame').attr('src', 'https://www.youtube.com/embed/' + videoId + '?autoplay=1');
    $('#videoModal').fadeIn();
    $('.patient-carousel').trigger('stop.owl.autoplay');
});

$('.close-video, #videoModal').on('click', function (e) {
    if (e.target !== this) return;
    $('#videoFrame').attr('src', '');
    $('#videoModal').fadeOut();
    $('.patient-carousel').trigger('play.owl.autoplay');
});
