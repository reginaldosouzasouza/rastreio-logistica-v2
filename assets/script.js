let map;
let marker;

// inicia mapa (Leaflet)
function initMap(lat = -23.420999, lng = -51.933056, zoom = 13) {
  if (!map) {
    map = L.map("map").setView([lat, lng], zoom);

    L.tileLayer("https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png", {
      maxZoom: 19,
      attribution: "&copy; OpenStreetMap"
    }).addTo(map);

    marker = L.marker([lat, lng]).addTo(map).bindPopup("Local da entrega").openPopup();
  } else {
    map.setView([lat, lng], zoom);
    marker.setLatLng([lat, lng]);
  }
}

// marca status na barra
function resetStatus() {
  document.querySelectorAll(".step").forEach(step => step.classList.remove("active"));
}

function ativar(id) {
  const el = document.getElementById(id);
  if (el) el.classList.add("active");
}

function marcarStatus(status) {
  resetStatus();

  if (status === "coletado") {
    ativar("step-coletado");
  }
  if (status === "em_rota") {
    ativar("step-coletado");
    ativar("step-em_rota");
  }
  if (status === "entregue") {
    ativar("step-coletado");
    ativar("step-em_rota");
    ativar("step-entregue");
  }
}

// renderiza histórico
function renderHistorico(historico) {
  if (!Array.isArray(historico) || historico.length === 0) return "";

  const itens = historico
    .slice()
    .reverse()
    .map(ev => {
      const data = ev.data || "";
      const status = ev.status || "";
      let desc = ev.descricao || "";

      // ✅ AJUSTE DE TEXTO NO FRONT-END
      if (desc.toLowerCase().includes("entrega saiu para entrega")) {
        desc = "Saiu para entrega";
      }

      return `
        <div style="margin:10px 0; padding:10px; border-left:3px solid #1d4ed8; background:#f8fafc;">
          <div>
            <strong>${status}</strong>
            <small style="color:#64748b;">${data}</small>
          </div>
          <div style="color:#334155;">${desc}</div>
        </div>
      `;
    })
    .join("");

  return `<h3>Histórico</h3>${itens}`;
}

// geocodifica endereço usando Nominatim (OpenStreetMap) — sem pagar
async function geocodificarEndereco(endereco) {
  if (!endereco) return null;

  const url = `https://nominatim.openstreetmap.org/search?format=json&q=${encodeURIComponent(endereco)}`;
  const res = await fetch(url, { headers: { "Accept": "application/json" } });
  const data = await res.json();

  if (Array.isArray(data) && data.length > 0) {
    return {
      lat: parseFloat(data[0].lat),
      lng: parseFloat(data[0].lon)
    };
  }
  return null;
}

// função principal
async function rastrear() {
  const codigo = document.getElementById("codigo").value.trim().toUpperCase();
  if (!codigo) return;

  const res = await fetch(`rastreio.php?codigo=${encodeURIComponent(codigo)}`);
  const data = await res.json();

  const resultado = document.getElementById("resultado");
  resultado.innerHTML = "";

  if (!data.success) {
    resetStatus();
    resultado.innerHTML = `<p style="color:red">${data.message}</p>`;
    return;
  }

  const cliente = data.data.cliente || "—";
  const endereco = data.data.endereco || "";
  const status = data.data.status || "";

  resultado.innerHTML = `
    <p><strong> Cliente:</strong> ${cliente}</p>
    ${endereco ? `<p><strong>Endereço:</strong> ${endereco}</p>` : ""}
    ${renderHistorico(data.data.historico)}
    ${
      endereco
        ? `<p>
            <a href="https://www.google.com/maps/search/?api=1&query=${encodeURIComponent(endereco)}" target="_blank">
              📍 Ver no Google Maps
            </a>
          </p>`
        : ""
    }
  `;

  marcarStatus(status);

  // mostrar mapa (Leaflet)
  if (endereco) {
    const coords = await geocodificarEndereco(endereco);
    if (coords) {
      initMap(coords.lat, coords.lng, 16);
    } else {
      initMap();
    }
  } else {
    initMap();
  }

  // status visual simples (tempo vem do Google Maps)
if (status === "em_rota" && endereco) {
  atualizarStatusVisual("em_rota", "⏱️ Tempo estimado no Maps");
} else {
  atualizarStatusVisual(status);
}

}



function atualizarStatusVisual(status, tempoTexto = "") {
  const box = document.getElementById("status-visual");
  if (!box) return;

  box.className = "status-visual"; // reset
  box.classList.remove("hidden");

  if (status === "em_rota") {
    box.classList.add("status-saiu");
    box.innerHTML = `
      🚚 Saiu para entrega
      <small>${tempoTexto}</small>
    `;
    return;
  }

  if (status === "entregue") {
    box.classList.add("status-chegando");
    box.innerHTML = `
      📍 Entregue
      <small>Entrega finalizada</small>
    `;
    return;
  }

  box.classList.add("hidden");
}



// inicia um mapa padrão vazio
document.addEventListener("DOMContentLoaded", () => {
  initMap();
});




