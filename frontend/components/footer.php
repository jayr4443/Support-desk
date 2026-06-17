

<!-- Floating Create Ticket Button (Visible on ALL Pages) -->
<button 
    id="floatingCreateBtn"
    class="btn btn-primary shadow-lg"
    data-bs-toggle="offcanvas"
    data-bs-target="#createTicketForm">
    <i class="bi bi-plus-lg"></i>
</button>

<!-- Drawer Form -->
<div class="offcanvas offcanvas-end drawer-form sidebar-surface" tabindex="-1" id="createTicketForm" style="width: 500px;">

  <div class="offcanvas-header border-bottom sidebar-surface-section">
        <h5 class="offcanvas-title">📝 Create Ticket</h5>
        <button type="button" class="btn-close" data-bs-dismiss="offcanvas"></button>
    </div>

    <div class="offcanvas-body sidebar-surface-section">

        <!-- Employee Name -->
        <div class="mb-3">
            <label for="txt_employee_name" class="form-label">Name: <span class="text-danger">*</span></label>
            <input type="text" name="subject" id="txt_employee_name" class="form-control" required>
        </div>

        <input type="hidden" id="hidden_empid" name="empid">
        <input type="hidden" id="hidden_emp_email" name="emp_email">

        <!-- Category -->
        <div class="mb-3">
            <label for="ticketCategory" class="form-label">Type of support: <span class="text-danger">*</span></label>
            <select name="category" id="ticketCategory" class="form-select" required>
                <option value="" disabled selected>Select Category</option>
                <option value="Infrastructure">🖧 Infrastructure</option>
                <option value="Development">💻 Development</option>
                <!-- <option value="Others">❓ Others</option> -->
            </select>
        </div>

        <!-- Content -->
        <div class="mb-3" id="contentWrapper">
            <label for="ticketContent" class="form-label">Issue type: <span class="text-danger">*</span></label>
            <select name="ticketContent" id="ticketContent" class="form-select" required></select>
        </div>

<!-- Support Issue -->
<div class="mb-3" id="ticketSupportIssueWrapper">
    <label for="ticketSupportIssue" class="form-label">
        Support Issue: <span class="text-danger">*</span>
    </label>
    <input type="text" name="title" id="ticketSupportIssue" class="form-control" required>
</div>

        <!-- Description -->
        <div class="mb-3">
            <label for="ticketAdditionalInformation" class="form-label">Details: <span class="text-danger">*</span></label>
          <textarea name="description" id="ticketAdditionalInformation" class="form-control" rows="4" maxlength="1000" required></textarea>
          <small id="ticketCharCount" class="text-muted me-auto">Characters left: </small>

        </div>

        <!-- Priority -->
        <!-- <div class="mb-3">
            <label for="ticketPriority" class="form-label">Priority <span class="text-danger">*</span></label>
            <select name="priority" id="ticketPriority" class="form-select" required>
                <option value="">Select Priority</option>
                <option value="Low">Low</option>
                <option value="Medium">Medium</option>
                <option value="High">High</option>
                <option value="Critical">Critical</option>
            </select>
        </div> -->

        <!-- File Upload -->
        <div class="mb-3">
            <label for="ticketFile" class="form-label">Attachment / Reference File</label>
            <input type="file" name="attachment" id="ticketFile" class="form-control">
        </div>

        <!-- CAPTCHA (hidden unless category = Other) -->
<!-- <div class="mb-3" id="captchaWrapper" style="display:none;">
    <label class="form-label">Verification (Required for Others Category)</label>
    <div class="input-group">
        <span class="input-group-text" id="generatedCaptcha">?</span>
        <input type="text" class="form-control" id="captchaInput" placeholder="Enter the number" />
    </div>
</div> -->

<div id="captchaWrapper" style="display:none;">
  <div id="captchaBox" style="border:1px solid #ccc;padding:12px;width:260px;border-radius:6px;">
    
    <label style="display:flex;align-items:center;gap:10px;cursor:pointer;">
      <input type="checkbox" id="robotCheck">
      <span id="captchaLabel">I'm not a robot</span>
    </label>

    <div id="captchaLoading" style="display:none;font-size:12px;color:gray;margin-top:8px;">
      Verifying...
    </div>

  </div>
