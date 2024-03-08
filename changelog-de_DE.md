
<style> .foodle-ul {margin-bottom:50px!important;color:Navy;} .foodle-ul li {margin-left:4px!important;list-style:disc!important;list-style:outside!important;} </style>

## Komplettes Foodle-Änderungsprotokoll (Changelog)

#### 2.5.11.4
* (Fix) Update einiger Deutsch-Übersetzungen.

#### 2.5.11.3
* (Fix) Benutzer mit mehr als einer Rolle werden nicht mehr als einmal gezählt.

#### 2.5.11.2
* (Fix) Ein Bug wurde entfernt, der verhinderte, dass neue Foodle Meta-Felder hinzugefügt werden konnten, wenn nur eines existierte (bevor der Bug eingeführt wurde).

#### 2.5.11.1
* (Fix) Die Auslöser für die Warnmeldung bzgl. der Rollenauswahl zur Anzeige des Bargraph-Tooltips wurde optimiert.
* Intensiver Test mit der WordPress 6.5 Version.

#### 2.5.11.0
* (New) Falls existent: Eine Tabelle mit „Unerwarteten Abstimmenden“ wurde vor der AJAX-Tooltip-Tabelle mit Benutzern, die noch nicht abgestimmt haben, ergänzt. Unerwartete Abstimmende können entstehen, wenn mit den Abstimmer-Einstellungen gespielt wird, nachdem Abstimmungen erfolgt sind.

#### 2.5.10.1
* (Tweak) Verbesserte Umfragedaten-Sammlung und diesbezügliche Fehlerbehandlung.

#### 2.5.10.0
* (New) Einzelne Benutzer können mithilfe des Tabs ‚Spezielle Rollen &amp; Benutzer‘ – unabhängig von ihrer/ihren Rollen(n) – davon ausgenommen werden, zu den Abstimmenden zu zählen.

#### 2.5.9.1
* (Fix) Der Hilfe-Tooltip für den Bargraph-Text wurde in den Foodle-Einstellungen korrigiert.

#### 2.5.9.0
* (New) In den Foodle-Einstellungen wurde die Definition des Bargraph-Textes eingeführt.

#### 2.5.8.7
* (Tweak) Eine kleine strukturelle Verbesserung und eine dynamische Warnung für die Rollenauswahl des Bargraph-Tooltip wurden in jeder Democracy Poll Editierseite hinzugefügt.
* (Tweak) Einige wenige Code-Verbesserungen.

#### 2.5.8.6
* (Fix) Sprachkorrektur.

#### 2.5.8.5
* (Fix) Unter bestimmten Umständen funktioniere das Mouse-Out-Ausblenden bei Warnungs-Tooltips nicht. Wurde behoben.

#### 2.5.8.4
* (Fix) Kleiner Bug gefixt.

#### 2.5.8.3
* (Tweak) Die Icon-Information oberhalb der Umfrage-Liste wurde weiter verbessert und eine zweite Icon-Information unterhalb der Liste erscheint, sobald die Liste länger als 7 Einträge wird.

#### 2.5.8.2
* (New) Der Parameter ‚foodle_tooltip_touch‘ wurde der Foodle-Tooltip-Funktion hinzugefügt (siehe Foodle-Tipps-Tab).
* (Tweak) Den Icon-Informationen oberhalb der Umfrage-Liste wurden erklärende Tooltips hinzugefügt.

#### 2.5.8.1
* (New) Oberhalb der Umfrage-Liste wurde eine Icon-Information hinzugefügt.

#### 2.5.8.0
* (Neu) Die Sichtbarkeit des Bargraph-Tooltips mit Benutzern, die noch nicht abgestimmt haben, kann jetzt mithilfe von Rollen kontrolliert werden.
* (Fix) Die Einhaltung der Sichtbarkeits-Einstellungen wurde weiter verbessert.

#### 2.5.7.1
* (Tweak) Der Inhalt des Tipps-Tab wurde mit relevanter Information weiter verbessert.

#### 2.5.7.0
* (new) Ein neues Bild für das dynamische Icon wurde ergänzt, um Folgendes zu visualisieren: e) NICHT alle (vielleicht die brandneuen) Foodle-Umfrageparameter wurden bis jetzt gespeichert, sodass sie noch in ihrem programmierten Default-Status sind.
* (Fix) Einige Bugs wurde behoben.

#### 2.5.6.0
* (New) Dem Tooltip mit der Liste der Benutzer, die noch nicht abgestimmt haben, wurden Zusatzinformationen hinzugefügt.
* (New) Eine Anzeige wurde für den Fall hinzugefügt, dass die Anzahl der Benutzer, die zu wählen haben, Null ist (kann z.B. passieren, wenn die Rollenauswahl nicht korrekt ist).
* (New) Ein dynamisches Icon wurde in der Democracy Umfrageliste und den Umfrage-Editierseiten ergänzt, um Folgendes zu visualisieren: a) jeder hat bereits abgestimmt, b) nicht jeder hat bis jetzt abgestimmt, c) die Anzahl derjenigen, die abstimmen sollen, ist Null oder d) die Teilnahmequote überschreitet 100%.

#### 2.5.5.1
* (Tweak) Die Tooltip-Tabelle mit Benutzern, die noch nicht abgestimmt haben, ist auch in der Backend-Umfrageliste und der Umfrage-Editierseite verfügbar.

#### 2.5.5.0
* (New) Eine Tabelle mit einer Liste von Benutzern, die für eine Umfrage noch nicht abgestimmt haben wird interaktiv als Tooltip angezeigt, wenn die Maus über dem entsprechenden Bargraph schwebt (auch for Touchscreens verfügbar: einfach den Bargraph kurz berühren). Kann auf Administratoren beschränkt werden (= Default).

#### 2.5.4.2
* (Fix) Ein Bug, oder beim Verbergen von Democracy Poll und Democracy Poll Archiven für bestimmte Rollen auftrat, wurde behoben.

#### 2.5.4.1
* (Tweak) Dem Bargraph wurde ein wenig Information hinzugefügt (Anzahl der Benutzer, die abgestimmt haben und Anzahl der Nutzer, die von der Umfrage betroffen sind) sowie eine Anzeige für den Fall, dass die Teilnahmequote 100% überschreitet.
* (Tweak) Einige Verbesserungen zur Robustheit.
* (Fix) Ein Bug, bei dem Administratoren ggf. nicht abstimmen konnten, solange die Foodle-Umfrage-Parameter nicht wenigstens einmal gespeichert wurden, wurde behoben.

