SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0;
SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0;
SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='ONLY_FULL_GROUP_BY,STRICT_TRANS_TABLES,NO_ZERO_IN_DATE,NO_ZERO_DATE,ERROR_FOR_DIVISION_BY_ZERO,NO_ENGINE_SUBSTITUTION';

CREATE SCHEMA IF NOT EXISTS `dibattiti` DEFAULT CHARACTER SET utf8mb4 ;
USE `dibattiti` ;

CREATE TABLE IF NOT EXISTS `dibattiti`.`corso` (
  `idcorso` INT NOT NULL AUTO_INCREMENT,
  `nomecorso` VARCHAR(100) NOT NULL,
  PRIMARY KEY (`idcorso`))
ENGINE = InnoDB;

CREATE TABLE IF NOT EXISTS `dibattiti`.`sede` (
  `idsede` INT NOT NULL AUTO_INCREMENT,
  `nomesede` VARCHAR(100) NOT NULL,
  PRIMARY KEY (`idsede`))
ENGINE = InnoDB;

CREATE TABLE IF NOT EXISTS `dibattiti`.`utente` (
  `idutente` INT NOT NULL AUTO_INCREMENT,
  `email` VARCHAR(100) NOT NULL,
  `password` VARCHAR(255) NOT NULL,
  `nome` VARCHAR(45) NOT NULL,
  `cognome` VARCHAR(45) NOT NULL,
  `matricola` VARCHAR(20) NOT NULL,
  `corso` INT NULL,
  `ruolo` ENUM('organizzatore', 'partecipante', 'admin') NOT NULL DEFAULT 'partecipante',
  `attivo` TINYINT NOT NULL DEFAULT 1,
  PRIMARY KEY (`idutente`),
  UNIQUE INDEX `email_UNIQUE` (`email` ASC),
  UNIQUE INDEX `matricola_UNIQUE` (`matricola` ASC),
  INDEX `fk_utente_corso_idx` (`corso` ASC),
  CONSTRAINT `fk_utente_corso`
    FOREIGN KEY (`corso`)
    REFERENCES `dibattiti`.`corso` (`idcorso`)
    ON DELETE NO ACTION
    ON UPDATE NO ACTION)
ENGINE = InnoDB;

CREATE TABLE IF NOT EXISTS `dibattiti`.`dibattito` (
  `iddibattito` INT NOT NULL AUTO_INCREMENT,
  `titolodibattito` VARCHAR(100) NOT NULL,
  `descrizionedibattito` TEXT NOT NULL,
  `temadibattito` VARCHAR(255) NOT NULL,
  `datadibattito` DATETIME NOT NULL,
  `sede` INT NOT NULL,
  `tipodibattito` ENUM('generale', 'specifico') NOT NULL DEFAULT 'generale',
  `postidibattito` TINYINT NOT NULL,
  `statodibattito` ENUM('in_attesa', 'aperto', 'completo', 'concluso', 'rifiutato', 'cancellato') NOT NULL DEFAULT 'in_attesa',
  `organizzatore` INT NOT NULL,
  PRIMARY KEY (`iddibattito`),
  INDEX `fk_dibattito_sede_idx` (`sede` ASC),
  INDEX `fk_dibattito_utente_idx` (`organizzatore` ASC),
  CONSTRAINT `chk_postidibattito` CHECK (`postidibattito` IN (2, 4, 6, 8)),
  CONSTRAINT `fk_dibattito_sede`
    FOREIGN KEY (`sede`)
    REFERENCES `dibattiti`.`sede` (`idsede`)
    ON DELETE NO ACTION
    ON UPDATE NO ACTION,
  CONSTRAINT `fk_dibattito_utente`
    FOREIGN KEY (`organizzatore`)
    REFERENCES `dibattiti`.`utente` (`idutente`)
    ON DELETE NO ACTION
    ON UPDATE NO ACTION)
ENGINE = InnoDB;

CREATE TABLE IF NOT EXISTS `dibattiti`.`dibattito_ha_corso` (
  `dibattito` INT NOT NULL,
  `corso` INT NOT NULL,
  PRIMARY KEY (`dibattito`, `corso`),
  INDEX `fk_dibattito_ha_corso_corso_idx` (`corso` ASC),
  CONSTRAINT `fk_dibattito_ha_corso_dibattito`
    FOREIGN KEY (`dibattito`)
    REFERENCES `dibattiti`.`dibattito` (`iddibattito`)
    ON DELETE NO ACTION
    ON UPDATE NO ACTION,
  CONSTRAINT `fk_dibattito_ha_corso_corso`
    FOREIGN KEY (`corso`)
    REFERENCES `dibattiti`.`corso` (`idcorso`)
    ON DELETE NO ACTION
    ON UPDATE NO ACTION)
ENGINE = InnoDB;

CREATE TABLE IF NOT EXISTS `dibattiti`.`iscrizione` (
  `dibattito` INT NOT NULL,
  `utente` INT NOT NULL,
  `schieramento` ENUM('pro', 'contro') NOT NULL,
  `dataiscrizione` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`dibattito`, `utente`),
  INDEX `fk_iscrizione_utente_idx` (`utente` ASC),
  CONSTRAINT `fk_iscrizione_dibattito`
    FOREIGN KEY (`dibattito`)
    REFERENCES `dibattiti`.`dibattito` (`iddibattito`)
    ON DELETE NO ACTION
    ON UPDATE NO ACTION,
  CONSTRAINT `fk_iscrizione_utente`
    FOREIGN KEY (`utente`)
    REFERENCES `dibattiti`.`utente` (`idutente`)
    ON DELETE NO ACTION
    ON UPDATE NO ACTION)
ENGINE = InnoDB;

SET SQL_MODE=@OLD_SQL_MODE;
SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS;
SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS;

-- Le chat di allenamento abbiamo deciso di non salvarle: vivono nella sessione PHP.