/**
 * Weather API service (OpenWeatherMap).
 * Re-exports from api/weather for use in weather components.
 */

export {
  getCurrentByCity,
  getCurrentByCoords,
  getForecastByCity,
  getForecastByCoords,
  getWeatherIconUrl,
  WeatherAPIError,
} from '../api/weather';