#### 2.5.4.0
* (New) Nur der Umfrage zugeordnete Abstimmende werden abstimmen können, vorausgesetzt, sie können die Umfrage sehen. Diese Logik schließt die Administrator-Rolle ein.
* (New) Neben der Sichtbarkeit von Kommentaren kann jetzt für jede Umfrage abhängig von Rollen entschieden werden, ob Kommentare eingegeben werden können.
* (Tweak) Einige Strings wurden zur besseren Klarheit verbessert.

#### 2.5.3.0
* (New) In jeder Democracy Poll Umfrage-Editierseite kann separat entschieden werden, ob Administratoren zum Pool der Abstimmenden zählen (Bargraph), wenn sie ausgewählt sind. Dies stellt zusätzliche Flexibilität bei den Einstellungen zur Sichtbarkeit zur Verfügung.
* (Tweak) Der Shortcode [foodle-link-democracy-poll] ist in Democracy Poll Archiven nicht mehr sichtbar, da diese Archive einen eigenen Link zur Verfügung stellen.
* (Tweak) Die Klassen ‚foodle-link-shortcode‘ und ‚foodle-link-shortcode-xx‘ mit xx als Umfrage-id wurden für den [foodle-link-democracy-poll]-Link ergänzt.
* (Tweak) Der Bargraph-Animation wurde etwas Robustheit hinzugefügt.

#### 2.5.2.1
* (Fix) Ein Bug, der mit dem interaktiven Kommentare-Tooltip eingebaut wurde, wurde behoben: Die Sicherheitsabfrage vor dem Löschen aller Kommentare einer Umfrage ist zurück.

#### 2.5.2.0
* (Tweak) Die interaktive Tooltip-Anzeige der Umfrage-Kommentare ist jetzt auch auf Touchscreens verfügbar (einfach kurz berühren).
* (Fix) Zwei fehlende CSS-Styles für die Kommentar-Tabelle wurden auf dem Backend ergänzt.

#### 2.5.1.0
* (New) Eine Vorschau der Kommentar-Tabelle wird interaktiv als Tooltip angezeigt, wenn die Maus über dem zugehörigen grünen Icon schwebt, der anzeigt, dass Kommentare für eine Umfrage verfügbar sind.

#### 2.5.0.7
* (Fix) Stellt sicher, dass die erste (‚originäre‘) Nutzen beider Shortcodes, [democracy] and [foodle-democracy-poll-list-log], weiterhin als Erstnutzung verbleibt, um ordnungsgemäß durch den Shortcode [foodle-link-democracy-poll] genutzt zu werden.
* (Tweak) Die Navigations-Tabs auf der Foodle-Admin-Seite wurden optimiert

#### 2.5.0.6
* (Tweak) Die Sichtbarkeit des Bargraphs wird nun über die Foodle-Einstellungen gesteuert, so, wie alle anderen Foodle-Anteile.
* (Tweak) Die CSS-Strukturen wurden weiter verbessert.
* (fix) Einige Strings verbessert.

#### 2.5.0.5
* (Tweak) Weiteres CSS-Cleanup, um „aggressive“ Themes abzudecken.

#### 2.5.0.4
* (Tweak) Die Anzeigelogik der Meldung ‚Bisher keine Kommentare‘ sowie einige Abstandshalter mit zugehörigem CSS wurden optimiert.

#### 2.5.0.3
* (Tweak) Die Anzeigelogik und die Textgröße des Titels oberhalb der Eingabe für einen neuen Kommentar wurden optimiert.

#### 2.5.0.2
* (Tweak) Die Titel des Foodle-Bargraph und der Foodle-Kommentar-Tabelle werden nur entfernt, wenn sie sich in der korrekten (!) Textarea von Democracy Poll befinden.

#### 2.5.0.1
* (Tweak) Der Bargraph für die Teilnahmequote wird simultan aktualisiert, wenn eine Stimme abgegeben oder geändert wird.
* (Fix) Ein String wurde korrigiert.

#### 2.5.0.0
* (New) Ein neuer Shortcode [foodle-poll-bar-graph], um die Teilnahmequote einzelner Umfragen mithilfe eines Bargraphs darzustellen.

#### 2.4.3.0
* (New) Die Sichtbarkeit des Foodle-Hochscroll-Buttons kann jetzt detailliert überall für Frontend und Backend beeinflusst werden
* (Tweak) Einige strukturelle Verbesserungen in den Plugin-Dateien.

#### 2.4.2.2
* (Tweak) Das Handsymbol des Hochscroll-Buttons wurde korrigiert und ein wenig vergrößert.
* (Fix) Dem Hochscroll-Button fehlte der Tooltip. Korrigiert.

#### 2.4.2.1
* (Tweak) Der Hochscroll-Button des Tipps-Tab wurde zu einer dynamischen Version erweitert und ist jetzt überall in den Foodle-Admin-Seiten und den Democracy-Admin-Seiten verfügbar.

#### 2.4.2.0
* (New) Eine neue Funktion wurde eingeführt: Smooth-Scrolling mit diversen Parametern auch für die Administrator-Nutzung im Frontend und Backend.
* (New) Der Tipps-Tab enthält jetzt Top-Links zu den verschiedenen Kapiteln (inkl. eines Hochscrollen-Buttons) zur Übersicht und zum einfacheren Zugang zu den vielen Funktionen, was auch als Inhaltsverzeichnis angesehen werden kann.
* /Tweak) Einige Strings wurde zur besseren Klarheit verbessert.

#### 2.4.1.0
* (New) Die Nutzung von id=“self“ für Shortcodes innerhalb der Textarea von Democracy Poll funktioniert jetzt auch in Democracy-Archiven, d.h. wenn angezeigt durch den Shortcode [democracy_archives].
* (Tweak) Eine Übersetzung für Rollennamen ist nun auch im Foodle-Tab ‚Spezielle Rollen &amp; Nutzer‘ verfügbar.
* (Tweak) Einige wenige Verbesserungen bei Meldungen und zu Stabilitätszwecken.
* (Fix) Unter bestimmten Umständen funktionierte id=“self“ nicht zuverlässig, wenn es mehr als einmal in einer Textarea von Democracy Poll verwendet wurde. Dies wurde behoben.

#### 2.4.0.0
* (New) Sichtbarkeit-Management eingeführt: In jeder Umfrage-Editierseite von Democracy Poll kann die Umfrage-bezogene Sichtbarkeit von Democracy Poll, Foodle und den Umfrage-Kommentaren detailliert abhängig von den Rollen der Benutzer eingestellt werden.
* (Tweak) Ein paar Tooltips wurden verbessert.
* (Tweak) Ein paar weitere, kleinere Verbesserungen und Anpassungen.

