//sidebar
$(".show_sidebar").click(function (e) {
	$('#target').animate({ width: "toggle" }, 500).addClass("open");
	$('#listing_filter.open_filter').hide(0).removeClass("open_filter");
	$('#filter.open_filter').hide(0).removeClass("open_filter");
	// document.body.style.overflow = "hidden";
	e.stopPropagation();
	return false;
});
$("#target").click(function (e) {
	e.stopPropagation();
});
$('.hide_sidebar').click(function () {
	$('#target').animate({ width: "toggle" }, 500).removeClass("open");
	// document.body.style.overflow = "";
	return false;
});
$('#target .overlay').click(function () {
	$('#target').animate({ width: "toggle" }, 500).removeClass("open");
	// document.body.style.overflow = "";
	return false;
});

//filter
$(".show_filter").click(function (e) {
	$('#filter').slideDown(200).addClass("open_filter");
	// document.body.style.overflow = "hidden";
	// document.body.style.overflow = "";
	e.stopPropagation();
	return false;
});
$("#filter").click(function (e) {
	e.stopPropagation();
});
$('.hide_filter').click(function () {
	$('#filter').slideUp(200).removeClass("open_filter");
	// document.body.style.overflow = "";
	return false;
});
$('#filter .overlay').click(function () {
	$('#filter').slideUp(200).removeClass("open_filter");
	// document.body.style.overflow = "";
	return false;
});

//sticky header
if ($(window).width() >= 0) {
	(function ($) {
		var element = $('.header-categories'),
			originalY = element.offset().top;

		$(window).on('scroll', function () {
			var scrollTop = $(window).scrollTop();

			// Check if the window scroll has passed the header position
			if (scrollTop >= originalY) {
				element.css({
					position: 'fixed',
					top: '0',
					width: '100%',
					zIndex: '1000'
				});
			} else {
				element.css({
					position: 'relative',
					top: 'auto'
				});
			}
		});
	})(jQuery);
}

var d = document.getElementById('fix-header');
function mobileViewUpdate() {
	var viewportWidth = window.innerWidth;
	if (viewportWidth <= 1100) {
		if (d.className.indexOf("mobile-header") === -1) {
			d.className += ("mobile-header");
		}
	} else {
		if (d.className.indexOf("mobile-header") > -1) {
			d.className = d.className.replace("mobile-header", "");
		}
	}
}
window.onload = mobileViewUpdate;
window.onresize = mobileViewUpdate;

AOS.init();

// Gallery image hover
$(".img-wrapper").hover(
	function () {
		$(this).find(".img-overlay").animate({ opacity: 1 }, 600);
	}, function () {
		$(this).find(".img-overlay").animate({ opacity: 0 }, 600);
	}
);

var $overlay = $('<div id="overlay" style="z-index:10000"></div>');
var $image = $("<img>");
var $prevButton = $('<div id="prevButton"><i class="fa fa-chevron-left"></i></div>');
var $nextButton = $('<div id="nextButton"><i class="fa fa-chevron-right"></i></div>');
var $exitButton = $('<div id="exitButton"><i class="fa fa-times"></i></div>');

$overlay.append($image).prepend($prevButton).append($nextButton).append($exitButton);
$("#gallery").append($overlay);

$overlay.hide();

$(".img-overlay").click(function (event) {
	event.preventDefault();
	var imageLocation = $(this).prev().attr("href");	
	$image.attr("src", imageLocation);
	$overlay.fadeIn("slow");
});

$overlay.click(function () {
	$(this).fadeOut("slow");
});

$nextButton.click(function (event) {
	$("#overlay img").hide();
	var $currentImgSrc = $("#overlay img").attr("src");
	var $currentImg = $('#image-gallery img[src="' + $currentImgSrc + '"]');
	var $nextImg = $($currentImg.closest(".image").next().find("img"));
	var $images = $("#image-gallery img");
	if ($nextImg.length > 0) {
		$("#overlay img").attr("src", $nextImg.attr("src")).fadeIn(800);
	} else {		
		$("#overlay img").attr("src", $($images[0]).attr("src")).fadeIn(800);
	}	
	event.stopPropagation();
});

$prevButton.click(function (event) {
	$("#overlay img").hide();
	var $currentImgSrc = $("#overlay img").attr("src");	
	var $currentImg = $('#image-gallery img[src="' + $currentImgSrc + '"]');
	var $nextImg = $($currentImg.closest(".image").prev().find("img"));	
	$("#overlay img").attr("src", $nextImg.attr("src")).fadeIn(800);	
	event.stopPropagation();
});
$exitButton.click(function () {
	$("#overlay").fadeOut("slow");
});

