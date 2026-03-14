import { useState, useEffect, useCallback } from 'react';
import {
  mockEnrollmentByMonth,
  mockStudentsByCourse,
  mockAttendanceByDay,
} from '../data/mockData';

const FAKE_DELAY_MS = 800;

/**
 * Simulates API fetch for chart data. Replace with real API calls when backend is ready.
 */
async function fetchChartData() {
  await new Promise((r) => setTimeout(r, FAKE_DELAY_MS));
  return {
    enrollmentByMonth: [...mockEnrollmentByMonth],
    studentsByCourse: [...mockStudentsByCourse],
    attendanceByDay: [...mockAttendanceByDay],
  };
}

export function useDashboardCharts() {
  const [data, setData] = useState(null);
  const [loading, setLoading] = useState(true);
  const [error, setError] = useState(null);

  const load = useCallback(async () => {
    setLoading(true);
    setError(null);
    try {
      const result = await fetchChartData();
      setData(result);
    } catch (err) {
      setError(err.message || 'Failed to load chart data');
    } finally {
      setLoading(false);
    }
  }, []);

  useEffect(() => {
    load();
  }, [load]);

  return { data, loading, error, refetch: load };
}
