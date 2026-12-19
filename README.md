# StudyConnect

Ein webbasiertes Forum für Studierende.

Entwickelt im Rahmen des Moduls „Projekt: Einstieg in die Web-Programmierung“ an der IU Internationalen Hochschule.

## Funktionsumfang

- Registrierung, Anmeldung und Abmeldung
- Erstellen von Diskussionsthemen
- Verfassen von Antworten
- Bearbeiten und Löschen von Inhalten
- Rollenbasierte Zugriffsrechte
- Benutzer- und Rollenverwaltung

## Technologien und Entwicklungsumgebung

| Bereich | Technologie |
| --- | --- |
| Benutzeroberfläche | HTML, CSS |
| Serverseitige Programmierung | PHP |
| Datenbank | MariaDB |
| Entwicklungsumgebung | XAMPP |
| Datenbankverwaltung | phpMyAdmin |
| Code-Editor | Visual Studio Code |

## Lokale Installation

1. XAMPP installieren.
2. Das Repository herunterladen.
3. Den Projektordner unter dem Namen `studyconnect` im Verzeichnis `htdocs` ablegen.
4. Apache und MySQL starten.
5. In phpMyAdmin eine leere Datenbank namens `studyconnect` erstellen.
6. Die Datei `studyconnect.sql` importieren.
7. Bei Bedarf die Datenbankverbindung in `db.php` anpassen.
8. Die Webseite unter http://localhost/studyconnect/ aufrufen.

## Testzugänge

Die mitgelieferte Datenbank enthält fiktive Benutzerkonten, Diskussionsthemen und Antworten.

| Benutzerrolle | E-Mail-Adresse | Passwort |
| --- | --- | --- |
| Nutzer | leonie@example.com | leonie |
| Moderator | moderator@example.com | moderator |
| Administrator | admin@example.com | administrator |

## Hinweis

StudyConnect wurde als Studienprojekt für eine lokale Entwicklungsumgebung erstellt und ist nicht für den produktiven Einsatz vorgesehen.
