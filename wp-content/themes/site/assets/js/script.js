window.addEventListener("scroll", function () {
  const header = document.querySelector("header.site-header");
  if (window.scrollY > 10) {
    header.classList.add("scrolled");
  } else {
    header.classList.remove("scrolled");
  }
});

document.addEventListener("DOMContentLoaded", function () {
  const menuIcon = document.getElementById("mobileMenuIcon");
  const mobileMenu = document.getElementById("mobileMenu");

  const overlay = document.createElement("div");
  overlay.className = "mobile-menu-overlay";
  document.body.appendChild(overlay);

  function toggleMobileMenu() {
    menuIcon.classList.toggle("active");
    mobileMenu.classList.toggle("active");
    overlay.classList.toggle("active");
    document.body.style.overflow = mobileMenu.classList.contains("active")
      ? "hidden"
      : "";
  }

  menuIcon.addEventListener("click", toggleMobileMenu);

  overlay.addEventListener("click", toggleMobileMenu);

  document.addEventListener("keydown", function (e) {
    if (e.key === "Escape" && mobileMenu.classList.contains("active")) {
      toggleMobileMenu();
    }
  });

  mobileMenu.addEventListener("click", function (e) {
    if (e.target.tagName === "A") {
      setTimeout(toggleMobileMenu, 300);
    }
  });
});
