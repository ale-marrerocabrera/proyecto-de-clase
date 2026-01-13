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
