# Startup Pitch Roulette

Generate a fake startup pitch for the modern workplace economy. Each spin combines a hiring or office problem, an overbuilt solution, and an unserious business model, then wraps it in venture-backed nonsense.

## Features

- Three modes: **Seed Round**, **Series A**, and **Unicorn**
- Frontend-only Alpine.js generator with spin animation
- One-sentence pitch output with fake valuation and investor quote
- LinkedIn-ready launch copy
- Optional "Would you fund this?" poll block
- Seeded sharing so the same idea can be reproduced from the URL

## Live tool

[https://urlcv.com/tools/startup-pitch-roulette](https://urlcv.com/tools/startup-pitch-roulette)

## Installation (Laravel)

```json
{
    "repositories": [
        { "type": "vcs", "url": "https://github.com/urlcv/startup-pitch-roulette.git" }
    ],
    "require": {
        "urlcv/startup-pitch-roulette": "dev-main"
    }
}
```

Run:

```bash
php artisan tools:sync
```

## Part of URLCV

[https://urlcv.com](https://urlcv.com) - Free tools for recruiters and hiring teams.
