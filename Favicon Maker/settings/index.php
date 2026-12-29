<?php
/* ============================================================================
   Made with Open Code (AI) for the world
   SETTINGS PAGE – public version ("Favicon maker public")
   ============================================================================
   This page contains ONLY the translation engine settings.
   There is no login, no password protection – it is fully public.
   The configuration is stored next to this page:
     translation-config.php   (the selected engine + LibreTranslate URL)
   ============================================================================ */

require __DIR__ . '/../scripts/autotranslate/i18n.php';

/* ------------------------------------------------------------------ */
/*  Server port helpers (own web server, start-server.sh)              */
/* ------------------------------------------------------------------ */

/* Reads the saved port of the built-in web server. */
function load_server_port() {
    $SERVER_PORT = 8093;
    if (is_file(__DIR__ . '/server-config.php')) {
        include __DIR__ . '/server-config.php';
    }
    $port = (int)$SERVER_PORT;
    return ($port >= 1 && $port <= 65535) ? $port : 8093;
}

/* Builds the printed PHP file for the SERVER settings. */
function render_server_php($port) {
    $out  = "<?php\n";
    $out .= "/* Made with Open Code (AI) for the world */\n";
    $out .= "/* SERVER PORT (written by the settings page, \"Server\" tab) */\n\n";
    $out .= "\$SERVER_PORT = " . (int)$port . ";\n";
    return $out;
}

/* Saves text to a file. Returns an error message or '' on success. */
function save_file($path, $content) {
    if (!is_writable($path) && !is_writable(dirname($path))) {
        return 'The file is not writable: ' . basename($path);
    }
    $ok = @file_put_contents($path, $content, LOCK_EX);
    return $ok === false ? 'Could not write the file: ' . basename($path) : '';
}

/* Is this port free? The currently used port is always accepted. */
function port_is_available($port) {
    $current = isset($_SERVER['SERVER_PORT']) ? (int)$_SERVER['SERVER_PORT'] : 0;
    if ($port === $current) { return true; }
    $errno = 0; $errstr = '';
    $socket = @stream_socket_server('tcp://0.0.0.0:' . $port, $errno, $errstr);
    if ($socket === false) { return false; }
    fclose($socket);
    return true;
}

/* Can this PHP process bind ports below 1024? */
function settings_is_root() {
    if (function_exists('posix_geteuid')) { return posix_geteuid() === 0; }
    return null;
}

/* Address that opens this settings page on the new port. */
function settings_url_for_port($port) {
    $host = isset($_SERVER['HTTP_HOST']) ? $_SERVER['HTTP_HOST'] : 'localhost';
    $hostname = $host;
    if (preg_match('/^\[(.+)\](?::\d+)?$/', $host, $m)) { $hostname = '[' . $m[1] . ']'; }
    elseif (preg_match('/^([^:]+)(?::\d+)?$/', $host, $m)) { $hostname = $m[1]; }
    $https = !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off';
    $scheme = $https ? 'https' : 'http';
    $portPart = '';
    if (($scheme === 'http' && $port !== 80) || ($scheme === 'https' && $port !== 443)) {
        $portPart = ':' . $port;
    }
    $path = isset($_SERVER['SCRIPT_NAME']) ? $_SERVER['SCRIPT_NAME'] : '/';
    return $scheme . '://' . $hostname . $portPart . $path . '?tab=server&saved=1';
}

/* ------------------------------------------------------------------ */
/*  Save                                   (POST from the form below) */
/* ------------------------------------------------------------------ */

