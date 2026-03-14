import { useState, useCallback } from 'react';
import {
  getCurrentByCity,
  getCurrentByCoords,
  getForecastByCity,
  getForecastByCoords,
  getWeatherIconUrl,
  WeatherAPIError,
} from '../../api/weather';
import LoadingSpinner from '../common/LoadingSpinner';
import ForecastDisplay from './ForecastDisplay';
import '../Weather.css';

const DEFAULT_CITY = 'Manila';

function WeatherWidget() {
  const [city, setCity] = useState('');
  const [current, setCurrent] = useState(null);
  const [forecast, setForecast] = useState(null);
  const [loading, setLoading] = useState(false);
  const [error, setError] = useState(null);
  const [locationName, setLocationName] = useState('');

  const loadWeather = useCallback(async (fetchCurrent, fetchForecast, name) => {
    setLoading(true);
    setError(null);
    try {
      const [currentData, forecastData] = await Promise.all([fetchCurrent(), fetchForecast()]);
      setCurrent(currentData);
      setForecast(forecastData);
      setLocationName(name || currentData?.name || '');
    } catch (err) {
      const message =
        err instanceof WeatherAPIError
          ? err.message
          : err?.message || 'Unable to load weather. Check your connection.';
      setError(message);
      setCurrent(null);
      setForecast(null);
    } finally {
      setLoading(false);
    }
  }, []);

  const handleSearch = (e) => {
    e.preventDefault();
    const q = city.trim() || DEFAULT_CITY;
    setCity(q);
    loadWeather(
      () => getCurrentByCity(q),
      () => getForecastByCity(q),
      q
    );
  };

  const handleUseLocation = () => {
    if (!navigator.geolocation) {
      setError('Geolocation is not supported by your browser.');
      return;
    }
    setLoading(true);
    setError(null);
    navigator.geolocation.getCurrentPosition(
      (pos) => {
        const { latitude, longitude } = pos.coords;
        loadWeather(
          () => getCurrentByCoords(latitude, longitude),
          () => getForecastByCoords(latitude, longitude),
          null
        );
      },
      () => {
        setError('Location access denied or unavailable.');
        setLoading(false);
      }
    );
  };

  return (
    <div className="weather-page">
      <header className="weather-header">
        <h1>Weather</h1>
        <p>Current conditions and 5-day forecast</p>
      </header>

      <form className="weather-search" onSubmit={handleSearch}>
        <input
          type="text"
          value={city}
          onChange={(e) => setCity(e.target.value)}
          placeholder="City name (e.g. Manila)"
          aria-label="City name"
          className="weather-input"
        />
        <button type="submit" className="weather-btn" disabled={loading}>
          Search
        </button>
        <button type="button" className="weather-btn weather-btn-ghost" onClick={handleUseLocation} disabled={loading}>
          Use my location
        </button>
      </form>

      {error && (
        <div className="weather-error" role="alert">
          <p className="weather-error-message">{error}</p>
          {(error.includes('not configured') || error.includes('API key')) && (
            <div className="weather-setup-steps">
              <p><strong>To enable weather search:</strong></p>
              <ol>
                <li>Get a free API key at <a href="https://openweathermap.org/api" target="_blank" rel="noopener noreferrer">openweathermap.org/api</a></li>
                <li>Set <code>VITE_OPENWEATHER_API_KEY=your_key_here</code> in <code>.env</code></li>
                <li>Restart the dev server.</li>
              </ol>
            </div>
          )}
        </div>
      )}

      {loading && (
        <div className="weather-loading">
          <LoadingSpinner />
          <p>Loading weather…</p>
        </div>
      )}

      {!loading && current && (
        <>
          <section className="weather-current">
            <h2>Current weather {locationName ? `— ${locationName}` : ''}</h2>
            <div className="weather-current-card">
              <div className="weather-current-main">
                {current.weather?.[0]?.icon && (
                  <img src={getWeatherIconUrl(current.weather[0].icon)} alt="" className="weather-current-icon" />
                )}
                <div>
                  <span className="weather-temp">{Math.round(current.main?.temp ?? 0)}°C</span>
                  <p className="weather-desc">{current.weather?.[0]?.description ?? '—'}</p>
                </div>
              </div>
              <div className="weather-current-details">
                <div className="weather-detail">
                  <span className="weather-detail-label">Humidity</span>
                  <span className="weather-detail-value">{current.main?.humidity ?? '—'}%</span>
                </div>
                <div className="weather-detail">
                  <span className="weather-detail-label">Wind</span>
                  <span className="weather-detail-value">{current.wind?.speed ?? '—'} m/s</span>
                </div>
                <div className="weather-detail">
                  <span className="weather-detail-label">Feels like</span>
                  <span className="weather-detail-value">{Math.round(current.main?.feels_like ?? 0)}°C</span>
                </div>
              </div>
            </div>
          </section>
          <ForecastDisplay forecast={forecast} />
        </>
      )}

      {!loading && !current && !error && (
        <div className="weather-placeholder">
          <p>Enter a city and click Search, or use “Use my location” to see weather.</p>
        </div>
      )}
    </div>
  );
}

export default WeatherWidget;
