<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>IT Support Ticketing System</title>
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
            max-width: 1200px;
            margin: 0 auto;
            background: white;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
            overflow: hidden;
        }

        .header {
            background: linear-gradient(135deg, #2c3e50, #3498db);
            color: white;
            padding: 30px;
            text-align: center;
        }

        .header h1 {
            font-size: 2.5em;
            margin-bottom: 10px;
        }

        .header p {
            font-size: 1.1em;
            opacity: 0.9;
        }

        .main-content {
            display: flex;
            min-height: 600px;
        }

        .sidebar {
            width: 300px;
            background: #f8f9fa;
            border-right: 1px solid #dee2e6;
            padding: 20px;
        }

        .content-area {
            flex: 1;
            padding: 20px;
        }

        .nav-btn {
            width: 100%;
            padding: 12px 15px;
            margin-bottom: 10px;
            border: none;
            background: #e9ecef;
            color: #495057;
            border-radius: 8px;
            cursor: pointer;
            font-size: 14px;
            transition: all 0.3s ease;
        }

        .nav-btn:hover {
            background: #3498db;
            color: white;
        }

        .nav-btn.active {
            background: #2c3e50;
            color: white;
        }

        .section {
            display: none;
        }

        .section.active {
            display: block;
            animation: fadeIn 0.3s ease;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(20px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: #2c3e50;
        }

        .form-group input,
        .form-group select,
        .form-group textarea {
            width: 100%;
            padding: 12px;
            border: 2px solid #e9ecef;
            border-radius: 8px;
            font-size: 14px;
            transition: border-color 0.3s ease;
        }

        .form-group input:focus,
        .form-group select:focus,
        .form-group textarea:focus {
            outline: none;
            border-color: #3498db;
        }

        .form-group textarea {
            height: 120px;
            resize: vertical;
        }

        .btn {
            background: linear-gradient(135deg, #3498db, #2c3e50);
            color: white;
            border: none;
            padding: 12px 25px;
            border-radius: 8px;
            cursor: pointer;
            font-size: 16px;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
        }

        .ticket-card {
            background: #f8f9fa;
            border: 1px solid #dee2e6;
            border-radius: 10px;
            padding: 20px;
            margin-bottom: 15px;
            transition: all 0.3s ease;
        }

        .ticket-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        }

        .ticket-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 15px;
        }

        .ticket-id {
            font-weight: bold;
            color: #2c3e50;
            font-size: 18px;
        }

        .status-badge {
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
            text-transform: uppercase;
        }

        .status-open {
            background: #ff6b6b;
            color: white;
        }

        .status-in-progress {
            background: #ffd93d;
            color: #2c3e50;
        }

        .status-resolved {
            background: #6bcf7f;
            color: white;
        }

        .status-closed {
            background: #6c757d;
            color: white;
        }

        .tier-badge {
            display: inline-block;
            padding: 4px 8px;
            border-radius: 15px;
            font-size: 11px;
            font-weight: 600;
            margin-left: 10px;
        }

        .tier-0 {
            background: #e74c3c;
            color: white;
        }

        .tier-1 {
            background: #f39c12;
            color: white;
        }

        .tier-2 {
            background: #3498db;
            color: white;
        }

        .tier-3 {
            background: #9b59b6;
            color: white;
        }

        .tier-4 {
            background: #2c3e50;
            color: white;
        }

        .ticket-actions {
            display: flex;
            gap: 10px;
            margin-top: 15px;
        }

        .action-btn {
            padding: 8px 15px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 12px;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .escalate-btn {
            background: #ff6b6b;
            color: white;
        }

        .assign-btn {
            background: #3498db;
            color: white;
        }

        .resolve-btn {
            background: #6bcf7f;
            color: white;
        }

        .action-btn:hover {
            transform: translateY(-1px);
            box-shadow: 0 3px 10px rgba(0, 0, 0, 0.2);
        }

        .tier-info {
            background: #e8f4fd;
            border: 1px solid #bee5eb;
            border-radius: 10px;
            padding: 15px;
            margin-bottom: 20px;
        }

        .tier-info h3 {
            color: #2c3e50;
            margin-bottom: 10px;
        }

        .tier-list {
            list-style: none;
        }

        .tier-list li {
            padding: 8px 0;
            border-bottom: 1px solid #dee2e6;
        }

        .tier-list li:last-child {
            border-bottom: none;
        }

        .success-message {
            background: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
            border-radius: 8px;
            padding: 15px;
            margin-bottom: 20px;
        }

        .empty-state {
            text-align: center;
            padding: 40px;
            color: #6c757d;
        }

        .empty-state i {
            font-size: 48px;
            margin-bottom: 15px;
        }
    </style>
</head>

<body>
    <div class="container">
        <div class="header">
            <h1>IT Support Ticketing System</h1>
            <p>Streamlined support with proper tier escalation</p>
        </div>

        <div class="main-content">
            <div class="sidebar">
                <button class="nav-btn active" onclick="showSection('submit-ticket')">Submit Ticket</button>
                <button class="nav-btn" onclick="showSection('view-tickets')">View All Tickets</button>
                <button class="nav-btn" onclick="showSection('tier-management')">Tier Management</button>
                <button class="nav-btn" onclick="showSection('dashboard')">Dashboard</button>
            </div>

            <div class="content-area">
                <!-- Submit Ticket Section -->
                <div class="section active" id="submit-ticket">
                    <h2>Submit Support Ticket</h2>
                    <div id="success-message" style="display: none;" class="success-message"></div>

                    <form id="ticket-form">
                        <div class="form-group">
                            <label>Your Name *</label>
                            <input type="text" id="user-name" required>
                        </div>

                        <div class="form-group">
                            <label>Email *</label>
                            <input type="email" id="user-email" required>
                        </div>

                        <div class="form-group">
                            <label>Department</label>
                            <select id="department">
                                <option value="IT">IT Department</option>
                                <option value="HR">Human Resources</option>
                                <option value="Finance">Finance</option>
                                <option value="Sales">Sales</option>
                                <option value="Marketing">Marketing</option>
                                <option value="Operations">Operations</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label>Priority Level *</label>
                            <select id="priority" required>
                                <option value="">Select Priority</option>
                                <option value="Low">Low - General inquiry</option>
                                <option value="Medium">Medium - Standard issue</option>
                                <option value="High">High - Urgent issue</option>
                                <option value="Critical">Critical - System down</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label>Issue Category *</label>
                            <select id="category" required>
                                <option value="">Select Category</option>
                                <option value="Hardware">Hardware Issues</option>
                                <option value="Software">Software Problems</option>
                                <option value="Network">Network Connectivity</option>
                                <option value="Email">Email Issues</option>
                                <option value="Security">Security Concerns</option>
                                <option value="Access">Access Requests</option>
                                <option value="Other">Other</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label>Subject *</label>
                            <input type="text" id="subject" required>
                        </div>

                        <div class="form-group">
                            <label>Description *</label>
                            <textarea id="description" placeholder="Please describe your issue in detail..." required></textarea>
                        </div>

                        <button type="submit" class="btn">Submit Ticket</button>
                    </form>
                </div>

                <!-- View Tickets Section -->
                <div class="section" id="view-tickets">
                    <h2>All Support Tickets</h2>
                    <div id="tickets-container">
                        <div class="empty-state">
                            <div style="font-size: 48px;">📝</div>
                            <h3>No tickets yet</h3>
                            <p>Submit your first support ticket to get started</p>
                        </div>
                    </div>
                </div>

                <!-- Tier Management Section -->
                <div class="section" id="tier-management">
                    <h2>Support Tier Structure</h2>

                    <div class="tier-info">
                        <h3>Current Tier System</h3>
                        <ul class="tier-list">
                            <li><strong>Tier 0 (Auto-Assignment)</strong> - System automatically assigns based on priority and category</li>
                            <li><strong>Tier 1 Associate</strong> - Handles basic inquiries and standard issues</li>
                            <li><strong>Tier 2 Specialist</strong> - Manages complex technical problems</li>
                            <li><strong>Tier 3 Lead</strong> - Resolves advanced issues and oversees escalations</li>
                            <li><strong>Tier 4 Manager</strong> - Handles critical incidents and major system outages</li>
                        </ul>
                    </div>

                    <div class="form-group">
                        <label>Escalate Ticket</label>
                        <select id="escalate-ticket">
                            <option value="">Select ticket to escalate</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label>Escalate To</label>
                        <select id="escalate-to">
                            <option value="tier-1">Tier 1 Associate</option>
                            <option value="tier-2">Tier 2 Specialist</option>
                            <option value="tier-3">Tier 3 Lead</option>
                            <option value="tier-4">Tier 4 Manager</option>
                        </select>
                    </div>

                    <button class="btn" onclick="escalateTicket()">Escalate Ticket</button>
                </div>

                <!-- Dashboard Section -->
                <div class="section" id="dashboard">
                    <h2>Support Dashboard</h2>

                    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 20px; margin-bottom: 30px;">
                        <div class="ticket-card">
                            <h3>Total Tickets</h3>
                            <div style="font-size: 2em; font-weight: bold; color: #3498db;" id="total-tickets">0</div>
                        </div>
                        <div class="ticket-card">
                            <h3>Open Tickets</h3>
                            <div style="font-size: 2em; font-weight: bold; color: #ff6b6b;" id="open-tickets">0</div>
                        </div>
                        <div class="ticket-card">
                            <h3>In Progress</h3>
                            <div style="font-size: 2em; font-weight: bold; color: #ffd93d;" id="progress-tickets">0</div>
                        </div>
                        <div class="ticket-card">
                            <h3>Resolved</h3>
                            <div style="font-size: 2em; font-weight: bold; color: #6bcf7f;" id="resolved-tickets">0</div>
                        </div>
                    </div>

                    <div class="tier-info">
                        <h3>Tickets by Tier</h3>
                        <div id="tier-stats">
                            <div>Tier 0 (Auto): <span id="tier-0-count">0</span></div>
                            <div>Tier 1 Associate: <span id="tier-1-count">0</span></div>
                            <div>Tier 2 Specialist: <span id="tier-2-count">0</span></div>
                            <div>Tier 3 Lead: <span id="tier-3-count">0</span></div>
                            <div>Tier 4 Manager: <span id="tier-4-count">0</span></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        let tickets = [];
        let ticketCounter = 1000;

        function showSection(sectionId) {
            // Hide all sections
            document.querySelectorAll('.section').forEach(section => {
                section.classList.remove('active');
            });

            // Remove active class from all nav buttons
            document.querySelectorAll('.nav-btn').forEach(btn => {
                btn.classList.remove('active');
            });

            // Show selected section
            document.getElementById(sectionId).classList.add('active');

            // Add active class to clicked button
            event.target.classList.add('active');

            // Update dashboard if dashboard section is selected
            if (sectionId === 'dashboard') {
                updateDashboard();
            }

            // Update escalation dropdown if tier management is selected
            if (sectionId === 'tier-management') {
                updateEscalationDropdown();
            }
        }

        function generateTicketId() {
            return 'TKT-' + (ticketCounter++);
        }

        function determineInitialTier(priority, category) {
            // Auto-assignment logic (Tier 0)
            if (priority === 'Critical') return 'tier-4';
            if (priority === 'High') return 'tier-3';
            if (category === 'Security') return 'tier-3';
            if (priority === 'Medium') return 'tier-2';
            return 'tier-1';
        }

        function getTierName(tier) {
            const tierNames = {
                'tier-0': 'Tier 0 (Auto)',
                'tier-1': 'Tier 1 Associate',
                'tier-2': 'Tier 2 Specialist',
                'tier-3': 'Tier 3 Lead',
                'tier-4': 'Tier 4 Manager'
            };
            return tierNames[tier] || tier;
        }

        document.getElementById('ticket-form').addEventListener('submit', function(e) {
            e.preventDefault();

            const ticket = {
                id: generateTicketId(),
                userName: document.getElementById('user-name').value,
                email: document.getElementById('user-email').value,
                department: document.getElementById('department').value,
                priority: document.getElementById('priority').value,
                category: document.getElementById('category').value,
                subject: document.getElementById('subject').value,
                description: document.getElementById('description').value,
                status: 'Open',
                tier: determineInitialTier(document.getElementById('priority').value, document.getElementById('category').value),
                createdAt: new Date(),
                updatedAt: new Date()
            };

            tickets.push(ticket);

            // Show success message
            const successDiv = document.getElementById('success-message');
            successDiv.innerHTML = `
                <strong>Ticket Created Successfully!</strong><br>
                Your ticket ID is: <strong>${ticket.id}</strong><br>
                Assigned to: <strong>${getTierName(ticket.tier)}</strong><br>
                You will receive email updates at: <strong>${ticket.email}</strong>
            `;
            successDiv.style.display = 'block';

            // Clear form
            document.getElementById('ticket-form').reset();

            // Auto-hide success message after 5 seconds
            setTimeout(() => {
                successDiv.style.display = 'none';
            }, 5000);

            // Refresh tickets view if it's currently visible
            renderTickets();
        });

        function renderTickets() {
            const container = document.getElementById('tickets-container');

            if (tickets.length === 0) {
                container.innerHTML = `
                    <div class="empty-state">
                        <div style="font-size: 48px;">📝</div>
                        <h3>No tickets yet</h3>
                        <p>Submit your first support ticket to get started</p>
                    </div>
                `;
                return;
            }

            container.innerHTML = tickets.map(ticket => `
                <div class="ticket-card">
                    <div class="ticket-header">
                        <div class="ticket-id">${ticket.id}</div>
                        <div>
                            <span class="status-badge status-${ticket.status.toLowerCase().replace(' ', '-')}">${ticket.status}</span>
                            <span class="tier-badge ${ticket.tier}">${getTierName(ticket.tier)}</span>
                        </div>
                    </div>
                    
                    <div style="margin-bottom: 10px;">
                        <strong>Subject:</strong> ${ticket.subject}
                    </div>
                    
                    <div style="margin-bottom: 10px;">
                        <strong>Priority:</strong> ${ticket.priority} | 
                        <strong>Category:</strong> ${ticket.category}
                    </div>
                    
                    <div style="margin-bottom: 10px;">
                        <strong>User:</strong> ${ticket.userName} (${ticket.email}) | 
                        <strong>Department:</strong> ${ticket.department}
                    </div>
                    
                    <div style="margin-bottom: 15px; color: #666;">
                        <strong>Description:</strong> ${ticket.description}
                    </div>
                    
                    <div style="font-size: 12px; color: #888; margin-bottom: 15px;">
                        Created: ${ticket.createdAt.toLocaleString()}
                    </div>

                    <div class="ticket-actions">
                        <button class="action-btn escalate-btn" onclick="quickEscalate('${ticket.id}')">Escalate</button>
                        <button class="action-btn assign-btn" onclick="updateStatus('${ticket.id}', 'In Progress')">Assign</button>
                        <button class="action-btn resolve-btn" onclick="updateStatus('${ticket.id}', 'Resolved')">Resolve</button>
                    </div>
                </div>
            `).join('');
        }

        function updateStatus(ticketId, newStatus) {
            const ticket = tickets.find(t => t.id === ticketId);
            if (ticket) {
                ticket.status = newStatus;
                ticket.updatedAt = new Date();
                renderTickets();
                updateDashboard();
            }
        }

        function quickEscalate(ticketId) {
            const ticket = tickets.find(t => t.id === ticketId);
            if (ticket) {
                const currentTierNum = parseInt(ticket.tier.split('-')[1]);
                const newTierNum = Math.min(currentTierNum + 1, 4);
                ticket.tier = `tier-${newTierNum}`;
                ticket.updatedAt = new Date();
                renderTickets();
                updateDashboard();
                alert(`Ticket ${ticketId} escalated to ${getTierName(ticket.tier)}`);
            }
        }

        function updateEscalationDropdown() {
            const select = document.getElementById('escalate-ticket');
            select.innerHTML = '<option value="">Select ticket to escalate</option>' +
                tickets.map(ticket =>
                    `<option value="${ticket.id}">${ticket.id} - ${ticket.subject}</option>`
                ).join('');
        }

        function escalateTicket() {
            const ticketId = document.getElementById('escalate-ticket').value;
            const newTier = document.getElementById('escalate-to').value;

            if (!ticketId || !newTier) {
                alert('Please select both a ticket and a tier to escalate to.');
                return;
            }

            const ticket = tickets.find(t => t.id === ticketId);
            if (ticket) {
                ticket.tier = newTier;
                ticket.updatedAt = new Date();
                renderTickets();
                updateDashboard();
                alert(`Ticket ${ticketId} escalated to ${getTierName(newTier)}`);
            }
        }

        function updateDashboard() {
            document.getElementById('total-tickets').textContent = tickets.length;
            document.getElementById('open-tickets').textContent = tickets.filter(t => t.status === 'Open').length;
            document.getElementById('progress-tickets').textContent = tickets.filter(t => t.status === 'In Progress').length;
            document.getElementById('resolved-tickets').textContent = tickets.filter(t => t.status === 'Resolved').length;

            // Update tier counts
            for (let i = 0; i <= 4; i++) {
                const tierCount = tickets.filter(t => t.tier === `tier-${i}`).length;
                document.getElementById(`tier-${i}-count`).textContent = tierCount;
            }
        }

        // Initialize dashboard on page load
        updateDashboard();
    </script>
</body>

</html>