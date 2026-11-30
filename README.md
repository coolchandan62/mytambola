# 🎟️ Tambola / Housie — JSON Server Edition

A complete, self-hosted **Tambola (Housie / Bingo)** game you can run on any PHP server — **no database required**. Everything (games, tickets, called numbers, winners) is stored in simple JSON files on disk.

It ships with three polished, mobile-friendly screens:

| Screen | Who uses it | What it does |
| --- | --- | --- |
| 🎛️ **Admin Board** | The host | Create games, add/scan tickets, call numbers, award prizes |
| 📺 **Audience Board** | Anyone watching (TV / projector / phones) | Big "last number" ball, last 5, remaining count, live number grid |
| 🎫 **Player Ticket** | Each player | Personal ticket on their phone, tap to mark numbers |

> Built with plain **PHP + vanilla JS + CSS**. Zero build step, zero dependencies, zero SQL.

---

## 📑 Table of Contents

- [Features](#-features)
- [How It Works](#-how-it-works)
- [Screens & Roles](#-screens--roles)
  - [Admin (the host)](#admin--the-host)
  - [Players](#players)
  - [Audience Board](#audience-board--public)
- [Prize Categories](#-prize-categories)
- [Getting Started](#-getting-started)
- [Configuration](#-configuration)
- [AI Ticket Scanning (optional)](#-ai-ticket-scanning-optional)
- [Project Structure](#-project-structure)
- [Data Storage](#-data-storage)
- [Security Notes](#-security-notes-read-before-going-public)
- [Tech Stack](#-tech-stack)
- [License](#-license)

---

## ✨ Features

- 🎲 **Classic 90-number Tambola** — standard 9×3 Housie tickets (15 numbers each), auto-generated.
- 🎛️ **Admin control board** — create games, manage players, and call numbers from one place.
- ▶️ **Manual & Auto calling** — call the next number by hand, or let **Auto Call** draw one every `5s / 7s / 8s / 10s` with a pause/resume button.
- 🔊 **Voice announcer** — numbers are spoken aloud using the browser's speech engine (forced to **English** so it reads naturally on every device).
- 📺 **Public audience board** — a big-screen friendly view with a giant "last number" ball, the last five numbers, remaining count, and the full 1–90 grid. Protected by a short passcode.
- 🎫 **Per-player tickets** — every player gets a private share link to their own ticket; they tap numbers to mark them, and marks are saved on the server.
- 🏆 **Prize categories & money** — First Five, lines, four corners, full house, each with configurable number of winners and prize amounts.
- 🔄 **Real-time sync** — a number called on the admin board shows up on the audience board (and vice-versa) within ~1.5 seconds, via lightweight polling.
- 🤖 **AI ticket scanning (optional)** — snap a photo of a printed ticket and let Google Gemini read the grid for you.
- 📱 **Fully responsive** — separate, hand-tuned layouts for desktop (fixed, no-scroll) and mobile (scrollable, compact).
- 🗄️ **No database** — everything persists to JSON files under `data/games/`.

---

## 🧠 How It Works

1. The **host** logs into the Admin Board with a password.
2. The host **creates a game** (it gets a short numeric id, e.g. `454`) and adds players. Each player gets a random, auto-generated ticket. Tickets can also be **typed in** or **scanned from a photo**.
3. The host shares:
   - a **private ticket link** with each player, and
   - the **audience board link + passcode** with everyone watching.
4. The host **calls numbers** — one at a time, or on Auto Call. Each number is highlighted on the grid, spoken aloud, and pushed to every connected screen.
5. **Players tap** the called numbers on their phone to mark their ticket.
6. When someone completes a pattern (a line, corners, full house…), the host **awards the prize** from the Admin Board.

All game state lives in a single JSON file per game, so games survive restarts and can be backed up by simply copying a file.

---

## 🖥️ Screens & Roles

### Admin — the host

**URL:** `/admin` (redirected from `/`) · **Login required**

The admin is the heart of the game. From here the host can:

- **Create & switch between games.**
- **Add players** — auto-generate a valid Housie ticket, type one manually, or **scan a printed ticket photo** (AI).
- **Copy each player's private "Share link".**
- **Call numbers** — `▶ Call Next`, or `⟳ Auto Call` with an interval selector and `⏸ Pause`.
- **Toggle the voice announcer** on/off.
- **See the live number board** (the admin board is *always* visible, regardless of the audience-board visibility toggle).
- **Manage prizes** — enable/disable categories, set number of winners per category, set prize money, and mark winners.

### Players

**URL:** `/play?token=<share-token>` · **No login** (the secret token *is* the access)

Each player opens their personal link on a phone and sees:

- Their ticket as a 9×3 grid.
- A tap-to-mark interaction — tapping a number highlights it as "hit".
- Their progress (e.g. *marked 7 / 15*) and the most recent called numbers.

Marks are stored server-side, so a player can refresh or switch devices and keep their progress.

### Audience Board — public

**URL:** `/board?game=<game-id>` · **Passcode protected**

A clean, big-screen view intended for a TV, projector, or shared phones. It shows:

- A large **"last number"** ball.
- **Last five numbers** and the **remaining count**.
- The full **1–90 board**, with called numbers lit up.

Access is gated by a short **5-character passcode** (set per game), so the URL can stay simple (`?game=454`) while still keeping casual viewers out until you share the code. The host can also **hide the board grid** on this page for a compact, ball-only view — without affecting the admin screen.

---

## 🏆 Prize Categories

| Key | Prize | Win condition |
| --- | --- | --- |
| `first5` | **First Five** | First to mark any 5 numbers |
| `row1` | **Top Line** | Complete the first row |
| `row2` | **Middle Line** | Complete the second row |
| `row3` | **Bottom Line** | Complete the third row |
| `corners` | **Four Corners** | Mark the 4 corner numbers of the ticket |
| `full` | **Full House** | Mark all 15 numbers |

Each category can be **enabled/disabled**, given a **number of winners**, and assigned **prize money** from the Admin Board.

---

## 🚀 Getting Started

### Requirements

- **PHP 8.0+** (uses `str_contains`, `hash_equals`, etc.)
- A web server — **Apache (XAMPP)** or **nginx**
- A writable `data/` directory
- *(Optional)* A Google Gemini API key for AI ticket scanning

### Run locally with XAMPP

1. Copy the project into your web root, e.g. `C:\xampp\htdocs\tambola_json_server`.
2. Start **Apache** from the XAMPP control panel.
3. Open <http://localhost/tambola_json_server/admin>.
4. Log in with the admin password from `config.php`.

> The included `.htaccess` enables "pretty" URLs (`/login` → `login.php`) on Apache.

### Run on a server (nginx)

nginx ignores `.htaccess`. Either keep `.php` in URLs (the app does this automatically when `pretty_urls` is off), or add a `try_files` rule. A sample config is provided in [`nginx-pretty-urls.conf`](nginx-pretty-urls.conf).

---

## ⚙️ Configuration

All environment settings live in **`config.php`**, which auto-detects whether you're running **locally** or on your **production host**:

```php
$server_hosts = ['utility.webdescent.com', 'www.utility.webdescent.com'];
```

Key settings per environment:

| Setting | Meaning |
| --- | --- |
| `base_path` | Sub-folder the app is served from |
| `https` | Whether to build HTTPS URLs & secure cookies |
| `pretty_urls` | `true` on Apache (`.htaccess`), `false` on nginx |
| `password` | **Admin login password** |
| `gemini_api_key` | Google Gemini key (only needed for ticket scanning) |
| `gemini_model` | Gemini model used for scanning |

> ⚠️ Change `password` to your own before using this anywhere real. See [Security Notes](#-security-notes-read-before-going-public).

---

## 🤖 AI Ticket Scanning (optional)

The Admin Board can read a **photo of a printed ticket** and turn it into a digital grid using **Google Gemini**:

1. Get a key from [Google AI Studio](https://aistudio.google.com/apikey).
2. Put it in `config.php` as `gemini_api_key`.
3. In the Admin Board, choose the **scan** option when adding a player and upload/take a photo.

If no key is set, the rest of the app works perfectly — you just add tickets manually or auto-generate them.

---

## 📂 Project Structure

```
tambola_json_server/
├── index.php              # Redirects to the admin board
├── login.php              # Admin login screen
├── admin.php              # 🎛️ Host control board (create games, call numbers, prizes)
├── board.php              # 📺 Public audience board (passcode-protected)
├── play.php               # 🎫 Per-player ticket page (share-token access)
├── api.php                # JSON API (all server actions)
├── config.php             # Host detection, URLs, password, API keys
├── .htaccess              # Apache pretty-URL rules
├── nginx-pretty-urls.conf # Sample nginx rewrite config
└── data/
    ├── .htaccess          # Blocks direct web access to data
    └── games/
        ├── .htaccess
        └── <game-id>.json # One file per game (state, tickets, called numbers…)
```

### API actions (`api.php`)

| Action | Method | Purpose |
| --- | --- | --- |
| `session` / `login` / `logout` | — | Admin auth |
| `list` / `get` | GET | List games / load one game |
| `save` | POST | Persist a game (admin) |
| `delete` | POST | Delete a game |
| `board_meta` / `board_unlock` | GET/POST | Audience-board metadata & passcode unlock |
| `board` / `board_draw` | GET/POST | Read board state / draw the next number |
| `player` / `mark` | GET/POST | Load a player's ticket / mark a number |
| `scan_ticket` | POST | AI photo → ticket grid (Gemini) |

---

## 🗄️ Data Storage

Each game is a single JSON file at `data/games/<game-id>.json` containing:

- `called` — the numbers drawn so far
- `players[]` — each with a `name`, `ticketNo`, `shareToken`, `grid`, and `marked[]`
- `categoriesEnabled`, `categoryCounts`, `prizeSlots`, `prizeMoney`, `winners`
- `boardVisible`, `boardPasscode` — audience-board controls

To **back up** a game, copy its JSON file. To **reset**, delete it (or use the admin delete action).

---

## 🔒 Security Notes — read before going public

This project is designed for **private, host-run games**, not for hardened public deployment. Before you push this repository to a **public** GitHub:

- 🚨 **Rotate your secrets.** `config.php` currently contains a real **admin password** and a **Gemini API key** in plaintext. If these have ever been committed, treat them as compromised — **change the password** and **revoke/regenerate the Gemini key** in Google AI Studio.
- 🙈 **Don't commit real secrets.** Consider keeping a committed `config.example.php` with placeholders, adding the real `config.php` to `.gitignore`, and loading secrets from environment variables instead.
- 🗂️ **Ignore game data.** Add `data/games/*.json` to `.gitignore` so you don't publish players' names and tickets.
- 🔑 Access control is intentionally lightweight: the admin is a single shared password, players are gated by an unguessable share token, and the audience board by a short passcode. That's fine for a party game — don't store anything sensitive in it.

A suggested `.gitignore`:

```gitignore
# Local secrets & game data
config.php
data/games/*.json
```

---

## 🧩 Tech Stack

- **PHP 8** — server logic & JSON file storage (no database)
- **Vanilla JavaScript** — polling-based real-time sync, ticket marking, number calling
- **Web Speech API** — English voice announcements
- **CSS** — responsive, hand-tuned desktop & mobile layouts
- **Google Gemini** *(optional)* — AI ticket photo recognition

---

## 📜 License

Released under the [MIT License](LICENSE) — free to use, modify, and distribute.

---

<p align="center">Made for fun, family game nights, and office parties. 🎉</p>
