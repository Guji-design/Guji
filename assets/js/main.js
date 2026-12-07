// Menu mobile
const toggle = document.querySelector(".menu-toggle");
const mobileMenu = document.getElementById("menu-mobile");
if (toggle && mobileMenu) {
  toggle.addEventListener("click", () => {
    const open = toggle.getAttribute("aria-expanded") === "true";
    toggle.setAttribute("aria-expanded", String(!open));
    mobileMenu.hidden = open;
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
