$(function () {
  let ajax = new AjaxManager("backend/maintenance/");
  let editMode = false; // Track if editing or adding
  let editingId = null;

  // Show modal and load content list
  $(document).on("click", ".btn_content", function () {
    $("#ticketFullModal").modal("show");
    loadContentList();
  });

  function loadContentList() {
    ajax.post(
      "function_content.php",
      { action: "getContentList" },
      function (response) {
        let tbody = $("#tbl_content tbody");
        tbody.empty();

        if (response.data && response.data.length > 0) {
          response.data.forEach((item) => {
            tbody.append(`
            <tr>
              <td>${item.category}</td>
              <td>${
                item.content || "<em class='text-muted'>No content</em>"
              }</td>
              <td>${item.level || "<em class='text-muted'>Not set</em>"}</td>
              <td>${item.date_created}</td>
              <td class="text-center">
                <button class="btn btn-sm btn-primary btn_edit_content" 
                        data-id="${item.id}" 
                        data-category="${item.category}" 
                        data-content="${item.content || ""}"
                        data-level="${item.level || ""}">
                  <i class="bi bi-pencil-square"></i>
                </button>
                <button class="btn btn-sm btn-danger btn_delete_content" data-id="${
                  item.id
                }">
                  <i class="bi bi-trash"></i>
                </button>
              </td>
            </tr>
          `);
          });
        } else {
          tbody.html(`
          <tr>
            <td colspan="5" class="text-center text-muted">No content records found.</td>
          </tr>
        `);
        }
      }
    );
  }

  // Show Add Form
  $(document).on("click", "#btnAddContent", function () {
    editMode = false;
    editingId = null;

    $("#formAddContent")[0].reset();
    $("#formTitle").text("Add New Content");
    $("#contentLevel").val(""); // reset level

    $("#contentListSection").addClass("d-none");
    $("#addContentSection").removeClass("d-none");
  });

  // Edit Button
  $(document).on("click", ".btn_edit_content", function () {
    editMode = true;
    editingId = $(this).data("id");

    let category = $(this).data("category");
    let content = $(this).data("content");
    let level = $(this).data("level");

    $("#newCategory").val(category);
    $("#contentBody").val(content);
    $("#contentLevel").val(level); // <-- set level
    $("#formTitle").text("Edit Content");

    $("#contentListSection").addClass("d-none");
    $("#addContentSection").removeClass("d-none");

    // Apply required rule if needed
    if (category === "Hardware" || category === "Software") {
      $("#contentBody").attr("required", true);
    } else {
      $("#contentBody").removeAttr("required");
    }
  });

  // Back to list
  $(document).on("click", "#btnBackToList", function () {
    $("#addContentSection").addClass("d-none");
    $("#contentListSection").removeClass("d-none");
  });

  // REQUIRED
  $(document).on("change", "#newCategory", function () {
    let selected = $(this).val();
    if (selected === "Hardware" || selected === "Software") {
      $("#contentBody").attr("required", true);
    } else {
      $("#contentBody").removeAttr("required");
    }
  });

  // Submit (Add or Edit)
  $(document).on("submit", "#formAddContent", function (e) {
    e.preventDefault();

    let category = $("#newCategory").val();
    let content = $("#contentBody").val().trim();
    let level = $("#contentLevel").val(); // <-- get level

    if (!category) {
      toastFire("⚠️ Please select a category before saving.", "warning");
      return;
    }

    if ((category === "Hardware" || category === "Software") && !content) {
      toastFire("⚠️ Please fill in the content for this category.", "warning");
      return;
    }

    if (!level) {
      toastFire("⚠️ Please select a level.", "warning");
      return;
    }

    // Choose correct action based on UPDATE or CREATE
    let action = editMode ? "updateContent" : "createContent";
    let data = { action, category, content, level }; // <-- include level

    if (editMode) data.id = editingId;

    ajax.post("function_content.php", data, function (response) {
      if (response.status_code === 200) {
        toastFire(response.status_msg || "🚀 Saved successfully!", "success");

        $("#formAddContent")[0].reset();
        $("#btnBackToList").trigger("click");
        loadContentList();
      } else if (response.status_code === 100) {
        toastFire(response.status_msg || "ℹ️ No changes detected.", "info");
      } else {
        const msg = response.status_msg || "Error saving content.";
        const isDuplicate = msg.toLowerCase().includes("already exists");

        Swal.fire({
          icon: isDuplicate ? "info" : "error",
          title: isDuplicate ? "Duplicate Content" : "Error",
          text: msg,
          confirmButtonColor: "#3085d6",
        });
      }
    });
  });

  // Delete Content
  $(document).on("click", ".btn_delete_content", function () {
    let id = $(this).data("id");

    Swal.fire({
      title: "Are you sure?",
      text: "This action will permanently delete the content.",
      icon: "warning",
      showCancelButton: true,
      confirmButtonColor: "#d33",
      cancelButtonColor: "#6c757d",
      confirmButtonText: "Yes, delete it!",
    }).then((result) => {
      if (result.isConfirmed) {
        ajax.post(
          "function_content.php",
          { action: "deleteContent", id: id },
          function (response) {
            if (response.status_code === 200) {
              toastFire(
                response.status_msg || "🗑️ Deleted successfully!",
                "success"
              );
              loadContentList();
            } else {
              toastFire(
                response.status_msg || "❌ Failed to delete content.",
                "error"
              );
            }
          }
        );
      }
    });
  });
});