//home bannner slider
var swiper = new Swiper(".home-banner-slider", {
	loop: true,
	autoplay: {
		delay: 5000,
		disableOnInteraction: false,
	},
	pagination: {
		el: ".swiper-pagination",
		clickable: true,
	},
});

//home feature product slider
var swiper = new Swiper(".home-feature-product-slider", {
	loop: true,
	spaceBetween: 30,
	autoplay: {
		delay: 5000,
		disableOnInteraction: true,
	},
	breakpoints: {
		360: {
			slidesPerView: 1,
		},
		640: {
			slidesPerView: 1,
		},
		768: {
			slidesPerView: 2,
		},
		1050: {
			slidesPerView: 3,
		},
		1350: {
			slidesPerView: 3,
		},
		1400: {
			slidesPerView: 5,
		},
	},
	navigation: {
		nextEl: ".feature-button-next",
		prevEl: ".feature-button-prev",
	},
});

//home new product slider
var swiper = new Swiper(".home-great-company", {
	
	spaceBetween: 50,
	grabCursor: true,
	autoplay: {
        delay: 2000, // Time between transitions in milliseconds (3 seconds)
        disableOnInteraction: false, // Slider will not stop autoplay after user interactions
    },
	breakpoints: {
		360: {
			slidesPerView: 2,
			slidesPerGroupSkip: 2,
		},
		640: {
			slidesPerView: 2,
			slidesPerGroupSkip: 2,
		},
		768: {
			slidesPerView: 3,
			slidesPerGroupSkip: 3,
		},
		1050: {
			slidesPerView: 4,
			slidesPerGroupSkip: 4,
		},
		1350: {
			slidesPerView: 5,
			slidesPerGroupSkip: 5,
		},
		1400: {
			slidesPerView: 6,
			slidesPerGroupSkip: 6,
		},
	},
	
    pagination: {
        el: ".swiper-pagination",
        clickable: true,
    }
});

//home new product slider
var swiper = new Swiper(".home-new-product-slider", {
	loop: true,
	autoplay: {
		delay: 5000,
		disableOnInteraction: false,
	},
});

//about slider
var swiper = new Swiper(".about-slider", {
	loop: true,
	slidesPerView: 1,
	spaceBetween: 0,
	autoplay: {
		delay: 5000,
		disableOnInteraction: false,
	},
	pagination: {
		el: ".swiper-pagination",
		clickable: true,
	},
});

// sort
$("ul").on("click", ".init", function () {
	$(this).closest("ul").children('li:not(.init)').toggle();
});

var allOptions = $("ul").children('li:not(.init)');
$("ul").on("click", "li:not(.init)", function () {
	allOptions.removeClass('selected');
	$(this).addClass('selected');
	$("ul").children('.init').html($(this).html());
	allOptions.toggle();
});


$(function () {
	$('.popup-youtube').magnificPopup({
		// disableOn: 700,
		type: 'iframe',
		mainClass: 'mfp-fade',
		removalDelay: 160,
		preloader: false,
		fixedContentPos: false
	});
});

//counter Animation
const easeInOutQuad = (t) => t < .5 ? 2 * t * t : -1 + (4 - 2 * t) * t;
const inViewportCounter = (el) => {
    const duration = +el.dataset.duration || 1000;
    const start = +el.textContent || 0;
    const end = +el.dataset.count || 100;
    let raf;
    const counterStart = () => {
        if (start === end) return;
        const range = end - start;
        let curr = start;
        const timeStart = Date.now();
        const loop = () => {
            let elaps = Date.now() - timeStart;
            if (elaps > duration) elaps = duration;
            const frac = easeInOutQuad(elaps / duration);
            const step = frac * range;
            curr = start + step;
            el.textContent = Math.trunc(curr);
            if (elaps < duration) raf = requestAnimationFrame(loop);
        };
        raf = requestAnimationFrame(loop);
    };
    const counterStop = (el) => {
        cancelAnimationFrame(raf);
        el.textContent = start;
    };
    const inViewport = (entries, observer) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) counterStart(entry.target);
            else counterStop(entry.target);
        });
    };
    const Obs = new IntersectionObserver(inViewport);
    const obsOptions = {};
    Obs.observe(el, obsOptions);
};
document.querySelectorAll('[data-count]').forEach(inViewportCounter);

$('.abt-popup').magnificPopup({
	delegate: 'a', // child items selector, by clicking on it popup will open
	type: 'image'
});





