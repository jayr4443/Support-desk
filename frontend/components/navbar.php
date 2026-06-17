 <header>
     <nav class="navbar navbar-expand-lg shadow-sm px-4 sticky-top" id="navbar">
         <div class="container-fluid position-relative">
             <button class="btn btn-outline-light me-3" id="mobileToggle">
                 <i class="bi bi-justify fs-4 fw-bold"></i>
             </button>

             <!-- <span class="navbar-brand fw-bold" id="navbarBrand">IT Ticketing Dashboard</span> -->

             <div class="dropdown ms-auto">
                 <button class="btn btn-outline-light dropdown-toggle" id="userMenu" data-bs-toggle="dropdown"
                     aria-expanded="false">
                     <i class="bi bi-person-circle"></i> Profile
                 </button>
                 <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="userMenu">
                     <li><a class="dropdown-item btn_content" href="#"><i class="bi bi-person"></i> Content</a></li>
                     <li><a class="dropdown-item btn_leveling" href="#"><i class="bi bi-gear"><span id="pendingCountBadge" class="badge bg-danger ms-1 d-none">0</span></i> Leveling</a></li>
                     <li>
                         <hr class="dropdown-divider">
                     </li>
                     <li><a class="dropdown-item text-danger" href="#" id="logoutBtn">
                             <i class="bi bi-box-arrow-right"></i> Logout
                         </a></li>
                 </ul>
             </div>
         </div>
     </nav>
 </header>


 <!-- Fullscreen Modal -->
 <div class="modal fade" id="ticketFullModal" tabindex="-1" aria-labelledby="ticketFullModalLabel" aria-hidden="true">
     <div class="modal-dialog modal-fullscreen">
         <div class="modal-content shadow-lg">
             <!-- Header -->
             <div class="modal-header bg-primary text-white">
                 <h5 class="modal-title fw-bold" id="ticketFullModalLabel">Content Maintenance</h5>
                 <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
             </div>

             <!-- Body -->
             <div class="modal-body bg-light d-flex flex-column" style="overflow-y: auto;">
                 <div class="container-fluid flex-grow-1">

                     <!-- Content List Section -->
                     <div id="contentListSection">
                         <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center mb-3 gap-2">
                             <h4 class="fw-bold text-dark mb-0">Content List Overview</h4>
                             <button id="btnAddContent" class="btn btn-success">
                                 <i class="bi bi-plus-lg"></i> Add New Content
                             </button>
                         </div>

                         <div class="table-responsive shadow-sm border rounded">
                             <table class="table table-hover table-bordered align-middle mb-0" id="tbl_content">
                                 <thead class="table-primary text-center align-middle">
                                     <tr>
                                         <th style="min-width: 150px;">Category</th>
                                         <th style="min-width: 300px;">Content</th>
                                         <th style="min-width: 300px;">Level</th>
                                         <th style="min-width: 200px;">Date Created</th>
                                         <th style="min-width: 150px;">Action</th>
                                     </tr>
                                 </thead>
                                 <tbody>
                                     <!-- Dynamic Rows -->
                                 </tbody>
                             </table>
                         </div>
                     </div>

                     <!-- Add Content Form Section -->
                     <div id="addContentSection" class="d-none">
                         <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center mb-3 gap-2">
                             <h4 class="fw-bold text-dark mb-0">Add New Content</h4>
                             <button id="btnBackToList" class="btn btn-secondary">
                                 <i class="bi bi-arrow-left"></i> Back to List
                             </button>
                         </div>

                         <form id="formAddContent" class="p-3 bg-white border rounded shadow-sm">
                             <!-- Category -->
                             <div class="mb-3">
                                 <label for="newCategory" class="form-label">Category <span class="text-danger">*</span></label>
                                 <select id="newCategory" class="form-select" required>
                                     <option value="" disabled selected>Select Category</option>
                                     <option value="Infrastructure">🖧 Infrastructure</option>
                                     <option value="Development">💻 Development</option>
                                     <!-- <option value="Other">❓ Other</option> -->
                                 </select>
                             </div>

                             <!-- Content -->
                             <div class="mb-3">
                                 <label for="contentBody" class="form-label">Content<span class="text-danger">*</span></label>
                                 <textarea id="contentBody" class="form-control" rows="5" placeholder="Write your content here..."></textarea>
                             </div>

                                     <!-- Level (NEW) -->
        <div class="mb-3">
            <label for="contentLevel" class="form-label">Level <span class="text-danger">*</span></label>
            <select id="contentLevel" class="form-select" required>
                <option value="" disabled selected>Select Level</option>
                <option value="Low">Low</option>
                <option value="Medium">Medium</option>
                <option value="High">High</option>
            </select>
        </div>

                             <div class="d-flex justify-content-end">
                                 <button type="submit" class="btn btn-primary">
                                     <i class="bi bi-save"></i> Save Content
                                 </button>
                             </div>
                         </form>
                     </div>

                 </div>
             </div>

             <!-- Footer -->
