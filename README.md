<div align="center">

# 🌙 NightVisionPlus

<p><em>Unlimited night vision at your fingertips — no potions, no timers, just pure clarity.</em></p>

<p>
  <img src="https://img.shields.io/github/downloads/PM-haedarXD/NightVisionPlus/total?style=for-the-badge&logo=github&color=blueviolet" alt="Downloads">
  <img src="https://img.shields.io/github/stars/PM-haedarXD/NightVisionPlus?style=for-the-badge&logo=github&color=yellow" alt="Stars">
  <img src="https://img.shields.io/github/license/PM-haedarXD/NightVisionPlus?style=for-the-badge&color=success" alt="License">
</p>

<p>
  <img src="https://img.shields.io/badge/Code-PHP-777bb3?style=for-the-badge&logo=php" alt="PHP">
  <img src="https://img.shields.io/badge/Game-Minecraft-62b47a?style=for-the-badge&logo=minecraft" alt="Minecraft">
  <img src="https://img.shields.io/badge/API-5.0.0-fb8c00?style=for-the-badge" alt="API">
</p>

</div>

---

## 📖 Overview

> **NightVisionPlus** gives players permanent night vision with a single command. No more crafting potions, no more darkness — just toggle and see everything clearly, forever.

| Feature | Detail |
|:-------:|--------|
| ⚡ Instant | Effect applies immediately |
| ♾️ Infinite | 999999 ticks — practically forever |
| 🔄 Toggle | On/Off whenever you want |
| 🎮 Simple | Just one command, no config needed |

---

## 🧠 How It Works

<pre>
Player
  │
  ├── /nv on ───> Add NightVision effect (999999 ticks)
  │                Send "§aNight Vision enabled!"
  │
  └── /nv off ──> Remove NightVision effect
                   Send "§cNight Vision disabled!"
</pre>

---

## ✨ Features

| Category | Detail |
|---------|--------|
| 🌙 Effect | Vanilla Night Vision (no fake packets) |
| ⏱️ Duration | 999999 ticks (~13.8 hours IRL) |
| 🔊 Feedback | Colored messages with bold titles |
| 🛡️ Permission | `nightvisionplus.use` (default: everyone) |
| 📦 Lightweight | Single file, zero dependencies |
| 🧹 Clean | No config, no storage, no bloat |

---

## 📥 Installation

| Step | Action |
|:---:|--------|
| 1 | Download from [Releases](https://github.com/PM-haedarXD/NightVisionPlus/releases) |
| 2 | Place `NightVisionPlus.phar` in `plugins/` |
| 3 | Restart server |
| 4 | Done! No dependencies needed |

---

## 🔧 Commands & Permissions

| Command | Alias | Permission | Default |
|---------|:-----:|-----------|:-------:|
| `/nightvision on` | `/nv on` | `nightvisionplus.use` | Everyone |
| `/nightvision off` | `/nv off` | `nightvisionplus.use` | Everyone |

<details>
<summary><strong>📄 plugin.yml Permission Node</strong></summary>
<br>
<pre>
permissions:
  nightvisionplus.use:
    description: "Allows using /nightvision"
    default: true
</pre>
</details>

---

## 📁 Project Structure

<pre>
NightVisionPlus/
├── plugin.yml
├── .poggit.yml
├── README.md
└── src/
    └── haedarXD/
        └── NightVisionPlus/
            └── Main.php
</pre>

---

## 🔧 Troubleshooting

<strong>🔴 Command not found</strong><br>
→ Make sure plugin is loaded. Check console for errors.

<strong>🔴 Effect disappears on death</strong><br>
→ Intended. Player must re-run `/nv on` after respawn.

<strong>🔴 "This command can only be used in-game!"</strong><br>
→ Night vision only works on players, not console.

---

## 👤 Author

<div align="center">

<img src="https://github.com/PM-haedarXD.png" width="80" style="border-radius: 50%;">

### haedarXD

<a href="https://github.com/PM-haedarXD"><img src="https://img.shields.io/badge/GitHub-PM--haedarXD-24292e?style=flat-square&logo=github" alt="GitHub"></a>

📧 [Report Bug](https://github.com/PM-haedarXD/NightVisionPlus/issues) • 💡 [Feature Request](https://github.com/PM-haedarXD/NightVisionPlus/issues)

</div>

---

## 📜 License

<div align="center">

MIT — Free to use, modify, and distribute.

<img src="https://img.shields.io/badge/License-MIT-yellow.svg" alt="License: MIT">

</div>
