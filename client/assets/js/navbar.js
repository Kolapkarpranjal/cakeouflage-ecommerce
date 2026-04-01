document.addEventListener("DOMContentLoaded", () => {
  // ── Scroll-aware header ──────────────────────────────────────────────────────
  const siteHeader = document.getElementById("siteHeader");
  if (siteHeader) {
    const onScroll = () => {
      siteHeader.classList.toggle("is-scrolled", window.scrollY > 10);
    };
    window.addEventListener("scroll", onScroll, { passive: true });
    onScroll(); // run once on load in case page is already scrolled
  }

  // ── Mobile drawer ────────────────────────────────────────────────────────────
  const drawer = document.getElementById("mobileDrawer");
  const mobileToggle = document.getElementById("mobileToggle");
  const mobileClose = document.getElementById("mobileClose");
  const mobileBackdrop = document.getElementById("mobileBackdrop");

  const openDrawer = () => {
    if (!drawer) return;
    drawer.classList.add("is-open");
    drawer.setAttribute("aria-hidden", "false");
    mobileToggle?.setAttribute("aria-expanded", "true");
    mobileToggle?.classList.add("is-open");
    document.body.style.overflow = "hidden";
  };

  const closeDrawer = () => {
    if (!drawer) return;
    drawer.classList.remove("is-open");
    drawer.setAttribute("aria-hidden", "true");
    mobileToggle?.setAttribute("aria-expanded", "false");
    mobileToggle?.classList.remove("is-open");
    document.body.style.overflow = "";
  };

  mobileToggle?.addEventListener("click", openDrawer);
  mobileClose?.addEventListener("click", closeDrawer);
  mobileBackdrop?.addEventListener("click", closeDrawer);

  // Close drawer on Escape
  document.addEventListener("keydown", (e) => {
    if (e.key === "Escape") {
      closeDrawer();
      closeSearch();
    }
  });

  // ── Search overlay ───────────────────────────────────────────────────────────
  const searchOverlay = document.getElementById("searchOverlay");
  const searchToggle = document.getElementById("searchToggle");
  const searchClose = document.getElementById("searchClose");
  const searchBackdrop = document.getElementById("searchBackdrop");
  const searchInput = searchOverlay?.querySelector(".search-input");

  const openSearch = () => {
    if (!searchOverlay) return;
    searchOverlay.classList.add("is-open");
    searchToggle?.setAttribute("aria-expanded", "true");
    document.body.style.overflow = "hidden";
    // Focus the input after the CSS transition starts
    setTimeout(() => searchInput?.focus(), 80);
  };

  const closeSearch = () => {
    if (!searchOverlay) return;
    searchOverlay.classList.remove("is-open");
    searchToggle?.setAttribute("aria-expanded", "false");
    document.body.style.overflow = "";
  };

  searchToggle?.addEventListener("click", openSearch);
  searchClose?.addEventListener("click", closeSearch);
  searchBackdrop?.addEventListener("click", closeSearch);

  // ── Cart count sync ──────────────────────────────────────────────────────────
  // Mirror desktop #cartCount into mobile #cartCountMobile
  const cartCountDesktop = document.getElementById("cartCount");
  const cartCountMobile = document.getElementById("cartCountMobile");

  if (cartCountDesktop && cartCountMobile) {
    // Use a MutationObserver so any update to the desktop bubble is automatically
    // reflected in the mobile bubble without coupling cart.js to this file.
    const observer = new MutationObserver(() => {
      cartCountMobile.textContent = cartCountDesktop.textContent;
    });
    observer.observe(cartCountDesktop, { childList: true, characterData: true, subtree: true });

    // Seed from localStorage immediately so mobile shows the right count on paint
    const stored = localStorage.getItem("cakeouflage_cart_count");
    if (stored !== null) {
      const n = parseInt(stored, 10);
      if (Number.isFinite(n)) {
        cartCountDesktop.textContent = String(n);
        cartCountMobile.textContent = String(n);
      }
    }
  }
});
