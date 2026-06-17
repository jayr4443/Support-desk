<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>IT Ticketing Process Flow</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f5f7fa;
            padding: 20px;
            min-height: 100vh;
        }

        .container {
            max-width: 1400px;
            margin: 0 auto;
            background: white;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            overflow: hidden;
        }

        .header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 25px 30px;
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .header-icon {
            width: 40px;
            height: 40px;
            background: rgba(255, 255, 255, 0.2);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
        }

        .header h1 {
            font-size: 28px;
            margin: 0;
        }

        .header p {
            font-size: 14px;
            opacity: 0.9;
            margin: 5px 0 0 0;
        }

        .process-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 13px;
        }

        .process-table th {
            background: #f8f9fa;
            padding: 15px 12px;
            text-align: left;
            font-weight: 600;
            color: #2c3e50;
            border-bottom: 2px solid #dee2e6;
            position: sticky;
            top: 0;
            z-index: 10;
        }

        .step-number {
            width: 60px;
            text-align: center;
        }

        .user-col {
            width: 200px;
            background: #e3f2fd;
        }

        .tier0-col {
            width: 180px;
            background: #ffebee;
        }

        .tier1-col {
            width: 180px;
            background: #fff3e0;
        }

        .tier2-col {
            width: 180px;
            background: #e8f5e8;
        }

        .tier3-col {
            width: 180px;
            background: #f3e5f5;
        }

        .tier4-col {
            width: 180px;
            background: #e8eaf6;
        }

        .conditions-col {
            width: 220px;
            background: #fff9c4;
        }

        .decisions-col {
            width: 160px;
            background: #fce4ec;
        }

        .process-table td {
            padding: 20px 12px;
            border-bottom: 1px solid #dee2e6;
            vertical-align: top;
            position: relative;
        }

        .step-circle {
            width: 35px;
            height: 35px;
            background: linear-gradient(135deg, #667eea, #764ba2);
            color: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
            margin: 0 auto;
        }

        .step-title {
            font-weight: 600;
            color: #2c3e50;
            margin-bottom: 8px;
            font-size: 14px;
        }

        .step-description {
            color: #666;
            font-size: 12px;
            line-height: 1.4;
            margin-bottom: 10px;
        }

        .required-docs {
            background: #e8f5e8;
            border-left: 4px solid #4caf50;
            padding: 8px;
            border-radius: 4px;
            margin-top: 10px;
        }

        .required-docs h4 {
            color: #2e7d32;
            font-size: 11px;
            margin-bottom: 5px;
            text-transform: uppercase;
            font-weight: 600;
        }

        .required-docs ul {
            list-style: none;
            padding: 0;
        }

        .required-docs li {
            color: #2e7d32;
            font-size: 10px;
            margin-bottom: 2px;
        }

        .required-docs li::before {
            content: "• ";
            color: #4caf50;
        }

        .status-box {
            background: #fff3cd;
            border: 1px solid #ffc107;
            border-radius: 4px;
            padding: 6px 8px;
            text-align: center;
            font-size: 11px;
            font-weight: 600;
            color: #856404;
            text-transform: uppercase;
            margin-top: 8px;
        }

        .status-submitted {
            background: #d1ecf1;
            border-color: #17a2b8;
            color: #0c5460;
        }

        .status-review {
            background: #fff3cd;
            border-color: #ffc107;
            color: #856404;
        }

        .status-assigned {
            background: #d4edda;
            border-color: #28a745;
            color: #155724;
        }

        .status-escalated {
            background: #f8d7da;
            border-color: #dc3545;
            color: #721c24;
        }

        .status-resolved {
            background: #d1ecf1;
            border-color: #17a2b8;
            color: #0c5460;
        }

        .conditions-box {
            background: #fff9c4;
            border-left: 4px solid #ff9800;
            padding: 10px;
            border-radius: 4px;
        }

        .conditions-box h4 {
            color: #e65100;
            font-size: 12px;
            margin-bottom: 8px;
            font-weight: 600;
        }

        .conditions-box ul {
            list-style: none;
            padding: 0;
        }

        .conditions-box li {
            color: #bf360c;
            font-size: 11px;
            margin-bottom: 3px;
            line-height: 1.3;
        }

        .conditions-box li::before {
            content: "• ";
            color: #ff9800;
        }

        .decision-box {
            background: #fce4ec;
            border: 2px solid #e91e63;
            border-radius: 8px;
            padding: 10px;
            text-align: center;
            position: relative;
        }

        .decision-title {
            color: #c2185b;
            font-size: 11px;
            font-weight: 600;
            text-transform: uppercase;
            margin-bottom: 5px;
        }

        .decision-options {
            font-size: 10px;
            color: #880e4f;
        }

        .approve-btn {
            background: #4caf50;
            color: white;
            padding: 4px 8px;
            border: none;
            border-radius: 3px;
            font-size: 9px;
            margin: 2px;
            cursor: pointer;
        }

        .reject-btn {
            background: #f44336;
            color: white;
            padding: 4px 8px;
            border: none;
            border-radius: 3px;
            font-size: 9px;
            margin: 2px;
            cursor: pointer;
        }

        .escalate-btn {
            background: #ff9800;
            color: white;
            padding: 4px 8px;
            border: none;
            border-radius: 3px;
            font-size: 9px;
            margin: 2px;
            cursor: pointer;
        }

        .arrow-down {
            position: absolute;
            bottom: -10px;
            left: 50%;
            transform: translateX(-50%);
            width: 0;
            height: 0;
            border-left: 8px solid transparent;
            border-right: 8px solid transparent;
            border-top: 10px solid #dee2e6;
        }

        .tier-badge {
            display: inline-block;
            padding: 3px 8px;
            border-radius: 12px;
            font-size: 10px;
            font-weight: 600;
            text-transform: uppercase;
            margin-bottom: 5px;
        }

        .tier-0 {
            background: #ffcdd2;
            color: #d32f2f;
        }

        .tier-1 {
            background: #ffe0b2;
            color: #f57c00;
        }

        .tier-2 {
            background: #c8e6c9;
            color: #388e3c;
        }

        .tier-3 {
            background: #e1bee7;
            color: #7b1fa2;
        }

        .tier-4 {
            background: #c5cae9;
            color: #303f9f;
        }

        .empty-cell {
            background: #f8f9fa;
            border: 1px dashed #dee2e6;
        }

        .flow-arrow {
            text-align: center;
            font-size: 18px;
            color: #667eea;
            padding: 10px 0;
        }
    </style>
</head>

<body>
    <div class="container">
        <div class="header">
            <div class="header-icon">🎫</div>
            <div>
                <h1>IT Support Ticketing Process Flow - Tier System</h1>
                <p>Complete workflow with automatic assignment, escalation, and resolution tracking</p>
            </div>
        </div>

        <table class="process-table">
            <thead>
                <tr>
                    <th class="step-number">Step</th>
                    <th class="user-col">Employee</th>
                    <th class="tier0-col">Tier 0 (Auto-System)</th>
                    <th class="tier1-col">Tier 1 Associate</th>
                    <th class="tier2-col">Tier 2 Specialist</th>
                    <th class="tier3-col">Tier 3 Lead</th>
                    <th class="tier4-col">Tier 4 Manager</th>
                    <th class="conditions-col">Conditions & Requirements</th>
                    <th class="decisions-col">Decision Points</th>
                </tr>
            </thead>
            <tbody>
                <!-- Step 1 -->
                <tr>
                    <td class="step-number">
                        <div class="step-circle">1</div>
                    </td>
                    <td>
                        <div class="step-title">Submit Support Ticket</div>
                        <div class="step-description">Employee submits IT support request with details and priority level</div>

                        <div class="required-docs">
                            <h4>Required Information:</h4>
                            <ul>
                                <li>Employee Name & Email</li>
                                <li>Department</li>
                                <li>Issue Category</li>
                                <li>Priority Level</li>
                                <li>Detailed Description</li>
                            </ul>
                        </div>

                        <div class="status-box status-submitted">TICKET SUBMITTED</div>
                    </td>
                    <td>
                        <div class="tier-badge tier-0">System Auto-Assignment</div>
                        <div class="step-description">System generates ticket number and automatically assigns to appropriate tier based on priority and category</div>
                        <div class="status-box status-review">AUTO-PROCESSING</div>
                    </td>
                    <td class="empty-cell"></td>
                    <td class="empty-cell"></td>
                    <td class="empty-cell"></td>
                    <td class="empty-cell"></td>
                    <td>
                        <div class="conditions-box">
                            <h4>Assignment Criteria:</h4>
                            <ul>
                                <li>Critical Priority → Tier 4</li>
                                <li>High Priority → Tier 3</li>
                                <li>Security Issues → Tier 3</li>
                                <li>Medium Priority → Tier 2</li>
                                <li>Low Priority → Tier 1</li>
                                <li>Active Employee Status</li>
                                <li>Valid Department Code</li>
                            </ul>
                        </div>
                    </td>
                    <td>
                        <div class="decision-box">
                            <div class="decision-title">Ticket Assignment</div>
                            <div class="decision-options">
                                <button class="approve-btn">✓ AUTO-ASSIGN</button>
                            </div>
                        </div>
                    </td>
                </tr>

                <!-- Step 2 -->
                <tr>
                    <td class="step-number">
                        <div class="step-circle">2</div>
                    </td>
                    <td>
                        <div class="step-title">Receive Confirmation</div>
                        <div class="step-description">Employee receives ticket number and assignment notification via email</div>
                        <div class="status-box status-assigned">TICKET ASSIGNED</div>
                    </td>
                    <td class="empty-cell"></td>
                    <td>
                        <div class="tier-badge tier-1">Tier 1 Associate</div>
                        <div class="step-description">Handle basic inquiries, password resets, standard software issues</div>

                        <div class="required-docs">
                            <h4>Responsibilities:</h4>
                            <ul>
                                <li>Basic troubleshooting</li>
                                <li>Password resets</li>
                                <li>Software installations</li>
                                <li>Email configurations</li>
                            </ul>
                        </div>

                        <div class="status-box status-review">UNDER REVIEW</div>
                    </td>
                    <td>
                        <div class="tier-badge tier-2">Tier 2 Specialist</div>
                        <div class="step-description">Complex technical problems, hardware issues, network troubleshooting</div>

                        <div class="required-docs">
                            <h4>Responsibilities:</h4>
                            <ul>
                                <li>Hardware diagnostics</li>
                                <li>Network issues</li>
                                <li>Advanced software problems</li>
                                <li>System configurations</li>
                            </ul>
                        </div>

                        <div class="status-box status-review">UNDER REVIEW</div>
                    </td>
                    <td>
                        <div class="tier-badge tier-3">Tier 3 Lead</div>
                        <div class="step-description">Advanced technical issues, security incidents, system administration</div>

                        <div class="required-docs">
                            <h4>Responsibilities:</h4>
                            <ul>
                                <li>Security incidents</li>
                                <li>Server issues</li>
                                <li>Database problems</li>
                                <li>Infrastructure changes</li>
                            </ul>
                        </div>

                        <div class="status-box status-review">UNDER REVIEW</div>
                    </td>
                    <td>
                        <div class="tier-badge tier-4">Tier 4 Manager</div>
                        <div class="step-description">Critical system outages, major security breaches, executive escalations</div>

                        <div class="required-docs">
                            <h4>Responsibilities:</h4>
                            <ul>
                                <li>Critical system failures</li>
                                <li>Major security breaches</li>
                                <li>Executive support</li>
                                <li>Vendor coordination</li>
                            </ul>
                        </div>

                        <div class="status-box status-review">UNDER REVIEW</div>
                    </td>
                    <td>
                        <div class="conditions-box">
                            <h4>Processing Rules:</h4>
                            <ul>
                                <li>Response within SLA timeframe</li>
                                <li>Document all actions taken</li>
                                <li>Update ticket status regularly</li>
                                <li>Escalate if unable to resolve</li>
                            </ul>
                        </div>
                    </td>
                    <td>
                        <div class="decision-box">
                            <div class="decision-title">Ticket Action</div>
                            <div class="decision-options">
                                <button class="approve-btn">✓ RESOLVE</button>
                                <button class="escalate-btn">↑ ESCALATE</button>
                                <button class="reject-btn">? MORE INFO</button>
                            </div>
                        </div>
                    </td>
                </tr>

                <!-- Step 3 -->
                <tr>
                    <td class="step-number">
                        <div class="step-circle">3</div>
                    </td>
                    <td>
                        <div class="step-title">Escalation Process</div>
                        <div class="step-description">If tier cannot resolve, ticket escalated to higher tier with updated priority</div>
                        <div class="status-box status-escalated">ESCALATED</div>
                    </td>
                    <td>
                        <div class="step-description">System tracks escalation path and updates assignment automatically</div>
                        <div class="status-box status-review">REASSIGNING</div>
                    </td>
                    <td>
                        <div class="step-description">Can escalate to Tier 2 if issue complexity exceeds capability</div>
                        <div class="status-box status-escalated">ESCALATING</div>
                    </td>
                    <td>
                        <div class="step-description">Can escalate to Tier 3 for security issues or system-wide problems</div>
                        <div class="status-box status-escalated">ESCALATING</div>
                    </td>
                    <td>
                        <div class="step-description">Can escalate to Tier 4 for critical business impact issues</div>
                        <div class="status-box status-escalated">ESCALATING</div>
                    </td>
                    <td>
                        <div class="step-description">Final escalation tier - coordinates with vendors and executive team</div>
                        <div class="status-box status-review">FINAL TIER</div>
                    </td>
                    <td>
                        <div class="conditions-box">
                            <h4>Escalation Triggers:</h4>
                            <ul>
                                <li>Issue complexity beyond tier capability</li>
                                <li>SLA time limit approaching</li>
                                <li>Security incident detected</li>
                                <li>Business critical system affected</li>
                                <li>User requests escalation</li>
                            </ul>
                        </div>
                    </td>
                    <td>
                        <div class="decision-box">
                            <div class="decision-title">Escalation Decision</div>
                            <div class="decision-options">
                                <button class="escalate-btn">↑ ESCALATE UP</button>
                                <button class="approve-btn">✓ CONTINUE</button>
                            </div>
                        </div>
                    </td>
                </tr>

                <!-- Step 4 -->
                <tr>
                    <td class="step-number">
                        <div class="step-circle">4</div>
                    </td>
                    <td>
                        <div class="step-title">Resolution & Closure</div>
                        <div class="step-description">Employee receives resolution notification and confirms issue is resolved</div>
                        <div class="status-box status-resolved">RESOLVED</div>
                    </td>
                    <td>
                        <div class="step-description">System updates ticket status and logs resolution details for reporting</div>
                        <div class="status-box status-resolved">CLOSED</div>
                    </td>
                    <td>
                        <div class="step-description">Document solution and update knowledge base for future reference</div>
                        <div class="status-box status-resolved">COMPLETED</div>
                    </td>
                    <td>
                        <div class="step-description">Provide detailed resolution documentation and preventive measures</div>
                        <div class="status-box status-resolved">COMPLETED</div>
                    </td>
                    <td>
                        <div class="step-description">Ensure system stability and implement long-term solutions</div>
                        <div class="status-box status-resolved">COMPLETED</div>
                    </td>
                    <td>
                        <div class="step-description">Review process improvements and update policies if needed</div>
                        <div class="status-box status-resolved">COMPLETED</div>
                    </td>
                    <td>
                        <div class="conditions-box">
                            <h4>Closure Requirements:</h4>
                            <ul>
                                <li>User confirms resolution</li>
                                <li>All actions documented</li>
                                <li>Knowledge base updated</li>
                                <li>SLA metrics recorded</li>
                                <li>Follow-up scheduled if needed</li>
                            </ul>
                        </div>
                    </td>
                    <td>
                        <div class="decision-box">
                            <div class="decision-title">Final Status</div>
                            <div class="decision-options">
                                <button class="approve-btn">✓ CLOSED</button>
                            </div>
                        </div>
                    </td>
                </tr>
            </tbody>
        </table>
    </div>
</body>

</html>