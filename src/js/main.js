import { fetchProducts } from "./products.js";
import { showToast } from "./config.js";
import { API_URL } from "./variables.js";
import { Producto, ProductoConDescuento } from "./model/producto.js";
import { renderWishList, getWishList } from "./wishList.js";

window.onload = async () => {
  const productsContainer = document.getElementById("manageProducts");
  const wishListContainer = document.getElementById("wishList");
  var products = await fetchProducts();

  products.forEach((product) => {
    if (productsContainer != null) {
      productsContainer.innerHTML += `
      <div class="product-card product-card__content" id="manageProducts">

        <div class="product-card__name">${product.name}</div>
        <div class="product-card__image">${product.image}</div>
        <div class="product-card__price">${product.price}€</div>
        <button class="btn delete-btn" data-id="${product.id}">🗑️</button>
        <button class="btn discount-btn" data-id="${product.id}">Dto</button>
      </form>
    </div>
  `;
    }
  });

  if (productsContainer != null) {
    productsContainer.addEventListener("click", async (e) => {
      if (e.target.classList.contains("delete-btn")) {
        let id = e.target.dataset.id;

        let res = await fetch(`${API_URL}/${id}`, {
          method: "DELETE",
        });

        if (res.ok) {
          showToast("Producto eliminado correctamente", "success");
          setTimeout(() => location.reload(), 3000);
        } else {
          showToast("Error al eliminar", "error");
        }
      }

      if (e.target.classList.contains("discount-btn")) {
        let id = e.target.dataset.id;
        let producto = products.find((p) => (p.id = id));
        let objProducto = new Producto(
          producto.name,
          producto.price,
          producto.image
        );
        let objProductoConDto = new ProductoConDescuento(objProducto, 10);

        let res = await fetch(`${API_URL}/${id}`, {
          headers: {
            "Content-Type": "application/json",
          },
          method: "PUT",
          body: JSON.stringify({ price: objProductoConDto.precioFinal() }),
        });

        if (res.ok) {
          showToast("Descuento aplicado correctamente", "success");
          setTimeout(() => location.reload(), 3000);
        } else {
          showToast("Error al actualizar el precio del producto", "error");
        }
      }
    });
  }

  // Lista de deseos

  if (wishListContainer != null) {
    wishListContainer.addEventListener("click", (e) => {
      if (e.target.classList.contains("delete-wish-btn")) {
        let id = e.target.dataset.id;
        let wishList = getWishList();

        wishList = wishList.filter((p) => p.id != id);
        localStorage.setItem("wishList", JSON.stringify(wishList));
        renderWishList();
      }
    });
  }
};
