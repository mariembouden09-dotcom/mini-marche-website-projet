/*
 * script.js — partie JavaScript (côté navigateur)
 * - mode sombre
 * - recherche instantanée dans les produits affichés
 * - panier enregistré dans le localStorage
 * - envoi du panier à commander.php
 * - onglets Inscription / Connexion de compte.php
 * (L'inscription et la connexion sont maintenant faites en PHP, plus en JavaScript.)
 */

// Le panier : tableau d'objets {id, name, price, quantity}
let cart = JSON.parse(localStorage.getItem("cart")) || [];

// Les anciens paniers (version HTML) n'avaient pas d'id : on les retire
cart = cart.filter((item) => item.id);

document.addEventListener("DOMContentLoaded", () => {
  const searchInput = document.getElementById("search");
  const modeToggle = document.getElementById("modeToggle");
  const cards = document.querySelectorAll(".product-card");
  const productsSections = document.querySelectorAll(".products");
  const clearCartBtn = document.getElementById("clear-cart");
  const formCommande = document.getElementById("form-commande");

  // ----- Mode sombre (mémorisé dans le localStorage) -----
  if (localStorage.getItem("theme") === "dark" && modeToggle) {
    document.body.classList.add("dark-mode");
    modeToggle.textContent = "☀️";
  }
  if (modeToggle) {
    modeToggle.addEventListener("click", () => {
      document.body.classList.toggle("dark-mode");
      const isDark = document.body.classList.contains("dark-mode");
      localStorage.setItem("theme", isDark ? "dark" : "light");
      modeToggle.textContent = isDark ? "☀️" : "🌙";
    });
  }

  // ----- Recherche : on cache les cartes dont le nom ne contient pas le texte -----
  if (searchInput) {
    searchInput.addEventListener("input", () => {
      const value = searchInput.value.trim().toLowerCase();

      productsSections.forEach((section) => {
        let sectionHasVisible = false;
        section.querySelectorAll(".product-card").forEach((card) => {
          const title = card.querySelector("h3")?.textContent.toLowerCase() || "";
          const match = value === "" || title.includes(value);
          card.style.display = match ? "block" : "none";
          if (match) sectionHasVisible = true;
        });
        section.style.display = sectionHasVisible || value === "" ? "" : "none";
      });
    });
  }

  // ----- Animation d'apparition des cartes -----
  const observer = new IntersectionObserver((entries) => {
    entries.forEach((entry) => {
      if (entry.isIntersecting) entry.target.classList.add("show");
    });
  }, { threshold: 0.15 });
  cards.forEach((card) => observer.observe(card));

  // ----- Bouton « Ajouter au panier » -----
  cards.forEach((card) => {
    const button = card.querySelector(".card-btn");
    if (!button || button.disabled) return;

    button.addEventListener("click", () => {
      const id = parseInt(card.dataset.id);
      const name = card.dataset.name;
      const price = parseFloat(card.dataset.price);
      const stock = parseInt(card.dataset.stock);
      const existing = cart.find((item) => item.id === id);
      const quantity = existing ? existing.quantity : 0;

      if (quantity + 1 > stock) {
        alert("Stock insuffisant : il reste " + stock + " « " + name + " ».");
        return;
      }

      if (existing) {
        existing.quantity += 1;
      } else {
        cart.push({ id, name, price, quantity: 1 });
      }
      saveCart();
      updateCart();

      // Petit retour visuel sur le bouton
      button.textContent = "✔ Ajouté";
      setTimeout(() => (button.textContent = "Ajouter au panier"), 800);
    });
  });

  // ----- Vider le panier -----
  if (clearCartBtn) {
    clearCartBtn.addEventListener("click", () => {
      cart = [];
      saveCart();
      updateCart();
    });
  }

  // ----- Passer la commande : on met le panier (JSON) dans le champ caché -----
  if (formCommande) {
    formCommande.addEventListener("submit", (event) => {
      if (cart.length === 0) {
        event.preventDefault();
        alert("Votre panier est vide.");
        return;
      }
      const data = cart.map((item) => ({ id: item.id, quantity: item.quantity }));
      document.getElementById("panier-json").value = JSON.stringify(data);
    });
  }

  updateCart();
});

function saveCart() {
  localStorage.setItem("cart", JSON.stringify(cart));
}

// Affiche le contenu du panier, le nombre d'articles et le total
function updateCart() {
  const cartItemsContainer = document.getElementById("cart-items");
  const cartCount = document.getElementById("cart-count");
  const cartTotal = document.getElementById("cart-total");
  const cartBadge = document.getElementById("cart-badge");

  let totalItems = 0;
  let totalPrice = 0;

  if (cartItemsContainer) cartItemsContainer.innerHTML = "";

  cart.forEach((item, index) => {
    totalItems += item.quantity;
    totalPrice += item.price * item.quantity;

    if (cartItemsContainer) {
      const cartItem = document.createElement("div");
      cartItem.classList.add("cart-item");

      const info = document.createElement("div");
      info.classList.add("cart-item-info");
      const title = document.createElement("h4");
      title.textContent = item.name;            // textContent : pas d'injection HTML
      const detail = document.createElement("p");
      detail.textContent = item.price + " DH x " + item.quantity;
      info.append(title, detail);

      const actions = document.createElement("div");
      actions.classList.add("cart-item-actions");
      actions.innerHTML = `
        <button class="qty-btn" onclick="changeQty(${index}, -1)">-</button>
        <span>${item.quantity}</span>
        <button class="qty-btn" onclick="changeQty(${index}, 1)">+</button>
        <button class="remove-btn" onclick="removeItem(${index})">Supprimer</button>`;

      cartItem.append(info, actions);
      cartItemsContainer.appendChild(cartItem);
    }
  });

  if (cartItemsContainer && cart.length === 0) {
    cartItemsContainer.innerHTML = '<p class="vide">Votre panier est vide.</p>';
  }
  if (cartCount) cartCount.textContent = totalItems;
  if (cartTotal) cartTotal.textContent = totalPrice.toFixed(2);
  if (cartBadge) cartBadge.textContent = totalItems;
}

function changeQty(index, change) {
  if (!cart[index]) return;
  cart[index].quantity += change;
  if (cart[index].quantity <= 0) cart.splice(index, 1);
  saveCart();
  updateCart();
}

function removeItem(index) {
  cart.splice(index, 1);
  saveCart();
  updateCart();
}

// Onglets Inscription / Connexion (compte.php)
function showTab(tabId, btn) {
  document.querySelectorAll(".tab-content").forEach((tab) => tab.classList.remove("active-tab"));
  document.querySelectorAll(".tab-btn").forEach((b) => b.classList.remove("active"));
  document.getElementById(tabId).classList.add("active-tab");
  btn.classList.add("active");
}