</div>

    </div>

    <!-- NEW FIXED FOOTER -->
    <div class="offcanvas-footer border-top p-3 d-flex justify-content-end gap-2 sidebar-surface-section">
        <button type="button" class="btn btn-danger border" data-bs-dismiss="offcanvas">Cancel</button>
        <button type="submit" class="btn btn-success" id="btn_submit_ticket">Submit Ticket</button>
    </div>

</div>

<!-- Others Limit Suggestion Modal -->
<div class="modal fade" id="othersSuggestionModal" tabindex="-1" aria-labelledby="othersSuggestionModalLabel" aria-hidden="true" data-bs-backdrop="static" data-bs-keyboard="false">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content border-0 shadow-lg rounded-4">
      <div class="modal-header bg-warning">
        <h5 class="modal-title" id="othersSuggestionModalLabel">Issue Type Suggestions</h5>
      </div>
      <div class="modal-body">
        <div class="d-flex gap-3">
          <div style="font-size:22px; line-height:1;">⚠️</div>
          <div>
            <div id="othersSuggestionMessage" class="mb-2"></div>
            <div id="othersSuggestionList" class="mt-2"></div>
          </div>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" id="othersSuggestionCloseBtn">Close</button>
        <button type="button" class="btn btn-primary" id="othersSuggestionAcknowledgeBtn">Continue</button>
      </div>
    </div>
  </div>
</div>

<!-- Footer -->
<footer class="footer py-4 mt-4 text-light">
  <div class="container text-center">

    <!-- Logo / Brand -->
    <div class="mb-3">
      <h5 class="fw-bold mb-0" style="letter-spacing: 1px;">CBK IT Ticketing System</h5>
      <small class="text-secondary">© 2026 • All Rights Reserved</small>
    </div>

    <!-- Quick Links -->
    <div class="mb-3">
      <a href="http://127.0.0.1/it-ticketing/structure.php?page=tickets.view" 
         class="footer-link me-3">
        🎫 Ticket
      </a>
      <a href="about.php" target="_blank" class="footer-link">
        ℹ️ About
      </a>
      <a href="faqs.php" target="_blank" class="footer-link">
        ❓ FAQs
      </a>
    </div>

    <!-- Contact Section -->
    <div class="mb-3">
      <span class="fw-semibold">📧 Contact us:</span>
      <a href="mailto:ITTEAM@cobankiat.com.ph" class="footer-link ms-1">
        ITTEAM@cobankiat.com.ph
      </a>
    </div>

    <!-- Motto -->
    <div>
      <small class="fst-italic text-secondary">
        “Providing seamless IT support with care and dedication.”
      </small>
    </div>

  </div>
</footer>

