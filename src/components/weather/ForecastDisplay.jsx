import { getWeatherIconUrl } from '../../api/weather';

function ForecastDisplay({ forecast }) {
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

  if (!forecastByDay.length) return null;

  return (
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
              <img src={getWeatherIconUrl(item.weather[0].icon)} alt="" className="weather-forecast-icon" />
            )}
            <div className="weather-forecast-temp">
              {Math.round(item.main?.temp_min ?? 0)}° / {Math.round(item.main?.temp_max ?? 0)}°
            </div>
            <div className="weather-forecast-desc">{item.weather?.[0]?.description ?? '—'}</div>
          </div>
        ))}
      </div>
    </section>
  );
}

export default ForecastDisplay;
