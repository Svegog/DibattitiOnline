export async function richiestaAPI(path, options = {}) {
    const risposta = await fetch('./api/' + path, { cache: 'no-store', ...options });
    if (risposta.status === 204) {
        return null;
    }
    const dati = await risposta.json();
    if (!risposta.ok) {
        const errore = new Error(dati.errore || 'Errore HTTP: ' + risposta.status);
        errore.status = risposta.status;
        throw errore;
    }
    return dati;
}

export function jsonOptions(method, dati) {
    return {
        method,
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify(dati)
    };
}

// "2026-12-18T17:30:00" -> "venerdì 18 dicembre 2026, 17:30"
export function formattaData(dataISO) {
    const d = new Date(dataISO); // Il replace serve per convertire la data dal formato di mySql a ISO
    return d.toLocaleDateString('it-IT', { weekday: 'long', day: 'numeric', month: 'long', year: 'numeric' })
        + ', ' + d.toLocaleTimeString('it-IT', { hour: '2-digit', minute: '2-digit' });
}

// Adapter dalle colonne del DB ai campi usati dalle viste.
// Campi che le viste e SchedaDibattito si aspettano:
//   id, titolo, descrizione, tema,
//   dataISO         stringa "AAAA-MM-GGTHH:MM:SS" (datadibattito)
//   sede         nome della sede
//   tipo         'generale' | 'specifico'
//   corsi        array di nomi dei corsi ammessi (vuoto se generale)
//   posti        2 | 4 | 6 | 8  (metà pro, metà contro)
//   nIscrittiPro, nIscrittiContro   numeri
//   stato        'in_attesa' | 'aperto' | 'completo' | 'concluso' | 'rifiutato' | 'cancellato'
//   organizzatore   nome e cognome
export function adattaDibattito(d) {
    return {
        id: Number(d.iddibattito),
        titolo: d.titolodibattito,
        descrizione: d.descrizionedibattito,
        tema: d.temadibattito,
        tipo: d.tipodibattito,
        corsi: d.corsi ? d.corsi.split(',') : [],
        dataISO: d.datadibattito.replace(' ', 'T'),
        sede: d.nomesede,
        posti: Number(d.postidibattito),
        nIscrittiPro: Number(d.nIscrittiPro),
        nIscrittiContro: Number(d.nIscrittiContro),
        stato: d.statodibattito,
        organizzatore: d.organizzatore
    };
}


export async function caricaDibattiti() {
    return (await richiestaAPI('dibattiti')).map(adattaDibattito);
}

export async function caricaDibattito(id) {
    try {
        return adattaDibattito(await richiestaAPI('dibattiti/' + id));
    } catch (e) {
        if (e.status === 404) {
            return null;
        }
        throw e;
    }
}