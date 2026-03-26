<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Backend Dashboard - HopeRoots</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'DM Sans', sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 20px;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            background: white;
            border-radius: 10px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.3);
            overflow: hidden;
        }

        .header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 30px;
            text-align: center;
        }

        .header h1 {
            font-size: 2.5em;
            margin-bottom: 10px;
        }

        .tabs {
            display: flex;
            background: #f5f5f5;
            border-bottom: 2px solid #ddd;
            overflow-x: auto;
        }

        .tab-btn {
            flex: 1;
            padding: 15px;
            background: none;
            border: none;
            cursor: pointer;
            font-size: 16px;
            font-weight: 500;
            color: #666;
            border-bottom: 3px solid transparent;
            transition: all 0.3s ease;
        }

        .tab-btn.active {
            color: #667eea;
            border-bottom-color: #667eea;
            background: #f0f0f0;
        }

        .tab-btn:hover {
            background: #f0f0f0;
        }

        .content {
            padding: 30px;
        }

        .tab-content {
            display: none;
        }

        .tab-content.active {
            display: block;
            animation: fadeIn 0.3s ease;
        }

        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        th {
            background: #667eea;
            color: white;
            padding: 15px;
            text-align: left;
            font-weight: 600;
        }

        td {
            padding: 12px 15px;
            border-bottom: 1px solid #eee;
        }

        tr:hover {
            background: #f5f5f5;
        }

        .stats {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }

        .stat-card {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 25px;
            border-radius: 10px;
            text-align: center;
        }

        .stat-card h3 {
            font-size: 14px;
            font-weight: 500;
            opacity: 0.9;
            margin-bottom: 10px;
        }

        .stat-card .number {
            font-size: 40px;
            font-weight: 700;
        }

        .no-data {
            text-align: center;
            color: #999;
            padding: 40px 20px;
            font-size: 16px;
        }

        .action-btns {
            display: flex;
            gap: 10px;
            margin-bottom: 20px;
        }

        button {
            padding: 10px 20px;
            background: #667eea;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 14px;
            transition: all 0.3s ease;
        }

        button:hover {
            background: #764ba2;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
        }

        .delete-btn {
            background: #e74c3c;
            padding: 5px 10px;
            font-size: 12px;
        }

        .delete-btn:hover {
            background: #c0392b;
        }

        .search-box {
            margin-bottom: 20px;
        }

        .search-box input {
            width: 100%;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-size: 14px;
        }

        .footer {
            text-align: center;
            padding: 20px;
            background: #f5f5f5;
            color: #666;
            font-size: 14px;
        }

        .query-section {
            margin-top: 30px;
        }

        .query-form {
            background: #f5f5f5;
            padding: 20px;
            border-radius: 5px;
            margin-bottom: 20px;
        }

        .query-form textarea {
            width: 100%;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-family: monospace;
            font-size: 13px;
            margin-bottom: 10px;
            resize: vertical;
            height: 100px;
        }

        .query-result {
            background: #f5f5f5;
            padding: 15px;
            border-radius: 5px;
            margin-top: 20px;
            max-height: 400px;
            overflow-y: auto;
        }

        .error {
            color: #e74c3c;
            padding: 15px;
            background: #fadbd8;
            border-radius: 5px;
            margin-top: 10px;
        }

        .success {
            color: #27ae60;
            padding: 15px;
            background: #d5f4e6;
            border-radius: 5px;
            margin-top: 10px;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>🌱 HopeRoots Backend Dashboard</h1>
            <p>Manage and view all backend data</p>
        </div>

        <div class="tabs">
            <button class="tab-btn active" onclick="showTab('overview')">📊 Overview</button>
            <button class="tab-btn" onclick="showTab('donations')">💰 Donations</button>
            <button class="tab-btn" onclick="showTab('volunteers')">👥 Volunteers</button>
            <button class="tab-btn" onclick="showTab('contacts')">📧 Contacts</button>
            <button class="tab-btn" onclick="showTab('query')">🔍 Run Query</button>
        </div>

        <div class="content">
            <!-- Overview Tab -->
            <div id="overview" class="tab-content active">
                <h2>Dashboard Overview</h2>
                <div class="stats">
                    <div class="stat-card">
                        <h3>Total Donations</h3>
                        <div class="number" id="donation-count">0</div>
                    </div>
                    <div class="stat-card">
                        <h3>Total Volunteers</h3>
                        <div class="number" id="volunteer-count">0</div>
                    </div>
                    <div class="stat-card">
                        <h3>Total Contacts</h3>
                        <div class="number" id="contact-count">0</div>
                    </div>
                    <div class="stat-card">
                        <h3>Total Donation Amount</h3>
                        <div class="number" id="total-amount">$0</div>
                    </div>
                </div>
                <p style="color: #666; margin-top: 20px;">📌 Use the tabs above to view detailed data from each section.</p>
            </div>

            <!-- Donations Tab -->
            <div id="donations" class="tab-content">
                <h2>💰 Donations</h2>
                <div class="action-btns">
                    <button onclick="loadData('donations')">🔄 Refresh</button>
                </div>
                <div id="donations-table"></div>
            </div>

            <!-- Volunteers Tab -->
            <div id="volunteers" class="tab-content">
                <h2>👥 Volunteers</h2>
                <div class="action-btns">
                    <button onclick="loadData('volunteers')">🔄 Refresh</button>
                </div>
                <div id="volunteers-table"></div>
            </div>

            <!-- Contacts Tab -->
            <div id="contacts" class="tab-content">
                <h2>📧 Contacts</h2>
                <div class="action-btns">
                    <button onclick="loadData('contacts')">🔄 Refresh</button>
                </div>
                <div id="contacts-table"></div>
            </div>

            <!-- Query Tab -->
            <div id="query" class="tab-content">
                <h2>🔍 Run Custom Query</h2>
                <div class="query-section">
                    <div class="query-form">
                        <label for="sqlQuery">Enter SQL Query:</label>
                        <textarea id="sqlQuery" placeholder="SELECT * FROM donations LIMIT 10;"></textarea>
                        <button onclick="runQuery()">Execute Query</button>
                    </div>
                    <div id="query-result"></div>
                </div>
            </div>
        </div>

        <div class="footer">
            <p>HopeRoots Backend Management | Database: MySQL | Last Updated: <span id="last-update">-</span></p>
        </div>
    </div>

    <script>
        function showTab(tabName) {
            // Hide all tabs
            const tabs = document.querySelectorAll('.tab-content');
            tabs.forEach(tab => tab.classList.remove('active'));

            // Remove active class from buttons
            const buttons = document.querySelectorAll('.tab-btn');
            buttons.forEach(btn => btn.classList.remove('active'));

            // Show selected tab
            document.getElementById(tabName).classList.add('active');
            event.target.classList.add('active');

            // Load data if overview tab
            if (tabName === 'overview') {
                loadStats();
            } else if (tabName === 'donations') {
                loadData('donations');
            } else if (tabName === 'volunteers') {
                loadData('volunteers');
            } else if (tabName === 'contacts') {
                loadData('contacts');
            }

            // Update last update time
            document.getElementById('last-update').textContent = new Date().toLocaleTimeString();
        }

        function loadStats() {
            fetch('dashboard_api.php?action=stats')
                .then(response => response.json())
                .then(data => {
                    document.getElementById('donation-count').textContent = data.donations || 0;
                    document.getElementById('volunteer-count').textContent = data.volunteers || 0;
                    document.getElementById('contact-count').textContent = data.contacts || 0;
                    document.getElementById('total-amount').textContent = '$' + (data.total_amount || 0);
                });
        }

        function loadData(table) {
            fetch(`dashboard_api.php?action=${table}`)
                .then(response => response.json())
                .then(data => {
                    let html = '';
                    if (data.length === 0) {
                        html = '<div class="no-data">No data available</div>';
                    } else {
                        html = '<table>';
                        
                        // Header
                        const keys = Object.keys(data[0]);
                        html += '<tr>';
                        keys.forEach(key => {
                            html += `<th>${key.toUpperCase()}</th>`;
                        });
                        html += '<th>Action</th></tr>';

                        // Rows
                        data.forEach(row => {
                            html += '<tr>';
                            keys.forEach(key => {
                                let value = row[key];
                                if (key === 'message' && value && value.length > 50) {
                                    value = value.substring(0, 50) + '...';
                                }
                                html += `<td>${value || '-'}</td>`;
                            });
                            html += `<td><button class="delete-btn" onclick="deleteRecord('${table}', ${row.id})">Delete</button></td></tr>`;
                        });
                        html += '</table>';
                    }
                    document.getElementById(`${table}-table`).innerHTML = html;
                });
        }

        function deleteRecord(table, id) {
            if (confirm('Are you sure you want to delete this record?')) {
                fetch('dashboard_api.php', {
                    method: 'POST',
                    headers: {'Content-Type': 'application/json'},
                    body: JSON.stringify({action: 'delete', table: table, id: id})
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        alert('Record deleted successfully');
                        loadData(table);
                    } else {
                        alert('Error: ' + data.message);
                    }
                });
            }
        }

        function runQuery() {
            const query = document.getElementById('sqlQuery').value;
            if (!query.trim()) {
                alert('Please enter a SQL query');
                return;
            }

            fetch('dashboard_api.php', {
                method: 'POST',
                headers: {'Content-Type': 'application/json'},
                body: JSON.stringify({action: 'query', sql: query})
            })
            .then(response => response.json())
            .then(data => {
                let resultHtml = '';
                if (data.error) {
                    resultHtml = `<div class="error"><strong>Error:</strong> ${data.error}</div>`;
                } else if (data.results && data.results.length > 0) {
                    resultHtml = '<table>';
                    const keys = Object.keys(data.results[0]);
                    resultHtml += '<tr>';
                    keys.forEach(key => {
                        resultHtml += `<th>${key}</th>`;
                    });
                    resultHtml += '</tr>';
                    data.results.forEach(row => {
                        resultHtml += '<tr>';
                        keys.forEach(key => {
                            resultHtml += `<td>${row[key] || '-'}</td>`;
                        });
                        resultHtml += '</tr>';
                    });
                    resultHtml += '</table>';
                } else {
                    resultHtml = '<div class="success">Query executed successfully (no rows returned)</div>';
                }
                document.getElementById('query-result').innerHTML = resultHtml;
            });
        }

        // Load stats on page load
        window.onload = function() {
            loadStats();
        };
    </script>
</body>
</html>
