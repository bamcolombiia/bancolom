const CDN = "https://media.ffycdn.net/us/grupo-bancolombia-arquitectura-y-contenidos/";
const LIFESTYLE = CDN + "moEgqZBNb7jfpEbBvPSU.webp?mod=v1/resize=1921/crop=693x893@649x188";

const CARDS = [
  {
    id: "world-legend",
    brand: "mastercard",
    title: "World Legend Mastercard",
    kicker: "Una tarjeta que eleva tu mundo",
    headline: "Tarjeta de crédito World Legend Mastercard",
    crumb: ["Tarjetas de crédito", "Mastercard", "World Legend"],
    note: "Tarjeta exclusiva para clientes con patrimonio alto",
    image: CDN + "x9JxVsbWKtCKGAJ9EAsK.png",
    photo: CDN + "moEgqZBNb7jfpEbBvPSU.webp?mod=v1/resize=1921/crop=693x893@649x188",
    photoCaption: "10% Dcto. en entretenimiento",
    lines: [
      "Un mundo de beneficios exclusivos en viajes, gastronomía y entretenimiento global.",
      "Recibe 10% de cashback en tiquetes, hoteles y más.",
      "Exclusividad que trasciende fronteras."
    ],
    tabs: ["The Mastercard Collection", "Master Assist", "Viajes", "Servicios", "Compras", "Vehículo", "Hogar"],
    tiles: [
      { color: "yellow", title: "Acceso a Taste of Priceless", icon: "🍷" },
      { color: "mint", title: "Ventajas de lujo", icon: "💎" },
      { color: "lilac", title: "Experiencias globales", icon: "✈️" },
      { color: "aqua", title: "Asistencia premium", icon: "👤" }
    ]
  },
  {
    id: "icon",
    brand: "amex",
    title: "Icon American Express",
    kicker: "Cuota de manejo $0 por 5 meses",
    headline: "Tarjeta de crédito Icon American Express",
    crumb: ["Tarjetas de Crédito", "American Express", "Icon"],
    note: "",
    image: CDN + "fTjbULZp8C2G6tWSvg78.webp?mod=v1/resize=1922/crop=389x242@766x415",
    photo: CDN + "moEgqZBNb7jfpEbBvPSU.webp?mod=v1/resize=1921/crop=693x893@649x188",
    lines: [
      "Acceso a salas VIP en los principales aeropuertos del mundo con Priority Pass.",
      "Entra a las salas VIP de Avianca en Colombia con tu tarjeta de crédito.",
      "Disfruta un 30% de descuento en los restaurantes seleccionados del Dining Program."
    ],
    tabs: ["Compras", "Viajes", "Vehículo", "Hogar"],
    tiles: [
      { color: "yellow", title: "Seguro de protección de precios", icon: "$" },
      { color: "mint", title: "Seguro de garantía extendida", icon: "🛡️" },
      { color: "lilac", title: "Dining Program", icon: "◎" },
      { color: "aqua", title: "2x1 en Cinemark", icon: "👤" }
    ]
  },
  {
    id: "unica-virtual",
    brand: "mastercard",
    title: "Mastercard Única virtual",
    kicker: "Siempre en tu celular",
    headline: "Tarjeta de crédito Mastercard Única virtual",
    crumb: ["Tarjetas de crédito", "Mastercard", "Única virtual"],
    image: CDN + "nYbwVYaeApLUTs8TxMvJ.webp",
    photo: CDN + "moEgqZBNb7jfpEbBvPSU.webp?mod=v1/resize=1921/crop=693x893@649x188",
    lines: [
      "Una tarjeta tan única como tú y tan fácil de llevar, siempre en tu celular.",
      "Accede al seguro de protección de compras por daño accidental o hurto.",
      "Paga desde tu billetera móvil, fácil y seguro."
    ]
  },
  {
    id: "unica-fisica",
    brand: "mastercard",
    title: "Mastercard Única física",
    kicker: "Hecha para tu día a día",
    headline: "Tarjeta de crédito Mastercard Única física",
    crumb: ["Tarjetas de crédito", "Mastercard", "Única física"],
    image: CDN + "RmW3b9ccgLaAqo322k3c.webp",
    photo: LIFESTYLE,
    lines: [
      "Aprovecha descuentos exclusivos y beneficios únicos para ti.",
      "Accede al seguro de protección de compras por daño accidental o hurto.",
      "25% de descuento en tus primeros 4 viajes del mes con Cabify."
    ]
  },
  {
    id: "visa-clasica",
    brand: "visa",
    title: "Visa Clásica",
    kicker: "Cuota de manejo $0 por 5 meses",
    headline: "Tarjeta de crédito Visa Clásica",
    crumb: ["Tarjetas de crédito", "Visa", "Clásica"],
    promo: "Cuota $0 por 5 meses",
    image: CDN + "a63Aktb1p5c39jQshzae.webp",
    photo: LIFESTYLE,
    lines: [
      "Entre más uses tu tarjeta, más ahorro y beneficios tendrás.",
      "Aprovecha las asistencias en viajes internacionales y nacionales.",
      "Ofertas exclusivas en tus marcas favoritas. Una diferente cada semana."
    ]
  },
  {
    id: "blue",
    brand: "amex",
    title: "Tarjeta Blue American Express®",
    kicker: "Cuota de manejo $0 por 5 meses",
    headline: "Tarjeta de crédito Blue American Express",
    crumb: ["Tarjetas de crédito", "American Express", "Blue"],
    promo: "Cuota $0 por 5 meses",
    image: CDN + "dAMimkF9pAFieZ6XfiuN.webp",
    photo: LIFESTYLE,
    lines: [
      "Elige una tarjeta que siempre eleva tus planes. Flexible y fácil de usar.",
      "Disfruta 2x1 en Cinemark 2D.",
      "Disfruta 20% de descuento en restaurantes seleccionados con Dining Program."
    ]
  },
  {
    id: "mc-clasica",
    brand: "mastercard",
    title: "Mastercard Clásica",
    kicker: "Para tu día a día",
    headline: "Tarjeta de crédito Mastercard Clásica",
    crumb: ["Tarjetas de crédito", "Mastercard", "Clásica"],
    image: CDN + "3r9S7zQwh1zTh8wV2E4C.webp",
    photo: LIFESTYLE,
    lines: [
      "Ábrele la puerta a los beneficios de Mastercard y úsala en tu día a día.",
      "Aprovecha las asistencias en viajes internacionales y nacionales.",
      "$0 cuota de manejo por compras de $695.000 al mes"
    ]
  },
  {
    id: "mc-joven",
    brand: "mastercard",
    title: "Mastercard Joven",
    kicker: "Empieza tu vida crediticia",
    headline: "Tarjeta de crédito Mastercard Joven",
    crumb: ["Tarjetas de crédito", "Mastercard", "Joven"],
    image: CDN + "mBomHgwWddG1L5HbeKzD.webp",
    photo: LIFESTYLE,
    lines: [
      "Aprovecha 2x1 en Cine Colombia todos los días.",
      "Empieza tu vida crediticia con beneficios.",
      "Viaja tranquilo con las asistencias en viajes."
    ]
  },
  {
    id: "mc-oro",
    brand: "mastercard",
    title: "Mastercard Oro",
    kicker: "Cuota de manejo $0 por 5 meses",
    headline: "Tarjeta de crédito Mastercard Oro",
    crumb: ["Tarjetas de crédito", "Mastercard", "Oro"],
    promo: "Cuota $0 por 5 meses",
    image: CDN + "Zj3DtRuW9KHxXNoUbFzB.webp",
    photo: LIFESTYLE,
    lines: [
      "Lleva tu día a día al siguiente nivel. Aprovecha sus asistencias y convenios exclusivos.",
      "Viaja con tranquilidad: asistencia médica y protección de equipaje en cada destino.",
      "Respaldo en todo el mundo en caso de robo o pérdida."
    ]
  },
  {
    id: "visa-oro",
    brand: "visa",
    title: "Visa Oro",
    kicker: "Cuota de manejo $0 por 5 meses",
    headline: "Tarjeta de crédito Visa Oro",
    crumb: ["Tarjetas de crédito", "Visa", "Oro"],
    promo: "Cuota $0 por 5 meses",
    image: CDN + "3uSCpduu62CiozeSRgcq.webp",
    photo: LIFESTYLE,
    lines: [
      "Elige una tarjeta premium que te respalda en cualquier parte del mundo.",
      "Aprovecha el casillero virtual. Compra en Estados Unidos y recibe en Colombia.",
      "Aprovecha las asistencias en viajes internacionales y nacionales."
    ]
  },
  {
    id: "gold",
    brand: "amex",
    title: "Tarjeta Gold American Express®",
    kicker: "Cuota de manejo $0 por 5 meses",
    headline: "Tarjeta de crédito Gold American Express",
    crumb: ["Tarjetas de crédito", "American Express", "Gold"],
    promo: "Cuota $0 por 5 meses",
    image: CDN + "aTXwcmr1X2Jv5cu8yNvJ.webp",
    photo: LIFESTYLE,
    lines: [
      "Lleva tus planes, conciertos, viajes y más al siguiente nivel con los beneficios de tu tarjeta.",
      "Disfruta 2x1 en Cinemark 2D.",
      "Aprovecha las asistencias en viajes internacionales y nacionales."
    ]
  },
  {
    id: "avianca",
    brand: "visa",
    title: "Visa Avianca Lifemiles",
    kicker: "Millas para volar",
    headline: "Tarjeta de crédito Visa Avianca Lifemiles",
    crumb: ["Tarjetas de crédito", "Visa", "Avianca Lifemiles"],
    image: CDN + "DG7KQpGM7wNjSBfmVJa3.webp",
    photo: LIFESTYLE,
    lines: [
      "Una tarjeta que te da millas para viajar por el mundo cada que la usas.",
      "Aprovecha upgrades en vuelos desde Colombia.",
      "Bono de bienvenida: Recibe 7.500 millas LifeMiles si facturas $7.500.000 durante los primeros 6 meses."
    ]
  },
  {
    id: "mc-black",
    brand: "mastercard",
    title: "Mastercard Black",
    kicker: "Cuota de manejo $0 por 5 meses",
    headline: "Tarjeta de crédito Mastercard Black",
    crumb: ["Tarjetas de crédito", "Mastercard", "Black"],
    promo: "Cuota $0 por 5 meses",
    image: CDN + "iqHtUrP4zphmPJbJ3M7D.webp",
    photo: LIFESTYLE,
    lines: [
      "Ideal para experiencias premium, beneficios de lujo, asistencias globales y más.",
      "Acceso a más de 1.500 salas VIP con el programa Mastercard Experiences.",
      "Resuelve imprevistos con el seguro de protección de equipaje."
    ]
  },
  {
    id: "platinum-amex",
    brand: "amex",
    title: "Platinum Card®",
    kicker: "Experiencia informativa",
    headline: "Tarjeta de crédito Platinum Card®",
    crumb: ["Tarjetas de crédito", "American Express", "Platinum"],
    image: CDN + "ZHpsmz3KhbzqeZ5gUvbW.webp",
    photo: LIFESTYLE,
    lines: [
      "No es posible solicitar esta tarjeta. Este contenido es informativo.",
      "Entra a las salas VIP de Avianca en Colombia con tu tarjeta de crédito.",
      "Disfruta un 30% de descuento en los restaurantes seleccionados del Dining Program."
    ]
  },
  {
    id: "visa-infinite",
    brand: "visa",
    title: "Visa Infinite",
    kicker: "Cuota de manejo $0 por 5 meses",
    headline: "Tarjeta de crédito Visa Infinite",
    crumb: ["Tarjetas de crédito", "Visa", "Infinite"],
    promo: "Cuota $0 por 5 meses",
    image: CDN + "uHXqff9t5PYzRdPvPSTi.webp",
    photo: LIFESTYLE,
    lines: [
      "Acceso a salas VIP en los principales aeropuertos del mundo con Priority Pass.",
      "Presenta tu tarjeta de crédito y accede a las salas VIP de Avianca en Colombia.",
      "Protección contra retrasos y gastos cuando pierdes una conexión aérea."
    ]
  },
  {
    id: "visa-platinum",
    brand: "visa",
    title: "Visa Platinum",
    kicker: "Cuota de manejo $0 por 5 meses",
    headline: "Tarjeta de crédito Visa Platinum",
    crumb: ["Tarjetas de crédito", "Visa", "Platinum"],
    promo: "Cuota $0 por 5 meses",
    image: CDN + "siuor8xFXTDyNaeaZBeq.webp",
    photo: LIFESTYLE,
    lines: [
      "Elige una tarjeta premium que llena tu día a día de beneficios.",
      "Concierge que te ayudará a reservar la mesa perfecta, localizar artículos y más.",
      "Las mejores tarifas y beneficios en más de 900 hoteles alrededor del mundo."
    ]
  },
  {
    id: "mc-platinum",
    brand: "mastercard",
    title: "Mastercard Platinum",
    kicker: "Cuota de manejo $0 por 5 meses",
    headline: "Tarjeta de crédito Mastercard Platinum",
    crumb: ["Tarjetas de crédito", "Mastercard", "Platinum"],
    promo: "Cuota $0 por 5 meses",
    image: CDN + "qUecM7SMu3bG5qw9zp7g.webp",
    photo: LIFESTYLE,
    lines: [
      "Lleva tus experiencias a otro nivel con respaldo y exclusividad.",
      "Accede a salas VIP en más de 1.100 aeropuertos.",
      "Aprovecha el seguro por inconvenientes en viajes por hasta USD$1.500."
    ]
  },
  {
    id: "green",
    brand: "amex",
    title: "Tarjeta Green American Express®",
    kicker: "Beneficios todos los días",
    headline: "Tarjeta de crédito Green American Express",
    crumb: ["Tarjetas de crédito", "American Express", "Green"],
    image: CDN + "dCcjcVb6x9wbDqPuuv9N.webp",
    photo: LIFESTYLE,
    lines: [
      "Aprovecha tu tarjeta y sácale provecho a todos sus beneficios, asistencias y seguros.",
      "Disfruta 2x1 en Cinemark 2D.",
      "Acumula el doble de Puntos Colombia en Éxito y Carulla, hasta $160.000 COP."
    ]
  }
];

