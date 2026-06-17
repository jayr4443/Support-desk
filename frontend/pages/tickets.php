<?php include 'frontend/components/header.php'; ?>
<style>
    /* Initial state of comments panel */
    #commentsPanel {
        width: 0;
        opacity: 0;
        overflow: hidden;
        transition: all 0.3s ease;
        min-width: 0 !important;
    }

    /* When visible */
    #commentsPanel.show {
        width: 350px;
        opacity: 1;
        overflow-y: auto;
        min-width: 300px !important;
    }

    /* Optional: Make text area look better */
    #commentInputPanel {
        resize: none;
        font-size: 1rem;
        padding: 10px;
        border-radius: 8px;
    }

    #commentsPanel {
        overflow-y: auto;
        opacity: 0;
        transition: all 0.3s ease;
        border-radius: 0.5rem;
        box-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.075);
        background-color: #fff;
        z-index: 1050;
    }

    #commentInputPanel {
        resize: none;
        height: 80px;
    }

    /* Center all content in the tickets table section */
    #tbl_ticketsTable th,
    #tbl_ticketsTable td {
        text-align: center;
        vertical-align: middle;
    }

    #tbl_ticketsTable td .dropdown {
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 6px;
    }

    #tbl_ticketsTable td .badge {
        display: inline-flex;
        align-items: center;
        justify-content: center;
    }

    #tbl_ticketsTable td .btn {
        margin-left: auto;
        margin-right: auto;
    }

    #tbl_ticketsTable td .escalated-label {
        width: 100%;
        text-align: center;
    }

    /* Mobile styling: ensure full width panel at bottom */
    @media (max-width: 768px) {
        #commentsPanel {
            width: 100% !important;
            max-width: 100% !important;
            position: absolute !important;
            bottom: 0;
            left: 0;
            height: 50vh;
        }
    }
</style>

<main class="content" id="content">
    <div class="container-fluid mt-4">
