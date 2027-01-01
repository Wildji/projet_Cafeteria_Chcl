document.addEventListener(
    "DOMContentLoader", () => {
        const loginTab = document.getElementById("login-tab");
        const registerTab = document.getElementById("register-tab");
        const loginForm = document.getElementById("login-form");
        const registerForm = document.getElementById("register-form");
        const formTitle = document.getElementById("form-title");
        const formDescription = document.getElementById("form-description");
        const switchText = document.getElementById("auth-switch-text");
        const registerPassword = document.getElementById("register-password");
        const confirmPassword = document.getElementById("confirm-password");

        if (!loginTab || !registerTab || !loginForm || !registerForm) return;

        const views = {
            login: {
                title: "Heureux de vous revoir !",
                description: "Connectez-vous pour accéder à votre espace.",
                switchPrefix: "Vous n'avez pas encore de compte ?",
                switchActionId: "switch-to-register",
                switchLabel: "s'inscrire",
            },
            register: {
                title: "Créer un compte",
                description: "Inscrivez-vous pour commander et suivre vos repas.",
                switchPrefix: "Vous avez déjà un compte ?",
                switchActionId: "switch-to-login",
                switchLabel: "se connecter",
            },
        };

        function bindSwitchButton() {
            if (!switchText) return;
            const btn = switchText.querySelector("button");
            if (!btn) return;

            btn.addEventListener("click", () => {
                const targetMode = btn.id == "switch-to-register" ? "register": "login";
                setMode(targetMode, { focusForm: true});
            });
        }

        function setMode(mode, { focusForm = false} = {}) {
            const isLogin = mode ===  "login";
            const config = views[mode];

            loginTab.classList.toggle("active", isLogin);
            registerTab.classList.toggle("active", !isLogin);
            loginTab.setAttribute("aria-selected", String(isLogin));
            registerTab.setAttribute("aria-selected", String(!isLogin));

            loginForm.hidden = !isLogin;
            registerForm.hidden = isLogin;

            if (formTitle) formTitle.textContent = config.title;
            if (formDescription) formDescription.textContent = config.description;

            if (switchText) {
                switchText.innerHTML = `${config.switchPrefix} <button type="button" id="${config.switchActionId}">${config.switchLabel}</button>`;
                bindSwitchButton();
            }

            const activeForm = isLogin ? loginForm : registerForm;
            activeFormForm.classList.remove("is-entering");
            void activeForm.offsetWidth; //relance l'animation css
            activeForm.classList.add("is-entering");

            if (focusForm) {
                const firstInput = activeForm.querySelector("input");
                if (firstInput) firstInput.focus({preventScroll: true});
            }
        }

        loginTab.addEventListener("click", () => setMode("login"));
        registerTab.addEventListener("click", () => setMode("register"));
        bindSwitchButton();

        function validatePasswordMatch() {
            if (!registerPassword || !confirmPassword) return;
            if (confirmPassword.value && registerPassword.value !== confirmPassword.value) {
                confirmPassword.setCustomValidity("Les mots de passe ne correspondent pas.");
            } else {
                confirmPassword.setCustomValidity("");
            }
        }

        registerPassword?.addEventListener("input", validatePasswordMatch);
        confirmPassword?.addEventListener("input", validatePasswordMatch);

        function handleSubmit(event, mode) {
            const form = event.currentTarget;
            validatePasswordMatch();

            if (!form.checkValidity()) {
                event.preventDefault();
                form.reportValidity();
                return;
            }
            event.preventDefault();

            const submitBtn = form.querySelector(".submit-button");
            const originalText = submitBtn ? submitBtn.textContent : "";

            if (submitBtn) {
                submitBtn.disabled = true;
                submitBtn.textContent = mode === "login" ? "connexion..." : "Création...";
            }
        }

        loginForm.addEventListener("submit", (e) => handleSubmit(e, "login"));
        registerForm.addEventListener("submit", (e) => handleSubmit(e, "register"));

        // Etat initial
        setMode("login");
    });