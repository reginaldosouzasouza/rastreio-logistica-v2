<?php
header('Content-Type: application/json');

$rastreios = [
  "REG123456BR" => [
    "status" => "coletado",
    "destinatario" => "João da Silva",
    "lat" => -23.4253,
    "lng" => -51.9386,
    "historico" => [
      [
        "data" => "16/12/2025 08:00",
        "titulo" => "Coletado",
        "descricao" => "Mercadoria coletada pelo entregador"
      ]
    ]
  ],

  "REG654321BR" => [
    "status" => "em_rota",
    "destinatario" => "Maria Oliveira",
    "lat" => -23.4300,
    "lng" => -51.9330,
    "historico" => [
      [
        "data" => "16/12/2025 08:00",
        "titulo" => "Coletado",
        "descricao" => "Mercadoria coletada"
      ],
      [
        "data" => "16/12/2025 10:30",
        "titulo" => "Em rota",
        "descricao" => "Entrega em deslocamento"
      ]
    ]
  ],

  "REG999999BR" => [
    "status" => "entregue",
    "destinatario" => "Carlos Souza",
    "lat" => -23.3828555,
    "lng" => -51.9419475,
    "historico" => [
      [
        "data" => "16/12/2025 08:00",
        "titulo" => "Coletado",
        "descricao" => "Mercadoria coletada"
      ],
      [
        "data" => "16/12/2025 10:30",
        "titulo" => "Em rota",
        "descricao" => "Entrega em deslocamento"
      ],
      [
        "data" => "16/12/2025 12:15",
        "titulo" => "Entregue",
        "descricao" => "Entrega concluída"
      ]
    ]
  ]
];

$codigo = strtoupper(trim($_GET['codigo'] ?? ''));

if (isset($rastreios[$codigo])) {
  echo json_encode([
    "success" => true,
    "data" => $rastreios[$codigo]
  ]);
} else {
  echo json_encode([
    "success" => false,
    "message" => "Código de rastreio não encontrado"
  ]);
}




