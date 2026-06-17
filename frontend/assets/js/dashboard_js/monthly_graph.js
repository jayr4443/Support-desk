$(function () {
  const chartCanvas = document.getElementById("monthlySupportChart");
  if (!chartCanvas) return;

  const ctxMonthly = chartCanvas.getContext("2d");
  let monthlyChartInstance = null;
  const ajax = new AjaxManager("backend/dashboard/");

  function loadMonthlyChart() {
    ajax.request({
      url: "function_monthly_graph.php",
      method: "POST",
      data: {
        action: "getMonthlySupport",
        fromDate: window.filterFromDate || "",
        toDate: window.filterToDate || "",
      },
      onSuccess: function (res) {
        if (!res || !res.data) return;

        const data = res.data;

        if (monthlyChartInstance) monthlyChartInstance.destroy();

        monthlyChartInstance = new Chart(ctxMonthly, {
          type: "line",
          data: {
            labels: data.labels,
          datasets: [
            {
              label: "Resolved",
              data: data.Resolved,
              borderColor: "#165f27", // Darker green
              backgroundColor: "rgba(30, 126, 52, 0.1)", // Higher opacity fill
              borderWidth: 2,
              tension: 0.3,
              fill: true,
            },
            {
              label: "In Progress",
              data: data.InProgress,
              borderColor: "#0056b3", // Darker blue
              backgroundColor: "rgba(0, 86, 179, 0.1)", // Higher opacity fill
              borderWidth: 2,
              tension: 0.3,
              fill: true,
            },
            {
              label: "Pending",
              data: data.Pending,
              borderColor: "#d39e00", // Darker yellow/mustard
              backgroundColor: "rgba(211, 158, 0, 0.1)", // Higher opacity fill
              borderWidth: 2,
              tension: 0.3,
              fill: true,
            },
            {
              label: "Open",
              data: data.Open,
              borderColor: "#bd2130", // Darker red
              backgroundColor: "rgba(189, 33, 48, 0.1)", // Higher opacity fill
              borderWidth: 2,
              tension: 0.3,
              fill: true,
            },
          ],
          },
          options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
              legend: {
                display: true,
                position: "top",
              },
              title: {
                display: true,
                text: "Monthly Support Tickets",
              },
            },
            scales: {
              y: {
                beginAtZero: true,
                ticks: { stepSize: 1 },
              },
            },
          },
        });
      },
      onError: function (xhr, status, error) {
        console.error("Monthly chart error:", error);
      },
    });
  }

  // Load chart if element exists
  loadMonthlyChart();

  // Filter button trigger
  if (window.filterBtn) {
    window.filterBtn.addEventListener("click", loadMonthlyChart);
  }
});
