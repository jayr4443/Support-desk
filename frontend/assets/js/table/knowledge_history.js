$(function () {
  const tierLevel = (localStorage.getItem("tier_level") || "").toUpperCase();
  const isUser = tierLevel === "USER";
  const pageParam = new URLSearchParams(window.location.search).get("page") || "";
  const isHistoryPage = pageParam === "history.view";
  const isKnowledgePage = pageParam === "knowledge_base.view";
  const tableLiveRefreshMs = 8000;
  let tableLiveRefreshTimer = null;
  let lastKnowledgeSignature = "";

  const shouldHideAuditLogButton = (() => {
    const normalized = String(localStorage.getItem("tier_level") || "")
      .trim()
      .toUpperCase();

    return normalized === "USER" || normalized === "TIER 1" || normalized === "TIER 2";
  })();

  const shouldHideExcelButton = (() => {
    const normalized = String(localStorage.getItem("tier_level") || "")
      .trim()
      .toUpperCase();

    return normalized === "USER" || normalized === "TIER 1" || normalized === "TIER 2";
  })();
  
      function formatDateTime(dateStr) {
      if (!dateStr) return "N/A";
      let date = new Date(dateStr);
      if (isNaN(date)) return dateStr;
      return date.toLocaleString("en-US", {
        year: "numeric",
        month: "short",
        day: "numeric",
        hour: "numeric",
        minute: "2-digit",
        second: "2-digit",
        hour12: true,
      });
    }
    
    // function formatTimeOnly(timeStr) {
    //   if (!timeStr || !/^\d{2}:\d{2}:\d{2}$/.test(timeStr)) return "N/A";
    //   let [hour, minute, second] = timeStr.split(":").map(Number);
    //   let date = new Date();
    //   date.setHours(hour, minute, second);
    //   return date.toLocaleTimeString("en-US", {
    //     hour: "numeric",
    //     minute: "2-digit",
    //     second: "2-digit",
    //     hour12: true,
    //   });
    // }

  if (isUser) {
    $("#priorityHeader").hide();
    $("#durationHeader").hide();
    $("#overdueHeader").hide();
    $("#slaMetHeader").hide();
    $("#slaReponseTime").hide();
    $("#slaStatusHeader").hide();
  }

  if (isKnowledgePage)
  {
    $("#durationHeader").hide();
    $("#overdueHeader").hide();
    $("#slaMetHeader").hide();
  }

  $("#exportBtnContainer").toggleClass("d-none", shouldHideExcelButton);
  $("#voidedBtnContainer").toggleClass("d-none", isUser);

  function hasOpenTableOverlay() {
    return $(".modal.show, .offcanvas.show").length > 0;
  }

  function startTableLiveRefresh() {
    if (!(isHistoryPage || isKnowledgePage) || tableLiveRefreshTimer) return;

    tableLiveRefreshTimer = window.setInterval(() => {
      if (document.hidden || hasOpenTableOverlay()) return;
      if (typeof loadTickets === "function") {
        loadTickets();
      }
    }, tableLiveRefreshMs);

    document.addEventListener("visibilitychange", () => {
      if (!document.hidden && (isHistoryPage || isKnowledgePage) && !hasOpenTableOverlay() && typeof loadTickets === "function") {
        loadTickets();
      }
    });

    window.addEventListener("focus", () => {
      if ((isHistoryPage || isKnowledgePage) && !hasOpenTableOverlay() && typeof loadTickets === "function") {
        loadTickets();
      }
    });
  }

  if (isHistoryPage) {
    empid = localStorage.getItem("empid") || "";
    // let today = new Date().toISOString().split("T")[0];
    // $("#fromDate").val(today);
    // $("#toDate").val(today);
  }

  function formatOverdueTime(overdue) {
  if (!overdue || overdue === "0" || overdue === "00:00:00") return "-";

  // matches "HH:MM:SS" (hours can be > 23 depending on DB type)
  const m = String(overdue).match(/^(\d+):([0-5]\d):([0-5]\d)$/);
  if (!m) return String(overdue); // fallback if backend sends different format

  const hours = Number(m[1]);
  const minutes = Number(m[2]);
  const seconds = Number(m[3]);

  if (hours > 0) return `${hours}h ${minutes}m`;
  if (minutes > 0) return `${minutes}m ${seconds}s`;
  return `${seconds}s`;
  }

  let tbodySelector = "#TableBody";
  let paginationSelector = "#paginationContainer";

  let allKnowledgeTickets = [];
  let ticketsPerPage = 10;
  let currentPage = 1;

  // 🧭 Pagination Renderer
  function renderPage(page) {
    let tbody = $(tbodySelector);
    let pagination = $(paginationSelector);
    tbody.empty();
    pagination.empty();

    let totalTickets = allKnowledgeTickets.length;
    let totalPages = Math.ceil(totalTickets / ticketsPerPage);
    if (totalTickets === 0) {
      tbody.html(
        `<tr><td colspan="14" class="text-center">No records found</td></tr>`
      );
      return;
    }

    page = Math.max(1, Math.min(page, totalPages));
    currentPage = page;

    let start = (page - 1) * ticketsPerPage;
    let end = start + ticketsPerPage;
    let tickets = allKnowledgeTickets.slice(start, end);

    let statusColors = {
      "In Progress": "primary",
      Open: "danger",
      Pending: "warning",
      Resolved: "success",
    };
    let priorityColors = {
      Low: "success",
      Medium: "info",
      High: "warning",
      // Critical: "danger",
    };

    tickets.forEach((row) => {
      let statusBadge = `<span class="badge bg-${
        statusColors[row.current_status] || "secondary"
      }">${row.current_status}</span>`;
      let priorityBadge = `<span class="badge bg-${
        priorityColors[row.priority] || "secondary"
      }">${row.priority}</span>`;

      tbody.append(`
  <tr class="ticket-row" style="cursor:pointer;"
      data-details='${JSON.stringify(row).replace(/'/g, "&apos;")}'>
      
    <td class="fw-bold border rounded shadow-sm p-2 text-center">
      ${row.ticket_no}
    </td>
    <td>${row.fullname}</td>
    <td>${row.department}</td>
    <td>${row.support_category}</td>
    <td>${row.content || "N/A"}</td>
    <td>${row.additional_information}</td>
    <td>${statusBadge}</td>

    ${!isUser ? `<td>${priorityBadge}</td>` : ``}
    
    ${(!isUser && !isKnowledgePage) ? `<td>${formatOverdueTime(row.duration_time ?? "-")}</td>` : ``}
    ${(!isUser && !isKnowledgePage) ? `<td>${formatOverdueTime(row.overdue_time ?? "-")}</td>` : ``}

    ${
      (!isUser && !isKnowledgePage)
        ? `
  <td style="
    font-weight: bold;
    color: ${
      row.sla_status_text === "SLA Met"
        ? "green"
        : row.sla_status_text === "SLA Pending"
        ? "orange"
        : row.sla_status_text === "SLA Not Met"
        ? "red"
        : row.sla_status_text === "SLA Breached"
        ? "darkred"
        : "black"
    }">
    ${row.sla_status_text ?? "-"}
  </td>`: ``}
    ${(!isUser && !isKnowledgePage) ? `<td>${formatOverdueTime(row.response_time ?? "-")}</td>` : ``}
    ${(!isUser && !isKnowledgePage) ? `
<td>
  ${(() => {
    let status = row.response_status ?? "-";
    let color = "secondary";

    if (status === "Responded on time") color = "success";
    else if (status === "Responded late") color = "danger";
    else if (status === "Overdue") color = "danger";
    else if (status === "Pending") color = "secondary";

    return `<span class="badge bg-${color}">${status}</span>`;
  })()}
</td>
` : ``}
  </tr>
`);
    });

    // 🧩 Pagination controls
    let paginationHTML = `
      <nav>
        <ul class="pagination justify-content-center">
          <li class="page-item ${page === 1 ? "disabled" : ""}">
            <a class="page-link" href="#" data-page="${page - 1}">Previous</a>
          </li>
          ${Array.from({ length: totalPages }, (_, i) => {
            let p = i + 1;
            return `<li class="page-item ${p === page ? "active" : ""}">
                      <a class="page-link" href="#" data-page="${p}">${p}</a>
                    </li>`;
          }).join("")}
          <li class="page-item ${page === totalPages ? "disabled" : ""}">
            <a class="page-link" href="#" data-page="${page + 1}">Next</a>
          </li>
        </ul>
      </nav>
    `;
    pagination.html(paginationHTML);
  }

  // Delegate pagination click once (⚡ efficient)
  $(document).on("click", `${paginationSelector} a.page-link`, function (e) {
    e.preventDefault();
    let newPage = parseInt($(this).data("page"));
    if (!isNaN(newPage)) renderPage(newPage);
  });

  // 🚀 Load Tickets (AJAX)
  function loadTickets() {
    const today = new Date().toISOString().split("T")[0]; 
    const fromRaw = $("#fromDate").val(); 
    const toRaw = $("#toDate").val();     

    // Blocks manual typing
    if (fromRaw && fromRaw > today) {
      window.toastFire("From date cannot be in the future.", "warning");
      $("#fromDate").focus();
      return;
    }
    if (toRaw && toRaw > today) {
      window.toastFire("To date cannot be in the future.", "warning");
      $("#toDate").focus();
      return;
    }

    // ✅ Block invalid range
    if (fromRaw && toRaw && fromRaw > toRaw) {
      window.toastFire("'From' date cannot be later than 'To' date.", "warning");
      $("#toDate").focus();
      return;
    }

    let fromDate = fromRaw ? fromRaw + " 00:00:00" : "";
    let toDate = toRaw ? toRaw + " 23:59:59" : "";

    let search = $("#searchBar").val();
    let statusFilter = $("#statusFilter").val() || "";
    let priorityFilter = $("#priorityFilter").val() || "";
    let empid = localStorage.getItem("empid");
    let tier_level = localStorage.getItem("tier_level");

    // 🎯 FORCE RESOLVED STATUS FOR KNOWLEDGE BASE
    if (isKnowledgePage) {
        statusFilter = "Resolved";
    }

    let ajax = new AjaxManager("backend/table/");

    ajax.request({
      url: "function_knowledge_history.php",
      method: "POST",
      data: {
        action: "getKnowledgeFilter",
        fromDate,
        toDate,
        search,
        statusFilter,
        priorityFilter,
        empid,
        tier_level,
      },
    onSuccess: function (res) {
      let tbody = $(tbodySelector);
      let pagination = $(paginationSelector);

      if (res.status_code !== 200) {
        tbody.empty();
        tbody.html(
          `<tr><td colspan="14" class="text-center">Error: ${res.status_msg}</td></tr>`
        );
        pagination.empty();
        return;
      }

      if (res.data && res.data.length > 0) {
        const nextSignature = res.data_signature || "";
        
        // IMPORTANT: If nothing changed, do absolutely nothing. The old table stays visible!
        if (nextSignature === lastKnowledgeSignature) {
          return;
        }

        // Only update data and re-render if the signature is different
        lastKnowledgeSignature = nextSignature;
        allKnowledgeTickets = res.data;
        
        // Re-render the current page to prevent snapping the user back to page 1 unexpectedly
        renderPage(typeof currentPage !== 'undefined' ? currentPage : 1);
      } else {
        lastKnowledgeSignature = "";
        allKnowledgeTickets = [];
        tbody.empty();
        tbody.html(
          `<tr><td colspan="14" class="text-center">No records found</td></tr>`
        );
        pagination.empty();
      }
    },
    onError: function () {
      let tbody = $(tbodySelector);
      tbody.empty();
      tbody.html(
        `<tr><td colspan="14" class="text-center">Error loading data</td></tr>`
      );
    },
  });
}

  // 🎯 Filter button click
  $("#filterBtnContainer").on("click", loadTickets);

  // 📤 Excel export
  $("#exportBtnContainer").on("click", async function () {
    let filterBtn = $("#filterBtnContainer");
    let isFilterLoading =
      filterBtn.prop("disabled") || filterBtn.text().toLowerCase().includes("loading");

    if (isFilterLoading) {
      window.toastFire("⚠️ Please wait — data is still loading.", "warning");
      return;
    }

    let fromDate = $("#fromDate").val();
    let toDate = $("#toDate").val();

    if (fromDate && toDate && new Date(fromDate) > new Date(toDate)) {
      window.toastFire("⚠️ 'From' date cannot be later than 'To' date.", "warning");
      return;
    }

    let payload = {
      fromDate: fromDate ? fromDate + " 00:00:00" : "",
      toDate: toDate ? toDate + " 23:59:59" : "",
      search: $("#searchBar").val() || "",
      statusFilter: $("#statusFilter").val() || "",
      priorityFilter: $("#priorityFilter").val() || "",
      empid: localStorage.getItem("empid") || "",
      tier_level: localStorage.getItem("tier_level") || "",
    };

    try {
      $(this).prop("disabled", true).text("Exporting...");

      let response = await fetch("report/export_knowledge_base_excel.php", {
        method: "POST",
        headers: { "Content-Type": "application/x-www-form-urlencoded" },
        body: new URLSearchParams(payload),
      });

      if (!response.ok) throw new Error("Network response failed.");

      let blob = await response.blob();
      let url = window.URL.createObjectURL(blob);
      let a = document.createElement("a");
      a.href = url;
      let fromLabel = fromDate || "all";
      let toLabel = toDate || "all";
      a.download = `knowledge_base_report_${fromLabel}_to_${toLabel}.xlsx`;
      document.body.appendChild(a);
      a.click();
      a.remove();
      window.URL.revokeObjectURL(url);

      $(this).prop("disabled", false).html('<i class="bi bi-file-earmark-excel-fill me-1"></i> Excel');
    } catch (err) {
      console.error(err);
      window.toastFire("⚠️ Failed to export Excel file.", "error");
      $(this).prop("disabled", false).html('<i class="bi bi-file-earmark-excel-fill me-1"></i> Excel');
    }
  });
  if (isHistoryPage || isKnowledgePage) loadTickets();
  startTableLiveRefresh();

  // ==========================================
  // VOIDED TICKETS MODAL LOGIC
  // ==========================================

  // 1. Helper function to open the modal
  function showVoidedTicketsModal() {
    const modalEl = document.getElementById("voidedTicketsModal");
    const modal = bootstrap.Modal.getOrCreateInstance(modalEl);
    modal.show();
  }

  // 2. Fetch data function (Connect this to your actual PHP backend)
  function loadVoidedTickets() {
    const tbody = $("#voidedTicketsTbody");
    // Set loading state
    tbody.html(`<tr><td colspan="5" class="text-center text-muted">Fetching voided tickets...</td></tr>`);
    
    // AJAX code commented out for now as requested
  }

  // 3. Click event listener for your button
  $("#voidedBtnContainer").on("click", function (e) {
    e.preventDefault(); 
    showVoidedTicketsModal();
    loadVoidedTickets(); // Call the fetch function when the modal opens
  });

  // 🧩 Modal handling (unchanged)
  $(document).on("click", `${tbodySelector} .ticket-row`, function () {
    let rawData = $(this).attr("data-details");
    let ticketData;
    try {
      ticketData = JSON.parse(rawData.replace(/&apos;/g, "'"));
    } catch (error) {
      console.error("❌ Failed to parse ticket data:", error);
      window.toastFire("Error reading ticket details.", "error");
      return;
    }
    if (!ticketData.ticket_id) {
      window.toastFire(
        "This record does not have a valid Ticket ID.",
        "warning"
      );
      return;
    }

    ModalHelper.renderAttachment("#modal_attachment", ticketData.attachment);
    ModalHelper.renderSLAInfo(ticketData);

    let tier_level = (
      localStorage.getItem("tier_level") || "USER"
    ).toUpperCase();

    $("#ticketModal")
      .data("ticket-id", ticketData.ticket_id)
      .data("ticket-no", ticketData.ticket_no || "");

    if (shouldHideAuditLogButton) {
      $("#btn_audit_log").hide();
    } else {
      $("#btn_audit_log").show();
    }

    $("#modal_date_created").text(formatDateTime(ticketData.date_created));
    $("#modal_last_updated").text(
      formatDateTime(ticketData.last_status_change)
    );
    $("#modal_date_resolved").text(formatDateTime(ticketData.date_resolved));

    if (tier_level === "USER") {
      $("#sla_met_container").hide();
      $("#sla_due_container").hide();
      $("#sla_start_container").hide();
    } else {
      $("#modal_sla_start").text(formatDateTime(ticketData.sla_start));
      $("#modal_sla_due").text(formatDateTime(ticketData.sla_due));
      $("#modal_sla_met").text(formatDateTime(ticketData.sla_met));
    }

    $("#modal_escalated_date").text(formatDateTime(ticketData.escalated_at));
    $("#modal_escalated_remarks").text(ticketData.escalated_remarks || "N/A");
    $("#modal_resolved_remarks").text(ticketData.resolved_remarks || "N/A");

    $("#commentInputPanel").hide();
    initActionPanel(ticketData.ticket_id, ticketData.current_status);
    $("#ticketModal").modal("show");
  });
});
