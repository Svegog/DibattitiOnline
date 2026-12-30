import { richiestaAPI, jsonOptions } from './data.js';

export const auth = Vue.reactive({ utente: null });

export async function ripristinaSessione() {
    auth.utente = await richiestaAPI('sessione');
}

export async function login(email, password) {
    auth.utente = await richiestaAPI('login', jsonOptions('POST', {email, password}));
}

export async function logout() {
    await richiestaAPI('logout', {method: 'POST'});
    auth.utente = null;
}