#### 2.3.7.6
* (New) In jedem Umfrage-Editierfenster von Democracy Poll zeigt ein Icon an, ob eine Umfrage bereits Kommentare erhielt (direkt unter dem Icon, welches die IP-Speicherung anzeigt).

#### 2.3.7.5
* (New) In der Umfrageliste von Democracy Poll zeigt ein Icon an, ob eine Umfrage bereits Kommentare erhielt (direkt unter dem Icon, welches die IP-Speicherung anzeigt).

#### 2.3.7.4
* (New) Beim Editieren des Democracy- und Foodle-Formulars werden geänderte Felder (inkl. der ersten neuen Antwort) zur besseren Übersicht goldfarben markiert.
* (Tweak) Kleine Verbesserungen beim Behandeln des Textarea-Eingabefeldes von Democracy.

#### 2.3.7.3
* (New) Füge einen Administrator-Button hinzu, um alle Kommentare einer Umfrage zu löschen.

#### 2.3.7.2
* (Fix) Korrigiere das Verhalten des Backslash und von Backslash-Kombinationen in Kommentaren.

#### 2.3.7.1
* (Tweak) Der Umgang mit der Textarea von Democracy Poll wurde weiter verbessert.

#### 2.3.7.0
* (New) Ein Benutzer-Template wurde in den Foodle-Einstellungen eingeführt, um eine Default-Textarea für Democracy zur automatischen Nutzung zu definieren.
* (New) Der Parameter ’self‘ ist jetzt als gültige Eingabe für die Democracy-id für die Shorcodes ‚foodle-comments‘ und ‚foodle-link-democracy-poll‘ verfügbar, sofern diese in der Textarea von Democracy Poll genutzt werden.
* (Fix) Stelle die Behandlung von Backslashes in Kommentaren sicher.
* (Fix) Einige Formate wurden korrigiert.

#### 2.3.6.5
* (Fix) Optimiert die Nutzung von einfachen Anführungszeichen in Kommentaren.

#### 2.3.6.4
* (Fix) Stelle Zeilenumbrüche in Kommentaren sicher.

#### 2.3.6.3
* (Fix) Kommentareingaben werden zusätzlich gefiltert, um die Nutzung von Sonderzeichen zu erlauben.

#### 2.3.6.2
* (Fix) Bug bei mehreren Kommentar-Editierungen auf einer Seite.

#### 2.3.6.1
* (Fix) Stelle ein korrektes Auto-Scrolling bei der Bearbeitung von Kommentaren für verschiedene Browser/Umgebungen sicher.

#### 2.3.6.0
* (New) Ein neuer Parameter (‚edit_comments‘) wurde dem Shortcode ‚foodle-comments‘ hinzugefügt, um Benutzern das Editieren von eigenen Benutzerkommentaren zu erlauben oder zu verbieten (schaue dazu in den Tipps-Tab).

#### 2.3.5.0
* (New) In der Shortcode-Verwendungsliste wird jetzt der zugehörige Seiten/Post-Status und eine Passwort-Absicherung ebenfalls angezeigt.
* (New) Stellt sicher, dass die Shortcode-Verwendung jetzt alle Seiten/Post-Status außer ‚inherit‘ einschließt (bisher nur ‚publish‘ und ‚private‘).
* (New) Die Suche nach der Shortcode-Verwendung wird nun auch beim Speichern von Democracy Polls durchgeführt (bisher nur beim Speichern von Seiten/Posts).

#### 2.3.4.3
* (Fix) Stellt sicher, dass die Shortcode-Verwendung auch private Posts einschließt (bisher nur öffentliche).

#### 2.3.4.2
* (Tweak) Einige kleinere Verbesserungen inklusive der Suche nach der Verwendung der Shortcodes, der Editierseite von Democracy Poll und einiger Formate.

#### 2.3.4.1
* (Tweak) Der Spaltenkopf ‚Löschen‘ wurde durch ein Clipart ersetzt, um die Spaltenbreite zu reduzieren.

#### 2.3.4.0
* (New) Ein neuer Parameter (‚delete_comments‘) wurde dem Shortcode ‚foodle-comments‘ hinzugefügt, um Benutzern das Löschen von eigenen Benutzerkommentaren zu erlauben oder zu verbieten (schaue dazu in den Tipps-Tab).
* (Tweak) Einige Klassen und IDs wurden für die Foodle-Kommentar-Tabelle und deren Überschriftszeilen hinzugefügt (bitte schau im Tipps-Tab nach Details).

#### 2.3.3.1
* (Tweak) Robustheit gegenüber Mehrfachverwendung derselben Foodle-Kommentar-Tabelle innerhalb und außerhalb des Democracy-Poll-Fensters auf einer Seite.

#### 2.3.3.0
* (New) Die erste Kopfzeile der Foodle-Kommentar-Tabelle mit dem Umfragenamen wird entfernt, wenn innerhalb des Democracy-Poll-Fensters genutzt.

#### 2.3.2.2
* (Tweak) Einige Format-Optimierungen in der Foodle-Kommentar-Tabelle.
* (Info) Die Beschreibung für die Änderungen in Version 2.3.1.2 wurde korrigiert (die neue ID besitzt Unterstriche). Bitte unten nachschauen.

#### 2.3.2.1
* (New) Die Überschrift der Kommentareingabe wurde angepasst, um ein Label für die Textarea zu sein und den Namen der Umfrage anzuzeigen.
* (Info) Die Beschreibung für die Änderungen in Version 2.3.1.2 wurde überarbeitet. Bitte unten nachschauen.

#### 2.3.2.0
* (Tweak) Zeige den Shortcode ‚foodle-comments‘ nur an, wenn die Umfrage-ID existiert und die Rolle des aktuellen Benutzers zu den betreffenden Rollen der Umfrage passt.
* (Tweak) Zeige den Shortcode ‚foodle-democracy-poll-list-log‘ nur an, wenn die Rolle des aktuellen Benutzers zu den betreffenden Rollen der Umfrage passt (der Check der Umfrage-ID existierte zuvor bereits).

