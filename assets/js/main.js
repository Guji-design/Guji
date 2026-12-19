// Menu mobile
const toggle = document.querySelector(".menu-toggle");
const mobileMenu = document.getElementById("menu-mobile");
if (toggle && mobileMenu) {
  mobileMenu.addEventListener("click", (event) => {
    if (!event.target.closest("a")) return;
    toggle.setAttribute("aria-expanded", "false");
    mobileMenu.hidden = true;
  });
  toggle.addEventListener("click", () => {
    const open = toggle.getAttribute("aria-expanded") === "true";
    toggle.setAttribute("aria-expanded", String(!open));
    mobileMenu.hidden = open;
  });
}

const libraryGroup = document.querySelector(".nav__group");
if (libraryGroup) {
  libraryGroup.addEventListener("click", (event) => {
    if (event.target.closest(".library-menu__item")) libraryGroup.classList.add("is-dismissed");
  });
  const showLibrary = () => libraryGroup.classList.remove("is-dismissed");
  libraryGroup.addEventListener("pointerenter", showLibrary);
  libraryGroup.addEventListener("focusin", showLibrary);
  document.addEventListener("keydown", (event) => {
    if (event.key !== "Escape") return;
    if (mobileMenu && !mobileMenu.hidden) {
      mobileMenu.hidden = true;
      toggle.setAttribute("aria-expanded", "false");
      toggle.focus();
    } else if (libraryGroup.matches(":hover, :focus-within")) {
      if (libraryGroup.matches(":focus-within")) libraryGroup.querySelector("a").focus();
      libraryGroup.classList.add("is-dismissed");
    }
  });
}

// Formulaire de contact : envoi traité par inc/contact-form.php
const form = document.querySelector("[data-contact-form]");
if (form) {
  const fileInput = form.querySelector("[data-file-input]");
  const fileList = form.querySelector("[data-file-list]");

  fileInput?.addEventListener("change", () => {
    fileList.textContent = [...fileInput.files].map((f) => f.name).join(", ");
  });

  // Évite un double envoi pendant le téléversement des pièces jointes.
  form.addEventListener("submit", () => {
    form.querySelector("[type=submit]")?.setAttribute("disabled", "");
  });
}

// Photos de la page : agrandissement, navigation au clavier et geste horizontal.
const gallery = document.querySelector("[data-gallery]");
const photos = [...document.querySelectorAll(".photo__trigger")];
if (gallery && photos.length) {
  const image = gallery.querySelector("[data-gallery-image]");
  const caption = gallery.querySelector("[data-gallery-caption]");
  const count = gallery.querySelector("[data-gallery-count]");
  const previous = gallery.querySelector("[data-gallery-previous]");
  const next = gallery.querySelector("[data-gallery-next]");
  let current = 0;
  let touchStartX = null;

  function show(index) {
    current = (index + photos.length) % photos.length;
    const figure = photos[current].closest(".photo");
    const source = photos[current].querySelector("img");
    image.src = source.currentSrc || source.src;
    image.alt = source.alt;
    caption.textContent = figure.querySelector(".photo__caption")?.textContent || source.alt;
    count.textContent = `${current + 1} / ${photos.length}`;
    previous.hidden = next.hidden = photos.length < 2;
  }

  photos.forEach((trigger, index) => {
    trigger.addEventListener("click", () => {
      show(index);
      gallery.showModal();
    });
  });
  gallery.querySelector("[data-gallery-close]").addEventListener("click", () => gallery.close());
  previous.addEventListener("click", () => show(current - 1));
  next.addEventListener("click", () => show(current + 1));
  gallery.addEventListener("click", (event) => {
    if (event.target === gallery) gallery.close();
  });
  gallery.addEventListener("keydown", (event) => {
    if (event.key === "ArrowLeft") { event.preventDefault(); show(current - 1); }
    if (event.key === "ArrowRight") { event.preventDefault(); show(current + 1); }
  });
  gallery.addEventListener("touchstart", (event) => {
    touchStartX = event.changedTouches[0]?.screenX ?? null;
  }, { passive: true });
  gallery.addEventListener("touchend", (event) => {
    if (touchStartX === null) return;
    const delta = (event.changedTouches[0]?.screenX ?? touchStartX) - touchStartX;
    if (Math.abs(delta) > 50 && photos.length > 1) show(current + (delta < 0 ? 1 : -1));
    touchStartX = null;
  }, { passive: true });
}
