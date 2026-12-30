#!/usr/bin/php
<?php

// EcommerceMyAdmin is a PHP CMS based on MvcMyLibrary
//
// Copyright (C) 2009 - 2026  Antonio Gallo (info@laboratoriolibero.com)
// See COPYRIGHT.txt and LICENSE.
//
// This file is part of EcommerceMyAdmin
//
// EcommerceMyAdmin is free software: you can redistribute it and/or modify
// it under the terms of the GNU General Public License as published by
// the Free Software Foundation, either version 3 of the License, or
// (at your option) any later version.
//
// EcommerceMyAdmin is distributed in the hope that it will be useful,
// but WITHOUT ANY WARRANTY; without even the implied warranty of
// MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
// GNU General Public License for more details.
//
// You should have received a copy of the GNU General Public License
// along with EcommerceMyAdmin.  If not, see <http://www.gnu.org/licenses/>.

ini_set("memory_limit","-1");

define('APP_CONSOLE', true);
define('EG','allowed');

$options = getopt(null, array(
	"azione::",
	"query::",
	"secondi::",
	"email::",
	"blocca::",
	"giorni::",
	"numero_ip_stessa_rete::",
	"forza_solo_check_rete::",
	"forza_solo_check_bot::",
	"limit::",
	"nazioni::",
	"numero::",
	"ip_whitelist::",
	"rete_whitelist::",
	"ore::",
	"throttle::",
	"ip::",
	"write_log::",
));

$default = array(
);

$params = array_merge($default, $options);

require_once(dirname(__FILE__) . "/../../index.php");

ImpostazioniModel::init();
VariabiliModel::ottieniVariabili();
Domain::setPathFromAdmin();

Files_Log::$logFolder = LIBRARY."/Logs";

if (!isset($params["azione"]))
{
	echo "si prega di selezionare un'azione con l'istruzione --azione=\"<azione>\" \n";
	die();
}

$log = Files_Log::getInstance("log_monitoring");

if ($params["azione"] == "check-numero-query")
{
	$query = $params["query"] ?? 10000;
	$secondi = $params["secondi"] ?? 60;
	$mail = isset($params["email"]) ? true : false;
	$blocca = isset($params["blocca"]) ? true : false;
	$numero_ip_stessa_rete = $params["numero_ip_stessa_rete"] ?? 30;
	$forza_solo_check_rete = isset($params["forza_solo_check_rete"]) ? true : false;
	$forza_solo_check_bot = isset($params["forza_solo_check_bot"]) ? true : false;
	$throttle = isset($params["throttle"]) ? true : false;
	$testoThrottle = $throttle ? "Throttle: " : "";
	
	$log->writeString($testoThrottle. "INIZIO CHECK NUMERO QUERY");
	
	$conteggio = ConteggioqueryModel::numeroQuery($query, $secondi, $numero_ip_stessa_rete, $forza_solo_check_rete, $forza_solo_check_bot);
	
	arsort($conteggio);
	
	if (!empty($conteggio) && $mail)
		MailordiniModel::inviaMailLog($testoThrottle. "Superato il limite di $query query negli ultimi $secondi secondi", "<pre>".json_encode($conteggio,JSON_PRETTY_PRINT)."</pre>", "LIMITE QUERY");
	
	if (!empty($conteggio))
	{
		$log->writeString("IP\n".json_encode($conteggio,JSON_PRETTY_PRINT));
		
		print_r($conteggio);
	}
	
	if (!empty($conteggio) && $blocca)
	{
		Shield::blockIps($conteggio, $secondi);
		
		LogtecniciModel::aggiungiMolti("LIMITE QUERY", "Superato il limite di $query query negli ultimi $secondi secondi", $conteggio);
		
		$log->writeString("Gli IP sono stati bloccati");
	}
	
	if (!empty($conteggio) && $throttle)
	{
		Shield::throttleIps($conteggio, $secondi);
		
		LogtecniciModel::aggiungiMolti("THROTTLE QUERY", "Throttle: superato il limite di $query query negli ultimi $secondi secondi", $conteggio);
		
		$log->writeString("Gli IP sono stati messi in wait");
	}
	
	Shield::freeTempIps($log);
	Shield::freeThrottleIps($log);
	
	$log->writeString($testoThrottle. "FINE CHECK NUMERO QUERY");
}

