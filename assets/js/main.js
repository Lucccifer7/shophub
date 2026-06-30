// assets/js/main.js

// ── Update Cart Count on page load ──
document.addEventListener("DOMContentLoaded", function () {
    updateCartCount();
});

function updateCartCount() {
    fetch("ajax/cart_count.php")
        .then(res => res.json())
        .then(data => {
            const badge = document.getElementById("cart-count");
            if (badge) badge.textContent = data.count;
        })
        .catch(() => {});
}

// ── Add to Cart ──
function addToCart(productId, quantity = 1) {
    fetch("ajax/add_to_cart.php", {
        method: "POST",
        headers: { "Content-Type": "application/json" },
        body: JSON.stringify({ product_id: productId, quantity: quantity })
    })
    .then(res => res.json())
    .then(data => {
        if (data.success) {
            showToast("Product added to cart!", "success");
            updateCartCount();
        } else {
            showToast(data.message || "Please login first.", "warning");
        }
    });
}

// ── Toast Notification ──
function showToast(message, type = "success") {
    const toastEl = document.createElement("div");
    toastEl.className = `toast align-items-center text-white bg-${type} border-0 position-fixed bottom-0 end-0 m-3`;
    toastEl.setAttribute("role", "alert");
    toastEl.style.zIndex = 9999;
    toastEl.innerHTML = `
        <div class="d-flex">
            <div class="toast-body">${message}</div>
            <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
        </div>`;
    document.body.appendChild(toastEl);
    const toast = new bootstrap.Toast(toastEl, { delay: 3000 });
    toast.show();
    toastEl.addEventListener("hidden.bs.toast", () => toastEl.remove());
}

// ── Confirm Delete ──
function confirmDelete(url, message = "Are you sure you want to delete this?") {
    if (confirm(message)) {
        window.location.href = url;
    }
}
