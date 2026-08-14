# Learning Jujutsu 🥋
## Or: `jj` for the rest of us

This repo exists only for playing around with `jj`.

Have fun!

## Cheatsheet
| Aktion / Anwendungsfall | Git-Befehl | `jj`-Pendant | Besonderheit in `jj` |
| :--- | :--- | :--- | :--- |
| **Status anzeigen** | `git status` | `jj status` | Zeigt direkt den aktuellen Commit und geänderte Dateien an. |
| **Änderungen sehen (Diff)** | `git diff` | `jj diff` | Kein Staging nötig – zeigt sofort alle lokalen Dateiänderungen. |
| **Dateien vormerken (Staging)** | `git add <file>` | *(Nicht nötig)* | In `jj` landet jede Änderung **automatisch** im aktuellen Commit (`@`). |
| **Arbeitsbereich sichern / Commit** | `git commit -m "msg"` | `jj describe -m "msg"` | Gibt deinem aktuellen Commit (`@`) eine Nachricht. |
| **Letzten Commit anpassen** | `git commit --amend` | `jj describe` | Passt die Nachricht des aktuellen Commits an. Code-Änderungen fließen automatisch ein. |
| **Neuen Zweig/Commit starten** | `git checkout -b <branch>` | `jj new` | Erstellt einen neuen leeren Commit über deinem aktuellen. |
| **Ab `main` neu starten** | `git checkout main && git checkout -b feature` | `jj new main` | Erstellt direkt einen neuen Commit, der auf `main` aufbaut. |
| **Verlauf anzeigen** | `git log --graph --oneline` | `jj log` | Zeigt den Commit-Graphen farbig und inklusive Change-IDs an. |
| **Zu anderem Commit wechseln** | `git checkout <commit-id>` | `jj edit <change-id>` | Macht den gewählten Commit zum aktiven Arbeitsbereich (`@`). |
| **Änderung in alten Commit schieben** | `git commit --fixup` + `git rebase -i` | `jj absorb` | **Superkraft:** Schiebt Änderungen automatisch in die richtigen älteren Commits. |
| **Git-Branch anlegen (Bookmark)** | `git branch <name>` | `jj bookmark create <name>` | In `jj` heißen Branches *Bookmarks*. |
| **Bookmark verschieben** | `git branch -f <name> <commit>` | `jj bookmark move <name> --to <id>` | Zieht ein Bookmark manuell auf einen bestimmten Commit. |
| **Code zu Remote pushen** | `git push origin <branch>` | `jj git push --bookmark <name>` | Lädt den Commit und das Bookmark zu GitHub hoch. |
| **Remote-Änderungen holen** | `git fetch` / `git pull` | `jj git fetch` | Holt den neuesten Stand vom Remote-Server. |
| **Remote-Branch löschen** | `git push origin --delete <branch>` | `jj git push --deleted` | Löscht alle lokal entfernten Bookmarks auch auf dem Remote. |
| **Letzten Befehl rückgängig machen** | `git reset --hard HEAD~1` (komplex) | `jj undo` | **Superkraft:** Macht die letzte `jj`-Operation (egal was) sofort rückgängig. |
