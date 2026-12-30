-- TOFORSEDO: aggiungerne altri
INSERT INTO `corso` (`idcorso`, `nomecorso`) VALUES
(1, 'Ingegneria e Scienze Informatiche'),
(2, 'Economia e Management'),
(3, 'Giurisprudenza'),
(4, 'Lettere Moderne'),
(5, 'Lettere Classiche'),
(6, 'Sociologia');

ALTER TABLE `corso`
  MODIFY `idcorso` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

INSERT INTO `sede` (`idsede`, `nomesede`) VALUES
(1, 'Aula 2.1'),
(2, 'Aula 3.4'),
(3, 'Aula Magna');

ALTER TABLE `sede`
  MODIFY `idsede` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

INSERT INTO `utente` (`idutente`, `email`, `password`, `nome`, `cognome`, `matricola`, `corso`, `ruolo`, `attivo`) VALUES
(1, 'mario.rossi@studio.tecw.it', '$2y$10$Sc2rZIeMTImSPjvtW2u14u4crUWf63NH4vC4u6KlbD/j4BYbaNdLe', 'Mario', 'Rossi', '0000000001', 1, 'organizzatore', 1),
(2, 'giulia.bianchi@studio.tecw.it', '$2y$10$Sc2rZIeMTImSPjvtW2u14u4crUWf63NH4vC4u6KlbD/j4BYbaNdLe', 'Giulia', 'Bianchi', '0000000002', 2, 'organizzatore', 1),
(3, 'luca.verdi@studio.tecw.it', '$2y$10$Sc2rZIeMTImSPjvtW2u14u4crUWf63NH4vC4u6KlbD/j4BYbaNdLe', 'Luca', 'Verdi', '0000000003', 1, 'partecipante', 1),
(4, 'sara.neri@studio.tecw.it', '$2y$10$Sc2rZIeMTImSPjvtW2u14u4crUWf63NH4vC4u6KlbD/j4BYbaNdLe', 'Sara', 'Neri', '0000000004', 3, 'partecipante', 1),
(5, 'anna.gialli@studio.tecw.it', '$2y$10$Sc2rZIeMTImSPjvtW2u14u4crUWf63NH4vC4u6KlbD/j4BYbaNdLe', 'Anna', 'Gialli', '0000000005', 1, 'admin', 1),
(6, 'paolo.blu@studio.tecw.it', '$2y$10$Sc2rZIeMTImSPjvtW2u14u4crUWf63NH4vC4u6KlbD/j4BYbaNdLe', 'Paolo', 'Blu', '0000000006', 2, 'admin', 1);

ALTER TABLE `utente`
  MODIFY `idutente` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

-- dibattiti di prova
INSERT INTO `dibattito` (`iddibattito`, `titolodibattito`, `descrizionedibattito`, `temadibattito`, `datadibattito`, `sede`, `tipodibattito`, `postidibattito`, `statodibattito`, `organizzatore`) VALUES
(1, 'Il voto a 16 anni', 'Abbassare l''età del voto rende la democrazia più rappresentativa?', 'Politica e giovani', '2027-02-10 17:30:00', 3, 'generale', 4, 'aperto', 1),
(2, 'L''IA negli esami universitari', 'Gli studenti dovrebbero poter usare l''IA durante gli esami?', 'Tecnologia e istruzione', '2027-02-18 16:00:00', 1, 'specifico', 6, 'aperto', 2),
(3, 'La settimana lavorativa di quattro giorni', 'Lavorare meno giorni a parità di stipendio conviene a tutti?', 'Lavoro ed economia', '2027-03-04 17:00:00', 2, 'generale', 2, 'completo', 1),
(4, 'Le lezioni registrate per tutti', 'Le lezioni dovrebbero essere sempre disponibili online?', 'Università', '2026-11-20 15:00:00', 1, 'generale', 2, 'concluso', 2),
(5, 'Il numero chiuso all''università', 'L''accesso programmato garantisce la qualità dei corsi?', 'Università', '2027-03-12 17:30:00', 3, 'generale', 8, 'in_attesa', 1),
(6, 'I social network vietati ai minori', 'Un divieto per legge protegge davvero i più giovani?', 'Tecnologia e società', '2027-03-20 16:30:00', 2, 'generale', 4, 'rifiutato', 2),
(7, 'Il ponte sullo Stretto', 'È un investimento utile per il Paese?', 'Infrastrutture', '2027-04-02 17:00:00', 3, 'generale', 4, 'cancellato', 1),
(8, 'Il voto online per le elezioni studentesche', 'Votare da casa aumenta la partecipazione senza rischi per la segretezza del voto?', 'Università e democrazia', '2027-04-15 17:00:00', 1, 'generale', 4, 'aperto', 2),
(9, 'Il latino obbligatorio al liceo', 'Studiare il latino forma ancora il pensiero critico?', 'Scuola e cultura', '2027-04-22 16:00:00', 2, 'specifico', 2, 'aperto', 1);

ALTER TABLE `dibattito`
  MODIFY `iddibattito` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

-- corsi per dibattito specifico
INSERT INTO `dibattito_ha_corso` (`dibattito`, `corso`) VALUES
(2, 1),
(2, 2),
(9, 4),
(9, 5);

INSERT INTO `iscrizione` (`dibattito`, `utente`, `schieramento`) VALUES
(1, 3, 'pro'),
(2, 3, 'contro'),
(3, 3, 'pro'),
(3, 4, 'contro'),
(4, 3, 'contro'),
(4, 4, 'pro'),
(8, 3, 'pro'),
(8, 4, 'pro');
