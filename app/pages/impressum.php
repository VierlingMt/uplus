<?php
/**
 * Impressum (öffentlich, § 5 DDG).
 *
 * Eigenständige Seite ohne App-Rahmen, damit sie auch ohne Anmeldung erreichbar
 * ist. Inhalte kommen aus cfg('impressum'); leere Felder werden ausgeblendet.
 */
declare(strict_types=1);

$imp = cfg('impressum', []);
$g   = static fn(string $k): string => trim((string) ($imp[$k] ?? ''));
$backUrl = Auth::check() ? url('dashboard') : url('login');
?>
<!doctype html>
<html lang="de" data-base="<?= e(rtrim(cfg('base_path', ''), '/')) ?>">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Impressum – Unternehmen Plus</title>
<link rel="icon" href="<?= asset('img/logo.svg') ?>">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Chivo:wght@400;700;900&family=Bitter:wght@400;500;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="<?= asset('css/app.css') ?>">
<style>
  .legal-wrap{max-width:720px;margin:0 auto;padding:40px 22px 64px}
  .legal-wrap h1{color:var(--wj-blue);margin:0 0 4px}
  .legal-wrap h2{color:var(--wj-teal-d,#0a7d78);font-size:17px;margin:26px 0 6px}
  .legal-wrap p{margin:4px 0;line-height:1.6;color:var(--ink,#20303f)}
  .legal-wrap a{color:var(--wj-blue)}
  .legal-wrap .muted{color:var(--muted,#6b7785)}
  .legal-top{display:flex;align-items:center;gap:12px;margin-bottom:24px}
  .legal-top img{height:40px}
</style>
</head>
<body>
<div class="legal-wrap">
  <div class="legal-top">
    <img src="<?= asset('img/logo.svg') ?>" alt="Unternehmen Plus">
    <a href="<?= $backUrl ?>" class="btn btn--ghost" style="margin-left:auto">← Zurück</a>
  </div>

  <h1>Impressum</h1>
  <p class="muted">Angaben gemäß § 5 Digitale-Dienste-Gesetz (DDG).</p>

  <h2>Diensteanbieter</h2>
  <p><strong><?= e($g('betreiber')) ?></strong></p>
  <?php if ($g('strasse')): ?><p><?= e($g('strasse')) ?></p><?php endif; ?>
  <?php if ($g('plz_ort')): ?><p><?= e($g('plz_ort')) ?></p><?php endif; ?>
  <?php if ($g('land')): ?><p><?= e($g('land')) ?></p><?php endif; ?>

  <?php if ($g('vertreten_durch')): ?>
    <h2>Vertreten durch</h2>
    <p><?= e($g('vertreten_durch')) ?></p>
  <?php endif; ?>

  <h2>Kontakt</h2>
  <?php if ($g('telefon')): ?><p>Telefon: <?= e($g('telefon')) ?></p><?php endif; ?>
  <?php if ($g('telefax')): ?><p>Telefax: <?= e($g('telefax')) ?></p><?php endif; ?>
  <?php if ($g('email')): ?>
    <p>E-Mail: <a href="mailto:<?= e($g('email')) ?>"><?= e($g('email')) ?></a></p>
  <?php endif; ?>

  <?php if ($g('handelsregister')): ?>
    <h2>Registereintrag</h2>
    <p>Eintragung im Handelsregister.<br>
       Registergericht: <?= e($g('registergericht')) ?><br>
       Registernummer: <?= e($g('handelsregister')) ?></p>
  <?php endif; ?>

  <?php if ($g('ust_id')): ?>
    <h2>Umsatzsteuer-Identifikationsnummer</h2>
    <p>USt-IdNr. gemäß § 27a Umsatzsteuergesetz:<br><?= e($g('ust_id')) ?></p>
  <?php endif; ?>

  <h2>EU-Streitschlichtung</h2>
  <p>Die Europäische Kommission stellt eine Plattform zur Online-Streitbeilegung (OS)
     bereit: <a href="https://ec.europa.eu/consumers/odr/" target="_blank" rel="noopener">https://ec.europa.eu/consumers/odr/</a>.
     Unsere E-Mail-Adresse finden Sie oben im Impressum.</p>

  <h2>Verbraucherstreitbeilegung / Universalschlichtungsstelle</h2>
  <p>Wir sind nicht bereit oder verpflichtet, an Streitbeilegungsverfahren vor einer
     Verbraucherschlichtungsstelle teilzunehmen.</p>

  <h2>Wettbewerb &amp; Urheberrecht</h2>
  <p class="muted">Das Konzept des Businessplanwettbewerbs „Unternehmen Plus" stammt
     von den Wirtschaftsjunioren Forchheim. Die App wurde von Martin Vierling
     entwickelt; sämtliche Urheber- und Nutzungsrechte an der Software liegen bei ihm.</p>

  <p class="muted" style="margin-top:28px;font-size:12px"><?= copyright_html() ?></p>
</div>
</body>
</html>
