<?php
$step = 0.05;
$x1 = isset($_GET['x1']) ? (float)$_GET['x1'] : 13.95;
$y1 = isset($_GET['y1']) ? (float)$_GET['y1'] : 50.60;
$x2 = isset($_GET['x2']) ? (float)$_GET['x2'] : 14.15;
$y2 = isset($_GET['y2']) ? (float)$_GET['y2'] : 50.75;

$n = "?x1=$x1&x2=$x2&y1=".($y1+$step)."&y2=".($y2+$step);
$s = "?x1=$x1&x2=$x2&y1=".($y1-$step)."&y2=".($y2-$step);
$e = "?x1=".($x1+$step)."&x2=".($x2+$step)."&y1=$y1&y2=$y2";
$w = "?x1=".($x1-$step)."&x2=".($x2-$step)."&y1=$y1&y2=$y2";

$url = "https://ows.terrestris.de/osm/service?SERVICE=WMS&VERSION=1.1.1&REQUEST=GetMap&FORMAT=image/png&TRANSPARENT=true&LAYERS=OSM-WMS&STYLES=&SRS=EPSG:4326&BBOX=$x1,$y1,$x2,$y2&WIDTH=600&HEIGHT=600";
?>
<!DOCTYPE html>
<html lang="cs">
<head>
    <meta charset="UTF-8">
    <title>WMS Mapa</title>
    <link rel="stylesheet" href="styl.css">
    <style>
        .m { position: relative; width: 600px; height: 600px; margin: 20px auto; outline: 2px solid #000; }
        .m img { display: block; }
        .b { position: absolute; padding: 15px; background: #fff; border: 1px solid #000; text-decoration: none; color: #000; font: bold 40px sans-serif; z-index: 9; }
        .b:hover { background: #eee; }
        .n { top: 0; left: 50%; transform: translateX(-50%); }
        .s { bottom: 0; left: 50%; transform: translateX(-50%); }
        .w { left: 0; top: 50%; transform: translateY(-50%); }
        .e { right: 0; top: 50%; transform: translateY(-50%); }
    </style>
</head>
<body>
    <div class="m">
        <img src="<?= $url ?>" alt="mapa">
        <a href="<?= $n ?>" class="b n">↑</a>
        <a href="<?= $s ?>" class="b s">↓</a>
        <a href="<?= $w ?>" class="b w">︎←</a>
        <a href="<?= $e ?>" class="b e">︎→</a>
    </div>
    <p style="text-align:center; font-family:sans-serif;">
        Souřadnice: <?= "$x1, $y1, $x2, $y2" ?> | <a href="?">RESETOVAT</a>
    </p>
</body>
</html>