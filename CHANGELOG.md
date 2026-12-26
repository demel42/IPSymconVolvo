# Versions-Historie

- 2.1.1 @ 26.12.2026 15:52
  - Fix: Abbruch im IO („Return value must be of type string“), wenn eine Abfrage der Cloud scheiterte
  - Änderung: Konfigurator: Schaltflächen _Modul-Informationen_ und _Ressourcenverbrauch_ im neuen Panel „Protokollierung und Debug“ statt im Experten-Bereich; Liste 5 bis 20 Zeilen hoch
  - Fix: Konfigurator: Formular ließ sich nicht öffnen, wenn eine Fahrzeug-Instanz nicht (mehr) zum Konto gehört; dort bei unbekannter Antriebsart ohne den Wert 0
  - Fix: Anzahl der gefundenen Fahrzeuge wurde nicht übersetzt
  - Fix: Übersetzungen: Fensterstatus „Lüftung“ mit eigenem Begriff (vorher wirkte bei Türen und Fenstern nur einer der beiden Werte), „ok“ bei Warnungen und Service einheitlich (vorher doppelte Einträge mit verschiedenen Werten), unbenutzte Einträge entfernt
  - interne Änderungen
    - `curl_close()` entfernt (ohne Wirkung seit PHP 8.0)
    - Antwort-Header über `http_get_last_response_headers()` mit Weiche über die PHP-Version
    - Übersetzungsdateien: eindeutige Gliederungs-Marker (gültiges JSON)
  - update submodule CommonStubs
    - Zuordnung des WebHooks prüfbar, Listen im Formular (Referenzen, Ressourcenverbrauch) 5 bis 20 Zeilen hoch

- 2.1 @ 21.12.2026 11:52
  - Änderung: Konfigurationsformular
    - VCC API Key und Passwort verdeckt, mit Schaltfläche _einblenden_/_ausblenden_ lesbar
    - Felder für Zugangsdaten einheitlich breit
    - „Modul-Informationen“ und „Ressourcenverbrauch“ jetzt im Panel „Protokollierung und Debug“ (IO, Fahrzeug)
  - Änderung: „IP-Symcon Connect“ heißt jetzt „Symcon Connect“
  - update submodule CommonStubs
    - Formular: verdecktes Feld mit _einblenden_/_ausblenden_
    - Formular: Modul-Informationen und Ressourcenverbrauch im Panel „Protokollierung und Debug“
    - Formular: Beschriftung „Geheimnisse wieder ausblenden“

- 2.0 @ 20.12.2026 13:33
  - Änderung: Umstellung auf die Basisklasse `IPSModuleStrict`
    - die Statusvariablen sind schreibgeschützt, `SetValue()` aus eigenen Skripten ist nicht mehr möglich
    - OAuth werden direkt bei Symcon registriert; die bisherigen Einträge in der OAuth-Control werden automatisch entfernt
    - die übergeordnete Instanz wird beim Anlegen über die Konsole vorgeschlagen
  - Änderung: Mindestversion Symcon 8.2
  - interne Änderungen
  - update submodule CommonStubs
    - Unterstützung von `IPSModuleStrict`
    - Hilfsfunktionen für den Datenfluss (HEX-Kodierung bei `IPSModuleStrict`)

- 1.6 @ 18.12.2026 12:04
  - Neu: VolvoVehicle: optional Darstellungen statt Variablenprofilen (ab Symcon 9.0; Voreinstellung bei neuen Instanzen); bei Darstellungen werden keine Variablenprofile mehr angelegt, nicht mehr benutzte lassen sich im Experten-Bereich löschen
  - Neu: VolvoIO: Geheimnisse (Tokens, Passwörter, Codes) werden im Debug ausgeblendet; bei Bedarf zeitweise einblendbar (Panel „Protokollierung und Debug“)
  - Fix: VolvoIO: Anmeldung mit Code: Volvo fragt vor der Anmeldung die Region der Volvo ID ab (neue Einstellung _Region der Volvo ID_, Standard Europa und übrige Länder)
  - Fix: VolvoIO: ein fehlgeschlagener Rückruf bei der Anmeldung über IP-Symcon verwirft eine bestehende Anmeldung nicht mehr
  - Fix: VolvoIO: Log-Meldungen bei der Token-Abfrage reduziert
  - Fix: Dokumentation: Aktualisierungsintervall in Minuten (Standard 60)
  - Änderung: Konfigurationsformular: Panel „Protokollierung und Debug“, Modul-Informationen und Ressourcenverbrauch im Experten-Bereich, Version in der Kopfzeile
  - Änderung: Variablenprofile werden erst beim Übernehmen der Konfiguration angelegt (nur von VolvoVehicle)
  - Änderung: Mindestversion Symcon 8.0
  - Änderung: Versions-Historie aus README.md in CHANGELOG.md verschoben
  - interne Änderungen
    - GitHub-Action (Style-Check) entfernt
  - update submodule CommonStubs
    - Neu: MaskSecrets() zum Ausblenden von Geheimnissen im Debug
    - Neu: GetOAuthState(), CheckOAuthState(), ClearOAuthState()
    - Darstellungen statt Variablenprofilen
    - Formular: Panel „Protokollierung und Debug“, Modul-Informationen als Dialog und auch im Debug
    - CheckVarProfile4Value(): Texte auch ohne angelegtes Variablenprofil (Darstellungen)
    - bestehende Instanzen behalten beim Update die Variablenprofile (über `Migrate()`)

- 1.5 @ 04.11.2026 07:07
  - Fix: Anmeldung nach Abschaltung des Volvo-Clients angepasst (Änderung dankenswerterweise durch @PeterChrisben)

- 1.4 @ 11.05.2026 14:55
  - Fix: Änderung von deprecated php code
  - Fix: Änderung der API bei der Verarbeitung des OTP-Codes im Login nachgeführt
  - Verbesserung: Verbindungstyp "über IP-Symcon" wird als "derzeit nicht funktionsfähig" ausgewiesen
  - Verbesserung: beim Löschen einer Instanz werden die zugehörigen WebOAuth-Einträge ebenfalls gelöscht
  - update submodule CommonStubs

- 1.3 @ 22.10.2025 08:39
  - Fix: Änderungen an der API zum 31.12.2025 nachgeführt ("/energy" nun als "v2" und "/extended-vehicle" in "/connected-vehicle" enthalten)

- 1.2 @ 10.08.2025 20:04
  - Fix: aktuelle API-Version legt Wert auf https (obwohl in den Daten nur http geliefert wird)

- 1.1.3 @ 02.01.2025 14:28
  - Fix: fehlende Übersetzung nachgeführt

- 1.1.2 @ 25.12.2024 11:10
  - Verbesserung: kosmetische Nacharbeiten
  - update submodule CommonStubs

- 1.1.1 @ 06.11.2024 10:02
  - Verbesserung: Anmeldung ist nun reboot-fest

- 1.1 @ 03.11.2024 15:05
  - Neu: Implementierung der Anmeldung am Entwicklerkonto mit OTP

- 1.0 @ 14.08.2024 12:48
  - Initiale Version
