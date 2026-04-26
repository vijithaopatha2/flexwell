<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Report Generation Dashboard</title>
  <style>
    body {
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      max-width: 1000px;
      margin: 0 auto;
      padding: 20px;
      background-color: #f5f7fa;
    }
    .header {
      text-align: center;
      margin-bottom: 30px;
      color: #2c3e50;
    }
    .reports-container {
      display: grid;
      grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
      gap: 20px;
    }
    .report-card {
      background-color: white;
      border-radius: 8px;
      padding: 20px;
      box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
      transition: transform 0.2s, box-shadow 0.2s;
    }
    .report-card:hover {
      transform: translateY(-5px);
      box-shadow: 0 6px 10px rgba(0, 0, 0, 0.15);
    }
    .report-title {
      font-size: 18px;
      font-weight: 600;
      margin-bottom: 10px;
      color: #2c3e50;
    }
    .report-description {
      font-size: 14px;
      color: #7f8c8d;
      margin-bottom: 15px;
      min-height: 60px;
    }
    .generate-btn {
      background-color: #3498db;
      color: white;
      border: none;
      padding: 10px 15px;
      border-radius: 4px;
      cursor: pointer;
      font-weight: 500;
      transition: background-color 0.2s;
      width: 100%;
    }
    .generate-btn:hover {
      background-color: #2980b9;
    }
    .status-area {
      margin-top: 30px;
      padding: 20px;
      border-radius: 8px;
      background-color: white;
      box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
    }
    .status-title {
      font-size: 18px;
      font-weight: 600;
      margin-bottom: 10px;
      color: #2c3e50;
    }
    .status-content {
      min-height: 100px;
      padding: 15px;
      background-color: #f8f9fa;
      border-radius: 4px;
      font-family: monospace;
    }
    .loading {
      display: none;
      text-align: center;
      margin: 10px 0;
    }
    .spinner {
      border: 4px solid rgba(0, 0, 0, 0.1);
      width: 36px;
      height: 36px;
      border-radius: 50%;
      border-left-color: #3498db;
      animation: spin 1s linear infinite;
      margin: 0 auto;
    }
    @keyframes spin {
      0% { transform: rotate(0deg); }
      100% { transform: rotate(360deg); }
    }
  </style>
</head>
<body>
  <div class="header">
    <h1>Report Generation Dashboard</h1>
    <p>Click on any button to generate the corresponding report</p>
  </div>

  <div class="reports-container">
    <div class="report-card">
      <div class="report-title">Users</div>
      <div class="report-description">Monthly sales analysis with revenue, trends, and top-performing products.</div>
      <button class="generate-btn" onclick="window.location.href='<?=ROOT?>/Manager/userReport'">Generate Report</button>
    </div>

    <div class="report-card">
      <div class="report-title">Clients </div>
      <div class="report-description">Complete financial overview with income statement, balance sheet, and cash flow.</div>
      <button class="generate-btn" onclick="window.location.href = '<?=ROOT?>/Manager/clientReport'">Generate Report</button>
    </div>

    <div class="report-card">
      <div class="report-title">Medical Consultants</div>
      <div class="report-description">Customer demographics, buying patterns, and loyalty metrics analysis.</div>
      <button class="generate-btn" onclick="window.location.href = '<?=ROOT?>/Manager/medicalReport'">Generate Report</button>
    </div>

    <div class="report-card">
      <div class="report-title">Trainers</div>
      <div class="report-description">Current inventory levels, restocking needs, and supply chain metrics.</div>
      <button class="generate-btn" onclick="window.location.href = '<?=ROOT?>/Manager/trainerReport'">Generate Report</button>
    </div>

    <div class="report-card">
      <div class="report-title">Marketing Campaign Performance</div>
      <div class="report-description">ROI on marketing campaigns, channel effectiveness, and audience engagement.</div>
      <button class="generate-btn" onclick="generateReport('marketing')">Generate Report</button>
    </div>

    <div class="report-card">
      <div class="report-title">Employee Productivity</div>
      <div class="report-description">Team performance metrics, work allocation, and efficiency analysis.</div>
      <button class="generate-btn" onclick="generateReport('employee')">Generate Report</button>
    </div>
  </div>
</body>
</html>