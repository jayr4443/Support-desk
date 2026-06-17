$(function () {
  let dashboardElement = $("#totalTickets");
  if (!dashboardElement.length) return;

  let ajax = new AjaxManager("backend/dashboard/");

  function loadDashboardCounts(buttonRef) {
    let originalHTML = buttonRef?.html() || "";

    if (buttonRef) buttonRef.prop("disabled", true).html("Loading... ⏳");

    ajax.request({
      url: "function_dashboard_count.php",
      method: "POST",
      data: {
        action: "getDashboardCount",
        fromDate: window.filterFromDate || "",
        toDate: window.filterToDate || "",
      },
      onSuccess: function (res) {
        let data = res.data ?? res;

        $("#totalTickets").text(data.total_tickets ?? 0);
        $("#openTickets").text(data.open_tickets ?? 0);
        $("#inProgressTickets").text(data.in_progress_tickets ?? 0);
        $("#pendingTickets").text(data.pending_tickets ?? 0);
        $("#resolvedTickets").text(data.resolved_tickets ?? 0);
        $("#overDue").text(data.overdue_tickets ?? 0);

        $("#lowPriority").text(data.low_priorities ?? 0);
        $("#mediumPriority").text(data.medium_priorities ?? 0);
        $("#highPriority").text(data.high_priorities ?? 0);
        $("#criticalPriority").text(data.critical_priorities ?? 0);

        // Restore button HTML
        if (buttonRef) buttonRef.prop("disabled", false).html(originalHTML);
      },
      onError: function (xhr, status, error) {
        console.error("❌ Dashboard error:", status, error);
        // Restore button even on error
        if (buttonRef) buttonRef.prop("disabled", false).html(originalHTML);
      },
    });
  }

  let $filterBtn = $("#filterBtn");
  if ($filterBtn.length) {
    $filterBtn.on("click", () => loadDashboardCounts($filterBtn));
  }

  // Reload automatically if filters change
  $("#fromDate, #toDate").on("change", () => loadDashboardCounts());

  // Initial load
  loadDashboardCounts();

  $(document).ready(function () {
    $("#exportExcelBtn").removeClass("d-none");

    $("#exportExcelBtn").on("click", async function () {
      let filterBtn = $("#filterBtn");
      let isFilterLoading =
        filterBtn.prop("disabled") || filterBtn.text().includes("Loading");

      if (isFilterLoading) {
        window.toastFire("⚠️ Please wait data is still loading.", "warning");
        return;
      }

      let fromDate = $("#fromDate").val();
      let toDate = $("#toDate").val();

      // ✅ Validation checks
      if (!fromDate || !toDate) {
        window.toastFire("⚠️ Please select both From and To dates.", "warning");
        return;
      }

      if (new Date(fromDate) > new Date(toDate)) {
        window.toastFire(
          "⚠️ 'From' date cannot be later than 'To' date.",
          "warning"
        );
        return;
      }

      // ✅ Collect dashboard data
      let statsData = {
        "Total Tickets": $("#totalTickets").text(),
        "Open Tickets": $("#openTickets").text(),
        "In Progress": $("#inProgressTickets").text(),
        Pending: $("#pendingTickets").text(),
        Resolved: $("#resolvedTickets").text(),
        Overdue: $("#overDue").text(),
      };

      let priorityData = {
        Critical: $("#criticalPriority").text(),
        High: $("#highPriority").text(),
        Medium: $("#mediumPriority").text(),
        Low: $("#lowPriority").text(),
      };

      function getChartData(chartId) {
        let chart = Chart.getChart(chartId);
        if (!chart) return null;
        return {
          labels: chart.data.labels,
          datasets: chart.data.datasets.map((ds) => ({
            label: ds.label,
            data: ds.data,
          })),
        };
      }

      let charts = {
        "Tickets by Support": getChartData("supportTechChart"),
        "Tickets by Department": getChartData("departmentChart"),
        "Tickets by Employee": getChartData("employeeTicketChart"),
        "Tickets by Category": getChartData("categoryChart"),
        "Tickets by Content": getChartData("contentChart"),
        "Monthly Support Graph": getChartData("monthlySupportChart"),
      };

      let exportData = {
        fromDate,
        toDate,
        stats: statsData,
        priority: priorityData,
        charts,
      };

      try {
        $("#exportExcelBtn").prop("disabled", true).text("Exporting...");

        let response = await fetch("report/export_dashboard_excel.php", {
          method: "POST",
          headers: {
            "Content-Type": "application/x-www-form-urlencoded",
          },
          body: new URLSearchParams({
            dashboardData: JSON.stringify(exportData),
          }),
        });

        if (!response.ok) throw new Error("Network response failed.");

        let blob = await response.blob();
        let url = window.URL.createObjectURL(blob);
        let a = document.createElement("a");
        a.href = url;
        a.download = `dashboard_report_${fromDate}_to_${toDate}.xlsx`;
        document.body.appendChild(a);
        a.click();
        a.remove();
        window.URL.revokeObjectURL(url);

        $("#exportExcelBtn").prop("disabled", false).text("Export to Excel");
      } catch (err) {
        console.error(err);
        window.toastFire("⚠️ Failed to export Excel file.", "error");
        $("#exportExcelBtn").prop("disabled", false).text("Export to Excel");
      }
    });
  });
});
