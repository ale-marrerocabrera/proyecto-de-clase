export function showToast(message, type = "success") {
  const container = document.getElementById("toast-container");

  const toast = document.createElement("div");
  toast.classList.add("toast");

  if (type === "error") toast.style.background = "#e74c3c";
  if (type === "success") toast.style.background = "#27ae60";

  toast.textContent = message;

  container.classList.remove("hidden");
  container.appendChild(toast);

  setTimeout(() => {
    toast.remove();
    container.classList.add("hidden");
  }, 3000);
}

export function removeAccents(str) {
  return str.normalize("NFD").replace(/[\u0300-\u036f]/g, "");
}
