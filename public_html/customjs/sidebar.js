document.addEventListener("DOMContentLoaded", () => {
  const toggleBtn = document.getElementById("toggleSidebar"); // botón en navbar
  const sidebar = document.getElementById("sidebar");         // tu <aside id="sidebar">
  const content = document.querySelector("main.content, .content");
  const storageKey = "barber_sidebar_hidden_v1";
  const openBtnId = "openSidebarBtn";

  // Safety: si no hay sidebar, no hacemos nada
  if (!sidebar) return;

  // Helper: crea el botón lateral (tab) si no existe
  function ensureOpenButton() {
    let btn = document.getElementById(openBtnId);
    if (btn) return btn;

    btn = document.createElement("button");
    btn.id = openBtnId;
    btn.type = "button";
    btn.title = "Abrir menú";
    // contenido: icono + etiqueta pequeña (opcional)
    btn.innerHTML = '<i class="bi bi-list"></i><span class="label">Menú</span>';

    // accesibilidad
    btn.setAttribute("aria-label", "Abrir menú");
    btn.setAttribute("aria-expanded", "false");

    document.body.appendChild(btn);

    // click para abrir la sidebar
    btn.addEventListener("click", () => {
      showSidebar(true);
      // si tienes toggleBtn, también sincronizamos su estado visual (si aplica)
      if (toggleBtn) toggleBtn.setAttribute("aria-pressed", "false");
    });

    return btn;
  }

  // Mostrar/Ocultar funciones
  function showSidebar(store = true) {
    sidebar.classList.remove("hidden");
    if (content) content.classList.remove("fullwidth");

    // ocultar el tab
    const openBtn = document.getElementById(openBtnId);
    if (openBtn) {
      openBtn.classList.add("hidden");
      openBtn.setAttribute("aria-hidden", "true");
      openBtn.setAttribute("aria-expanded", "false");
    }

    if (store) localStorage.setItem(storageKey, "false");
  }

  function hideSidebar(store = true) {
    sidebar.classList.add("hidden");
    if (content) content.classList.add("fullwidth");

    // mostrar el tab
    const openBtn = ensureOpenButton();
    openBtn.classList.remove("hidden");
    openBtn.setAttribute("aria-hidden", "false");
    openBtn.setAttribute("aria-expanded", "true");

    if (store) localStorage.setItem(storageKey, "true");
  }

  // Aplicar estado guardado al cargar la página
  (function applySavedState() {
    const saved = localStorage.getItem(storageKey);
    if (saved === "true") {
      hideSidebar(false); // no re-guarda al aplicar
    } else {
      showSidebar(false);
    }
  })();

  // Listener del botón del navbar (si existe)
  if (toggleBtn) {
    toggleBtn.addEventListener("click", () => {
      const hidden = sidebar.classList.toggle("hidden");
      if (content) content.classList.toggle("fullwidth", hidden);

      // mostrar/ocultar el tab acorde
      const openBtn = ensureOpenButton();
      if (hidden) {
        openBtn.classList.remove("hidden");
        openBtn.setAttribute("aria-hidden", "false");
        openBtn.setAttribute("aria-expanded", "true");
      } else {
        openBtn.classList.add("hidden");
        openBtn.setAttribute("aria-hidden", "true");
        openBtn.setAttribute("aria-expanded", "false");
      }

      localStorage.setItem(storageKey, String(hidden));
    });
  }

  // Cerrar sidebar cuando se clickea un enlace (solo en móviles/pequeñas)
  document.querySelectorAll("#sidebar .nav-link").forEach(a => {
    a.addEventListener("click", () => {
      if (window.innerWidth < 992) {
        hideSidebar(true);
      }
    });
  });

  // Si no existe el botón del navbar y el sidebar está oculto, creamos la pestaña
  // esto permite que aunque el navbar no tenga el botón, siempre puedas reabrir.
  ensureOpenButton();

  // Si el usuario hace "reset" del localStorage por consola, sincronizamos visualmente
  window.addEventListener("storage", (ev) => {
    if (ev.key === storageKey) {
      const val = ev.newValue;
      if (val === "true") hideSidebar(false);
      else showSidebar(false);
    }
  });

  // -- Opcional: click fuera para cerrar (solo en mobile cuando esté visible)
  // Si quieres que al tocar fuera se cierre, descomenta lo siguiente:
  /*
  document.addEventListener("click", (e) => {
    if (window.innerWidth >= 992) return;
    if (!sidebar.classList.contains("hidden")) {
      const withinSidebar = e.composedPath().some(n => n === sidebar);
      const withinOpenBtn = e.composedPath().some(n => n && n.id === openBtnId);
      if (!withinSidebar && !withinOpenBtn) {
        hideSidebar(true);
      }
    }
  });
  */
});

document.addEventListener("DOMContentLoaded", () => {
  const sidebar = document.getElementById("sidebar");
  const toggleBtn = document.getElementById("toggleSidebar"); // botón dentro del navbar
  const openSidebarBtn = document.getElementById("openSidebarBtn"); // botón flotante

  if (toggleBtn && sidebar && openSidebarBtn) {
    // Cerrar sidebar
    toggleBtn.addEventListener("click", () => {
      sidebar.classList.add("hidden");
      openSidebarBtn.classList.remove("hidden"); // mostrar botón flotante
    });

    // Reabrir sidebar
    openSidebarBtn.addEventListener("click", () => {
      sidebar.classList.remove("hidden");
      openSidebarBtn.classList.add("hidden"); // ocultar botón flotante
    });
  }
});
