$(function () {
  let ajax = new AjaxManager("backend/tickets/");
  let fullName = localStorage.getItem("employee_name");
  let action_by = formatName(fullName);
  let ticketId = null;
  const pageParam = new URLSearchParams(window.location.search).get("page") || "";
  const isTicketsPage = pageParam.toLowerCase() === "tickets.view";
  const ticketLiveRefreshMs = 8000;
  let ticketLiveRefreshTimer = null;
  let lastTicketsSignature = "";

  function setTicketId(el) {
    ticketId = $(el).data("id");
  }

  function hasOpenTicketOverlay() {
    return $(".modal.show, .offcanvas.show").length > 0;
  }

  function startTicketLiveRefresh() {
    if (!isTicketsPage || ticketLiveRefreshTimer) return;

    ticketLiveRefreshTimer = window.setInterval(() => {
      if (document.hidden || hasOpenTicketOverlay()) return;
      if (typeof loadTickets === "function") {
        loadTickets();
      }
    }, ticketLiveRefreshMs);

    document.addEventListener("visibilitychange", () => {
      if (!document.hidden && isTicketsPage && !hasOpenTicketOverlay() && typeof loadTickets === "function") {
        loadTickets();
      }
    });

    window.addEventListener("focus", () => {
      if (isTicketsPage && !hasOpenTicketOverlay() && typeof loadTickets === "function") {
        loadTickets();
      }
    });
  }

  function formatDateTime(datetimeStr) {
    if (!datetimeStr) return "";

    let date = new Date(datetimeStr);
    if (isNaN(date)) return datetimeStr; // fallback if invalid

    let options = {
      year: "numeric",
      month: "short",
      day: "2-digit",
      hour: "numeric",
      minute: "2-digit",
      hour12: true, // ✅ converts to AM/PM
    };

    return date.toLocaleString("en-US", options);
  }

  function setBadge(type, value) {
    let $el =
      type === "priority"
        ? $("#modal_priority")
        : type === "status"
          ? $("#modal_status")
          : null;
    if (!$el) return;

    $el.removeClass(
      "bg-success bg-primary bg-primary-stat bg-warning bg-danger bg-secondary text-dark text-white",
    );

    let val = (value || "").toLowerCase();

    let badges = {
      priority: {
        low: { class: "bg-success text-white", text: "Low" },
        medium: { class: "bg-warning text-dark", text: "Medium" },
        high: { class: "bg-danger text-white", text: "High" },
        // critical: { class: "bg-danger text-white", text: "Critical" },
        default: { class: "bg-secondary text-white", text: "Unclassified" },
      },
      status: {
        open: { class: "bg-danger text-white", text: "Open" },
        "in progress": { class: "bg-primary-stat text-white", text: "In Progress" },
        pending: { class: "bg-warning text-dark", text: "Pending" },
        resolved: { class: "bg-success text-white", text: "Resolved" },
        default: { class: "bg-secondary text-white", text: "Unclassified" },
      },
    };

    let badge = badges[type][val] || badges[type].default;
    $el.addClass(badge.class).text(badge.text);
  }

  // Initialize select2
  function initSelect2($el) {
    $el.select2({
      placeholder: "🔍 Select employee...",
      allowClear: true,
      dropdownParent: $("#ticketModal"),
      width: "100%",
    });
  }

  $(document).ready(() => initSelect2($("#modal_assign")));

  function populateEscalateEmployees() {
    ajax.post(
      "function_ticket_list.php",
      { action: "getEmployeeEscalate" },
      (resp) => {
        let $select = $("#modal_assign");
        if (resp.status_code === 200 && Array.isArray(resp.data)) {
          $select
            .empty()
            .append('<option value="">🔍 Select employee...</option>');
          resp.data.forEach((emp) => {
            let option = new Option(emp.fullname, emp.empid);
            $(option).attr("data-tier", emp.tier_level);
            $(option).attr("data-email", emp.email);
            $select.append(option);
          });
          initSelect2($select);
        } else {
          window.toastFire(
            `Failed to load employees: ${resp.status_msg}`,
            "error",
          );
        }
      },
    );
  }

  function formatName(fullname) {
    if (!fullname) return "";

    let parts = fullname.trim().split(" ");

    if (parts.length < 2) return fullname; // just a single name

    // List of common suffixes
    const suffixes = ["I", "II", "III", "IV", "V", "Jr", "Sr"];

    let suffix = "";
    let lastName = parts[parts.length - 1];
    let middleInitial = "";

    // Check if the last part is a suffix
    if (suffixes.includes(lastName)) {
      suffix = lastName; // save suffix
      lastName = parts[parts.length - 2]; // last name is now second-to-last
      if (parts.length > 2) {
        middleInitial = parts[parts.length - 3].charAt(0) + ".";
      }
      var firstParts = parts.slice(0, parts.length - 3).join(" ");
    } else {
      if (parts.length > 2) {
        middleInitial = parts[parts.length - 2].charAt(0) + ".";
      }
      var firstParts = parts.slice(0, parts.length - 2).join(" ");
    }

    let formattedName = `${firstParts} ${middleInitial} ${lastName}`.trim();
    if (suffix) formattedName += " " + suffix;

    return formattedName;
  }

  function timeAgo(datetime) {
    if (!datetime) return null;

    const now = new Date();
    const target = new Date(datetime);

    let diff = (now - target) / 1000; // seconds
    let isFuture = diff < 0;
    diff = Math.abs(diff); // work with positive number

    if (diff < 1) return "Just now";

    const seconds = diff;
    const minutes = diff / 60;
    const hours = minutes / 60;
    const days = hours / 24;

    let formatted;

    if (seconds < 60) {
      formatted = `${Math.floor(seconds)} sec${
        Math.floor(seconds) > 1 ? "s" : ""
      }`;
    } else if (minutes < 60) {
      formatted = `${Math.floor(minutes)} min${
        Math.floor(minutes) > 1 ? "s" : ""
      }`;
    } else if (hours < 24) {
      formatted = `${Math.floor(hours)} hr${Math.floor(hours) > 1 ? "s" : ""}`;
    } else if (days < 30) {
      formatted = `${Math.floor(days)} day${Math.floor(days) > 1 ? "s" : ""}`;
    } else {
      // fallback to full readable date
      return target.toLocaleString("en-US", {
        year: "numeric",
        month: "short",
        day: "numeric",
        hour: "2-digit",
        minute: "2-digit",
      });
    }

    return isFuture ? `in ${formatted}` : `${formatted} ago`;
  }

  function escapeHtml(value) {
    return String(value ?? "")
      .replace(/&/g, "&amp;")
      .replace(/</g, "&lt;")
      .replace(/>/g, "&gt;")
      .replace(/"/g, "&quot;")
      .replace(/'/g, "&#039;");
  }

  function hasMeaningfulEscalationValue(value) {
    if (value === null || value === undefined) return false;
    const normalized = String(value).trim().toLowerCase();
    return (
      normalized !== "" &&
      normalized !== "0" &&
      normalized !== "n/a" &&
      normalized !== "na" &&
      normalized !== "null" &&
      normalized !== "undefined"
    );
  }

  function isTier0Like(tier) {
    const normalized = String(tier || "")
      .trim()
      .toUpperCase();
    return (
      normalized === "TIER 0" ||
      normalized === "TIER 3" ||
      normalized === "TIER 4"
    );
  }

  function getEffectivePrivilegedTier(tier) {
    return isTier0Like(tier) ? "Tier 0" : tier;
  }

  // ── Audit Log pagination state ──────────────────────────────────────────────
  let auditLogAllData      = [];
  let auditLogCurrentPage  = 1;
  const AUDIT_LOG_PER_PAGE = 10;

  // Format a millisecond difference into a readable duration string
  function formatDuration(ms) {
    if (isNaN(ms) || ms < 0) return "—";
    const totalSecs  = Math.floor(ms / 1000);
    const totalMins  = Math.floor(totalSecs / 60);
    const totalHrs   = Math.floor(totalMins / 60);
    const totalDays  = Math.floor(totalHrs  / 24);

    if (totalDays > 0) {
      const hrs = totalHrs  % 24;
      return hrs > 0 ? `${totalDays}d ${hrs}h` : `${totalDays}d`;
    }
    if (totalHrs > 0) {
      const mins = totalMins % 60;
      return mins > 0 ? `${totalHrs}h ${mins}m` : `${totalHrs}h`;
    }
    if (totalMins > 0) {
      const secs = totalSecs % 60;
      return secs > 0 ? `${totalMins}m ${secs}s` : `${totalMins}m`;
    }
    return `${totalSecs}s`;
  }

  // pageSlice  – the 10 rows to render on the current page
  // allLogs    – the full dataset (needed so duration is always correct)
  function renderAuditLogRows(pageSlice, allLogs) {
    if (!Array.isArray(pageSlice) || pageSlice.length === 0) {
      return `
        <tr>
          <td colspan="5" class="text-center text-muted py-4">No audit log entries found for this ticket.</td>
        </tr>
      `;
    }

    // Build the full status-change list from ALL logs so duration spans pages correctly
    const statusChangeLogs = (allLogs || pageSlice).filter(l => l.action === "Status Change");

    return pageSlice
      .map((log) => {
        const loggedAt = formatDateTime(log.logged_at) || "N/A";
        const actor    = escapeHtml(log.actor   || "System");
        const action   = escapeHtml(log.action  || "Ticket Update");
        const details  = escapeHtml(log.details || "Audit log entry recorded.");

        let durationCell;

        if (log.action !== "Status Change") {
          durationCell = `<span class="text-muted">—</span>`;
        } else {
          const currentStatusIdx = statusChangeLogs.indexOf(log);
          const nextStatus       = statusChangeLogs[currentStatusIdx + 1];

          if (!nextStatus) {
            durationCell = `<span class="text-muted fst-italic">—</span>`;
          } else {
            const diff = new Date(nextStatus.logged_at) - new Date(log.logged_at);
            durationCell = `<span class="badge bg-secondary">${formatDuration(diff)}</span>`;
          }
        }

        return `
          <tr>
            <td class="text-nowrap">${loggedAt}</td>
            <td class="text-nowrap">${actor}</td>
            <td class="text-nowrap">${action}</td>
            <td>${details}</td>
            <td class="text-nowrap text-center">${durationCell}</td>
          </tr>
        `;
      })
      .join("");
  }

  function renderAuditLogPagination(page, totalPages) {
    const $pagination = $("#auditLogPagination");
    if (totalPages <= 1) { $pagination.empty(); return; }

    let html = `<nav aria-label="Audit log pages">
      <ul class="pagination pagination-sm justify-content-center mb-0">
        <li class="page-item ${page === 1 ? "disabled" : ""}">
          <a class="page-link audit-log-page" href="#" data-page="${page - 1}">
            <i class="bi bi-chevron-left"></i> Prev
          </a>
        </li>`;

    for (let i = 1; i <= totalPages; i++) {
      html += `<li class="page-item ${i === page ? "active" : ""}">
        <a class="page-link audit-log-page" href="#" data-page="${i}">${i}</a>
      </li>`;
    }

    html += `
        <li class="page-item ${page === totalPages ? "disabled" : ""}">
          <a class="page-link audit-log-page" href="#" data-page="${page + 1}">
            Next <i class="bi bi-chevron-right"></i>
          </a>
        </li>
      </ul>
    </nav>`;

    $pagination.html(html);
  }

  function renderAuditLogPage(page) {
    const total      = auditLogAllData.length;
    const totalPages = Math.max(1, Math.ceil(total / AUDIT_LOG_PER_PAGE));

    page = Math.max(1, Math.min(page, totalPages));
    auditLogCurrentPage = page;

    const start     = (page - 1) * AUDIT_LOG_PER_PAGE;
    const pageSlice = auditLogAllData.slice(start, start + AUDIT_LOG_PER_PAGE);

    // Show record range info
    const from = total === 0 ? 0 : start + 1;
    const to   = Math.min(start + AUDIT_LOG_PER_PAGE, total);
    $("#auditLogRecordInfo").text(
      total > 0 ? `Showing ${from}–${to} of ${total} entries` : ""
    );

    $("#auditLogTableBody").html(renderAuditLogRows(pageSlice, auditLogAllData));
    renderAuditLogPagination(page, totalPages);
  }

  // Delegated click handler for audit log pagination (works even after modal re-render)
  $(document).on("click", ".audit-log-page", function (e) {
    e.preventDefault();
    const newPage = parseInt($(this).data("page"));
    if (!isNaN(newPage)) renderAuditLogPage(newPage);
  });

  function loadAuditLogs(ticketId, ticketNo = "") {
    const $body = $("#auditLogTableBody");
    const modalTitle = ticketNo ? `Audit Log - Ticket # ${ticketNo}` : "Audit Log";
    $("#auditLogModalLabel").html(
      `<i class="bi bi-journal-text me-2"></i> ${modalTitle}`,
    );

    // Ensure the thead has the Duration column
    const $thead = $("#auditLogModal thead tr");
    if ($thead.length && $thead.find("th").length === 4) {
      $thead.append(`<th class="text-nowrap text-center">Duration</th>`);
    }

    // Lock the modal to a fixed size — body scrolls internally so the modal never resizes
    $("#auditLogModal .modal-dialog").css({
      "max-width":  "860px",
      "width":      "100%",
    });
    $("#auditLogModal .modal-body").css({
      "height":     "420px",
      "overflow-y": "auto",
      "overflow-x": "auto",
    });

    // Inject pagination + record info centered in the footer (once only)
    if (!$("#auditLogPagination").length) {
      $("#auditLogModal .modal-footer").prepend(`
        <div class="d-flex flex-column align-items-center justify-content-center gap-1 w-100 mb-1">
          <div id="auditLogPagination"></div>
          <small id="auditLogRecordInfo" class="text-muted"></small>
        </div>
      `);
      // Make footer stack vertically so pagination sits above the Close button row
      $("#auditLogModal .modal-footer").css("flex-wrap", "wrap");
    }

    // Reset state
    auditLogAllData     = [];
    auditLogCurrentPage = 1;
    $("#auditLogPagination").empty();
    $("#auditLogRecordInfo").text("");

    $body.html(
      `<tr><td colspan="5" class="text-center text-muted py-4">Loading audit log...</td></tr>`,
    );

    const modal = new bootstrap.Modal(document.getElementById("auditLogModal"));
    modal.show();

    ajax.post(
      "function_action_remarks.php",
      {
        action: "getAuditLogs",
        ticket_id: ticketId,
      },
      (resp) => {
        if (resp.status_code === 200) {
          auditLogAllData = Array.isArray(resp.data) ? resp.data : [];
          renderAuditLogPage(1);
        } else {
          $body.html(
            `<tr><td colspan="5" class="text-center text-danger py-4">${resp.status_msg || "Failed to load audit log."}</td></tr>`,
          );
        }
      },
    );
  }

  function canVoidTicketByTier(tier) {
    return isTier0Like(tier);
  }

  function shouldHideAuditLogButton(tier) {
    const normalized = String(tier || "")
      .trim()
      .toUpperCase();

    return normalized === "USER" || normalized === "TIER 1" || normalized === "TIER 2";
  }

  let currentPage = 1;
  const ticketsPerPage = 10;
  let allTickets = [];

  window.loadTickets = function (filters = {}) {
    let deptid = localStorage.getItem("deptid") || "";
    let tier_level = getEffectivePrivilegedTier(
      localStorage.getItem("tier_level") || "Tier 0",
    );
    let empid = localStorage.getItem("empid") || "";

    let params = {
      action: "getTransactions",
      deptid,
      tier_level,
      action_by,
      empid,
      ...filters,
    };

    ajax.post("function_ticket_list.php", params, (response) => {
      let $tbody = $("#tbl_ticketsTable tbody");
      let $pagination = $("#pagination");

      if (response.status_code !== 200) {
        $tbody.html(
          `<tr><td colspan="10" class="text-center text-danger">${response.status_msg}</td></tr>`,
        );
        $pagination.empty();
        return;
      }

      if (!response.data || response.data.length === 0) {
        lastTicketsSignature = "";
        $tbody.html(
          `<tr><td colspan="10" class="text-center text-muted">No data found</td></tr>`,
        );
        $pagination.empty();
        return;
      }

      const nextSignature = response.data_signature || "";
      if (nextSignature === lastTicketsSignature) {
        return;
      }

      lastTicketsSignature = nextSignature;
      allTickets = response.data;
      renderPage(currentPage);
    });
  };

  // Updated priority colors (Low, Medium, High only)
  let priorityColors = {
    Low: "green",
    Medium: "#5DADEC", // light blue
    High: "red",
    // Unclassified: "gray"
  };

  const responseStatusColors = {
    "Responded on time": "#28a745", // green
    "Responded late": "#fd7e14", // orange
    Overdue: "#dc3545", // red
    Pending: "#6c757d", // gray
  };

  function renderUserStatusBadge(ticket) {
    const solved = Number(ticket?.solved_by) === 1;
    const label = solved ? "Marked Resolved" : "Not Yet Resolved";
    const color = solved ? "#198754" : "#6c757d";

    return `<span class="badge" style="background-color:${color}; color:#fff; padding:6px 10px; font-size:0.85rem;">${label}</span>`;
  }

  function renderPage(page) {
    let $tbody = $("#tbl_ticketsTable tbody");
    let $pagination = $("#pagination");
    $pagination.empty();

    let tier_level = (
      localStorage.getItem("tier_level") || "Tier 0"
    ).toUpperCase();

    if (tier_level === "USER") {
      $("#priorityHeader").hide();
      $("#slaHeader").hide();
    } else {
      $("#priorityHeader").show();
      $("#slaHeader").show();
    }

    let statusColors = {
      Open: "red",
      "In progress": "blue",
      Pending: "gold",
      Resolved: "green",
    };

    // Updated list (Critical removed)
    let priorities = ["Low", "Medium", "High"];

    // Pagination logic
    let totalTickets = allTickets.length;
    let totalPages = Math.ceil(totalTickets / ticketsPerPage);
    page = Math.max(1, Math.min(page, totalPages));
    currentPage = page;

    let start = (page - 1) * ticketsPerPage;
    let end = start + ticketsPerPage;
    let tickets = allTickets.slice(start, end);

    let rows = tickets
      .map((ticket) => {
        let currentStatus = ticket.current_status;
        let currentPriority = ticket.priority || "Unclassified";
        let canEditPriority = isTier0Like(tier_level);

        let makeBadge = (text, color) =>
          `<span class="badge" style="background-color:${color}; color:white;">${text}</span>`;

        let statusDropdown =
          tier_level.toUpperCase() === "USER"
            ? makeBadge(
                currentStatus || "Unclassified", // fallback text
                statusColors[currentStatus] || "gray", // default gray
              )
            : createDropdown(
                ticket.ticket_id,
                currentStatus,
                statusColors,
                "status",
                ticket.emp_email,
                ticket.fullname,
                ticket.support_category,
                ticket.content,
                ticket.support_issue,
                ticket.additional_information,
                ticket.solved_by,
                ticket.escalated_to_fullname,
              );

        let priorityDropdown =
          tier_level.toUpperCase() === "USER"
            ? makeBadge(
                currentPriority || "Unclassified",
                priorityColors[currentPriority] || "gray",
              )
            : createDropdown(
                ticket.ticket_id,
                currentPriority,
                priorityColors,
                "priority",
                priorities,
                !canEditPriority,
              );

        return `
<tr class="align-middle">
    <td class="fw-bold text-center">${ticket.ticket_no}</td>

    ${tier_level.toUpperCase() === "USER" ? "" : `<td>${priorityDropdown}</td>`}

    <td>${statusDropdown}</td>
    <td>${renderUserStatusBadge(ticket)}</td>
    
${
  tier_level !== "USER"
    ? (() => {
        const status = ticket.response_status || "Pending";
        const color = responseStatusColors[status] || "#6c757d";
        return `
          <td>
            <span class="badge"
                  style="background-color:${color}; color:white; padding:6px 10px; font-size:0.85rem;">
              ${status}
            </span>
          </td>
        `;
      })()
    : ""
}

    <td>${timeAgo(ticket.date_created)}</td>
    <td>${timeAgo(ticket.last_status_change) || "No further action"}</td>
    <td class="text-center">
        <button type="button" 
                class="btn btn-sm btn-info view-ticket"
                data-id="${ticket.ticket_id}"
                data-ticket-no="${ticket.ticket_no}"
                data-current_status="${ticket.current_status}"
                data-action-by="${ticket.action_by || ""}"
                title="View More">
            <i class="bi bi-eye-fill"></i>
        </button>

        ${
          tier_level.toUpperCase() === "USER"
            ? `<button type="button"
                   class="btn btn-sm btn-success solved-by"
                   data-solver="${ticket.solved_by || ""}"
                   data-escalated-to-fullname="${ticket.escalated_to_fullname || ""}"
                   data-action-by="${ticket.action_by || ""}"
                   data-ticket-no="${ticket.ticket_no}"
                   title="Resolved"
                   ${ticket.solved_by === 1 ? "disabled" : ""}>
                Resolved
               </button>`
            : ""
        }
    </td>
</tr>`;
      })
      .join("");

    $tbody.html(rows);

    // Pagination controls
    let paginationHTML = `
        <nav>
            <ul class="pagination justify-content-center">
                <li class="page-item ${page === 1 ? "disabled" : ""}">
                    <a class="page-link" href="#" data-page="${
                      page - 1
                    }">Previous</a>
                </li>
                ${Array.from({ length: totalPages }, (_, i) => {
                  let pageNum = i + 1;
                  return `
                        <li class="page-item ${
                          pageNum === page ? "active" : ""
                        }">
                            <a class="page-link" href="#" data-page="${pageNum}">${pageNum}</a>
                        </li>`;
                }).join("")}
                <li class="page-item ${page === totalPages ? "disabled" : ""}">
                    <a class="page-link" href="#" data-page="${
                      page + 1
                    }">Next</a>
                </li>
            </ul>
        </nav>
    `;

    $pagination.html(paginationHTML);

    // Pagination click handler
    $pagination.find("a").on("click", function (e) {
      e.preventDefault();
      let newPage = parseInt($(this).data("page"));
      if (!isNaN(newPage)) renderPage(newPage);
    });
  }

  // ✅ Handle Filter Button Click
  $("#filterBtnTicket").on("click", function (e) {
    e.preventDefault();
    const today = new Date().toISOString().split("T")[0]; // "YYYY-MM-DD"
    const fromRaw = $("#fromDate").val(); // "YYYY-MM-DD" or ""
    const toRaw = $("#toDate").val(); // "YYYY-MM-DD" or ""

    //Block future dates
    if(fromRaw && fromRaw > today)
    {
      toastFire("From date cannot be set in the future.", "warning");
      $("#fromDate").focus();
      return;
    }
    if(toRaw && toRaw > today)
    {
      toastFire("To date cannot be set in the future.", "warning");
      $("#toDate").focus();
      return;
    }

    //Block invalid range
    if(fromRaw && toRaw) {
      const from = new Date(fromRaw + "T00:00:00");
      const to = new Date(toRaw + "T00:00:00");
      if (from > to) {
        toastFire("From date cannot be later than To date.", "warning");
        $("#fromDate").focus();
        return;
      }
    }

    console.log("Filter clicked");

    let search = $("#searchBar").val() || "";
    let filters = { search };

    if (fromRaw) {
      filters.fromDate = fromRaw + " 00:00:00";
    }

    if (toRaw) {
      filters.toDate = toRaw + " 23:59:59";
    }

    loadTickets(filters);
  });

  // Initial call
  loadTickets();
  startTicketLiveRefresh();

  function createDropdown(
    id,
    current,
    colorMap,
    type,
    email,
    fullname,
    category,
    content,
    support_issue,
    additional_information,
    solved_by,
    escalated_to_fullname, // <-- NEW FIELD
    items = null,
    isDisabled = false,
  ) {
    let options = items || Object.keys(colorMap);

    let tierTicketResolved = localStorage.getItem("tier_level") || "";
    let userForceResolved = [
      "Andriah Geine P. Roperos",
      "Soriel E. Clemete III",
      "Princess C. Solis",
    ];

    let disableStatus = (status) => {
      if (type !== "status") return false;

      // Tier 1 and Tier 2 cannot set a ticket to Pending
      const currentTier = (localStorage.getItem("tier_level") || "").trim().toUpperCase();
      const canSetPending = currentTier !== "TIER 1" && currentTier !== "TIER 2";
      if (status === "Pending" && !canSetPending) return true;

      switch (current) {
        case "Open":
          if (status !== "In progress") return true;
          break;
        case "In progress":
          if (!(status === "Pending" || status === "Resolved")) return true;
          break;
        case "Pending":
          if (!(status === "In progress" || status === "Resolved")) return true;
          break;
        case "Resolved":
          return true;
      }

      if (status === "Resolved") {
        if (
          solved_by === 0 &&
          !isTier0Like(tierTicketResolved) &&
          !userForceResolved.includes(fullname)
        ) {
          return true;
        }
      }

      return false;
    };

    let dropdownItems = options
      .map((item) => {
        let isDisabled = disableStatus(item);
        return `
    <li>
      <a class="dropdown-item ${type}-option ${isDisabled ? "disabled" : ""} fw-bold"
         href="#" data-${type}="${item}" data-id="${id}"
         ${isDisabled ? 'tabindex="-1" aria-disabled="true"' : ""}>
        <span class="status-dot" style="background-color:${
          colorMap[item] || "grey"
        };"></span>
        ${item}
      </a>
    </li>`;
      })
      .join("");

    // NEW: Display escalated name if exists
    let escalatedLabel = "";
    if (escalated_to_fullname && escalated_to_fullname !== "0") {
      escalatedLabel = `
      <div class="escalated-label text-danger small mt-1">
        <i class="bi bi-arrow-up-right-circle"></i>
        Escalated to: <strong>${escalated_to_fullname}</strong>
      </div>
    `;
    }

    return `
<div class="dropdown">
      <button class="btn btn-sm btn-light border dropdown-toggle ${type}-tag ${isDisabled ? "disabled text-muted" : ""}"
        type="button"
        ${isDisabled ? "" : 'data-bs-toggle="dropdown"'}
        aria-expanded="false"
        ${isDisabled ? 'disabled tabindex="-1" aria-disabled="true"' : ""}
          data-id="${id}"
          data-email="${email}"
          data-fullname="${fullname}"
          data-category="${category}"
          data-content="${content}"
          data-support_issue="${support_issue}"
          data-additional_information="${additional_information}"
          data-solved_by="${solved_by}"
          data-escalated_to_fullname="${escalated_to_fullname}">
    <span class="status-dot" style="background-color:${
      colorMap[current] || "grey"
    };"></span>
    ${current}
  </button>

  <!-- Dropdown List -->
  <ul class="dropdown-menu">${dropdownItems}</ul>

  <!-- Display escalated name per row -->
  ${escalatedLabel}
</div>`;
  }

  $("#tbl_ticketsTable").on("click", ".status-option", function (e) {
    e.preventDefault();
    setTicketId(this);

    let newStatus = $(this).data("status");

    let $row = $(this).closest("tr");
    let currentStatus = $row.find(".status-tag").text().trim();
    let currentPriority = $row.find(".priority-tag").text().trim();

    // Grab all ticket details from button's data attributes
    let email = $(this).closest(".dropdown").find("button").data("email");
    let fullname = $(this).closest(".dropdown").find("button").data("fullname");
    let category = $(this).closest(".dropdown").find("button").data("category");
    let content = $(this).closest(".dropdown").find("button").data("content");
    let support_issue = $(this)
      .closest(".dropdown")
      .find("button")
      .data("support_issue");
    let additional_information = $(this)
      .closest(".dropdown")
      .find("button")
      .data("additional_information");

    if (currentStatus === newStatus) {
      toastFire(`ℹ️ Ticket #${ticketId} is already ${newStatus}.`, "info");
      return;
    }

    if (currentPriority === "Unclassified") {
      toastFire(
        `⚠️ Cannot update status because priority is still Unclassified.`,
        "warning",
      );
      return;
    }

    let statuses = {
      Open: "red",
      "In progress": "blue",
      Pending: "gold",
      Resolved: "green",
    };

    let updateRowStatus = (status, color) => {
      $row
        .find(".status-tag")
        .html(
          `<span class="status-dot" style="background-color:${color};"></span> ${status}`,
        );
    };

    let sendStatusEmail = (ticketId, email, status, remark = "") => {
      let ticketNo = $row.find("td:first").text().trim();
      let subject = `CBK Ticket # ${ticketNo} Status Updated: ${status}`;

      let message = `
    <div style="font-family: Arial, sans-serif; max-width: 600px; margin: auto; border: 1px solid #ddd; border-radius: 8px; overflow: hidden;">
      <div style="background-color: #0d6efd; color: #fff; padding: 12px 20px; font-size: 16px; font-weight: bold;">
        IT Helpdesk Ticket Notification
      </div>
      <div style="padding: 20px; color: #333;">
        <p>A new status update has been made on your IT helpdesk ticket. Details below:</p>
        <table style="width: 100%; border-collapse: collapse; margin-top: 10px;">
          <tr>
            <td style="padding: 8px; font-weight: bold; width: 35%; border-bottom: 1px solid #eee;">Category:</td>
            <td style="padding: 8px; border-bottom: 1px solid #eee;">${
              category || "-"
            }</td>
          </tr>
          <tr>
            <td style="padding: 8px; font-weight: bold; border-bottom: 1px solid #eee;">Content:</td>
            <td style="padding: 8px; border-bottom: 1px solid #eee;">${
              content || "-"
            }</td>
          </tr>
          <tr>
            <td style="padding: 8px; font-weight: bold; border-bottom: 1px solid #eee;">Additional Info:</td>
            <td style="padding: 8px; border-bottom: 1px solid #eee;">${
              additional_information || "-"
            }</td>
          </tr>
          ${
            remark
              ? `
          <tr>
            <td style="padding: 8px; font-weight: bold; border-bottom: 1px solid #eee;">Remarks:</td>
            <td style="padding: 8px; border-bottom: 1px solid #eee;">${remark}</td>
          </tr>`
              : ""
          }
        </table>
        <div style="margin-top: 20px; padding: 10px; background-color: #f0f4ff; border-left: 4px solid #0d6efd;">
          <strong>Your Ticket CBK Number: TICKET # ${ticketNo}</strong><br>
          Please include this ticket number in your follow-up or reply for faster assistance.
        </div>
        <p style="margin-top: 20px; font-size: 12px; color: #888;">
          This is an automated message. Please do not reply directly.<br>
          For follow-ups, please reference your CBK TICKET # ${ticketNo}.
        </p>
      </div>
    </div>
  `;

      $.ajax({
        url: "mailer/ticketmailer.php",
        type: "POST",
        data: {
          subject: subject,
          message: message,
          recipient: email,
        },
        success: function (resp) {
          console.log("✅ Status email sent:", resp);
        },
        error: function (xhr, status, error) {
          console.error("❌ Status email failed:", error);
        },
      });
    };

    // Update ticket status
    let doUpdate = (remark = "") => {
      ajax.post(
        "function_ticket_list.php",
        {
          action: "updateStatusTicket",
          ticketId: ticketId,
          status: newStatus,
          action_by: action_by,
          // Add this line to explicitly pass the solver name
          actual_solver_name: newStatus === "Resolved" ? action_by : "", 
          remark: remark,
        },
        (resp) => {
          if (resp.status_code === 200) {
            let t = resp.data;
            if (t.result === "NO_CHANGE") {
              toastFire(
                `ℹ️ Ticket #${t.ticket_no} already has status: ${t.status}`,
                "info",
              );
            } else {
              updateRowStatus(newStatus, statuses[newStatus]);
              toastFire(
                `🚀 Ticket #${t.ticket_no} status updated to ${t.status}`,
                "success",
              );
              loadTickets();

              // ✅ Send email for all status changes
              sendStatusEmail(ticketId, email, newStatus, remark);
            }
          } else {
            toastFire("❌ Failed: " + resp.status_msg, "error");
          }
        },
      );
    };

    // Require remark for Pending or Resolved
    if (newStatus === "Pending" || newStatus === "Resolved") {
      const isResolve = newStatus === "Resolved";
      Swal.fire({
        title: isResolve ? "Actions Taken to Resolve" : `${newStatus} Remarks`,
        input: "textarea",
        // inputLabel: `Please provide a remark for setting this ticket to "${newStatus}"`,
        inputPlaceholder: isResolve
          ? "Describe the steps or actions you took to resolve this ticket..."
          : "Type your remarks here...",
        showCancelButton: true,
        confirmButtonText: "Submit",
        cancelButtonText: "Cancel",
        buttonsStyling: false,
        customClass: {
          confirmButton: "btn btn-success ms-3",
          cancelButton: "btn btn-danger",
        },
        reverseButtons: true,
        preConfirm: (value) => {
          if (!value || value.trim() === "") {
            Swal.showValidationMessage(
              isResolve
                ? "❌ Please describe the actions taken to resolve this ticket."
                : "❌ Remark is required."
            );
            return false;
          }
          return value.trim();
        },
      }).then((result) => {
        if (result.isConfirmed) {
          doUpdate(result.value);

          // For Resolved: also save the action taken remark to tbl_action_it
          if (isResolve) {
            const itstaff    = localStorage.getItem("employee_name") || action_by;
            const tier_level = localStorage.getItem("tier_level")    || "Tier 0";
            const ticketNo   = $row.find("td:first").text().trim();

            const fd = new FormData();
            fd.append("action",        "actionRemarks");
            fd.append("ticket_id",     ticketId);
            fd.append("ticket_no",     ticketNo);
            fd.append("remarks",       result.value);
            fd.append("employee_name", itstaff);
            fd.append("tier_level",    tier_level);

            $.ajax({
              url:         "backend/tickets/function_action_remarks.php",
              type:        "POST",
              data:        fd,
              contentType: false,
              processData: false,
              error: function (xhr, status, error) {
                console.error("❌ Failed to save action_remarks_it:", error);
              },
            });
          }
        } else {
          toastFire("ℹ️ Action cancelled.", "info");
        }
      });
    } else {
      doUpdate();
    }
  });

  $("#tbl_ticketsTable").on("click", ".priority-option", function (e) {
    e.preventDefault();
    setTicketId(this);

    let $row = $(this).closest("tr");

    const tier_level = (localStorage.getItem("tier_level") || "").toUpperCase();
    if (!isTier0Like(tier_level)) {
      toastFire(
        "Only SUPER ADMIN can edit priority.",
        "warning",
      );
      return;
    }

    // Check if ticket is resolved
    let currentStatus = $row.find(".status-tag").text().trim();
    if (currentStatus.toUpperCase() === "RESOLVED") {
      toastFire(
        `⚠️ Cannot update priority because this ticket is already resolved`,
        "warning",
      );
      return;
    }

    let newPriority = $(this).data("priority");

    ajax.post(
      "function_ticket_list.php",
      {
        action: "updatePriority",
        ticketId: ticketId,
        priority: newPriority,
        action_by: action_by,
        tier_level: tier_level,
      },
      function (resp) {
        if (resp.status_code === 200) {
          let info = resp.data[0] || resp.data;

          if (info.result === "NO_CHANGE") {
            toastFire(
              `ℹ️ Ticket # ${info.ticket_no} already has priority: ${info.current_priority}`,
              "info",
            );
          } else if (info.result === "UPDATED") {
            // Update the row visually
            $row.find(".priority-tag").html(`
                        <span class="status-dot" style="background-color:${priorityColors[newPriority]};"></span>
                        ${newPriority}
                    `);

            toastFire(
              `🚀 Ticket # ${info.ticket_no} priority updated to ${newPriority}`,
              "success",
            );
          } else {
            toastFire("⚠️ Unexpected response", "warning");
          }
        } else {
          toastFire("❌ Failed: " + resp.status_msg, "error");
        }
      },
    );
  });

  // Escalate button click
  $("#btn_escalate_to").on("click", function () {
    const modalStatus = ($("#modal_status").text() || "").trim().toLowerCase();
    const escalatingTier = (localStorage.getItem("tier_level") || "").trim().toUpperCase();
    const isPrivilegedTier = escalatingTier !== "TIER 1" && escalatingTier !== "TIER 2" && escalatingTier !== "USER";

    // Tier 1 & Tier 2 must set the ticket to Pending before escalating.
    // Tier 0, Tier 3, and Tier 4 can escalate from any status.
    if (!isPrivilegedTier && modalStatus === "in progress") {
        window.toastFire(
            "Please set the ticket status to Pending before escalating.",
            "warning",
        );
        return;
    }

    let selectedEmpId = $("#modal_assign").val();
    let selectedEmpName = $("#modal_assign option:selected").text();
    let selectedTier = $("#modal_assign option:selected").data("tier");
    let ticketId = $("#ticketModal").data("ticket-id");
    let ticketNumber = $("#ticketModal").data("ticket-no");
    let selectedEmail = $("#modal_assign option:selected").data("email");
    // console.log({ selectedEmail });
    // return false;
    if (!selectedEmpId) {
      window.toastFire("Please select a name before escalating.", "warning");
      return;
    }

    $("#remarksModal").data("ticket-id", ticketId);
    $("#remarksModal").data("ticket-no", ticketNumber);
    $("#remarksModal").data("emp-id", selectedEmpId);
    $("#remarksModal").data("emp-name", selectedEmpName);
    $("#remarksModal").data("emp-tier", selectedTier);
    $("#remarksModal").data("emp-email", selectedEmail);
    $("#remarksModal").data("modal-status", modalStatus); // pass current status for post-escalation handling
    $("#escalated_remarks").val("");
    $("#remarksModal").modal("show");
  });

  // Clear remarks field whenever the modal is closed.
  $("#remarksModal").on("hidden.bs.modal", function () {
    $("#escalated_remarks").val("");
  });

  // Save remarks and escalate
  $("#btn_save_remarks").on("click", function () {
    let ticketId = $("#remarksModal").data("ticket-id");
    let ticketNumber = $("#remarksModal").data("ticket-no");
    let selectedEmpId = $("#remarksModal").data("emp-id");
    let selectedEmpName = $("#remarksModal").data("emp-name");
    let selectedTier = $("#remarksModal").data("emp-tier");
    let selectedEmail = $("#remarksModal").data("emp-email");
    let remarks = $("#escalated_remarks").val().trim();

    console.log(selectedTier);
    // return false;

    if (!remarks) {
      window.toastFire("Please enter remarks before saving.", "warning");
      return;
    }

    // Show saving toast
    window.toastFire("Saving...", "info");

    ajax.post(
      "function_escalate_ticket.php",
      {
        action: "escalateTicket",
        ticket_id: ticketId,
        empid: selectedEmpId,
        emp_name: selectedEmpName,
        tier: selectedTier,
        remarks: remarks,
        action_by: action_by,
      },
      function (resp) {
        try {
          let data = typeof resp === "string" ? JSON.parse(resp) : resp;
        console.log("Escalation response:", data);

          if (data.status_code === 200) {
            window.toastFire(
              `Ticket No. ${ticketNumber} successfully escalated to ${selectedEmpName} (${selectedTier})!`,
              "success",
            );

            escalatedSendEmail(
              ticketNumber,
              selectedEmpName,
              selectedEmail,
              remarks,
            );

            // If the ticket was "In Progress" and the escalating user is Tier 0, Tier 3, or Tier 4,
            // automatically change the ticket status to "Pending" after a successful escalation.
            const currentModalStatus = ($("#remarksModal").data("modal-status") || "").trim().toLowerCase();
            const escalatingTierNow = (localStorage.getItem("tier_level") || "").trim().toUpperCase();
            const isPrivilegedEscalator = escalatingTierNow !== "TIER 1" && escalatingTierNow !== "TIER 2" && escalatingTierNow !== "USER";

            if (isPrivilegedEscalator && currentModalStatus === "in progress") {
              ajax.post(
                "function_ticket_list.php",
                {
                  action: "updateStatusTicket",
                  ticketId: ticketId,
                  status: "Pending",
                  action_by: action_by,
                  remark: "Escalated.",
                },
                function (statusResp) {
                  if (statusResp.status_code === 200) {
                    window.toastFire(
                      `Ticket No. ${ticketNumber} status changed to Pending.`,
                      "info",
                    );
                  }
                  loadTickets();
                },
              );
            } else {
              loadTickets();
            }

            $("#remarksModal").modal("hide");
            $("#ticketModal").modal("hide");
          } else {
            window.toastFire(`Failed: ${data.status_msg}`, "error");
          }
        } catch (e) {
          console.error(e);
          window.toastFire("Unexpected response from server.", "error");
        }
      },
    );
  });

  // ✅ Escalation email function (with escalated_at date)
  function escalatedSendEmail(ticketNo, empName, empEmail, remarks) {
    if (!empEmail) {
      console.warn("⚠️ No email found for the selected employee.");
      return;
    }

    // Format escalation date/time
    const now = new Date();
    const escalatedAt = now.toLocaleString("en-US", {
      year: "numeric",
      month: "short",
      day: "2-digit",
      hour: "2-digit",
      minute: "2-digit",
    });
    const ticketViewURL = `http://127.0.0.1/it-ticketing/structure.php?page=tickets.view&ticket_no=${encodeURIComponent(
      ticketNo,
    )}`;

    let subject = `Ticket # ${ticketNo} Escalated to You`;

    let message = `
    <div style="font-family: Arial, sans-serif; max-width: 600px; margin: auto; border: 1px solid #ddd; border-radius: 8px; overflow: hidden;">
      <div style="background-color: #0d6efd; color: #fff; padding: 12px 20px; font-size: 16px; font-weight: bold;">
        IT Helpdesk Ticket Escalation Notice
      </div>
      <div style="padding: 20px; color: #333;">
        <p>Hi <strong>${empName}</strong>,</p>
        <p>The following ticket has been <strong>escalated</strong> to you for further action:</p>

        <table style="width: 100%; border-collapse: collapse; margin-top: 10px;">
          <tr>
            <td style="padding: 8px; font-weight: bold; width: 35%; border-bottom: 1px solid #eee;">Ticket No.:</td>
            <td style="padding: 8px; border-bottom: 1px solid #eee;">${ticketNo}</td>
          </tr>
          <tr>
            <td style="padding: 8px; font-weight: bold; border-bottom: 1px solid #eee;">Remarks:</td>
            <td style="padding: 8px; border-bottom: 1px solid #eee;">${
              remarks || "-"
            }</td>
          </tr>
          <tr>
            <td style="padding: 8px; font-weight: bold; border-bottom: 1px solid #eee;">Escalated At:</td>
            <td style="padding: 8px; border-bottom: 1px solid #eee;">${escalatedAt}</td>
          </tr>
        </table>

        <div style="margin-top: 20px; padding: 10px; background-color: #f0f4ff; border-left: 4px solid #0d6efd;">
          <strong>Please log in to the Helpdesk System</strong> to view the full ticket details and take appropriate action.
        </div>

        <p style="margin-top: 16px; font-size: 13px; color: #333;">
          <strong>Ticket URL:</strong> <a href="${ticketViewURL}" style="color: #0d6efd; word-break: break-all;">${ticketViewURL}</a>
        </p>

        <p style="margin-top: 20px; font-size: 12px; color: #888;">
          This is an automated message. Please do not reply directly.<br>
          For follow-ups, please refer to Ticket # ${ticketNo}.
        </p>
      </div>
    </div>
  `;

    $.ajax({
      url: "mailer/ticketmailer.php",
      type: "POST",
      data: {
        subject: subject,
        message: message,
        recipient: empEmail,
      },
      success: function (resp) {
        console.log("✅ Escalation email sent successfully:", resp);
      },
      error: function (xhr, status, error) {
        console.error("❌ Escalation email failed:", error);
      },
    });
  }

  // Store original modal data per ticket
  let modalOriginalData = {};

  $(document).on("click", ".view-ticket", function () {
    let ticketId = $(this).data("id");
    $("#ticketModal").data("ticket-id", ticketId);

    const loggedTier = localStorage.getItem("tier_level") || "USER";
    $("#btn_void_ticket").toggle(canVoidTicketByTier(loggedTier));

    const ticketFromList = allTickets.find(
      (t) => Number(t.ticket_id) === Number(ticketId),
    );

    const hasEscalatedAssigneeFromList = Boolean(
      hasMeaningfulEscalationValue(ticketFromList?.escalated_to_fullname) ||
        hasMeaningfulEscalationValue(ticketFromList?.escalated_to_empid) ||
        hasMeaningfulEscalationValue(ticketFromList?.escalated_to_email),
    );

    // Show modal first
    let ticketModalEl = document.getElementById("ticketModal");
    let ticketModal = new bootstrap.Modal(ticketModalEl);
    ticketModal.show();

    // Fetch ticket details including current_status
    ajax.post(
      "function_ticket_list.php",
      { action: "getTicketDetails", ticket_id: ticketId },
      function (resp) {
        if (resp.status_code !== 200) {
          window.toastFire(
            "Failed to load ticket details: " + resp.status_msg,
            "error",
          );
          return;
        }

        let data = resp.data;

        $("#ticketModal")
          .data("ticket-id", data.ticket_id)
          .data("ticket-no", data.ticket_no)
          .data("current_status", data.current_status);

        // Save original data
        modalOriginalData[ticketId] = {
          issue: data.support_issue,
          information: data.additional_information,
          category: data.support_category,
          content: data.content,
        };

        // Fill modal fields
        $("#modal_empid").text(data.empid);
        $("#modal_fullname").text(data.fullname);
        $("#modal_department").text(data.department);
        $("#modal_category").text(data.support_category);
        $("#modal_content").text(data.content);
        $("#modal_issue").text(data.support_issue);
        $("#modal_information").text(data.additional_information);

        $("#modal_date_created").text(formatDateTime(data.date_created));
        $("#modal_last_updated").text(formatDateTime(data.last_status_change));

        const toggleModalFieldGroup = (selector, shouldShow) => {
          const $el = $(selector);
          const $group = $el.closest(".col-12");

          if ($group.length) {
            $group.toggle(shouldShow);
          } else {
            $el.toggle(shouldShow);
            $el.prev("strong").toggle(shouldShow);
          }
        };

        // --- Pending date & remarks: show only if data (non-USER only) ---
        if (data.date_pending) {
          $("#modal_date").text(formatDateTime(data.date_pending));
        } else {
          $("#modal_date").text("N/A");
        }

        if (data.pending_remarks) {
          $("#modal_remarks").text(data.pending_remarks);
        } else {
          $("#modal_remarks").text("N/A");
        }

        // Escalation fields
        $("#modal_escalated_date").text(
          formatDateTime(data.escalated_at) || "N/A",
        );
        $("#modal_escalated_remarks").text(data.escalated_remarks || "N/A");

        // Render attachments and SLA info
        ModalHelper.renderAttachment("#modal_attachment", data.attachment);
        ModalHelper.renderSLAInfo(data);

        // Get tier level
        let tier_level = (
          localStorage.getItem("tier_level") || "USER"
        ).toUpperCase();

        const hideAuditLogButton = shouldHideAuditLogButton(tier_level);

        // === Hide or show elements based on role ===
        if (tier_level === "USER") {
          $("#btn_escalate_to").hide();
          $('#btn_audit_log').hide();

          // Hide specific fields requested for USER and let grid reflow.
          toggleModalFieldGroup("#modal_assign", false); // Escalate To
          // toggleModalFieldGroup("#modal_issue", false); // Support Issue
          toggleModalFieldGroup("#modal_action_notes", false); // Action Notes
          toggleModalFieldGroup("#modal_action_by", false); // Action By
          toggleModalFieldGroup("#modal_date", false); // Date Pending
          toggleModalFieldGroup("#modal_remarks", false); // Remarks Pending

          // Hide escalated fields
          $("#modal_escalated_date").closest(".row, .form-group, div").hide();
          $("#modal_escalated_remarks")
            .closest(".row, .form-group, div")
            .hide();

          // Hide SLA fields
          $("#modal_SLA_start").hide();
          $("#modal_SLA_start").prev("strong").hide();
          $("#modal_SLA_due").hide();
          $("#modal_SLA_due").prev("strong").hide();
        } else {
          $("#btn_escalate_to").show();
          $('#btn_audit_log').toggle(!hideAuditLogButton);
          toggleModalFieldGroup("#modal_assign", true);
          toggleModalFieldGroup("#modal_issue", true);
          toggleModalFieldGroup("#modal_action_notes", true);
          toggleModalFieldGroup("#modal_action_by", true);
          toggleModalFieldGroup("#modal_date", Boolean(data.date_pending));
          toggleModalFieldGroup("#modal_remarks", Boolean(data.pending_remarks));

          $("#modal_escalated_date").closest(".row, .form-group, div").show();
          $("#modal_escalated_remarks")
            .closest(".row, .form-group, div")
            .show();

          // Show SLA fields
          $("#modal_SLA_start").show();
          $("#modal_SLA_start").prev("strong").show();
          $("#modal_SLA_due").show();
          $("#modal_SLA_due").prev("strong").show();
        }

        $("#btn_void_ticket").toggle(canVoidTicketByTier(tier_level));

        // === Tier-level & badge ===
        if (tier_level !== "USER") {
          setBadge("priority", data.priority ?? "N/A");
          setBadge("status", data.current_status ?? "N/A");
          $("#priorityRow").show();
          $("#statusRow").show();
        } else {
          $("#priorityRow").hide();
          $("#statusRow").hide();
        }

        // Populate escalate employees
        populateEscalateEmployees();

        // Allow USER follow-up immediately when the ticket already has an escalated assignee.
        const hasEscalatedAssigneeFromDetails = Boolean(
          hasMeaningfulEscalationValue(data.escalated_to_fullname) ||
            hasMeaningfulEscalationValue(data.escalated_to_name) ||
            hasMeaningfulEscalationValue(data.escalated_to_empid) ||
            hasMeaningfulEscalationValue(data.escalated_to_email),
        );

        const hasEscalatedAssignee =
          hasEscalatedAssigneeFromDetails || hasEscalatedAssigneeFromList;

        // Initialize action panel
        initActionPanel(ticketId, data.current_status, hasEscalatedAssignee);
      },
    );
  });

  $(document).on("click", "#btn_void_ticket", function () {
    const tier_level = localStorage.getItem("tier_level") || "";
    if (!canVoidTicketByTier(tier_level)) {
      window.toastFire("You are not authorized to void tickets.", "error");
      return;
    }

    const ticketId = Number($("#ticketModal").data("ticket-id") || 0);
    const ticketNo = $("#ticketModal").data("ticket-no") || "";

    if (!ticketId) {
      window.toastFire("Missing ticket ID.", "error");
      return;
    }

    Swal.fire({
      title: `Void Ticket${ticketNo ? ` #${ticketNo}` : ""}?`,
      text: "This will permanently delete the ticket record.",
      icon: "warning",
      showCancelButton: true,
      confirmButtonText: "Yes, void it",
      cancelButtonText: "Cancel",
      confirmButtonColor: "#dc3545",
    }).then((result) => {
      if (!result.isConfirmed) return;

      ajax.post(
        "function_ticket_list.php",
        {
          action: "deleteTicket",
          ticket_id: ticketId,
          tier_level,
        },
        (resp) => {
          if (resp.status_code === 200) {
            const deletedNo = resp.data?.ticket_no || ticketNo || ticketId;
            window.toastFire(`Ticket #${deletedNo} has been voided.`, "success");

            allTickets = allTickets.filter(
              (t) => Number(t.ticket_id) !== Number(ticketId),
            );

            const ticketModalEl = document.getElementById("ticketModal");
            const modalInstance = bootstrap.Modal.getInstance(ticketModalEl);
            if (modalInstance) {
              modalInstance.hide();
            }

            if (allTickets.length === 0) {
              loadTickets();
            } else {
              renderPage(currentPage);
            }
          } else {
            window.toastFire(resp.status_msg || "Failed to void ticket.", "error");
          }
        },
      );
    });
  });

  $(document).on("click", ".solved-by", function () {
    const $button = $(this); // store the button reference
    const $row = $button.closest("tr");
    const ticketId = $row.find(".view-ticket").data("id");
    const ticketActionBy = ($button.data("action-by") || "")
      .toString()
      .trim();
    const ticketStatus = ($row.find(".view-ticket").data("current_status") || "")
      .toString()
      .trim()
      .toLowerCase();
    const ticketNo = ($button.data("ticket-no") || "").toString().trim();

    const normalizeName = (value) =>
      String(value || "")
        .trim()
        .toLowerCase()
        .replace(/\s+/g, " ");

    const findMatchingOption = (options, name) => {
      const target = normalizeName(name);
      if (!target) return "";

      return (
        Object.keys(options).find((label) => normalizeName(label) === target) ||
        ""
      );
    };

    const runSolvedBy = (selectedSolverName) => {
      const solverName = (selectedSolverName || "").toString().trim();
      const resolvedSolverName = solverName;
      const solvedByUser = (localStorage.getItem("employee_name") || "")
        .toString()
        .trim();
      console.log("Selected solver:", resolvedSolverName);
      if (!resolvedSolverName) {
        window.toastFire("Please select the employee who resolved this ticket.", "warning");
        return;
      }

      console.log(`Updating Ticket #${ticketId} with solver: ${resolvedSolverName}`);
      
      ajax.post(
        "function_ticket_list.php",
        {
          action: "solvedBy",
          ticket_id: ticketId,
          solverName: resolvedSolverName,
          solved_by_name: resolvedSolverName,
          actual_solver_name: resolvedSolverName,
          solved_by_user: solvedByUser,
          action_by: action_by,
        },
        function (resp) {
          if (resp.status_code === 200) {
            const data = resp.data;

            Swal.fire({
              icon: "success",
              title: `Ticket No. ${data.ticket_no} marked as solved`,
              text: `Solved on ${new Date(data.solved_by_date).toLocaleString()}`,
              buttonsStyling: false,
              customClass: {
                confirmButton: "btn btn-primary",
              },
            });

            // Remove solver name and update date in the table row
            $row.find(".solver-name").text(""); // clear solver name
            $row
              .find(".solved-date")
              .text(new Date(data.solved_by_date).toLocaleString());
            loadTickets();
          } else {
            window.toastFire({
              icon: "error",
              title: resp.message || "Failed to update solver info",
            });
          }
        },
      );
    };

    // Load employees first, then show the resolver-selection popup.
    ajax.post(
      "function_ticket_list.php",
      { action: "getEmployeeEscalate" },
      (empResp) => {
        let inputOptions = {};
        if (empResp && empResp.status_code === 200 && Array.isArray(empResp.data)) {
          empResp.data.forEach((emp) => {
            if (!emp || !emp.fullname) return;
            inputOptions[emp.fullname] = emp.fullname;
          });
        }

        const escalatedCandidate = ($button.data("escalated-to-fullname") || "")
          .toString()
          .trim();
        const dropdownDefault =
          ticketStatus === "in progress"
            ? ticketActionBy
            : escalatedCandidate || ticketActionBy || "";
        let selectedDefault = findMatchingOption(inputOptions, dropdownDefault);

        if (!selectedDefault && dropdownDefault) {
          inputOptions[dropdownDefault] = dropdownDefault;
          selectedDefault = dropdownDefault;
        }

        Swal.fire({
          icon: "question",
          title: `Resolve Ticket${ticketNo ? ` #${ticketNo}` : ""}?`,
          html: `
            <div style="text-align:left; line-height:1.4;">
              <div><strong>Select the employee who finished/helped:</strong></div>
            </div>
          `,
          input: "select",
          inputOptions,
          inputPlaceholder: "Select employee...",
          inputValue: selectedDefault,
          showCancelButton: true,
          confirmButtonText: "Continue",
          cancelButtonText: "Cancel",
          buttonsStyling: false,
          customClass: {
            confirmButton: "btn btn-success ms-3",
            cancelButton: "btn btn-secondary",
          },
          reverseButtons: true,
          focusCancel: true,
          preConfirm: (value) => {
            if (!value) {
              Swal.showValidationMessage("Please select an employee.");
              return false;
            }
            return value;
          },
        }).then((result) => {
          if (!result.isConfirmed) return;
          runSolvedBy(result.value);
        });
      },
    );
  });

  // Edit / Save button
  $(document).on("click", "#btn_edit_ticket", function () {
    let btn = $(this);
    let ticketId = $("#ticketModal").data("ticket-id");
    let isEditing = $("#modal_issue").attr("contenteditable") === "true";
    let current_status = $("#ticketModal").data("current_status");

    // 🚫 Prevent editing if ticket is already resolved
    const status = (current_status || "").toString().trim().toLowerCase();
    if (["resolved", "in progress", "pending"].includes(status)) {
      const msg =
        status === "resolved"
          ? "This ticket has been resolved and cannot be edited. Thank you."
          : status === "in progress"
            ? "This ticket is currently in progress and cannot be edited."
            : "This ticket is currently pending and cannot be edited.";

      window.toastFire(msg, "info");
      return;
    }

    if (!isEditing) {
      // ✅ Enable Edit Mode
      $("#modal_issue")
        .attr("contenteditable", true)
        .addClass("border p-2 rounded bg-light");

      let currentInfo = modalOriginalData[ticketId].information;
      $("#modal_information").replaceWith(`
      <textarea id="modal_information" class="form-control border p-2 rounded bg-light" rows="4">${currentInfo}</textarea>
    `);

      let categoryOptions = $("#ticketCategory").html();
      $("#modal_category").replaceWith(`
      <select id="modal_category" class="form-select form-select-sm border p-2 rounded bg-light">
        ${categoryOptions}
      </select>
    `);
      $("#modal_category").val(modalOriginalData[ticketId].category);

      $("#modal_content").replaceWith(`
      <select id="modal_content" class="form-select form-select-sm border p-2 rounded bg-light">
        <option value="" disabled selected>Select Content...</option>
      </select>
    `);

      if (typeof window.loadContentOptions === "function") {
        window.loadContentOptions(
          $("#modal_category").val(),
          "#modal_content",
          "#contentWrapper",
          null,
          modalOriginalData[ticketId].content,
        );
      }

      $("#modal_category").on("change", function () {
        let selectedCategory = $(this).val();
        if (typeof window.loadContentOptions === "function") {
          window.loadContentOptions(
            selectedCategory,
            "#modal_content",
            "#contentWrapper",
          );
        }
      });

      btn
        .html('<i class="bi bi-check-lg me-1"></i> Save')
        .removeClass("btn-primary")
        .addClass("btn-success");
    } else {
      // 💾 Save Changes
      let updatedIssue = $("#modal_issue").text().trim();
      let updatedInfo = $("#modal_information").val().trim();
      let updatedCategory = $("#modal_category").val();
      let updatedContent = $("#modal_content").val();

      let original = modalOriginalData[ticketId];
      let isChanged =
        updatedIssue !== original.issue ||
        updatedInfo !== original.information ||
        updatedCategory !== original.category ||
        updatedContent !== original.content;

      if (!isChanged) {
        window.toastFire("No changes were made to this ticket.", "info");

        // Revert to read-only
        $("#modal_issue")
          .removeAttr("contenteditable")
          .removeClass("border p-2 rounded bg-light");

        $("#modal_information").replaceWith(`
        <p id="modal_information" class="fw-semibold text-dark mb-2">${original.information}</p>
      `);

        $("#modal_category").replaceWith(`
        <p id="modal_category" class="fw-semibold text-dark mb-2">${original.category}</p>
      `);

        $("#modal_content").replaceWith(`
        <p id="modal_content" class="fw-semibold text-dark mb-2">${
          original.content || ""
        }</p>
      `);

        btn
          .html('<i class="bi bi-pencil-square me-1"></i> Edit')
          .removeClass("btn-success")
          .addClass("btn-primary");
        return;
      }

      // ✅ Proceed with AJAX update
      ajax.post(
        "function_ticket_list.php",
        {
          action: "updateTicketDetails",
          ticket_id: ticketId,
          issue: updatedIssue,
          information: updatedInfo,
          category: updatedCategory,
          content: updatedContent,
          action_by: action_by,
        },
        function (resp) {
          if (resp.status_code === 200) {
            window.toastFire(
              resp.status_msg || "Ticket updated successfully!",
              "success",
            );

            $("#modal_issue")
              .removeAttr("contenteditable")
              .removeClass("border p-2 rounded bg-light");

            $("#modal_information").replaceWith(`
        <p id="modal_information" class="fw-semibold text-dark mb-2">${updatedInfo}</p>
      `);

            $("#modal_category").replaceWith(`
        <p id="modal_category" class="fw-semibold text-dark mb-2">${updatedCategory}</p>
        emp_name: selectedEmpName,
      `);

        action_by: action_by,
            $("#modal_content").replaceWith(`
        <p id="modal_content" class="fw-semibold text-dark mb-2">${
          updatedContent || ""
        }</p>
      `);

            modalOriginalData[ticketId] = {
              issue: updatedIssue,
              information: updatedInfo,
              category: updatedCategory,
              content: updatedContent,
            };

            btn
              .html('<i class="bi bi-pencil-square me-1"></i> Edit')
              .removeClass("btn-success")
              .addClass("btn-primary");
          } else {
            window.toastFire(
              "Failed to update ticket: " + resp.status_msg,
              "error",
            );
          }
        },
      );
    }
  });

  $(document).on("click", "#btn_audit_log", function () {
    const tierLevel = (localStorage.getItem("tier_level") || "USER").toUpperCase();
    if (shouldHideAuditLogButton(tierLevel)) {
      return;
    }

    const ticketId = Number($("#ticketModal").data("ticket-id") || 0);
    const ticketNo = $("#ticketModal").data("ticket-no") || "";

    if (!ticketId) {
      window.toastFire("Missing ticket ID.", "error");
      return;
    }

    loadAuditLogs(ticketId, ticketNo);
  });

  $("#ticketModal").on("hidden.bs.modal", function () {
    let ticketId = $("#ticketModal").data("ticket-id");
    if (modalOriginalData[ticketId]) {
      $("#modal_issue")
        .text(modalOriginalData[ticketId].issue)
        .removeAttr("contenteditable")
        .removeClass("border p-2 rounded bg-light");

      $("#modal_information").replaceWith(`
      <p id="modal_information" class="fw-semibold text-dark mb-2">${modalOriginalData[ticketId].information}</p>
    `);

      $("#modal_category").replaceWith(`
      <p id="modal_category" class="fw-semibold text-dark mb-2">${modalOriginalData[ticketId].category}</p>
    `);
      $("#modal_content").replaceWith(`
      <p id="modal_content" class="fw-semibold text-dark mb-2">${modalOriginalData[ticketId].content}</p>
    `);

      $("#btn_edit_ticket")
        .html('<i class="bi bi-pencil-square me-1"></i> Edit')
        .removeClass("btn-success")
        .addClass("btn-primary");
    }

      $("#auditLogModal").modal("hide");
  });

  // window.initActionPanel = function (ticketId, current_status) {
  //   let commentsPanel = document.getElementById("commentsPanel");
  //   let modalDialog = document.querySelector("#ticketModal .modal-dialog");
  //   let commentInputPanel = document.getElementById("commentInputPanel");
  //   let activityFeedPanel = document.getElementById("activityFeedPanel");
  //   let tier_level = (
  //     localStorage.getItem("tier_level") || "USER"
  //   ).toUpperCase();
  //   let itstaff = localStorage.getItem("employee_name") || "Unknown";
  //   let ticket_no = $("#ticketModal").data("ticket-no");

  //   if (
  //     !commentsPanel ||
  //     !modalDialog ||
  //     !commentInputPanel ||
  //     !activityFeedPanel
  //   )
  //     return;

  //   // Reset comment panel state
  //   commentInputPanel.disabled = false;
  //   commentInputPanel.style.display = "";
  //   commentInputPanel.placeholder = "Type your reply and press Enter...";
  //   let prevMessage = commentsPanel.querySelector(".resolved-message");
  //   if (prevMessage) prevMessage.remove();

  //   // If ticket is resolved
  //   if (current_status.toLowerCase() === "resolved") {
  //     if (tier_level !== "USER") {
  //       commentInputPanel.disabled = true;
  //       commentInputPanel.placeholder =
  //         "This ticket has been resolved. Comment not allowed.";
  //     } else {
  //       commentInputPanel.style.display = "none";

  //       let message = document.createElement("p");
  //       message.textContent =
  //         "This ticket has been resolved by our IT Department. Thank you.";
  //       message.style.fontStyle = "italic";
  //       message.style.color = "#666";
  //       message.className = "resolved-message";

  //       commentInputPanel.parentNode.appendChild(message);
  //     }
  //   } else if (tier_level === "USER") {
  //     commentInputPanel.disabled = true;
  //     commentInputPanel.placeholder = "Waiting for IT staff to respond...";
  //   }

  //   let empLabel = document.getElementById("empLabel");
  //   if (!empLabel) {
  //     empLabel = document.createElement("div");
  //     empLabel.id = "empLabel";
  //     empLabel.className = "mb-2 fw-bold text-primary";
  //     commentsPanel.prepend(empLabel);
  //   }
  //   empLabel.textContent = `Logged in as: ${itstaff}`;

  //   function loadConversation() {
  //     ajax.post(
  //       "function_action_remarks.php",
  //       { action: "getConversation", ticket_id: ticketId },
  //       function (response) {
  //         activityFeedPanel.innerHTML = "";
  //         let conversation = response.data || [];
  //         let hasITRemarks = false;

  //         conversation.forEach((msg) => {
  //           if (msg.role === "IT") hasITRemarks = true;

  //           let div = document.createElement("div");
  //           div.className = "d-flex mb-2";

  //           let bubble = document.createElement("div");
  //           bubble.style.maxWidth = "70%";
  //           bubble.className = "p-2 rounded";

  //           if (msg.role === "IT") {
  //             div.classList.add("justify-content-end");
  //             bubble.classList.add("bg-primary", "text-white");
  //           } else {
  //             div.classList.add("justify-content-start");
  //             bubble.classList.add("bg-light", "text-dark");
  //           }

  //           let createdDate = new Date(msg.created_at);
  //           let formattedDate = createdDate.toLocaleString(undefined, {
  //             year: "numeric",
  //             month: "short",
  //             day: "numeric",
  //             hour: "numeric",
  //             minute: "2-digit",
  //             hour12: true,
  //           });

  //           bubble.innerHTML = `
  //         <div><strong>${msg.author}</strong></div>
  //         <div>${msg.remarks}</div>
  //         <small class="d-block mt-1" style="font-size:0.75rem; opacity:0.7;">
  //           ${formattedDate}
  //         </small>
  //       `;

  //           div.appendChild(bubble);
  //           activityFeedPanel.appendChild(div);
  //         });

  //         activityFeedPanel.scrollTop = activityFeedPanel.scrollHeight;

  //         // Correctly enable input for USER if IT has replied and ticket is not resolved
  //         if (
  //           tier_level === "USER" &&
  //           hasITRemarks &&
  //           current_status.toLowerCase() !== "resolved"
  //         ) {
  //           let commentInput = document.getElementById("commentInputPanel");
  //           if (commentInput) {
  //             commentInput.disabled = false;
  //             commentInput.placeholder = "Type your reply and press Enter...";
  //           }
  //         }
  //       }
  //     );
  //   }

  //   // Adjust panel display
  //   function showCommentsPanel() {
  //     if (window.innerWidth <= 768) {
  //       commentsPanel.style.position = "absolute";
  //       commentsPanel.style.bottom = "0";
  //       commentsPanel.style.left = "0";
  //       commentsPanel.style.width = "100%";
  //       commentsPanel.style.maxWidth = "100%";
  //       commentsPanel.style.height = "50vh";
  //       modalDialog.style.maxWidth = "95%";
  //     } else {
  //       commentsPanel.style.position = "relative";
  //       commentsPanel.style.width = "500px";
  //       commentsPanel.style.maxWidth = "600px";
  //       commentsPanel.style.height = "auto";
  //       modalDialog.style.maxWidth = "1500px";
  //     }
  //     commentsPanel.style.opacity = 1;
  //   }

  //   showCommentsPanel();
  //   loadConversation();

  //   // Remove previous listener to prevent multiple triggers
  //   commentInputPanel.replaceWith(commentInputPanel.cloneNode(true));
  //   let newInput = document.getElementById("commentInputPanel");
  //   newInput.addEventListener("keypress", (e) => {
  //     if (e.key !== "Enter" || e.shiftKey || newInput.disabled) return;

  //     e.preventDefault();
  //     let comment = newInput.value.trim();
  //     if (!comment) return;

  //     ajax.post(
  //       "function_action_remarks.php",
  //       {
  //         action: "actionRemarks",
  //         ticket_id: ticketId,
  //         ticket_no: ticket_no,
  //         remarks: comment,
  //         employee_name: itstaff,
  //         tier_level: tier_level,
  //       },
  //       function () {
  //         loadConversation();
  //         newInput.value = "";
  //       }
  //     );
  //   });

  //   window.addEventListener("resize", showCommentsPanel);
  // };

  window.initActionPanel = function (
    ticketId,
    current_status,
    hasEscalatedAssignee = false,
  ) {
    const pageParam = new URLSearchParams(window.location.search).get("page") || "";
    const isHistoryView = pageParam.toLowerCase() === "history.view";

    let commentsPanel = document.getElementById("commentsPanel");
    let modalDialog = document.querySelector("#ticketModal .modal-dialog");
    let commentInputPanel = document.getElementById("commentInputPanel");
    let activityFeedPanel = document.getElementById("activityFeedPanel");
    let tier_level = (
      localStorage.getItem("tier_level") || "USER"
    ).toUpperCase();
    let itstaff = localStorage.getItem("employee_name") || "Unknown";
    let ticket_no = $("#ticketModal").data("ticket-no");

    if (
      !commentsPanel ||
      !modalDialog ||
      !commentInputPanel ||
      !activityFeedPanel
    )
      return;

    
    // ==================== RESET INPUT ====================
    commentInputPanel.disabled = false;
    commentInputPanel.style.display = "";
    commentInputPanel.placeholder = "Type your reply and press Enter...";

    if (isHistoryView) {
      commentInputPanel.disabled = true;
      commentInputPanel.placeholder = "Replies are disabled in History view.";
    }

    let prevMessage = commentsPanel.querySelector(".resolved-message");
    if (prevMessage) prevMessage.remove();

    // ==================== RESOLVE MODE ====================
    if (current_status.toLowerCase() === "resolved") {
      if (tier_level !== "USER") {
        commentInputPanel.disabled = true;
        commentInputPanel.placeholder =
          "This ticket has been resolved. Comment not allowed.";
      } else {
        commentInputPanel.style.display = "none";
        let message = document.createElement("p");
        message.textContent =
          "This ticket has been resolved by our IT Department. Thank you.";
        message.style.fontStyle = "italic";
        message.style.color = "#666";
        message.className = "resolved-message";
        commentInputPanel.parentNode.appendChild(message);
      }
    }

    // ==================== USER LABEL ====================
    let empLabel = document.getElementById("empLabel");
    if (!empLabel) {
      empLabel = document.createElement("div");
      empLabel.id = "empLabel";
      empLabel.className = "mb-2 fw-bold text-primary";
      commentsPanel.prepend(empLabel);
    }
    empLabel.textContent = `Logged in as: ${itstaff}`;

    // ==================== IMAGE ATTACHMENT SUPPORT ====================
    const attachBtn = document.getElementById("attachFileBtn");
    const hiddenInput = document.getElementById("hiddenFileInput");
    let attachments = [];

    if (attachBtn && hiddenInput) {
      attachBtn.addEventListener("click", () => hiddenInput.click());

      hiddenInput.addEventListener("change", (e) => {
        handleFiles(e.target.files);
        hiddenInput.value = ""; // allow re-select same file
      });
    }

    // ==================== IMAGE PASTE SUPPORT ====================
    if (!window.__ticketPasteListenerAdded) {
      window.__ticketPasteListenerAdded = true;

      document.addEventListener("paste", function (event) {
        let items = event.clipboardData?.items || [];
        for (let item of items) {
          if (item.type.startsWith("image/")) {
            handleFiles([item.getAsFile()]);
          }
        }
      });
    }

    function handleFiles(files) {
      for (let file of files) {
        if (!file.type.startsWith("image/")) continue;
        attachments.push(file);

        let reader = new FileReader();
        reader.onload = function (e) {
          let preview = document.createElement("div");
          preview.className = "attachment-preview";
          preview.innerHTML = `
          <img src="${e.target.result}">
          <div class="remove-attachment">&times;</div>
        `;
          activityFeedPanel.prepend(preview);

          preview
            .querySelector(".remove-attachment")
            .addEventListener("click", () => {
              preview.remove();
              attachments = attachments.filter((f) => f !== file);
            });
        };
        reader.readAsDataURL(file);
      }
    }

    // ==================== LOAD CONVERSATION ====================
    function loadConversation() {
      ajax.post(
        "function_action_remarks.php",
        { action: "getConversation", ticket_id: ticketId },
        function (response) {
          activityFeedPanel.innerHTML = "";
          let conversation = response.data || [];
          let hasITRemarks = false;
          let userMessageCount = 0;
          let firstMessageRole = "";

          conversation.forEach((msg, index) => {
            const msgRole = (msg.role || "").toString().toUpperCase();
            if (index === 0) firstMessageRole = msgRole;
            if (msgRole === "IT") hasITRemarks = true;
            if (msgRole === "USER") userMessageCount += 1;

            let div = document.createElement("div");
            div.className = "d-flex mb-2";

            let bubble = document.createElement("div");
            bubble.style.maxWidth = "70%";
            bubble.className = "p-2 rounded position-relative";

            if (msg.role === "IT") {
              div.classList.add("justify-content-end");
              bubble.classList.add("bg-primary", "text-white");
            } else {
              div.classList.add("justify-content-start");
              bubble.classList.add("bg-light", "text-dark");
            }

            let createdDate = new Date(msg.created_at);
            let now = new Date();
            let diffMinutes = (now - createdDate) / (1000 * 60);
            let canStillEdit = diffMinutes <= 5;
            let showEdit =
              msg.author === itstaff &&
              current_status.toLowerCase() !== "resolved" &&
              canStillEdit;

            let formattedDate = createdDate.toLocaleString(undefined, {
              year: "numeric",
              month: "short",
              day: "numeric",
              hour: "numeric",
              minute: "2-digit",
              hour12: true,
            });

            let attachmentHTML = "";
            if (msg.attachments && msg.attachments.length > 0) {
              attachmentHTML += `<div class="mt-2">`;
              msg.attachments.forEach((file) => {
                attachmentHTML += `
                <img src="frontend/assets/ticket_attachments/${file}"
                  onclick="window.open('frontend/assets/ticket_attachments/${file}','_blank')"
                  class="img-thumbnail me-2 mb-2"
                  style="max-width:150px; cursor:pointer; border-radius:6px;">
              `;
              });
              attachmentHTML += `</div>`;
            }

            bubble.innerHTML = `
            <div><strong>${msg.author}</strong></div>
            <div class="message-text" data-id="${msg.id}">
              ${msg.remarks}${
                msg.edited == 1
                  ? " <span class='edited-tag'>(edited)</span>"
                  : ""
              }
            </div>
            ${attachmentHTML}
            <small class="d-block mt-1" style="font-size:0.75rem; opacity:0.7;">
              ${formattedDate}
            </small>
            ${
              showEdit
                ? `<i class="bi bi-pencil-square edit-btn"
                    style="position:absolute; bottom:5px; right:8px;
                    cursor:pointer; font-size:1rem;"></i>`
                : ""
            }
          `;

            div.appendChild(bubble);
            activityFeedPanel.appendChild(div);

            // =================== EDIT HANDLER (ADDED BACK) ===================
            if (showEdit) {
              let editBtn = bubble.querySelector(".edit-btn");

              editBtn.addEventListener("click", function () {
                let msgText = bubble.querySelector(".message-text");
                let msgId = msgText.dataset.id;

                let originalText =
                  msgText.dataset.original ||
                  msgText.textContent.replace("(edited)", "").trim();

                msgText.dataset.original = originalText;

                if (bubble.querySelector(".editArea")) {
                  bubble.querySelector(".edit-container")?.remove();
                  msgText.textContent =
                    originalText + (msg.edited == 1 ? " (edited)" : "");
                  return;
                }

                bubble.insertAdjacentHTML(
                  "beforeend",
                  `<div class="edit-container mt-2">
                  <textarea class="form-control editArea"
                    data-id="${msgId}"
                    style="font-size:0.9rem; height:100px; resize:vertical;">${originalText}</textarea>
                </div>`,
                );

                let editArea = bubble.querySelector(".editArea");
                editArea.focus();

                editArea.addEventListener("keypress", function (e) {
                  if (e.key === "Enter" && !e.shiftKey) {
                    e.preventDefault();
                    let updatedText = editArea.value.trim();
                    if (!updatedText) return;

                    ajax.post(
                      "function_action_remarks.php",
                      {
                        action: "editRemarks",
                        message_id: msgId,
                        remarks: updatedText,
                        tier_level: tier_level,
                      },
                      function () {
                        loadConversation();
                      },
                    );
                  }
                });
              });
            }
          });

          activityFeedPanel.scrollTop = activityFeedPanel.scrollHeight;

          // ==================== USER INPUT CONTROL ====================
          if (isHistoryView) {
            commentInputPanel.disabled = true;
            commentInputPanel.placeholder = "Replies are disabled in History view.";
          } else if (tier_level === "USER") {
            const userStartedConversation = firstMessageRole === "USER";
            const replyThreshold = userStartedConversation ? 2 : 1;
            const shouldUseReplyPlaceholder = userMessageCount >= replyThreshold;

            if (current_status.toLowerCase() === "resolved") {
              commentInputPanel.disabled = true;
              commentInputPanel.placeholder = "This ticket has been resolved.";
            } else if (hasEscalatedAssignee) {
              commentInputPanel.disabled = false;
              commentInputPanel.placeholder =
                shouldUseReplyPlaceholder
                  ? "Type your reply and press Enter..."
                  : "Type your follow-up and press Enter...";
            } else if (hasITRemarks) {
              commentInputPanel.disabled = false;
              commentInputPanel.placeholder =
                "Type your reply and press Enter...";
            } 
            // else {
            //   commentInputPanel.disabled = true;
            //   commentInputPanel.placeholder =
            //     "Waiting for IT staff...";
            // }
          }
        },
      );
    }

    // ==================== PANEL LAYOUT ====================
    function showCommentsPanel() {
      if (window.innerWidth <= 768) {
        commentsPanel.style.position = "absolute";
        commentsPanel.style.bottom = "0";
        commentsPanel.style.left = "0";
        commentsPanel.style.width = "100%";
        commentsPanel.style.height = "50vh";
        modalDialog.style.maxWidth = "95%";
      } else {
        commentsPanel.style.position = "relative";
        commentsPanel.style.width = "500px";
        commentsPanel.style.height = "auto";
        modalDialog.style.maxWidth = "1500px";
      }
      commentsPanel.style.opacity = 1;
    }

    showCommentsPanel();
    loadConversation();

    // ==================== SEND MESSAGE ====================
    commentInputPanel.replaceWith(commentInputPanel.cloneNode(true));
    commentInputPanel = document.getElementById("commentInputPanel");

    commentInputPanel.addEventListener("keypress", function (e) {
      if (e.key !== "Enter" || e.shiftKey || commentInputPanel.disabled) return;
      e.preventDefault();

      let comment = commentInputPanel.value.trim();
      if (!comment && attachments.length === 0) return;

      let formData = new FormData();
      formData.append("action", "actionRemarks");
      formData.append("ticket_id", ticketId);
      formData.append("ticket_no", ticket_no);
      formData.append("remarks", comment);
      formData.append("employee_name", itstaff);
      formData.append("tier_level", tier_level);

      attachments.forEach((file) => formData.append("attachments[]", file));

      $.ajax({
        url: "backend/tickets/function_action_remarks.php",
        type: "POST",
        data: formData,
        contentType: false,
        processData: false,
        success: function () {
          commentInputPanel.value = "";
          attachments = [];
          document
            .querySelectorAll(".attachment-preview")
            .forEach((el) => el.remove());
          loadConversation();
        },
      });
    });

    window.addEventListener("resize", showCommentsPanel);
  };

  // ================================
  //      END INIT ACTION PANEL
  // ================================
  // const attachBtn = document.getElementById("attachFileBtn");
  // const hiddenInput = document.getElementById("hiddenFileInput");

  // attachBtn.addEventListener("click", () => {
  //   hiddenInput.click();
  // });

  // hiddenInput.addEventListener("change", (event) => {
  //   const file = event.target.files[0];
  //   if (file) {
  //     const feed = document.getElementById("activityFeedPanel");
  //     const fileItem = document.createElement("div");
  //     fileItem.textContent = `📎 ${file.name}`;
  //     fileItem.className = "mb-1";
  //     feed.prepend(fileItem);
  //   }
  // });
});