#### 2.3.1.2
* (Tweak) Einige Formate wurden angepasst und einige Klassen ergänzt, um eine bessere CSS-Kontrolle über die Foodle-Kommentar-Tabelle zu haben (siehe den Tipps-Tab). Hier eine kurze Liste der wesentlichen Ergänzungen: die ID foodle-poll-comment-text wurde in eine Klasse umgewandelt und gleichzeitig wurde die ID foodle_poll_comment_text_X ergänzt mit X als Platzhalter für die betreffende Umfrage-id; für die Spalten der Foodle-Kommentar-Tabelle wurden die Klassen foodle-comments-user, foodle-comments-date und foodle-comments-comment ergänzt.

#### 2.3.1.1
* (Fix) Stellt die korrekte Verwendung von $_POST auf Seiten mit mehr als einer Instanz des Shortcodes ‚foodle_comments‘ sicher.

#### 2.3.1.0
* (New) Der Parameter ’show_comments‘ wurde für den Shortcode ‚foodle-comments‘ eingeführt, um die Sichtbarkeit der Kommentare zu kontrollieren.

#### 2.3.0.2
* (Fix) Der Shortcode-Slug foodle_comments wurde zu foodle-comments korrigiert.

#### 2.3.0.1
* (Tweak) Es wird sichergestellt, dass der Shortcode ‚foodle-comments‘ nur für angemeldete Benutzer funktioniert.

#### 2.3.0.0
* (New) Der  Shortcode ‚foodle-comments‘ wurde eingeführt, um Benutzerkommentare bezogen auf individuelle Umfragen einzusammeln und anzuzeigen. Mehr Details sind im Foodle-Tipps-Tab zu finden.
* (Tweak) Mit der Einführung des neuen Shortcode wurde, um mehr Kontrolle über die Seite zu haben, der Default-Wert der Klasse ‚foodle-table-bottom-spacing‘ auf 0px reduziert (60px zuvor).

#### 2.2.0.5
* (Tweak) Die Rollennamen werden nun übersetzt (soweit verfügbar) bei der Selektion der betroffenen Rollen für jedes Foodle.

#### 2.2.0.4
* (Fix) Das Verhalten der Spezielle Rollen &amp; Benutzer-Tabelle wurde korrigiert (Bein Hinzufügen und Löschen von Zeilen).
* (Tweak) Einige Optimierungen im Backend-CSS.

#### 2.2.0.3
* (Fix) Kleine Verbesserung bezüglich der Foodle-Statusmeldungen im Backend.

#### 2.2.0.2
* (Fix) Ein sehr kleiner Bug-Fix.

#### 2.2.0.1
* (Fix) Ein kleiner Bug-Fix.

#### 2.2.0.0
* (New) Es wurde eine Rollen-Selektion pro Foodle eingeführt, um die betreffenden Rollen festzulegen (z.B. für Erinnerungen). Keine Auswahl = alle Rollen sind betroffen für dieses Foodle (Rückwärts-Kompatibilität).

#### 2.1.7.0
* (New) Foodle Frontend-Tooltips können in den Foodle-Einstellungen ein- und ausgeschaltet werden (dies beeinflusst nicht die individuelle Verwendung der von Foodle bereitgestellten Tooltip-Funktion durch den Administrator).

#### 2.1.6.1
* (New) Ein Frontend-Tooltip wurde hinzugefügt, um die Download-Funktion für die Foodle-Tabellen besser zu erklären.
* (Fix) Einige Format-Korrekturen.

#### 2.1.6.0
* (New) Ein Button wurde unterhalb der Foodle-Tabelle eingeführt, um die jeweilige Tabelle im Excel-Format herunterzuladen (Beta).

#### 2.1.5.2
* (Fix) Die Behandlung von name-Attributen mit Leerzeichen wurde korrigiert.

#### 2.1.5.1
* (Fix) Die Behandlung bestimmter name-Attribute im Benutzerprofil wurde korrigiert.

#### 2.1.5.0
* (New) In der Meta-Feld-Definition kann der Link zu einem bestehenden Feld im Benutzerprofil jetzt entweder eine id (wie bisher) oder eine name-Referenz sein.
* Intensiver Test mit der WordPress 6.4 Version.

#### 2.1.4.3
* (Fix) Formatkorrektur in der Foodle-Tabelle für bestimmte Konfigurationen von Antwort-Listen (answerlist=“true“).
* (Tweak) Die Kopfzeile in den Foodle-Einstellungen wurde angepasst.

#### 2.1.4.2
* (New) In den Foodle-Einstellungen werden alle geschützten Einstellungen (solche, die nicht an andere Rollen delegiert werden können) mit einem roten Schloss markiert.

#### 2.1.4.1
* (Tweak) In den Foodle-Einstellungen ist die Auswahl aller Stimmabgabe-Zeiten deaktiviert, wenn das zugehörige Stimmabgabe-Datum nicht ausgewählt ist.

#### 2.1.4.0
* (New) Eine Einstellung wurde hinzugefügt, um festzulegen, ob das Datum und die Zeit einer Stimmabgabe für Benutzer mit Spezialsicht und/oder Administratoren sichtbar ist.

#### 2.1.3.2
* (Tweak) Der Hinweis zu Bestandteilen der Spaltensummen in der Foodle-Tabelle oben links erscheint nicht, wenn die Einstellung ‚anwerlist=“true“‚ für die Foodle-Tabelle ausgewählt ist.

#### 2.1.3.1
* (Tweak) Einstellung ergänzt, um auszuwählen, ob der E-Mail-Link der Abstimmenden in der Foodle-Tabelle für Administratoren und/oder Nicht-Administratoren sichtbar ist.

#### 2.1.3.0
* (New) In der Voodle-Tabelle wurden für Administratoren Links zu validen Email-Adressen der Abstimmenden hinzugefügt.
* Intensiver Test mit der WordPress 6.3 Version.

#### 2.1.2.1
* (New) Der Button zum Löschen verwaister Meta-Feld-Daten ist nur aktiviert, wenn solche Daten in der Datenbank existieren.

#### 2.1.2.0
* (Tweak) Die Anzeige des Shortcode [foodle-show-extra-fields] erfolgt nur bei angemeldeten Benutzern.

#### 2.1.1.0
* (New) Ein Button zum manuellen Triggern des Updates der Shortcode-Verwendung wurde hinzugefügt.

