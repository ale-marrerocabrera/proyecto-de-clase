export function renderWishList() {
  const wishListContainer = document.getElementById("wishList");
  const wishList = getWishList();
  if (wishList.length > 0) {
    wishListContainer.innerHTML = "";
    wishList.forEach((el) => {
      wishListContainer.innerHTML += `      
      <div class="product-card product-card__content" id="manageProducts">
        <div class="product-card__name">${el.nombre}</div>
        <img class="product-card__image" src="http://localhost/proyecto-de-clase/src/public/products/img/${el.imagen}"></img>
        <div class="product-card__price">${el.precio}€</div>
        <button class="btn delete-wish-btn" data-id="${el.id}">🗑️</button>
    </div>`;
    });
  } else {
    wishListContainer.innerHTML = "No hay elementos en la lista de deseos";
  }
}

export function getWishList() {
  try {
    return JSON.parse(localStorage.getItem("wishList")) || [];
  } catch (e) {
    localStorage.setItem("wishList", "[]");
    return [];
  }
}
