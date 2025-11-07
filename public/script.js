const apiURL = "https://cdnayak2000-qtrip.onrender.com/cities";

async function loadCities() {
  const response = await fetch(apiURL);
  const cities = await response.json();

  const container = document.getElementById("cities");
  container.innerHTML = "";

  cities.forEach(city => {
    const card = document.createElement("div");
    card.classList.add("city-card");
    card.innerHTML = `
      <img src="${city.image}" alt="${city.city}">
      <h3>${city.city}</h3>
      <p>${city.description}</p>
    `;
    container.appendChild(card);
  });
}

document.addEventListener("DOMContentLoaded", loadCities);
