import { formattaData } from "../data.js";

export const ListaDibattiti = {
    props: {
        dibattiti: {type: Array, required:true},
        ridotta: {type: Boolean, default:false}
    },

    methods: {
        formattaData,
        etichettaStato(stato) {
            const etichette = {
                in_attesa: 'In attesa di approvazione',
                aperto: 'Iscrizioni aperte',
                completo: 'Completo',
                concluso: 'Concluso',
                rifiutato: 'Rifiutato',
                cancellato: 'Cancellato'
            };
            return etichette[stato] || stato;
        }
    },
    
    template: `
        <ul role="list">
            <li v-for="d in dibattiti" :key="d.id">
                <article>
                    <h3>{{ d.titolo }}</h3>

                    <p><time :datetime="d.dataISO">{{ formattaData(d.dataISO) }}</time></p>

                    <dl>
                        <dt>Sede</dt>
                        <dd>{{ d.sede }}</dd>

                        <dt>Posti occupati</dt>
                        <dd>{{ d.nIscrittiPro + d.nIscrittiContro }} su {{ d.posti }}</dd>

                        <template v-if="!ridotta">
                            <dt>Tema</dt>
                            <dd>{{ d.tema }}</dd>

                            <dt>A favore</dt>
                            <dd>{{ d.nIscrittiPro }} iscritto/i su {{ d.posti / 2 }} posti</dd>

                            <dt>Contro</dt>
                            <dd>{{ d.nIscrittiContro }} iscritto/i su {{ d.posti / 2 }} posti</dd>

                            <dt>Aperto a</dt>
                            <dd v-if="d.tipo === 'generale'">Tutti i corsi</dd>
                            <dd v-else>{{ d.corsi.join(', ') }}</dd>

                            <dt>Organizzatore</dt>
                            <dd>{{ d.organizzatore }}</dd>

                            <dt>Stato</dt>
                            <dd>{{ etichettaStato(d.stato) }}</dd>
                        </template>
                    </dl>

                    <p v-if="!ridotta">{{ d.descrizione }}</p>

                    <router-link :to="'/dibattiti/' + d.id">Dettagli</router-link>
                </article>
            </li>
        </ul>
    `
}