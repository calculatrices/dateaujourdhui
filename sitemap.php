<?php
// sitemap.php
header("Content-Type: application/xml; charset=utf-8");
$base_url = "https://www.dateaujourdhui.net";

$pages = [
    "/calculateur-d-age.html",
    "/calculateur-de-date.html",
    "/calendrier.html",
    "/compte-a-rebours.html",
    "/contact.html",
    "/date-demain.html",
    "/date-hier.html",
    "/difference-entre-deux-dates.html",
    "/dimanche-de-paques.html",
    "/epiphanie.html",
    "/fete-du-jour.html",
    "/fete-et-saints-d-avril.html",
    "/fete-et-saints-de-decembre.html",
    "/fete-et-saints-de-fevrier.html",
    "/fete-et-saints-de-janvier.html",
    "/fete-et-saints-de-juillet.html",
    "/fete-et-saints-de-juin.html",
    "/fete-et-saints-de-mai.html",
    "/fete-et-saints-de-mars.html",
    "/fete-et-saints-de-novembre.html",
    "/fete-et-saints-de-octobre.html",
    "/fete-et-saints-de-septembre.html",
    "/heure-actuelle-abidjan.html",
    "/heure-actuelle-allemagne.html",
    "/heure-actuelle-arizona.html",
    "/heure-actuelle-auckland.html",
    "/heure-actuelle-californie.html",
    "/heure-actuelle-cameroun.html",
    "/heure-actuelle-floride.html",
    "/heure-actuelle-guadeloupe.html",
    "/heure-actuelle-las-vegas.html",
    "/heure-actuelle-maroc.html",
    "/heure-actuelle-miroir.html",
    "/heure-actuelle-new-york.html",
    "/heure-actuelle-nouvelle-zelande.html",
    "/heure-actuelle-paris.html",
    "/heure-actuelle-sydney.html",
    "/heure-actuelle-tunisie.html",
    "/heure-actuelle.html",
    "/heure-san-francisco.html",
    "/horoscope-du-jour.html",
    "/jours-dans-un-mois.html",
    "/jours-de-la-semaine.html",
    "/jours-feries-france-2025.html",
    "/jours-restants-annee.html",
    "/lundi-de-paques.html",
    "/mardi-gras.html",
    "/numero-de-semaine.html",
    "/paques.html",
    "/politique-de-confidentialite.html",
    "/premier-de-l-an.html",
    "/prochaine-annee-bissextile.html",
    "/saint-sylvestre.html",
    "/sitemap.html"
];

echo "<?xml version='1.0' encoding='UTF-8'?>";
?>
<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">
<?php foreach($pages as $page): ?>
<url>
  <loc><?= $base_url . $page ?></loc>
  <lastmod><?= date("Y-m-d") ?></lastmod>
  <changefreq>daily</changefreq>
  <priority>0.8</priority>
</url>
<?php endforeach; ?>
</urlset>