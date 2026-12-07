/**
 * GoodRich Cereals - jQuery interactions & scroll animations
 */


$('.navbar-toggler').click(function () {
  $(this).toggleClass('active');
});
$(document).ready(function () {
  $('.product-dropdown-title').on('click', function (e) {
    if ($(window).width() > 991) return;

    e.preventDefault();
    var $group = $(this).closest('.product-dropdown-group');
    var wasActive = $group.hasClass('active-menu');

    $('.product-dropdown-group').removeClass('active-menu');
    if (!wasActive) $group.addClass('active-menu');
  });

  $(document).on('click', function (e) {
    if ($(window).width() > 991) return;
    if ($(e.target).closest('.products-nav-item').length) return;

    $('.product-dropdown-group').removeClass('active-menu');
  });
});
(function ($) {
  "use strict";

  /* Mark section content blocks for left/right slide animations */
  function initContentAnimations() {
    var contentIndex = 0;

    function assignContent($el, from) {
      if (
        !$el.length ||
        $el.hasClass("animate-content") ||
        $el.hasClass("no-animate") ||
        $el.parents(".animate-content").length ||
        $el.find(".animate-content").length
      ) {
        return;
      }
      $el.addClass("animate-content");
      $el.attr("data-from", from || (contentIndex % 2 === 0 ? "left" : "right"));
      $el.css("transition-delay", (contentIndex % 10) * 0.08 + "s");
      contentIndex += 1;
    }

    function scanContainer($container) {
      $container.children().each(function () {
        var $child = $(this);
        if ($child.hasClass("no-animate")) return;

        if ($child.hasClass("row")) {
          $child.children('[class*="col"]').each(function (i) {
            assignContent($(this), i % 2 === 0 ? "left" : "right");
          });
          return;
        }

        assignContent($child);
      });
    }

    $(".top-bar .container, .top-bar .container-fluid").each(function () {
      scanContainer($(this));
    });

    $("body > section").each(function () {
      var $section = $(this);
      if ($section.css("position") === "absolute") return;

      var $container = $section.find(".container-fluid, .container").first();
      if ($container.length) {
        scanContainer($container);
      }

      $section
        .find(
          ".border-set, .box-white, .yellow-box, .white-box, .box-fix > .d-flex > *, .centered > div, .quality-badge"
        )
        .each(function (i) {
          assignContent($(this), i % 2 === 0 ? "left" : "right");
        });

      $section.find(".position-relative").each(function () {
        var $wrap = $(this);
        if ($wrap.closest(".container, .container-fluid").length) return;
        $wrap.children().not("img").each(function (i) {
          var $child = $(this);
          var $split = $child.find(".yellow-box, .white-box");
          if ($split.length) {
            $split.each(function (j) {
              assignContent($(this), j === 0 ? "left" : "right");
            });
            return;
          }
          assignContent($child, i % 2 === 0 ? "left" : "right");
        });
      });
    });

    $("footer.site-footer")
      .removeClass("animate-section")
      .removeAttr("data-animate")
      .find(".row > [class*='col']")
      .each(function (i) {
        assignContent($(this), i % 2 === 0 ? "left" : "right");
      });
  }

  /* Apply animation classes to images and client blocks */
  function initAutoAnimateClasses() {
    $("section img, footer img")
      .not(".logo-img, .experience-badge, .no-animate")
      .filter(function () {
        return !$(this).closest(".animate-content").length;
      })
      .addClass("animate-img");

    $(".client-cell.reveal")
      .not(".animate-content")
      .addClass("animate-reveal");

    $("section").each(function () {
      $(this)
        .find(".animate-img")
        .each(function (i) {
          $(this).css("transition-delay", (i % 8) * 0.07 + "s");
        });

      $(this)
        .find(".animate-reveal")
        .each(function (i) {
          $(this).css("transition-delay", (i % 16) * 0.05 + "s");
        });
    });
  }

  /* Scroll-triggered animations */
  function initScrollAnimations() {
    var selector =
      ".animate-section, .animate-content, .animate-img, .animate-reveal, .client-cell.reveal";

    function revealOnScroll() {
      var windowBottom = $(window).scrollTop() + $(window).height() * 0.9;

      $(selector).each(function () {
        var $el = $(this);
        if ($el.hasClass("is-visible")) return;

        var elTop = $el.offset().top;
        if (elTop < windowBottom) {
          $el.addClass("is-visible");
        }
      });
    }

    revealOnScroll();
    $(window).on("scroll resize", revealOnScroll);
  }

  /* Years counter on experience badge (1 → 27+) */
  function initYearsCounter() {
    var $wrap = $("[data-years-counter]");
    if (!$wrap.length) return;

    var counted = false;

    function runCounter() {
      if (counted) return;

      var wrapTop = $wrap.offset().top;
      var scrollPos = $(window).scrollTop() + $(window).height();
      if (scrollPos <= wrapTop + 80) return;

      counted = true;
      var $num = $wrap.find(".experience-years-number");
      var target = parseInt($num.data("count"), 10) || 27;
      var suffix = $num.data("suffix") || "";
      var duration = 2200;
      var startTime = null;

      function step(timestamp) {
        if (!startTime) startTime = timestamp;
        var progress = Math.min((timestamp - startTime) / duration, 1);
        var eased = 1 - Math.pow(1 - progress, 3);
        var current = Math.max(1, Math.round(eased * target));

        $num.text(current + suffix);

        if (progress < 1) {
          requestAnimationFrame(step);
        }
      }

      requestAnimationFrame(step);
    }

    $(window).on("scroll resize", runCounter);
    runCounter();
  }

  /* Animated stat counters */
  function initStatCounters() {
    var counted = false;

    function animateCounters() {
      if (counted) return;

      var $stats = $("[data-stats-section]");
      if (!$stats.length) return;

      var sectionTop = $stats.offset().top;
      var scrollPos = $(window).scrollTop() + $(window).height();

      if (scrollPos > sectionTop + 100) {
        counted = true;
        $(".stat-number[data-count]").each(function () {
          var $el = $(this);
          var target = parseFloat($el.data("count"));
          var suffix = $el.data("suffix") || "";
          var decimals = parseInt($el.data("decimals"), 10);
          var hasDecimals = !isNaN(decimals);
          var duration = 2000;
          var start = 0;
          var startTime = null;

          function step(timestamp) {
            if (!startTime) startTime = timestamp;
            var progress = Math.min((timestamp - startTime) / duration, 1);
            var eased = 1 - Math.pow(1 - progress, 3);
            var current = start + (target - start) * eased;

            if (hasDecimals) {
              $el.text(current.toFixed(decimals) + suffix);
            } else if (target % 1 !== 0) {
              $el.text(current.toFixed(1) + suffix);
            } else {
              $el.text(Math.floor(current) + suffix);
            }

            if (progress < 1) {
              requestAnimationFrame(step);
            }
          }

          requestAnimationFrame(step);
        });
      }
    }

    $(window).on("scroll resize", animateCounters);
    animateCounters();
  }

  /* FAQ accordion icon toggle */
  function initFaqAccordion() {
    $("#faqAccordion").on("show.bs.collapse", function (e) {
      var $item = $(e.target).closest(".accordion-item");
      $item.find(".faq-icon").text("−");
    });

    $("#faqAccordion").on("hide.bs.collapse", function (e) {
      var $item = $(e.target).closest(".accordion-item");
      $item.find(".faq-icon").text("+");
    });
  }

  /* Smooth scroll for anchor links */
  function initSmoothScroll() {
    $('a[href^="#"]').on("click", function (e) {
      var target = $(this.getAttribute("href"));
      if (target.length) {
        e.preventDefault();
        $("html, body").animate(
          { scrollTop: target.offset().top - 80 },
          600
        );
      }
    });
  }

  /* Navbar background on scroll */
  function initNavbarScroll() {
    var $nav = $(".main-nav");
    $(window).on("scroll", function () {
      if ($(window).scrollTop() > 50) {
        $nav.addClass("shadow-sm scrolled");
      } else {
        $nav.removeClass("shadow-sm scrolled");
      }
    });
  }

  /* Contact form submit handler */
  function initContactForm() {
    $("#contactForm").on("submit", function (e) {
      e.preventDefault();
      var $btn = $(this).find(".btn-submit");
      var originalText = $btn.text();
      $btn.prop("disabled", true).text("Sending...");

      setTimeout(function () {
        $btn.prop("disabled", false).text(originalText);
        alert("Thank you! Your request has been received.");
        $("#contactForm")[0].reset();
      }, 1200);
    });
  }

  /* Stagger child animations within sections */
  function initStaggerChildren() {
    $(".animate-stagger").each(function () {
      var $parent = $(this);
      $parent.find(".stagger-item").each(function (i) {
        $(this).css("transition-delay", i * 0.12 + "s");
      });
    });
  }

  /* Pack-sizes table — column hover pop-up */
  function initPackTableColHover() {
    var $table = $('#ingPackTable');
    if (!$table.length) return;

    // Build map: colIndex → array of cells
    var colMap = {};

    $table.find('td[data-col], th[data-col]').each(function () {
      var col = $(this).attr('data-col');
      if (!colMap[col]) colMap[col] = [];
      colMap[col].push(this);
    });

    // The colspan Granules header spans cols 3-4-5; collect its element
    var $granulesTh = $table.find('th[data-col-span]');

    function highlight(col) {
      // Clear all first
      $table.find('.col-hover').removeClass('col-hover');

      if (col === null) return;

      // Highlight the matching column cells
      var cells = colMap[col] || [];
      $(cells).addClass('col-hover');

      // If hovering cols 3, 4, or 5 — also highlight the spanning Granules header
      if (col === '3' || col === '4' || col === '5') {
        $granulesTh.addClass('col-hover');
      }
    }

    $table.on('mouseenter', 'td[data-col], th[data-col]', function () {
      highlight($(this).attr('data-col'));
    });

    $table.on('mouseleave', function () {
      highlight(null);
    });
  }
  /* Potato Stix Flavours Slider */
  function initStixSlider() {
    var $stixSlider = $('.stix-flavours-slider');
    if ($stixSlider.length) {
      $stixSlider.owlCarousel({
        loop: false,
        margin: 0,
        nav: true,
        autoplay: true,
        dots: false,
        navText: [
          '<img src="' + (window.assetBase || '') + 'images/previous.png" width="24" alt="Back">',
          '<img src="' + (window.assetBase || '') + 'images/next.png" width="24" alt="Next">'
        ],
        responsive: {
          0: {
            items: 1,
            nav: false,
            dots: true
          },
          768: {
            items: 2
          },
          992: {
            items: 3
          },
          1200: {
            items: 4
          }
        }
      });
    }
  }

  /* Veg Cards Know More */
  function initVegCards() {
    $('.veg-card .btn-green').on('click', function(e) {
      e.preventDefault();
      var $btn = $(this);
      var $card = $btn.closest('.veg-card');
      var $extraText = $card.find('.veg-extra-text');
      
      if ($extraText.length) {
        if ($extraText.hasClass('d-none')) {
          // Close all other open cards
          $('.veg-card .veg-extra-text').not('.d-none').slideUp(300, function() {
            $(this).addClass('d-none').css('display', '');
          });
          $('.veg-card .btn-green').not($btn).html('Know More &rarr;');

          // Open the clicked one
          $extraText.hide().removeClass('d-none').slideDown(300);
          $btn.html('Know Less &uarr;');
        } else {
          // Close the clicked one
          $extraText.slideUp(300, function() {
            $(this).addClass('d-none').css('display', '');
          });
          $btn.html('Know More &rarr;');
        }
      }
    });
  }

  $(document).ready(function () {
    initContentAnimations();
    initAutoAnimateClasses();
    initScrollAnimations();
    initYearsCounter();
    initStatCounters();
    initFaqAccordion();
    initSmoothScroll();
    initNavbarScroll();
    initContactForm();
    initStaggerChildren();
    initPackTableColHover();
    initStixSlider();
    initVegCards();
  });
})(jQuery);
