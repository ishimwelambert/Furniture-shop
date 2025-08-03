
// js/cart.js

let cart = JSON.parse(localStorage.getItem("cart")) || [];

function addToCart(productId, name, price, image) {
  const itemIndex = cart.findIndex((item) => item.id === productId);
  if (itemIndex > -1) {
    cart[itemIndex].quantity++;
  } else {
    cart.push({ id: productId, name, price, image, quantity: 1 });
  }
  saveCart();
  updateCartUI();
}

function removeFromCart(productId) {
  cart = cart.filter((item) => item.id !== productId);
  saveCart();
  updateCartUI();
}

function updateCartUI() {
  const cartItemsContainer = document.getElementById("cart-items");
  const cartTotalContainer = document.getElementById("cart-total");
  if (!cartItemsContainer || !cartTotalContainer) return;

  cartItemsContainer.innerHTML = "";
  let total = 0;

  cart.forEach((item) => {
    const itemDiv = document.createElement("div");
    itemDiv.className = "cart-item";
    itemDiv.innerHTML = `
      <img src="${item.image}" alt="${item.name}" width="50" />
      <span>${item.name}</span>
      <span>${item.price} x ${item.quantity}</span>
      <button onclick="removeFromCart('${item.id}')">Remove</button>
    `;
    total += item.price * item.quantity;
    cartItemsContainer.appendChild(itemDiv);
  });

  cartTotalContainer.innerText = `Total: $${total.toFixed(2)}`;
}

function saveCart() {
  localStorage.setItem("cart", JSON.stringify(cart));
}

function loadCartOnPage() {
  document.addEventListener("DOMContentLoaded", () => {
    updateCartUI();
  });
}

loadCartOnPage();
