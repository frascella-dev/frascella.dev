<?php
/**
 * The two pages shown while WordPress is away (design: States): maintenance («Torno
 * subito», while WordPress updates itself) and a database that does not answer («Ho perso
 * il filo»). Included by the drop-ins wp-content/maintenance.php and wp-content/db-error.php
 * (`$frascella_standalone`: 'maintenance' or 'database'), before WordPress has loaded its
 * functions, its database, its plugins or this theme — so nothing here calls WordPress:
 *
 * - the CSS is inline, a small copy of the design system's tokens and of the state's look;
 * - the scene is the theme's own SVG (assets/img/ill-manutenzione.svg, ill-500.svg), inline;
 * - the words are the theme's tree (inc/content/{it,en}/states.php: plain arrays);
 * - the fonts are the theme's built files, found through Vite's manifest; without a build
 *   (or mid-update) the system's fonts stand in, and the page still says what it must.
 *
 * 503 with Retry-After: search engines come back later instead of dropping the pages, and
 * nothing caches the answer. The language is the address's: /en/… English, else Italian.
 */

// phpcs:disable WordPress.WP.AlternativeFunctions, WordPress.Security.EscapeOutput.OutputNotEscaped, WordPress.WP.GlobalVariablesOverride -- WordPress is not loaded here.

defined('ABSPATH') || exit;