$msg     = '';
$msgType = 'ok';
$restartUrl = '';

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST' && isset($_POST['action']) && $_POST['action'] === 'save_translation') {

    $engine = isset($_POST['translation_engine']) ? $_POST['translation_engine'] : '';
    if (!in_array($engine, array('auto', 'none', 'mymemory', 'libretranslate', 'google'), true)) {
        $engine = 'auto';
    }

    $url = isset($_POST['libretranslate_url']) ? trim($_POST['libretranslate_url']) : '';

    /* "Only LibreTranslate" needs a server address. If it is empty,
       the current server (this page) with port 5000 is used. */
    if ($engine === 'libretranslate' && $url === '') {
        $url = i18n_default_lt_url();
    }
    /* Add the missing "http://" so the address always works. */
    if ($url !== '' && stripos($url, '://') === false) {
        $url = 'http://' . $url;
    }

    /* Invalidate the LibreTranslate availability check (session cache). */
    if (session_status() === PHP_SESSION_NONE) { session_start(); }
    unset($_SESSION['i18n_lt_ok']);

    $php  = "<?php\n/* Made with Open Code (AI) for the world - translation engine configuration. */\n";
    $php .= "\$TRANSLATION_ENGINE = " . var_export($engine, true) . ";\n\n";
    $php .= "\$LIBRETRANSLATE_URL = " . var_export($url, true) . ";\n";
    $ok = @file_put_contents(__DIR__ . '/translation-config.php', $php, LOCK_EX) !== false;

    if (!$ok) {
        $msg     = 'Could not write translation-config.php.';
        $msgType = 'error';
    } else {
        /* The engine config is cached per request. Reload it NOW so the
           page below immediately shows the freshly saved engine. */
        i18n_translation_config(true);
        $msg     = t('msg.translation_saved');
        $msgType = 'ok';
    }

} elseif (isset($_POST['action']) && $_POST['action'] === 'save_server') {

    $rawPort = isset($_POST['server_port']) ? trim($_POST['server_port']) : '';
    $newPort = preg_match('/^\d{1,5}$/', $rawPort) ? (int)$rawPort : 0;
    $currentPort = load_server_port();
    $error = '';

    if ($newPort < 1 || $newPort > 65535) {
        $error = t('err.port.range');
    } elseif ($newPort !== $currentPort && !port_is_available($newPort)) {
        $error = t('err.port.used');
    } elseif ($newPort !== $currentPort && $newPort < 1024 && settings_is_root() === false) {
        $error = t('err.port.root');
    }

    if ($error !== '') {
        $msg     = $error;
        $msgType = 'error';
    } elseif ($newPort === $currentPort) {
        $msg     = t('msg.server_unchanged');
        $msgType = 'ok';
    } else {
        $err = save_file(__DIR__ . '/server-config.php', render_server_php($newPort));
        if ($err !== '') {
            $msg     = $err;
            $msgType = 'error';
        } else {
            $restartUrl = settings_url_for_port($newPort);
            $msg     = t('msg.server_saved');
            $msgType = 'ok';

            /* The supervisor in start-server.sh watches this file and
               restarts the PHP server. Write it after the response was sent. */
            $restartFile = dirname(__DIR__, 2) . '/data/restart-request';
            register_shutdown_function(function () use ($restartFile) {
                $dir = dirname($restartFile);
                if (!is_dir($dir)) { @mkdir($dir, 0770, true); }
                @file_put_contents($restartFile, (string)time(), LOCK_EX);
            });
        }
    }
}

/* ------------------------------------------------------------------ */
/*  Load the current values for display                                */
/* ------------------------------------------------------------------ */

/* Current translation engine settings (for the "Translation engine" tab). */
$trCfg    = i18n_translation_config();
$trEngine = $trCfg['engine'];
$trUrl    = $trCfg['url'];

/* Server port of the built-in web server. */
$serverPort   = load_server_port();
$serverIsRoot = settings_is_root();

/* Status of the translation engine for the status bar above the URL field:
   which service is used right now (or the error state). */
$trStatus   = i18n_service_status();
$trServices = array(
    'libretranslate' => t('tr.service.libre'),
    'mymemory'       => t('tr.service.mymemory'),
    'google'         => t('tr.service.google'),
);
/* Reachability of each single service (session-cached) - the JavaScript
   uses it to update the status bar live when another radio is chosen. */
$trReach = array();
foreach (array('libretranslate', 'mymemory', 'google') as $svc) {
    $trReach[$svc] = i18n_service_reachable($svc);
}

