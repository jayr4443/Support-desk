<?php include 'frontend/components/header.php'; ?>

<!-- Main Content -->
<main class="content" id="content">
    <div class="container-fluid py-4">

        <!-- Page Title -->
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h3 class="mb-0" style="color: white;">🕰️ History Overview</h3>
        </div>

        <!-- Filters & Search -->
        <div class="card shadow-sm border-0 mb-4">
            <div class="card-body py-3">
                <div class="row g-3 align-items-end">
                    <!-- Search -->
                    <div class="col-md-3">
                        <label for="searchBar" class="form-label fw-semibold text-secondary mb-1">
                            <i class="bi bi-search me-1 text-primary"></i> Search
                        </label>
                        <input type="text" id="searchBar" class="form-control" placeholder="Search history...">
                    </div>

                    <!-- From Date -->
                    <div class="col-md-3">
                        <label for="fromDate" class="form-label fw-semibold text-secondary mb-1">
                            <i class="bi bi-calendar-date me-1 text-primary"></i> From
                        </label>
                        <input type="date" id="fromDate" class="form-control" max="<?= date('Y-m-d')?>">
                    </div>

                    <!-- To Date -->
                    <div class="col-md-3">
                        <label for="toDate" class="form-label fw-semibold text-secondary mb-1">
                            <i class="bi bi-calendar-date me-1 text-primary"></i> To
                        </label>
                        <input type="date" id="toDate" class="form-control" max="<?= date('Y-m-d')?>">
                    </div>

                    <!-- Buttons -->
                    <div class="col-md-3 d-flex gap-2">
                        <button id="filterBtnContainer" class="btn btn-primary flex-fill">
                            <i class="bi bi-funnel-fill me-1"></i> Filter

                        </button>
                        <button id="voidedBtnContainer" class="btn btn-danger flex-fill">
                            <i class="bi bi-x-circle me-1"></i> Voided Tickets
                        </button>
                        <!-- <button id="resetBtnKnowledge" class="btn btn-secondary flex-fill">
                            <i class="bi bi-arrow-counterclockwise me-1"></i> Reset
                        </button> -->
                    </div>
                </div>
            </div>
        </div>

        <!-- HISTORY TABLE style="min-height: 200px;"-->
        <div class="card shadow-sm mb-4" >
            <div class="card-body table-responsive" style="min-height: 500px;">
                <table class="table table-bordered table-hover table-striped align-middle text-center" id="historyTable">
                    <thead class="table-light text-center">
                        <tr>
                            <th>Ticket No.</th>
                            <th>Fullname</th>
                            <th>Department</th>
                            <th>Category</th>
                            <th>Content</th>
                            <!-- <th>Subject</th> -->
                            <!-- <th>Support Issue</th> -->
                            <th>Additional Info</th>
                            <th>Status</th> 
                            <th id="priorityHeader">Priority</th>
                            <th id="durationHeader">Duration</th>
                            <!-- <th>Date Created</th> -->
                            <!-- <th>Last Status Change</th> -->
                            <th id="overdueHeader">Overdue Time</th>
                            <th id="slaMetHeader">SLA MET</th>
                            <th id="slaReponseTime">SLA Response Time</th>
                            <th id="slaStatusHeader">SLA Status</th>
                        </tr>
                    </thead>
                    <tbody id="TableBody">
                        <!-- Data will be injected via JS -->
                    </tbody>
                </table>
            </div>
            <!-- Pagination -->
            <!-- <div id="paginationContainer" class="mt-3 text-center"></div> -->
            <div id="paginationContainer" class="mt-3"></div>

        </div>

        <!-- Ticket View Modal -->
        <div class="modal fade" id="ticketModal" tabindex="-1"
            aria-labelledby="ticketModalLabel" aria-hidden="true"
            data-bs-backdrop="static" data-bs-keyboard="false">

            <div class="modal-dialog modal-dialog-centered modal-fullscreen-sm-down" style="transition: all 0.3s ease; max-width:800px;">
                <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden position-relative">

                    <!-- Header -->
                    <div class="modal-header bg-gradient bg-primary text-white">
                        <h5 class="modal-title fw-bold d-flex align-items-center" id="ticketModalLabel">
                            <i class="bi bi-ticket-detailed me-2"></i> Ticket Details
                        </h5>
                        <!-- <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button> -->
                    </div>

                    <!-- Body -->
                    <div class="modal-body p-3 d-flex flex-column flex-lg-row gap-3">
                        <!-- Main Ticket Info -->
                        <div class="ticket-main flex-grow-1 overflow-auto" style="max-height:70vh;">
                            <!-- Main Ticket Info -->
                            <div class="row g-3">
                                <div id="modal_attachment" class="mt-3"></div>
                                <div class="col-12 col-md-6">
                                    <strong class="text-secondary">Date Created:</strong>
                                    <p id="modal_date_created" class="fw-semibold text-dark mb-2"></p>
                                </div>
                                <div class="col-12 col-md-6">
                                    <strong class="text-secondary">Last Status Change:</strong>
                                    <p id="modal_last_updated" class="fw-semibold text-dark mb-2"></p>
                                </div>

                                <div class="col-12 col-md-6" id="sla_start_container">
                                    <strong class="text-secondary">SLA Start:</strong>
                                    <p id="modal_SLA_start" class="fw-semibold text-dark mb-2"></p>
                                </div>
                                <div class="col-12 col-md-6" id="sla_due_container">
                                    <strong class="text-secondary">SLA Due:</strong>
                                    <p id="modal_SLA_due" class="fw-semibold text-dark mb-2"></p>
                                </div>
                                <div class="col-12 col-md-6" id="sla_met_container">
                                    <strong class="text-secondary">SLA Met:</strong>
                                    <p id="modal_sla_met" class="fw-semibold text-dark mb-2"></p>
                                </div>
                                <div class="col-12 col-md-6">
                                    <strong class="text-secondary">Date Escalated:</strong>
                                    <p id="modal_escalated_date" class="fw-semibold text-dark mb-2"></p>
                                </div>
                                <div class="col-12 col-md-6">
                                    <strong class="text-secondary">Escalated Remarks:</strong>
                                    <p id="modal_escalated_remarks" class="fw-semibold text-dark mb-2"></p>
                                </div>
                                <div class="col-12 col-md-6">
                                    <strong class="text-secondary">Action Notes:</strong>
                                    <p id="modal_action_notes" class="fw-semibold text-dark mb-2"></p>
                                </div>
                                <div class="col-12 col-md-6">
                                    <strong class="text-secondary">Action By:</strong>
                                    <p id="modal_action_by" class="fw-semibold text-dark mb-2"></p>
                                </div>
                                <div class="col-12 col-md-6">
                                    <strong class="text-secondary">Date Resolved:</strong>
                                    <p id="modal_date_resolved" class="fw-semibold text-dark mb-2"></p>
                                </div>
                                <div class="col-12 col-md-6">
                                    <strong class="text-secondary">Resolved Remarks:</strong>
                                    <p id="modal_resolved_remarks" class="fw-semibold text-dark mb-2"></p>
                                </div>
                            </div>
                        </div>

                        <!-- Right Sliding Panel -->
                        <div id="commentsPanel" class="border rounded p-3 shadow-sm flex-shrink-0"
                            style="width:0; max-width:400px; min-width:300px; overflow-y:auto; opacity:0; transition: all 0.3s ease; position:relative;">
                            <div class="mb-2">
                                <textarea class="form-control form-control-lg" placeholder="Write an action..." id="commentInputPanel" style="height:80px; resize:none;"></textarea>
                            </div>
                            <div id="activityFeedPanel" class="overflow-auto" style="max-height:50vh;"></div>
                        </div>
                    </div>

                    <!-- Footer -->
                    <div class="modal-footer border-0">
                        <button type="button" class="btn btn-dark" id="btn_audit_log" style="display:none;">
                            <i class="bi bi-journal-text me-1"></i> Audit Log
                        </button>
                        <button type="button" class="btn btn-secondary border" data-bs-dismiss="modal">
                            <i class="bi bi-x-circle me-1"></i> Close
                        </button>
                    </div>

                </div>
            </div>
        </div>

        <!-- Audit Log Modal -->
        <div class="modal fade" id="auditLogModal" tabindex="-1"
            aria-labelledby="auditLogModalLabel" aria-hidden="true"
            data-bs-backdrop="static" data-bs-keyboard="false">

            <div class="modal-dialog modal-dialog-centered modal-lg">
                <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
                    <div class="modal-header bg-gradient bg-primary text-white">
                        <h5 class="modal-title fw-bold" id="auditLogModalLabel">
                            <i class="bi bi-journal-text me-2"></i> Audit Log
                        </h5>
                    </div>
                    <div class="modal-body d-flex justify-content-center">
                        <div class="table-responsive w-100">
                            <table class="table table-sm table-bordered text-center align-middle mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th class="text-nowrap">Date</th>
                                        <th class="text-nowrap">Action By</th>
                                        <th class="text-nowrap">Action</th>
                                        <th>Details</th>
                                    </tr>
                                </thead>
                                <tbody id="auditLogTableBody">
                                    <tr>
                                        <td colspan="4" class="text-center text-muted py-4">Open a ticket to load its audit log.</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <div class="modal-footer border-0 justify-content-center">
                        <button type="button" class="btn btn-secondary border" data-bs-dismiss="modal">
                            <i class="bi bi-x-circle me-1"></i> Close
                        </button>
                    </div>
                </div>
            </div>
        </div>
        <!-- Voided Modal -->
        <div class="modal fade" id="voidedTicketsModal" tabindex="-1"
            aria-labelledby="voidedTicketsModalLabel" aria-hidden="true"
            data-bs-backdrop="static" data-bs-keyboard="false">

            <div class="modal-dialog modal-dialog-centered modal-xl">
                <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
                    <div class="modal-header bg-gradient bg-primary text-white">
                        <h5 class="modal-title fw-bold" id="voidedTicketsModalLabel">
                            <i class="bi bi-shield-x me-2"></i> Voided Tickets
                        </h5>
                    </div>
                    <div class="modal-body d-flex justify-content-center">
                        <div class="table-responsive w-100">
                            <table class="table table-sm table-bordered text-center align-middle mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th class="text-nowrap">Ticket No.</th>
                                        <th class="text-nowrap">Subject</th>
                                        <th class="text-nowrap">Date Voided</th>
                                        <th class="text-nowrap">Voided By</th>
                                        <th>Reason</th>
                                    </tr>
                                </thead>
                                <tbody id="voidedTicketsTbody">
                                    <tr>
                                        <td colspan="5" class="text-center text-muted py-4">Loading voided tickets...</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <div class="modal-footer border-0 justify-content-center">
                        <button type="button" class="btn btn-secondary border" data-bs-dismiss="modal">
                            <i class="bi bi-x-circle me-1"></i> Close
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>

<?php include 'frontend/components/footer.php'; ?>

<!-- JS for Filtering -->
<!-- <script>
    document.getElementById('searchBar').addEventListener('keyup', function() {
        let filter = this.value.toLowerCase();
        let rows = document.querySelectorAll('#knowledgeTableBody tr');

        rows.forEach(row => {
            let text = row.innerText.toLowerCase();
            row.style.display = text.includes(filter) ? '' : 'none';
        });
    });

    // Optional: Date filter function stub
    document.getElementById('filterBtnKnowledge').addEventListener('click', function() {
        let from = new Date(document.getElementById('fromDate').value);
        let to = new Date(document.getElementById('toDate').value);
        let rows = document.querySelectorAll('#knowledgeTableBody tr');

        rows.forEach(row => {
            let dateText = row.cells[10]?.innerText || ''; // Column 11: Date Created
            let rowDate = new Date(dateText);

            if ((!isNaN(from) && rowDate < from) || (!isNaN(to) && rowDate > to)) {
                row.style.display = 'none';
            } else {
                row.style.display = '';
            }
        });
    });
</script> -->