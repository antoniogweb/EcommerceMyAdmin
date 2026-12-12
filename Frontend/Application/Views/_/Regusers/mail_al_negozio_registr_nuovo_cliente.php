<?php if (!defined('EG')) die('Direct access not allowed!'); ?>

<p>
<?php if ($this->registrazioneAgente) { ?>
<?php echo gtextPlain("Un agente si è registrato nel vostro sito web.");?><br />
<?php echo gtextPlain("Potete assegnare all'agente dei <b>codici coupon</b> dal pannello admin.");?><br />
<?php echo gtextPlain("Ecco i suoi dati:");?>
<?php } else { ?>
<?php echo gtextPlain("Un cliente si è registrato nel vostro sito web. Ecco i suoi dati:");?>
<?php } ?>
</p>

<?php if (v("gruppi_inseriti_da_approvare_alla_registrazione")) { ?>
<p><?php echo gtextPlain("Può approvare il cliente nell'area admin, sotto la voce di menù E-commerce > Clienti > Da approvare."); ?></p>
<?php } ?>

USERNAME: <b><?php echo $clean["username"];?></b><br />
<?php if (strcmp($datiCliente["tipo_cliente"],"azienda") === 0) { ?>
<?php echo gtextPlain("RAGIONE SOCIALE");?>: <b><?php echo $datiCliente["ragione_sociale"];?></b><br />
<?php } ?>
<?php if (strcmp($datiCliente["tipo_cliente"],"privato") === 0 || strcmp($datiCliente["tipo_cliente"],"libero_professionista") === 0 || v("nome_cognome_anche_se_tipo_azienda")) { ?>
<?php echo gtextPlain("NOME");?>: <b><?php echo $datiCliente["nome"];?></b><br />
<?php echo gtextPlain("COGNOME");?>: <b><?php echo $datiCliente["cognome"];?></b><br />
<?php } ?>
<?php if (strcmp($datiCliente["tipo_cliente"],"azienda") === 0 || strcmp($datiCliente["tipo_cliente"],"libero_professionista") === 0) { ?>
<?php echo gtextPlain("PARTITA IVA");?>: <b><?php echo $datiCliente["p_iva"];?></b><br />
<?php } ?>
<?php echo gtextPlain("CODICE FISCALE");?>: <b><?php echo $datiCliente["codice_fiscale"];?></b><br />
<?php echo gtextPlain("INDIRIZZO");?>: <b><?php echo $datiCliente["indirizzo"];?></b><br />
<?php echo gtextPlain("CAP");?>: <b><?php echo $datiCliente["cap"];?></b><br />
<?php echo gtextPlain("NAZIONE");?>: <b><?php echo nomeNazione($datiCliente["nazione"]);?></b><br />
<?php echo gtextPlain("PROVINCIA");?>: <b><?php echo NazioniModel::conProvince($datiCliente["nazione"]) ? ProvinceModel::sFindTitoloDaCodice($datiCliente["provincia"]) : $datiCliente["dprovincia"];?></b><br />
<?php echo gtextPlain("CITTÀ");?>: <b><?php echo $datiCliente["citta"];?></b><br />
<?php echo gtextPlain("TELEFONO");?>: <b><?php echo $datiCliente["telefono"];?></b><br />
<?php echo gtextPlain("EMAIL");?>: <b><?php echo $datiCliente["username"];?></b><br />
<?php echo gtextPlain("PEC");?>: <b><?php echo $datiCliente["pec"];?></b><br />
<?php echo gtextPlain("CODICE DESTINATARIO");?>: <b><?php echo $datiCliente["codice_destinatario"];?></b><br />
<br /><br />