/* Translated texts for the JavaScript part (status bar + help tooltip). */
$js_i18n = array(
    'trStatusNone'      => t('tr.status.none'),
    'trStatusError'     => t('tr.status.error'),
    'trStatusAuto'      => t('tr.status.auto'),
    'trStatusReachable' => t('tr.status.reachable'),
    'trReach'           => $trReach,
    'trServices'        => $trServices,
    'restartUrl'        => $restartUrl,
);
?>
<!DOCTYPE html>
<!-- Made with Open Code (AI) for the world -->
<html lang="<?php echo i18n_html_lang(); ?>">
<head>
  <meta charset="UTF-8">
  <base />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
<?php $fvTab = isset($_GET['tab']) && $_GET['tab'] === 'server' ? 'server' : 'translation'; ?>
  <title><?php echo t('page.settings.title'); ?></title>

  <!-- Applies the saved color scheme BEFORE the page is drawn (prevents a quick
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

  <!-- CSS: the single entry point (base.layout.css imports the rest) -->
  <link rel="stylesheet" href="../../systemdata/css/base.layout.css?v=5" type="text/css" media="all" />
</head>
<body class="no-js tmpl-index html-default layout-1col_3 lang-en page-favicon page-settings">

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

  <!-- Header: back left, centered title, settings gear + theme switch right. -->
  <header class="page-header status-header">
    <div class="header-left">
      <a href="../" class="logout-btn back-btn" title="<?php echo t('header.back'); ?>">&larr; <?php echo t('header.back'); ?></a>
    </div>
    <h1 class="page-title status-title"><?php echo t('page.settings.title'); ?></h1>
    <div class="header-actions">
      <a href="index.php" class="theme-toggle settings-btn" aria-label="<?php echo t('header.settings.title'); ?>" title="<?php echo t('header.settings.title'); ?>">
        <img class="theme-icon" src="../../systemdata/images/Buttons_etc/gear.svg" alt="" />
      </a>
      <button type="button" id="theme-toggle" class="theme-toggle" aria-label="<?php echo t('header.theme'); ?>">
        <img class="theme-icon theme-moon" src="../../systemdata/images/Buttons_etc/moon.svg" alt="" />
        <img class="theme-icon theme-sun"  src="../../systemdata/images/Buttons_etc/sun.svg"  alt="" />
      </button>
    </div>
  </header>

  <div class="item-page settings-page">

    <?php if ($msg !== '') { ?>
      <div class="notice <?php echo $msgType; ?>"><?php echo htmlspecialchars($msg, ENT_QUOTES, 'UTF-8'); ?></div>
    <?php } ?>

    <?php if ($restartUrl !== '') { ?>
      <div class="notice ok">
        <a href="<?php echo htmlspecialchars($restartUrl, ENT_QUOTES, 'UTF-8'); ?>"><?php echo t('server.open_new'); ?></a>
      </div>
    <?php } ?>

    <!-- Tabs -->
    <div class="sett-tabs">
      <button type="button" class="sett-tab js-tab <?php echo $fvTab === 'translation' ? 'is-active' : ''; ?>" data-tab="translation"><?php echo t('sett.tab.translation'); ?></button>
      <button type="button" class="sett-tab js-tab <?php echo $fvTab === 'server' ? 'is-active' : ''; ?>" data-tab="server"><?php echo t('sett.tab.server'); ?></button>
    </div>

    <!-- Translation engine settings -->
    <div class="sett-panel <?php echo $fvTab === 'translation' ? 'is-active' : ''; ?>" id="panel-translation">

      <form method="post" action="index.php" id="translation-form">
        <input type="hidden" name="action" value="save_translation" />

        <div class="sett-list">

          <div class="sett-row">
            <div class="sett-row-body">

              <!-- The help "?" next to the section heading -->
              <div class="sett-subtitle-row">
                <label class="sett-subtitle"><?php echo t('sett.tab.translation'); ?></label>
                <span class="tr-help" tabindex="0" role="button" aria-label="<?php echo t('tr.help.title'); ?>">
                  ?
                  <span class="tr-tip">
                    <strong><?php echo t('tr.help.title'); ?></strong>
                    <table>
                      <tr>
                        <th></th>
                        <th>LibreTranslate</th>
                        <th>MyMemory</th>
                        <th>Google Cloud Translate</th>
                      </tr>
                      <tr>
                        <td><?php echo t('tr.help.operation'); ?></td>
                        <td><?php echo t('tr.help.operation.libre'); ?></td>
                        <td><?php echo t('tr.help.operation.mymemory'); ?></td>
                        <td><?php echo t('tr.help.operation.google'); ?></td>
                      </tr>
                      <tr>
                        <td><?php echo t('tr.help.limit'); ?></td>
                        <td><?php echo t('tr.help.limit.libre'); ?></td>
                        <td><?php echo t('tr.help.limit.mymemory'); ?></td>
                        <td><?php echo t('tr.help.limit.google'); ?></td>
                      </tr>
                      <tr>
                        <td><?php echo t('tr.help.privacy'); ?></td>
                        <td><?php echo t('tr.help.privacy.libre'); ?></td>
                        <td><?php echo t('tr.help.privacy.mymemory'); ?></td>
                        <td><?php echo t('tr.help.privacy.google'); ?></td>
                      </tr>
                      <tr>
                        <td><?php echo t('tr.help.quality'); ?></td>
                        <td><?php echo t('tr.help.quality.libre'); ?></td>
                        <td><?php echo t('tr.help.quality.mymemory'); ?></td>
                        <td><?php echo t('tr.help.quality.google'); ?></td>
                      </tr>
                      <tr>
                        <td><?php echo t('tr.help.languages'); ?></td>
                        <td><?php echo t('tr.help.languages.libre'); ?></td>
                        <td><?php echo t('tr.help.languages.mymemory'); ?></td>
                        <td><?php echo t('tr.help.languages.google'); ?></td>
                      </tr>
                    </table>
                    <div class="tr-note"><?php echo t('tr.help.none.note'); ?></div>
                  </span>
                </span>
              </div>

              <!-- Service status bar: shows which service is in use, or an
                   error when no service is reachable (the page then falls
                   back to English – same as "No Translation"). -->
              <div class="tr-status <?php
                echo $trStatus['error'] ? 'is-error' : ($trStatus['mode'] === 'none' ? 'is-none' : 'is-ok');
              ?>" id="tr-status-bar">
                <?php
                if ($trStatus['mode'] === 'none') {
                    echo htmlspecialchars(t('tr.status.none'), ENT_QUOTES, 'UTF-8');
                } elseif ($trStatus['error']) {
                    echo htmlspecialchars(t('tr.status.error'), ENT_QUOTES, 'UTF-8');
                } elseif ($trStatus['mode'] === 'auto' && $trStatus['service']) {
                    echo htmlspecialchars(t('tr.status.auto', array('%service%' => $trServices[$trStatus['service']])), ENT_QUOTES, 'UTF-8');
                } elseif ($trStatus['service']) {
                    echo htmlspecialchars(t('tr.status.reachable', array('%service%' => $trServices[$trStatus['service']])), ENT_QUOTES, 'UTF-8');
                }
                ?>
              </div>

              <!-- LibreTranslate address – relevant for "Automatic" and
                   "Only LibreTranslate" (both may use the own server). -->
              <div class="tr-field tr-url-wrap" <?php echo ($trEngine === 'libretranslate' || $trEngine === 'auto') ? '' : 'hidden'; ?>>
                <label for="libretranslate-url"><?php echo t('tr.url.label'); ?></label>
                <?php
                $fieldUrl = $trUrl !== '' ? $trUrl : i18n_default_lt_url();
                ?>
                <input type="text" id="libretranslate-url" name="libretranslate_url"
                       value="<?php echo htmlspecialchars($fieldUrl, ENT_QUOTES, 'UTF-8'); ?>"
                       placeholder="<?php echo htmlspecialchars(i18n_default_lt_url(), ENT_QUOTES, 'UTF-8'); ?>" autocomplete="off" />
              </div>

              <div class="field field-gap">
                <label><?php echo t('tr.choose'); ?></label>
              </div>

              <label class="tr-radio">
                <span>
                  <input type="radio" name="translation_engine" value="auto" <?php echo $trEngine === 'auto' ? 'checked' : ''; ?> />
                  <?php echo t('tr.auto.label'); ?>
                </span>
                <span class="tr-desc"><?php echo t('tr.auto.desc'); ?></span>
              </label>

              <label class="tr-radio">
                <span>
                  <input type="radio" name="translation_engine" value="libretranslate" <?php echo $trEngine === 'libretranslate' ? 'checked' : ''; ?> />
                  <?php echo t('tr.libretranslate.label'); ?>
                </span>
                <span class="tr-desc"><?php echo t('tr.libretranslate.desc'); ?></span>
              </label>

              <label class="tr-radio">
                <span>
                  <input type="radio" name="translation_engine" value="mymemory" <?php echo $trEngine === 'mymemory' ? 'checked' : ''; ?> />
                  <?php echo t('tr.mymemory.label'); ?>
                </span>
                <span class="tr-desc"><?php echo t('tr.mymemory.desc'); ?></span>
              </label>

              <label class="tr-radio">
                <span>
                  <input type="radio" name="translation_engine" value="google" <?php echo $trEngine === 'google' ? 'checked' : ''; ?> />
                  <?php echo t('tr.google.label'); ?>
                </span>
                <span class="tr-desc"><?php echo t('tr.google.desc'); ?></span>
              </label>

              <label class="tr-radio">
                <span>
                  <input type="radio" name="translation_engine" value="none" <?php echo $trEngine === 'none' ? 'checked' : ''; ?> />
                  <?php echo t('tr.none.label'); ?>
                </span>
                <span class="tr-desc"><?php echo t('tr.none.desc'); ?></span>
              </label>

            </div>
          </div>

        </div>

        <div class="save-bar">
          <input type="submit" value="<?php echo t('btn.save.translation'); ?>" />
        </div>
      </form>

    </div>

    <!-- ==============================================================
         SERVER (own web server port)
         ============================================================== -->
    <div class="sett-panel <?php echo $fvTab === 'server' ? 'is-active' : ''; ?>" id="panel-server">

      <form method="post" action="index.php?tab=server" id="server-form">
        <input type="hidden" name="action" value="save_server" />

        <div class="sett-list">
          <div class="sett-row">
            <div class="sett-row-body">
              <div class="sett-subtitle-row">
                <label class="sett-subtitle" for="server-port"><?php echo t('server.port'); ?></label>
              </div>
              <p class="sett-hint"><?php echo t('server.port.desc'); ?></p>
              <div class="field">
                <label for="server-port"><?php echo t('server.port'); ?></label>
                <input type="number" id="server-port" name="server_port" min="1" max="65535" value="<?php echo (int)$serverPort; ?>" />
              </div>
              <p class="sett-hint"><?php echo t('server.port.restart'); ?></p>
              <p class="sett-hint">
                <?php echo t('server.port.admin'); ?>:
                <?php
                if ($serverIsRoot === true) { echo t('server.root.yes'); }
                elseif ($serverIsRoot === false) { echo t('server.root.no'); }
                else { echo t('server.root.unknown'); }
                ?>
              </p>
            </div>
          </div>
        </div>

        <div class="save-bar">
          <input type="submit" value="<?php echo t('btn.save.server'); ?>" />
        </div>
      </form>

    </div>

  </div>

  <!-- Footer -->
  <footer class="page-footer">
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

  <!-- Settings UI: status bar + help tooltip -->
  <script type="text/javascript">
    (function(){
      var $  = function(s, r){ return (r || document).querySelector(s); };
      var $$ = function(s, r){ return Array.prototype.slice.call((r || document).querySelectorAll(s)); };

      /* Translated texts for the JavaScript part (provided by PHP). */
      var I18N = <?php echo json_encode($js_i18n); ?>;

      /* ----- Tabs (Translation engine / Server) ----- */
      var tabBtns = $$('.js-tab');
      tabBtns.forEach(function(btn){
        btn.addEventListener('click', function(){
          var t = btn.getAttribute('data-tab');
          tabBtns.forEach(function(b){ b.classList.remove('is-active'); });
          btn.classList.add('is-active');
          $$('.sett-panel').forEach(function(p){ p.classList.remove('is-active'); });
          var panel = document.getElementById('panel-' + t);
          if (panel) { panel.classList.add('is-active'); }
        });
      });

      /* ----- Server: reload the page on the new port after a save ----- */
      if (I18N.restartUrl) {
        window.setTimeout(function(){
          window.location.href = I18N.restartUrl;
        }, 3000);
      }

      /* ----- Translation engine: show/hide the address field and
             update the service status bar ----- */
      /* The LibreTranslate address matters for "Automatic" and
         "Only LibreTranslate" (both may use the own server). The status bar
         above it shows which service is in use (or the error). */
      var trRadios = $$('input[name="translation_engine"]');
      var trUrlWrap = document.querySelector('.tr-url-wrap');
      var trStatusBar = document.getElementById('tr-status-bar');
      function syncTrStatus(){
        var checked = document.querySelector('input[name="translation_engine"]:checked');
        var val = checked ? checked.value : '';
        var brauchtUrl = (val === 'libretranslate' || val === 'auto');
        if (trUrlWrap) { trUrlWrap.hidden = !brauchtUrl; }

        if (!trStatusBar) { return; }
        if (val === 'none') {
          trStatusBar.className = 'tr-status is-none';
          trStatusBar.textContent = I18N.trStatusNone;
          return;
        }
        /* "Automatic": first reachable service of the fallback chain. */
        if (val === 'auto') {
          var chain = ['libretranslate', 'mymemory', 'google'];
          for (var i = 0; i < chain.length; i++) {
            if (I18N.trReach[chain[i]]) {
              trStatusBar.className = 'tr-status is-ok';
              trStatusBar.textContent = I18N.trStatusAuto.replace('%service%', I18N.trServices[chain[i]]);
              return;
            }
          }
          trStatusBar.className = 'tr-status is-error';
          trStatusBar.textContent = I18N.trStatusError;
          return;
        }
        /* Fixed mode: show whether exactly this service is reachable. */
        if (I18N.trReach[val]) {
          trStatusBar.className = 'tr-status is-ok';
          trStatusBar.textContent = I18N.trStatusReachable.replace('%service%', I18N.trServices[val]);
        } else {
          trStatusBar.className = 'tr-status is-error';
          trStatusBar.textContent = I18N.trStatusError;
        }
      }
      trRadios.forEach(function(r){ r.addEventListener('change', syncTrStatus); });
      syncTrStatus();

      /* ----- Keep the "?" help tooltip at the mouse position ----- */
      /* The tooltip's TOP-LEFT corner sits where the mouse is. Only when it
         would stick out on the right or below, it is nudged back inside. */
      $$('.tr-help').forEach(function(h){
        var tip = h.querySelector('.tr-tip');
        if (!tip) { return; }
        function place(e){
          var x = e.clientX, y = e.clientY;
          /* Keyboard focus has no mouse position -> offer next to the "?". */
          if (!x && !y) {
            var r = h.getBoundingClientRect();
            x = r.left + 10; y = r.top + 10;
          }
          var w  = tip.offsetWidth;
          var hh = tip.offsetHeight;
          var vw = window.innerWidth  || document.documentElement.clientWidth;
          var vh = window.innerHeight || document.documentElement.clientHeight;
          var left = x, top = y;
          if (left + w > vw) { left = Math.max(6, vw - w - 6); }
          if (top + hh > vh) { top  = Math.max(6, vh - hh - 6); }
          tip.style.left = left + 'px';
          tip.style.top  = top + 'px';
        }
        function reset(){
          tip.style.left = '';
          tip.style.top  = '';
        }
        /* The tooltip only becomes visible through the CSS :hover/:focus rule,
           so measure it just after it was shown. */
        h.addEventListener('mouseenter', function(e){ setTimeout(function(){ place(e); }, 0); });
        h.addEventListener('focus',      function(e){ setTimeout(function(){ place(e); }, 0); });
        h.addEventListener('mouseleave', reset);
        h.addEventListener('blur',       reset);
      });
    })();
  </script>

  </body>
</html>