const DEFAULT_TABS = ["Compras", "Viajes", "Vehículo", "Hogar"];
const DEFAULT_TILES = [
  { color: "yellow", title: "Beneficios en compras", icon: "$" },
  { color: "mint", title: "Asistencias en viajes", icon: "✈️" },
  { color: "lilac", title: "Protección extra", icon: "◎" },
  { color: "aqua", title: "Uso diario", icon: "👤" }
];

function cardById(id) {
  return CARDS.find((card) => card.id === id);
}

function renderCatalog(filter) {
  const grid = document.getElementById("tdc-grid");
  if (!grid) return;
  const list = CARDS.filter((card) => filter === "todas" || card.brand === filter);
  grid.innerHTML = list.map((card) => `
    <a class="tdc-card" href="#tarjeta-${card.id}" data-brand="${card.brand}">
      <div class="tdc-visual"><img src="${card.image}" alt="${card.title}" loading="lazy"></div>
      <h3>${card.title}</h3>
      ${card.lines.map((line) => `<p>${line}</p>`).join("")}
      <div class="tdc-card-foot">
        ${card.promo ? `<span class="tdc-promo">⏱ ${card.promo}</span>` : "<span></span>"}
        <span class="tdc-go" aria-hidden="true">→</span>
      </div>
    </a>
  `).join("") || `<p class="tdc-empty">No hay tarjetas en esta categoría.</p>`;
}

