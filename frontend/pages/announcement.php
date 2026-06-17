<?php include 'frontend/components/header.php'; ?>


<main class="content" id="content">
    <div class="container">
        <div class="header mb-4">
            <h1 class="text-white">📣 Overview Announcements</h1>
            <p class="text-white">Stay updated with the latest news and updates</p>
            <button class="btn btn-primary" id="addAnnouncementBtn">+ Add New Announcement</button>
            <button class="btn btn-secondary" id="historyBtn" style="margin-left: 10px;">View History</button>
        </div>
    
        <ul class="nav nav-tabs mb-3" id="announcementTypeTabs" role="tablist">
            <li class="nav-item" role="presentation">
                <button class="nav-link active" id="important-tab" data-bs-toggle="tab" data-bs-target="#important-pane" type="button" role="tab" aria-controls="important-pane" aria-selected="true">Important</button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link" id="maintenance-tab" data-bs-toggle="tab" data-bs-target="#maintenance-pane" type="button" role="tab" aria-controls="maintenance-pane" aria-selected="false">Maintenance</button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link" id="memo-tab" data-bs-toggle="tab" data-bs-target="#memo-pane" type="button" role="tab" aria-controls="memo-pane" aria-selected="false">Memo</button>
            </li>
        </ul>

        <div class="tab-content" id="announcementsTabContent">
            <div class="tab-pane fade show active" id="important-pane" role="tabpanel" aria-labelledby="important-tab" tabindex="0">
                <div id="announcementsImportantContainer" class="announcements-list"></div>
            </div>
            <div class="tab-pane fade" id="maintenance-pane" role="tabpanel" aria-labelledby="maintenance-tab" tabindex="0">
                <div id="announcementsMaintenanceContainer" class="announcements-list"></div>
            </div>
            <div class="tab-pane fade" id="memo-pane" role="tabpanel" aria-labelledby="memo-tab" tabindex="0">
                <div id="announcementsMemoContainer" class="announcements-list"></div>
            </div>
        </div>

        <div id="emptyState" class="text-center text-white mt-5" style="display: none;">
            <h3>No announcements yet</h3>
            <p>Click the button above to create your first announcement</p>
        </div>
    </div>

    <!-- Bootstrap Modal -->
    <!-- Bootstrap Modal -->
<div class="modal fade" id="announcementModal" tabindex="-1" aria-labelledby="announcementModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg modal-fullscreen-sm-down">
        <div class="modal-content border-0 shadow-lg rounded-4">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title" id="announcementModalLabel">Add Announcement</h5>
                <!-- <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button> -->
            </div>
            <div class="modal-body">
                <form id="announcementForm">
                    <input type="hidden" id="announcementId">

                    <div class="mb-3">
                        <label for="announcementTitleInput" class="form-label">Title <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="announcementTitleInput" placeholder="Enter announcement title" required>
                    </div>

                    <div class="mb-3">
                        <label for="announcementContentInput" class="form-label">Content <span class="text-danger">*</span></label>
                        <textarea class="form-control" id="announcementContentInput" rows="4" placeholder="Enter announcement details" maxlength="5000"
                            style="padding-right: 50px;"
                            required>
                        </textarea>
                        <!-- <button id="attachImgBtn" type="button"
                            class="btn btn-primary position-absolute"
                            style="margin-bottom: 140px; margin-right: 10px; bottom: 20px; right: 20px; float: right; border-radius: 50%; padding: 1.2rem; font-size: 20px; line-height: 0.80;" 
                            title="Attach Image">+</button>
                        <input type="file" id="announcementInput" style="display: none:" class="d-none"/> -->
                    </div>

                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="announcementType" class="form-label">Type <span class="text-danger">*</span></label>
                            <select class="form-select" id="announcementType" required>
                                <option value="">Select type</option>
                                <!-- <option value="New Feature">New Feature</option> -->
                                <!-- <option value="Update">Update</option> -->
                                <option value="Memo">Memo</option>
                                <option value="Maintenance">Maintenance</option>
                                <option value="Important">Important</option>
                                <!-- <option value="Info">Info</option> -->
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label for="announcementDate" class="form-label">Date <span class="text-danger">*</span></label>
                            <input type="date" class="form-control" id="announcementDate" required>
                        </div>
                        <!-- Empty column for spacing -->
                        <div class="col-md-6"></div>
                        <div class="col-md-6">
                            <label for="validityDate" class="form-label">Validity Date <span class="text-danger">*</span></label>
                            <input type="date" class="form-control" id="validityDate" required>
                        </div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <small id="announcementCharCount" class="text-muted me-auto">Characters left: </small>
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                <button type="button" class="btn btn-primary" id="saveBtn">Save</button>
            </div>
        </div>
    </div>
</div>

</main>

<!-- History Modal -->
<div class="modal fade" id="announcementHistoryModal" tabindex="-1" aria-labelledby="announcementHistoryModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-xl modal-fullscreen-sm-down">
        <div class="modal-content border-0 shadow-lg rounded-4">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title" id="announcementHistoryModalLabel">Announcement History</h5>
            </div>
            <div class="modal-body">
                <ul class="nav nav-tabs mb-3" id="announcementHistoryTypeTabs" role="tablist">
                    <li class="nav-item" role="presentation">
                        <button class="nav-link active" id="history-important-tab" data-bs-toggle="tab" data-bs-target="#history-important-pane" type="button" role="tab" aria-controls="history-important-pane" aria-selected="true">Important</button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="history-maintenance-tab" data-bs-toggle="tab" data-bs-target="#history-maintenance-pane" type="button" role="tab" aria-controls="history-maintenance-pane" aria-selected="false">Maintenance</button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="history-memo-tab" data-bs-toggle="tab" data-bs-target="#history-memo-pane" type="button" role="tab" aria-controls="history-memo-pane" aria-selected="false">Memo</button>
                    </li>
                </ul>

                <div class="tab-content" id="announcementHistoryTabContent">
                    <div class="tab-pane fade show active" id="history-important-pane" role="tabpanel" aria-labelledby="history-important-tab" tabindex="0">
                        <div id="announcementHistoryImportantContainer" class="announcements-list"></div>
                    </div>
                    <div class="tab-pane fade" id="history-maintenance-pane" role="tabpanel" aria-labelledby="history-maintenance-tab" tabindex="0">
                        <div id="announcementHistoryMaintenanceContainer" class="announcements-list"></div>
                    </div>
                    <div class="tab-pane fade" id="history-memo-pane" role="tabpanel" aria-labelledby="history-memo-tab" tabindex="0">
                        <div id="announcementHistoryMemoContainer" class="announcements-list"></div>
                    </div>
                </div>

                <div id="historyEmptyState" class="text-center mt-4" style="display: none;">
                    <h5>No history yet</h5>
                    <p class="mb-0">Expired announcements will appear here</p>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<?php include 'frontend/components/footer.php'; ?>
