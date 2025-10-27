const products = [
  {
    id: 1,
    name: "Produk Premium A",
    price: 150000,
    description: "Produk berkualitas tinggi dengan fitur unggulan",
    emoji: "📱",
  },
  {
    id: 2,
    name: "Produk Best Seller B",
    price: 250000,
    description: "Paling laris dan banyak diminati customer",
    emoji: "💻",
  },
  {
    id: 3,
    name: "Produk Limited C",
    price: 350000,
    description: "Edisi terbatas dengan desain eksklusif",
    emoji: "⌚",
  },
  {
    id: 4,
    name: "Produk Bundle D",
    price: 450000,
    description: "Paket hemat dengan bonus menarik",
    emoji: "🎁",
  },
];

let cart = [];

function initProducts() {
  const container = document.getElementById("productsContainer");
  container.innerHTML = products
    .map(
      (product) => `
                <div class="product-card">
                    <div class="product-image">${product.emoji}</div>
                    <div class="product-info">
                        <div class="product-name">${product.name}</div>
                        <div class="product-description">${
                          product.description
                        }</div>
                        <div class="product-price">${formatCurrency(
                          product.price
                        )}</div>
                    </div>
                    <div class="quantity-control">
                        <button class="qty-btn" onclick="decreaseQty(${
                          product.id
                        })">−</button>
                        <span class="qty-display" id="qty-${
                          product.id
                        }">0</span>
                        <button class="qty-btn" onclick="increaseQty(${
                          product.id
                        })">+</button>
                    </div>
                </div>
            `
    )
    .join("");
}

function formatCurrency(amount) {
  return "Rp " + amount.toLocaleString("id-ID");
}

function increaseQty(productId) {
  const product = products.find((p) => p.id === productId);
  const cartItem = cart.find((item) => item.id === productId);

  if (cartItem) {
    cartItem.quantity++;
  } else {
    cart.push({ ...product, quantity: 1 });
  }

  updateDisplay(productId);
}

function decreaseQty(productId) {
  const cartItem = cart.find((item) => item.id === productId);

  if (cartItem) {
    cartItem.quantity--;
    if (cartItem.quantity === 0) {
      cart = cart.filter((item) => item.id !== productId);
    }
  }

  updateDisplay(productId);
}

function updateDisplay(productId) {
  const cartItem = cart.find((item) => item.id === productId);
  const qty = cartItem ? cartItem.quantity : 0;
  document.getElementById(`qty-${productId}`).textContent = qty;
  updateCart();
}

function updateCart() {
  const cartContainer = document.getElementById("cartItems");
  const totalContainer = document.getElementById("cartTotal");
  const submitBtn = document.getElementById("submitOrder");

  if (cart.length === 0) {
    cartContainer.innerHTML =
      '<div class="cart-empty">Keranjang masih kosong<br>Pilih produk untuk mulai belanja!</div>';
    totalContainer.style.display = "none";
    submitBtn.disabled = true;
  } else {
    cartContainer.innerHTML = cart
      .map(
        (item) => `
                    <div class="cart-item">
                        <div>
                            <div class="cart-item-name">${item.name}</div>
                            <div class="cart-item-qty">${
                              item.quantity
                            }x ${formatCurrency(item.price)}</div>
                        </div>
                        <div class="cart-item-price">${formatCurrency(
                          item.price * item.quantity
                        )}</div>
                    </div>
                `
      )
      .join("");

    const total = cart.reduce(
      (sum, item) => sum + item.price * item.quantity,
      0
    );
    document.getElementById("totalAmount").textContent = formatCurrency(total);
    totalContainer.style.display = "flex";
    submitBtn.disabled = false;
  }
}

function calculateTotal() {
  return cart.reduce((sum, item) => sum + item.price * item.quantity, 0);
}

function submitToCheckout() {
  if (cart.length === 0) {
    alert("Keranjang belanja masih kosong!");
    return;
  }
  const cartData = {
    items: cart,
    total: calculateTotal(),
  };
  document.getElementById("cartDataInput").value = JSON.stringify(cartData);
  document.getElementById("checkoutForm").submit();
}

function closeModal() {
  document.getElementById("successModal").classList.remove("active");
  document.getElementById("orderForm").reset();
  cart = [];
  products.forEach((product) => {
    document.getElementById(`qty-${product.id}`).textContent = "0";
  });
  updateCart();
}

document.addEventListener("DOMContentLoaded", function () {
  if (document.getElementById("productsContainer")) {
    initProducts();
    updateCart();
  }
});
