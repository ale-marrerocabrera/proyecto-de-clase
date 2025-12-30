import { showToast } from "./config.js";

function getCart() {
  const cartCookie = getCookie("cart");
  if (cartCookie) {
    try {
      return JSON.parse(cartCookie);
    } catch (e) {
      return {};
    }
  }
  return {};
}

function saveCart(cart) {
  const expires = new Date();
  expires.setTime(expires.getTime() + 7 * 24 * 60 * 60 * 1000);
  document.cookie = `cart=${JSON.stringify(
    cart
  )};expires=${expires.toUTCString()};path=/`;
}

function getCookie(name) {
  const nameEQ = name + "=";
  const ca = document.cookie.split(";");
  for (let i = 0; i < ca.length; i++) {
    let c = ca[i];
    while (c.charAt(0) === " ") c = c.substring(1, c.length);
    if (c.indexOf(nameEQ) === 0) return c.substring(nameEQ.length, c.length);
  }
  return null;
}

export function addToCart(productId, productName, precio) {
  const cart = getCart();

  if (cart[productId]) {
    cart[productId]++;
  } else {
    cart[productId] = 1;
  }

  saveCart(cart);
  updateCartUI();
  showToast(`${productName} añadido al carrito`);
}

export function removeFromCart(productId) {
  const cart = getCart();

  if (cart[productId]) {
    delete cart[productId];
    saveCart(cart);
    location.reload();
  }
}

export function clearCart() {
  document.cookie = "cart={}; path=/; max-age=0";
  location.reload();
}

function getCartCount() {
  const cart = getCart();
  return Object.values(cart).reduce((sum, qty) => sum + qty, 0);
}

function updateCartUI() {
  const count = getCartCount();

  const cartCountElements = document.querySelectorAll(
    "#cart-count, #cart-total-count"
  );
  cartCountElements.forEach((el) => {
    el.textContent = count;
  });
}

document.addEventListener("DOMContentLoaded", function () {
  updateCartUI();
});
