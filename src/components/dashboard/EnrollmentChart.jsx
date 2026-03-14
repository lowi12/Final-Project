import { BarChart, Bar, XAxis, YAxis, CartesianGrid, Tooltip, ResponsiveContainer } from 'recharts';

function EnrollmentChart({ data }) {
  if (!data?.length) return null;
  return (
    <div className="chart-card chart-card-full">
      <h3>Monthly Enrollment Trends</h3>
      <ResponsiveContainer width="100%" height={280}>
        <BarChart data={data}>
          <CartesianGrid strokeDasharray="3 3" />
          <XAxis dataKey="month" />
          <YAxis />
          <Tooltip />
          <Bar dataKey="enrollment" fill="#3b82f6" radius={[4, 4, 0, 0]} name="Enrollment" />
        </BarChart>
      </ResponsiveContainer>
    </div>
  );
}

export default EnrollmentChart;