#### 2.1.0.0
* (New) Die Datenbank democracy_q wurde um die Spalte ‚in_foodles‘ ergänzt, um die Foodle-Shortcode-Verwendung abspeichern zu können.
* (New) Mit jeder Speicherung von Seiten/Posts wird die Datenbank democracy_q bzgl. der Shortcode-Verwendung upgedatet (jetzt korrekt für [democracy] und neu für [foodle-for-democracy-poll-list-log]).
* (New) Neues Tab zur Anzeige der Democracy-Shortcode-Verwendung und der Foodle-Shortcode-Verwendung in Seiten/Posts für jede Democracy-Poll-id.
* (Tweak) Einführung der Option ‚foodle_version‘, um Updates (auch mittels FTP) besser erkennen und die daraufhin notwendigen Maßnahmen durchführen zu können.
* (Fix) Einige wenige kleinere Optimierungen hier und da

#### 2.0.0.5
* (Fix) Einige kleinere Formatierungen korrigiert.

#### 2.0.0.4
* (Fix) Das Verhalten einiger Default-Settings wurde korrigiert.
* (Fix) Das Verhalten bzgl. Admin-Menu-Farben wurde korrigiert.

#### 2.0.0.3
* (Fix) Ein Fehler bei der Stimmverjährungs-Einstellung, der mit 2.0.0.0 entstand, wurde korrigiert.

#### 2.0.0.2
* (New) Die Foodle-Titel-Einstellung wurde den Administrator-Privilegien hinzugefügt.
* (Tweak) Verbessertes Anzeigeformat für die Einstellung der Rollen-Berechtigungen.

#### 2.0.0.1
* (Fix) Korrektur eines Strings mit funktionaler Auswirkung.

#### 2.0.0.0
* (New) Erlaube anderen Benutzerollen, Foodle zu managen (wie bei Democracy). Die Berechtigungen der Rollen können in den Foodle-Einstellungen wie benötigt zugeschnitten werden. Einige Einstellungen bleiben ein Privileg von Administratoren (Ausschluss von POSTs, Rollen/Berechtigungen, Stimmverjährung).
* (New) Im Drop-Down für existierende Feldnamen (im Tab der Meta-Feld-Definition) erscheinen ‚WIEDERHESTELLUNG VON‘-Einträge zur Wiederherstellung verwaister Feldnamen mit noch immer vorhandenen Daten in der Datenbank.
* (New) Noch existierende Daten in der Datenbank von verwaisten Meta-Feld-Namen können gelöscht werden, falls sie nicht mithilfe der obigen neuen Funktion wiederhergestellt werden.
* (Tweak) Beim Klick auf den ‚Lösche verwaiste Meta-Feld-Einträge in der Datenbank‘-Button erscheint ein Bestätigungs-Popup, das die Wiederherstellung von existierenden Daten erklärt, bevor diese wirklich gelöscht werden.
* (Fix) Einige einige kleine Code- und String-Verbesserungen sowie einige Korrekturen zur Stabilitätsverbesserung.

#### 1.9.1.2
* (Fix) Prüfe und korrigiere die Administrator-capability ‚manage_foodle‘, weil die Re-Aktivierung von Plugins offenbar die Plugin-eigene Aktivierung nicht ausführt (das Deaktivieren und erneute Aktivieren des Plugins würde das auch bewerkstelligen).

#### 1.9.1.1
* (New) Der Administrator kann die Foodle-Meta-Felder in den Benutzerprofilen sehen, auch wenn diese für die Benutzer ausgeschaltet sind (in diesem Fall markiert mit einem rot-gestrichelten Rand).
* (New) Im Admin-Menu-Toolbar wurde das Foodle-Menu mit Untermenüs hinzugefügt. Es kann in den Foodle-Einstellungen ein- und ausgeschaltet werden.
* (New) Die Capability ‚manage_foodle‘ wurde für zukünftige Funktionalitäten eingeführt.
* (Tweak) Dem Meta-Feld-Shortcode wurde ein Link zum Benutzerprofil hinzugefügt.
* (Tweak) Die CSS-Klassen ‚foodle-extra-button‘ und ‚foodle-extra-date-delete‘ wurden hinzugefügt, um die ‚foodle-extra-…‘ CSS-Klassen zu vervollständigen.
* (Fix) Ein String ersetzt.

#### 1.9.0.0
* (New) Ein Shortcode, um die Foodle-Meta-Felder überall im Frontend zugänglich zu haben.
* (New) Der Zugriff auf die Foodle-Meta-Felder im Benutzerprofil kann in den Foodle-Einstellungen abgeschaltet werden.
* (Tweak) Einige CSS-Klassen wurden eingeführt, um das Aussehen der Foodle-Meta-Felder im Frontend zu kontrollieren.
* Einige kleinere Optimierungen und Textkorrekturen.

#### 1.8.8.1
* (Fix) Vermeide Warnungen im Nicht-Admin-Bereich.

#### 1.8.8.0
* (Tweak) Zeige eine Farbvorschau bei der Eingabe der Foodle-Menüfarbe und begrenze die Eingabe auf HEX-Zeichen.
* (Fix) Erlaube das Löschen von Input-Feldern des Typs ‚foodle-date‘.

#### 1.8.7.7
* (Tweak) Sicherheitsabfragen (Bestätigungen) vor dem Speichern können jetzt deaktiviert werden.
* (Fix) Einige kleinere Korrekturen und Verbesserungen.

#### 1.8.7.6
* (Tweak) Einige wenige zusätzliche Bestätigungs-Abfragen.
* (Tweak) Einige wenige Text-Korrekturen.

#### 1.8.7.5
* (Tweak) Das Message/Informations-System von Foodle wurde verbessert
* (Tweak) Die Robustheit des Codes wurde verbessert.

#### 1.8.7.4
* (Tweak) Zur Vermeidung von Missverständnissen: zwei WARNUNGen wurden in INFOs, eine WARNUNG in einen FEHLER umgewandelt.

#### 1.8.7.3
* (New) Eine graphische Information wurde in jeder Poll-Editier-Seite von Democracy hinzugefügt, ob das Speichern der IP für eine Umfrage ein- oder ausgeschaltet ist.
* (Tweak) Der ‚foodle-date‘ Input verhindert nun die Eingabe JEDER Taste.

#### 1.8.7.2
* (Fix) Ein HTML-ID-Konflikt wurde beseitigt.

#### 1.8.7.1
* (Fix) Existierende Felder wurde wegen eines Bugs nicht immer deaktiviert (Fehler durch die letzte Version).

#### 1.8.7.0
* (New) Einführung des neuen Input-Typs ‚foodle-date‘, um das Eingabeformat eines Datums basierend auf dem Format in den Foodle-Einstellungen zu kontrollieren.

#### 1.8.6.2
* (Tweak) Einige Verbesserungen bei Meldungen und Bestätigungsabfragen.