if ($params["azione"] == "check-numero-query-ddos")
{
	$log->writeString("INIZIO CHECK NUMERO QUERY DDOS");
	
	$query = $params["query"] ?? 20000;
	$secondi = $params["secondi"] ?? 60;
	$mail = isset($params["email"]) ? $params["email"] : "";
	$blocca = isset($params["blocca"]) ? true : false;
	$writeLog = isset($params["write_log"]) ? (bool)$params["write_log"] : false;
	
	$conteggio = ConteggioqueryModel::numeroQueryGlobali($query, $secondi);
	
	if (!empty($conteggio) && $mail && !Shield::CapctaDDOSFolderAlreadyPresent())
		MailordiniModel::inviaMailLog("DDOS: Superato il limite di $query query negli ultimi $secondi secondi. Creati captcha anti DDOS.", "<pre>".json_encode($conteggio,JSON_PRETTY_PRINT)."</pre>", "LIMITE QUERY");
	
	if (!empty($conteggio))
	{
		$log->writeString("IP\n".json_encode($conteggio,JSON_PRETTY_PRINT));
		
		print_r($conteggio);
	}
	
	if (!empty($conteggio) && $blocca && !Shield::CapctaDDOSFolderAlreadyPresent())
	{
		Shield::creaCapctaDDOS(120);
		
		$log->writeString("È stato attivato il sistema anti DDOS");
	}
	
	$logPathFile = LIBRARY."/Logs/total_queries.log";
	
	if (is_file($logPathFile))
		unlink($logPathFile);
	
	if ($writeLog && !empty($conteggio))
		FilePutContentsAtomic(LIBRARY."/Logs/total_queries.log", json_encode($conteggio));
	
	Shield::freeDDOSAttack();
	
	$log->writeString("FINE CHECK NUMERO QUERY DDOS");
}

if ($params["azione"] == "check-numero-attacchi")
{
	$log->writeString("INIZIO CHECK NUMERO ATTACCHI");
	
	$query = $params["query"] ?? 10000;
	$secondi = $params["secondi"] ?? 60;
	$mail = isset($params["email"]) ? true : false;
	$blocca = isset($params["blocca"]) ? true : false;
	$numero_ip_stessa_rete = $params["numero_ip_stessa_rete"] ?? 30;
	
	$conteggio = ConteggioqueryModel::numeroAttacchi($query, $secondi, $numero_ip_stessa_rete);
	
	arsort($conteggio);
	
	if (!empty($conteggio) && $mail)
		MailordiniModel::inviaMailLog("Superato il limite di $query attacchi negli ultimi $secondi secondi", "<pre>".json_encode($conteggio,JSON_PRETTY_PRINT)."</pre>", "LIMITE QUERY");
	
	if (!empty($conteggio))
	{
		$log->writeString("IP\n".json_encode($conteggio,JSON_PRETTY_PRINT));
		
		print_r($conteggio);
	}
	
	if (!empty($conteggio) && $blocca)
	{
		Shield::blockIps($conteggio, $secondi);
		
		LogtecniciModel::aggiungiMolti("LIMITE ATTACCHI", "Superato il limite di $query attacchi negli ultimi $secondi secondi", $conteggio);
		
		$log->writeString("Gli IP sono stati bloccati");
	}
	
	Shield::freeTempIps($log);
	
	$log->writeString("FINE CHECK NUMERO ATTACCHI");
}

if ($params["azione"] == "check-numero-query-bot")
{
	$log->writeString("INIZIO CHECK NUMERO QUERY");
	
	$query = $params["query"] ?? 10000;
	$secondi = $params["secondi"] ?? 60;
	
	$conteggio = ConteggioqueryModel::numeroQueryBot($query, $secondi);
	
	arsort($conteggio);
	
	if (!empty($conteggio))
	{
		$log->writeString("IP\n".json_encode($conteggio,JSON_PRETTY_PRINT));
		
		print_r($conteggio);
	}
	
	$log->writeString("FINE CHECK NUMERO QUERY");
}

if ($params["azione"] == "check-numero-query-network")
{
	$log->writeString("INIZIO CHECK NUMERO QUERY NETWORK");
	
	$query = $params["query"] ?? 10000;
	$secondi = $params["secondi"] ?? 60;
	$mail = isset($params["email"]) ? true : false;
	
	$conteggio = ConteggioqueryModel::numeroQueryNetwork($query, $secondi);
	
	arsort($conteggio);
	
	if (!empty($conteggio) && $mail)
		MailordiniModel::inviaMailLog("Superato il limite di $query query negli ultimi $secondi secondi", "<pre>".json_encode($conteggio,JSON_PRETTY_PRINT)."</pre>", "LIMITE QUERY");
	
	if (!empty($conteggio))
	{
		$log->writeString("IP\n".json_encode($conteggio,JSON_PRETTY_PRINT));
		
		print_r($conteggio);
	}
	
	Shield::freeTempIps($log);
	
	$log->writeString("FINE CHECK NUMERO QUERY NETWORK");
}

if ($params["azione"] == "check-numero-query-nazione")
{
	$log->writeString("INIZIO CHECK NUMERO QUERY NAZIONE");
	
	$query = $params["query"] ?? 10000;
	$secondi = $params["secondi"] ?? 60;
	$mail = isset($params["email"]) ? true : false;
	
	$conteggio = ConteggioqueryModel::numeroQueryNazione($query, $secondi);
	
	arsort($conteggio);
	
	if (!empty($conteggio) && $mail)
		MailordiniModel::inviaMailLog("Superato il limite di $query query negli ultimi $secondi secondi", "<pre>".json_encode($conteggio,JSON_PRETTY_PRINT)."</pre>", "LIMITE QUERY");
	
	if (!empty($conteggio))
	{
		$log->writeString("IP\n".json_encode($conteggio,JSON_PRETTY_PRINT));
		
		print_r($conteggio);
	}
	
	Shield::freeTempIps($log);
	
	$log->writeString("FINE CHECK NUMERO QUERY NAZIONE");
}