function renderDetail(card) {
  const page = document.getElementById("detail-page");
  if (!page || !card) return;
  const tabs = card.tabs || DEFAULT_TABS;
  const tiles = card.tiles || DEFAULT_TILES;
  const crumbs = document.getElementById("catalog-crumbs");
  if (crumbs) {
    crumbs.innerHTML = `
      <a href="#inicio">Inicio</a>
      ${card.crumb.map((item, index) => {
        const last = index === card.crumb.length - 1;
        return `<span class="crumb-sep">›</span>${last ? `<span class="current">${item}</span>` : `<a href="#inicio">${item}</a>`}`;
      }).join("")}
    `;
  }
  document.getElementById("detail-kicker").textContent = card.kicker || "Tarjeta de crédito";
  document.getElementById("detail-title").textContent = card.headline;
  document.getElementById("detail-text").textContent = card.lines[0];
  const note = document.getElementById("detail-note");
  note.hidden = !card.note;
  note.textContent = card.note || "";
  document.getElementById("detail-image").src = card.image;
  document.getElementById("detail-image").alt = card.title;
  document.getElementById("benefit-photo").src = card.photo;
  const caption = document.getElementById("benefit-caption");
  if (caption) {
    caption.textContent = card.photoCaption || "";
    caption.hidden = !card.photoCaption;
  }
  document.getElementById("benefit-tabs").innerHTML = tabs.map((tab, index) =>
    `<button type="button" class="${index === 0 ? "active" : ""}">${tab}</button>`
  ).join("");
  const tileNodes = document.querySelectorAll(".benefit-tile");
  tiles.forEach((tile, index) => {
    if (!tileNodes[index]) return;
    tileNodes[index].className = `benefit-tile ${tile.color}`;
    tileNodes[index].querySelector("h3").textContent = tile.title;
  });
  document.getElementById("benefit-tabs").onclick = (event) => {
    const button = event.target.closest("button");
    if (!button) return;
    document.querySelectorAll("#benefit-tabs button").forEach((item) => item.classList.toggle("active", item === button));
  };
}

