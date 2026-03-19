document.addEventListener("DOMContentLoaded", () => {
    const yearSpan = document.getElementById("year");
    if (yearSpan) {
        yearSpan.textContent = new Date().getFullYear().toString();
    }

    initProducts();
    initGpsSimulation();
});

function initProducts() {
    const container = document.getElementById("product-list");
    if (!container) return;

    fetch("assets/public/api_products.php")
        .then((res) => res.json())
        .then((data) => {
            container.innerHTML = "";
            if (!Array.isArray(data) || data.length === 0) {
                container.innerHTML = "<p>Aucun produit disponible pour le moment.</p>";
                return;
            }
            data.forEach((p) => {
                const card = document.createElement("div");
                card.className = "card";
                card.innerHTML = `
                    <h3>${p.nom}</h3>
                    <p>${p.description || ""}</p>
                    <p><strong>${Number(p.prix).toFixed(2)} GNF</strong></p>
                `;
                container.appendChild(card);
            });
        })
        .catch(() => {
            container.innerHTML = "<p>Impossible de charger les produits.</p>";
        });
}

function initGpsSimulation() {
    const map = document.getElementById("gps-map");
    if (!map) return;

    fetch("assets/public/api_vehicles.php")
        .then((res) => res.json())
        .then((vehicles) => {
            if (!Array.isArray(vehicles)) vehicles = [];
            const els = vehicles.map((v) => addVehicleMarker(map, v));
            startVehicleAnimation(map, els);
        })
        .catch(() => {
            const fallback = [
                { id: 1, nom: "Moto 1", position: "20,40", statut: "actif" },
                { id: 2, nom: "Taxi 1", position: "60,30", statut: "actif" },
                { id: 3, nom: "Taxi 2", position: "35,70", statut: "inactif" },
            ];
            const els = fallback.map((v) => addVehicleMarker(map, v));
            startVehicleAnimation(map, els);
        });
}

function addVehicleMarker(map, vehicle) {
    const el = document.createElement("div");
    el.className = "gps-vehicle";
    const [x, y] = String(vehicle.position || "50,50").split(",").map(Number);
    el.style.left = `${Math.max(5, Math.min(95, x))}%`;
    el.style.top = `${Math.max(5, Math.min(95, y))}%`;
    el.title = `${vehicle.nom} (${vehicle.statut})`;

    const label = document.createElement("span");
    label.textContent = "•";
    el.appendChild(label);

    map.appendChild(el);
    return el;
}

function startVehicleAnimation(map, markers) {
    if (!markers || markers.length === 0) return;

    // Animation simple : petits déplacements aléatoires pour simuler le mouvement
    setInterval(() => {
        markers.forEach((el) => {
            const currentLeft = parseFloat(el.style.left || "50");
            const currentTop = parseFloat(el.style.top || "50");

            const deltaX = (Math.random() - 0.5) * 4; // -2% à +2%
            const deltaY = (Math.random() - 0.5) * 4;

            const nextLeft = Math.max(5, Math.min(95, currentLeft + deltaX));
            const nextTop = Math.max(5, Math.min(95, currentTop + deltaY));

            el.style.left = `${nextLeft}%`;
            el.style.top = `${nextTop}%`;
        });
    }, 2000);
}

