
// Florist Elementor Pro JS - Accessible Navigation & Hamburger Menu

document.addEventListener("DOMContentLoaded", function () {
  const toggle = document.getElementById("menu-toggle");
  const nav = document.getElementById("site-navigation");

  if (toggle && nav) {
    toggle.addEventListener("click", function () {
      const expanded = this.getAttribute("aria-expanded") === "true";
      this.setAttribute("aria-expanded", !expanded);
      nav.classList.toggle("active");
    });
  }

  const menu = document.querySelector("#primary-menu");
  if (!menu) return;

  const menuItems = menu.querySelectorAll("li.menu-item-has-children");

  menuItems.forEach((item) => {
    const link = item.querySelector("a");
    const submenu = item.querySelector("ul.sub-menu");

    if (link && submenu) {
      link.setAttribute("aria-haspopup", "true");
      link.setAttribute("aria-expanded", "false");

      link.addEventListener("keydown", function (e) {
        if (["Enter", " ", "ArrowDown"].includes(e.key)) {
          e.preventDefault();
          const expanded = link.getAttribute("aria-expanded") === "true";
          link.setAttribute("aria-expanded", !expanded);
          submenu.style.display = expanded ? "none" : "block";

          if (!expanded) {
            const firstLink = submenu.querySelector("a");
            if (firstLink) firstLink.focus();
          }
        }
      });

      const links = submenu.querySelectorAll("a");
      if (links.length) {
        links.forEach((submenuLink, idx) => {
          submenuLink.addEventListener("keydown", function (e) {
            if (e.key === "Tab") {
              if (!e.shiftKey && idx === links.length - 1) {
                e.preventDefault();
                link.focus();
              }
              if (e.shiftKey && idx === 0) {
                e.preventDefault();
                link.focus();
              }
            }
          });
        });
      }

      submenu.addEventListener("keydown", function (e) {
        if (e.key === "Escape") {
          link.focus();
          submenu.style.display = "none";
          link.setAttribute("aria-expanded", "false");
        }
      });
    }
  });
});