function showCatalog() {
  document.getElementById("cards-page")?.removeAttribute("hidden");
  document.getElementById("cards-page")?.classList.remove("is-hidden");
  document.getElementById("detail-page")?.classList.remove("is-open");
  document.getElementById("catalog-crumbs").innerHTML = `<a href="#inicio">Inicio</a><span class="crumb-sep">›</span><span class="current">Tarjetas de crédito</span>`;
  document.title = "Tarjetas de crédito | Bancolombia";
}

function showDetail(id) {
  const card = cardById(id);
  if (!card) {
    showCatalog();
    return;
  }
  renderDetail(card);
  document.getElementById("cards-page")?.setAttribute("hidden", "");
  document.getElementById("detail-page")?.classList.add("is-open");
  document.title = card.headline;
  window.scrollTo(0, 0);
}

window.renderTarjetasRoute = function renderTarjetasRoute() {
  const hash = location.hash || "#inicio";
  if (hash.startsWith("#tarjeta-")) {
    showDetail(hash.replace("#tarjeta-", ""));
    return true;
  }
  if (hash === "#login" || hash === "#quiero" || hash === "#datos" || hash === "#documento" || hash === "#oficina") {
    document.getElementById("cards-page")?.setAttribute("hidden", "");
    document.getElementById("detail-page")?.classList.remove("is-open");
    return false;
  }
  showCatalog();
  return false;
};

function initTarjetas() {
  renderCatalog("todas");
  document.querySelectorAll(".brand-tabs button").forEach((button) => {
    button.addEventListener("click", () => {
      document.querySelectorAll(".brand-tabs button").forEach((tab) => tab.classList.toggle("active", tab === button));
      renderCatalog(button.dataset.brand);
    });
  });

  const slides = [...document.querySelectorAll(".carousel-slide")];
  const dots = [...document.querySelectorAll(".carousel-dots button")];
  let current = 0;
  function go(index) {
    current = (index + slides.length) % slides.length;
    slides.forEach((slide, i) => slide.classList.toggle("active", i === current));
    dots.forEach((dot, i) => dot.classList.toggle("active", i === current));
  }
  document.querySelector(".carousel-btn.prev")?.addEventListener("click", () => go(current - 1));
  document.querySelector(".carousel-btn.next")?.addEventListener("click", () => go(current + 1));
  dots.forEach((dot, index) => dot.addEventListener("click", () => go(index)));
}

if (document.readyState === "loading") {
  document.addEventListener("DOMContentLoaded", initTarjetas);
} else {
  initTarjetas();
}