if ($params["azione"] == "check-numero-query-ip-nazioni")
{
	$log->writeString("INIZIO BLOCCO IP NAZIONI");
	
	if (isset($params["nazioni"]))
	{
		$secondi = $params["secondi"] ?? 60;
		$nazioniArray = explode(",", $params["nazioni"]);
		$blocca = isset($params["blocca"]) ? true : false;
		
		$conteggio = ConteggioqueryModel::ipNazioni($secondi, $nazioniArray);
		
		if (!empty($conteggio))
		{
			$log->writeString("IP\n".json_encode($conteggio,JSON_PRETTY_PRINT));
			
			print_r($conteggio);
		}
		
		if (!empty($conteggio) && $blocca)
		{
			Shield::blockIps($conteggio, $secondi);
			
			$log->writeString("Gli IP sono stati bloccati");
		}
	}
	
	Shield::freeTempIps($log);
	
	$log->writeString("FINE BLOCCO IP NAZIONI");
}

if ($params["azione"] == "svuota-query")
{
	$log->writeString("INIZIO ELIMINAZIONE CONTEGGIO VECCHIE QUERY");
	
	if (isset($params["giorni"]))
		ConteggioqueryModel::svuotaConteggioQueryPiuVecchioDiGiorni((int)$params["giorni"]);
	else if (isset($params["ore"]))
		ConteggioqueryModel::svuotaConteggioQueryPiuVecchioDiOre((int)$params["ore"]);
	
	$log->writeString("FINE ELIMINAZIONE CONTEGGIO VECCHIE QUERY");
}

if ($params["azione"] == "geolocalizza")
{
	$log->writeString("INIZIO GEOLOCALIZZAZIONE");
	
	$secondi = $params["secondi"] ?? 60;
	$limit = $params["limit"] ?? 100;
	
	ConteggioqueryModel::geolocalizzaIp($secondi, $limit);
	
	$log->writeString("FINE GEOLOCALIZZAZIONE");
}

// Crea la cartella con le immagini captcha anti DDOS
if ($params["azione"] == "crea-captcha-ddos")
{
	$log->writeString("INIZIO CREAZIONE CAPTCHA");
	
	$numero = $params["numero"] ?? 120;
	
	Shield::creaCapctaDDOS($numero);
	
	$log->writeString("FINE CREAZIONE CAPTCHA");
}

// Elimina la cartella con le immagini captcha anti DDOS
if ($params["azione"] == "elimina-captcha-ddos")
{
	$log->writeString("INIZIO ELIMINAZIONE CAPTCHA");
	
	Shield::eliminaCapctaDDOS();
	
	$log->writeString("FINE ELIMINAZIONE CAPTCHA");
}

// Ottieni gli IP dei BOT
if ($params["azione"] == "ottieni-ip-bot")
{
	$log->writeString("INIZIO GET IP BOT");
	
	IpfilterModel::loadIpBot($log);
	
	$log->writeString("FINE GET IP BOT");
}

// Aggiungi in whitelist
if ($params["azione"] == "aggiungi-in-whitelist" && isset($params["ip_whitelist"]) && isset($params["rete_whitelist"]))
{
	$log->writeString("INIZIO AGGIUNTA IN WHITELIST");
	
	IpfilterModel::aggiungiInWhitelist($params["ip_whitelist"], $params["rete_whitelist"], $log);
	
	$log->writeString("FINE AGGIUNTA IN WHITELIST");
}

// Rimuovi da whitelist
if ($params["azione"] == "rimuovi-da-whitelist" && isset($params["ip_whitelist"]) && isset($params["rete_whitelist"]))
{
	$log->writeString("INIZIO RIMOZIONE DA WHITELIST");
	
	IpfilterModel::rimuoviDaWhitelist($params["ip_whitelist"], $params["rete_whitelist"], $log);
	
	$log->writeString("FINE RIMOZIONE DA WHITELIST");
}

// Scarica IP MMDB
if ($params["azione"] == "scarica-mmdb")
{
	$log->writeString("INIZIO SCARICAMENTO MMDB");
	
	GeolocatorModel::downloadMMDB($log);
	
	$log->writeString("FINE SCARICAMENTO MMDB");
}

// Ottieni nazione da IP
if ($params["azione"] == "get-country-from-ip")
{
	$log->writeString("INIZIO GET COUNTRY FROM IP");
	
	if (!isset($params["ip"]))
	{
		echo "si prega di indicare un IP l'istruzione --ip=\"<IP>\" \n";
		die();
	}
	
	echo GeolocatorModel::getCountryFromIpMMDB($params["ip"]);
	
	$log->writeString("FINE GET COUNTRY FROM IP");
}