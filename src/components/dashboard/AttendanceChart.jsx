import { LineChart, Line, XAxis, YAxis, CartesianGrid, Tooltip, Legend, ResponsiveContainer } from 'recharts';

function AttendanceChart({ data }) {
  if (!data?.length) return null;
  return (
    <div className="chart-card chart-card-full">
      <h3>Attendance Rate (School Days)</h3>
      <ResponsiveContainer width="100%" height={280}>
        <LineChart data={data}>
          <CartesianGrid strokeDasharray="3 3" />
          <XAxis dataKey="day" />
          <YAxis domain={[80, 100]} />
          <Tooltip />
          <Legend />
          <Line type="monotone" dataKey="rate" stroke="#22c55e" strokeWidth={2} dot={{ r: 4 }} name="Attendance %" />
        </LineChart>
      </ResponsiveContainer>
    </div>
  );
}

export default AttendanceChart;
