# RTDcom International landing page

A landing page for RTDcom International, a managed services provider handling IT, VoIP, security surveillance, access control and cybersecurity for businesses.

Dark control-room design with a teal accent, an ambient orbital hero, scroll-triggered animations, a custom cursor with magnetic buttons, and an interactive deployment showcase.

## What is in here

```
index.html            Static landing page (this is what GitHub Pages serves)
assets/
  style.css           All styles
  main.js             All interactions
  hero-bg.mp4         Hero background video (720p, web-optimized)
  rtd-logo.png        Logo
  favicon.png         Favicon
wordpress-theme/      Optional WordPress theme version of the same page
DESIGN-PLAN.md        Design system and wireframe notes
```

The `wordpress-theme/` folder is a separate deliverable for a WordPress host and is not used by GitHub Pages.

## View it locally

Open `index.html` in any browser. No build step or server needed.

## Hosting on GitHub Pages

1. Push this folder to a GitHub repository.
2. In the repo, go to **Settings - Pages**.
3. Under **Build and deployment**, set **Source** to **Deploy from a branch**.
4. Choose branch **main** and folder **/ (root)**, then **Save**.
5. After a minute the site is live at `https://<your-username>.github.io/<repo-name>/`.

## Notes

- The hero video autoplays muted and loops. On reduced-motion settings it falls back to a static gradient.
- All copy is placeholder-ready: phone, email and links point to RTDcom details and can be edited in `index.html`.
