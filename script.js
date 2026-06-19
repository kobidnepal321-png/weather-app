const apiKey = 'bbaef407b925821f9f7531d557b67da5'; 
const defaultCity = 'Biratnagar';

async function fetchWeather(city) {
  const weatherContainer = document.getElementById('weatherInfo');
  const cityName = document.getElementById('cityName');
  const temperature = document.getElementById('temperature');
  const pressure = document.getElementById('pressure');
  const windSpeed = document.getElementById('windSpeed');

  try {
    
    const response = await fetch(`https://api.openweathermap.org/data/2.5/weather?q=${city}&appid=${apiKey}&units=metric`);

    if (!response.ok) {
      throw new Error('City not found or API error');
    }

    const data = await response.json();

    
    cityName.textContent = city;
    temperature.textContent = data.main.temp;
    pressure.textContent = data.main.pressure;
    windSpeed.textContent = data.wind.speed;
  } catch (error) {
    weatherContainer.innerHTML = `<p style="color:red;">Error: ${error.message}</p>`;
  }
}


window.onload = () => {
  fetchWeather(defaultCity);
};


document.getElementById('searchButton').addEventListener('click', () => {
  const cityInput = document.getElementById('cityInput').value.trim();
  
  if (cityInput) {
    fetchWeather(cityInput);
  } else {
    alert('Please enter a city name.');
  }
});

