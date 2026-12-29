<?php
/* ============================================================================
   Made with Open Code (AI) for the world
   FAVICON MAKER – public version ("Favicon maker public")
   ============================================================================
   Client-side tool: your image is processed locally in the browser (Canvas +
   JSZip). The PHP part ONLY translates the user interface.
   See scripts/autotranslate/i18n.php for the language system.
   ============================================================================ */

require __DIR__ . '/scripts/autotranslate/i18n.php';

/* Translated texts for the JavaScript part (alerts, status texts, buttons). */
$js_i18n = array(
    'favJsInvalid'  => t('fav.js.invalid'),
    'favJsTooLarge' => t('fav.js.tooLarge'),
    'favJsLoadError'=> t('fav.js.loadError'),
    'favJsRemove'   => t('fav.js.remove'),
    'favJsReady'    => t('fav.js.ready'),
    'favJsNoImage'  => t('fav.js.noImage'),
    'favJsCreating' => t('fav.js.creating'),
    'favJsZipped'   => t('fav.js.zipped'),
    'favJsStarting' => t('fav.js.starting'),
    'favJsError'    => t('fav.js.error'),
    'favJsPngFail'  => t('fav.js.pngFail'),
    'favJsLibLoading' => t('fav.js.libLoading'),
    'favJsLibFail'  => t('fav.js.libFail'),
);
?>
<!DOCTYPE html>
<!-- Made with Open Code (AI) for the world -->
<html lang="<?php echo i18n_html_lang(); ?>" data-theme="dark">
<head>
  <meta charset="UTF-8">
  <base />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title><?php echo t('fav.page.title'); ?></title>

  <!-- Favicon stuff -->
  <link rel="shortcut icon" href="../systemdata/images/Favicon/favicon.ico">
  <link rel="icon" type="image/png" href="../systemdata/images/Favicon/favicon.png" sizes="32x32">
  <link rel="icon" type="image/png" href="../systemdata/images/Favicon/favicon128.png" sizes="128x128">
  <link rel="icon" type="image/png" href="../systemdata/images/Favicon/favicon192.png" sizes="192x192">
  <link rel="apple-touch-icon" sizes="180x180" href="../systemdata/images/Favicon/apple-touch-icon.png">
  <meta name="msapplication-TileColor" content="#000000">
  <meta name="msapplication-TileImage" content="../systemdata/images/Favicon/mstile-144x144.png">
  <meta name="msapplication-square150x150logo" content="../systemdata/images/Favicon/mstile-150x150.png">
  <meta name="theme-color" content="#000000">
  <meta name="msapplication-navbutton-color" content="#000000">
  <meta name="mobile-web-app-capable" content="yes">

  <!-- CSS: this ONE file loads the whole page style. -->
  <link rel="stylesheet" href="../systemdata/css/base.layout.css?v=5" type="text/css" media="all"  />

  <!-- Sets the saved color scheme BEFORE the page is drawn (prevents a brief
       flash of the wrong color). Without a saved choice the browser default applies; the fallback stays "dark". -->
  <script type="text/javascript">
    (function(){
      var theme = localStorage.getItem('fb-thema');
      if (!theme) {
        theme = (window.matchMedia && window.matchMedia('(prefers-color-scheme: light)').matches) ? 'light' : 'dark';
      }
      document.documentElement.setAttribute('data-theme', theme);
    })();
  </script>
