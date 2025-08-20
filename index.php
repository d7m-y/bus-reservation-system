<?php
session_start();

// Include authentication and role management
require_once 'auth/roles.php';

// Check if user is logged in
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: login.php');
    exit();
}

$admin_username = $_SESSION['admin_username'] ?? 'Admin';
$admin_role = $_SESSION['admin_role'] ?? null;

// Verify user can access admin panel
if (!AdminRoles::canAccessAdmin($admin_username)) {
    session_destroy();
    header('Location: login.php?error=access_denied');
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bus Seat Reservation System - Admin</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 20px;
        }
        
        .container {
            max-width: 600px;
            margin: 0 auto;
            background: white;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
            overflow: hidden;
        }
        
        .header {
            background: linear-gradient(135deg, #2c3e50 0%, #34495e 100%);
            color: white;
            padding: 30px 80px 30px 30px;
            text-align: center;
            position: relative;
        }
        
        .header-actions {
            position: absolute;
            top: 20px;
            right: 20px;
            display: flex;
            gap: 10px;
        }
        
        .logout-btn {
            background: rgba(255, 255, 255, 0.2);
            color: white;
            border: 1px solid rgba(255, 255, 255, 0.3);
            padding: 8px 16px;
            border-radius: 5px;
            text-decoration: none;
            font-size: 14px;
            transition: all 0.3s ease;
            display: inline-block;
        }
        
        .logout-btn:hover,
        .logout-btn:focus {
            background: rgba(255, 255, 255, 0.3);
            color: white;
            text-decoration: none;
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.2);
        }
        
        .welcome-text {
            font-size: 14px;
            opacity: 0.8;
            margin-bottom: 10px;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .role-badge {
            background: rgba(255, 255, 255, 0.2);
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 0.9em;
            border: 1px solid rgba(255, 255, 255, 0.3);
        }
        
        .header h1 {
            font-size: 2.5em;
            margin-top: 20px;
            margin-bottom: 10px;
            font-weight: 300;
        }
        
        .header p {
            opacity: 0.9;
            font-size: 1.1em;
        }
        
        .content {
            padding: 40px;
        }
        
        .form-group {
            margin-bottom: 25px;
        }
        
        .form-group label {
            display: block;
            margin-bottom: 8px;
            color: #2c3e50;
            font-weight: 500;
            font-size: 1.1em;
        }
        
        .form-group input,
        .form-group select {
            width: 100%;
            padding: 15px;
            border: 2px solid #dee2e6;
            border-radius: 8px;
            font-size: 1.1em;
            transition: border-color 0.3s ease;
            background: white;
        }
        
        .form-group input:focus,
        .form-group select:focus {
            outline: none;
            border-color: #667eea;
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
        }
        
        .form-group select {
            cursor: pointer;
        }
        
        .btn {
            width: 100%;
            padding: 15px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 1.2em;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        
        .btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(102, 126, 234, 0.3);
        }
        
        .btn:disabled {
            background: #6c757d;
            cursor: not-allowed;
            opacity: 0.6;
            transform: none;
        }
        
        .message {
            padding: 15px;
            margin: 20px 0;
            border-radius: 8px;
            font-weight: 500;
            display: none;
        }
        
        .message.success {
            background: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }
        
        .message.error {
            background: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }
        
        .bus-url {
            background: #f8f9fa;
            padding: 15px;
            border-radius: 8px;
            border-left: 4px solid #667eea;
            margin-top: 15px;
        }
        
        .bus-url strong {
            color: #2c3e50;
        }
        
        .bus-url a {
            color: #667eea;
            text-decoration: none;
            font-weight: 500;
            word-break: break-all;
        }
        
        .bus-url a:hover {
            text-decoration: underline;
        }
        
        .info-section {
            background: #f8f9fa;
            padding: 20px;
            border-radius: 8px;
            margin-bottom: 30px;
        }
        
        .info-section h3 {
            color: #2c3e50;
            margin-bottom: 15px;
        }
        
        .info-section ul {
            list-style: none;
            padding-left: 0;
        }
        
        .info-section li {
            padding: 5px 0;
            color: #6c757d;
        }
        
        .info-section li::before {
            content: "✓";
            color: #28a745;
            font-weight: bold;
            margin-right: 10px;
        }
        
        .admin-section {
            background: #f8f9fa;
            padding: 20px;
            border-radius: 8px;
            margin-bottom: 30px;
            border-left: 4px solid #6c757d;
        }
        
        .admin-section h3 {
            color: #2c3e50;
            margin-bottom: 15px;
        }
        
        .btn-danger {
            background: linear-gradient(135deg, #dc3545 0%, #c82333 100%);
        }
        
        .btn-danger:hover {
            background: linear-gradient(135deg, #c82333 0%, #bd2130 100%);
            box-shadow: 0 8px 25px rgba(220, 53, 69, 0.3);
        }
        
        .btn-info {
            background: linear-gradient(135deg, #17a2b8 0%, #138496 100%);
        }
        
        .btn-info:hover {
            background: linear-gradient(135deg, #138496 0%, #117a8b 100%);
            box-shadow: 0 8px 25px rgba(23, 162, 184, 0.3);
        }
        
        .reservations-container {
            margin-top: 20px;
            display: none;
        }
        
        .reservation-item {
            background: white;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 10px;
            border-left: 4px solid #17a2b8;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }
        
        .reservation-item h4 {
            color: #2c3e50;
            margin-bottom: 10px;
        }
        
        .reservation-details {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 10px;
            color: #6c757d;
        }
        
        .print-button {
            margin-top: 15px;
            background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
        }
        
        .print-button:hover {
            background: linear-gradient(135deg, #20c997 0%, #1e7e34 100%);
            box-shadow: 0 8px 25px rgba(40, 167, 69, 0.3);
        }
        
        .print-actions {
            margin-top: 15px;
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
        }

        .save-button {
            background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
        }

        .save-button:hover {
            background: linear-gradient(135deg, #20c997 0%, #1e7e34 100%);
            box-shadow: 0 8px 25px rgba(40, 167, 69, 0.3);
        }

        .reservation-table {
            margin-top: 20px;
            overflow-x: auto;
        }

        .reservation-table table {
            width: 100%;
            border-collapse: collapse;
            background-color: white;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
            border-radius: 8px;
            overflow: hidden;
        }

        .reservation-table th,
        .reservation-table td {
            padding: 12px 15px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }

        .reservation-table th {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            font-weight: bold;
            text-transform: uppercase;
            font-size: 14px;
            letter-spacing: 0.5px;
        }

        .reservation-table tr:nth-child(even) {
            background-color: #f8f9fa;
        }

        .reservation-table tr:hover {
            background-color: #e3f2fd;
        }

        .reservation-table td {
            font-size: 14px;
            color: #333;
        }

        @media (max-width: 768px) {
            .print-actions {
                flex-direction: column;
            }
            
            .reservation-table {
                font-size: 12px;
            }
            
            .reservation-table th,
            .reservation-table td {
                padding: 8px 10px;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <div class="header-actions">
                <a href="logout.php" class="logout-btn">🚪 Logout</a>
            </div>

            <h1>🚌 Bus Reservation System</h1>
            <p>Admin Panel - Create New Bus Routes</p>
        </div>
        
        <div class="content">

            
            <!-- Delete Bus Section -->
            <?php if (AdminRoles::canManageBuses($admin_role)): ?>
            <div class="admin-section">
                <h3>🗑️ Delete Bus Route</h3>
                <form id="delete-bus-form">
                    <div class="form-group">
                        <label for="delete_bus_select">Select Bus to Delete</label>
                        <select id="delete_bus_select" name="delete_bus_select" required>
                            <option value="">Loading buses...</option>
                        </select>
                    </div>
                    <button type="submit" class="btn btn-danger" id="delete-btn">
                        Delete Bus Route
                    </button>
                </form>
            </div>
            <?php endif; ?>
            
            <!-- Print Reservations Section -->
            <?php if (AdminRoles::hasPermission($admin_role, AdminRoles::VIEWER)): ?>
            <div class="admin-section">
                <h3>🖨️ Print Seat Reservations</h3>
                <form id="print-reservations-form">
                    <div class="form-group">
                        <label for="print_bus_select">Select Bus for Reservations</label>
                        <select id="print_bus_select" name="print_bus_select" required>
                            <option value="">Loading buses...</option>
                        </select>
                    </div>
                    <button type="submit" class="btn btn-info" id="print-btn">
                        View Reservations
                    </button>
                </form>
                <div id="reservations-display" class="reservations-container"></div>
            </div>
            <?php endif; ?>
            
            <?php if (AdminRoles::canManageBuses($admin_role)): ?>
            <form id="create-bus-form">
                <div class="form-group">
                    <label for="bus_name">Bus Name</label>
                    <input type="text" id="bus_name" name="bus_name" placeholder="e.g., City Express, Metro Liner" required>
                </div>
                
                <button type="submit" class="btn" id="create-btn">
                    Create New Bus Route
                </button>
            </form>
            <?php endif; ?>
            
            <div id="message" class="message"></div>
        </div>
    </div>
    
    <script>
        // Auto-refresh functionality
         let autoRefreshInterval;
         
         // Function to load reservations for auto-refresh
         async function loadReservations(busId) {
             try {
                 const response = await fetch(`api/index.php/bus/${busId}/reservations`);
                 const result = await response.json();
                 
                 if (result.success) {
                     // Only update if reservations display is currently visible
                     const reservationsDisplay = document.getElementById('reservations-display');
                     if (reservationsDisplay.style.display !== 'none') {
                         displayReservations(result.reservations, busId);
                     }
                 }
             } catch (error) {
                 // Silently fail for auto-refresh to avoid disrupting user experience
                 console.log('Auto-refresh failed:', error.message);
             }
         }
        
        function startAutoRefresh() {
             autoRefreshInterval = setInterval(() => {
                 // Refresh bus list
                 loadAvailableBuses();
                 
                 // Refresh reservations if a bus is selected
                  const selectedBusId = document.getElementById('print_bus_select').value;
                  if (selectedBusId) {
                      loadReservations(selectedBusId);
                  }
             }, 10000); // Refresh every 10 seconds
         }
        
        function stopAutoRefresh() {
            if (autoRefreshInterval) {
                clearInterval(autoRefreshInterval);
                autoRefreshInterval = null;
            }
        }
        
        // Load available buses on page load and start auto-refresh
        document.addEventListener('DOMContentLoaded', function() {
            loadAvailableBuses();
            startAutoRefresh();
        });
        
        // Stop auto-refresh when page is hidden (browser tab switched)
        document.addEventListener('visibilitychange', () => {
            if (document.hidden) {
                stopAutoRefresh();
            } else {
                startAutoRefresh();
            }
        });
        
        async function loadAvailableBuses() {
            try {
                const response = await fetch('api/index.php/buses');
                const result = await response.json();
                
                if (result.success) {
                    populateBusSelects(result.buses);
                } else {
                    console.error('Failed to load buses:', result.error);
                    populateBusSelects([]);
                }
            } catch (error) {
                console.error('Error loading buses:', error);
                populateBusSelects([]);
            }
        }
        
        function populateBusSelects(buses) {
            const deleteSelect = document.getElementById('delete_bus_select');
            const printSelect = document.getElementById('print_bus_select');
            
            // Clear existing options
            deleteSelect.innerHTML = '';
            printSelect.innerHTML = '';
            
            if (buses.length === 0) {
                deleteSelect.innerHTML = '<option value="">No buses available</option>';
                printSelect.innerHTML = '<option value="">No buses available</option>';
                return;
            }
            
            // Add default option
            deleteSelect.innerHTML = '<option value="">Select a bus to delete</option>';
            printSelect.innerHTML = '<option value="">Select a bus to view reservations</option>';
            
            // Add bus options
            buses.forEach(bus => {
                const deleteOption = document.createElement('option');
                deleteOption.value = bus.id;
                deleteOption.textContent = `${bus.name} (ID: ${bus.id})`;
                deleteSelect.appendChild(deleteOption);
                
                const printOption = document.createElement('option');
                printOption.value = bus.id;
                printOption.textContent = `${bus.name} (ID: ${bus.id})`;
                printSelect.appendChild(printOption);
            });
        }
        
        // Delete Bus Form Handler
        document.getElementById('delete-bus-form').addEventListener('submit', async (e) => {
            e.preventDefault();
            
            const busId = document.getElementById('delete_bus_select').value;
            const deleteBtn = document.getElementById('delete-btn');
            const messageDiv = document.getElementById('message');
            
            if (!busId) {
                showMessage('Please select a bus to delete', 'error');
                return;
            }
            
            const selectedOption = document.getElementById('delete_bus_select').selectedOptions[0];
            const busName = selectedOption.textContent;
            
            if (!confirm(`Are you sure you want to delete ${busName}? This action cannot be undone.`)) {
                 return;
             }
             
             deleteBtn.disabled = true;
             deleteBtn.textContent = 'Deleting...';
             
             try {
                 const response = await fetch(`api/index.php/bus/${busId}`, {
                     method: 'DELETE'
                 });
                 
                 const result = await response.json();
                 
                 if (result.success) {
                     showMessage(`${busName} deleted successfully!`, 'success');
                     document.getElementById('delete-bus-form').reset();
                     loadAvailableBuses(); // Refresh the bus lists
                 } else {
                     showMessage('Error: ' + result.error, 'error');
                 }
             } catch (error) {
                 showMessage('Failed to delete bus: ' + error.message, 'error');
             } finally {
                 deleteBtn.disabled = false;
                 deleteBtn.textContent = 'Delete Bus Route';
             }
        });
        
        // Print Reservations Form Handler
        document.getElementById('print-reservations-form').addEventListener('submit', async (e) => {
            e.preventDefault();
            
            const busId = document.getElementById('print_bus_select').value;
            const printBtn = document.getElementById('print-btn');
            const reservationsDisplay = document.getElementById('reservations-display');
            
            if (!busId) {
                showMessage('Please select a bus to view reservations', 'error');
                return;
            }
            
            const selectedOption = document.getElementById('print_bus_select').selectedOptions[0];
            const busName = selectedOption.textContent;
            
            printBtn.disabled = true;
            printBtn.textContent = 'Loading...';
            
            try {
                const response = await fetch(`api/index.php/bus/${busId}/reservations`);
                const result = await response.json();
                
                if (result.success) {
                    displayReservations(result.reservations, busId);
                } else {
                    showMessage('Error: ' + result.error, 'error');
                    reservationsDisplay.style.display = 'none';
                }
            } catch (error) {
                showMessage('Failed to load reservations: ' + error.message, 'error');
                reservationsDisplay.style.display = 'none';
            } finally {
                printBtn.disabled = false;
                printBtn.textContent = 'View Reservations';
            }
        });
        
        // Create Bus Form Handler
        document.getElementById('create-bus-form').addEventListener('submit', async (e) => {
            e.preventDefault();
            
            const busName = document.getElementById('bus_name').value.trim();
            const createBtn = document.getElementById('create-btn');
            const messageDiv = document.getElementById('message');
            
            if (!busName) {
                showMessage('Please enter a bus name', 'error');
                return;
            }
            
            // Disable button and show loading
            createBtn.disabled = true;
            createBtn.textContent = 'Creating...';
            
            try {
                const response = await fetch('api/index.php/bus', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify({ name: busName })
                });
                
                const result = await response.json();
                
                if (result.success) {
                    const baseUrl = window.location.origin + window.location.pathname.replace('/index.php', '').replace(/\/$/, '');
                    const busUrl = `${baseUrl}/reserve/bus/${result.bus_id}`;
                    
                    showMessage(
                        `Bus "${busName}" created successfully!` +
                        `<div class="bus-url">` +
                        `<strong>Share this URL with customers:</strong><br>` +
                        `<a href="${busUrl}" target="_blank">${busUrl}</a>` +
                        `</div>`,
                        'success'
                    );
                    
                    // Reset form
                    document.getElementById('create-bus-form').reset();
                } else {
                    showMessage('Error: ' + result.error, 'error');
                }
            } catch (error) {
                showMessage('Failed to create bus: ' + error.message, 'error');
            } finally {
                // Re-enable button
                createBtn.disabled = false;
                createBtn.textContent = 'Create New Bus Route';
            }
        });
        
        function showMessage(message, type = 'info') {
            const messageDiv = document.getElementById('message');
            messageDiv.innerHTML = message;
            messageDiv.className = `message ${type}`;
            messageDiv.style.display = 'block';
            
            // Auto-hide error messages after 5 seconds
            if (type === 'error') {
                setTimeout(() => {
                    messageDiv.style.display = 'none';
                }, 5000);
            }
        }
        
        function displayReservations(reservations, busId) {
            const reservationsDisplay = document.getElementById('reservations-display');
            
            if (!reservations || reservations.length === 0) {
                reservationsDisplay.innerHTML = `
                    <div class="reservation-item">
                        <h4>No Reservations Found</h4>
                        <p>Bus ${busId} has no seat reservations yet.</p>
                    </div>
                `;
                reservationsDisplay.style.display = 'block';
                return;
            }
            
            // Group reservations by passenger (full name + phone)
            const groupedReservations = {};
            reservations.forEach((reservation) => {
                const key = `${reservation.first_name} ${reservation.last_name}|${reservation.phone_number}`;
                if (!groupedReservations[key]) {
                    groupedReservations[key] = {
                        fullName: `${reservation.first_name} ${reservation.last_name}`,
                        phone: reservation.phone_number,
                        seats: []
                    };
                }
                groupedReservations[key].seats.push(reservation.seat_number);
            });
            
            const uniquePassengers = Object.values(groupedReservations);
            
            let html = `
                <div class="reservation-item">
                    <h4>🚌 Bus ${busId} - Seat Reservations (${uniquePassengers.length} passengers, ${reservations.length} seats)</h4>
                    <div class="print-actions">
                        <button class="btn print-button" onclick="printReservations()">🖨️ Print Report</button>
                        <button class="btn save-button" onclick="saveReservations()">💾 Save as CSV</button>
                    </div>
                </div>
                <div class="reservation-table">
                    <table>
                        <thead>
                            <tr>
                                <th>Full Name</th>
                                <th>Phone</th>
                                <th>Seats Reserved</th>
                            </tr>
                        </thead>
                        <tbody>
            `;
            
            uniquePassengers.forEach((passenger) => {
                // Sort seats numerically and join with commas
                const sortedSeats = passenger.seats.sort((a, b) => a - b).join(', ');
                html += `
                    <tr>
                        <td>${passenger.fullName}</td>
                        <td>${passenger.phone}</td>
                        <td>${sortedSeats}</td>
                    </tr>
                `;
            });
            
            html += `
                        </tbody>
                    </table>
                </div>
            `;
            
            reservationsDisplay.innerHTML = html;
            reservationsDisplay.style.display = 'block';
        }
        
        function printReservations() {
            const printContent = document.getElementById('reservations-display').innerHTML;
            const printWindow = window.open('', '_blank');
            printWindow.document.write(`
                <html>
                    <head>
                        <title>Bus Reservations Report</title>
                        <style>
                            body { font-family: Arial, sans-serif; margin: 20px; }
                            .reservation-item { margin-bottom: 20px; padding: 15px; }
                            .print-actions { display: none; }
                            table { width: 100%; border-collapse: collapse; margin-top: 20px; }
                            th, td { border: 1px solid #ddd; padding: 12px; text-align: left; }
                            th { background-color: #f2f2f2; font-weight: bold; }
                            tr:nth-child(even) { background-color: #f9f9f9; }
                            h4 { color: #333; margin-bottom: 10px; }
                        </style>
                    </head>
                    <body>
                        <h1>Bus Seat Reservations Report</h1>
                        <p>Generated on: ${new Date().toLocaleString()}</p>
                        ${printContent}
                    </body>
                </html>
            `);
            printWindow.document.close();
            printWindow.print();
        }
        
        function saveReservations() {
            const reservationsDisplay = document.getElementById('reservations-display');
            const table = reservationsDisplay.querySelector('table');
            
            if (!table) {
                alert('No reservations data to save.');
                return;
            }
            
            let csvContent = 'Full Name,Phone,Seats Reserved\n';
            
            const rows = table.querySelectorAll('tbody tr');
            rows.forEach(row => {
                const cells = row.querySelectorAll('td');
                const rowData = Array.from(cells).map(cell => `"${cell.textContent.trim()}"`).join(',');
                csvContent += rowData + '\n';
            });
            
            const blob = new Blob([csvContent], { type: 'text/csv;charset=utf-8;' });
            const link = document.createElement('a');
            const url = URL.createObjectURL(blob);
            link.setAttribute('href', url);
            link.setAttribute('download', `bus_reservations_${new Date().toISOString().split('T')[0]}.csv`);
            link.style.visibility = 'hidden';
            document.body.appendChild(link);
            link.click();
            document.body.removeChild(link);
        }
    </script>
</body>
</html>