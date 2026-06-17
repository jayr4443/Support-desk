function getFriendlyColor(index) {
  // 🎨 Pastel generator
  const hue = (index * 50) % 360;
  return `hsl(${hue}, 70%, 50%)`;
}

function loadcontentChart() {
  const chartElement = document.getElementById("contentChart");
  if (!chartElement) return;

  let ajax = new AjaxManager("backend/dashboard/");

  ajax.request({
    url: "function_content_count.php",
    method: "POST",
    data: {
      action: "getContent",
      fromDate: window.filterFromDate,
      toDate: window.filterToDate,
    },
    onSuccess: function (res) {
      let content = [];
      let fullcontent = [];
      let counts = [];

      if (res.data && res.data.labels && res.data.values) {
        res.data.labels.forEach((cat, idx) => {
          let count = parseInt(res.data.values[idx]);
          if (count > 0) {
            // Replace null/empty content with "Others"
            let displayCat = cat && cat.trim() !== "" ? cat : "Others";
            let longName = res.data.longNames[idx] || "Others";

            content.push(displayCat);
            fullcontent.push(longName);
            counts.push(count);
          }
        });
      }

      if (content.length > 0) {
        $("#contentChart").show();
        $("#contentChartMessage").remove();

        if (window.contentChartInstance) {
          window.contentChartInstance.destroy();
        }

        let colors = content.map((_, i) => getFriendlyColor(i));

        window.contentChartInstance = new Chart(chartElement, {
          type: "doughnut",
          data: {
            labels: content,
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
              tooltip: {
                callbacks: {
                  title: function (tooltipItems) {
                    let index = tooltipItems[0].dataIndex;
                    return fullcontent[index] || "Others";
                  },
                },
              },
              legend: {
                display: true,
                position: "right",
              },
            },
          },
        });
      } else {
        $("#contentChart").hide();
        if (!$("#contentChartMessage").length) {
          $("#contentChart")
            .parent()
            .append(
              "<p id='contentChartMessage' class='text-muted text-center'>No content & content with tickets.</p>"
            );
        }
      }
    },
    onError: function (xhr, status, error) {
      console.error("❌ Category error:", status, error);
    },
  });
}

$(function () {
  loadcontentChart();

  if (window.filterBtn) {
    window.filterBtn.addEventListener("click", loadcontentChart);
  }
});
