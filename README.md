# nthniel portfolio

A responsive, flat portfolio site with a black background and white text. The publishable files are in `dist/`.

## Personalize it

Nathaniel's name, role, portrait, Gmail address, and TikTok link are in `dist/`. Add project links to the `.link-list` when their names and URLs are available. Each link uses the `.link-card` style.

`portrait-particles.js` assembles the portrait from photo-colored dots when it enters view. The original image stays visible when motion is reduced or canvas is unavailable.

For a quick local preview, run `python -m http.server 8000 --directory dist` and open `http://localhost:8000`.
