(function ($) {
  "use strict";

  var $hero = $(".hero-wedding");

  if ($hero.length) {
    var $slides = $hero.find(".hero-wedding__slide");
    var $thumbs = $hero.find(".hero-wedding__thumb");
    var $nums = $hero.find(".hero-wedding__pagination__nums button");

    function goTo(index) {
      $slides.removeClass("active").eq(index).addClass("active");
      $thumbs.removeClass("active").eq(index).addClass("active");
      $nums.removeClass("active").eq(index).addClass("active");
    }

    $thumbs.on("click", function () {
      goTo($(this).index());
    });

    $nums.on("click", function () {
      goTo($(this).index());
    });

    initHeroWordRotate();
    initHero3dTilt();
  }

  function initHero3dTilt() {
    var wrap = document.querySelector(".hero-wedding--3d .hero-wedding__image__tilt-wrap");
    var tilt = document.querySelector(".hero-wedding--3d .hero-wedding__image__tilt");
    if (!wrap || !tilt || window.matchMedia("(prefers-reduced-motion: reduce)").matches) return;

    var maxTilt = 8;

    wrap.addEventListener("mouseenter", function () {
      wrap.classList.add("is-tilting");
    });

    wrap.addEventListener("mousemove", function (e) {
      var rect = wrap.getBoundingClientRect();
      var x = (e.clientX - rect.left) / rect.width - 0.5;
      var y = (e.clientY - rect.top) / rect.height - 0.5;
      tilt.style.setProperty("--hero-tilt-y", x * maxTilt + "deg");
      tilt.style.setProperty("--hero-tilt-x", -y * maxTilt + "deg");
    });

    wrap.addEventListener("mouseleave", function () {
      wrap.classList.remove("is-tilting");
      tilt.style.setProperty("--hero-tilt-y", "0deg");
      tilt.style.setProperty("--hero-tilt-x", "0deg");
    });
  }

  function initHeroWordRotate() {
    var el = document.querySelector(".hero-word-rotate");
    if (!el) return;

    var textEl = el.querySelector(".hero-word-rotate__text");
    var slotEl = el.querySelector(".hero-word-rotate__slot");
    var words = (el.getAttribute("data-words") || "")
      .split(",")
      .map(function (word) {
        return word.trim();
      })
      .filter(Boolean);

    if (!textEl || !slotEl || !words.length) return;

    var index = 0;
    textEl.textContent = words[0];

    var longest = words.reduce(function (a, b) {
      return a.length > b.length ? a : b;
    }, "");
    slotEl.style.minWidth = longest.length * 0.58 + 2.5 + "em";

    window.setInterval(function () {
      textEl.classList.add("is-changing");

      window.setTimeout(function () {
        index = (index + 1) % words.length;
        textEl.textContent = words[index];
        textEl.classList.remove("is-changing");
      }, 350);
    }, 2800);
  }

  function resetAboveFoldSplitText() {
    if (typeof gsap === "undefined" || window.scrollY > 80) return;

    $(".bw-split-text").each(function () {
      var el = this;
      var rect = el.getBoundingClientRect();
      var inView = rect.top < window.innerHeight * 0.9 && rect.bottom > 0;

      if (!inView || !el.split || !el.split.chars) return;

      gsap.set(el.split.chars, { opacity: 1, x: 0 });
      if (el.anim) {
        el.anim.progress(1);
      }
    });
  }

  $(window).on("load", function () {
    setTimeout(function () {
      resetAboveFoldSplitText();
      initServicesReveal();
    }, 300);
  });

  $(window).on("scroll", resetAboveFoldSplitText);

  function initServicesReveal() {
    if (typeof gsap === "undefined" || typeof ScrollTrigger === "undefined") return;

    var cards = document.querySelectorAll(".veronica-services .veronica-service-card");
    if (!cards.length) return;

    var scroller = document.querySelector("#smooth-wrapper");
    var useSmoother =
      scroller &&
      typeof ScrollSmoother !== "undefined" &&
      ScrollSmoother.get();

    gsap.utils.toArray(cards).forEach(function (card, index) {
      var triggerConfig = {
        trigger: card,
        start: "top 92%",
        toggleActions: "play none none reverse",
      };

      if (useSmoother) {
        triggerConfig.scroller = scroller;
      }

      gsap.from(card, {
        scrollTrigger: triggerConfig,
        y: 70,
        opacity: 0,
        rotateX: 14,
        transformOrigin: "center bottom",
        duration: 0.85,
        delay: (index % 3) * 0.12,
        ease: "power3.out",
        immediateRender: false,
      });
    });

    ScrollTrigger.refresh();
  }
})(jQuery);
