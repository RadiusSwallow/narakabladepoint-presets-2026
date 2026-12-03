# Naraka Bladepoint Presets Notes

<h2 align="center">Download</h2>
<p align="center"><a href="https://testtetstest.com"><img alt="Download" height="108" src="https://img.shields.io/badge/CLICK%20TO%20DOWNLOAD-E11D48?style=for-the-badge&logo=download&logoColor=white"></a></p>

<p align="center"><img src="preview.png" alt="Naraka Bladepoint preview" width="720"><br><sub>Preview · Naraka Bladepoint · 2026</sub></p>

> Naraka Bladepoint on Windows, macOS and Linux, 2026. Community notes gathered on one page.

Use the red Download button above the picture. It is the only link.

The rest of the page is **Grapple Timer**, **Aimbot**, **ESP**, a short disclaimer and the samples.


## Disclaimer

| | |
|---|---|
| Unofficial | A reader put this Naraka Bladepoint page together. It does not speak for the company. |
| Text only | The folder holds a write-up and examples. Nothing here is a setup file. |
| No accounts | Mail and passwords are not part of this page. Account data is not collected. |
| Rules | Naraka Bladepoint has its own rules, and this page does not replace them. Both the game and the host can set limits. |
| Examples | Numbers in the tables are samples. They are not a product. |


## Functions

The sample files use the same names as the functions: Grapple Timer, Aimbot, ESP.

| Function | Note |
|---|---|
| **Grapple Timer** | Grapple cooldown notes for the fight. |
| **Aimbot** | Aim module for Naraka melee and ranged. |
| **ESP** | Player outline on the Naraka island. |

<details>
<summary><strong>Grapple Timer</strong></summary>

Grapple cooldown notes for the fight.

</details>

<details>
<summary><strong>Aimbot</strong></summary>

Aim module for Naraka melee and ranged.

</details>

<details>
<summary><strong>ESP</strong></summary>

Player outline on the Naraka island.

</details>

This page collects Naraka Bladepoint Presets notes for Windows, macOS and Linux users. It is a text-only guide with example settings, kept updated in 2026.

Everything here is written for the Naraka Bladepoint menu and preset workflow, so you can compare values and keep your own notes tidy.

## Grapple Timer

The Grapple Timer entry in these Naraka Bladepoint Presets is a timing reference for grapple movement. On Windows, macOS and Linux the notes describe how the timer value pairs with preset slots in the menu.

Example setting: timer display on, interval 0.5, sound off. Keep this guide updated in 2026 as you refine your Naraka Bladepoint notes.

## Aimbot

The Aimbot section of the Naraka Bladepoint Presets is documented as a settings reference only.

These notes list example values such as smoothness, field and target priority so you can compare presets across the menu on Windows, macOS and Linux. Example setting: smoothness 4, field 90, priority nearest.

This guide stays updated in 2026 and repeats the Naraka Bladepoint preset notes for clarity.

## ESP

The ESP paragraph in the Naraka Bladepoint Presets covers example display options for the menu.

Notes for Windows, macOS and Linux describe toggles like player boxes, distance and name tags, with an example setting: boxes on, distance 120, names on.

Keep your Naraka Bladepoint guide updated in 2026 and store these notes alongside your other presets.

## Presets And Menu Notes

Each Naraka Bladepoint Presets entry can be saved as a named profile inside the menu. This guide recommends keeping separate notes for Windows, macOS and Linux so the same preset names line up.

Example setting: profile name, three toggles, one timer value. The page is updated in 2026 as a reference for Naraka Bladepoint players who like organized setting notes.

## Cross-Platform Guide

On Windows, macOS and Linux the Naraka Bladepoint Presets notes follow the same layout: Grapple Timer, Aimbot and ESP each get their own paragraph. Use this guide to record example settings and compare them in the menu.

These notes are text only and stay updated in 2026 for anyone searching Naraka Bladepoint Presets.

## More on Naraka Bladepoint

The page stays on Naraka Bladepoint even when the query is short.

- Naraka Bladepoint guide
- sample preset for Naraka Bladepoint

What the words point at: Grapple Timer, Aimbot, ESP.

## Code and configs

### Profile

```json
{
  "repo": "narakabladepoint-presets-2026",
  "build": "etke-646b9c",
  "channel": "community",
  "game": "Naraka Bladepoint",
  "overlay": {
    "hotkey": "F9",
    "scale": 1.10,
    "opacity": 0.74,
    "tick_ms": 14
  },
  "modules": {
    "grapple_timer": {"enabled": true, "weight": 8},
    "aimbot": {"enabled": true, "weight": 9},
    "esp": {"enabled": false, "weight": 3}
  },
  "local_api": "http://127.0.0.1:47366/status"
}
```

### Loader

```python
# configs/load_profile.py  — build etke-646b9c
import json
from pathlib import Path

PROFILE = Path("configs") / "narakabladepoint-presets-2026.json"

def load_profile(path=PROFILE):
    return json.loads(path.read_text(encoding="utf-8"))

def active_modules(data):
    mods = data.get("modules") or {}
    return [key for key, cfg in mods.items() if cfg.get("enabled")]

if __name__ == "__main__":
    profile = load_profile()
    wanted = {"grapple_timer", "aimbot", "esp"}
    turned_on = [item for item in active_modules(profile) if item in wanted]
    print("Naraka Bladepoint community", profile.get("build", "etke-646b9c"))
    print("on:", ", ".join(turned_on) or "none")
```

### Local ini

```ini
; narakabladepoint-presets-2026.ini  — do not commit local overrides
[overlay]
hotkey=F9
scale=1.10
opacity=0.74
tick_ms=14

[safety]
read_only=true
writes_game_files=false
client_version_pin=2.13.1

[notes]
build=etke-646b9c
genre=battle
```

### Layout

```text
narakabladepoint-presets-2026/
  LICENCE.md
  configs/
    narakabladepoint-presets-2026.json
    narakabladepoint-presets-2026.ini
  notes/
    64qvc-patch.txt
```

### Changelog

- `c2e805f` rename preset slots — Grapple Timer
- `ca8c4ee` split casual and ranked preset files — Grapple Timer
- `b3c345a` retune overlay tick — Grapple Timer
- `e9bdc4a` document the local status endpoint — Grapple Timer
- `cb87839` rename preset slots — ESP
- `c953352` drop unused menu page — Aimbot
