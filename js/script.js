$(document).ready(function () {
  $(".owl-carousel").owlCarousel({
    loop: true,
    margin: 10,
    nav: false,
    dots: false, // 👈 Hides the dots
    autoplay: true, // Enables auto scroll
    autoplayTimeout: 1000, // Time between slides (in ms)
    autoplayHoverPause: true, // Pause on hover
    responsive: {
      0: { items: 3 },
      600: { items: 3 },
      1000: { items: 6 },
    },
  });
});

$(".owl-carousel.testimonial-carousel").owlCarousel({
  loop: true,
  margin: 15,
  autoplay: true,
  autoplayTimeout: 4000,
  autoplayHoverPause: true,
  smartSpeed: 800,
  nav: true,
  navText: ["<i class='bi bi-arrow-left'></i>", "<i class='bi bi-arrow-right'></i>"],
  dots: false,
  responsive: {
    0: {
      items: 1,
      margin: 10
    },
    600: {
      items: 2,
    },
    1000: {
      items: 3,
    },
  },
});

$(".owl-carousel.certificate-carousel").owlCarousel({
  loop: true,
  margin: 30,
  autoplay: true,
  autoplayTimeout: 2000,
  autoplayHoverPause: true,
  nav: false,
  dots: false,
  responsive: {
    0: {
      items: 1,
    },
    600: {
      items: 1,
    },
    1000: {
      items: 3,
    },
  },
});

$(".owl-carousel.testimonial-carousel-2").owlCarousel({
  loop: true,
  margin: 30,
  autoplay: true,
  autoplayTimeout: 2000,
  autoplayHoverPause: true,
  nav: false,
  dots: false,
  responsive: {
    0: {
      items: 1,
    },
    600: {
      items: 2,
    },
    1000: {
      items: 2,
    },
  },
});

AOS.init();

$(".counter").each(function () {
  var $this = $(this),
    countTo = $this.attr("data-count");

  $({
    countNum: $this.text(),
  }).animate(
    {
      countNum: countTo,
    },

    {
      duration: 5000,
      easing: "linear",
      step: function () {
        $this.text(Math.floor(this.countNum));
      },
      complete: function () {
        $this.text(this.countNum);
        //alert('finished');
      },
    }
  );
});

document.addEventListener("DOMContentLoaded", () => {
  const video = document.querySelector(".platformVideo");
  if (video) {
    video.play().catch((err) => {
      console.warn("Autoplay blocked:", err.message);
    });
  }
});

document.addEventListener("DOMContentLoaded", () => {
  const videos = document.querySelectorAll(".main-video-view");
  if (videos.length > 0) {
    videos.forEach((item) => {
      item.play().catch((err) => {
        console.warn("Autoplay blocked:", err.message);
      });
    });
  }
});
