# ACME Options

Ein WordPress-Beispiel von Jan Kaltwasser zum Artikel „ACF Theme Options – vom Standardformular zur eigenen WordPress-Oberfläche“.

Das Plugin ergänzt ACF PRO um eine Übersicht, eine Navigation und eine Vorschau für Farbwelt und Eckenradius. ACF übernimmt Formular, Speicherung und Feldprüfung. Das Beispiel ergänzt Regeln für gültige Werte und stellt geprüfte Einstellungen für Templates bereit.

## Installation

1. Auf einer WordPress-Testinstallation ACF PRO aktivieren. ACF PRO ist separat erforderlich und nicht enthalten. PHP benötigt mbstring.
2. Die Plugin-ZIP über **Plugins → Installieren → Plugin hochladen** installieren und **ACME Options (Beispiel)** aktivieren. Bei manueller Installation gehört der Ordner mit der Datei `acme-options.php` direkt unter `wp-content/plugins/`.
3. Im Menü **ACME → Marke** eine Farbwelt auswählen und den Radius ändern. Die Vorschau reagiert vor dem Speichern. Strg oder Cmd + S löst die normale ACF-Prüfung aus.

## Vor dem Ausprobieren

Das Beispiel wirkt auf die gesamte Website. Es ergänzt CSS-Variablen, die globale Breite für weite Blöcke, eine optionale Hinweisleiste und eine Body-Klasse. Für den sichtbaren Einsatz der Palette und der Header-Klasse muss das Theme die Werte verwenden.

**Auf Standard zurücksetzen** löscht die gespeicherten Werte der jeweiligen Einstellungsseite, einschließlich Logo-Zuordnung oder Social Links. Vorher sichern.

## Aufbau

| Datei | Aufgabe |
| --- | --- |
| inc/Pages.php | Menü, Seiten, Rechte und Filter `acme_options_pages` |
| inc/Schema.php | Erlaubte Werte, Grenzen und Vorgaben |
| inc/Fields.php und acf-json/ | Feldgruppen, Local JSON und Validierung |
| inc/Options.php | Geprüfte Werte für das Theme |
| inc/AdminUi.php und assets/ | Übersicht, Tabs, Gestaltung und Vorschau |
| inc/Frontend.php | CSS, globale Stile und Hinweisleiste |
| inc/Reset.php | Zurücksetzen mit Berechtigungsprüfung und Nonce |

Marke und Layout erfordern `manage_options`, Kontakt erfordert `edit_pages`. Die Backend-Gestaltung hängt vom Markup von WordPress und ACF ab. Nach Updates insbesondere Fehlermeldungen, Spaltenbreiten und mobile Bedienung prüfen.

## Lizenz

GPL-2.0-or-later. Das Beispiel enthält keinen Code aus ACF PRO oder dem privaten Website-Theme.