(static function (string $kind, string $theme): void {
    $e = static fn (string $s): string => htmlspecialchars($s, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');

    $path = (string) parse_url((string) ($_SERVER['REQUEST_URI'] ?? '/'), PHP_URL_PATH);
    $lang = preg_match('#^/en(/|$)#', $path) === 1 ? 'en' : 'it';
    $tree = is_readable("$theme/inc/content/$lang/states.php") ? include "$theme/inc/content/$lang/states.php" : [];
    $w = (array) ($tree['states'][$kind] ?? []) + [
        'label' => '', 'title' => 'frascella.dev', 'lede' => '', 'reload' => '↻', 'tab' => 'frascella.dev',
    ];

    if (!headers_sent()) {
        http_response_code(503);
        header('Retry-After: ' . ($kind === 'database' ? '300' : '600'));
        header('Content-Type: text/html; charset=utf-8');
        header('Cache-Control: no-cache, no-store, must-revalidate, max-age=0');
        header('X-Robots-Tag: noindex, nofollow');
    }

    // The theme's address on this server, from where it sits under the web root.
    $slash = static fn (string $p): string => rtrim(str_replace('\\', '/', $p), '/');
    $root = $slash((string) realpath((string) ($_SERVER['DOCUMENT_ROOT'] ?? '')));
    $real = $slash((string) realpath($theme));
    $base = $root !== '' && str_starts_with($real, $root . '/') ? substr($real, strlen($root)) : '/wp-content/themes/' . basename($theme);

    $manifest = is_readable("$theme/assets/dist/.vite/manifest.json") ? json_decode((string) file_get_contents("$theme/assets/dist/.vite/manifest.json"), true) : [];
    $font = static function (string $file) use ($manifest, $base): string {
        $built = is_array($manifest) ? (string) ($manifest["assets/src/fonts/$file"]['file'] ?? '') : '';

        return $built !== '' ? "$base/assets/dist/$built" : '';
    };
    $faces = '';
    foreach ([['Archivo', 'Archivo-Variable.woff2', 'font-stretch: 62% 125%;'], ['Geist Mono', 'GeistMono-Variable.woff2', '']] as [$family, $file, $more]) {
        $url = $font($file);
        if ($url !== '') {
            $faces .= "@font-face { font-family: \"$family\"; src: url(\"{$e($url)}\") format(\"woff2\"); font-weight: 100 900; $more font-display: swap; }\n";
        }
    }

    $scene = (string) @file_get_contents("$theme/assets/img/" . ($kind === 'database' ? 'ill-500.svg' : 'ill-manutenzione.svg'));
    $scene = str_starts_with(ltrim($scene), '<svg') ? $scene : '';

    // The title's one underlined word, drawn by the theme's own doodle (pure PHP, no WordPress).
    $title = str_replace(['&lt;u&gt;', '&lt;/u&gt;'], ['<u>', '</u>'], $e((string) $w['title']));
    if (is_readable("$theme/inc/doodles.php")) {
        require_once "$theme/inc/doodles.php";
    }
    $title = function_exists('frascella_doodle_marks') ? frascella_doodle_marks($title, 'load') : strip_tags($title);
    $label = (string) $w['label'];
    $self = $e((string) ($_SERVER['REQUEST_URI'] ?? '/'));
    ?>
<!doctype html>
<html lang="<?= $lang === 'en' ? 'en-GB' : 'it-IT' ?>">
<head>
<meta charset="utf-8" />
<meta name="viewport" content="width=device-width, initial-scale=1" />
<meta name="robots" content="noindex, nofollow" />
<title><?= $e((string) $w['tab']) ?> | frascella.dev</title>
<link rel="icon" href="<?= $e($base) ?>/assets/img/icons/favicon.svg" type="image/svg+xml" />
<style>
<?= $faces ?>
:root {
  --bone: #efeae0; --sand: #d8cdb8; --ink: #12150f; --ink-soft: #575247; --ultramarine: #2b36e8; --ultramarine-light: #9aa1ff; --on-ink: #efeae0;
  --font-sans: Archivo, "Helvetica Neue", Arial, sans-serif; --font-mono: "Geist Mono", ui-monospace, Menlo, monospace;
  --ease-out: cubic-bezier(0.22, 1, 0.36, 1); --ease-inout: cubic-bezier(0.65, 0, 0.35, 1); --ease-spring: cubic-bezier(0.34, 1.56, 0.64, 1);
  --margin: max(20px, min(64px, 4.45vw));
  --fs-t1: clamp(19px, 17.89px + 0.286vw, 23.4px); --fs-t5: clamp(44px, 21.71px + 5.714vw, 124px);
}
* { box-sizing: border-box; }
html { background: var(--bone); }
body { margin: 0; min-height: 100vh; display: grid; grid-template-rows: auto 1fr auto; background: var(--bone); color: var(--ink); font: 400 17px/1.55 var(--font-sans); -webkit-font-smoothing: antialiased; }
a { color: inherit; }
.top, .foot { display: flex; align-items: center; justify-content: space-between; gap: 16px; padding: 24px var(--margin); }
.top svg { display: block; width: 31px; height: 38px; transform: rotate(15deg); }
.label { margin: 0; font: 500 11.5px/16px var(--font-mono); letter-spacing: 0.04em; text-transform: uppercase; color: var(--ink-soft); }
main { display: grid; grid-template-columns: minmax(0, 1.15fr) minmax(0, 1fr); align-items: center; gap: clamp(32px, 5vw, 96px); width: 100%; max-width: 1680px; margin: 0 auto; padding: clamp(24px, 5vw, 80px) var(--margin); }
.copy { display: grid; justify-items: start; gap: 24px; }
h1 { margin: 0; font-size: var(--fs-t5); font-weight: 800; font-variation-settings: "wdth" 75; font-stretch: 75%; line-height: 0.92; letter-spacing: -0.025em; text-wrap: balance; }
.lede { margin: 0; max-width: 40ch; font-size: var(--fs-t1); line-height: 1.4; color: var(--ink-soft); text-wrap: pretty; }
.btn { position: relative; isolation: isolate; overflow: hidden; display: inline-flex; align-items: center; gap: 12px; min-height: 48px; padding: 0 22px; border-radius: 999px; background: var(--ultramarine); color: var(--bone); font: 600 14px/1 var(--font-sans); text-decoration: none; transition: color 500ms var(--ease-out); }
.btn::before { content: ""; position: absolute; inset: 0; z-index: -1; background: var(--ink); transform: translateY(101%); transition: transform 500ms var(--ease-out); }
.btn:hover::before, .btn:focus-visible::before { transform: none; }
.btn svg { width: 12px; height: 12px; fill: none; stroke: currentColor; stroke-width: 1.6; stroke-linecap: round; stroke-linejoin: round; }
a:focus-visible { outline: 2px solid var(--ultramarine); outline-offset: 4px; }
.art { width: 100%; max-width: 560px; justify-self: center; padding: clamp(16px, 3vw, 40px); border-radius: 36px; background: var(--sand); }
.fd-ill { display: block; width: 100%; height: auto; overflow: visible; }
.fd-ill .fd-ink { stroke-dasharray: 1 2; animation: ink 600ms var(--ease-inout) both; animation-duration: var(--t, 600ms); animation-delay: var(--d, 0ms); }
.fd-ill .fd-ill-pop { transform-box: fill-box; transform-origin: center; animation: pop 560ms var(--ease-spring) var(--d, 0ms) both; }
.fd-scrib { position: relative; isolation: isolate; display: inline-block; white-space: nowrap; }
.fd-doodle { position: absolute; z-index: -1; overflow: visible; pointer-events: none; }
.fd-doodle .fd-fill { fill: var(--ultramarine); }
.fd-doodle .fd-ink { fill: none; stroke: #fff; stroke-linecap: round; stroke-linejoin: round; stroke-dasharray: 1 2; animation: ink 1000ms var(--ease-inout) 900ms both; }
.fd-doodle--under { left: -2%; bottom: -0.28em; width: 104%; height: 0.32em; }
.fd-stop { display: inline-block; width: 0.15em; height: 0.15em; margin-left: 0.04em; background: var(--ultramarine); transform: rotate(15deg); }
@keyframes ink { from { stroke-dashoffset: 1.08; } to { stroke-dashoffset: 0; } }
@keyframes pop { from { opacity: 0; transform: scale(0.86); } }
@media (max-width: 960px) {
  main { grid-template-columns: minmax(0, 1fr); align-content: start; }
  .art { max-width: 420px; justify-self: start; }
}
@media (prefers-reduced-motion: reduce) { *, *::before { animation: none !important; transition: none !important; } }
</style>
</head>
<body>
<header class="top">
    <a href="/" aria-label="frascella.dev, home"><svg viewBox="0 0 269.41 330.22" aria-hidden="true" focusable="false"><polygon fill="#2b36e8" points="206.325988 288.939725 238.880399 297.662639 230.157476 330.217021 197.603065 321.494106"/><path fill="#12150f" d="M185.726921,40.2743058 C230.945107,58.7099815 262.658974,100.157139 268.630749,148.622532 L232.494756,138.939766 C227.901083,121.796586 218.875848,106.164296 206.325988,93.6144472 L188.024769,161.91586 L269.410291,183.72281 L260.687369,216.277191 L179.301846,194.469905 L148.771617,308.409734 L116.217543,299.686819 Z"/><path fill="#12150f" d="M39.5062422,0 L153.446176,30.5302014 L131.639206,111.915649 L99.0847949,103.192735 L112.169179,54.3613311 L63.3377307,41.2772961 L41.530424,122.662744 L122.916283,144.470031 L114.193361,177.024075 L34.1734701,155.583136 C30.1197141,198.422886 53.6246238,239.134652 92.752065,257.043893 L83.936797,289.942715 C21.0263992,264.294002 -12.9688008,195.840253 4.61488847,130.216852 Z"/></svg></a>
    <p class="label">frascella.dev</p>
</header>
<main id="contenuto">
    <div class="copy">
        <?php if ($label !== '') : ?><p class="label">503 · <?= $e($label) ?></p><?php endif; ?>
        <h1><?= $title ?></h1>
        <?php if ($w['lede'] !== '') : ?><p class="lede"><?= $e((string) $w['lede']) ?></p><?php endif; ?>
        <a class="btn" href="<?= $self ?>"><?= $e((string) $w['reload']) ?> <svg viewBox="0 0 12 12" aria-hidden="true"><path d="M2 6h8M6.5 2.5 10 6l-3.5 3.5"/></svg></a>
    </div>
    <?php if ($scene !== '') : ?><div class="art" aria-hidden="true"><?= $scene ?></div><?php endif; ?>
</main>
<footer class="foot"><p class="label">Emanuele Frascella · Taranto</p></footer>
</body>
</html>
<?php
})(
    isset($frascella_standalone) && $frascella_standalone === 'database' ? 'database' : 'maintenance',
    dirname(__DIR__),
);
