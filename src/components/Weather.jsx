import { useState, useCallback } from 'react';
import {
  getCurrentByCity,
  getCurrentByCoords,
  getForecastByCity,
  getForecastByCoords,
  getWeatherIconUrl,
  WeatherAPIError,
} from '../api/weather';
import './Weather.css';

const DEFAULT_CITY = 'Manila';

function Weather() {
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

  // Group forecast by day (take one per day for 5-day view)
  const forecastByDay = forecast?.list
    ? (() => {
        const byDay = new Map();
        forecast.list.forEach((item) => {
          const day = item.dt_txt?.slice(0, 10);
          if (!byDay.has(day)) byDay.set(day, item);
        });
        return Array.from(byDay.values()).slice(0, 5);
      })()
    : [];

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
                <li>Get a free API key at <a href="https://openweathermap.org/api" target="_blank" rel="noopener noreferrer">openweathermap.org/api</a> (sign up, then copy your key under “API keys”).</li>
                <li>Open the <code>.env</code> file in your project root and set: <code>VITE_OPENWEATHER_API_KEY=your_key_here</code></li>
                <li>Restart the dev server (stop and run <code>npm run dev</code> again).</li>
              </ol>
            </div>
          )}
          {(error.includes('rate') || error.includes('requests')) && (
            <span className="weather-error-hint"> Wait before searching again.</span>
          )}
        </div>
      )}

      {loading && (
        <div className="weather-loading">
          <div className="spinner" />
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
                  <img
                    src={getWeatherIconUrl(current.weather[0].icon)}
                    alt=""
                    className="weather-current-icon"
                  />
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

          <section className="weather-forecast">
            <h2>5-day forecast</h2>
            <div className="weather-forecast-grid">
              {forecastByDay.map((item) => (
                <div key={item.dt} className="weather-forecast-card">
                  <div className="weather-forecast-date">
                    {new Date(item.dt_txt).toLocaleDateString(undefined, {
                      weekday: 'short',
                      month: 'short',
                      day: 'numeric',
                    })}
                  </div>
                  {item.weather?.[0]?.icon && (
                    <img
                      src={getWeatherIconUrl(item.weather[0].icon)}
                      alt=""
                      className="weather-forecast-icon"
                    />
                  )}
                  <div className="weather-forecast-temp">
                    {Math.round(item.main?.temp_min ?? 0)}° / {Math.round(item.main?.temp_max ?? 0)}°
                  </div>
                  <div className="weather-forecast-desc">{item.weather?.[0]?.description ?? '—'}</div>
                </div>
              ))}
            </div>
          </section>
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

export default Weather;
