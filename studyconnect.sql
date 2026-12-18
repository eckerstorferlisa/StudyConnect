-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Erstellungszeit: 18. Dez 2026 um 10:58
-- Server-Version: 10.11.19-MariaDB
-- PHP-Version: 8.5.13

SET FOREIGN_KEY_CHECKS=0;
SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Datenbank: `studyconnect`
--

-- --------------------------------------------------------

--
-- Tabellenstruktur für Tabelle `posts`
--

CREATE TABLE `posts` (
  `post_id` int(11) NOT NULL,
  `topic_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `content` text NOT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Daten für Tabelle `posts`
--

INSERT INTO `posts` (`post_id`, `topic_id`, `user_id`, `content`, `created_at`) VALUES
(1, 8, 18, 'Ich finde es praktisch, dass ich meine Lernzeiten flexibel einteilen kann.', '2026-12-12 17:53:40'),
(2, 6, 18, 'Mir hilft es, jeden Abend eine kleine To-do-Liste für den nächsten Tag zu erstellen.', '2026-12-12 17:54:06'),
(3, 5, 16, 'Ich erstelle mir meistens einen Lernplan und teile den Stoff auf mehrere Tage auf. So muss ich nicht alles auf einmal lernen.', '2026-12-12 17:54:42'),
(4, 8, 16, 'Man braucht allerdings viel Selbstdisziplin, weil man sich selbst zum Lernen motivieren muss.', '2026-12-12 17:55:42'),
(5, 8, 15, 'Mir fehlt manchmal der direkte Austausch mit anderen Studierenden.', '2026-12-12 17:56:37'),
(6, 7, 15, 'Mir hilft es, kleine Ziele zu setzen. Wenn ich eine Aufgabe erledigt habe, motiviert mich das für die nächste.', '2026-12-12 17:56:58'),
(7, 6, 15, 'Ich nutze den Kalender auf meinem Handy, damit ich keine wichtigen Termine vergesse.', '2026-12-12 17:57:25'),
(9, 7, 19, 'Manchmal lerne ich gemeinsam mit anderen. Das hilft mir, am Ball zu bleiben.', '2026-12-12 17:58:37'),
(10, 6, 19, 'Ich plane lieber weniger Aufgaben ein und erledige diese dafür zuverlässig.', '2026-12-12 17:58:58'),
(11, 8, 17, 'Ich finde Online-Studium besonders gut, weil ich dadurch Beruf, Freizeit und Studium besser miteinander verbinden kann.', '2026-12-12 18:00:04'),
(12, 6, 17, 'Ich benutze einen Wochenplan, in dem ich Lernzeiten und Abgabetermine eintrage.', '2026-12-12 18:00:48'),
(13, 5, 17, 'Mir hilft es, Zusammenfassungen zu schreiben und danach mit Karteikarten zu lernen.', '2026-12-12 18:01:15'),
(14, 7, 18, 'Ich erinnere mich daran, warum ich das Studium angefangen habe und welches Ziel ich erreichen möchte.', '2026-12-12 18:02:11'),
(15, 6, 16, 'Danke für eure lieben Antworten!', '2026-12-12 18:02:46'),
(27, 5, 23, 'Hi Simon! Für reines Auswendiglernen nutze ich digitale Karteikarten mit Anki, das funktioniert super für unterwegs. In Fächern mit Rechenaufgaben oder Fallstudien gehe ich so früh wie möglich alte Prüfungsfragen durch, um ein Gefühl für die Fragestellungen zu bekommen.', '2026-12-14 09:21:25'),
(28, 7, 23, 'Hey Sandra, mir hilft die Pomodoro-Technik extrem gut: 25 Minuten konzentriert lernen, danach 5 Minuten Pause. Außerdem verabrede ich mich oft mit Kommilitoninnen in der Bibliothek – wenn alle um einen herum arbeiten, fällt es mir viel leichter, auch dranzubleiben!', '2026-12-14 09:22:00'),
(30, 19, 25, 'Hi! Mir haben die Altklausuren aus der Fachschaft extrem geholfen, weil die Aufgabentypen sich oft wiederholen. Außerdem kann ich die Video-Tutorials auf dem Uni-Portal für die Grundlagen sehr empfehlen. Viel Erfolg beim Lernen!', '2026-12-14 09:23:02'),
(31, 9, 25, 'Hallo Celina! Ich schreibe meine Zusammenfassungen am liebsten digital in Notion oder OneNote, weil ich dort schnell Bilder und Folien einfügen kann. Kurz vor der Prüfung schreibe ich mir die wichtigsten Formeln und Definitionen aber noch einmal per Hand auf Karteikarten – durch das Aufschreiben bleibt es bei mir einfach besser hängen.', '2026-12-14 09:23:18'),
(32, 8, 25, 'Ich finde die Flexibilität super, besonders weil man sich den Weg zur Uni spart und Vorlesungsaufzeichnungen in seinem eigenen Tempo anschauen kann.', '2026-12-14 09:23:50'),
(40, 19, 16, 'Hallo Anita! Mir hat es extrem geholfen, zuerst alle Formeln auf ein einziges Blatt zu schreiben und daneben zu notieren, wann man welche Formel anwendet. Sobald du das System dahinter verstanden hast, rechne einfach so viele Altklausuren wie möglich durch – die Aufgabenstellungen sind meistens sehr ähnlich.', '2026-12-14 09:31:09'),
(41, 9, 16, 'Hi! Früher habe ich immer viel zu viel aus den Vorlesungsfolien abgeschrieben. Mittlerweile versuche ich, jedes Kapitel komplett in eigenen Worten und mit vielen Stichpunkten oder Mindmaps zusammenzufassen. Wenn ich es nicht einfach erklären kann, habe ich es noch nicht richtig verstanden.', '2026-12-14 09:31:33'),
(42, 19, 22, 'Hi! Falls du bei manchen Themen gar nicht durchblickst, schau dir unbedingt die YouTube-Videos von „Statistik am PC“ oder „Daniel Jung“ an. Die erklären die Grundlagen oft viel verständlicher als im Skript. Danach fallen die Übungsblätter aus dem Tutorium deutlich leichter!', '2026-12-14 09:32:02'),
(43, 9, 22, 'Hey, ich bin da ganz klassisch unterwegs und schreibe alles mit Stift und Textmarkern auf Papier. Am Computer lasse ich mich zu schnell ablenken und kopiere nur Texte hin und her. Durch das Schreiben per Hand präge ich mir die Struktur viel besser ein.', '2026-12-14 09:32:20'),
(44, 19, 17, 'Hallo! Unterschätze auf keinen Fall die Theoriefragen am Anfang der Klausur. Viele konzentrieren sich nur aufs Rechnen, aber mit den Verständnisfragen zu Begriffen wie Signifikanzniveau oder Standardabweichung kann man oft schon schnell die ersten Punkte sammeln.', '2026-12-14 09:34:03'),
(45, 9, 17, 'Hallo! Ich nutze für meine Zusammenfassungen gerne Obsidian, weil man dort einzelne Themen super miteinander verknüpfen kann. Gerade bei Fächern, in denen alles aufeinander aufbaut, verliert man so nie den roten Faden.', '2026-12-14 09:34:25');

-- --------------------------------------------------------

--
-- Tabellenstruktur für Tabelle `roles`
--

CREATE TABLE `roles` (
  `role_id` int(11) NOT NULL,
  `role_name` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Daten für Tabelle `roles`
--

INSERT INTO `roles` (`role_id`, `role_name`) VALUES
(1, 'Nutzer'),
(2, 'Moderator'),
(3, 'Administrator');

-- --------------------------------------------------------

--
-- Tabellenstruktur für Tabelle `topics`
--

CREATE TABLE `topics` (
  `topic_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `title` varchar(200) NOT NULL,
  `content` text NOT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Daten für Tabelle `topics`
--

INSERT INTO `topics` (`topic_id`, `user_id`, `title`, `content`, `created_at`) VALUES
(5, 15, 'Wie bereitet ihr euch am besten auf Prüfungen vor?', 'Hallo zusammen!\r\n\r\nDie nächste Prüfungsphase steht bald an und ich wollte fragen, wie ihr euch am besten darauf vorbereitet.\r\n\r\nLernt ihr lieber mit Zusammenfassungen, Karteikarten oder alten Prüfungsfragen? Habt ihr vielleicht besondere Tipps, um den Lernstoff besser zu behalten?\r\n\r\nIch freue mich auf eure Erfahrungen!', '2026-12-12 16:38:35'),
(6, 16, 'Wie organisiert ihr euren Studienalltag?', 'Hallo zusammen,\r\n\r\nneben dem Studium gibt es oft noch viele andere Dinge zu erledigen. Mir fällt es manchmal schwer, alles unter einen Hut zu bekommen.\r\n\r\nNutzt ihr einen Kalender oder erstellt ihr euch Wochenpläne? Wie plant ihr eure Lernzeiten und Pausen?\r\n\r\nVielleicht können wir hier ein paar hilfreiche Methoden sammeln.', '2026-12-12 16:39:12'),
(7, 17, 'Was hilft euch, motiviert zu bleiben?', 'Hallo!\r\n\r\nKennt ihr das auch, dass man manchmal einfach keine Motivation zum Lernen findet?\r\n\r\nMich würde interessieren, was euch dabei hilft, trotzdem weiterzumachen. Hört ihr Musik, lernt ihr gemeinsam mit anderen oder belohnt ihr euch nach erledigten Aufgaben?\r\n\r\nIch bin gespannt auf eure Tipps!', '2026-12-12 16:39:41'),
(8, 19, 'Welche Erfahrungen habt ihr mit dem Online-Studium gemacht?', 'Hallo zusammen,\r\n\r\nich würde gerne eure Erfahrungen mit dem Online-Studium hören.\r\n\r\nWas gefällt euch besonders gut? Findet ihr es praktisch, zeitlich flexibel lernen zu können, oder fehlt euch manchmal der persönliche Austausch mit anderen Studierenden?\r\n\r\nWelche Vor- und Nachteile seht ihr?', '2026-12-12 16:40:06'),
(9, 18, 'Wie erstellt ihr hilfreiche Zusammenfassungen?', 'Hallo zusammen,\r\n\r\nich suche nach einer guten Methode, um umfangreiche Lerninhalte übersichtlich zusammenzufassen.\r\n\r\nSchreibt ihr eure Zusammenfassungen am Computer oder lieber von Hand? Verwendet ihr bestimmte Programme oder Apps?\r\n\r\nVielleicht können wir hier ein paar Ideen und Erfahrungen austauschen.', '2026-12-12 16:40:49'),
(19, 23, 'Tipps für die Prüfungsvorbereitung in Statistik?', 'Hallo zusammen! Nächsten Monat steht die Statistik-Klausur an und ich bin mir unsicher, wie ich am besten anfange. Habt ihr Empfehlungen für gute Zusammenfassungen oder Übungsaufgaben aus den letzten Semestern? Danke vorab!', '2026-12-14 09:20:36');

-- --------------------------------------------------------

--
-- Tabellenstruktur für Tabelle `users`
--

CREATE TABLE `users` (
  `user_id` int(11) NOT NULL,
  `role_id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password_hash` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Daten für Tabelle `users`
--

INSERT INTO `users` (`user_id`, `role_id`, `username`, `email`, `password_hash`) VALUES
(15, 1, 'Simon', 'simon@example.com', '$2y$12$SAPzBF4fozWj3o3kZAfX2.lrgma1E9TKDjYnK8lzah1LSeIr3he5W'),
(16, 1, 'Leonie', 'leonie@example.com', '$2y$12$r2bzYCa5YaxgYzxbBsjNC.o4gu5yiXUbM8Iof.ZXt/qCCCNEkUfjK'),
(17, 1, 'Sandra', 'sandra@example.com', '$2y$12$Z8sHhZuBSKxttwXEsEyFte2byOSKodDRZzoUJUF93EfCPNyASqNQe'),
(18, 1, 'Celina', 'celina@example.com', '$2y$12$7z67.Asxp7M3C4NzmHP0M.T.Hu36coJ7TWaVmmmPgpx9CUz8h0KKe'),
(19, 1, 'Laura', 'laura@example.com', '$2y$12$BFjETDDTEe2.14rlwpHNFe.BPBX021CDG9sqLZzcSru36dLUQiEyG'),
(20, 3, 'admin', 'admin@example.com', '$2y$12$0yJReor/GsFO1aoleTOXJevTrDFBemp.o4uZPwqH3nzs5zvkf8E6K'),
(21, 2, 'moderator', 'moderator@example.com', '$2y$12$MwHiTOKYJso0vuA6AcO4luKhgRp5KsnpTDcTP.1qJ7iFMpAYDREme'),
(22, 1, 'Jana', 'jana@example.com', '$2y$12$wmq8qQOn8TOpnyj68vbj1OkjAXykfiJgcGhmLMl7J9UkAjA1CBHW.'),
(23, 1, 'Anita', 'anita@example.com', '$2y$12$KfXrN6rSEmnlZRlSERIPfuPdxE7.f7OGF3hOb.6B744TQqlUFhCWu'),
(25, 1, 'Verena', 'verena@example.com', '$2y$12$2kLEYQ9MR7wMX63FywfCfesGVQLyonHnn7raQ3nNN5V0wWNO6DZlq'),
(26, 1, 'Lisa', 'lisa@example.com', '$2y$12$ROzFFCAdhWo7LQYyhzNFueKXtE2D6Ub7NT9nDZJPMCLYUDbn9jKCW');

--
-- Indizes der exportierten Tabellen
--

--
-- Indizes für die Tabelle `posts`
--
ALTER TABLE `posts`
  ADD PRIMARY KEY (`post_id`),
  ADD KEY `topic_id` (`topic_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indizes für die Tabelle `roles`
--
ALTER TABLE `roles`
  ADD PRIMARY KEY (`role_id`);

--
-- Indizes für die Tabelle `topics`
--
ALTER TABLE `topics`
  ADD PRIMARY KEY (`topic_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indizes für die Tabelle `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`user_id`),
  ADD UNIQUE KEY `username` (`username`),
  ADD UNIQUE KEY `email` (`email`),
  ADD KEY `role_id` (`role_id`),
  ADD KEY `user_id` (`user_id`,`role_id`,`username`,`email`,`password_hash`);

--
-- AUTO_INCREMENT für exportierte Tabellen
--

--
-- AUTO_INCREMENT für Tabelle `posts`
--
ALTER TABLE `posts`
  MODIFY `post_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=51;

--
-- AUTO_INCREMENT für Tabelle `roles`
--
ALTER TABLE `roles`
  MODIFY `role_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT für Tabelle `topics`
--
ALTER TABLE `topics`
  MODIFY `topic_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=26;

--
-- AUTO_INCREMENT für Tabelle `users`
--
ALTER TABLE `users`
  MODIFY `user_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=27;

--
-- Constraints der exportierten Tabellen
--

--
-- Constraints der Tabelle `posts`
--
ALTER TABLE `posts`
  ADD CONSTRAINT `posts_ibfk_1` FOREIGN KEY (`topic_id`) REFERENCES `topics` (`topic_id`),
  ADD CONSTRAINT `posts_ibfk_2` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`);

--
-- Constraints der Tabelle `topics`
--
ALTER TABLE `topics`
  ADD CONSTRAINT `topics_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`);

--
-- Constraints der Tabelle `users`
--
ALTER TABLE `users`
  ADD CONSTRAINT `users_ibfk_1` FOREIGN KEY (`role_id`) REFERENCES `roles` (`role_id`);
SET FOREIGN_KEY_CHECKS=1;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
