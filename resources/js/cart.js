/*
 * AJAX "Add to cart".
 *
 * Every <form data-ajax-cart> is sent with fetch() instead of reloading the page.
 * Without JavaScript the same forms still post normally (progressive enhancement).
 */
import { Toast } from "bootstrap";

const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content;

/**
 * Show a Bootstrap toast in the bottom-right corner.
 * type is "success" (green) or "danger" (red).
 */
function showToast(message, type = "success") {
    const container = document.getElementById("toast-container");

    if (!container) {
        return;
    }

    const toast = document.createElement("div");
    toast.className = `toast align-items-center text-bg-${type} border-0`;
    toast.setAttribute("role", type === "danger" ? "alert" : "status");

    const wrapper = document.createElement("div");
    wrapper.className = "d-flex";

    const body = document.createElement("div");
    body.className = "toast-body";
    body.textContent = message; // textContent, never innerHTML: the message can't inject HTML

    const closeButton = document.createElement("button");
    closeButton.type = "button";
    closeButton.className = "btn-close btn-close-white me-2 m-auto";
    closeButton.setAttribute("data-bs-dismiss", "toast");
    closeButton.setAttribute("aria-label", "Close");

    wrapper.append(body, closeButton);
    toast.append(wrapper);
    container.append(toast);

    toast.addEventListener("hidden.bs.toast", () => toast.remove());
    new Toast(toast, { delay: 4000 }).show();
}

/**
 * Put the new number in every cart badge and show it if it was hidden.
 */
function updateCartCount(count) {
    document.querySelectorAll("[data-cart-count]").forEach((badge) => {
        badge.textContent = count;
        badge.classList.toggle("d-none", count === 0);

        const link = badge.closest("a");

        if (link) {
            link.setAttribute("aria-label", `Cart, ${count} ${count === 1 ? "item" : "items"}`);
        }
    });
}

/**
 * Turn an error response into one message for the customer.
 */
async function errorMessageFor(response) {
    if (response.status === 419) {
        return "Your session expired — please refresh the page.";
    }

    if (response.status === 422) {
        const data = await response.json();
        const firstError = Object.values(data.errors ?? {})[0]?.[0];

        return firstError ?? data.message;
    }

    return "Something went wrong. Please try again.";
}

/**
 * Send one add-to-cart form with fetch().
 */
async function submitCartForm(event) {
    event.preventDefault(); // stop the normal page reload

    const form = event.currentTarget;
    const button = form.querySelector('button[type="submit"]');
    const originalButtonHtml = button.innerHTML;

    // While waiting: disable the button and show a spinner
    button.disabled = true;
    button.innerHTML = '<span class="spinner-border spinner-border-sm" aria-hidden="true"></span> Adding…';

    try {
        const response = await fetch(form.action, {
            method: "POST",
            body: new FormData(form), // product_id, quantity and the @csrf _token
            headers: {
                Accept: "application/json", // tells Laravel to answer with JSON
                "X-CSRF-TOKEN": csrfToken,
            },
        });

        if (response.ok) {
            const data = await response.json();
            updateCartCount(data.count);
            showToast(data.message, "success");
        } else {
            showToast(await errorMessageFor(response), "danger");
        }
    } catch {
        // fetch() only throws when the request never got an answer (offline, server down)
        showToast("Network error — check your connection and try again.", "danger");
    } finally {
        button.disabled = false;
        button.innerHTML = originalButtonHtml;
    }
}

document.querySelectorAll("form[data-ajax-cart]").forEach((form) => {
    form.addEventListener("submit", submitCartForm);
});
