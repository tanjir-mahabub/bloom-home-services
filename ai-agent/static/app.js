
"use strict";

const messages = document.getElementById("messages");
const chatForm = document.getElementById("chat-form");
const messageInput = document.getElementById("message-input");
const sendButton = document.getElementById("send-button");
const loading = document.getElementById("loading");

const callbackSection = document.getElementById("callback-section");
const callbackForm = document.getElementById("callback-form");
const callbackSubmit = document.getElementById("callback-submit");
const requestCallback = document.getElementById("request-callback");
const closeCallback = document.getElementById("close-callback");
const fullName = document.getElementById("full-name");

const quickButtons = document.querySelectorAll("[data-message]");

let busy = false;


function appendMessage(text, role = "bot") {
    const message = document.createElement("div");

    message.classList.add(
        "message",
        role === "user" ? "user" : "bot"
    );

    const sender = document.createElement("span");
    sender.className = "sender";
    sender.textContent = role === "user"
        ? "You"
        : "Bloom Assistant";

    const content = document.createElement("p");

    // Never render untrusted messages using innerHTML.
    content.textContent = text;

    message.append(sender, content);
    messages.appendChild(message);

    messages.scrollTop = messages.scrollHeight;
}


function setBusy(value) {
    busy = value;

    sendButton.disabled = value;
    messageInput.disabled = value;
    callbackSubmit.disabled = value;
    requestCallback.disabled = value;
    closeCallback.disabled = value;

    quickButtons.forEach((button) => {
        button.disabled = value;
    });

    loading.hidden = !value;

    chatForm.setAttribute(
        "aria-busy",
        String(value)
    );
}


function showCallback(focus = true) {
    callbackSection.hidden = false;

    if (focus) {
        fullName.focus();
    }
}


function hideCallback() {
    callbackSection.hidden = true;
    requestCallback.focus();
}


async function postJSON(url, payload) {
    const controller = new AbortController();

    const timeout = window.setTimeout(
        () => controller.abort(),
        90000
    );

    try {
        const response = await fetch(url, {
            method: "POST",
            headers: {
                "Content-Type": "application/json"
            },
            body: JSON.stringify(payload),
            signal: controller.signal,
            cache: "no-store"
        });

        if (response.status === 422) {
            throw new Error("VALIDATION_ERROR");
        }

        if (!response.ok) {
            throw new Error("REQUEST_FAILED");
        }

        const data = await response.json();

        if (
            typeof data.reply !== "string" ||
            typeof data.callback !== "boolean"
        ) {
            throw new Error("INVALID_RESPONSE");
        }

        return data;

    } finally {
        window.clearTimeout(timeout);
    }
}


async function sendMessage(value) {
    const message = value.trim();

    if (!message || busy) {
        return;
    }

    if (message.length > 2000) {
        appendMessage(
            "Please keep your question under 2,000 characters."
        );
        return;
    }

    const containsContactDetails =
        /(?:\d[\s()+.-]?){8,}/.test(message) ||
        /[^\s@]+@[^\s@]+\.[^\s@]+/.test(message);

    appendMessage(
        containsContactDetails
            ? "[Message contains personal details]"
            : message,
        "user"
    );

    messageInput.value = "";
    setBusy(true);

    let offerCallback = false;

    try {
        const response = await postJSON("/api/chat", {
            message
        });

        appendMessage(response.reply);

        offerCallback = response.callback;

    } catch (error) {
        if (error.message === "VALIDATION_ERROR") {
            appendMessage(
                "Please check your question and try again."
            );
        } else {
            appendMessage(
                "I could not complete your request. " +
                "Please try again or call Bloom on 1800 160 401."
            );
        }

    } finally {
        setBusy(false);

        if (offerCallback) {
            showCallback(false);
        }

        messageInput.focus();
    }
}


chatForm.addEventListener("submit", (event) => {
    event.preventDefault();

    sendMessage(messageInput.value);
});


messageInput.addEventListener("keydown", (event) => {
    if (
        event.key === "Enter" &&
        !event.shiftKey &&
        !event.isComposing
    ) {
        event.preventDefault();
        chatForm.requestSubmit();
    }
});


quickButtons.forEach((button) => {
    button.addEventListener("click", () => {
        sendMessage(button.dataset.message);
    });
});


requestCallback.addEventListener("click", () => {
    showCallback();
});


closeCallback.addEventListener("click", () => {
    callbackForm.reset();
    hideCallback();
});


callbackForm.addEventListener("submit", async (event) => {
    event.preventDefault();

    if (busy) {
        return;
    }

    const formData = new FormData(callbackForm);

    const payload = {
        name: String(formData.get("name")).trim(),
        phone: String(formData.get("phone")).trim(),
        best_time: String(formData.get("best_time")).trim()
    };

    setBusy(true);

    appendMessage(
        "I would like to request a callback.",
        "user"
    );

    let closeForm = false;

    try {
        const response = await postJSON(
            "/api/callback",
            payload
        );

        appendMessage(response.reply);

        // The existing backend returns callback=true
        // when CRM submission needs another attempt.
        if (!response.callback) {
            callbackForm.reset();
            closeForm = true;
        }

    } catch (error) {
        if (error.message === "VALIDATION_ERROR") {
            appendMessage(
                "Please enter a valid name, Australian phone " +
                "number and preferred callback time."
            );
        } else {
            appendMessage(
                "Your callback could not be confirmed. " +
                "Please call Bloom on 1800 160 401."
            );
        }

    } finally {
        setBusy(false);

        if (closeForm) {
            hideCallback();
        } else {
            fullName.focus();
        }
    }
});
