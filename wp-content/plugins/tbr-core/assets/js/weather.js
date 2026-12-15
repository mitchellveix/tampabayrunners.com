
(async function () {

  const api = 'https://api.open-meteo.com/v1/forecast?latitude=27.9506&longitude=-82.4572&current=temperature_2m,weather_code&daily=temperature_2m_max,temperature_2m_min&temperature_unit=fahrenheit&timezone=America%2FNew_York&forecast_days=1';

  const conditions = {
    0: ['Clear Sky', '☀️'],
    1: ['Mainly Clear', '🌤️'],
    2: ['Partly Cloudy', '⛅'],
    3: ['Overcast', '☁️'],
    45: ['Foggy', '🌫️'],
    48: ['Foggy', '🌫️'],
    51: ['Drizzle', '🌦️'],
    61: ['Light Rain', '🌧️'],
    63: ['Rain', '🌧️'],
    65: ['Heavy Rain', '🌧️'],
    80: ['Rain Showers', '🌦️'],
    81: ['Rain Showers', '🌧️'],
    82: ['Heavy Showers', '⛈️'],
    95: ['Thunderstorms', '⛈️'],
    96: ['Thunderstorms', '⛈️'],
    99: ['Thunderstorms', '⛈️']
  };

  try {
    const response = await fetch(api);

    if (!response.ok) throw new Error('Weather unavailable');

    const data = await response.json();

    const condition = conditions[data.current.weather_code]
      || ['Current Conditions', '🌤️'];

    document.getElementById('tbr-temp').textContent =
      Math.round(data.current.temperature_2m) + '°F';

    document.getElementById('tbr-high').textContent =
      Math.round(data.daily.temperature_2m_max[0]) + '°F';

    document.getElementById('tbr-low').textContent =
      Math.round(data.daily.temperature_2m_min[0]) + '°F';

    document.getElementById('tbr-condition').textContent =
      condition[0];

    document.getElementById('tbr-icon').textContent =
      condition[1];

  } catch (error) {
    document.getElementById('tbr-condition').textContent =
      'Weather temporarily unavailable';
  }

})();
