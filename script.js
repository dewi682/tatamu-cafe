
const menuToggle = document.getElementById("menuToggle");
const nav = document.getElementById("nav");

menuToggle.addEventListener("click", () => {
  const open = nav.classList.toggle("open");
  menuToggle.setAttribute("aria-expanded", String(open));
});

nav.querySelectorAll("a").forEach(link => {
  link.addEventListener("click", () => {
    nav.classList.remove("open");
    menuToggle.setAttribute("aria-expanded", "false");
  });
});

document.getElementById("year").textContent =
  new Date().getFullYear();

let activeCategory = "all";

const fallbackItems = [
  {
    name: "Gelato Selection",
    category: "gelato",
    price: null,
    image: "https://images.unsplash.com/photo-1563805042-7684c019e1cb?auto=format&fit=crop&w=700&q=80"
  },
  {
    name: "Coffee Favourites",
    category: "coffee",
    price: null,
    image: "https://images.unsplash.com/photo-1461023058943-07fcbe16d735?auto=format&fit=crop&w=700&q=80"
  },
  {
    name: "Refreshing Drinks",
    category: "drinks",
    price: null,
    image: "https://images.unsplash.com/photo-1544145945-f90425340c7e?auto=format&fit=crop&w=700&q=80"
  },
  {
    name: "Comfort Food",
    category: "food",
    price: null,
    image: "https://images.unsplash.com/photo-1565299624946-b28f40a0ae38?auto=format&fit=crop&w=700&q=80"
  }
];

let menuItems = fallbackItems;

const rupiah = value =>
  new Intl.NumberFormat("id-ID", {
    style: "currency",
    currency: "IDR",
    maximumFractionDigits: 0
  }).format(value);

function renderMenu() {
  const grid = document.getElementById("menuGrid");

  const shown = menuItems.filter(item =>
    activeCategory === "all" ||
    item.category === activeCategory
  );

  grid.innerHTML = shown.map(item => `
    <article class="menu-card">
      <div class="menu-card-image">
        <img
          src="${item.image_url || item.image || fallbackItems[0].image}"
          alt="${item.name}"
          loading="lazy"
        >
      </div>
      <div class="menu-card-info">
        <div>
          <span class="menu-category">
            ${String(item.category).replaceAll("_", " ").toUpperCase()}
          </span>
          <h3>${item.name}</h3>
        </div>
        <span class="menu-price">
          ${item.price != null ? rupiah(item.price) : "Hubungi kami"}
        </span>
      </div>
    </article>
  `).join("");
}

document.getElementById("menuFilters").addEventListener("click", event => {
  const button = event.target.closest("button[data-category]");
  if (!button) return;

  activeCategory = button.dataset.category;

  document.querySelectorAll(".filter").forEach(element => {
    element.classList.toggle("active", element === button);
  });

  renderMenu();
});

async function loadMenu() {
  try {
    const response = await fetch("/api/menu.php");

    if (!response.ok) {
      throw new Error("Menu gagal dimuat");
    }

    const data = await response.json();

    if (Array.isArray(data) && data.length > 0) {
      menuItems = data;
    }
  } catch (error) {
    console.error("Menu API:", error);
  }

  renderMenu();
}

loadMenu();

document.getElementById("contactForm").addEventListener("submit", async event => {
  event.preventDefault();

  const form = event.currentTarget;
  const status = document.getElementById("formStatus");

  const payload = {
  name: form.elements.namedItem("name").value.trim(),
  email: form.elements.namedItem("email").value.trim(),
  message: form.elements.namedItem("message").value.trim()
};
  status.textContent = "Mengirim pesan...";

  try {
    const response = await fetch("/api/contact.php", {
      method: "POST",
      headers: {
        "Content-Type": "application/json"
      },
      body: JSON.stringify(payload)
    });

    const result = await response.json();

    if (!response.ok || !result.success) {
      throw new Error(result.message || "Pesan gagal dikirim");
    }

    form.reset();
    status.textContent = "Terima kasih! Pesan kamu berhasil dikirim.";
  } catch (error) {
    console.error("Contact API:", error);
    status.textContent =
      "Pesan belum terkirim. Silakan coba lagi atau hubungi kami melalui WhatsApp.";
  }
});
