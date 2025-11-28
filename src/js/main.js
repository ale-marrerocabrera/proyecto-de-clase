import { fetchProducts } from "./products.js";
import { showToast } from "./config.js";
import { API_URL } from "./variables.js";

window.onload = async () => {
  const productsContainer = document.getElementById("manageProducts");
  var products = await fetchProducts();

  products.forEach((product) => {
    if (productsContainer != null) {
      productsContainer.innerHTML += `
      <div class="product-card product-card__content" id="manageProducts">

        <div class="product-card__name">${product.name}</div>
        <div class="product-card__image">${product.image}</div>
        <div class="product-card__price">${product.price}€</div>
        <button class="btn delete-btn" data-id="${product.id}">🗑️</button>
      </form>
    </div>
  `;
    }
  });

  if (productsContainer != null) {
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
  }
};
