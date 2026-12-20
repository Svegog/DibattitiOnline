import { router } from './router.js';
import { auth, ripristinaSessione, logout } from './auth.js';
import { Sidebar } from './components/Sidebar.js';

try {
    await ripristinaSessione();
} catch (e) {
    console.error(e);
}

const app = Vue.createApp({
    components: { Sidebar },
    data() {
        return {
            auth,
            errore: ''
        };
    },
    methods: {
        async esci() {
            this.errore = '';
            try {
                await logout();
                this.$router.push("/");
            } catch (e) {
                this.errore = e.message;
            }
        }
    }
});
app.use(router); // RENDE router DISPONIBILE IN TUTTA L'APPLICAZIONE chiamando this.$router
app.mount('#app');
