(() => {
    "use strict";

    function initPasswordToggles() {
        document.querySelectorAll("button[data-password-toggle]").forEach((button) => {
            const inputId = button.getAttribute("aria-controls");
            const input = inputId ? document.getElementById(inputId) : null;
            if (!input || input.tagName !== "INPUT" || !["password", "text"].includes(input.type))
                return;

            const icon = button.querySelector("i");
            const label = button.querySelector("[data-password-toggle-label]");
            const update = () => {
                const visible = input.type === "text";
                const action = visible ? "Hide password" : "Show password";
                button.setAttribute("aria-pressed", String(visible));
                button.setAttribute("aria-label", action);
                button.title = action;
                if (label) label.textContent = action;
                if (icon) {
                    icon.classList.add("fa-solid");
                    icon.classList.toggle("fa-eye", !visible);
                    icon.classList.toggle("fa-eye-slash", visible);
                    icon.setAttribute("aria-hidden", "true");
                }
            };

            button.addEventListener("click", () => {
                input.type = input.type === "password" ? "text" : "password";
                update();
            });
            input.form?.addEventListener("reset", () => {
                input.type = "password";
                update();
            });
            update();
        });
    }

    if (document.readyState === "loading") {
        document.addEventListener("DOMContentLoaded", initPasswordToggles, { once: true });
    } else {
        initPasswordToggles();
    }
})();