<!-- Footer CSS -->
<style>
  footer.footer {
    font-size: 15px;
    background: linear-gradient(135deg, #2b3a4c, #364555);
    border-top: 3px solid #1b263b;
  }

  .footer-link {
    color: #e0e1dd;
    text-decoration: none;
    transition: color 0.3s ease, transform 0.2s ease;
    font-weight: 500;
  }

  .footer-link:hover {
    color: #00b4d8;
    text-decoration: none;
    transform: translateY(-2px);
  }

  @media (max-width: 576px) {
    footer.footer .mb-3 {
      margin-bottom: 1rem !important;
    }
  }
</style>

<script>
    document.addEventListener("DOMContentLoaded", () => {
        const mobileToggle = document.getElementById("mobileToggle");
        const sidebar = document.getElementById("sidebar");
        const content = document.getElementById("content");
        const navbar = document.getElementById("navbar");

        // Toggle Sidebar
        mobileToggle.addEventListener("click", () => {
            const isActive = sidebar.classList.toggle("active");
            content.classList.toggle("expanded", isActive);
            navbar.classList.toggle("expanded", isActive);
            document.body.classList.toggle("no-scroll", isActive);
        });

        // Auto-close sidebar when clicking outside (mobile/tablet)
        document.addEventListener("click", (e) => {
            const isClickInsideSidebar = sidebar.contains(e.target);
            const isClickToggle = mobileToggle.contains(e.target);

            if (window.innerWidth <= 992 && !isClickInsideSidebar && !isClickToggle && sidebar.classList.contains("active")) {
                sidebar.classList.remove("active");
                content.classList.remove("expanded");
                navbar.classList.remove("expanded");
                document.body.classList.remove("no-scroll");
            }
        });

        // Auto-reset layout when resizing back to desktop
        window.addEventListener("resize", () => {
            if (window.innerWidth > 992) {
                sidebar.classList.remove("active");
                content.classList.remove("expanded");
                navbar.classList.remove("expanded");
                document.body.classList.remove("no-scroll");
            }
        });
    });

    document.addEventListener("DOMContentLoaded", function () {
    const floatingBtn = document.getElementById("floatingCreateBtn");
    const offcanvasEl = document.getElementById("createTicketForm");

    if (!floatingBtn || !offcanvasEl) return;

    offcanvasEl.addEventListener("show.bs.offcanvas", () => {
        floatingBtn.style.display = "none";
    });

    offcanvasEl.addEventListener("hidden.bs.offcanvas", () => {
        floatingBtn.style.display = "flex";
    });

    let access = localStorage.getItem("tier_level");
    console.log(access)

    if (access == 'USER'){
        document.getElementById("txt_employee_name").parentElement.style.display = "none";
    }

});
</script>
<!-- JS Libraries -->
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

<!-- SweetAlert2 JS -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<!-- Your global toast file -->
<script src="frontend/assets/js/toast.js"></script>
<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://code.jquery.com/ui/1.13.2/jquery-ui.min.js"></script>
<!-- jQuery UI JS -->
<!-- <script src="https://code.jquery.com/ui/1.13.2/jquery-ui.min.js"></script> -->
<!-- Select2 JS -->
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

<!-- Custom Scripts -->
<script src="service/ajax_manager.js"></script>
<!-- PROFILE -->
<script src="frontend/assets/js/user_js/upload_profile.js"></script>
<script src="frontend/assets/js/maintenance_js/content.js"></script>
<script src="frontend/assets/js/maintenance_js/leveling.js"></script>

<!-- COUNT DASHBOARD -->
<script src="frontend/assets/js/dashboard_js/global_filter_count.js"></script>
<script src="frontend/assets/js/dashboard_js/dashoard_count.js"></script>
<script src="frontend/assets/js/dashboard_js/support_count.js"></script>
<script src="frontend/assets/js/dashboard_js/department_count.js"></script>
<script src="frontend/assets/js/dashboard_js/client_count.js"></script>
<script src="frontend/assets/js/dashboard_js/category_count.js"></script>
<script src="frontend/assets/js/dashboard_js/content_count.js"></script>
<script src="frontend/assets/js/dashboard_js/monthly_graph.js"></script>
<!-- <script src="frontend/assets/js/dashboard_js/details_tickets.js"></script> -->

<!-- TICKET -->
<script src="frontend/assets/js/ticket_js/create_ticket.js"></script>
<script src="frontend/assets/js/ticket_js/ticket_list.js"></script>
<script src="frontend/assets/js/modalHelpers.js"></script>
<script src="frontend/assets/js/announcement.js"></script>
<script src="frontend/assets/js/downloadables.js"></script>
<script src="frontend/assets/js/main.js"></script>

<!-- KNOWLEDGE BASE -->
<script src="frontend/assets/js/table/knowledge_history.js"></script>
<!-- 🎨 Load Theme System -->
<script src="frontend/css/theme/theme.js"></script>
<script>
    document.addEventListener("DOMContentLoaded", () => {
        const savedTheme = localStorage.getItem("theme_type") || "default";
        applyTheme(savedTheme);
    });
</script>
<!-- HTML EDITOR -->
<script src="https://cdn.jsdelivr.net/npm/tinymce@6.8.3/tinymce.min.js"></script>
<!-- <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script> -->

</body>

</html>