import { Ziggy } from "./ziggy";
import { route as route } from "ziggy-js";
import Alpine from "alpinejs";

document.addEventListener('alpine:init', () => {

    Alpine.data("auth", () => ({
        credential: {
            username: null,
            password: null,
            isRemember: null,
        },
        email: null,
        errorAuth: [],
        errorReset: [],
        showPass: false,
        showLoginForm: true,
        isLoading: false,
        signIn() {
            this.isLoading = true;
            axios
                .post(route("app.verify", {}, true, Ziggy), this.credential, {
                    headers: {
                        Authorization: "Bearer ",
                        "Content-Type": "application/json",
                        "X-CSRF-TOKEN": document.querySelector('meta[name="csrf-token"]').getAttribute("content"),
                    },
                })
                .then((response) => {
                    if (response.data.success) {
                        window.location.href = route("app.home", {}, true, Ziggy);
                    } else {
                        this.errorAuth.push(response.message);
                    }
                    this.isLoading = false;
                })
                .catch((error) => {
                    this.isLoading = false;
                    this.errorAuth.push(error.message);
                    if (error.response.data) {
                        this.errorAuth.push(error.response.data.message);
                    }
                });
        },
        resetPassword() {
            console.log("BBBB");
        },
    }));
});

Alpine.start();