<div class="modal-footer bg-light d-flex justify-content-start">
    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
</div>

         </div>
     </div>
 </div>

<!-- Leveling Modal with Tabs -->
<div class="modal fade" id="levelingModal" tabindex="-1" aria-labelledby="levelingModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered">
    <div class="modal-content shadow-lg border-0 rounded-4">

      <!-- Header -->
      <div class="modal-header bg-primary text-white rounded-top-4">
        <h5 class="modal-title fw-semibold" id="levelingModalLabel">Leveling Details</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>

      <!-- Body with Tabs -->
      <div class="modal-body">
        <ul class="nav nav-tabs mb-3" id="levelingTab" role="tablist">
          <li class="nav-item" role="presentation">
            <button class="nav-link active" id="leveling-form-tab" data-bs-toggle="tab" data-bs-target="#levelingFormTab" type="button" role="tab" aria-controls="levelingFormTab" aria-selected="true">
              Leveling Form
            </button>
          </li>
          <li class="nav-item" role="presentation">
            <button class="nav-link" id="pending-requests-tab" data-bs-toggle="tab" data-bs-target="#pendingRequestsTab" type="button" role="tab" aria-controls="pendingRequestsTab" aria-selected="false">
              Pending Requests
            </button>
          </li>
        </ul>

        <div class="tab-content" id="levelingTabContent">
          <!-- Leveling Form Tab -->
          <div class="tab-pane fade show active" id="levelingFormTab" role="tabpanel" aria-labelledby="leveling-form-tab">
            <form id="formLeveling">
              <input type="hidden" id="empIdLeveling">

              <div class="mb-3">
                <label class="form-label fw-semibold">Your Current Tier</label>
                <input type="text" class="form-control" id="currentLevel" readonly>
              </div>

              <div class="mb-3">
                <label class="form-label fw-semibold">New Tier</label>
                <select class="form-select" id="nextLevel" required>
                  <option value="" disabled selected>Select desired tier</option>
                  <option value="Tier 0">Super Admin</option>
                  <option value="Tier 1">Associate</option>
                  <option value="Tier 2">Specialist</option>
                </select>
              </div>

              <div class="mb-3">
                <label class="form-label fw-semibold">Remarks</label>
                <textarea class="form-control" id="remarks" rows="3" placeholder="Enter remarks..."></textarea>
              </div>
            </form>
          </div>

          <!-- Pending Requests Tab -->
          <div class="tab-pane fade" id="pendingRequestsTab" role="tabpanel" aria-labelledby="pending-requests-tab">
            <div class="alert alert-info">
              No pending requests yet.
            </div>
            <!-- You can dynamically populate this table with pending requests -->
            <table class="table table-striped table-hover">
              <thead>
                <tr>
                  <th>#</th>
                  <th>Employee Name</th>
                  <th>Requested Tier</th>
                  <th>Remarks</th>
                  <th>Status</th>
                  <th class="text-center">Actions</th>
                </tr>
              </thead>
              <tbody id="pendingRequestsBody">
                <!-- Dynamic rows go here -->
              </tbody>
            </table>
          </div>
        </div>
      </div>

      <!-- Footer -->
      <div class="modal-footer bg-light rounded-bottom-4">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
        <button type="button" id="btnSaveLeveling" class="btn btn-primary">
          <i class="bi bi-save me-1"></i> Save Level
        </button>
      </div>

    </div>
  </div>
</div>


 <script>
     // Logout button handler
     document.getElementById("logoutBtn").addEventListener("click", function() {
         localStorage.clear();
         location.replace("/it-ticketing/login.php");
     });
 </script>