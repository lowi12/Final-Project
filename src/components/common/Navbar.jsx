import { NavLink, useNavigate } from 'react-router-dom';
import { useAuth } from '../../contexts/AuthContext';

function Navbar() {
  const { user, logout } = useAuth();
  const navigate = useNavigate();

  const handleLogout = async () => {
    await logout();
    navigate('/login', { replace: true });
  };

  return (
    <aside className="sidebar">
      <div className="sidebar-header">
        <span className="logo">Academic Portal</span>
      </div>
      <nav className="sidebar-nav">
        <NavLink to="/" end className={({ isActive }) => (isActive ? 'nav-link active' : 'nav-link')}>
          Dashboard
        </NavLink>
        <NavLink to="/programs" className={({ isActive }) => (isActive ? 'nav-link active' : 'nav-link')}>
          Programs
        </NavLink>
        <NavLink to="/subjects" className={({ isActive }) => (isActive ? 'nav-link active' : 'nav-link')}>
          Subjects
        </NavLink>
        <NavLink to="/weather" className={({ isActive }) => (isActive ? 'nav-link active' : 'nav-link')}>
          Weather
        </NavLink>
      </nav>
      <div className="sidebar-footer">
        {user && (
          <div className="user-info">
            <span className="user-email" title={user.email}>{user.email ?? user.name ?? 'User'}</span>
            <button type="button" className="logout-btn" onClick={handleLogout}>
              Logout
            </button>
          </div>
        )}
      </div>
    </aside>
  );
}

export default Navbar;
