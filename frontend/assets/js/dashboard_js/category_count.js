$(function () {
  function loadCategoryChart() {
    const chartElement = document.getElementById("categoryChart");
    if (!chartElement) return;

    let ajax = new AjaxManager("backend/dashboard/");

    // 🎨 Separate soft colors for each category
    const categoryColors = {
      Infrastructure: "#2A6B9C", // darker, richer blue
      Development: "#2E7D32", // deeper forest green
      Others: "#7B1FA2", // darker purple
    };

    ajax.request({
      url: "function_category_count.php",
      method: "POST",
      data: {
        action: "getCategory",
        fromDate: window.filterFromDate,
        toDate: window.filterToDate,
      },
      onSuccess: function (res) {
        let categories = [];
        let fullCategories = [];
        let counts = [];

        if (res.data && res.data.labels && res.data.values) {
          res.data.labels.forEach((cat, idx) => {
            let count = parseInt(res.data.values[idx]);
            if (count > 0) {
              categories.push(cat);
              fullCategories.push(res.data.longNames[idx]);
              counts.push(count);
            }
          });
        }

        if (categories.length > 0) {
          $("#categoryChart").show();
          $("#categoryChartMessage").remove();

          if (window.categoryChartInstance) {
            window.categoryChartInstance.destroy();
          }

          // ✅ Map categories to their soft colors
          let colors = categories.map(
            (cat) => categoryColors[cat] || "#BAB0AC" // fallback gray
          );

          window.categoryChartInstance = new Chart(chartElement, {
            type: "doughnut",
            data: {
              labels: categories,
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
              cutout: "65%", // softer doughnut
              plugins: {
                tooltip: {
                  backgroundColor: "#fff",
                  titleColor: "#333",
                  bodyColor: "#555",
                  borderColor: "#ddd",
                  borderWidth: 1,
                  callbacks: {
                    title: function (tooltipItems) {
                      let index = tooltipItems[0].dataIndex;
                      return fullCategories[index];
                    },
                  },
                },
                legend: {
                  display: true,
                  position: "right",
                  labels: {
                    color: "#444",
                    boxWidth: 14,
                    padding: 16,
                  },
                },
              },
            },
          });
        } else {
          $("#categoryChart").hide();
          if (!$("#categoryChartMessage").length) {
            $("#categoryChart")
              .parent()
              .append(
                "<p id='categoryChartMessage' class='text-muted text-center'>No categories & content with tickets.</p>"
              );
          }
        }
      },
      onError: function (xhr, status, error) {
        console.error("❌ Category error:", status, error);
      },
    });
  }

  loadCategoryChart();

  if (window.filterBtn) {
    window.filterBtn.addEventListener("click", loadCategoryChart);
  }
});
