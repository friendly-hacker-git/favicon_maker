# Favicon Maker

Made with Open Code (AI) for the world

> **Status: Finished (1.0.0).** The client-side generator is complete and tested; bug reports and commits are still welcome.

*This Program has* **NO COPYRIGHT** *protection and is* **FREE TO USE** *for*
*everyone!*
*Feel free to use it however you want!*

*But think of: Supporting* **this original** *and committing code to it for*
*making it better will make* **EVERYBODY** *profit.*
*To copy and improve this program just for yourself is fine too but egoistic.*



This is a small tool to easily create new favicons for my projects that have a web GUI.
If you ever feel like changing the favicons and icons my tools come with then feel free
to use this tool to customise your own version easily the way you need it or like it for
your own web projects!





> This project follows the
> standards of the project family: one modular folder structure, one CSS
> entry point (`base.layout.css`), and the automatic translation system.
>
> **Modular structure:** The tool lives in the `Favicon Maker/` subdirectory.
> The `index.html` at the project root is a simple redirect to `Favicon Maker/`.
> This allows combining multiple projects side by side – you can replace the
> redirect with your own overview page or adjust the target as needed.

## What this is about

- **Favicon Generator** (`Favicon Maker/index.php`): Upload an image (drag & drop or file picker), choose options, generate all common favicon sizes, and download them as a single ZIP archive.
- **Your image never leaves your computer**: Everything is processed client-side (Canvas API + JSZip). No AI, no backend, no upload.
- **About the one external contact (Cloudflare)**: The "ZIP archive" button loads the small helper library **JSZip from the cdnjs CDN, which Cloudflare operates** - only at that moment, only the library itself, never your image data. It happens because shipping the library in every page load would slow the tool down for everyone; loading it on demand keeps the tool light and offline-capable (without internet the ZIP button shows a clear error, everything else keeps working). Everything else - upload, scaling, favicon generation - runs purely in your browser.
- **Automatic translation**: The user interface is automatically translated into the visitor's language (see Settings). English + German are maintained by hand; other languages are translated by the engine of your choice.
- **Settings page** (`Favicon Maker/settings/index.php`, gear icon in the header): choose the translation service – Automatic (recommended), Only LibreTranslate, Only MyMemory, Only Google Cloud Translate, or No Translation. No login required.
- **Theme**: Light/Dark mode with CSS custom properties, persists in localStorage.
- **Standard design**: One CSS entry point (`base.layout.css`) loads the shared design (`my-design-general.css`) plus the project rules. This project uses the settings page style (`settings.css`).

## Quick start

1. Put the folder on a web server **with PHP** (a Raspberry Pi or any XAMPP/LAMP setup works).
2. Open the project root in the browser (redirects to `Favicon Maker/`).
3. Drop an image, configure options, click "Create ZIP archive", download.

The favicon generation itself needs no server interaction – only the UI
translation runs through PHP.

## Structure (overview)

| File / folder                       | Purpose                                                              |
| ----------------------------------- | -------------------------------------------------------------------- |
| `index.html`                        | **Redirect** to the tool in `Favicon Maker/`.                        |
| `Favicon Maker/index.php`           | Generator: image upload, options, ZIP creation, download.            |
| `Favicon Maker/settings/index.php`  | Settings page (translation engine).                                  |
| `Favicon Maker/settings/translation-config.php` | Saves the chosen translation engine + LibreTranslate URL. |
| `Favicon Maker/scripts/autotranslate/` | The language system: `i18n.php` (all texts) + `i18n-cache/` (translation cache). |
| `systemdata/css/`                   | All styles. One file to know: `base.layout.css` loads everything (shared design + custom rules + `settings.css` via imports). |
| `systemdata/images/`                | Favicon set, theme toggle icons (moon/sun), settings gear.           |
| `project_infos/`                    | README, LICENSE, `_preview.html`.                                    |

## Settings – translation engine and server port

The settings page has two tabs: the **translation engine** (see below) and
**Server**, where the network port of the project's own web server is set
(default **8093**; saving restarts `start-server.sh` automatically).

The project also runs WITHOUT Apache with its own web server:

```bash
./start-server.sh     # then http://<machine>:8093/
```

Running via Apache (web root `/var/www/html`) stays fully supported.

## Settings – the translation engine

The Favicon Maker follows the family standard for automatic translation:

- **Automatic (recommended)**: LibreTranslate if reachable, otherwise MyMemory, then Google Cloud Translate. If everything fails, the page falls back to English.
- **Only MyMemory / Only LibreTranslate / Only Google Cloud Translate**: always use exactly this service.
- **No Translation**: the interface always stays English – fastest and most resource-friendly.
- The LibreTranslate address can be set on the settings page (relevant for "Automatic" and "Only LibreTranslate").
- Translated pages are cached per language in `scripts/autotranslate/i18n-cache/` – each language is translated only once.
- The status bar on the settings page shows which service is currently in use (or the error state).

## Output files (7 total)

| File | Size | Use case |
| ---- | ---- | -------- |
| `apple-touch-icon.png` | 180×180 | Apple devices, home screen |
| `favicon.ico` | 16×16 | Classic browser tab, Windows shortcuts |
| `favicon.png` | 32×32 | Modern browsers |
| `favicon128.png` | 128×128 | High-DPI / Chrome Web Store |
| `favicon192.png` | 192×192 | Android Chrome, PWA |
| `mstile-144x144.png` | 144×144 | Windows tile (medium) |
| `mstile-150x150.png` | 150×150 | Windows tile (wide) |

## Options

- **Background color**: Used for every output size when "Preserve transparency" is off (default: white).
- **Preserve transparency**: Keeps the alpha channel – the image is drawn without any background fill.

## Technical details

- **Canvas-based scaling**: Image is proportionally scaled to each target size and centered
- **ICO generation**: PNG-in-ICO format (Vista-compatible) for `favicon.ico`
- **JSZip**: Client-side ZIP creation (loaded from CDN: cdnjs)
- **Translation**: The `i18n.php` string tables (EN + DE), the `t()` helper, and the engine fallback chain (LibreTranslate → MyMemory → Google) with per-language cache. See `Favicon Maker/scripts/autotranslate/i18n.php`.
- **Theme**: Light/Dark via CSS custom properties, persisted in localStorage
- **No build step**: Runs on any PHP web server

## The "Made with Open Code (AI)" standard

Projects by author **Open Code (AI)** with co-author **@FriendlyHacker** follow
this self-imposed standardized norm and are therefore easily combinable:

- Every source file starts with the line `Made with Open Code (AI) for the world`.
- Modular folder structure: the project root holds only a redirect, the feature lives in a named subdirectory, shared assets live in `systemdata/`.
- One CSS entry point (`base.layout.css`) with the shared six-import core + project tail; `my-design-general.css` is copied byte-identical into every project.
- A settings page with a tabbed design and the automatic translation system (string tables, `t()` helper, engine fallback chain, per-language cache).
- A `_preview.html` with all UIs stacked vertically, so you can look at the design before downloading.
- Everything is released under CC0 1.0 – freely usable, no copyright reservations on our part.

## License

This project is released under **CC0 1.0 Universal** – no copyright, free of charge (see file `LICENSE`).

**Co-author:** @FriendlyHacker (a synonym). Created together with Open Code (AI) for the world – no copyright reservations on our part.

Made with Open Code (AI) for the world.
