(() => {
  const viewport = document.getElementById("campaignsViewport");
  const track = document.getElementById("campaignsTrack");
  const dotsWrap = document.getElementById("campaignsDots");
  const prev = document.querySelector(".campaigns-nav--prev");
  const next = document.querySelector(".campaigns-nav--next");

  if (!viewport || !track || !dotsWrap) return;

  const cards = [...track.querySelectorAll(".campaign-card")];
  if (!cards.length) return;

  // =========================
  // Clickable card (بدون كسر الزر)
  // =========================
  cards.forEach(card => {
    card.addEventListener("click", (e) => {
      if (e.target.closest("a, button")) return;
      const href = card.dataset.href;
      if (href) window.location.href = href;
    });
  });

  // =========================
  // Step = عرض كرت + gap
  // =========================
  const getGap = () => parseFloat(getComputedStyle(track).gap) || 16;

  const getStep = () => {
    const card = cards[0];
    if (!card) return 320;
    return card.getBoundingClientRect().width + getGap();
  };

  // =========================
  // Arrows (RTL)
  // =========================
  const goPrev = () => viewport.scrollBy({ left: +getStep(), behavior: "smooth" }); // يمين
  const goNext = () => viewport.scrollBy({ left: -getStep(), behavior: "smooth" }); // يسار

  prev?.addEventListener("click", goPrev);
  next?.addEventListener("click", goNext);

  // =========================
  // Dots (عددها = عدد الكروت)
  // =========================
  dotsWrap.innerHTML = "";
  const dots = cards.map((_, i) => {
    const b = document.createElement("button");
    b.type = "button";
    b.className = "campaigns-dot";
    b.setAttribute("aria-label", `انتقال إلى عنصر ${i + 1}`);
    b.addEventListener("click", () => {
      viewport.scrollTo({ left: i * getStep(), behavior: "smooth" });
    });
    dotsWrap.appendChild(b);
    return b;
  });

  const getActiveIndex = () => Math.round(viewport.scrollLeft / getStep());

  const setActiveDot = () => {
    const idx = Math.max(0, Math.min(dots.length - 1, getActiveIndex()));
    dots.forEach((d, i) => d.classList.toggle("is-active", i === idx));
  };

  viewport.addEventListener("scroll", () => window.requestAnimationFrame(setActiveDot));
  window.addEventListener("resize", () => setActiveDot());
  setActiveDot();

  // =========================
  // Auto Play (اختياري)
  // =========================
  let autoMs = 3500; // ✅ غيرها: 2000/3000/5000...
  let timer = null;

  const startAuto = () => {
    stopAuto();
    timer = setInterval(() => {
      // لف تلقائي: إذا وصلنا النهاية، ارجع للأول
      const step = getStep();
      const maxScroll = viewport.scrollWidth - viewport.clientWidth;
      const atEnd = viewport.scrollLeft >= maxScroll - (step / 2);

      if (atEnd) {
        viewport.scrollTo({ left: 0, behavior: "smooth" });
      } else {
        goNext();
      }
    }, autoMs);
  };

  const stopAuto = () => {
    if (timer) clearInterval(timer);
    timer = null;
  };

  // إيقاف عند مرور الماوس (دسكتوب)
  viewport.addEventListener("mouseenter", stopAuto);
  viewport.addEventListener("mouseleave", startAuto);

  // إيقاف عند لمس المستخدم (موبايل)
  viewport.addEventListener("touchstart", stopAuto, { passive: true });
  viewport.addEventListener("touchend", startAuto, { passive: true });

  startAuto();
})();
(() => {
  const viewport = document.getElementById("reportsViewport");
  const track = document.getElementById("reportsTrack");
  const dotsWrap = document.getElementById("reportsDots");
  const prev = document.querySelector(".reports-nav--prev");
  const next = document.querySelector(".reports-nav--next");

  if (!viewport || !track || !dotsWrap) return;

  const cards = [...track.querySelectorAll(".report-slide")];
  if (!cards.length) return;

  // ✅ اكتشاف الاتجاه من أقرب عنصر dir أو من html
  const getDir = () => {
    const dirEl = viewport.closest("[dir]") || document.documentElement;
    return (dirEl.getAttribute("dir") || "ltr").toLowerCase();
  };
  const isRtl = () => getDir() === "rtl";

  const getGap = () => parseFloat(getComputedStyle(track).gap) || 14;

  const getVisible = () => {
    const w = window.innerWidth;
    if (w <= 640) return 1;
    if (w <= 980) return 2;
    return 3;
  };

  const getStep = () => cards[0].getBoundingClientRect().width + getGap();
  const getMaxIndex = () => Math.max(0, cards.length - getVisible());

  let index = 0;

  const buildDots = () => {
    dotsWrap.innerHTML = "";
    const pages = getMaxIndex() + 1;

    for (let i = 0; i < pages; i++) {
      const b = document.createElement("button");
      b.type = "button";
      b.className = "reports-dot";
      b.addEventListener("click", () => {
        index = i;
        render();
        restartAuto();
      });
      dotsWrap.appendChild(b);
    }
  };

  const render = () => {
    const step = getStep();

    // ✅ RTL: +   |  LTR: -
    const sign = isRtl() ? 1 : -1;
    track.style.transform = `translateX(${sign * index * step}px)`;

    const dots = [...dotsWrap.querySelectorAll(".reports-dot")];
    dots.forEach((d, i) => d.classList.toggle("is-active", i === index));
  };

  const goPrev = () => {
    index = Math.max(0, index - 1);
    render();
    restartAuto();
  };

  const goNext = () => {
    index = Math.min(getMaxIndex(), index + 1);
    render();
    restartAuto();
  };

  prev?.addEventListener("click", goPrev);
  next?.addEventListener("click", goNext);

  window.addEventListener("resize", () => {
    buildDots();
    index = Math.min(index, getMaxIndex());
    render();
  });

  buildDots();
  render();

  // ✅ Auto Play
  const autoMs = 3000;
  let timer = null;

  const startAuto = () => {
    stopAuto();
    timer = setInterval(() => {
      index = (index >= getMaxIndex()) ? 0 : index + 1;
      render();
    }, autoMs);
  };

  const stopAuto = () => {
    if (timer) clearInterval(timer);
    timer = null;
  };

  const restartAuto = () => startAuto();

  viewport.addEventListener("mouseenter", stopAuto);
  viewport.addEventListener("mouseleave", startAuto);
  viewport.addEventListener("touchstart", stopAuto, { passive: true });
  viewport.addEventListener("touchend", startAuto, { passive: true });

  startAuto();
})();
(function () {
  const tabsWrap = document.querySelector('.jood-stats__tabs');
  if (!tabsWrap) return;

  const endpoint = tabsWrap.dataset.endpoint;

  const els = {
    distributed: document.getElementById('stat-distributed'),
    total: document.getElementById('stat-total'),
    projects: document.getElementById('stat-projects'),
    donors: document.getElementById('stat-donors'),
  };

  const nf = new Intl.NumberFormat('ar');

  function setLoading(on){
    tabsWrap.querySelectorAll('.tab').forEach(btn => {
      btn.disabled = on;
      btn.style.opacity = on ? '0.7' : '1';
      btn.style.cursor = on ? 'wait' : 'pointer';
    });
  }

  async function load(period){
    setLoading(true);
    try{
      const url = new URL(endpoint, window.location.origin);
      url.searchParams.set('period', period);

      const res = await fetch(url.toString(), { headers: { 'Accept': 'application/json' }});
      const data = await res.json();

      els.distributed.textContent = nf.format(Math.round(Number(data.distributed || 0)));
      els.total.textContent       = nf.format(Math.round(Number(data.total_collected || 0)));
      els.projects.textContent    = nf.format(Math.round(Number(data.projects_donations || 0)));
      els.donors.textContent      = nf.format(Math.round(Number(data.donors_count || 0)));

      tabsWrap.querySelectorAll('.tab').forEach(b => {
        b.classList.toggle('active', b.dataset.period === period);
      });

      // تحديث الرابط بدون Reload (مثل جود)
      const newUrl = new URL(window.location.href);
      newUrl.searchParams.set('period', period);
      newUrl.hash = 'donation-stats';
      history.replaceState({}, '', newUrl.toString());

    }catch(e){
      console.error(e);
    }finally{
      setLoading(false);
    }
  }

  tabsWrap.addEventListener('click', (e) => {
    const btn = e.target.closest('.tab');
    if (!btn) return;
    load(btn.dataset.period);
  });
})();
