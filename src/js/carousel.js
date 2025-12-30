import { fetchProducts } from "./products.js";
import { getWishList, renderWishList } from "./wishList.js";

var products = await fetchProducts();

const track = document.getElementById("carouselTrack");
const prevBtn = document.getElementById("prevBtn");
const nextBtn = document.getElementById("nextBtn");
const wishListContainer = document.getElementById("wishList");

let currentIndex = 0;
let itemsPerView = 3;

function calculateItemsPerView() {
  const width = window.innerWidth;
  if (width <= 480) return 1;
  if (width <= 768) return 2;
  return 3;
}

function renderProducts() {
  track.innerHTML = products
    .map(
      (product) => `
                <div class="product-card">
                    <div class="product-image product-card__image">${
                      product.image
                    }</div>
                    <h3 class="product-title">${product.nombre}</h3>
                    <p class="product-precio">$${product.precio.toFixed(2)}</p>
                    <button class="btn fav-btn" data-id="${
                      product.id
                    }">⭐</button>
                    <button 
                    onclick="addToCart(${product.id}, '${product.nombre}', ${
        product.precio
      })"
                    class="btn cart-btn" data-id="${product.id}">🛒</button>
                </div>
            `
    )
    .join("");
}

function updateCarousel() {
  const cardWidth = track.querySelector(".product-card").offsetWidth;
  const gap = 20;
  const offset = currentIndex * (cardWidth + gap);
  track.style.transform = `translateX(-${offset}px)`;

  prevBtn.disabled = currentIndex === 0;
  nextBtn.disabled = currentIndex >= products.length - itemsPerView;
}

function nextSlide() {
  if (currentIndex < products.length - itemsPerView) {
    currentIndex++;
    updateCarousel();
  }
}

function prevSlide() {
  if (currentIndex > 0) {
    currentIndex--;
    updateCarousel();
  }
}

nextBtn.addEventListener("click", nextSlide);
prevBtn.addEventListener("click", prevSlide);

window.addEventListener("resize", () => {
  itemsPerView = calculateItemsPerView();
  currentIndex = Math.min(currentIndex, products.length - itemsPerView);
  updateCarousel();
});

track.addEventListener("click", (e) => {
  if (e.target.classList.contains("fav-btn")) {
    let wishList = getWishList();

    let id = e.target.dataset.id;
    let product = products.find((p) => p.id == id);

    if (!wishList.find((p) => p.id == id)) {
      wishList.push(product);

      localStorage.setItem("wishList", JSON.stringify(wishList));

      renderWishList(wishListContainer);
    }
  }
});

renderProducts();
renderWishList(wishListContainer);
itemsPerView = calculateItemsPerView();
updateCarousel();
