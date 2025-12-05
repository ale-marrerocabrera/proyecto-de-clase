export function renderWishList() {
  const wishListContainer = document.getElementById("wishList");
  const wishList = getWishList();
  if (wishList.length > 0) {
    wishListContainer.innerHTML = "";
    wishList.forEach((el) => {
      wishListContainer.innerHTML += `      
      <div class="product-card product-card__content" id="manageProducts">
        <div class="product-card__name">${el.name}</div>
        <div class="product-card__image">${el.image}</div>
        <div class="product-card__price">${el.price.toFixed(2)}€</div>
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
