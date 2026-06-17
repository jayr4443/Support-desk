<?php
$page = $_GET['page'] ?? 'dashboard'; // current page
?>

<aside class="sidebar text-center p-3" id="sidebar">
    <div class="profile mb-4">
        <img id="profilePreview"
            alt="Profile Picture"
            class="rounded-circle mb-2"
            width="180" height="150">

        <form id="uploadProfileForm" action="upload_profile.php" method="post">
            <input type="file" name="profile_image" id="profileImage" class="d-none">
            <button type="button" id="btn_upload_profile" class="btn btn-sm btn-outline-primary mt-2">
                <i class="bi bi-upload"></i>
            </button>
        </form>


        <h5 class="fw-bold mb-0 mt-2 profile_name" style="color: white;"></h5>
        <h7 class="fw-bold mb-0 mt-2 profile_position" style="color: white;"></h7>
        <br>
        <h7 class="fw-bold mb-0 mt-2 level_access" style="color: white;"></h7>

    </div>
    <!-- profile block remains unchanged -->
    <a href="structure.php?page=announcement.view"
        class="<?= $page === 'announcement.view' ? 'active' : '' ?>" style="color: white;">
        <i class="bi bi-megaphone me-2"></i> Announcement
    </a>
    <a id="menuDashboard" href="structure.php?page=dashboard.view"
        class="<?= $page === 'dashboard.view' ? 'active' : '' ?>" style="color: white;">
        <i class="bi bi-speedometer2 me-2"></i> Dashboard
    </a>
    <a href="structure.php?page=tickets.view"
        class="<?= $page === 'tickets.view' ? 'active' : '' ?>" style="color: white;">
        <i class="bi bi-ticket-detailed me-2"></i> Tickets
    </a>
    <a href="structure.php?page=knowledge_base.view"
        class="<?= $page === 'knowledge_base.view' ? 'active' : '' ?>" style="color: white;">
        <i class="bi bi-book me-2"></i> Knowledge Base
    </a>
    <a href="structure.php?page=history.view"
        class="<?= $page === 'history.view' ? 'active' : '' ?>" style="color: white;">
        <i class="bi bi-gear me-2"></i> History
    </a>
    <a href="structure.php?page=downloadables.view"
        class="<?= $page === 'downloadables.view' ? 'active' : '' ?>" style="color: white;">
        <i class="bi bi-file-earmark-richtext me-2"></i> Documents
    </a>
</aside>

<script>
    document.addEventListener("DOMContentLoaded", function() {
        const allowedDashboardTiers = ["TIER 0", "TIER 3", "TIER 4"];
        const tierLevel = (localStorage.getItem("tier_level") || "").trim().toUpperCase();
        const canUseDashboard = allowedDashboardTiers.includes(tierLevel);

        const dashboardMenu = document.getElementById("menuDashboard");
        if (dashboardMenu && !canUseDashboard) {
            dashboardMenu.style.display = "none";
        }

        const params = new URLSearchParams(window.location.search);
        const currentPage = (params.get("page") || "").trim().toLowerCase();

        if (!canUseDashboard && currentPage === "dashboard.view") {
            window.location.replace("structure.php?page=tickets.view");
        }
    });
</script>