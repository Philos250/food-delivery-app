document.addEventListener("DOMContentLoaded", () => {
  // -------- Category Filter Logic --------
  const categoryButtons = document.querySelectorAll(".category-btn");

  categoryButtons.forEach((btn) => {
    btn.addEventListener("click", () => {
      document.querySelector(".category-btn.active")?.classList.remove("active");
      btn.classList.add("active");

      const filter = btn.textContent.trim().toLowerCase();

      document.querySelectorAll(".food-card").forEach((card) => {
        const match = card.textContent.toLowerCase().includes(filter);
        card.style.display = filter === "all" || match ? "block" : "none";
      });
    });
  });

  // -------- Form Validation for Payment Form --------
  const paymentForm = document.getElementById("paymentForm");

  if (paymentForm) {
    paymentForm.addEventListener("submit", function (e) {
      const name = document.getElementById("name").value.trim();
      const phone = document.getElementById("phone").value.trim();
      const street = document.getElementById("street").value.trim();
      const city = document.getElementById("city").value.trim();
      const state = document.getElementById("state").value.trim();
      const zip = document.getElementById("zip").value.trim();

      if (!name || !phone || !street || !city || !state || !zip) {
        e.preventDefault();
        alert("Please fill in all the fields before continuing.");
      }
    });
  }

  // -------- Product Popup Form Validation --------
  const productForm = document.querySelector(".popup-box form");

  if (productForm) {
    productForm.addEventListener("submit", function (e) {
      let valid = true;
      const fields = productForm.querySelectorAll("input, textarea");

      fields.forEach((field) => {
        if (!field.value.trim()) {
          field.style.border = "1px solid red";
          valid = false;
        } else {
          field.style.border = "";
        }
      });

      if (!valid) {
        e.preventDefault();
        alert("Please fill out all product fields.");
      }
    });
  }
  // -------- Cart Counter Update --------
  document.querySelectorAll('.add-cart-btn').forEach(btn => {
    btn.addEventListener('click', function () {
        const productId = this.dataset.id;
        fetch('add-to-cart.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
            body: `product_id=${productId}`
        })
        .then(res => res.json())
        .then(data => {
            if (data.success) {
                // document.getElementById('cart-counter').textContent = data.count;
                document.querySelector('.cart-count').textContent = data.count;
                alert('Product added to cart successfully!');
            } else {
                alert('Failed to add to cart');
            }
        });
    });
});
});
