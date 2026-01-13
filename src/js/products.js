import { API_URL } from "./variables.js";

export async function fetchProducts() {
  try {
    const response = await fetch(API_URL);
    const result = await response.json();
    console.log(result);
    return result.data;
  } catch (err) {
    console.error(err);
  }
}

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