#### 1.8.6.1
* (Tweak) Eine Tooltip-Warnung bzgl. der Löschung von Meta-Feld-Einträgen in der Datenbank wurde ergänzt.
* (Fix) Leicht angepasste Position der Tooltip-Warnung, um ein Flickern an rechten Rändern zu vermeiden.

#### 1.8.6.0
* (New) Einführung von HTML-Input-Typen, um die Eingaben im Benutzer-Profil zu formatieren.
* (New) Eine Option, um verwaiste Meta-Feld-Einträge zu löschen, die noch in der Datenbank gespeichert sind.
* (Fix) Einige Original-Strings und ihre Übersetzung ins Deutsche wurden verbessert.

#### 1.8.5.2
* (Fix) Format der FAQs im Hilfe-Tab korrigiert.

#### 1.8.5.1
* (New) Zeige FAQs im Hilfe-Tab.

#### 1.8.5.0
* (New) Warnung für Democracy und Foodle vor dem Verlassen der Seite, falls Eingabefelder oder Auswahlen editiert aber noch nicht gespeichert wurden (funktioniert nicht mit IOS).

#### 1.8.4.0
* (New) Das Ein- und Ausschalten der Selektionsmöglichkeit von Meta-Feldern als linke Kategorie-Spalte in der Foodle-Tabelle wäre ergänzt. Deshalb wurde die Meta-Feld-Definition ein wenig neu angeordnet.
* (Tweak) Einige Texte wurden verbessert, um mehr Klarheit zu erzeugen.
* (Tweak) Democracy und Doodle werden beieinander im WordPress-Untermenü Einstellungen angezeigt.

#### 1.8.3.0
* (Fix) Getestet und angepasst, um mit WordPress 6.2 zu funktionieren.

#### 1.8.2.5
* (Fix) Fehlerkorrektur eines Fehlers, der in Version 1.8.2.4 entstand.

#### 1.8.2.4
* (New) Eine graphische Information wurde in der Poll-Liste von Democracy hinzugefügt, ob das Speichern der IP für eine Umfrage ein- oder ausgeschaltet ist.

#### 1.8.2.3
* (Tweak) Einige Tooltips wurden ergänzt sowie ein paar Formatierungen.

#### 1.8.2.2
* (Fix) Stellt sicher, dass Shortcodes (z.B. [foodle-link-democracy-poll]) auch innerhalb von [democracy_archives] ausgeführt werden.
* (Tweak) Der String „From posts“ aus dem Shortcode [democracy_archives] wurde angepasst und ist jetzt übersetzbar.
* (Tweak) Einige weitere Optimierungen bei der Formatierung und in der Markierung eigener Abstimmungen.
* (Tweak) Die CSS-Klasse ‚foodle-reminder-email-area‘ wurde ergänzt.

#### 1.8.2.1
* (Tweak) Einige Verbesserungen bei den Formatierungen

#### 1.8.2.0
* (New) Hinweise erscheinen jetzt, wenn die Log- und IP-Speicheroption von Democracy Poll abgeschaltet ist und Foodle deshalb nicht arbeiten kann.
* (Tweak) Ein Button wurde hinzugefügt, um zu den Foodle-Einstellungen in einer Poll-Admin-Seite zu springen.

#### 1.8.1.0
* (Tweak) Weitere Optimierung der IP-Löschfunktion pro Abstimmung

#### 1.8.0.1
* (Fix) Eine kleine Sprachkorrektur

#### 1.8.0.0
* (New) Erlaubt es, die gespeicherten IP-Adressen individueller Abfragen beim Abstimmen zu löschen. Dies erhält die volle Funktionalität, selbst wenn sich einige Abstimmende dieselbe IP-Adresse teilen. Foodle benötigt dennoch die Aktivierung des Speicherns von IP-Adressen in den Democracy Poll Einstellungen!

#### 1.7.3.2
* Ein paar CSS-Optimierungen für die Klasse ‚foodle-link-button‘.

#### 1.7.3.1
* Einige CSS-Optimierungen.

#### 1.7.3.0
* Code-Optimierung um unter bestimmten Bedingungen PHP-Warnungen zu vermeiden.
* Eine neue CSS-Klasse „foodle-sort-is“ wurde eingeführt, welche die existierende CSS-Klasse „foodle-sort-button“ ergänzt (beide initial jetzt auf „white-space: nowrap;“ gesetzt).

#### 1.7.2.1
* Kleine Korrekturen der Rechtschreibung und der Sprachdateien.

#### 1.7.2
* Kleine Verbesserungen im Frontend CSS, um mit mehr Themen automatisch zu funktionieren.
* Einige CSS-Klassen für die Foodle-Tabelle zur besseren Adressierbarkeit ergänzt.
* Intensiver Test mit der WordPress 6.1.1 Version.

#### 1.7.1
* In jedem Umfrage-Editierfenster von Democracy Poll wurde ein erläuternder Hinweis für die Mehrfachauswahl-Option ergänzt.

#### 1.7.0
* Ein Shortcode wurde ergänzt, mit dessen Hilfe man die Anzeige bestimmter Foodle IDs in Democracy Poll Archiv-Listen verhindern kann.
* Priority: low<br>
Intensiver Test mit der WordPress 6.0.2 Version.

#### 1.6.0
* Optimierter Sortieralgorithmus für die Sortierung der Meta-Felder, da unter bestimmten Bedingungen eine korrekte Sortierung verhindert wurde.
* Stelle bitte sicher, keine Zeile mit Leerzeichen zu beginnen!
* Intensiver Test mit der WordPress 6.0.1 Version.

#### 1.5.6
* Optimiertes Verhalten der HTML textarea mit Zeilenumbrüchen (Meta-Felder-Sortierung), die unter bestimmten Bedingungen auftrat.
* Stelle bitte sicher, keine Zeile mit Leerzeichen zu beginnen!
* Intensiver Test mit der WordPress 5.9.3 Version.

#### 1.5.5.7
* Korrigiert einen in Version 1.5.5.5 eingeführten AJAX-Fehler, welcher – in einigen Fällen – die Ausgabe eines AJAX-Aufrufs verhindert.

#### 1.5.5.6
* Weitere SQL-Optimierung.

#### 1.5.5.5
* Verhindere eine Anzeige, wenn es die (im Shortcode angegebene) Umfrage nicht gibt.
* Einige SQL-Optimierungen

#### 1.5.5.4
* Ein Hinweis wurde hinzugefügt, ob markierte Abstimmende in den Antwort-Spaltensummen gezählt werden oder nicht.
* Verbesserung #9 der Kompatibilität mit PHP 8.0.
* Einige CSS-Verbesserungen.

