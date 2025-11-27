const API_URL = "http://localhost:81/proyecto-clase/src/api/products.php";

async function fetchProducts() {
  try {
    const response = await fetch(API_URL);
    const result = await response.json();
    return result.data;
  } catch (err) {
    console.error(err);
  }
}

const products = fetchProducts();

const track = document.getElementById("carouselTrack");
const prevBtn = document.getElementById("prevBtn");
const nextBtn = document.getElementById("nextBtn");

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
                    <div class="product-image">${product.icon}</div>
                    <h3 class="product-title">${product.name}</h3>
                    <p class="product-price">$${product.price}</p>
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

// Navegar al siguiente grupo
function nextSlide() {
  if (currentIndex < products.length - itemsPerView) {
    currentIndex++;
    updateCarousel();
  }
}

// Navegar al grupo anterior
function prevSlide() {
  if (currentIndex > 0) {
    currentIndex--;
    updateCarousel();
  }
}

// Event listeners
nextBtn.addEventListener("click", nextSlide);
prevBtn.addEventListener("click", prevSlide);

// Ajustar en resize
window.addEventListener("resize", () => {
  itemsPerView = calculateItemsPerView();
  currentIndex = Math.min(currentIndex, products.length - itemsPerView);
  updateCarousel();
});

// Inicializar
renderProducts();
itemsPerView = calculateItemsPerView();
updateCarousel();
