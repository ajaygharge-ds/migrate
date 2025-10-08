jQuery(document).ready(function ($) {
  // LENIS

  const lenisScroll = new Lenis({
    duration: 1.2,
    easing: (t) => Math.min(1, 1.001 - Math.pow(2, -10 * t)),
    direction: "vertical",
    gestureDirection: "vertical",
    smooth: true,
    mouseMultiplier: 1,
    smoothTouch: false,
    touchMultiplier: 2,
    infinite: false,
  });

  let last = 0;
  function raf(time) {
    lenisScroll.raf(time);
    if (time - last > 100) {
      AOS.refreshHard();
      last = time;
    }
    requestAnimationFrame(raf);
  }
  requestAnimationFrame(raf);

  //  SWIPER (mySwiper)

  if (window.innerWidth < 769) {
    new Swiper(".mySwiper", {
      slidesPerView: 1.4,
      spaceBetween: 16,
      loop: true,
      pagination: {
        el: ".swiper-pagination",
      },
    });
    $(".footer-toggle").on("click", function () {
      const $this = $(this);
      const $list = $this.next(".footer-list");

      // Close all others
      $(".footer-toggle").not($this).removeClass("active");
      $(".footer-list").not($list).slideUp(300).removeClass("active");

      // Toggle clicked one
      $this.toggleClass("active");
      $list.stop(true, true).slideToggle(300).toggleClass("active");
    });
  }

  function handleStickyHeader() {
    const $header = $(".bs-header");
    const $banner = $(".bs-banner");
    let scrollPos = $(window).scrollTop();

    const bannerHeight = $banner.length ? $banner.outerHeight() : 0;

    if (scrollPos > bannerHeight || scrollPos > 20) {
      $header.css("transform", "translateY(-100%)");
    } else {
      $header.css("transform", "translateY(0%)");
    }

    $(window).on("scroll", function () {
      const scrolled = $(this).scrollTop();

      $header.toggleClass("bg-sticky", scrolled > 20);

      $header.css("transform", scrolled >= scrollPos && scrollPos > 15 ? "translateY(-100%)" : "translateY(0%)");

      scrollPos = scrolled;
    });
  }

  //  IMAGE TRANSITION ON SCROLL
  $(window).on("scroll", function () {
    const scrolled = $(this).scrollTop();

    if (window.innerWidth > 768) {
      $(".absolute-edge").toggleClass("fade-up-active", scrolled > 20);
    } else {
      $(".absolute-edge").toggleClass("fade-up-active", scrolled > 0);
    }

    if (window.innerWidth > 768) {
      $(".span-title").toggleClass("span-active", scrolled > 500);
    } else {
      $(".span-title").toggleClass("span-active", scrolled > 280);
    }
  });

  // CUSTOM VIEWPORT DETECTION
  function isInViewport(el, visibilityRatio = 0.4) {
    const rect = el.getBoundingClientRect();
    const elementHeight = rect.height;
    const visibleHeight = Math.min(rect.bottom, window.innerHeight) - Math.max(rect.top, 0);

    return visibleHeight >= elementHeight * visibilityRatio;
  }

  function applyScrollAnimations() {
    $(".lines1, .lines2").each(function () {
      if (isInViewport(this, 0.6)) {
        $(this).addClass("fade-right-active");
      }
    });

    $(".lines3, .lines4, .lines5").each(function () {
      if (isInViewport(this, 0.4)) {
        $(this).addClass("fade-left-active");
      }
    });

    $(".absolute-image").each(function () {
      if (isInViewport(this, 0.1)) {
        $(this).addClass("fade-up-active");
      }
    });
  }

  $(window).on("scroll resize", applyScrollAnimations);
  $(document).ready(applyScrollAnimations);

  // DATA COUNT-UP
  function animateCountUp(el) {
    const target = +el.getAttribute("data-count");
    let current = 0;
    const increment = target / 100;
    const duration = 1000;
    const stepTime = duration / 100;

    const counter = setInterval(() => {
      current += increment;
      if (current >= target) {
        el.textContent = target;
        clearInterval(counter);
      } else {
        if (target < 10) {
          el.textContent = Number.isInteger(Math.round(current * 10) / 10) ? Math.round(current) : (Math.round(current * 10) / 10).toFixed(1);
        } else {
          el.textContent = Math.floor(current);
        }
      }
    }, stepTime);
  }

  const observer = new IntersectionObserver(
    (entries, obs) => {
      entries.forEach((entry) => {
        if (entry.isIntersecting) {
          animateCountUp(entry.target);
          obs.unobserve(entry.target);
        }
      });
    },
    {
      threshold: 0.6,
    }
  );

  document.querySelectorAll(".count-up").forEach((el) => {
    observer.observe(el);
  });

  // MOBILE NAV
  $(".humburger").on("click", function () {
    $(this).toggleClass("active");
    $("nav").toggleClass("nav-active");

    if ($("nav").hasClass("nav-active")) {
      $("body").css("overflow", "hidden");
      lenisScroll.stop();
    } else {
      $("body").css("overflow", "");
      lenisScroll.start();
    }
  });
  function init() {
    handleStickyHeader();
  }

  init();

  //  AOS INIT
  AOS.init({
    once: true,
    // disable: () => window.innerWidth < 768,
  });
});
