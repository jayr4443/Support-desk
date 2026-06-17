$(function () {
  const chartElement = document.getElementById("supportTechChart");
  if (!chartElement) return;

  let ajax = new AjaxManager("backend/dashboard/");
  let supportChartInstance = null;

  function loadSupportChart() {
    ajax.request({
      url: "function_support_count.php",
      method: "POST",
      data: {
        action: "getSupportNameCount",
        fromDate: window.filterFromDate || "",
        toDate: window.filterToDate || "",
      },
      onSuccess: function (res) {
        $("#supportChartMessage").remove();

        if (res.status_code === 200 && res.data && res.data.length > 0) {
          let labels = res.data.map((row) => row.display_name);
          let counts = res.data.map((row) => row.ticket_count);

      // Random vibrant dark colors using HSL
      let colors = labels.map(() => {
        let randomHue = Math.floor(Math.random() * 360); // Pick a random color around the color wheel
        return `hsla(${randomHue}, 70%, 40%, 1)`; // 70% Saturation (vibrant), 40% Lightness (dark)
      });

          let ctx = chartElement.getContext("2d");

          // Destroy old chart before creating new
          if (supportChartInstance) {
            supportChartInstance.destroy();
          }

          supportChartInstance = new Chart(ctx, {
            type: "bar",
            data: {
              labels: labels,
              datasets: [
                {
                  label: "Tickets",
                  data: counts,
                  backgroundColor: colors,
                },
              ],
            },
            options: {
              responsive: true,
              plugins: {
                legend: { display: true },
                tooltip: { enabled: true },
              },
              scales: {
                y: {
                  beginAtZero: true,
                  ticks: {
                    stepSize: 1,
                    callback: function (value) {
                      return Number.isInteger(value) ? value : null;
                    },
                  },
                  title: { display: true, text: "Tickets" },
                },
                x: {
                  title: { display: true, text: "IT Names" },
                  ticks: {
                    maxRotation: 60,
                    minRotation: 45,
                    callback: function (tickValue, index) {
                      const label = labels[index] || "";
                      const maxLength = 15;
                      return label.length > maxLength
                        ? label.substring(0, maxLength) + "…"
                        : label;
                    },
                  },
                },
              },
            },
          });

          $(chartElement).show();
        } else {
          // console.warn("No data available for chart.");
          $(chartElement).hide();
          if (!$("#supportChartMessage").length) {
            $(chartElement)
              .parent()
              .append(
                "<p id='supportChartMessage' class='text-muted text-center'>No tech resolved tickets.</p>"
              );
          }
        }
      },
      onError: function (xhr, status, error) {
        console.error("Error fetching support count:", status, error);
        $(chartElement).hide();
        if (!$("#supportChartMessage").length) {
          $(chartElement)
            .parent()
            .append(
              "<p id='supportChartMessage' class='text-muted text-center'>Error loading data.</p>"
            );
        }
      },
    });
  }

  // Load on page load
  loadSupportChart();

  // Reload chart when global filterBtn is clicked
  if (window.filterBtn) {
    window.filterBtn.addEventListener("click", loadSupportChart);
  }
});

// $(function () {
//   const chartElement = document.getElementById("supportTechChart");
//   if (!chartElement) return;

//   let ajax = new AjaxManager("backend/dashboard/");
//   let supportChartInstance = null;

//   function loadSupportChart() {
//     ajax.request({
//       url: "function_support_count.php",
//       method: "POST",
//       data: {
//         action: "getSupportNameCount",
//         fromDate: window.filterFromDate || "",
//         toDate: window.filterToDate || "",
//       },
//       onSuccess: function (res) {
//         $("#supportChartMessage").remove();

//         if (res.status_code === 200 && res.data && res.data.length > 0) {
//           let labels = res.data.map((row) => row.display_name);
//           let counts = res.data.map((row) => row.ticket_count);

//           let colors = labels.map(() => {
//             let r = Math.floor(Math.random() * 255);
//             let g = Math.floor(Math.random() * 255);
//             let b = Math.floor(Math.random() * 255);
//             return `rgba(${r}, ${g}, ${b}, 0.7)`;
//           });

//           let ctx = chartElement.getContext("2d");

//           if (supportChartInstance) {
//             supportChartInstance.destroy();
//             window.removeEventListener("resize", updateFontSize);
//           }

//           supportChartInstance = new Chart(ctx, {
//             type: "bar",
//             data: {
//               labels: labels,
//               datasets: [
//                 {
//                   label: "Tickets",
//                   data: counts,
//                   backgroundColor: colors,
//                 },
//               ],
//             },
//             options: {
//               responsive: true,
//               plugins: {
//                 legend: { display: true },
//                 tooltip: { enabled: true },
//               },
//               scales: {
//                 y: {
//                   beginAtZero: true,
//                   ticks: {
//                     stepSize: 1,
//                     callback: function (value) {
//                       return Number.isInteger(value) ? value : null;
//                     },
//                   },
//                   title: { display: true, text: "Tickets" },
//                 },
//                 x: {
//                   title: { display: true, text: "Support Technicians" },
//                   ticks: {
//                     autoSkip: false,
//                     maxRotation: 0,
//                     minRotation: 0,
//                     font: { size: 14 }, // Default size, will be updated dynamically
//                     callback: function (value) {
//                       // Optionally truncate if label is too long
//                       return value.length > 20
//                         ? value.slice(0, 17) + "…"
//                         : value;
//                     },
//                   },
//                   grid: { display: false },
//                 },
//               },
//               layout: {
//                 padding: {
//                   bottom: 40, // some padding for label space
//                 },
//               },
//             },
//           });

//           function updateFontSize() {
//             if (!supportChartInstance) return;

//             let newSize;
//             const width = window.innerWidth;

//             if (width < 400) {
//               newSize = 8;
//             } else if (width < 600) {
//               newSize = 10;
//             } else if (width < 900) {
//               newSize = 12;
//             } else {
//               newSize = 14;
//             }

//             supportChartInstance.options.scales.x.ticks.font.size = newSize;
//             supportChartInstance.update();
//           }

//           updateFontSize();
//           window.addEventListener("resize", updateFontSize);

//           $(chartElement).show();
//         } else {
//           console.warn("No data available for chart.");
//           $(chartElement).hide();
//           if (!$("#supportChartMessage").length) {
//             $(chartElement)
//               .parent()
//               .append(
//                 "<p id='supportChartMessage' class='text-muted text-center'>No tech resolved tickets.</p>"
//               );
//           }
//         }
//       },
//       onError: function (xhr, status, error) {
//         console.error("Error fetching support count:", status, error);
//         $(chartElement).hide();
//         if (!$("#supportChartMessage").length) {
//           $(chartElement)
//             .parent()
//             .append(
//               "<p id='supportChartMessage' class='text-muted text-center'>Error loading data.</p>"
//             );
//         }
//       },
//     });
//   }

//   loadSupportChart();

//   if (window.filterBtn) {
//     window.filterBtn.addEventListener("click", loadSupportChart);
//   }
// });