#### 1.5.5.3
* Verbessertes Tick-Image (grüner Haken) mit verbesserter Größe.
* Verbesserter Hintergrund der Foodle-Tabelle.

#### 1.5.5.2
* Das Zählverhalten und das CSS Farbschema wurde für First-Come/First-Serve Antworten verbessert.
* Verbesserung #8 der Kompatibilität mit PHP 8.0.

#### 1.5.5.1
* Korrigiert: Sicherstellen, dass markierte Benutzer per Default NICHT mitgezählt werden.

#### 1.5.5.0
* Für jede einzelne Umfrage kann festgelegt werden, ob ein markierter Benutzer gezählt wird (in der Spaltensumme von Antworten und in einer First-Come/First-Serve Antwort).
* Die CSS-Klasse ‚foodle-cell-is-marked-in‘ wurde hinzugefügt für Zellen mit den Namen markierter Benutzer, wenn sie in der Foodle-Tabelle mitgezählt werden.

#### 1.5.4.1
* Die Code-Position eines Übersetzungs-Strings wurde korrigiert.

#### 1.5.4.0
* Die Anzeige „Unbekannter Benutzer“ wurde hinzugefügt, wenn der abstimmende Benutzer in der Datenbank nicht bekannt ist.
* Verbesserung #7 der Kompatibilität mit PHP 8.0.

#### 1.5.3.0
* Erfolgreich mit WordPress 5.8 getestet.
* Den Hilfe-Tabs wurden Links zu den Foodle-Einstellungen hinzugefügt.

#### 1.5.2.0
* Die Kopfzeile oberhalb der Foodle-Tabelle ist nun Teil der Foodle-Einstellungen.
* Eine fehlende Hilfe-String-Übersetzung wurde hinzugefügt und mit den Einstellungen verknüpft.

#### 1.5.1.0
* Der Parameter ’status‘ wurde dem Shortcode ‚foodle-link-democracy-poll‘ hinzugefügt, um die Link-Button Anzeige unter der Bedingung ‚logged-in‘ und/oder ’not-logged-in‘ festzulegen.

#### 1.5.0.0
* Der Democracy Poll Shortcode erlaubt jetzt die Verwendung von Shortcodes innerhalb seines eigenen Textfeldes (unterhalb der eigentlichen Umfrage).
* Ein neuer Parameter ‚horizontal‘ wurde dem Shortcode ‚foodle-link-democracy-poll‘ für die horizontale Ausrichtung des Buttons hinzugefügt (left, center, right).
* Der Shortcode ‚foodle-link-democracy-poll‘ akzeptiert jetzt ’self‘ als id-Inhalt zur Verwendung innerhalb des eigenen Textfeldes von Democracy Poll (unterhalb der eigentlichen Umfrage).
* Die entsprechende CSS-Klasse ‚.foodle-link-button‘ wurde hinzugefügt für den Button, der durch den Shortcode ‚foodle-link-democracy-poll‘ benutzt wird.
* Mit dem oben Genannten wird eine Verwendung, wie z.B. [foodle-link-democracy-poll id=“self“ not_same=“true“ verbose=“false“ horizontal=“center“] interessant.
* An einigen noch fehlenden Stellen wurde Text bzw. wurden Hinweise in <code>&lt;div&gt;&lt;/div&gt;</code> eingeschlossen.

#### 1.4.9.3
* Vermeidet es, bestehende User-Meta-Felder zur Feldauswahl anzubieten, die Array-Inhalt besitzen.
* Der Parameter ‚verbose‘ wurde dem Shortcode [foodle-link-democracy-poll] hinzugefügt.
* An einigen Stellen wurde Text bzw. wurden Hinweise in <code>&lt;div&gt;&lt;/div&gt;</code> eingeschlossen.
* Das Design des Refresh-Buttons wurde erneuert.

#### 1.4.9.2
* Verbesserung #6 der Kompatibilität mit PHP 8.0.

#### 1.4.9.1
* Korrektur der Platzierung des ‚Aktualisiere‘-Buttons, wenn mehrere Ergebnisanzeigen auf eine Seite / einem Post vorhanden sind.

#### 1.4.9.0
* In beiden Ergebnisanzeigen (vor und nach dem Abstimmen) wurde ein optionaler ‚Aktualisiere‘-Button hinzugefügt. Beide Optionen können individuell für jede Umfrage id in der zugehörigen Administrationsseite von Democracy Poll-Administrationsseite ausgewählt werden.
* Die zugehörige CSS-Klasse ‚.democracy-refresh-button‘ wurde ebenfalls ergänzt. Allerdings benutzen der ‚Aktualisiere‘-Button auch die CSS-Klasse ‚.dem-button‘ und folgt damit den Democracy CSS-Einstellungen, falls nichts anderes festgelegt wird.
* Verbesserung #5 der Kompatibilität mit PHP 8.0.
* Kleinere Code- und Formatverbesserungen.

#### 1.4.8.1
* Die CSS-Klassen ‚.democracy-voted‘ und ‚.democracy-not-voted‘ wurden zur existierenden CSS-Klasse ‚.democracy‘ und die CSS-Klasse ‚.democracy-your-vote‘ in das Ergebnis-Display der Umfragen hinzugefügt – alle drei, um für eine CSS-Verwendung unterscheiden zu können.

#### 1.4.8.0
* Die CSS-Klassen ‚democracy-voting‘ und ‚democracy-results‘ wurden zur existierenden CSS-Klasse ‚democracy‘ hinzugefügt, um für eine CSS-Verwendung unterscheiden zu können.

#### 1.4.7.0
* – Da der Haupt-Shortcode sinnvollerweise nur für registrierte Benutzer entwickelt wurde, ist er jetzt für andere Zwecke deaktiviert.
* – Alle anderen Funktionen arbeiten unberührt von dieser notwendigen Einschränkung.

#### 1.4.6.0
* Verbesserung #4 der Kompatibilität mit PHP 8.0.
* Die Code-Struktur und dessen Robustheit wurden weiter verbessert.
* Die CSS-Klasse ‚foodle-statistics-check-table‘ wurde für das entsprechende Dashboard-Widget / den entsprechenden Shortcode hinzugefügt.

#### 1.4.5.0
* Verbesserung #3 der Kompatibilität mit PHP 8.0.
* Bessere Cross-Browser-Kompatibiliät bzgl. des Designs (z.B. IE, Safari, Firefox).

