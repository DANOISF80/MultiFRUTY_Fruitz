const cartBtn = document.getElementById("cart-btn");
const modal = document.getElementById("cart-modal");
const closeBtn = document.querySelector(".close");
const cartItemsContainer = document.querySelector(".cart-items");
const cartCount = document.querySelector(".cart-count");
const cartTotal = document.getElementById("cart-total");

let cart = [];

document.querySelectorAll(".add-to-cart").forEach(button => {
  button.addEventListener("click", e => {
    const productCard = e.target.closest(".product-card");
    const id = productCard.dataset.id;
    const name = productCard.dataset.name;
    const price = parseFloat(productCard.dataset.price);
    const img = productCard.dataset.img;

    const item = cart.find(i => i.id === id);
    if (item) {
      item.quantity++;
    } else {
      cart.push({ id, name, price, img, quantity: 1 });
    }

    updateCart();
  });
});

function updateCart() {
  cartItemsContainer.innerHTML = "";
  let total = 0;

  if (cart.length === 0) {
    cartItemsContainer.innerHTML = `<p style="text-align:center; font-weight:bold; color:#666;">CART IS EMPTY</p>`;
  } else {
    cart.forEach(item => {
      total += item.price * item.quantity;

      const div = document.createElement("div");
      div.classList.add("cart-item");
      div.innerHTML = `
        <div style="display:flex;align-items:center;justify-content:space-between;">
          <img src="${item.img}" width="50" style="border-radius:8px;margin-right:10px;">
          <span>${item.name} (x${item.quantity})</span>
          <span>RM${(item.price * item.quantity).toFixed(2)}</span>
          <button onclick="removeFromCart('${item.id}')">🗑️</button>
        </div>
      `;
      cartItemsContainer.appendChild(div);
    });
  }

  cartTotal.innerText = total.toFixed(2);
  cartCount.innerText = cart.reduce((sum, i) => sum + i.quantity, 0);
}

function removeFromCart(id) {
  cart = cart.filter(item => item.id !== id);
  updateCart();
}

cartBtn.onclick = () => modal.style.display = "block";
closeBtn.onclick = () => modal.style.display = "none";
window.onclick = e => { if (e.target === modal) modal.style.display = "none"; };
