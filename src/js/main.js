import { fetchProducts } from "./products.js";
import { showToast, removeAccents } from "./config.js";
import { API_URL } from "./variables.js";
import { Producto, ProductoConDescuento } from "./model/producto.js";
import { renderWishList, getWishList } from "./wishList.js";
import { addToCart, removeFromCart, clearCart } from "./cart.js";

window.onload = async () => {
  window.addToCart = addToCart;
  window.removeFromCart = removeFromCart;
  window.clearCart = clearCart;
  const productsContainer = document.getElementById("manageProducts");
  const wishListContainer = document.getElementById("wishList");
  const productSearchDom = document.getElementById("searchProducts");
  const openBtn = document.getElementById("openCreateProduct");
  const modal = document.getElementById("createProductModal");
  const closeBtn = document.getElementById("closeCreateProduct");

  openBtn.addEventListener("click", () => {
    modal.classList.add("active");
  });

  closeBtn.addEventListener("click", () => {
    modal.classList.remove("active");
  });

  modal.addEventListener("click", (e) => {
    if (e.target === modal) {
      modal.classList.remove("active");
    }
  });

  var products = await fetchProducts();
  renderProducts(products);

  function renderProducts(products) {
    if (productsContainer != null) {
      productsContainer.innerHTML = "";
      products.forEach((product) => {
        productsContainer.innerHTML += `
      <div class="product-card product-card__content" id="manageProducts">

        <div class="product-card__name">${product.nombre}</div>
        <img class="product-card__image" src="http://localhost/proyecto-de-clase/src/public/products/img/${product.imagen}"></img>
        <div class="product-card__price">${product.precio}€</div>
        <button class="btn delete-btn" data-id="${product.id}">🗑️</button>
        <button class="btn discount-btn" data-id="${product.id}">-10% DTO</button>
      </form>
    </div>
  `;
      });
    }
  }

  if (productsContainer != null) {
    productsContainer.addEventListener("click", async (e) => {
      if (e.target.classList.contains("delete-btn")) {
        let id = e.target.dataset.id;

        if (!confirm("Estás seguro de eliminar el producto?")) {
          return;
        }

        await fetch(`${API_URL}/${id}`, {
          method: "DELETE",
        })
          .then((res) => {
            if (res.ok) {
              showToast("Producto eliminado correctamente", "success");
              setTimeout(
                async () => renderProducts(await fetchProducts()),
                1000
              );
            } else {
              return res.json().then((errorData) => {
                showToast(errorData.message || "Error al eliminar", "error");
              });
            }
          })
          .catch((error) => {
            console.error("Error al eliminar producto:", error);
            showToast("Error de conexión", "error");
          });
      }

      if (e.target.classList.contains("discount-btn")) {
        products = await fetchProducts();
        let id = e.target.dataset.id;
        let producto = products.find((p) => p.id == id);
        let objProducto = new Producto(
          producto.nombre,
          producto.precio,
          producto.imagen
        );
        let objProductoConDto = new ProductoConDescuento(objProducto, 10);
        console.log(objProducto);
        console.log(objProductoConDto);
        console.log(objProductoConDto.precioFinal());

        let res = await fetch(`${API_URL}/${id}`, {
          headers: {
            "Content-Type": "application/json",
          },
          method: "PUT",
          body: JSON.stringify({ precio: objProductoConDto.precioFinal() }),
        });

        if (res.ok) {
          showToast("Descuento aplicado correctamente", "success");
          setTimeout(async () => renderProducts(await fetchProducts()), 1000);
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

  // Buscador de productos
  if (productSearchDom != null) {
    productSearchDom.addEventListener("input", (e) => {
      let searchQuery = e.target.value.toLowerCase().trim();

      if (searchQuery === "") {
        renderProducts(products);
      } else {
        const filteredProducts = products.filter((p) => {
          const productName = removeAccents(p.name.toLowerCase());
          return productName.includes(searchQuery);
        });
        renderProducts(filteredProducts);
      }
    });
  }

  document
    .getElementById("createProductForm")
    .addEventListener("submit", async (e) => {
      e.preventDefault();

      const form = e.target;
      const formData = new FormData(form);

      try {
        const res = await fetch(`${API_URL}`, {
          method: "POST",
          body: formData,
        });

        const data = await res.json();

        if (data.success) {
          alert("Producto creado correctamente");
          form.reset();
        } else {
          alert("Error: " + data.message);
        }
      } catch (err) {
        console.error(err);
        alert("Error en la petición");
      }
    });
};
