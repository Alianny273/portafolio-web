$(document).ready(function () {
    "use strict";

    // Dropdown en escritorio sin duplicar eventos en resize
    const $navbar = $(".navbar");

    function syncHoverDropdown() {
        $navbar.find(".dropdown").off(".hoverNav");

        if ($(window).width() > 992) {
            $navbar.find(".dropdown")
                .on("mouseenter.hoverNav", function () {
                    const $el = $(this);
                    $el.addClass("show");
                    $el.find(".dropdown-toggle").attr("aria-expanded", "true");
                    $el.find(".dropdown-menu").addClass("show");
                })
                .on("mouseleave.hoverNav", function () {
                    const $el = $(this);
                    $el.removeClass("show");
                    $el.find(".dropdown-toggle").attr("aria-expanded", "false");
                    $el.find(".dropdown-menu").removeClass("show");
                });
        } else {
            $navbar.find(".dropdown").removeClass("show");
            $navbar.find(".dropdown-menu").removeClass("show");
        }
    }

    syncHoverDropdown();
    $(window).on("resize.hoverNav", syncHoverDropdown);

    // Barras de progreso (solo si existen en la vista)
    if ($.fn.waypoint && $(".skills").length) {
        $(".skills").waypoint(function () {
            $(".progress .progress-bar").each(function () {
                const $bar = $(this);
                const value = parseInt($bar.attr("aria-valuenow"), 10) || 0;
                $bar.css("width", value + "%");
            });
        }, { offset: "80%" });
    }

    // Botón Back to top
    const $backToTop = $(".back-to-top");
    $(window).on("scroll", function () {
        if ($(this).scrollTop() > 100) {
            $backToTop.fadeIn("slow");
        } else {
            $backToTop.fadeOut("slow");
        }
    });

    $backToTop.on("click", function (e) {
        e.preventDefault();
        $("html, body").animate({ scrollTop: 0 }, 900, "easeInOutExpo");
    });

    // Filtro de proyectos
    const buttons = document.querySelectorAll(".filter-btn");
    const cards = document.querySelectorAll(".project-card");
    const emptyState = document.getElementById("projects-empty");

    buttons.forEach((btn) => {
        btn.addEventListener("click", () => {
            const filter = btn.dataset.filter;
            let visibleCount = 0;

            buttons.forEach((b) => {
                const isSelected = b === btn;
                b.classList.toggle("active", isSelected);
                b.classList.toggle("btn-primary", isSelected);
                b.classList.toggle("btn-outline-primary", !isSelected);
                b.setAttribute("aria-pressed", isSelected ? "true" : "false");
            });

            cards.forEach((card) => {
                const match = filter === "all" || card.dataset.category === filter;
                card.classList.toggle("is-hidden", !match);
                if (match) visibleCount++;
            });

            if (emptyState) {
                emptyState.classList.toggle("d-none", visibleCount > 0);
            }
        });
    });
});