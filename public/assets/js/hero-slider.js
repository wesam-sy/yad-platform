(function () {
    const qs = (id) => document.getElementById(id);

    const dataEl = qs("heroSliderData");
    const slidesEl = qs("heroSlides");
    const dotsEl = qs("heroDots");

    if (!dataEl || !slidesEl || !dotsEl) return;

    let slides = [];
    try {
        slides = JSON.parse(dataEl.textContent.trim());
    } catch {
        return;
    }
    if (!Array.isArray(slides) || slides.length === 0) return;

    const prefersReducedMotion =
        window.matchMedia &&
        window.matchMedia("(prefers-reduced-motion: reduce)").matches; //  [oai_citation:3‡MDN Web Docs](https://developer.mozilla.org/en-US/docs/Web/CSS/Reference/At-rules/%40media/prefers-reduced-motion?utm_source=chatgpt.com)

    const AUTOPLAY_MS = 5000;
    const TRANSITION_MS = prefersReducedMotion ? 0 : 650;

    let index = 0;
    let timer = null;
    let isAnimating = false;

    function buildSlide(s, stateClass) {
        const el = document.createElement("article");
        el.className = `hero-slide ${stateClass || ""}`;
        el.style.backgroundImage = `url('${s.image}')`;

        el.innerHTML = `
    <div class="hero-slide__overlay"></div>

    <div class="hero-slide__content">
      <div class="hero-slide__content-inner">
        ${s.tag ? `<div class="hero-slide__tag">${s.tag}</div>` : ""}

        ${s.title ? `<h2 class="hero-slide__title">${s.title}</h2>` : ""}

        ${s.desc ? `<p class="hero-slide__desc">${s.desc}</p>` : ""}

        <div class="hero-slide__actions">
          <a class="btn btn--primary" href="/projects">أريد التبرع الآن</a>
          <a class="btn btn--ghost" href="/need-help">أحتاج إلى دعم</a>
        </div>
      </div>
    </div>
  `;
        return el;
    }

    function renderDots() {
        dotsEl.innerHTML = slides
            .map(
                (_, i) => `
      <button class="hero-dot ${i === index ? "is-active" : ""}"
              type="button"
              aria-label="انتقال إلى الشريحة ${i + 1}"
              data-i="${i}"></button>
    `
            )
            .join("");
    }

    function hardRender() {
        slidesEl.innerHTML = "";
        slidesEl.appendChild(buildSlide(slides[index], "is-active"));
        renderDots();
    }

    function go(toIndex) {
        if (isAnimating) return;
        const nextIndex = (toIndex + slides.length) % slides.length;
        if (nextIndex === index) return;

        if (prefersReducedMotion) {
            index = nextIndex;
            hardRender();
            restart();
            return;
        }

        isAnimating = true;

        const current = slidesEl.querySelector(".hero-slide.is-active");
        const incoming = buildSlide(slides[nextIndex], "is-incoming");

        slidesEl.appendChild(incoming);
        renderDots();

        // Force reflow ثم ابدأ الانتقال
        // (ضروري لضمان تطبيق transition)
        incoming.getBoundingClientRect();

        incoming.classList.add("is-active");
        incoming.classList.remove("is-incoming");

        if (current) current.classList.add("is-leaving");

        window.setTimeout(() => {
            if (current && current.parentNode)
                current.parentNode.removeChild(current);
            const leaving = slidesEl.querySelector(".hero-slide.is-leaving");
            if (leaving && leaving.parentNode)
                leaving.parentNode.removeChild(leaving);

            index = nextIndex;
            isAnimating = false;
            restart();
        }, TRANSITION_MS + 40);
    }

    function next() {
        go(index + 1);
    }
    function prev() {
        go(index - 1);
    }

    function stop() {
        if (timer) clearInterval(timer);
        timer = null;
    }

    function restart() {
        stop();
        timer = setInterval(next, AUTOPLAY_MS);
    }

    // Controls + dots
    document.addEventListener("click", (e) => {
        const dot = e.target.closest(".hero-dot");
        if (dot && dot.dataset.i) go(parseInt(dot.dataset.i, 10));

        if (e.target.closest(".hero-slider__nav--prev")) prev();
        if (e.target.closest(".hero-slider__nav--next")) next();
    });

    // Pause on hover / focus (UX)
    const root = slidesEl.closest(".hero-slider");
    if (root) {
        root.addEventListener("mouseenter", stop);
        root.addEventListener("mouseleave", restart);
        root.addEventListener("focusin", stop);
        root.addEventListener("focusout", restart);
    }

    // Keyboard arrows
    document.addEventListener("keydown", (e) => {
        if (!root) return;
        const activeEl = document.activeElement;
        if (activeEl && root.contains(activeEl)) {
            if (e.key === "ArrowLeft") prev();
            if (e.key === "ArrowRight") next();
        }
    });

    // Pause when not visible (performance)
    if (root && "IntersectionObserver" in window) {
        const io = new IntersectionObserver(
            (entries) => {
                const entry = entries[0];
                if (!entry) return;
                if (entry.isIntersecting) restart();
                else stop();
            },
            { threshold: 0.25 }
        ); //  [oai_citation:4‡MDN Web Docs](https://developer.mozilla.org/en-US/docs/Web/API/Intersection_Observer_API?utm_source=chatgpt.com)
        io.observe(root);
    }

    // Swipe on mobile (Pointer Events)
    if (root && "PointerEvent" in window) {
        let startX = 0;
        let startY = 0;
        let moved = false;

        root.addEventListener("pointerdown", (e) => {
            startX = e.clientX;
            startY = e.clientY;
            moved = false;
            stop();
        });

        root.addEventListener("pointermove", (e) => {
            const dx = e.clientX - startX;
            const dy = e.clientY - startY;
            if (Math.abs(dx) > 10 && Math.abs(dx) > Math.abs(dy)) moved = true;
        });

        root.addEventListener("pointerup", (e) => {
            const dx = e.clientX - startX;
            if (moved) {
                if (dx < -40) next();
                else if (dx > 40) prev();
            }
            restart();
        });
    } //  [oai_citation:5‡MDN Web Docs](https://developer.mozilla.org/en-US/docs/Web/API/Pointer_events?utm_source=chatgpt.com)

    hardRender();
    restart();
})();
