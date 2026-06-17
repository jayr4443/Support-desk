$(function () {
  const container = $("#downloadablesContainer");
  if (!container.length) return;

  const ajax = new AjaxManager("backend/downloadables/");

  function isTier0OrTier4() {
    const tier = (localStorage.getItem("tier_level") || "").toString();
    const normalized = tier.toUpperCase();
    return (
      normalized === "TIER 0" ||
      normalized === "TIER 3" ||
      normalized === "TIER 4"
    );
  }

  function formatBytes(bytes) {
    const n = Number(bytes);
    if (!Number.isFinite(n) || n < 0) return "";
    if (n < 1024) return `${n} B`;
    const kb = n / 1024;
    if (kb < 1024) return `${kb.toFixed(1)} KB`;
    const mb = kb / 1024;
    return `${mb.toFixed(1)} MB`;
  }

  function formatDate(iso) {
    if (!iso) return "";
    const d = new Date(iso);
    if (isNaN(d)) return "";
    return d.toLocaleString("en-US", {
      year: "numeric",
      month: "short",
      day: "2-digit",
      hour: "2-digit",
      minute: "2-digit",
    });
  }

  function buildDownloadName(title, fileName) {
    const base = (title || "download")
      .toString()
      .trim()
      .replace(/[\\/:*?"<>|]+/g, "_")
      .replace(/\s+/g, " ");

    const dot = (fileName || "").lastIndexOf(".");
    const ext = dot >= 0 ? fileName.slice(dot) : "";
    return `${base || "download"}${ext}`;
  }

  function render(items) {
    container.empty();

    if (!items || items.length === 0) {
      $("#downloadablesEmptyState").show();
      return;
    }

    $("#downloadablesEmptyState").hide();

    const tier0 = isTier0OrTier4();

    items.forEach((f) => {
      const title = f.display_name || f.original_name || f.stored_name;
      const fileName = f.original_name || f.stored_name;
      const downloadName = buildDownloadName(title, fileName);
      const size = formatBytes(f.size);
      const modified = formatDate(f.modified_at);
      const url = f.url || "#";

      const card = $(`
        <div class="card shadow-sm border-0">
          <div class="card-body d-flex flex-column flex-md-row align-items-start align-items-md-center gap-3">
            <div class="flex-grow-1">
              <div class="fw-bold fs-4">${title}</div>
              <div class="text-muted small">File: ${fileName}</div>
              <div class="text-muted small">${[size, modified].filter(Boolean).join(" • ")}</div>
            </div>
            <div class="d-flex gap-2">
              <a class="btn btn-primary btn-sm js-download-downloadable" href="${url}" download="${downloadName}">Download</a>
              ${
                tier0
                  ? `<button class="btn btn-danger btn-sm js-delete-downloadable" data-stored="${f.stored_name}">Delete</button>`
                  : ``
              }
            </div>
          </div>
        </div>
      `);

      container.append(card);
    });

    if (tier0) {
      $("#addAttachmentBtn").show();
    } else {
      $("#addAttachmentBtn").hide();
    }
  }

  function load() {
    ajax.get(
      "function_downloadables.php",
      { action: "listDownloadables" },
      function (resp) {
        if (resp && resp.status_code === 200) {
          render(resp.data || []);
        } else {
          toastFire(resp?.status_msg || "Failed to load files", "error");
        }
      },
      function () {
        toastFire("Failed to load files", "error");
      },
    );
  }

  $("#addAttachmentBtn").on("click", function () {
    if (!isTier0OrTier4()) return;
    const modalEl = document.getElementById("uploadDownloadableModal");
    if (!modalEl) return;
    const modal = bootstrap.Modal.getOrCreateInstance(modalEl);
    modal.show();
  });

  $(document).on("click", "#uploadDownloadableBtn", function () {
    if (!isTier0OrTier4()) return;

    const titleInput = document.getElementById("downloadableTitle");
    const title = (titleInput && titleInput.value ? titleInput.value : "").trim();
    const input = document.getElementById("downloadableFile");
    const file = input && input.files ? input.files[0] : null;
    if (!title) {
      toastFire("Please enter a title", "warning");
      return;
    }
    if (!file) {
      toastFire("Please choose a file to upload", "warning");
      return;
    }

    const form = new FormData();
    form.append("action", "uploadDownloadable");
    form.append("tier_level", localStorage.getItem("tier_level") || "");
    form.append("empid", localStorage.getItem("empid") || "");
    form.append("employee_name", localStorage.getItem("employee_name") || "");
    form.append("title", title);
    form.append("file", file);

    ajax.request({
      url: "function_downloadables.php",
      method: "POST",
      data: form,
      processData: false,
      contentType: false,
      onSuccess: function (resp) {
        if (resp && resp.status_code === 200) {
          toastFire("File uploaded", "success");

          // reset
          if (input) input.value = "";
          if (titleInput) titleInput.value = "";
          const modalEl = document.getElementById("uploadDownloadableModal");
          if (modalEl) {
            const modal = bootstrap.Modal.getOrCreateInstance(modalEl);
            modal.hide();
          }

          load();
        } else {
          toastFire(resp?.status_msg || "Upload failed", "error");
        }
      },
      onError: function () {
        toastFire("Upload failed", "error");
      },
    });
  });

  $(document).on("click", ".js-download-downloadable", function () {
    toastFire("Download started", "success");
  });

  $(document).on("click", ".js-delete-downloadable", function () {
    if (!isTier0OrTier4()) return;

    const stored = $(this).data("stored");
    if (!stored) return;

    const doDelete = () => {
      ajax.post(
        "function_downloadables.php",
        {
          action: "deleteDownloadable",
          tier_level: localStorage.getItem("tier_level") || "",
          empid: localStorage.getItem("empid") || "",
          employee_name: localStorage.getItem("employee_name") || "",
          stored_name: stored,
        },
        function (resp) {
          if (resp && resp.status_code === 200) {
            toastFire("File deleted", "success");
            load();
          } else {
            toastFire(resp?.status_msg || "Delete failed", "error");
          }
        },
        function () {
          toastFire("Delete failed", "error");
        },
      );
    };

    if (typeof window.confirmFire === "function") {
      window
        .confirmFire({
          title: "Delete file?",
          text: "Are you sure you want to delete this file?",
          icon: "warning",
          confirmButtonText: "🗑 Delete",
          cancelButtonText: "Cancel",
        })
        .then((result) => {
          if (!result.isConfirmed) return;
          doDelete();
        });
      return;
    }

    if (!confirm("Delete this file?")) return;
    doDelete();
  });

  load();
});
