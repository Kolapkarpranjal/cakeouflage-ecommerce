window.CakeouflageUtils = {
  getCsrfToken() {
    return document.querySelector('meta[name="csrf-token"]')?.getAttribute("content") || "";
  },
  qs(selector, scope = document) {
    return scope.querySelector(selector);
  },
  qsa(selector, scope = document) {
    return Array.from(scope.querySelectorAll(selector));
  },
  formatInr(value) {
    const amount = Number(value || 0);
    return `Rs ${amount.toFixed(2)}`;
  },
  async apiRequest(url, options = {}) {
    const csrfToken = this.getCsrfToken();
    const method = String(options.method || "GET").toUpperCase();
    const response = await fetch(url, {
      credentials: "same-origin",
      headers: {
        "Content-Type": "application/json",
        ...(method !== "GET" && csrfToken ? { "X-CSRF-Token": csrfToken } : {}),
        ...(options.headers || {})
      },
      ...options
    });

    let payload = null;
    try {
      payload = await response.json();
    } catch (error) {
      payload = null;
    }

    if (!response.ok || !payload || payload.success === false) {
      const message = payload?.message || `Request failed with status ${response.status}`;
      throw new Error(message);
    }

    return payload;
  },
  apiGet(url) {
    return this.apiRequest(url, { method: "GET" });
  },
  apiPost(url, body = {}) {
    return this.apiRequest(url, {
      method: "POST",
      body: JSON.stringify(body)
    });
  },
  apiPatch(url, body = {}) {
    return this.apiRequest(url, {
      method: "PATCH",
      body: JSON.stringify(body)
    });
  },
  apiDelete(url) {
    return this.apiRequest(url, { method: "DELETE" });
  },
  appendCsrfToFormData(formData) {
    const csrfToken = this.getCsrfToken();
    if (csrfToken && !formData.has("_csrf")) {
      formData.append("_csrf", csrfToken);
    }
    return formData;
  }
};