<div class="card shadow-sm border-0 mb-4">
            <div class="card-body py-3">
                <div class="row g-3 align-items-end">
                    <div class="col-md-3">
                        <label for="searchBar" class="form-label fw-semibold text-secondary mb-1">
                            <i class="bi bi-search me-1 text-primary"></i> Search
                        </label>
                        <input
                            type="text"
                            id="searchBar"
                            class="form-control"
                            placeholder="Search by Ticket No., or Email Title..." />
                    </div>

                    <div class="col-md-3">
                        <label for="fromDate" class="form-label fw-semibold text-secondary mb-1">
                            <i class="bi bi-calendar-date me-1 text-primary"></i> From
                        </label>
                        <input type="date" id="fromDate" class="form-control" max="<?= date('Y-m-d') ?>">
                    </div>

                    <div class="col-md-3">
                        <label for="toDate" class="form-label fw-semibold text-secondary mb-1">
                            <i class="bi bi-calendar-date me-1 text-primary"></i> To
                        </label>
                        <input type="date" id="toDate" class="form-control" max="<?= date('Y-m-d') ?>">
                    </div>

                    <div class="col-md-3 d-flex gap-2">
                        <button id="filterBtnTicket" class="btn btn-primary flex-fill" title="Filter">
                            <i class="bi bi-funnel-fill"></i>
                        </button>
                        </div>
                </div>
            </div>
        </div>

        <div class="card shadow-lg">
            <div class="card-body">
                <div class="table-responsive" style="min-height: 500px;">
                    <table class="table table-hover align-middle" id="tbl_ticketsTable">
                        <thead>
                            <tr>
                                <th class="fw-bold border rounded shadow-sm p-2 text-center bg-light">Ticket No</th>
                                <th id="priorityHeader" class="fw-bold border rounded shadow-sm p-2 text-center bg-light">Priority</th>
                                <th class="fw-bold border rounded shadow-sm p-2 text-center bg-light">Status</th>
                                <th id="userStatusHeader" class="fw-bold border rounded shadow-sm p-2 text-center bg-light">User Status</th>
                                <th id="slaHeader" class="fw-bold border rounded shadow-sm p-2 text-center bg-light">Response SLA</th>
                                <th class="fw-bold border rounded shadow-sm p-2 text-center bg-light">Time Created</th>
                                <th class="fw-bold border rounded shadow-sm p-2 text-center bg-light">Time Updated</th>
                                <th class="fw-bold border rounded shadow-sm p-2 text-center bg-light">Details</th>
                            </tr>
                        </thead>
                        <tbody></tbody>
                    </table>
                </div>

                <div id="pagination" class="mt-3"></div>

            </div>
        </div>

        <div class="modal fade" id="ticketModal" tabindex="-1"
            aria-labelledby="ticketModalLabel" aria-hidden="true"
            data-bs-backdrop="static" data-bs-keyboard="false">

            <div class="modal-dialog modal-dialog-centered modal-fullscreen-sm-down" style="transition: all 0.3s ease; max-width:800px;">
                <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden position-relative">

                    <div class="modal-header bg-gradient bg-primary text-white">
                        <h5 class="modal-title fw-bold d-flex align-items-center" id="ticketModalLabel">
                            <i class="bi bi-ticket-detailed me-2"></i> Ticket Details
                        </h5>
                        </div>

                    <div class="modal-body p-3 d-flex flex-column flex-lg-row gap-3">
                        <div class="ticket-main flex-grow-1" style="max-height:70vh; min-width:0; overflow-y:auto; overflow-x:hidden;">
                            <div class="row g-3">

                                <div id="modal_attachment" class="mt-3"></div>

                                <div class="col-12 col-md-6">
                                    <strong class="text-secondary">Escalate To:</strong>
                                    <select id="modal_assign" class="form-select form-select-lg shadow-sm w-100">
                                        <option value="">🔍 Select name...</option>
                                    </select>
                                </div>
                                <div class="col-12 col-md-6">
                                    <strong class="text-secondary">Employee ID:</strong>
                                    <p id="modal_empid" class="fw-semibold text-dark mb-2"></p>
                                </div>
                                <div class="col-12 col-md-6">
                                    <strong class="text-secondary">Requester:</strong>
                                    <p id="modal_fullname" class="fw-semibold text-dark mb-2"></p>
                                </div>
                                <div class="col-12 col-md-6">
                                    <strong class="text-secondary">Department:</strong>
                                    <p id="modal_department" class="fw-semibold mb-2"></p>
                                </div>
                                <div class="col-12 col-md-6">
                                    <strong class="text-secondary">Support Category:</strong>
                                    <p id="modal_category" class="fw-semibold text-dark mb-2"></p>
                                </div>
                                <div class="col-12 col-md-6">
                                    <strong class="text-secondary">Content:</strong>
                                    <p id="modal_content" class="fw-semibold text-dark mb-2"></p>
                                </div>
                                <div class="col-12 col-md-6">
                                    <strong class="text-secondary">Support Issue:</strong>
                                    <p id="modal_issue" class="fw-semibold text-dark mb-2"></p>
                                </div>
                                <div class="col-12 col-md-6">
                                    <strong class="text-secondary">Information:</strong>
                                    <p id="modal_information" class="fw-semibold text-dark mb-2"></p>
                                </div>
                                <div class="col-12 col-md-6" id="priorityRow">
                                    <strong class="text-secondary">Priority:</strong>
                                    <span id="modal_priority" class="badge px-3 py-2"></span>
                                </div>
                                <div class="col-12 col-md-6" id="statusRow">
                                    <strong class="text-secondary">Status:</strong>
                                    <span id="modal_status" class="badge px-3 py-2"></span>
                                </div>
                                <div class="col-12 col-md-6">
                                    <strong class="text-secondary">Date Created:</strong>
                                    <p id="modal_date_created" class="fw-semibold text-dark mb-2"></p>
                                </div>
                                <div class="col-12 col-md-6">
                                    <strong class="text-secondary">Last Status Change:</strong>
                                    <p id="modal_last_updated" class="fw-semibold text-dark mb-2"></p>
                                </div>

                                <div class="col-12 col-md-6">
                                    <strong class="text-secondary txt_sla_start">SLA Start:</strong>
                                    <p id="modal_SLA_start" class="fw-semibold text-dark mb-2"></p>
                                </div>
                                <div class="col-12 col-md-6">
                                    <strong class="text-secondary txt_sla_due">SLA Due:</strong>
                                    <p id="modal_SLA_due" class="fw-semibold text-dark mb-2"></p>
                                </div>
                                <div class="col-12 col-md-6">
                                    <strong class="text-secondary txt_action_notes">Action Notes:</strong>
                                    <p id="modal_action_notes" class="fw-semibold text-dark mb-2"></p>
                                </div>
                                <div class="col-12 col-md-6">
                                    <strong class="text-secondary txt_action_by">Action By:</strong>
                                    <p id="modal_action_by" class="fw-semibold text-dark mb-2"></p>
                                </div>
                                <div class="col-12 col-md-6">
                                    <strong class="text-secondary txt_date_escalated">Date Escalated:</strong>
                                    <p id="modal_escalated_date" class="fw-semibold text-dark mb-2"></p>
                                </div>
                                <div class="col-12 col-md-6">
                                    <strong class="text-secondary txt_escalated_remarks">Escalated Remarks:</strong>
                                    <p id="modal_escalated_remarks" class="fw-semibold text-dark mb-2"></p>
                                </div>
                                <div class="col-12 col-md-6">
                                    <strong class="text-secondary txt_date_pending">Date pending:</strong>
                                    <p id="modal_date" class="fw-semibold text-dark mb-2"></p>
                                </div>
                                <div class="col-12 col-md-6">
                                    <strong class="text-secondary txt_remarks_pending">Remarks pending:</strong>
                                    <p id="modal_remarks" class="fw-semibold text-dark mb-2"></p>
                                </div>
                            </div>
                        </div>

                        <div id="commentsPanel" class="border rounded p-3 shadow-sm flex-shrink-0"
                            style="width:0; max-width:400px; min-width:300px; overflow-y:auto; opacity:0; transition: all 0.3s ease; position:relative;">
                            <div class="position-relative mb-2">
                                    <textarea class="form-control form-control-lg" placeholder="Write an action..." 
                                             id="commentInputPanel" style="height:90px; resize:none; padding-right:50px;">
                                    </textarea>

                                       <button id="attachFileBtn" class="btn btn-primary position-absolute d-flex align-items-center justify-content-center" 
                                                  style="top:5px; right:5px; width:30px; height:30px; padding:0; font-size:16px; line-height:1;" 
                                                            title="Attach file">
                                             <i class="bi bi-paperclip"></i>
                                         </button>

                                                    <input type="file" id="hiddenFileInput" style="display:none;">
                                </div>

                                        <div id="activityFeedPanel" class="overflow-auto" style="max-height:50vh;"></div>
                            </div>
                        </div>

                    <div class="modal-footer border-0">
                        <button type="button" class="btn btn-secondary border" data-bs-dismiss="modal" title="Close">
                            <i class="bi bi-x-circle"></i>
                        </button>
                        <button type="button" class="btn btn-dark" id="btn_audit_log" title="Audit Log">
                            <i class="bi bi-journal-text"></i>
                        </button>

                        <button type="button" class="btn btn-danger" id="btn_void_ticket" title="Void Ticket">
                            <i class="bi bi-trash"></i>
                        </button>

                        <button type="button" class="btn btn-primary" id="btn_edit_ticket" title="Edit">
                            <i class="bi bi-pencil-square"></i>
                        </button>

                        <button type="button" class="btn btn-success" id="btn_escalate_to" title="Escalate To">
                            <i class="bi bi-check-circle"></i>
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <div class="modal fade" id="remarksModal" tabindex="-1"
            aria-labelledby="remarksModalLabel" aria-hidden="true"
            data-bs-backdrop="static" data-bs-keyboard="false">

            <div class="modal-dialog modal-dialog-centered" style="max-width:600px;">
                <div class="modal-content border-0 shadow-lg rounded-4">
                    <div class="modal-header bg-primary text-white">
                        <h5 class="modal-title fw-bold" id="remarksModalLabel">
                            <i class="bi bi-chat-left-text me-2"></i> Escalation Remarks
                        </h5>
                        </div>
                    <div class="modal-body">
                        <textarea id="escalated_remarks" class="form-control form-control-lg shadow-sm"
                            placeholder="Enter escalation remarks..." rows="4"></textarea>
                    </div>
                    <div class="modal-footer border-0">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal" title="Cancel">
                            <i class="bi bi-x-circle"></i>
                        </button>
                        <button type="button" id="btn_save_remarks" class="btn btn-success" title="Save Remarks">
                            <i class="bi bi-check-circle"></i>
                        </button>
                    </div>
                </div>
            </div>
        </div>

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
                        <button type="button" class="btn btn-secondary border" data-bs-dismiss="modal" title="Close">
                            <i class="bi bi-x-circle"></i>
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <div class="toast-container position-fixed top-0 end-0 p-3">
            <div id="liveToast" class="toast align-items-center text-bg-success border-0" role="alert" aria-live="assertive" aria-atomic="true">
                <div class="d-flex">
                    <div class="toast-body" id="toastMessage">
                        Success message here!
                    </div>
                    </div>
            </div>
        </div>

</main>

<?php include 'frontend/components/footer.php'; ?>