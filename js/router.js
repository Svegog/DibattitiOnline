import { Home } from "./views/Home.js";
import { Login } from "./views/Login.js";
import { NonTrovata } from "./views/NonTrovata.js";

import { auth } from "./auth.js";

const { createRouter, createWebHashHistory } = VueRouter;
export const router = createRouter({
    history: createWebHashHistory(),
    routes: [
        { path: "/", component: Home },
        { path: "/login", component: Login },
        { path: "/:pathMatch(.*)*", component: NonTrovata }
    ]
});

// TODO: DA MODIFICARE CON I VARI RUOLI
router.beforeEach(to => {
    if (to.meta.requiresAuth && !auth.utente) {
        return "/login";
    }
});