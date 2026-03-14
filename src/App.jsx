import { BrowserRouter, Routes, Route, Navigate } from 'react-router-dom';
import Layout from './components/Layout';
import Login from './components/auth/Login';
import Register from './components/Register';
import Dashboard from './components/dashboard/Dashboard';
import ProgramList from './components/ProgramList';
import ProgramDetails from './components/ProgramDetails';
import SubjectList from './components/SubjectList';
import SubjectDetails from './components/SubjectDetails';
import WeatherWidget from './components/weather/WeatherWidget';
import ProtectedRoute from './components/ProtectedRoute';
import ErrorBoundary from './components/common/ErrorBoundary';
import './App.css';

function App() {
  return (
    <ErrorBoundary>
      <BrowserRouter>
        <Routes>
          <Route path="/login" element={<Login />} />
          <Route path="/register" element={<Register />} />
          <Route path="/" element={<ProtectedRoute><Layout /></ProtectedRoute>}>
            <Route index element={<Dashboard />} />
            <Route path="programs" element={<ProgramList />} />
            <Route path="programs/:id" element={<ProgramDetails />} />
            <Route path="subjects" element={<SubjectList />} />
            <Route path="subjects/:id" element={<SubjectDetails />} />
            <Route path="weather" element={<WeatherWidget />} />
          </Route>
          <Route path="*" element={<Navigate to="/" replace />} />
        </Routes>
      </BrowserRouter>
    </ErrorBoundary>
  );
}

export default App;