</head>
<body class="no-js tmpl-index html-default layout-1col_3 lang-en page-favicon">
  <script type="text/javascript">document.body.className=(document.body.className.replace(/(\s|^)no-js(\s|$)/, '$1$2') + ' js').replace(/^\s+|\s+$/g, "");</script>

  <a id="top" class="skiplink-anchor"></a>

  <noscript class="jswarn-global jsremove">
    <div>
      <strong><?php echo t('noscript.1'); ?></strong><br /><?php echo t('noscript.2'); ?>
    </div>
  </noscript>

  <div class="ym-column">
  <div class="ym-col3" role="main">
  <div class="ym-cbox ym-clearfix">
  <div class="ym-contain-fl">
    <a id="content" name="content" class="skiplink-anchor"></a>

    <!-- Header: centered title, settings gear + theme toggle on the right. -->
    <header class="page-header status-header">
      <h1 class="page-title status-title"><?php echo t('fav.page.title'); ?></h1>
      <a href="settings/index.php" class="theme-toggle settings-btn" aria-label="<?php echo t('header.settings.title'); ?>" title="<?php echo t('header.settings.title'); ?>">
        <img class="theme-icon" src="../systemdata/images/Buttons_etc/gear.svg" alt="" />
      </a>
      <button type="button" id="theme-toggle" class="theme-toggle" aria-label="<?php echo t('header.theme'); ?>">
        <img class="theme-icon theme-moon" src="../systemdata/images/Buttons_etc/moon.svg" alt="" />
        <img class="theme-icon theme-sun"  src="../systemdata/images/Buttons_etc/sun.svg"  alt="" />
      </button>
    </header>

    <div class="item-page status-page">

      <h1 class="page-title status-title"></h1>

      <section class="karte" id="import-section">
        <h2><span class="karten-nr">1</span><?php echo t('fav.nav.import'); ?></h2>
        <div id="ablage" class="ablage" tabindex="0" role="region" aria-label="<?php echo t('fav.import.aria'); ?>">
          <div><?php echo t('fav.import.drop'); ?></div>
          <button id="btn-import" type="button" class="btn prim"><?php echo t('fav.import.select'); ?></button>
          <p class="hinweis"><?php echo t('fav.import.formats'); ?></p>
        </div>
        <input id="in-bild" type="file" accept="image/*" hidden>
        <div id="vorschau-import" hidden></div>
      </section>

      <section class="karte" id="optionen-section">
        <h2><span class="karten-nr">2</span><?php echo t('fav.nav.options'); ?></h2>
        <div class="row">
          <label class="feld-check">
            <input id="in-transparenz" type="checkbox" checked>
            <?php echo t('fav.options.transparency'); ?>
          </label>
        </div>

        <div class="row" id="hintergrund-row" hidden>
          <br><br>
          <label class="feld"><?php echo t('fav.options.bgcolor'); ?>
            <input id="in-hintergrund" type="color" value="#ffffff">
          </label>
        </div>
      </section>

      <section class="karte" id="generieren-section">
        <h2><span class="karten-nr">3</span><?php echo t('fav.nav.generate'); ?></h2>
        <div class="row">
          <button id="btn-generieren" class="btn prim" type="button" disabled><?php echo t('fav.generate.zip'); ?></button>
          <span id="status-text" class="hinweis"><?php echo t('fav.generate.noImage'); ?></span>
        </div>
        <div id="progress" hidden>
          <progress id="progress-bar" value="0" max="100"></progress>
          <span id="progress-text"><?php echo t('fav.generate.processing'); ?></span>
        </div>
      </section>

      <section class="karte" id="ergebnis-section" hidden>
        <h2><span class="karten-nr">4</span><?php echo t('fav.nav.result'); ?></h2>
        <div id="ergebnis-info"></div>
        <div class="row">
          <button id="btn-download-zip" class="btn prim" type="button" hidden><?php echo t('fav.result.download'); ?></button>
          <button id="btn-neu" class="btn" type="button"><?php echo t('fav.result.newImage'); ?></button>
        </div>
        <div id="groessen-liste" class="groessen-liste"></div>
      </section>

    </div>

    <!-- Footer -->
    <footer class="page-footer status-footer">
      <?php echo t('brand.tagline'); ?>
    </footer>

  </div>
  </div>
  </div>
  </div>
    <!-- IE6 and IE7 column clearing to simulate equal height -->
    <div class="ym-ie-clearing">&nbsp;</div>

  <!-- Theme switch -->
  <script type="text/javascript">
    (function(){
      var btn = document.getElementById('theme-toggle');
      if (btn) btn.addEventListener('click', function(){
        var html = document.documentElement;
        var next = (html.getAttribute('data-theme') === 'dark') ? 'light' : 'dark';
        html.setAttribute('data-theme', next);
        try { localStorage.setItem('fb-thema', next); } catch (e) {}
      });
    })();
  </script>

  <!-- JSZip is NOT loaded in the head, but on demand when the ZIP is really
       created (see ladeJszip() in the main script). Otherwise the whole page
       would hang whenever the CDN cannot be reached. -->

  <!-- Main script for favicon generation -->
  <script type="text/javascript">
    "use strict";

    /* Translated texts for the JavaScript part (provided by PHP). */
    var I18N = <?php echo json_encode($js_i18n); ?>;

    /* Target files and sizes */
    var ZIELE = [
      ["apple-touch-icon.png", 180],
      ["favicon.ico",          16],
      ["favicon.png",          32],
      ["favicon128.png",      128],
      ["favicon192.png",      192],
      ["mstile-144x144.png",  144],
      ["mstile-150x150.png",  150]
    ];

    var zustand = {
      bild: null,           // {name, blob, width, height}
      zipBlob: null,
      zipName: 'favicons.zip'
    };

    /* JSZip (builds the ZIP archive) comes from a CDN and is only needed when a
       ZIP is really created. Address and checksum live here. */
    var JSZIP_URL = "https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js";
    var JSZIP_SRI = "sha512-XMVd28F1oH/O71fzwBnV7HucLxVwtxf26XV8P4wPk26EDxuGZ91N8bsOttmnomcCD3CS5ZMRL50H0GgOHvegtg==";

    function $(id) { return document.getElementById(id); }

    /* -------------------- Theme (Light/Dark) -------------------- */
    function themaAnwenden(t) {
      document.documentElement.setAttribute("data-theme", t);
      try { localStorage.setItem("fb-thema", t); } catch (e) {}
    }
    var startThema = "dark";
    try { startThema = localStorage.getItem("fb-thema"); if (!startThema) { startThema = (window.matchMedia && window.matchMedia("(prefers-color-scheme: light)").matches) ? "light" : "dark"; } } catch (e) {}
    themaAnwenden(startThema);

    /* -------------------- Drag & Drop + Import Button -------------------- */
    var ablage = $("ablage");
    var btnImport = $("btn-import");
    var inBild = $("in-bild");

    if (ablage && btnImport && inBild) {
      ["dragenter", "dragover"].forEach(function (evn) {
        ablage.addEventListener(evn, function (e) {
          e.preventDefault();
          ablage.classList.add("ueber");
        });
      });
      ["dragleave", "drop"].forEach(function (evn) {
        ablage.addEventListener(evn, function (e) {
          e.preventDefault();
          ablage.classList.remove("ueber");
        });
      });
      ablage.addEventListener("drop", function (e) {
        var files = e.dataTransfer && e.dataTransfer.files;
        if (files && files.length) bildLaden(files[0]);
      });

      btnImport.addEventListener("click", function (e) {
        e.stopPropagation();
        inBild.click();
      });

      inBild.addEventListener("change", function () {
        if (this.files && this.files.length) bildLaden(this.files[0]);
        this.value = "";
      });
    }

    /* Known image file endings. Some browsers report no file type at all
       (file.type is then empty) – e.g. for some SVG files. So we also look at
       the file name, otherwise those files would be refused. */
    var BILD_ENDUNGEN = /\.(png|jpe?g|gif|webp|svg|bmp|ico|avif|apng)$/i;
    function istBilddatei(file) {
      if (file.type && file.type.indexOf("image/") === 0) { return true; }
      return BILD_ENDUNGEN.test(file.name || "");
    }

    function bildLaden(file) {
      if (!istBilddatei(file)) {
        alert(I18N.favJsInvalid);
        return;
      }
      if (file.size > 10 * 1024 * 1024) {
        alert(I18N.favJsTooLarge);
        return;
      }

      var fr = new FileReader();
      fr.onload = function () {
        var img = new Image();
        img.onload = function () {
          zustand.bild = {
            name: file.name,
            blob: file,
            width: img.width,
            height: img.height
          };
          vorschauAnzeigen(img);
          uiAktualisieren();
        };
        img.onerror = function () {
          alert(I18N.favJsLoadError);
        };
        img.src = fr.result;
      };
      fr.readAsDataURL(file);
    }

    function vorschauAnzeigen(img) {
      var container = $("vorschau-import");
      container.innerHTML = "";
      container.hidden = false;

      var imgEl = document.createElement("img");
      imgEl.src = img.src;
      imgEl.style.maxWidth = "200px";
      imgEl.style.maxHeight = "200px";
      imgEl.style.border = "1px solid var(--border)";
      imgEl.style.borderRadius = "8px";

      var info = document.createElement("p");
      info.className = "hinweis";
      info.textContent = zustand.bild.name + " (" + zustand.bild.width + "×" + zustand.bild.height + " px)";

      var wegBtn = document.createElement("button");
      wegBtn.type = "button";
      wegBtn.className = "btn gefahr";
      wegBtn.textContent = I18N.favJsRemove;
      wegBtn.addEventListener("click", function () {
        zustand.bild = null;
        container.innerHTML = "";
        container.hidden = true;
        uiAktualisieren();
      });

      container.appendChild(imgEl);
      container.appendChild(info);
      container.appendChild(wegBtn);
    }

    function uiAktualisieren() {
      var hatBild = !!zustand.bild;
      $("btn-generieren").disabled = !hatBild;
      $("status-text").textContent = hatBild ? I18N.favJsReady : I18N.favJsNoImage;
      $("ergebnis-section").hidden = true;

      /* Background color only shown when transparency is NOT preserved */
      var transparenz = $("in-transparenz").checked;
      $("hintergrund-row").hidden = transparenz;
    }

    /* -------------------- Favicon generation -------------------- */
    function canvasAusBild(px, img, hintergrund, transparenz) {
      var cv = document.createElement("canvas");
      cv.width = px;
      cv.height = px;
      var ctx = cv.getContext("2d");

      if (transparenz) {
        ctx.clearRect(0, 0, px, px);
      } else {
        ctx.fillStyle = hintergrund || "#ffffff";
        ctx.fillRect(0, 0, px, px);
      }

      /* Scale image proportionally and center */
      var scale = Math.min(px / img.width, px / img.height);
      var drawW = img.width * scale;
      var drawH = img.height * scale;
      var drawX = (px - drawW) / 2;
      var drawY = (px - drawH) / 2;

      ctx.drawImage(img, drawX, drawY, drawW, drawH);
      return cv;
    }

    function canvasZuPngBlob(canvas) {
      return new Promise(function (resolve, reject) {
        canvas.toBlob(function (blob) {
          if (blob) resolve(blob);
          else reject(new Error(I18N.favJsPngFail));
        }, "image/png");
      });
    }

    function pngBlobAlsIco(pngBlob, px) {
      return pngBlob.arrayBuffer().then(function (buf) {
        var png = new Uint8Array(buf);
        var kopf = new Uint8Array(22);
        var dv = new DataView(kopf.buffer);
        dv.setUint16(0, 0, true);
        dv.setUint16(2, 1, true);
        dv.setUint16(4, 1, true);
        kopf[6] = px === 256 ? 0 : px;
        kopf[7] = px === 256 ? 0 : px;
        kopf[8] = 0;
        kopf[9] = 0;
        dv.setUint16(10, 1, true);
        dv.setUint16(12, 32, true);
        dv.setUint32(14, png.length, true);
        dv.setUint32(18, 22, true);
        var out = new Uint8Array(22 + png.length);
        out.set(kopf, 0);
        out.set(png, 22);
        return new Blob([out], { type: "image/x-icon" });
      });
    }

    /* Fetches JSZip if it is not there yet. Only this way the page no longer
       depends on a CDN – import, colour picker and theme switch all keep
       working without internet. */
    function ladeJszip() {
      if (typeof JSZip !== "undefined") { return Promise.resolve(); }
      return new Promise(function (resolve, reject) {
        var s = document.createElement("script");
        s.src = JSZIP_URL;
        s.integrity = JSZIP_SRI;
        s.crossOrigin = "anonymous";
        s.onload = resolve;
        s.onerror = function () { reject(new Error(I18N.favJsLibFail)); };
        document.head.appendChild(s);
      });
    }

    async function generiereZip() {
      if (!zustand.bild) return;

      var img = new Image();
      img.src = URL.createObjectURL(zustand.bild.blob);
      await new Promise(function (resolve) { img.onload = resolve; });

      var hintergrund = $("in-hintergrund").value;
      var transparenz = $("in-transparenz").checked;
      var progressBar = $("progress-bar");
      var progressText = $("progress-text");

      progressText.textContent = I18N.favJsLibLoading;
      await ladeJszip();

      var zip = new JSZip();
      var dateien = [];

      for (var i = 0; i < ZIELE.length; i++) {
        var name = ZIELE[i][0];
        var px = ZIELE[i][1];

        var cv = canvasAusBild(px, img, hintergrund, transparenz);
        var pngBlob = await canvasZuPngBlob(cv);

        var dat = (name === "favicon.ico") ? await pngBlobAlsIco(pngBlob, px) : pngBlob;
        zip.file(name, dat);
        dateien.push({ name: name, size: px + "×" + px });
      }

      var zipBlob = await zip.generateAsync({ type: "blob" }, function (metadata) {
        var percent = Math.round(metadata.percent);
        progressBar.value = percent;
        progressText.textContent = I18N.favJsCreating.replace('%percent%', percent);
      });

      zustand.zipBlob = zipBlob;
      ergebnisAnzeigen(dateien);
    }

    function ergebnisAnzeigen(dateien) {
      $("progress").hidden = true;
      $("ergebnis-section").hidden = false;
      $("btn-download-zip").hidden = false;

      var info = document.createElement("p");
      info.className = "hinweis";
      info.textContent = I18N.favJsZipped.replace('%count%', dateien.length);
      $("ergebnis-info").innerHTML = "";
      $("ergebnis-info").appendChild(info);

      var liste = document.createElement("ul");
      liste.style.marginTop = "1rem";
      dateien.forEach(function (d) {
        var li = document.createElement("li");
        li.textContent = d.name + " → " + d.size;
        liste.appendChild(li);
      });
      $("groessen-liste").innerHTML = "";
      $("groessen-liste").appendChild(liste);
    }

    function zipHerunterladen() {
      if (!zustand.zipBlob) return;
      var url = URL.createObjectURL(zustand.zipBlob);
      var a = document.createElement("a");
      a.href = url;
      a.download = zustand.zipName;
      document.body.appendChild(a);
      a.click();
      a.remove();
      setTimeout(function () { URL.revokeObjectURL(url); }, 5000);
    }

    function neuStarten() {
      zustand.bild = null;
      zustand.zipBlob = null;
      $("vorschau-import").innerHTML = "";
      $("vorschau-import").hidden = true;
      $("ergebnis-section").hidden = true;
      $("btn-download-zip").hidden = true;
      $("progress").hidden = true;
      uiAktualisieren();
    }

    /* -------------------- Events -------------------- */
    function initEventListeners() {
      $("btn-generieren").addEventListener("click", function () {
        $("progress").hidden = false;
        $("progress-bar").value = 0;
        $("progress-text").textContent = I18N.favJsStarting;
        generiereZip().catch(function (e) {
          $("progress").hidden = true;
          alert(I18N.favJsError.replace('%msg%', e.message));
          console.error(e);
        });
      });

      $("btn-download-zip").addEventListener("click", zipHerunterladen);
      $("btn-neu").addEventListener("click", neuStarten);

      /* Event listener for the transparency checkbox (shows/hides the background color) */
      var transparentCheckbox = $("in-transparenz");
      if (transparentCheckbox) {
        transparentCheckbox.addEventListener("change", function () {
          uiAktualisieren();
        });
        /* Initialize the state right away */
        uiAktualisieren();
      }
    }

    /* Initialize event listeners as early as possible */
    if (document.readyState === "loading") {
      document.addEventListener("DOMContentLoaded", initEventListeners);
    } else {
      initEventListeners();
    }
  </script>
</body>
</html>