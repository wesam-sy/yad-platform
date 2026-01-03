document.addEventListener("DOMContentLoaded", function () {
    const navToggle = document.querySelector(".js-nav-toggle");
    const nav = document.querySelector(".js-nav");
    const dropdowns = document.querySelectorAll(".js-dropdown");
    const dropdownToggles = document.querySelectorAll(".js-dropdown-toggle");

    // فتح/إغلاق قائمة الجوال
    if (navToggle && nav) {
        navToggle.addEventListener("click", function () {
            const isOpen = nav.classList.toggle("is-open");
            navToggle.setAttribute("aria-expanded", isOpen ? "true" : "false");
        });
    }

    // فتح/إغلاق المنسدلات
    dropdownToggles.forEach(function (btn) {
        btn.addEventListener("click", function (e) {
            e.stopPropagation();
            const parent = btn.closest(".js-dropdown");
            const isOpen = parent.classList.toggle("open");
            btn.setAttribute("aria-expanded", isOpen ? "true" : "false");

            // إغلاق الباقي
            dropdowns.forEach(function (other) {
                if (other !== parent) {
                    other.classList.remove("open");
                    const toggle = other.querySelector(".js-dropdown-toggle");
                    if (toggle) {
                        toggle.setAttribute("aria-expanded", "false");
                    }
                }
            });
        });
    });

    // إغلاق المنسدلات عند الضغط خارجها
    document.addEventListener("click", function () {
        dropdowns.forEach(function (dd) {
            dd.classList.remove("open");
            const toggle = dd.querySelector(".js-dropdown-toggle");
            if (toggle) {
                toggle.setAttribute("aria-expanded", "false");
            }
        });
    });

    // إغلاق المنسدلات بـ ESC
    document.addEventListener("keydown", function (e) {
        if (e.key === "Escape") {
            dropdowns.forEach(function (dd) {
                dd.classList.remove("open");
                const toggle = dd.querySelector(".js-dropdown-toggle");
                if (toggle) {
                    toggle.setAttribute("aria-expanded", "false");
                }
            });
        }
    });

    // إذا رجعنا لعرض أكبر، نغلق قائمة الجوال
    window.addEventListener("resize", function () {
        if (window.innerWidth > 768 && nav) {
            nav.classList.remove("is-open");
            if (navToggle) {
                navToggle.setAttribute("aria-expanded", "false");
            }
        }
    });
});