<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <title>Rastreio de Entregas</title>
  <link rel="stylesheet" href="../assets/rastreio.css">
  <link  rel="stylesheet"  href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"/>

</head>
<body>

<div class="container">
  <h1>Rastreio de Entregas</h1>

  <div class="box">
    <input type="text" id="codigo" placeholder="Ex: REG123456BR">
    <button onclick="rastrear()">Rastrear</button>
  </div>

  <div id="resultado"></div>

  <!-- STATUS VISUAL -->
  <div id="status-visual" class="status-visual hidden"></div>


  <div class="status-bar">
    <div class="step" id="step-coletado">Coletado</div>
    <div class="line"></div>
    <div class="step" id="step-em_rota">Em rota</div>
    <div class="line"></div>
    <div class="step" id="step-entregue">Entregue</div>
  </div>
</div>

<div id="map"></div>





<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script src="assets/script.js"></script>


</body>
</html>

