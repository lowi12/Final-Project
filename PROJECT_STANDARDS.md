# Project Standards

This document defines code quality, UI/UX, and security standards for the front-end.

---

## 3.1 Code Quality

- **Use ES6+ JavaScript features**  
  Prefer arrow functions, destructuring, spread, optional chaining, async/await, template literals, and `const`/`let`.

- **Follow React best practices (hooks, Context API)**  
  Use functional components, hooks (`useState`, `useEffect`, `useCallback`, `useMemo`), and Context API for shared state. Avoid prop drilling.

- **Implement proper error boundaries**  
  Wrap route-level or critical sections in error boundary components. Log errors and show a fallback UI so one failure doesn’t crash the whole app.

- **Write clean, well-commented code**  
  Keep functions small and single-purpose. Add brief comments for non-obvious logic.

---

## 3.2 UI/UX Requirements

- **Implement responsive design**  
  Use a CSS framework (Tailwind, Bootstrap, or Material-UI) and ensure layouts work on mobile, tablet, and desktop.

- **Add loading skeletons**  
  Use skeleton placeholders (not only spinners) while data is loading for better perceived performance and UX.

- **Include proper form validation feedback**  
  Validate on submit (and optionally on blur). Show clear, inline error messages and success states.

- **Design intuitive navigation**  
  Use consistent navigation placement, clear labels, and breadcrumbs or back actions where helpful.

---

## 3.3 Security

- **Sanitize user inputs**  
  Escape/sanitize before rendering (e.g. avoid `dangerouslySetInnerHTML` with raw user content). Validate and sanitize on the client; treat backend validation as authoritative.

- **Implement CORS properly**  
  Configure CORS on the backend to allow only trusted origins. The front-end should call APIs on the same origin or explicitly allowed origins.

- **Store API keys in environment variables**  
  Use `.env` for all API keys and secrets (e.g. `VITE_*` for Vite). Never commit real keys. Document required keys in `.env.example` without values.

- **Use HTTPS for all API calls**  
  In production, all API base URLs must use HTTPS. Ensure `VITE_API_URL` and any other API URLs use `https://`.
