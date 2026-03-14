## Final_Project

React + Vite front-end application.

### Project Structure

- **Frontend**: React + Vite (this repository).
- **Backend**: Laravel API (hosted in a separate repository or directory; configure its URL via environment variables, see below).

### Setup Instructions

- **1. Clone the repositories**
  - Clone this **frontend** repository.
  - Clone your **backend** repository (Laravel API) if it is not in the same project.

- **2. Install frontend dependencies**

```bash
npm install
```

- **3. Configure environment variables**
  - Copy `.env.example` to `.env` at the project root:

```bash
cp .env.example .env
```

  - Open `.env` and set:
    - **`VITE_API_URL`**: Base URL for your backend API.
      - Development: keep `/api` if you are using Vite’s proxy to Laravel on `localhost:8000`.
      - Production: your deployed backend URL, e.g. `https://api.example.com/api`.
    - **`VITE_OPENWEATHER_API_KEY`**: Your OpenWeatherMap API key (optional; required only if the Weather page should be fully functional).

- **4. Run the development server**

```bash
npm run dev
```

- **5. Build for production**

```bash
npm run build
```

### Submission Checklist

- **Frontend**
  - Complete source code committed to this GitHub repository.
  - `.env.example` contains all required frontend environment variables (`VITE_API_URL`, `VITE_OPENWEATHER_API_KEY`).

- **Backend**
  - Complete backend source code in its own repository (or documented location).
  - Backend README with its own setup instructions and `.env.example` file.
