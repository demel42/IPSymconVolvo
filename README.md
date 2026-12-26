[![IPS-Version](https://img.shields.io/badge/Symcon_Version-8.2+-red.svg)](https://www.symcon.de/service/dokumentation/entwicklerbereich/sdk-tools/sdk-php/)
![Code](https://img.shields.io/badge/Code-PHP-blue.svg)
[![License](https://img.shields.io/badge/License-CC%20BY--NC--SA%204.0-green.svg)](https://creativecommons.org/licenses/by-nc-sa/4.0/)

## Dokumentation

**Inhaltsverzeichnis**

1. [Funktionsumfang](#1-funktionsumfang)
2. [Voraussetzungen](#2-voraussetzungen)
3. [Installation](#3-installation)
4. [Funktionsreferenz](#4-funktionsreferenz)
5. [Konfiguration](#5-konfiguration)
6. [Anhang](#6-anhang)
7. [Versions-Historie](#7-versions-historie)

## 1. Funktionsumfang

Volvo bietet für bestimmte Modelle eine Kommunikation via Internet/Volvo-Cloud an: ([Volvo Cars API](https://developer.volvocars.com)), diese steht nur für bestimmte Modelle zur Vefügung ([siehe hier](https://developer.volvocars.com/apis/connected-vehicle/v2/overview/#availability)).

Realisiert ist sowohl der Abruf der Daten als auch die relevanten Befehle.

## 2. Voraussetzungen

- Symcon ab Version 8.2

Hinweis: Die Statusvariablen werden ausschließlich vom Modul beschrieben; ein `SetValue()` aus eigenen Skripten auf diese Variablen ist nicht möglich (ab Version 2.0).

## 3. Installation

### a. Installation des Moduls

Im [Module Store](https://www.symcon.de/service/dokumentation/komponenten/verwaltungskonsole/module-store/) ist das Modul unter dem Suchbegriff *Volvo* zu finden.<br>
Alternativ kann das Modul über [Module Control](https://www.symcon.de/service/dokumentation/modulreferenz/module-control/) unter Angabe der URL `https://github.com/demel42/Volvo.git` installiert werden.

### b. Einrichtung in IPS

## 4. Funktionsreferenz

`Volvo_StartClimatization(integer $InstanceID)`<br>
Startet die Klimatisierung

`Volvo_StopClimatization(integer $InstanceID)`<br>
Stoppt eine laufende Klimatisierung

`Volvo_LockDoors(integer $InstanceID)`<br>
Versperrt die Türen

`Volvo_UnlockDoors(integer $InstanceID)`<br>
Entsperrt die Türen

## 5. Konfiguration

### a. VolvoIO

#### Einstellungen

| Eigenschaft             | Typ     | Standardwert | Beschreibung |
| :---------------------- | :------ | :----------- | :----------- |
| Instanz deaktivieren    | boolean | false        | Instanz temporär deaktivieren |
|                         |         |              | |
| Verbindugstyp           | integer | 0            | Auswahl der Art der Verbindung (**OAuth** oder **Developer**) |
|                         |         |              | |
| - nur bei _Developer_ - |         |              | |
| Benutzername            | string  |              | Volvo-Konto: Benutzerkennung |
| Passwort                | string  |              | Volvo-Konto: Passwort; verdeckt, mit _einblenden_ lesbar |
| VCC API Key             | string  |              | Schlüssel der Volvo-API Application; verdeckt, mit _einblenden_ lesbar |
| Region der Volvo ID     | string  | local        | _Europa und übrige Länder_ (`local`) oder _Amerika_ (`federated`); wird bei der Anmeldung abgefragt |
|                         |         |              | |
| - Protokollierung und Debug - | |              | |
| Daten der API-Aufrufe sammeln | boolean | true   | Statistik der API-Aufrufe (Anzeige/Löschen direkt darunter) |

Geheimnisse (Tokens, Passwörter, Codes) werden im Debug ausgeblendet; im Panel _Protokollierung und Debug_ lassen sie sich für eine begrenzte Zeit einblenden. Dort stehen auch die Schaltflächen „Modul-Informationen“ und „Ressourcenverbrauch“ (IO und Fahrzeug).

**Hinweis: die Anmeldung via Symcon Connect funktioniert zur Zeit noch nicht!**

#### Aktionen

| Bezeichnung   | Beschreibung |
| :------------ | :----------- |
| Anmeldung mit Code durchführen | _[1]_ |
| Bei Volvo anmelden | _[2]_ |
| Zugang prüfen | Prüft, ob die Angaben korrekt sind |
| Experten-Bereich | Token löschen |

_[1]_: die Methode gilt für die Anmeldung bei dem [Volvo-Entwicklerkonto](https://developer.volvocars.com) mit dem *VCC API key* der eigenen *API application*. Hier wir nach Anforderung ein OTP (ein Code) an die im Konto hinterlegten Mailadresse geschickt, mitbdem die Anmeldung bestätigt wird.
Die Anmeldung läuft seit dem 26.10.2026 über den öffentlichen Client der Volvo Cars App (Authorization Code mit PKCE, Tokens per DPoP an einen eigenen Schlüssel gebunden). Dafür wird die PHP-Erweiterung *openssl* benötigt. Nach dem Update ist einmalig eine neue Anmeldung nötig. Die Lebensdauer des Refresh-Tokens ist nicht dokumentiert; läuft die Anmeldung ab, geht die Instanz auf *nicht angemeldet* und die Anmeldung mit Code muss wiederholt werden.
_[2]_: die Methode ist für die Anmeldung via Symcon Connect

### b. VolvoConfig

keine Einstellungen

#### Aktionen

| Bezeichnung      | Beschreibung |
| :--------------- | :----------- |
| Modul-Informationen, Ressourcenverbrauch | Panel _Protokollierung und Debug_ |

### c. VolvoVehicle

#### Einstellungen

| Eigenschaft               | Typ     | Standardwert | Beschreibung |
| :------------------------ | :------ | :----------- | :----------- |
| Instanz deaktivieren      | boolean | false        | Instanz temporär deaktivieren |
|                           |         |              | |
| Fahrgestellnummer         |         |              | wird vom Konfigurator gesetzt |
| Antriebsart               |         |              | wird vom Konfigurator gesetzt |
|                           |         |              | |
| Aktualisierungsintervall  | integer | 60           | Aktualisierungsintervall in Minuten |
|                           |         |              | |
| Darstellungen statt Variablenprofilen | boolean | _[1]_ | Darstellungen statt Variablenprofilen verwenden (ab Symcon 9.0) _[1]_ |
|                           |         |              | |
| - Protokollierung und Debug - | |              | |
| Meldung bei inaktivem Gateway | boolean | true     | Meldung im Log, wenn das Gateway (VolvoIO) nicht aktiv ist |

_[1]_: Darstellungen statt Variablenprofilen<br>
Die Variablen erhalten statt der Variablenprofile des Moduls (`Volvo.*`) Darstellungen (_Wertanzeige_ mit Einheit, Nachkommastellen und ggf. Texten; die Befehls-Variablen als _Aufzählung_, solange das Fahrzeug den Befehl anbietet).
Bei Darstellungen legt das Modul keine Variablenprofile an; vorhandene bleiben erhalten und lassen sich im Experten-Bereich mit „Nicht mehr benutzte Variablenprofile löschen“ entfernen (nur Profile, die keine Variable mehr verwendet; Verwendung z. B. in Skripten wird nicht geprüft).
Voreinstellung: bei einer neu angelegten Instanz Darstellungen, bei bestehenden Instanzen weiterhin Variablenprofile. Eine eigene Darstellung bzw. ein eigenes Profil an einer Variable hat Vorrang. Unter Symcon < 9.0 ist die Einstellung nicht sichtbar.

#### Aktionen

| Bezeichnung                | Beschreibung |
| :------------------------- | :----------- |
| Aktualisere Status         | Daten abrufen |
| Experten-Bereich           | Variablenprofile erneut einrichten bzw. nicht mehr benutzte löschen |

### Variablenprofile

Es werden folgende Variablenprofile angelegt (nur ohne Darstellungen, siehe _[1]_ bei VolvoVehicle):
* Boolean<br>
Volvo.Failure

* Integer<br>
Volvo.Altitude,
Volvo.CentralLockState,
Volvo.ChargingState,
Volvo.ConnectionState,
Volvo.DoorState,
Volvo.EngineState,
Volvo.Heading,
Volvo.Mileage,
Volvo.Minutes,
Volvo.TriggerCommand,
Volvo.TyreState,
Volvo.WindowState

* Float<br>
Volvo.BatteryCapacity,
Volvo.BatteryChargeLevel,
Volvo.Distance,
Volvo.EnergyConsumption,
Volvo.FuelAmount,
Volvo.FuelConsumption,
Volvo.Location,
Volvo.Range,
Volvo.Speed

## 6. Anhang

### GUIDs
- Modul: `{2563E223-0FDC-DE40-C61F-4EB9A2638993}`
- Instanzen:
  - VolvoIO: `{E730BFFA-6E1F-F615-D1B3-4D43A13B7285}`
  - VolvoConfig: `{4905DEEC-2A8D-74B6-138E-020C46999674}`
  - VolvoVehicle: `{6C6B7979-37AA-69B7-2E19-7E10D92A97E3}`
- Nachrichten:
    - `{76557D1D-4782-3FBA-81C8-78494D4B6908}`: an VolvoConfig, VolvoDevice
    - `{83DF672B-CA66-5372-A632-E9A5406332A7}`: an VolvoIO

### Quellen

## 7. Versions-Historie

Siehe [CHANGELOG.md](CHANGELOG.md).
