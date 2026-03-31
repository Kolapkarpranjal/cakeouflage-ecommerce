document.addEventListener("DOMContentLoaded", () => {
  document.documentElement.classList.add("app-ready");

  const utils = window.CakeouflageUtils;
  if (!utils) {
    return;
  }

  const renderShop = async () => {
    const page = document.querySelector('[data-page="shop"]');
    if (!page) {
      return;
    }

    const grid = document.getElementById("shopGrid");
    const categoryEl = document.getElementById("shopCategory");
    const dietaryEl = document.getElementById("shopDietary");
    const sortEl = document.getElementById("shopSort");
    const searchEl = document.getElementById("shopSearch");
    const applyBtn = document.getElementById("shopFilterBtn");

    const loadCategories = async () => {
      const payload = await utils.apiGet("/api/catalog/categories");
      const options = (payload.data?.items || [])
        .map((item) => `<option value="${item.slug}">${item.name}</option>`)
        .join("");
      categoryEl.insertAdjacentHTML("beforeend", options);
    };

    const loadProducts = async () => {
      const params = new URLSearchParams();
      if (searchEl.value.trim()) params.set("q", searchEl.value.trim());
      if (categoryEl.value) params.set("category", categoryEl.value);
      if (dietaryEl.value) params.set("dietary", dietaryEl.value);
      if (sortEl.value) params.set("sort", sortEl.value);

      const payload = await utils.apiGet(`/api/catalog/products?${params.toString()}`);
      const items = payload.data?.items || [];

      if (!items.length) {
        grid.innerHTML = '<article class="card"><p class="text-muted">No products matched your current filters.</p></article>';
        return;
      }

      grid.innerHTML = items
        .map((item) => {
          return `
            <article class="product-card">
              <div class="product-card__image"></div>
              <h3>${item.name}</h3>
              <p class="text-muted">${item.category_name} | ${item.dietary_tag}</p>
              <p>Starting from ${utils.formatInr(item.starting_price)}</p>
              <div class="product-card__actions">
                <a class="btn btn--secondary" href="/product/${item.slug}">View Product</a>
                <button class="btn btn--primary" type="button" data-add-product="${item.id}" data-add-variant="${item.default_variant_id || ""}">Add</button>
              </div>
            </article>
          `;
        })
        .join("");
    };

    applyBtn?.addEventListener("click", () => {
      void loadProducts();
    });

    grid.addEventListener("click", async (event) => {
      const target = event.target;
      if (!(target instanceof HTMLElement)) {
        return;
      }

      const productId = Number(target.dataset.addProduct || 0);
      if (!productId) {
        return;
      }

      const variantId = Number(target.dataset.addVariant || 0);
      try {
        await window.CakeouflageCart?.addItem(productId, variantId || null, 1);
        target.textContent = "Added";
      } catch (error) {
        alert(error.message);
      }
    });

    try {
      await loadCategories();
      await loadProducts();
    } catch (error) {
      grid.innerHTML = `<article class="card"><p class="text-muted">${error.message}</p></article>`;
    }
  };

  const renderProduct = async () => {
    const page = document.querySelector('[data-page="product"]');
    if (!page) {
      return;
    }

    const slug = page.getAttribute("data-product-slug") || "";
    const titleEl = document.getElementById("productTitle");
    const shortEl = document.getElementById("productShortDescription");
    const priceEl = document.getElementById("productPrice");
    const variantEl = document.getElementById("variantSelect");
    const relatedEl = document.getElementById("relatedProductsGrid");
    const noteEl = document.getElementById("customisationNote");
    const addBtn = document.getElementById("addToCartButton");

    if (!slug) {
      titleEl.textContent = "Product unavailable";
      return;
    }

    try {
      const payload = await utils.apiGet(`/api/catalog/products/${slug}`);
      const product = payload.data?.product;
      const variants = payload.data?.variants || [];
      const related = payload.data?.related_products || [];

      titleEl.textContent = product.name;
      shortEl.textContent = product.short_description;
      noteEl.textContent = product.customisation_note || "";

      variantEl.innerHTML = variants
        .map((variant) => {
          const displayPrice = Number(variant.discount_price || variant.price || 0);
          return `<option value="${variant.id}">${variant.variant_label} - ${utils.formatInr(displayPrice)}</option>`;
        })
        .join("");

      const setPriceFromSelectedVariant = () => {
        const selected = variants.find((variant) => String(variant.id) === String(variantEl.value));
        const displayPrice = Number(selected?.discount_price || selected?.price || product.starting_price || 0);
        priceEl.textContent = utils.formatInr(displayPrice);
      };
      setPriceFromSelectedVariant();
      variantEl.addEventListener("change", setPriceFromSelectedVariant);

      relatedEl.innerHTML = related
        .map((item) => `<article class="product-card"><div class="product-card__image"></div><h3>${item.name}</h3><p>${utils.formatInr(item.starting_price)}</p><a class="btn btn--secondary" href="/product/${item.slug}">View</a></article>`)
        .join("");

      addBtn?.addEventListener("click", async () => {
        try {
          await window.CakeouflageCart?.addItem(Number(product.id), Number(variantEl.value || 0), 1);
          addBtn.textContent = "Added To Cart";
        } catch (error) {
          alert(error.message);
        }
      });
    } catch (error) {
      titleEl.textContent = "Product unavailable";
      shortEl.textContent = error.message;
    }
  };

  const initCheckout = async () => {
    const page = document.querySelector('[data-page="checkout"]');
    if (!page) {
      return;
    }

    const form = document.getElementById("checkoutForm");
    const modeEl = document.getElementById("fulfilmentMode");
    const postalWrap = document.getElementById("postalCodeWrap");
    const postalEl = document.getElementById("postalCode");
    const previewBtn = document.getElementById("previewCheckoutBtn");
    const statusEl = document.getElementById("checkoutStatus");
    const subtotalEl = document.getElementById("checkoutSubtotal");
    const discountEl = document.getElementById("checkoutDiscount");
    const deliveryEl = document.getElementById("checkoutDeliveryFee");
    const totalEl = document.getElementById("checkoutGrandTotal");

    const syncFulfilment = () => {
      postalWrap.style.display = modeEl.value === "pickup" ? "none" : "grid";
    };

    const doPreview = async () => {
      const payload = await utils.apiPost("/api/checkout/preview", {
        fulfilment_mode: modeEl.value,
        postal_code: postalEl.value.trim()
      });

      subtotalEl.textContent = utils.formatInr(payload.data?.cart?.subtotal || 0);
      discountEl.textContent = utils.formatInr(payload.data?.cart?.discount_total || 0);
      deliveryEl.textContent = utils.formatInr(payload.data?.delivery_fee || 0);
      totalEl.textContent = utils.formatInr(payload.data?.grand_total || 0);
      statusEl.textContent = "Checkout preview updated.";
      return payload;
    };

    modeEl.addEventListener("change", syncFulfilment);
    previewBtn?.addEventListener("click", async () => {
      try {
        await doPreview();
      } catch (error) {
        statusEl.textContent = error.message;
      }
    });

    form?.addEventListener("submit", async (event) => {
      event.preventDefault();
      const formData = new FormData(form);
      const payloadBody = Object.fromEntries(formData.entries());

      try {
        const payload = await utils.apiPost("/api/orders/place", payloadBody);
        statusEl.textContent = `Order placed successfully. Reference: ${payload.data?.order_number}`;
        await window.CakeouflageCart?.syncCount();
      } catch (error) {
        statusEl.textContent = error.message;
      }
    });

    syncFulfilment();
  };

  const initAccount = async () => {
    const page = document.querySelector('[data-page="account"]');
    if (!page) {
      return;
    }

    const infoEl = document.getElementById("accountInfo");
    try {
      const payload = await utils.apiGet("/api/auth/me");
      const user = payload.data?.user;
      infoEl.textContent = `Signed in as ${user.full_name} (${user.email})`;
    } catch (error) {
      infoEl.textContent = "Sign in to view your account details.";
    }
  };

  const initAuthForms = () => {
    const loginPage = document.querySelector('[data-page="login"]');
    if (loginPage) {
      const loginForm = document.getElementById("loginForm");
      const loginStatus = document.getElementById("loginStatus");

      loginForm?.addEventListener("submit", async (event) => {
        event.preventDefault();
        const payload = Object.fromEntries(new FormData(loginForm).entries());
        try {
          await utils.apiPost("/api/auth/login", payload);
          loginStatus.textContent = "Login successful. Redirecting to account...";
          window.location.href = "/account";
        } catch (error) {
          loginStatus.textContent = error.message;
        }
      });
    }

    const registerPage = document.querySelector('[data-page="register"]');
    if (registerPage) {
      const registerForm = document.getElementById("registerForm");
      const registerStatus = document.getElementById("registerStatus");

      registerForm?.addEventListener("submit", async (event) => {
        event.preventDefault();
        const payload = Object.fromEntries(new FormData(registerForm).entries());
        try {
          await utils.apiPost("/api/auth/register", payload);
          registerStatus.textContent = "Registration successful. Redirecting to account...";
          window.location.href = "/account";
        } catch (error) {
          registerStatus.textContent = error.message;
        }
      });
    }

    const forgotPage = document.querySelector('[data-page="forgot-password"]');
    if (forgotPage) {
      const form = document.getElementById("forgotPasswordForm");
      const status = document.getElementById("forgotPasswordStatus");

      form?.addEventListener("submit", async (event) => {
        event.preventDefault();
        const payload = Object.fromEntries(new FormData(form).entries());
        try {
          await utils.apiPost("/api/auth/forgot-password", payload);
          status.textContent = "If the account exists, a reset link has been queued.";
        } catch (error) {
          status.textContent = error.message;
        }
      });
    }

    const resetPage = document.querySelector('[data-page="reset-password"]');
    if (resetPage) {
      const form = document.getElementById("resetPasswordForm");
      const status = document.getElementById("resetPasswordStatus");

      form?.addEventListener("submit", async (event) => {
        event.preventDefault();
        const payload = Object.fromEntries(new FormData(form).entries());
        try {
          await utils.apiPost("/api/auth/reset-password", payload);
          status.textContent = "Password reset successful. Redirecting to login...";
          window.setTimeout(() => {
            window.location.href = "/login";
          }, 900);
        } catch (error) {
          status.textContent = error.message;
        }
      });
    }
  };

  void renderShop();
  void renderProduct();
  void initCheckout();
  void initAccount();
  initAuthForms();
});
