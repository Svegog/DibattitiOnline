import { ListaDibattiti } from "../components/ListaDibattiti.js";
import { caricaDibattiti } from "../data.js";

export const Home = {
    components: { ListaDibattiti },
    data() {
        return {
            dibattiti: [],
            caricamento: true,
            errore: null,
            passi: [
                { titolo: 'Accedi', descr: 'Il tuo corso di laurea determina a quali dibattiti specifici puoi partecipare.' },
                { titolo: 'Scegli o proponi un tema', descr: 'Iscriviti a un dibattito aperto oppure proponine uno: ogni dibattito viene approvato dal gestore prima di essere pubblicato.' },
                { titolo: 'Allenati', descr: 'L\'IA sostiene la tesi opposta alla tua e ti fa domande scomode, così arrivi preparato.' },
                { titolo: 'Dibatti in aula', descr: 'Due squadre, a favore e contro alla tesi, si confrontano nella sede e all\'ora stabilite.' }
            ],
            regole: [
                { icona: 'i-heart', titolo: 'Rispetto', testo: 'Si critica la tesi, mai la persona. Interruzioni e toni offensivi portano al richiamo del moderatore.' },
                { icona: 'i-users', titolo: 'Iscrizione e posti', testo: 'Ogni dibattito ha 2, 4, 6 o 8 posti divisi in due squadre. Puoi annullare l\'iscrizione da «I miei dibattiti».' },
                { icona: 'i-shield', titolo: 'Temi ammessi', testo: 'Sono vietati temi che incitano all\'odio, alla violenza o che riguardano persone private.' },
                { icona: 'i-timer', titolo: 'Formato', testo: 'Apertura, repliche e chiusura a turni.' },
                { icona: 'i-flag', titolo: 'Segnalazioni', testo: 'Puoi segnalare un tema o un comportamento al gestore.' }
            ]
        };
    },
    async mounted() {
        try {
            this.dibattiti = await caricaDibattiti();
        } catch (e) {
            this.errore = "Impossibile caricare i dibattiti";
        } finally {
            this.caricamento = false;
        }
    },
    methods: {
        scroll(name) {
            const section = this.$refs[name];
            section.scrollIntoView({behavior: 'smooth'});
            const title = section.querySelector('h2');
            title.tabIndex = -1;
            title.focus({preventScroll: true});
        }
    },
    computed: {
        prossimiDibattiti() {
            return this.dibattiti.filter(d => d.stato === 'aperto').slice(0, 3);
        }
    },
    template: `
        <h1>Porta la tua tesi in aula.</h1>
        <p>Dibattiti dal vivo tra studenti. Scegli un tema, scegli da che parte stare.</p>
        <section>
            <router-link to="/dibattiti">Iscriviti ad un dibattito</router-link>
            <router-link to="/crea">Organizza un dibattito</router-link>
            <nav aria-label="In questa pagina">
                <button type="button" @click="scroll('come')">
                    Come partecipare
                </button>
                <button type="button" @click="scroll('regole')">
                    Regole
                </button>
            </nav>
        </section>

        <section>
            <h2>Prossimi dibattiti disponibili</h2>
            <p v-if="caricamento" class="stato" role="status">Caricamento dibattiti...</p>
            <p v-else-if="errore" class="errore-caricamento" role="alert">{{ errore }}</p>
            <p v-else-if="!prossimiDibattiti.length" class="stato" role="status">Nessun dibattito aperto al momento</p>
            <lista-dibattiti v-else :dibattiti="prossimiDibattiti" ridotta/> 
            <router-link to="/dibattiti">Tutti i dibattiti</router-link>
        </section>

        <section ref="come">
            <h2>Come funziona</h2>
            <ol>
                <li v-for="p in passi" :key="p.titolo">
                    <h3>{{p.titolo}}</h3>
                    <p>{{p.descr}}</p>
                </li>
            </ol>
        </section>

        <section ref="regole">
            <h2>Regolamento</h2>
            <details v-for="r in regole" :key="r.titolo">
                <summary>
                    {{r.titolo}}
                </summary>
                <p>{{r.testo}}</p>
            </details>

        </section>
    `
}