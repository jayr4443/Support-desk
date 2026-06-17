// $(function () {
//   const chartElement = document.getElementById("employeeTicketChart");
//   if (!chartElement) return;

//   let ajax = new AjaxManager("backend/dashboard/");
//   let employeeChart = null;

//   function loadEmployeeChart() {
//     ajax.request({
//       url: "function_client_count.php",
//       method: "POST",
//       data: {
//         action: "getClientCount",
//         fromDate: window.filterFromDate,
//         toDate: window.filterToDate,
//       },
//       onSuccess: function (res) {
//         if (res.status_code === 200 && res.data && res.data.length > 0) {
//           const labels = res.data.map((row) => row.display_name);
//           const counts = res.data.map((row) => row.ticket_count);

//           // 🎨 Friendly colors (instead of random RGB)
//           const colors = labels.map((_, i) => {
//             const hue = (i * 45) % 360;
//             return `hsl(${hue}, 60%, 70%)`;
//           });

//           if (employeeChart) {
//             employeeChart.destroy();
//           }

//           employeeChart = new Chart(chartElement.getContext("2d"), {
//             type: "pie",
//             data: {
//               labels: labels,
//               datasets: [
//                 {
//                   label: "Tickets",
//                   data: counts,
//                   backgroundColor: colors,
//                   borderWidth: 1,
//                 },
//               ],
//             },
//             options: {
//               responsive: true,
//               plugins: {
//                 legend: {
//                   display: true,
//                   position: "bottom",
//                   labels: {
//                     boxWidth: 15,
//                     padding: 10,
//                     font: { size: 12 },
//                   },
//                 },
//                 tooltip: { enabled: true },
//               },
//             },
//           });

//           $("#employeeTicketChart").show();
//           $("#client-msg").remove();
//         } else {
//           $("#employeeTicketChart").hide();
//           if (!$("#client-msg").length) {
//             $("#employeeTicketChart")
//               .parent()
//               .append(
//                 "<p id='client-msg' class='text-muted text-center'>No client has ticket for this filter range.</p>"
//               );
//           }
//         }
//       },
//       onError: function (xhr, status, error) {
//         console.error("❌ Error loading chart data:", status, error);
//       },
//     });
//   }

//   // Load once on page load
//   loadEmployeeChart();

//   // Remove or comment this out since no dynamic reposition needed
//   // window.addEventListener("resize", () => {
//   //   if (!employeeChart) return;
//   //   // No reposition needed
//   // });

//   if (window.filterBtn) {
//     window.filterBtn.addEventListener("click", loadEmployeeChart);
//   }
// });

$(function () {
  const chartElement = document.getElementById("employeeTicketChart");
  if (!chartElement) return;

  let ajax = new AjaxManager("backend/dashboard/");
  let employeeChart = null;

  function loadEmployeeChart() {
    ajax.request({
      url: "function_client_count.php",
      method: "POST",
      data: {
        action: "getClientCount",
        fromDate: window.filterFromDate,
        toDate: window.filterToDate,
      },
      onSuccess: function (res) {
        if (res.status_code === 200 && res.data && res.data.length > 0) {
          const labels = res.data.map((row) => row.display_name);
          const counts = res.data.map((row) => row.ticket_count);

          // 🎨 Friendly color palette (consistent hue range)
          const colors = labels.map((_, i) => {
            const hue = (i * 45) % 360;
            return `hsl(${hue}, 70%, 50%)`;
          });

          // Destroy previous chart instance (if any)
          if (employeeChart) {
            employeeChart.destroy();
          }

          employeeChart = new Chart(chartElement.getContext("2d"), {
            type: "pie",
            data: {
              labels: labels, // still include names internally for tooltip use
              datasets: [
                {
                  label: "Tickets",
                  data: counts,
                  backgroundColor: colors,
                  borderWidth: 1,
                },
              ],
            },
            options: {
              responsive: true,
              plugins: {
                legend: {
                  display: false, // ❌ hide legend (no names shown visually)
                },
                tooltip: {
                  enabled: true, // ✅ show tooltips
                  callbacks: {
                    label: function (context) {
                      const name = context.label || "Unknown";
                      const count = context.raw || 0;
                      return `${name}: ${count} tickets`; // ✅ name shown in tooltip
                    },
                  },
                },
              },
            },
          });

          $("#employeeTicketChart").show();
          $("#client-msg").remove();
        } else {
          $("#employeeTicketChart").hide();
          if (!$("#client-msg").length) {
            $("#employeeTicketChart")
              .parent()
              .append(
                "<p id='client-msg' class='text-muted text-center'>No client has ticket for this filter range.</p>"
              );
          }
        }
      },
      onError: function (xhr, status, error) {
        console.error("❌ Error loading chart data:", status, error);
      },
    });
  }

  // Load once on page load
  loadEmployeeChart();

  // Trigger reload on filter button click (if exists)
  if (window.filterBtn) {
    window.filterBtn.addEventListener("click", loadEmployeeChart);
  }
});
