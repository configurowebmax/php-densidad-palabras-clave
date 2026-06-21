<?php
/**
 * Comprobador de Densidad de Palabras Clave
 * Analiza un texto y muestra el top de palabras más repetidas.
 */
header('Content-Type: text/html; charset=utf-8');

$top = [];
$total = 0;
$textoIn = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty($_POST['texto'])) {
    $textoIn = $_POST['texto'];
    $limpio = strtolower($textoIn);
    $limpio = preg_replace('/[^\p{L}\p{N}\s]/u', ' ', $limpio);
    $limpio = str_replace(['á','é','í','ó','ú','ñ'],['a','e','i','o','u','n'],$limpio);

    $stop = ['de','la','que','el','en','y','a','los','del','se','las','por','un','para','con','no','una','su','al','lo','como','mas','pero','sus','le','ya','o','este','si','porque','esta','entre','cuando','muy','sin','sobre','tambien','me','hasta','hay','donde','quien','desde','todo','nos','durante','todos','uno','les','ni','contra','otros','ese','eso','ante','ellos','e','esto','mi','antes','algunos','que','unos','yo','otro','otras','otra','el','tanto','esa','estos','mucho','quienes','nada','pocos','ella','estar','estas','algunas','algo','nosotros','mis','tu','ti','tus','ellas','es','son','fue','ser','tiene','han','habia'];

    $palabras = array_filter(explode(' ', $limpio), function($p) use ($stop) {
        return $p !== '' && mb_strlen($p) >= 3 && !in_array($p, $stop);
    });
    $total = count($palabras);
    $freq = array_count_values($palabras);
    arsort($freq);
    $top = array_slice($freq, 0, 15, true);
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Comprobador de Densidad de Palabras Clave SEO | ConfiguroWeb</title>
<meta name="description" content="Analiza la densidad de palabras clave de tus textos. Herramienta SEO gratuita para optimizar contenido. De ConfiguroWeb.">
<meta name="keywords" content="densidad palabras clave, keyword density, analizador seo, seo texto, optimizar contenido">
<meta property="og:type" content="website">
<meta property="og:title" content="Comprobador de Densidad de Palabras Clave SEO">
<meta property="og:description" content="Analiza la densidad de palabras clave de tus textos online.">
<link rel="canonical" href="https://demoscweb.com/github/php-densidad-palabras-clave/">
<script type="application/ld+json">
{"@context":"https://schema.org","@type":"WebApplication","name":"Comprobador Densidad de Palabras Clave","applicationCategory":"DeveloperApplication","operatingSystem":"Any","offers":{"@type":"Offer","price":"0","priceCurrency":"USD"},"author":{"@type":"Person","name":"ConfiguroWeb","url":"https://configuroweb.com"}}
</script>
<link rel="stylesheet" href="assets/style.css">
</head>
<body>
<header>
  <h1>📊 Comprobador de Densidad de Palabras Clave</h1>
  <p class="subtitle">Descubre las palabras más repetidas en tu contenido SEO.</p>
</header>
<main>
  <form method="POST">
    <label for="texto">Pega tu artículo o contenido aquí:</label>
    <textarea name="texto" id="texto" rows="10" placeholder="Copia aquí el texto completo de tu artículo, post o página web..."><?php echo htmlspecialchars($textoIn); ?></textarea>
    <button type="submit" class="btn-primary">🔍 Analizar densidad</button>
  </form>

  <?php if ($top): ?>
  <div class="resultados">
    <h2>Resultados (<?php echo $total; ?> palabras analizadas)</h2>
    <p class="sub-info">Top 15 palabras clave por frecuencia. Ideal: 1-3% por palabra.</p>
    <table>
      <thead><tr><th>#</th><th>Palabra</th><th>Freq.</th><th>Densidad</th><th>Gráfico</th></tr></thead>
      <tbody>
      <?php
      $i = 1; $maxFreq = reset($top);
      foreach ($top as $palabra => $frecuencia) {
          $densidad = $total > 0 ? round(($frecuencia / $total) * 100, 2) : 0;
          $ancho = $maxFreq > 0 ? round(($frecuencia / $maxFreq) * 100) : 0;
          $claseDensidad = $densidad > 4 ? 'alta' : ($densidad >= 1 ? 'ok' : 'baja');
          echo "<tr><td>{$i}</td><td class='palabra'>{$palabra}</td><td>{$frecuencia}</td><td class='{$claseDensidad}'>{$densidad}%</td><td><div class='barra'><div class='barra-relleno' style='width:{$ancho}%'></div></div></td></tr>";
          $i++;
      }
      ?>
      </tbody>
    </table>
    <div class="leyenda">
      <span class="ok">● 1-3% Óptimo</span> ·
      <span class="alta">● >4% Excesivo</span> ·
      <span class="baja">● <1% Aprovechar más</span>
    </div>
  </div>
  <?php endif; ?>

  <section class="info">
    <h2>¿Qué es la densidad de palabras clave?</h2>
    <p>Es el porcentaje de veces que aparece una palabra respecto al total. Una densidad entre <strong>1% y 3%</strong> es óptima para SEO. Más del <strong>4-5%</strong> puede ser penalizado por Google como "keyword stuffing".</p>
  </section>
</main>
<footer>
  <p>Desarrollado por <a href="https://configuroweb.com" target="_blank">ConfiguroWeb</a> ·
     <a href="https://appscweb.com/citas/" target="_blank">Sistema de Citas</a> ·
     <a href="https://appscweb.com/negocios/" target="_blank">Gestión de Negocios</a></p>
  <p>&copy; <?php echo date('Y'); ?> ConfiguroWeb</p>
</footer>
<script src="assets/script.js"></script>
</body>
</html>