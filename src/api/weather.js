/**
 * Weather API (OpenWeatherMap).
 * Set VITE_OPENWEATHER_API_KEY in .env (get key at https://openweathermap.org/api).
 * Handles rate limiting (429) and errors gracefully.
 */

const BASE = 'https://api.openweathermap.org/data/2.5';
const API_KEY = import.meta.env.VITE_OPENWEATHER_API_KEY || '';

function buildUrl(path, params) {
  const search = new URLSearchParams({ ...params, appid: API_KEY });
  return `${BASE}${path}?${search.toString()}`;
}

export class WeatherAPIError extends Error {
  constructor(message, status, code) {
    super(message);
    this.name = 'WeatherAPIError';
    this.status = status;
    this.code = code;
  }
}

async function handleResponse(res) {
  const data = await res.json().catch(() => ({}));

  if (res.status === 429) {
    throw new WeatherAPIError(
      'Too many requests. Please wait a minute before searching again.',
      429,
      'RATE_LIMIT'
    );
  }

  if (!res.ok) {
    const msg =
      data?.message ||
      (res.status === 401 ? 'Invalid API key. Check your .env configuration.' : res.statusText) ||
      'Weather request failed';
    throw new WeatherAPIError(msg, res.status, data?.cod);
  }

  return data;
}

/**
 * Get current weather by city name.
 */
export async function getCurrentByCity(city) {
  if (!API_KEY) {
    throw new WeatherAPIError('Weather API key is not configured. Add VITE_OPENWEATHER_API_KEY to .env', 0, 'NO_API_KEY');
  }
  const url = buildUrl('/weather', { q: city, units: 'metric' });
  const res = await fetch(url);
  return handleResponse(res);
}

/**
 * Get current weather by coordinates (geolocation).
 */
export async function getCurrentByCoords(lat, lon) {
  if (!API_KEY) {
    throw new WeatherAPIError('Weather API key is not configured. Add VITE_OPENWEATHER_API_KEY to .env', 0, 'NO_API_KEY');
  }
  const url = buildUrl('/weather', { lat, lon, units: 'metric' });
  const res = await fetch(url);
  return handleResponse(res);
}

/**
 * Get 5-day forecast (3-hour steps) by city name.
 */
export async function getForecastByCity(city) {
  if (!API_KEY) {
    throw new WeatherAPIError('Weather API key is not configured. Add VITE_OPENWEATHER_API_KEY to .env', 0, 'NO_API_KEY');
  }
  const url = buildUrl('/forecast', { q: city, units: 'metric' });
  const res = await fetch(url);
  return handleResponse(res);
}

/**
 * Get 5-day forecast by coordinates.
 */
export async function getForecastByCoords(lat, lon) {
  if (!API_KEY) {
    throw new WeatherAPIError('Weather API key is not configured. Add VITE_OPENWEATHER_API_KEY to .env', 0, 'NO_API_KEY');
  }
  const url = buildUrl('/forecast', { lat, lon, units: 'metric' });
  const res = await fetch(url);
  return handleResponse(res);
}

/**
 * OpenWeatherMap icon URL (use icon code from API, e.g. "01d", "10n").
 */
export function getWeatherIconUrl(iconCode) {
  if (!iconCode) return null;
  return `https://openweathermap.org/img/wn/${iconCode}@2x.png`;
}
