(() => {
  "use strict";

  const DATA_KEY = "13demarzo-static-data-v1";
  const CART_KEY = "13demarzo-static-cart-v1";
  const ADMIN_KEY = "13demarzo-static-admin";
  const app = document.getElementById("app");
  const money = new Intl.NumberFormat("es-AR", {
    style: "currency",
    currency: "ARS",
    maximumFractionDigits: 0,
  });
  const categorySeed = [
    { id: "polleria", name: "Pollería", slug: "polleria", sort_order: 0 },
    { id: "carniceria", name: "Carnicería", slug: "carniceria", sort_order: 1 },
    { id: "verduleria", name: "Verdulería", slug: "verduleria", sort_order: 2 },
    { id: "bazar", name: "Bazar", slug: "bazar", sort_order: 3 },
    { id: "almacen", name: "Almacén", slug: "almacen", sort_order: 4 },
    { id: "bebidas", name: "Bebidas", slug: "bebidas", sort_order: 5 },
  ];
  const productRows = [
    ["polleria", "Pollo entero", "Fresco, listo para cocinar", 3200, "kg", 0.5, 24],
    ["polleria", "Pechuga de pollo", "Deshuesada y sin piel", 6900, "kg", 0.25, 16],
    ["polleria", "Pata muslo", "Ideal para horno", 3900, "kg", 0.5, 18],
    ["polleria", "Alitas de pollo", "Para horno o parrilla", 3400, "kg", 0.5, 10],
    ["polleria", "Suprema rebozada", "Lista para cocinar", 7600, "kg", 0.25, 8],
    ["carniceria", "Asado", "Corte seleccionado", 12500, "kg", 0.5, 18],
    ["carniceria", "Milanesa de ternera", "Cortada fina", 14800, "kg", 0.25, 12],
    ["carniceria", "Carne picada", "Especial, recién molida", 8900, "kg", 0.25, 20],
    ["carniceria", "Vacío", "Para la parrilla", 13900, "kg", 0.5, 7],
    ["carniceria", "Chorizo puro cerdo", "Por unidad", 1600, "unit", 1, 24],
    ["verduleria", "Tomate", "Fresco de estación", 2600, "kg", 0.5, 22],
    ["verduleria", "Papa", "Lavada, selección", 1200, "kg", 1, 40],
    ["verduleria", "Banana", "Dulce y fresca", 2200, "kg", 0.5, 18],
    ["verduleria", "Manzana roja", "Por kilo", 2800, "kg", 0.5, 0],
    ["verduleria", "Cebolla", "Malla seleccionada", 1100, "kg", 0.5, 30],
    ["verduleria", "Lechuga", "Planta fresca", 1400, "unit", 1, 14],
    ["bazar", "Escobillón", "Cerdas resistentes", 4200, "unit", 1, 6],
    ["bazar", "Detergente 750 ml", "Limón", 1800, "unit", 1, 17],
    ["bazar", "Esponja multiuso", "Pack x 2", 950, "unit", 1, 21],
    ["bazar", "Lavandina 1 litro", "Clásica", 1200, "unit", 1, 0],
    ["almacen", "Yerba mate 1 kg", "Sabor tradicional", 3900, "unit", 1, 25],
    ["almacen", "Fideos spaghetti 500 g", "Harina de trigo", 1150, "unit", 1, 30],
    ["almacen", "Arroz largo fino 1 kg", "Calidad seleccionada", 1800, "unit", 1, 22],
    ["almacen", "Aceite de girasol 900 ml", "Botella", 2600, "unit", 1, 15],
    ["almacen", "Azúcar 1 kg", "Paquete", 1300, "unit", 1, 19],
    ["almacen", "Harina 000 1 kg", "Paquete", 1050, "unit", 1, 26],
    ["bebidas", "Gaseosa cola 2.25 L", "Botella descartable", 3100, "unit", 1, 16],
    ["bebidas", "Agua sin gas 2 L", "Botella", 1300, "unit", 1, 28],
    ["bebidas", "Jugo naranja 1 L", "Listo para tomar", 1900, "unit", 1, 12],
    ["bebidas", "Cerveza rubia 1 L", "Envase retornable", 2400, "unit", 1, 10],
    ["bebidas", "Soda 1.5 L", "Botella descartable", 900, "unit", 1, 8],
    ["almacen", "Galletitas surtidas", "Paquete familiar", 1450, "unit", 1, 13],
  ];
  const seedData = {
    categories: categorySeed.map((category) => ({ ...category })),
    products: productRows.map(([category_id, name, description, price, unit, step, stock], index) => ({
      id: `producto-${index + 1}`,
      category_id,
      name,
      description,
      price,
      unit,
      step,
      stock,
      is_active: index !== 31,
    })),
    settings: {
      store_name: "13 de Marzo",
      whatsapp_number: "5490000000000",
      opening_hours: "Lun a sáb · 8:30 a 13:00 y 17:00 a 21:00",
      notice: "¡Gracias por elegirnos! Consultá por productos de temporada.",
    },
  };
  const art = {
    polleria: ["🍗", "art-polleria"],
    carniceria: ["🥩", "art-carniceria"],
    verduleria: ["🥬", "art-verduleria"],
    bazar: ["🧹", "art-bazar"],
    almacen: ["🧉", "art-almacen"],
    bebidas: ["🥤", "art-bebidas"],
  };
  let flash = null;
  let bulkPreview = null;

  function readStorage(key, fallback) {
    try {
      const saved = localStorage.getItem(key);
      return saved ? JSON.parse(saved) : fallback;
    } catch (error) {
      console.error(`No se pudo leer ${key} del almacenamiento local.`, error);
      flash = { message: "No se pudieron leer datos guardados en este navegador.", kind: "error" };
      return fallback;
    }
  }

  let data = readStorage(DATA_KEY, seedData);
  if (!data || !Array.isArray(data.categories) || !Array.isArray(data.products) || !data.settings) {
    data = clone(seedData);
    flash = { message: "Los datos guardados no eran válidos; se cargaron los datos de ejemplo.", kind: "warning" };
  } else {
    data = clone(data);
  }
  let cart = readStorage(CART_KEY, []);
  if (!Array.isArray(cart)) cart = [];

  function saveStorage(key, value) {
    try {
      localStorage.setItem(key, JSON.stringify(value));
      return true;
    } catch (error) {
      console.error(`No se pudo guardar ${key} en el almacenamiento local.`, error);
      flash = { message: "No se pudieron guardar los cambios. Revisá el almacenamiento del navegador.", kind: "error" };
      return false;
    }
  }

  function persistData() {
    return saveStorage(DATA_KEY, data);
  }

  function persistCart() {
    return saveStorage(CART_KEY, cart);
  }

  function showNotice(message, kind = "success") {
    if (flash?.kind === "error" && kind !== "error") return;
    flash = { message, kind };
  }

  function clone(value) {
    return JSON.parse(JSON.stringify(value));
  }

  function escapeHtml(value) {
    return String(value ?? "").replace(/[&<>"']/g, (character) => ({
      "&": "&amp;",
      "<": "&lt;",
      ">": "&gt;",
      '"': "&quot;",
      "'": "&#39;",
    })[character]);
  }

  function formatMoney(value) {
    return money.format(Number(value) || 0);
  }

  function formatNumber(value) {
    return new Intl.NumberFormat("es-AR", { maximumFractionDigits: 2 }).format(Number(value) || 0);
  }

  function formatQuantity(quantity, unit) {
    return `${formatNumber(quantity)} ${unit === "kg" ? "kg" : "u."}`;
  }

  function slugify(value) {
    return value.normalize("NFD").replace(/[\u0300-\u036f]/g, "")
      .toLowerCase().replace(/[^a-z0-9]+/g, "-").replace(/(^-|-$)/g, "") || `rubro-${Date.now()}`;
  }

  function categoryName(categoryId) {
    return data.categories.find((category) => category.id === categoryId)?.name ?? "Sin rubro";
  }

  function findProduct(productId) {
    return data.products.find((product) => product.id === productId);
  }

  function route() {
    return new URLSearchParams(window.location.search).get("page") || "catalog";
  }

  function go(page = "catalog", params = {}, preserveFlash = false) {
    const url = new URL(window.location.href);
    url.search = "";
    if (page !== "catalog") url.searchParams.set("page", page);
    Object.entries(params).forEach(([key, value]) => {
      if (value !== "" && value !== null && value !== undefined) url.searchParams.set(key, value);
    });
    window.history.pushState({}, "", url);
    if (!preserveFlash) flash = null;
    render();
    window.scrollTo(0, 0);
  }

  function header(admin = false) {
    const count = cart.reduce((total, item) => total + Number(item.quantity), 0);
    return `<header class="site-header"><div class="header-inner">
      <a class="brand" href="?"><span class="brand-name">${escapeHtml(data.settings.store_name)}</span>
      <span class="brand-hours">${escapeHtml(data.settings.opening_hours)}</span></a>
      ${admin
        ? `<button class="button outline" type="button" data-action="logout">Salir del panel</button>`
        : `<a class="button primary cart-link" href="?page=cart" aria-label="Abrir carrito"><span>🛒</span><span class="cart-label">Mi carrito</span><span class="cart-count">${formatNumber(count)}</span></a>`}
    </div></header>`;
  }

  function notice() {
    if (!flash) return "";
    return `<div class="notice-wrap"><p class="notice ${escapeHtml(flash.kind || "success")}" role="status">${escapeHtml(flash.message)}</p></div>`;
  }

  function productCard(product) {
    const quantity = Number(cart.find((item) => item.productId === product.id)?.quantity ?? 0);
    const [emoji, artClass] = art[product.category_id] ?? ["🛍️", "art-bazar"];
    const soldOut = Number(product.stock) <= 0;
    const counter = quantity > 0
      ? `<div class="quantity-control">
          <button type="button" data-action="decrease" data-id="${escapeHtml(product.id)}" aria-label="Quitar ${escapeHtml(product.name)}">−</button>
          <strong>${formatQuantity(quantity, product.unit)}</strong>
          <button type="button" data-action="add" data-id="${escapeHtml(product.id)}" aria-label="Agregar ${escapeHtml(product.name)}">+</button>
        </div>`
      : `<button class="button primary wide" type="button" data-action="add" data-id="${escapeHtml(product.id)}">Agregar</button>`;
    return `<article class="product-card">
      <div class="product-art ${artClass}" role="img" aria-label="${escapeHtml(categoryName(product.category_id))}"><span>${emoji}</span></div>
      <div class="product-info">
        <div class="product-title-row"><h2>${escapeHtml(product.name)}</h2>${soldOut ? '<span class="badge sold-out">Agotado</span>' : ""}</div>
        ${product.description ? `<p class="product-description">${escapeHtml(product.description)}</p>` : ""}
        <p class="price">${formatMoney(product.price)} <small>${product.unit === "kg" ? "/ kg" : "/ u."}</small></p>
        ${soldOut ? '<button class="button disabled wide" type="button" disabled>Sin stock</button>' : counter}
      </div>
    </article>`;
  }

  function renderCatalog() {
    const params = new URLSearchParams(window.location.search);
    const query = (params.get("q") || "").trim().toLocaleLowerCase("es-AR");
    const selectedCategory = params.get("category") || "all";
    const products = data.products.filter((product) => product.is_active)
      .filter((product) => selectedCategory === "all" || product.category_id === selectedCategory)
      .filter((product) => product.name.toLocaleLowerCase("es-AR").includes(query));
    const categories = [...data.categories].sort((a, b) => a.sort_order - b.sort_order);
    const cartTotal = cart.reduce((sum, item) => {
      const product = findProduct(item.productId);
      return sum + (product ? Number(product.price) * Number(item.quantity) : 0);
    }, 0);
    app.innerHTML = `${header()}${notice()}<main class="container catalog">
      ${data.settings.notice ? `<p class="store-notice">${escapeHtml(data.settings.notice)}</p>` : ""}
      <section class="intro"><p class="eyebrow">El almacén del barrio</p><h1>Lo rico y lo útil, cerca de casa</h1><p class="muted">Elegí tus productos y armá tu pedido para confirmar por WhatsApp.</p></section>
      <form class="search-form" id="search-form"><label class="sr-only" for="catalog-search">Buscar productos</label><span aria-hidden="true">⌕</span>
        <input id="catalog-search" name="q" value="${escapeHtml(params.get("q") || "")}" placeholder="¿Qué estás buscando?">
        <button class="button outline" type="submit">Buscar</button></form>
      <nav class="chips" aria-label="Rubros"><button type="button" class="chip ${selectedCategory === "all" ? "selected" : ""}" data-category="all">Todos</button>
        ${categories.map((category) => `<button type="button" class="chip ${selectedCategory === category.id ? "selected" : ""}" data-category="${escapeHtml(category.id)}">${escapeHtml(category.name)}</button>`).join("")}</nav>
      ${products.length ? `<div class="product-grid">${products.map(productCard).join("")}</div>` : `<div class="empty-state"><h2>No encontramos productos</h2><p>Probá con otra búsqueda o rubro.</p></div>`}
      <footer class="site-footer"><button type="button" class="link-button" data-nav="login">Acceso administración</button></footer>
    </main>
    ${cart.length ? `<a class="mobile-cart" href="?page=cart"><span>🛒 Ver carrito</span><strong>${formatMoney(cartTotal)}</strong></a>` : ""}`;
    document.getElementById("search-form").addEventListener("submit", (event) => {
      event.preventDefault();
      const currentCategory = new URLSearchParams(window.location.search).get("category");
      go("catalog", { q: document.getElementById("catalog-search").value.trim(), category: currentCategory });
    });
    document.querySelectorAll("[data-category]").forEach((button) => {
      button.addEventListener("click", () => {
        const q = new URLSearchParams(window.location.search).get("q");
        const category = button.dataset.category;
        go("catalog", { q, category: category === "all" ? "" : category });
      });
    });
  }

  function refreshCartPrices() {
    let changed = false;
    cart = cart.map((item) => {
      const product = findProduct(item.productId);
      if (!product) return item;
      if (Number(item.price) !== Number(product.price)) changed = true;
      return { ...item, name: product.name, price: product.price, unit: product.unit, step: product.step };
    });
    if (changed) {
      persistCart();
      showNotice("Actualizamos los precios del carrito según el catálogo vigente.", "warning");
    }
  }

  function renderCart() {
    refreshCartPrices();
    const issues = cart.filter((item) => {
      const product = findProduct(item.productId);
      return !product || !product.is_active || Number(product.stock) <= 0;
    });
    const total = cart.reduce((sum, item) => sum + Number(item.price) * Number(item.quantity), 0);
    app.innerHTML = `${header()}${notice()}<main class="container narrow">
      <a class="back-link" href="?">← Seguir comprando</a><h1 class="page-title">Tu pedido</h1>
      ${issues.length ? '<p class="notice warning">Hay productos agotados o inactivos. Quitalos para continuar.</p>' : ""}
      ${cart.length === 0 ? `<section class="empty-state"><div class="empty-icon">🛍️</div><h2>Tu carrito está vacío</h2><p>El catálogo está lleno de cosas ricas y útiles.</p><a class="button primary" href="?">Volver al catálogo</a></section>` : `
        <div class="cart-list">${cart.map((item) => {
          const product = findProduct(item.productId);
          const unavailable = !product || !product.is_active || Number(product.stock) <= 0;
          return `<article class="cart-item"><div class="cart-item-heading"><div><h2>${escapeHtml(item.name)}</h2>
            <p class="muted">${formatMoney(item.price)} ${item.unit === "kg" ? "/ kg" : "/ u."}${unavailable ? ' · <strong class="text-red">No disponible</strong>' : ""}</p></div>
            <button type="button" class="icon-button danger" data-action="remove" data-id="${escapeHtml(item.productId)}" aria-label="Quitar ${escapeHtml(item.name)}">×</button></div>
            <div class="cart-item-bottom"><div class="quantity-control compact">
              <button type="button" data-action="decrease" data-id="${escapeHtml(item.productId)}" aria-label="Restar cantidad">−</button>
              <strong>${formatQuantity(item.quantity, item.unit)}</strong>
              <button type="button" data-action="add" data-id="${escapeHtml(item.productId)}" aria-label="Sumar cantidad" ${unavailable ? "disabled" : ""}>+</button>
            </div><strong>${formatMoney(Number(item.price) * Number(item.quantity))}</strong></div></article>`;
        }).join("")}</div>
        <div class="clear-cart"><button type="button" class="text-button" data-action="clear-cart">Vaciar carrito</button></div>
        <section class="total-box"><div class="total-line"><strong>Total estimado</strong><strong class="total-price">${formatMoney(total)}</strong></div>
          <p>Los productos vendidos por kilo son estimados: el importe final se confirma después del pesaje. El pedido se confirma por WhatsApp.</p></section>
        <section class="form-card"><h2>¿Cómo te lo preparamos?</h2>
          <form id="whatsapp-form" class="stack">
            <label>Tu nombre <span class="text-red">*</span><input name="customer_name" required autocomplete="name"></label>
            <fieldset class="delivery-options"><legend>Tipo de entrega</legend>
              <label><input type="radio" name="delivery" value="retiro" checked> Retiro por el local</label>
              <label><input type="radio" name="delivery" value="envio"> Envío a domicilio</label>
            </fieldset>
            <label>Dirección <span class="text-red">(obligatoria si elegís envío)</span><input id="delivery-address" name="address" autocomplete="street-address"></label>
            <label>Notas (opcional)<textarea name="notes" rows="3" placeholder="Alguna indicación para tu pedido…"></textarea></label>
            <button class="button primary wide tall" type="submit" ${issues.length ? "disabled" : ""}>Enviar pedido por WhatsApp</button>
            ${issues.length ? '<p class="text-red small">Quitá los productos no disponibles antes de enviar el pedido.</p>' : ""}
          </form>
        </section>`}
    </main>`;
    const address = document.getElementById("delivery-address");
    const deliveryRadios = document.querySelectorAll('input[name="delivery"]');
    const updateAddress = () => {
      if (address) address.required = document.querySelector('input[name="delivery"]:checked')?.value === "envio";
    };
    deliveryRadios.forEach((radio) => radio.addEventListener("change", updateAddress));
    updateAddress();
    const orderForm = document.getElementById("whatsapp-form");
    if (orderForm) {
      orderForm.addEventListener("submit", (event) => {
        event.preventDefault();
        if (!orderForm.reportValidity()) return;
        const formData = new FormData(orderForm);
        const lines = [`¡Hola! Quiero hacer un pedido en ${data.settings.store_name}.`, ""];
        let orderTotal = 0;
        cart.forEach((item) => {
          const subtotal = Number(item.price) * Number(item.quantity);
          orderTotal += subtotal;
          lines.push(`• ${formatQuantity(item.quantity, item.unit)} ${item.name} — ${formatMoney(subtotal)}`);
        });
        lines.push("", `Total estimado: ${formatMoney(orderTotal)}`);
        lines.push("Los productos por kilo se pesan al preparar el pedido; el total puede variar.", "");
        lines.push(`Nombre: ${String(formData.get("customer_name")).trim()}`);
        lines.push(`Entrega: ${formData.get("delivery") === "envio" ? "Envío a domicilio" : "Retiro por el local"}`);
        if (formData.get("delivery") === "envio") lines.push(`Dirección: ${String(formData.get("address")).trim()}`);
        if (String(formData.get("notes")).trim()) lines.push(`Notas: ${String(formData.get("notes")).trim()}`);
        const phone = String(data.settings.whatsapp_number).replace(/\D/g, "");
        const url = `https://wa.me/${phone}?text=${encodeURIComponent(lines.join("\n"))}`;
        window.open(url, "_blank", "noopener,noreferrer");
      });
    }
  }

  function renderLogin() {
    app.innerHTML = `<main class="login-wrap"><section class="login-card"><a class="back-link" href="?">← Volver al catálogo</a>
      <p class="eyebrow">Administración</p><h1>Ingresá al panel</h1><p class="muted">Acceso de demostración para evaluar el catálogo.</p>
      <div class="demo-hint"><strong>Credenciales demo</strong><br>Usuario: <code>demo</code> · Contraseña: <code>demo1234</code></div>
      ${notice()}<form id="login-form" class="stack"><label>Usuario<input name="username" autocomplete="username" required></label>
      <label>Contraseña<input type="password" name="password" autocomplete="current-password" required></label>
      <button class="button primary wide" type="submit">Entrar al panel</button></form>
      <p class="small muted">En GitHub Pages el acceso es una simulación del lado del navegador; no protege datos reales.</p></section></main>`;
    document.getElementById("login-form").addEventListener("submit", (event) => {
      event.preventDefault();
      const values = new FormData(event.currentTarget);
      if (values.get("username") !== "demo" || values.get("password") !== "demo1234") {
        flash = { message: "El usuario o la contraseña no coinciden.", kind: "error" };
        renderLogin();
        return;
      }
      try {
        sessionStorage.setItem(ADMIN_KEY, "ok");
      } catch (error) {
        console.error("No se pudo guardar la sesión de demostración.", error);
      }
      showNotice("¡Bienvenido al panel de administración!");
      go("admin", {}, true);
    });
  }

  function adminProduct(product) {
    return `<article class="admin-product"><div class="admin-product-title"><div><h3>${escapeHtml(product.name)}</h3>
      <p>${escapeHtml(categoryName(product.category_id))} · ${product.unit === "kg" ? "por kg" : "por unidad"} · paso ${escapeHtml(product.step)}</p></div>
      <button class="button small outline" type="button" data-action="edit-product" data-id="${escapeHtml(product.id)}">Editar</button></div>
      <form class="inline-product-form" data-inline-product="${escapeHtml(product.id)}"><label>Precio ($)<input name="price" type="number" min="1" step="1" required value="${escapeHtml(product.price)}"></label>
      <label>Stock<input name="stock" type="number" min="0" step="${product.unit === "kg" ? "0.25" : "1"}" required value="${escapeHtml(product.stock)}"></label>
      <label class="switch-label"><input name="is_active" type="checkbox" ${product.is_active ? "checked" : ""}> Activo</label>
      <button class="button outline small save-inline" type="submit">Guardar</button></form></article>`;
  }

  function renderProductEditor(productId) {
    const product = productId === "new" ? {
      id: "", category_id: data.categories[0]?.id ?? "", name: "", description: "",
      price: "", unit: "unit", step: 1, stock: 0, is_active: true,
    } : findProduct(productId);
    if (!product) return "";
    return `<section class="admin-section editor-section" id="editor"><div class="section-heading"><div><h2>${product.id ? "Editar producto" : "Nuevo producto"}</h2><p>Completá los datos del producto.</p></div>
      <button class="icon-button" type="button" data-action="close-editor" aria-label="Cerrar editor">×</button></div>
      <form id="product-editor-form" class="admin-form-grid"><input type="hidden" name="id" value="${escapeHtml(product.id)}">
      <label class="span-two">Nombre<input name="name" required value="${escapeHtml(product.name)}"></label>
      <label>Rubro<select name="category_id"><option value="">Sin rubro</option>${data.categories.map((category) => `<option value="${escapeHtml(category.id)}" ${product.category_id === category.id ? "selected" : ""}>${escapeHtml(category.name)}</option>`).join("")}</select></label>
      <label>Unidad<select name="unit"><option value="unit" ${product.unit === "unit" ? "selected" : ""}>Por unidad</option><option value="kg" ${product.unit === "kg" ? "selected" : ""}>Por kilo</option></select></label>
      <label>Paso de cantidad<input name="step" type="number" min="0.01" step="0.01" required value="${escapeHtml(product.step)}"></label>
      <label>Precio (ARS)<input name="price" type="number" min="1" step="1" required value="${escapeHtml(product.price)}"></label>
      <label>Stock<input name="stock" type="number" min="0" step="0.25" required value="${escapeHtml(product.stock)}"></label>
      <label class="span-two">Descripción<textarea name="description" rows="3">${escapeHtml(product.description)}</textarea></label>
      <label class="check-label span-two"><input name="is_active" type="checkbox" ${product.is_active ? "checked" : ""}> Visible en el catálogo</label>
      <div class="form-actions span-two"><button class="button primary" type="submit">Guardar producto</button><button class="button outline" type="button" data-action="close-editor">Cancelar</button></div>
      </form></section>`;
  }

  function bulkProducts() {
    if (!bulkPreview) return [];
    return data.products.filter((product) => bulkPreview.categoryId === "all" || product.category_id === bulkPreview.categoryId)
      .map((product) => ({ ...product, newPrice: Math.max(1, Math.round(Number(product.price) * (1 + bulkPreview.percent / 100))) }));
  }

  function renderAdmin() {
    let adminOk = false;
    try {
      adminOk = sessionStorage.getItem(ADMIN_KEY) === "ok";
    } catch (error) {
      console.error("No se pudo revisar la sesión de demostración.", error);
    }
    if (!adminOk) {
      go("login");
      return;
    }
    const params = new URLSearchParams(window.location.search);
    const query = (params.get("q") || "").trim().toLocaleLowerCase("es-AR");
    const selectedCategory = params.get("category") || "all";
    const products = data.products.filter((product) =>
      (selectedCategory === "all" || product.category_id === selectedCategory)
      && product.name.toLocaleLowerCase("es-AR").includes(query))
      .sort((a, b) => a.name.localeCompare(b.name, "es-AR"));
    app.innerHTML = `${header(true)}${notice()}<main class="container admin">
      <div class="admin-heading"><div><p class="eyebrow">Panel de control</p><h1>${escapeHtml(data.settings.store_name)}</h1></div>
      <button class="button outline" type="button" data-action="export-csv">↓ Exportar CSV</button></div>
      <p class="admin-intro">Los cambios se guardan en este navegador y se mantienen al recargar la página.</p>
      <section class="admin-section"><div class="section-heading"><div><h2>Productos</h2><p>Precio y stock se guardan al salir del campo.</p></div><button class="button primary" type="button" data-action="edit-product" data-id="new">＋ Nuevo</button></div>
        <form class="admin-filters" id="admin-filter-form"><input name="q" value="${escapeHtml(params.get("q") || "")}" placeholder="Buscar por nombre…" aria-label="Buscar producto">
          <select name="category" aria-label="Filtrar por rubro"><option value="all">Todos los rubros</option>${data.categories.map((category) => `<option value="${escapeHtml(category.id)}" ${selectedCategory === category.id ? "selected" : ""}>${escapeHtml(category.name)}</option>`).join("")}</select>
          <button class="button outline" type="submit">Filtrar</button></form>
        ${products.length ? `<div class="admin-product-list">${products.map(adminProduct).join("")}</div>` : '<div class="empty-state compact-empty">No hay productos para mostrar.</div>'}
      </section>
      ${renderProductEditor(params.get("edit"))}
      <section class="admin-section"><h2>Aumento masivo de precios</h2><p class="section-copy">Usá un porcentaje positivo para aumentar o negativo para reducir.</p>
        <form id="bulk-form" class="bulk-form"><label>Porcentaje (%)<input name="percent" type="number" step="0.1" value="${bulkPreview ? escapeHtml(bulkPreview.percent) : "5"}" required></label>
        <label>Aplicar a<select name="category_id"><option value="all">Todos los rubros</option>${data.categories.map((category) => `<option value="${escapeHtml(category.id)}" ${bulkPreview?.categoryId === category.id ? "selected" : ""}>${escapeHtml(category.name)}</option>`).join("")}</select></label>
        <button class="button tomato" type="submit">Ver vista previa</button></form>
        ${bulkPreview ? `<div class="preview-box"><h3>Vista previa · ${bulkProducts().length} productos</h3><div class="preview-list">${bulkProducts().map((product) => `<div><span>${escapeHtml(product.name)}</span><strong>${formatMoney(product.price)} → ${formatMoney(product.newPrice)}</strong></div>`).join("")}</div>
        <div class="form-actions"><button class="button primary" type="button" data-action="apply-bulk">Confirmar y aplicar</button><button class="button outline" type="button" data-action="cancel-bulk">Cancelar</button></div></div>` : ""}
      </section>
      <section class="admin-section"><h2>Rubros</h2><p class="section-copy">No se puede eliminar un rubro que tenga productos asignados.</p>
        <form id="new-category-form" class="new-category-form"><label class="sr-only" for="new-category">Nombre del rubro nuevo</label><input id="new-category" name="name" placeholder="Nuevo rubro…" required><button class="button primary" type="submit">＋ Crear rubro</button></form>
        <div class="category-list">${[...data.categories].sort((a, b) => a.sort_order - b.sort_order).map((category, index, list) => `<div class="category-row">
          <form class="category-rename" data-category-rename="${escapeHtml(category.id)}"><label class="sr-only">Nombre del rubro</label><input name="name" value="${escapeHtml(category.name)}" required><button class="button small outline" type="submit">Renombrar</button></form>
          <button class="icon-button" type="button" data-action="move-category" data-id="${escapeHtml(category.id)}" data-direction="-1" aria-label="Subir rubro" ${index === 0 ? "disabled" : ""}>↑</button>
          <button class="icon-button" type="button" data-action="move-category" data-id="${escapeHtml(category.id)}" data-direction="1" aria-label="Bajar rubro" ${index === list.length - 1 ? "disabled" : ""}>↓</button>
          <button class="icon-button danger" type="button" data-action="delete-category" data-id="${escapeHtml(category.id)}" aria-label="Eliminar rubro">×</button>
          </div>`).join("")}</div>
      </section>
      <section class="admin-section"><h2>Ajustes del local</h2><form id="settings-form" class="admin-form-grid">
        <label>Nombre del local<input name="store_name" required value="${escapeHtml(data.settings.store_name)}"></label>
        <label>WhatsApp (solo dígitos)<input name="whatsapp_number" inputmode="numeric" pattern="[0-9]+" required value="${escapeHtml(data.settings.whatsapp_number)}"></label>
        <label class="span-two">Horario<input name="opening_hours" value="${escapeHtml(data.settings.opening_hours)}"></label>
        <label class="span-two">Aviso en catálogo<textarea name="notice" rows="3">${escapeHtml(data.settings.notice)}</textarea></label>
        <div class="span-two"><button class="button primary" type="submit">Guardar ajustes</button><p class="warning-box">Reemplazá el número de ejemplo (5490000000000) por el real con código de país, sin + ni espacios.</p></div>
      </form></section>
      <section class="admin-section danger-section"><h2>Datos de demostración</h2><p class="section-copy">Restaurar reemplaza los productos, rubros y ajustes guardados en este navegador.</p>
        <form id="restore-form" class="restore-form"><label class="check-label"><input name="confirmed" type="checkbox" required> Confirmo que quiero reemplazar los cambios guardados</label>
        <button class="button danger-button" type="submit">↻ Restaurar datos de ejemplo</button></form>
      </section>
      <p class="security-note">El acceso de esta demo es simulado y solo oculta la interfaz en el navegador. No protege datos reales.</p>
    </main>`;
    bindAdminForms();
  }

  function bindAdminForms() {
    document.getElementById("admin-filter-form")?.addEventListener("submit", (event) => {
      event.preventDefault();
      const values = new FormData(event.currentTarget);
      go("admin", { q: values.get("q").trim(), category: values.get("category") === "all" ? "" : values.get("category") });
    });
    document.querySelectorAll("[data-inline-product]").forEach((form) => {
      form.addEventListener("change", () => saveInlineProduct(form));
      form.addEventListener("submit", (event) => {
        event.preventDefault();
        saveInlineProduct(form);
      });
    });
    document.getElementById("product-editor-form")?.addEventListener("submit", (event) => {
      event.preventDefault();
      const values = new FormData(event.currentTarget);
      const unit = String(values.get("unit"));
      const product = {
        id: String(values.get("id")) || `producto-${crypto.randomUUID?.() ?? Date.now()}`,
        category_id: String(values.get("category_id")) || null,
        name: String(values.get("name")).trim(),
        description: String(values.get("description")).trim(),
        price: Number(values.get("price")),
        unit,
        step: Number(values.get("step")),
        stock: Number(values.get("stock")),
        is_active: values.get("is_active") === "on",
      };
      if (!product.name || product.price <= 0 || product.step <= 0 || product.stock < 0) {
        flash = { message: "Revisá los datos del producto.", kind: "error" };
        render();
        return;
      }
      const index = data.products.findIndex((entry) => entry.id === product.id);
      if (index >= 0) data.products[index] = product;
      else data.products.push(product);
      persistData();
      showNotice("Producto guardado.");
      go("admin", {}, true);
    });
    document.getElementById("bulk-form")?.addEventListener("submit", (event) => {
      event.preventDefault();
      const values = new FormData(event.currentTarget);
      const percent = Number(values.get("percent"));
      if (!Number.isFinite(percent) || percent <= -100) {
        flash = { message: "Ingresá un porcentaje mayor a -100%.", kind: "error" };
        render();
        return;
      }
      bulkPreview = { percent, categoryId: String(values.get("category_id")) };
      render();
    });
    document.getElementById("new-category-form")?.addEventListener("submit", (event) => {
      event.preventDefault();
      const name = String(new FormData(event.currentTarget).get("name")).trim();
      const slug = slugify(name);
      const id = data.categories.some((category) => category.id === slug) ? `${slug}-${Date.now()}` : slug;
      data.categories.push({ id, name, slug: id, sort_order: Math.max(-1, ...data.categories.map((category) => category.sort_order)) + 1 });
      persistData();
      showNotice("Rubro creado.");
      render();
    });
    document.querySelectorAll("[data-category-rename]").forEach((form) => {
      form.addEventListener("submit", (event) => {
        event.preventDefault();
        const category = data.categories.find((entry) => entry.id === form.dataset.categoryRename);
        const name = String(new FormData(form).get("name")).trim();
        if (!category || !name) return;
        category.name = name;
        category.slug = slugify(name);
        persistData();
        showNotice("Rubro actualizado.");
        render();
      });
    });
    document.getElementById("settings-form")?.addEventListener("submit", (event) => {
      event.preventDefault();
      const values = new FormData(event.currentTarget);
      const whatsapp = String(values.get("whatsapp_number")).trim();
      if (!/^\d+$/.test(whatsapp)) {
        flash = { message: "El número de WhatsApp debe contener solo dígitos.", kind: "error" };
        render();
        return;
      }
      data.settings = {
        store_name: String(values.get("store_name")).trim(),
        whatsapp_number: whatsapp,
        opening_hours: String(values.get("opening_hours")).trim(),
        notice: String(values.get("notice")).trim(),
      };
      persistData();
      showNotice("Ajustes guardados.");
      render();
    });
    document.getElementById("restore-form")?.addEventListener("submit", (event) => {
      event.preventDefault();
      if (!new FormData(event.currentTarget).has("confirmed")) return;
      data = clone(seedData);
      cart = [];
      bulkPreview = null;
      persistData();
      persistCart();
      showNotice("Se restauraron los datos de ejemplo.");
      render();
    });
  }

  function saveInlineProduct(form) {
    const product = findProduct(form.dataset.inlineProduct);
    if (!product) return;
    const values = new FormData(form);
    const price = Number(values.get("price"));
    const stock = Number(values.get("stock"));
    if (!Number.isFinite(price) || price <= 0 || !Number.isFinite(stock) || stock < 0) {
      flash = { message: "Ingresá un precio mayor a cero y un stock válido.", kind: "error" };
      render();
      return;
    }
    product.price = price;
    product.stock = stock;
    product.is_active = values.has("is_active");
    persistData();
    showNotice(`Cambios guardados para ${product.name}.`);
    render();
  }

  function exportCsv() {
    const rows = [
      ["Producto", "Rubro", "Precio ARS", "Unidad", "Stock", "Activo"],
      ...data.products.map((product) => [
        product.name,
        categoryName(product.category_id),
        String(product.price),
        product.unit === "kg" ? "kg" : "unidad",
        String(product.stock),
        product.is_active ? "Sí" : "No",
      ]),
    ];
    const csv = `\uFEFF${rows.map((row) => row.map((field) => `"${String(field).replace(/"/g, '""')}"`).join(";")).join("\r\n")}`;
    const url = URL.createObjectURL(new Blob([csv], { type: "text/csv;charset=utf-8" }));
    const link = document.createElement("a");
    link.href = url;
    link.download = "lista-de-precios.csv";
    link.click();
    URL.revokeObjectURL(url);
  }

  function handleAction(button) {
    const action = button.dataset.action;
    const id = button.dataset.id;
    if (action === "add") {
      const product = findProduct(id);
      if (!product || !product.is_active || Number(product.stock) <= 0) return;
      const existing = cart.find((item) => item.productId === id);
      if (existing) existing.quantity = Math.round((Number(existing.quantity) + Number(product.step)) * 100) / 100;
      else cart.push({ productId: id, name: product.name, price: product.price, unit: product.unit, step: product.step, quantity: product.step });
      persistCart();
      render();
    } else if (action === "decrease") {
      const product = findProduct(id);
      const item = cart.find((entry) => entry.productId === id);
      if (!item || !product) return;
      item.quantity = Math.round((Number(item.quantity) - Number(product.step)) * 100) / 100;
      cart = cart.filter((entry) => entry.quantity > 0);
      persistCart();
      render();
    } else if (action === "remove") {
      cart = cart.filter((item) => item.productId !== id);
      persistCart();
      render();
    } else if (action === "clear-cart") {
      cart = [];
      persistCart();
      render();
    } else if (action === "logout") {
      try {
        sessionStorage.removeItem(ADMIN_KEY);
      } catch (error) {
        console.error("No se pudo cerrar la sesión de demo.", error);
      }
      bulkPreview = null;
      go("catalog");
    } else if (action === "edit-product") {
      go("admin", { edit: id });
    } else if (action === "close-editor") {
      go("admin");
    } else if (action === "apply-bulk") {
      bulkProducts().forEach((preview) => {
        const product = findProduct(preview.id);
        if (product) product.price = preview.newPrice;
      });
      persistData();
      bulkPreview = null;
      showNotice("Aumento de precios aplicado.");
      render();
    } else if (action === "cancel-bulk") {
      bulkPreview = null;
      render();
    } else if (action === "move-category") {
      const ordered = [...data.categories].sort((a, b) => a.sort_order - b.sort_order);
      const index = ordered.findIndex((category) => category.id === id);
      const other = index + Number(button.dataset.direction);
      if (index >= 0 && ordered[other]) {
        [ordered[index].sort_order, ordered[other].sort_order] = [ordered[other].sort_order, ordered[index].sort_order];
        persistData();
        render();
      }
    } else if (action === "delete-category") {
      if (data.products.some((product) => product.category_id === id)) {
        flash = { message: "No se puede eliminar un rubro que tiene productos. Reasignalos primero.", kind: "error" };
        render();
        return;
      }
      data.categories = data.categories.filter((category) => category.id !== id);
      persistData();
      showNotice("Rubro eliminado.");
      render();
    } else if (action === "export-csv") {
      exportCsv();
    }
  }

  function render() {
    const currentPage = route();
    if (currentPage === "cart") renderCart();
    else if (currentPage === "login") renderLogin();
    else if (currentPage === "admin") renderAdmin();
    else renderCatalog();
  }

  document.addEventListener("click", (event) => {
    const button = event.target.closest("[data-action]");
    if (button) handleAction(button);
    const nav = event.target.closest("[data-nav]");
    if (nav) go(nav.dataset.nav);
  });
  window.addEventListener("popstate", render);

  // This demo is static: its simulated admin session and data live only in this browser.
  render();
})();
