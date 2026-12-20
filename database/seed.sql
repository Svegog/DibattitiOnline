-- TOFORSEDO: aggiungerne altri
INSERT INTO `corso` (`idcorso`, `nomecorso`) VALUES
(1, 'Ingegneria e Scienze Informatiche'),
(2, 'Economia e Management'),
(3, 'Giurisprudenza');

ALTER TABLE `corso`
  MODIFY `idcorso` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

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