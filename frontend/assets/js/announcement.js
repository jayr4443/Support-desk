$(function () {
  $(document).ready(function () {
    let ajax = new AjaxManager("backend/announcement/");

    let announcements = [];
    let editingId = null;

    // Replace the static modal initialization
    // const announcementModal = new bootstrap.Modal(
    //   document.getElementById("announcementModal")
    // );

    // Add this helper function instead
    function showAnnouncementModal() {
      const modalEl = document.getElementById("announcementModal");
      const modal = bootstrap.Modal.getOrCreateInstance(modalEl);
      modal.show();
    }

    function showAnnouncementHistoryModal() {
      const modalEl = document.getElementById("announcementHistoryModal");
      const modal = bootstrap.Modal.getOrCreateInstance(modalEl);
      modal.show();
    }

    function normalizeText(value) {
      return (value ?? "").toString().trim();
    }

    function normalizeDate(value) {
      const str = normalizeText(value);
      return str ? str.slice(0, 10) : "";
    }

    function getTodayLocalISODate() {
      const d = new Date();
      d.setMinutes(d.getMinutes() - d.getTimezoneOffset());
      return d.toISOString().slice(0, 10);
    }

    function splitAnnouncementsByValidity(list) {
      const today = getTodayLocalISODate();
      const active = [];
      const history = [];

      (list || []).forEach((a) => {
        const validityRaw = a?.validity_date || a?.validityDate || "";
        const validity = normalizeDate(validityRaw);

        // If validity date is today (or earlier), move to history.
        if (validity && validity <= today) history.push(a);
        else active.push(a);
      });

      return { active, history };
    }

    function applyTierVisibility() {
      const tierLevel = localStorage.getItem("tier_level") || "USER";
      if (tierLevel === "USER") {
        $(".edit-btn, .delete-btn").hide();
        $("#addAnnouncementBtn").hide();
      } else {
        $("#addAnnouncementBtn").show();
      }
    }

    function getAnnouncementBadgeClass(type) {
      const normalized = (type || "").toString().trim().toLowerCase();
      const map = {
        "new feature": "badge-new-feature",
        update: "badge-update",
        maintenance: "badge-maintenance",
        important: "badge-important",
        memo: "badge-memo",
      };

      return map[normalized] || "badge-default";
    }

    function selectDefaultAnnouncementTab(containers) {
      const priority = [
        { key: "important", tabId: "#important-tab" },
        { key: "maintenance", tabId: "#maintenance-tab" },
        { key: "memo", tabId: "#memo-tab" },
      ];

      // If current active tab has data, keep it.
      const currentActiveTab = $("#announcementTypeTabs .nav-link.active").attr("id") || "";
      const currentKey = currentActiveTab.replace("-tab", "");
      if (containers[currentKey] && containers[currentKey].children(".announcement-card").length > 0) {
        return;
      }

      // Otherwise switch by priority: Important -> Maintenance -> Memo.
      for (const item of priority) {
        const $container = containers[item.key];
        if ($container && $container.children(".announcement-card").length > 0) {
          $(item.tabId).trigger("click");
          return;
        }
      }

      // Fallback to Important tab when all are empty.
      $("#important-tab").trigger("click");
    }

    function buildAnnouncementCard(announcement) {
      const formattedDate = new Date(announcement.date).toLocaleDateString(
        "en-US",
        { year: "numeric", month: "long", day: "numeric" }
      );

      const validityRaw = announcement.validity_date || announcement.validityDate || "";
      const formattedValidityDate = validityRaw
        ? new Date(validityRaw).toLocaleDateString("en-US", {
            year: "numeric",
            month: "long",
            day: "numeric",
          })
        : "";

      const badgeClass = getAnnouncementBadgeClass(announcement.type);

      return $(`
      <div class="announcement-card fade-in" data-id="${announcement.id}" data-type="${announcement.type}">
        
        <div class="announcement-header">
          <div class="announcement-date">Date Announced: ${formattedDate}</div>
          <span class="announcement-badge ${badgeClass}">${announcement.type}</span>
        </div>

        <div class="announcement-title">${announcement.title}</div>

        <div class="announcement-content">
          ${announcement.content}
        </div>

        <div class="announcement-footer">
          <div class="card-actions">
            <button class="btn btn-primary-reversed edit-btn" data-id="${announcement.id}" data-title="${announcement.title}" data-content="${announcement.content}" data-type="${announcement.type}" data-date="${announcement.date}" data-validity="${validityRaw}">✏️ Edit</button>
            <button class="btn delete-btn" data-id="${announcement.id}">🗑 Delete</button>
          </div>
          ${formattedValidityDate ? `<div class="announcement-validity">Valid until: ${formattedValidityDate}</div>` : ``}
        </div>
      </div>
    `);
    }

    // Set today's date as default
    $("#announcementDate").val(new Date().toISOString().split("T")[0]);

    function updateAnnouncementCharCount() {
      const $content = $("#announcementContentInput");
      const $counter = $("#announcementCharCount");
      if (!$content.length || !$counter.length) return;

      const max = parseInt($content.attr("maxlength"), 10) || 0;
      const used = ($content.val() || "").length;
      const left = Math.max(0, max - used);

      $counter.text(`Characters left: ${left}`);
    }

    // Live update
    $("#announcementContentInput").on("input", updateAnnouncementCharCount);

    // Ensure correct value whenever modal is shown
    $("#announcementModal").on("shown.bs.modal", updateAnnouncementCharCount);

    // Initial value 
    updateAnnouncementCharCount();

    // Load sample data
    loadAnnouncement();

    function loadAnnouncement() {
      ajax.get(
        "function_announcement.php",
        { action: "getAnnouncements" },
        function (response) {
          if (response.status === "success") {
            announcements = response.data;
            renderAnnouncements();

            const historyModalEl = document.getElementById(
              "announcementHistoryModal"
            );
            if (historyModalEl && historyModalEl.classList.contains("show")) {
              renderHistoryAnnouncements();
            }
          } else {
            console.error("Error loading announcements:", response.message);
          }
        },
        function (xhr, status, error) {
          console.error("AJAX error:", error);
        }
      );
    }

    function renderAnnouncements() {
      const containers = {
        important: $("#announcementsImportantContainer"),
        maintenance: $("#announcementsMaintenanceContainer"),
        memo: $("#announcementsMemoContainer"),
      };

      Object.values(containers).forEach(($c) => $c.empty());

      const { active } = splitAnnouncementsByValidity(announcements);

      if (active.length === 0) {
        $("#emptyState").show();
        return;
      } else {
        $("#emptyState").hide();
      }

      // Sort announcements by date descending
      active.sort((a, b) => new Date(b.date) - new Date(a.date));

      active.forEach(function (announcement) {
        const typeKey = (announcement.type || "").toString().trim().toLowerCase();
        const target = containers[typeKey] || containers.memo;
        target.append(buildAnnouncementCard(announcement));
      });

      Object.values(containers).forEach(($c) => {
        if ($c.children().length === 0) {
          $c.append('<div class="text-center text-muted py-4 fw-bold announcement-empty-message">No announcements yet.</div>');
        }
      });

      selectDefaultAnnouncementTab(containers);

      applyTierVisibility();
    }

    function renderHistoryAnnouncements() {
      const containers = {
        important: $("#announcementHistoryImportantContainer"),
        maintenance: $("#announcementHistoryMaintenanceContainer"),
        memo: $("#announcementHistoryMemoContainer"),
      };

      Object.values(containers).forEach(($c) => $c.empty());

      const { history } = splitAnnouncementsByValidity(announcements);

      if (history.length === 0) {
        $("#historyEmptyState").show();
        return;
      }

      $("#historyEmptyState").hide();

      history.sort((a, b) => new Date(b.date) - new Date(a.date));
      history.forEach(function (announcement) {
        const typeKey = (announcement.type || "").toString().trim().toLowerCase();
        const target = containers[typeKey] || containers.memo;
        target.append(buildAnnouncementCard(announcement));
      });

      Object.values(containers).forEach(($c) => {
        if ($c.children().length === 0) {
          $c.append('<div class="text-center text-muted py-4 announcement-empty-message">No history announcements for this type yet.</div>');
        }
      });

      applyTierVisibility();
    }

    $("#historyBtn").click(() => {
      renderHistoryAnnouncements();
      $("#history-important-tab").trigger("click");
      showAnnouncementHistoryModal();
    });

    // Attachment Button
    $(document).on("click", "#attachImgBtn", function(e)
    {
      console.log("Attachment button clicked");
      e.preventDefault();
      $("#announcementInput").trigger("click");
    })

    $(document).on("change", "#announcementInput", function(e)
    {
      const file = this.files && this.files[0];
      if(!file) return;
      $("#announcementContentInput").val(prev => prev + `\n[Attached Image: ${file.name}]\n`);
      console.log("Selected file:", file);
    })

    // Save announcement
    $("#saveBtn").click(() => {
      const title = $("#announcementTitleInput").val().trim();
      const content = $("#announcementContentInput").val().trim();
      const type = $("#announcementType").val();
      const date = $("#announcementDate").val();
      const validityDate = $("#validityDate").val();

      if (!title || !content || !type || !date || !validityDate) {
        // alert("Please fill in all required fields");
        toastFire("Please fill in all required fields", "warning")
        return;
      }

      // If editing and nothing changed, don't submit (prevents form reset to defaults)
      if (editingId !== null) {
        const current = announcements.find(
          (a) => parseInt(a.id, 10) === editingId || a.id === editingId
        );

        if (
          current &&
          normalizeText(current.title) === title &&
          normalizeText(current.content) === content &&
          normalizeText(current.type) === type &&
          normalizeDate(current.date) === normalizeDate(date) &&
          normalizeDate(current.validity_date || current.validityDate) === normalizeDate(validityDate)
        ) {
          toastFire("No changes to save", "info");
          return;
        }
      }

      const action = editingId ? "updateAnnouncement" : "createAnnouncement";
      const data = { action, title, content, type, date, validity_date: validityDate };

      if (editingId) data.id = editingId;
      else data.created_by = localStorage.getItem("employee_name") || "System";

      ajax.post(
        "function_announcement.php",
        data,
        function (response) {
          if (response.status === "success") {
            if (editingId) {
              // Update local array
              const index = announcements.findIndex((a) => a.id === editingId);
              announcements[index] = {
                ...announcements[index],
                id: editingId,
                title,
                content,
                type,
                date,
                validity_date: validityDate,
              };
            } else {
              // Add new
              announcements.push({
                id: response.id,
                title,
                content,
                type,
                date,
                validity_date: validityDate,
              });
              toastFire("Announcement created", "success");
            }
            renderAnnouncements();
            loadAnnouncement();

            $("#announcementForm")[0].reset();
            editingId = null;
            updateAnnouncementCharCount();
          } else {
            toastFire("Error: " + response.message, "error");
          }
        },
        function (xhr, status, error) {
          console.error(error);
          toastFire("An unexpected error occurred.", "error");
        }
      );
    });

    // Add new announcement
    $("#addAnnouncementBtn").click(() => {
      editingId = null;
      $("#announcementForm")[0].reset();
      $("#announcementDate").val(new Date().toISOString().split("T")[0]);
      $("#announcementModalLabel").text("Add Announcement");
      updateAnnouncementCharCount();
      showAnnouncementModal(); // <-- use this
    });

    // Edit announcement
    $(document).on("click", ".edit-btn", function () {
      console.log("Edit button clicked");
      const id = parseInt($(this).data("id"));
      const title = $(this).data("title");
      const content = $(this).data("content");
      const type = $(this).data("type");
      const date = $(this).data("date");
      const validityDate = $(this).data("validity");

      const historyModalEl = document.getElementById("announcementHistoryModal");
      const historyModal = historyModalEl
        ? bootstrap.Modal.getInstance(historyModalEl)
        : null;
      if (historyModal) historyModal.hide();

      editingId = id;
      $("#announcementModalLabel").text("Edit Announcement");
      $("#announcementTitleInput").val(title);
      $("#announcementContentInput").val(content);
      $("#announcementType").val(type);
      $("#announcementDate").val(date);
      $("#validityDate").val(validityDate);

      updateAnnouncementCharCount();

      showAnnouncementModal(); // <-- this fixes Edit modal
    });

    // Delete announcement
    $(document).on("click", ".delete-btn", function () {
      const id = parseInt($(this).data("id"));

      const doDelete = () => {
        ajax.post(
          "function_announcement.php",
          { action: "deleteAnnouncement", id },
          function (response) {
            if (response.status === "success") {
              announcements = announcements.filter((a) => a.id !== id);
              renderAnnouncements();
              loadAnnouncement(); //added to refresh after delete
              toastFire("Announcement deleted", "success");
            } else {
              alert("Error: " + response.message);
            }
          },
          function (xhr, status, error) {
            console.error(error);
            alert("An unexpected error occurred.");
          }
        );
      };

      if (typeof window.confirmFire === "function") {
        window
          .confirmFire({
            title: "Delete Announcement?",
            text: "Are you sure you want to delete this announcement?",
            icon: "warning",
            confirmButtonText: "🗑 Delete",
            cancelButtonText: "Cancel",
          })
          .then((result) => {
            if (!result.isConfirmed) return;
            doDelete();
          });
        return;
      }

      if (!confirm("Are you sure you want to delete this announcement?")) return;
      doDelete();
    });
  });
});
