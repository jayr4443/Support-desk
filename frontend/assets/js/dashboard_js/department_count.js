$(function () {
  const chartElement = document.getElementById("departmentChart");
  if (!chartElement) return;

  let departmentChart = null;

  function loadDepartmentChart() {
    let ajax = new AjaxManager("backend/dashboard/");

    ajax.request({
      url: "function_department_count.php",
      method: "POST",
      data: {
        action: "getDepartmentCount",
        fromDate: window.filterFromDate || "",
        toDate: window.filterToDate || "",
      },
      onSuccess: function (res) {
        let departments = [];
        let fullDepartments = [];
        let counts = [];

        if (res.data && res.data.labels && res.data.values) {
          res.data.labels.forEach((dept, idx) => {
            let count = parseInt(res.data.values[idx]);
            if (count > 0) {
              departments.push(dept);
              fullDepartments.push(res.data.longNames[idx]);
              counts.push(count);
            }
          });
        }

        if (departments.length > 0) {
          $("#departmentChart").show();
          $("#departmentChartMessage").remove();

          if (departmentChart) {
            departmentChart.destroy();
          }

          // 🎨 Friendly eye HSL colors (soft pastel style)
          const colors = departments.map((_, i) => {
            const hue = (i * 45) % 360; // evenly spread hues
            return `hsl(${hue}, 70%, 50%)`; // softer saturation & lightness
          });

          departmentChart = new Chart(chartElement, {
            type: "bar",
            data: {
              labels: departments,
              datasets: [
                {
                  label: "Tickets",
                  data: counts,
                  backgroundColor: colors,
                },
              ],
            },
            options: {
              indexAxis: "y",
              responsive: true,
              plugins: {
                tooltip: {
                  callbacks: {
                    title: function (tooltipItems) {
                      let index = tooltipItems[0].dataIndex;
                      return fullDepartments[index];
                    },
                  },
                },
              },
              scales: {
                x: {
                  beginAtZero: true,
                  title: {
                    display: true,
                    text: "Tickets",
                  },
                  ticks: {
                    stepSize: 1,
                    precision: 0,
                  },
                },
                y: {
                  title: {
                    display: true,
                    text: "Departments",
                  },
                },
              },
            },
          });
        } else {
          $("#departmentChart").hide();
          if (!$("#departmentChartMessage").length) {
            $("#departmentChart")
              .parent()
              .append(
                "<p id='departmentChartMessage' class='text-muted text-center'>No departments with tickets.</p>"
              );
          }
        }
      },
      onError: function (xhr, status, error) {
        console.error("❌ Department error:", status, error);
      },
    });
  }

  // Initial load
  loadDepartmentChart();

  // Reload when filter button clicked
  if (window.filterBtn) {
    $(window.filterBtn).on("click", function () {
      loadDepartmentChart();
    });
  }
});
