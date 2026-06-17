<?php include 'frontend/components/header.php'; ?>

<main class="content" id="content">
    <div class="container">
        <div class="header mb-4">
            <h1 class="text-white">📑 Downloadable Documents</h1>
            <p class="text-white">Download shared documents here</p>
            <button class="btn btn-primary" id="addAttachmentBtn">+ Add New File</button>
        </div>

        <div id="downloadablesContainer" class="d-flex flex-column gap-3">
            <!-- Files will be dynamically added here -->
        </div>

        <div id="downloadablesEmptyState" class="text-center text-white mt-5" style="display: none;">
            <h3>No files yet</h3>
            <p>Tier 0, Tier 3, and Tier 4 can upload files for everyone to download</p>
        </div>
    </div>

    <!-- Upload Modal (Tier 0, Tier 3, and Tier 4) -->
    <div class="modal fade" id="uploadDownloadableModal" tabindex="-1" aria-labelledby="uploadDownloadableModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow-lg rounded-4">
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title" id="uploadDownloadableModalLabel">Upload New File</h5>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="downloadableTitle" class="form-label fw-bold">Title <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="downloadableTitle" required>
                    </div>
                    <div class="mb-3">
                        <label for="downloadableFile" class="form-label fw-bold">File <span class="text-danger">*</span></label>
                        <input type="file" class="form-control" id="downloadableFile" />
                        <small class="text-muted">Allowed: pdf, doc/docx, xls/xlsx, ppt/pptx, txt/csv, png/jpg/jpeg, zip (max 25MB)</small>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="button" class="btn btn-success" id="uploadDownloadableBtn">Upload</button>
                </div>
            </div>
        </div>
    </div>

</main>

<?php include 'frontend/components/footer.php'; ?>