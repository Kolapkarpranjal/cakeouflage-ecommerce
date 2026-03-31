document.addEventListener("DOMContentLoaded", () => {
  const drawer = document.getElementById("mobileDrawer");
  const openButton = document.querySelector("[data-mobile-toggle]");
  const closeButton = document.querySelector("[data-mobile-close]");

  if (!drawer || !openButton || !closeButton) {
    return;
  }

  openButton.addEventListener("click", () => {
    drawer.classList.add("is-open");
    drawer.setAttribute("aria-hidden", "false");
  });

  closeButton.addEventListener("click", () => {
    drawer.classList.remove("is-open");
    drawer.setAttribute("aria-hidden", "true");
  });
});
