import { API_URL } from "./variables.js";
import { showToast } from "./config.js";

export async function fetchProducts() {
  try {
    const response = await fetch(API_URL);
    const result = await response.json();
    return result.data;
  } catch (err) {
    console.error(err);
  }
}

var products = await fetchProducts();
console.log(products);
var productsContainer = document.getElementById("manageProducts");

products.forEach((product) => {
  productsContainer.innerHTML += `
      <div class="product-card product-card__content" id="manageProducts">

        <div class="product-card__name">${product.name}</div>
        <div class="product-card__image">${product.image}</div>
        <div class="product-card__price">${product.price}€</div>
        <button class="btn delete-btn" data-id="${product.id}">🗑️</button>
      </form>
    </div>
  `;
});

productsContainer.addEventListener("click", async (e) => {
  if (e.target.classList.contains("delete-btn")) {
    const id = e.target.dataset.id;

    const res = await fetch(`${API_URL}/${id}`, {
      method: "DELETE",
    });

    if (res.ok) {
      showToast("Producto eliminado correctamente", "success");
      setTimeout(() => location.reload(), 3000);
    } else {
      showToast("Error al eliminar", "error");
    }
  }
});
