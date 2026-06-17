/**
 * GLOBAL MODAL HELPER
 * Handles loading attachments, SLA details, and zooming logic for ticket/knowledge base modals.
 */

window.ModalHelper = {
  /**
   * Render attachment preview (image, pdf, or others)
   */
  renderAttachment: function (containerSelector, attachment) {
    const fileContainer = $(containerSelector);
    fileContainer.empty();

    if (!attachment || (Array.isArray(attachment) && attachment.length === 0)) {
      fileContainer.html(`<p class="text-muted">No attachments available.</p>`);
      return;
    }

    // ✅ Normalize attachments to array
    const attachments = Array.isArray(attachment) ? attachment : [attachment];

    attachments.forEach((file) => {
      if (!file) return;

      // ✅ Clean filename
      let cleanName = file.toString().split("/").pop().split("?")[0];

      const fileExt = cleanName.split(".").pop().toLowerCase();
      const fileUrl = `frontend/assets/attach/${cleanName}`;

      let fileElement = "";

      // ✅ IMAGE TYPES (added avif)
      if (["jpg", "jpeg", "png", "gif", "webp", "avif"].includes(fileExt)) {
        fileElement = `
          <div class="mt-3">
            <p class="fw-bold mb-1">Attachment:</p>
            <div class="attachment-wrapper text-center">
              <img src="${fileUrl}" alt="${cleanName}"
                class="img-fluid rounded shadow-sm border zoomable-img"
                style="max-height:300px; cursor: zoom-in;">
            </div>
            <div class="mt-2 text-center">
              <a href="${fileUrl}" download class="btn btn-sm btn-outline-primary">
                <i class="bi bi-download"></i> Download Image
              </a>
            </div>
          </div>`;
      }

      // ✅ PDF
      else if (fileExt === "pdf") {
        fileElement = `
          <div class="mt-3">
            <p class="fw-bold mb-1">Attachment:</p>
            <div class="ratio ratio-16x9 rounded overflow-hidden shadow-sm border">
              <iframe src="${fileUrl}" title="PDF Preview"
                class="w-100 h-100" style="border:none;"></iframe>
            </div>
            <div class="mt-2 text-center">
              <a href="${fileUrl}" download class="btn btn-sm btn-outline-primary">
                <i class="bi bi-download"></i> Download PDF
              </a>
            </div>
          </div>`;
      }

      // ✅ OTHER FILE TYPES
      else {
        fileElement = `
          <div class="mt-3">
            <p class="fw-bold mb-1">Attachment:</p>
            <div class="alert alert-light border d-flex align-items-center gap-2 mb-2">
              <i class="bi bi-file-earmark-text text-secondary fs-5"></i>
              <span>${cleanName}</span>
            </div>
            <a href="${fileUrl}" download class="btn btn-sm btn-outline-success">
              <i class="bi bi-download"></i> Download File
            </a>
          </div>`;
      }

      fileContainer.append(fileElement);
    });

    this.initZoom();
  },

  /**
   * Apply zoom behavior for images
   */
  initZoom: function () {
    $(".zoomable-img")
      .off("click")
      .on("click", function () {
        const src = $(this).attr("src");

        const zoomModal = `
          <div class="zoom-overlay d-flex justify-content-center align-items-center">
            <img src="${src}" class="zoomed-img"
              style="max-width:90%; max-height:90%; border-radius:10px;
              box-shadow:0 0 15px rgba(0,0,0,0.5);">
          </div>`;

        $("body").append(zoomModal);

        $(".zoom-overlay").css({
          position: "fixed",
          top: 0,
          left: 0,
          width: "100%",
          height: "100%",
          backgroundColor: "rgba(0,0,0,0.85)",
          zIndex: 2000,
          cursor: "zoom-out",
        });

        $(".zoom-overlay").on("click", function () {
          $(this).remove();
        });
      });
  },

  /**
   * Render SLA and action info
   */
  renderSLAInfo: function (data) {
    function formatDateTime(dateStr) {
      if (!dateStr) return "N/A";
      const date = new Date(dateStr);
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

    $("#modal_SLA_start").text(formatDateTime(data.sla_start));
    $("#modal_SLA_due").text(formatDateTime(data.sla_due));
    $("#modal_action_notes").text(data.action_notes || "No further action");
    $("#modal_action_by").text(data.action_by || "No further action");
  },

  /**
   * Render priority and status badges
   */
  renderBadges: function (data) {
    let tier_level = (
      localStorage.getItem("tier_level") || "USER"
    ).toUpperCase();

    if (tier_level !== "USER") {
      setBadge("priority", data.priority ?? "N/A");
      setBadge("status", data.current_status ?? "N/A");
      $("#priorityRow, #statusRow").show();
    } else {
      $("#priorityRow, #statusRow").hide();
    }
  },
};
