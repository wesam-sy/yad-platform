(function () {
  // ==============================
  // Elements
  // ==============================
  const navToggle = document.querySelector(".nav-toggle"); // زر الهامبرغر
  const mainNav = document.querySelector(".main-nav");     // ناف الديسكتوب (سننسخ منه)
  const dropdownToggles = document.querySelectorAll(".nav-dropdown-toggle"); // نفس كودك (نتركه)
  const header = document.querySelector(".main-header.header-glass");

  // ✅ عناصر السايدبار الجديدة
  const overlay = document.querySelector(".js-nav-overlay");
  const sideNav = document.querySelector(".js-side-nav");
  const sideContent = document.querySelector(".js-side-nav-content");
  const sideClose = document.querySelector(".js-nav-close");

  // ==============================
  // [1] Mobile/Tablet: Side Drawer toggle
  // ==============================
  if (navToggle) {
    const openNav = () => {
      // ✅ نفس كودك: نستخدم nav-open على الـ body
      document.body.classList.add("nav-open");
      navToggle.setAttribute("aria-expanded", "true");
      if (overlay) overlay.setAttribute("aria-hidden", "false");

      // ✅ نبني السايدبار مرة واحدة من نفس روابط الناف (بدون تكرار)
      buildSideNavOnce();
    };

    const closeNav = () => {
      document.body.classList.remove("nav-open");
      navToggle.setAttribute("aria-expanded", "false");
      if (overlay) overlay.setAttribute("aria-hidden", "true");
    };

    const isOpen = () => document.body.classList.contains("nav-open");

    navToggle.addEventListener("click", (e) => {
      e.stopPropagation();
      isOpen() ? closeNav() : openNav();
    });

    // ✅ اغلاق عند الضغط على overlay
    if (overlay) {
      overlay.addEventListener("click", closeNav);
    }

    // ✅ اغلاق عند الضغط على زر الإغلاق داخل السايد
    if (sideClose) {
      sideClose.addEventListener("click", closeNav);
    }

    // ✅ اغلاق عند الضغط على رابط داخل السايد
    if (sideContent) {
      sideContent.addEventListener("click", (e) => {
        const a = e.target.closest("a");
        if (a && isOpen()) closeNav();
      });
    }

    // ✅ اغلاق عند ESC
    document.addEventListener("keydown", (e) => {
      if (e.key === "Escape" && isOpen()) closeNav();
    });

    // ✅ لو المستخدم رجع للديسكتوب (كبر الشاشة) نقفل السايد
    window.addEventListener("resize", () => {
      if (window.innerWidth >= 992) closeNav();
    });
  }

  // ==============================
  // ✅ Helper: build side nav from desktop nav (once)
  // ==============================
  function buildSideNavOnce() {
    if (!mainNav || !sideContent) return;
    if (sideContent.dataset.built === "1") return;

    const items = Array.from(mainNav.children);

    items.forEach((el) => {
      // رابط عادي
      if (el.tagName === "A") {
        const a = el.cloneNode(true);
        // لو كان active نخليه عادي داخل السايد
        a.classList.remove("active");
        sideContent.appendChild(a);
        return;
      }

      // Dropdown
      if (el.classList.contains("nav-dropdown")) {
        const toggle = el.querySelector(".nav-dropdown-toggle");
        const menu = el.querySelector(".nav-dropdown-menu");
        if (!toggle || !menu) return;

        const group = document.createElement("div");
        group.className = "side-nav-group";

        const btn = document.createElement("button");
        btn.type = "button";
        // نحذف السهم ▾ من النص ونضيف سهم في يمين الزر
        const title = toggle.textContent.replace("▾", "").trim();
        btn.innerHTML = `<span>${title}</span><span>▾</span>`;

        const sub = document.createElement("div");
        sub.className = "side-nav-sub";

        const links = Array.from(menu.querySelectorAll("a"));
        links.forEach((link) => {
          sub.appendChild(link.cloneNode(true));
        });

        btn.addEventListener("click", () => {
          group.classList.toggle("is-open");
        });

        group.appendChild(btn);
        group.appendChild(sub);
        sideContent.appendChild(group);
      }
    });

    sideContent.dataset.built = "1";
  }

  // ==============================
  // [2] Dropdowns (desktop/mobile click) - كودك كما هو
  // ==============================
  dropdownToggles.forEach((btn) => {
    btn.addEventListener("click", (e) => {
      e.stopPropagation();

      const parent = btn.closest(".nav-dropdown");
      if (!parent) return;

      const isOpen = parent.classList.toggle("open");
      btn.setAttribute("aria-expanded", isOpen ? "true" : "false");

      // Close other dropdowns
      document.querySelectorAll(".nav-dropdown").forEach((other) => {
        if (other !== parent) {
          other.classList.remove("open");
          const toggle = other.querySelector(".nav-dropdown-toggle");
          if (toggle) toggle.setAttribute("aria-expanded", "false");
        }
      });
    });
  });

  // Click outside closes dropdowns (كودك كما هو)
  document.addEventListener("click", () => {
    document.querySelectorAll(".nav-dropdown").forEach((dd) => {
      dd.classList.remove("open");
      const toggle = dd.querySelector(".nav-dropdown-toggle");
      if (toggle) toggle.setAttribute("aria-expanded", "false");
    });
  });

  // ==============================
  // [3] Scroll state for header - كودك كما هو
  // ==============================
  const onScroll = () => {
    if (!header) return;
    if (window.scrollY > 12) header.classList.add("is-scrolled");
    else header.classList.remove("is-scrolled");
  };

  document.addEventListener("scroll", onScroll, { passive: true });
  onScroll(); // initial state
})();