#### 1.4.4.0
* Einige Formatanpassungen und Code-Verbesserungen.

#### 1.4.3.1
* Das Verhalten der Tabellenbreite und das Verhalten der Tabellenspalten-Breite – während eine Zeile bewegt wird – wurde ‚verschönert‘.

#### 1.4.3.0
* Verbesserung #2 der Kompatibilität mit PHP 8.0.
* Korrigiertes Verhalten während der Registrierung eines neuen Benutzers.
* Verbesserte Erkennung von ungültigen User-Meta-Feldern im Benutzerprofil.

#### 1.4.2.0
* Verbessertes Verhalten des Foodle-Checks (Dashboard-Widget &amp; Shortcode), um mit Umfragen ohne Antworten umzugehen.
* Verbessertes Verhalten des Foodle-Checks (Dashboard-Widget &amp; Shortcode), um mit Umfragen ohne Antworten umzugehen.
* Verbessertes Verhalten des Foodle-Checks (Dashboard-Widget &amp; Shortcode), um mit Umfragen ohne Antworten umzugehen.

#### 1.4.1.0
* Verbesserung #1 der Kompatibilität mit PHP 8.0.

#### 1.4.0.2
* Stellt sicher, dass jquery-ui-sortable aktiv ist und verlasse dich nicht darauf, dass andere Plugins diesen Job bereits erledigt haben.

#### 1.4.0.1
* Vermeide die unter bestimmten Bedingungen erscheinende Meldung, ‚is_plugin_active()‘ sei nicht definiert (kontrolliert die Abhängigkeit zwischen Foodle und Democracy Poll).

#### 1.4.0.0
* Die Foodle-Backend-Tooltips (Hilfe &amp; Warnung) sind jetzt im Frontend (und Backend) zur „Überall-Verwendung“ durch den Administrator verfügbar.
* Das individuelle Backend-CSS und Backend-Javascript/jQuery von Foodle ist nun auf die Foodle-Admin-Seiten beschränkt, um anderswo unnötiges Laden zu vermeiden.
* A few format adaptations in the back end.


#### 1.3.1.0
* Das manuelle Verschieben von Tabellenzeilen im Backend (zum Sortieren) funktioniert jetzt auch auf Touch-Screens (Touch Punch).
* Inadvertent scroll-up upon row moving is being prevented - even for newly added (and not yet saved) rows.
* Row swapping is initiated as soon as the pointer hovers above another row.
* Minor mouse pointer corections.

#### 1.3.0.0
* In the metafield definition table, rows can now be dragged manually to generate a new sorting order.
* In the same manner, the Foodle user capabilities table can be sorted manually as well.
* A few jQuery use improvements.

#### 1.2.3.0
* Further improved timing of initialization events (user_meta, shortcodes, and so on).
* Reduced javascript output size by combining some elements.
* Avoid unnecessary duplication of output.

#### 1.2.2.1
* Logic improvements to avoid unnecessary function calls.
* A few page format enhancements, e.g. with solo="true", 'foodle_table_top_spacing' is no longer used in order to improve administrator layout control.

#### 1.2.2.0
* New shortcode to display content depending on roles. Can e.g. be used to display the Democracy Poll archive or certain polls for selected roles only. Can as well be used for anything in your site.

#### 1.2.1.0
* AJAX improved to avoid potential conflicts with other plugins.

#### 1.2.0.1
* Some explaining strings still needed to be updated following the big move in 1.2.0.0.

#### 1.2.0.0
* Full shortcode flexibility added (thus improving vs. 1.1.6.0), including several Foodle shortcodes with individual parameters for one Democracy Poll on the same page/post.
* Individual Foodle AJAX parameters on the front end are now stored in user-meta in order to avoid any potential conflicting scenarios.
* Added CSS classes 'foodle_democracy_top_spacing' and 'foodle-table-headline'.
* Format improvements in the email reminder area and the Foodle table area.
* The shortcode parameter 'solo="true"' will not only switch off the email reminder area and the headline above the Foodle table but the date column as well, if hidden (this column is hidden and only visible for selected users, when 'show_date="false"').
* Minor code and stability improvements.

#### 1.1.7.0
* Small AJAX bug corrected (introduced with 1.1.6.0).

#### 1.1.6.0
* Several Democracy Poll shortcodes and several related Foodle shortcodes on the same page/post are possible now. However, several Foodle shortcodes for the same poll id will further not be allowed for the sake of the dynamic AJAX interaction. But - if really needed - you may choose to switch AJAX off on such pages/posts (see the Foodle Settings).
* A number of further CSS classes added (see the tips tab) for more administrator design control.

#### 1.1.5.0
* Format error in email-reminder-area corrected.
* Foodle table (column-width) optimized for columns with no responses so far.
* Potential division-by-zero error removed.
* Added CSS class 'foodle-button'.
* Minor improvements.

#### 1.1.4.0
* A few visibility improvements.

#### 1.1.3.0
* Minor adjustments and stability enhancements.

#### 1.1.2.0
* A few strings precised and German translations adapted.
* Position of donation button moved to help tabs.
* Foodle admin footer beautified.

#### 1.1.1.0
* Enhanced check of regular expressions incl. error display upon form submit.
* Strings further optimized and German translation completed.

#### 1.1.0.9
* Missing translation strings completed.

#### 1.1.0.8
* Optimized input validation including Regular Expressions.
* Optimized a few strings.

#### 1.1.0.7
* Page format error corrected. Was introduced with 1.1.0.6 unintentionally.

#### 1.1.0.6
* Previous reminders are shown as well for closed polls or polls, where reminders are switched off.
* Display optimization for answers marked radio ('••') when in radio polls anyway.

#### 1.1.0.5
* Bug in statistics for email reminders corrected.

#### 1.1.0.4
* Added tips tab content: How to handle own CSS styles for the Democracy Poll and Foodle front end.
* Email placeholder added: {user-login}.

#### 1.1.0.3
* Activation conditions checks upon plugin activation and during operation were optimized.
* Minor enhancements in the tips tab.

#### 1.1.0.2
* Minor tips table and CSS adjustments.

#### 1.1.0.1
* Tested ok with WordPress 5.7.1.

#### 1.1.0.0
* Added Democracy Poll enhancement to allow mixed polls (checkboxes and radiobuttons in one poll).
* Added Regular Expressions to control user profile fields.
* Added full control of categories per poll from within the Democracy Poll edit screen.
* Added further Foodle parameter settings.

#### 1.0.0.0
* First stable version with all initial features.
