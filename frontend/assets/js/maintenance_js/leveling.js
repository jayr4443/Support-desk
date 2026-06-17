$(function () {
  let ajax = new AjaxManager("backend/maintenance/");
  let empid = null;
  const employeeName = localStorage.getItem("employee_name");
  const superAdmin = [
    "Andriah Geine P. Roperos",
    "Soriel E. Clemete III",
    "Princess C. Solis",
  ];
  const tierAccess = (localStorage.getItem("tier_level") || "").toUpperCase();
  const hasSuperAccess =
    tierAccess === "TIER 0" || tierAccess === "TIER 3" || tierAccess === "TIER 4";

  // Show Pending Approvals tab if Super Admin
  if (superAdmin.includes(employeeName) || hasSuperAccess) {
    $(".super-admin-only").removeClass("d-none");
  }

  updatePendingBadge();
  function updatePendingBadge() {
    ajax.post(
      "function_leveling.php",
      { action: "getPendingRequests" },
      function (resp) {
        const badge = $("#pendingCountBadge");
        if (resp.status_code === 200 && resp.data && resp.data.length > 0) {
          badge.text(resp.data.length); // set count
          badge.removeClass("d-none"); // show badge
        } else {
          badge.addClass("d-none"); // hide if 0
        }
      },
    );
  }

  // OPEN LEVELING MODAL
  $(document).on("click", ".btn_leveling", function () {
    empid = localStorage.getItem("empid");
    let currentLevel = localStorage.getItem("tier_level");

    if (!empid) {
      toastFire(
        "Employee ID missing. Please select an employee first.",
        "error",
      );
      return;
    }

    // ✅ Current level DISPLAY ONLY (logic unchanged)
    if (currentLevel === "Tier 0" || currentLevel === "Tier 3" || currentLevel === "Tier 4") {
      $("#currentLevel").val("Super Admin");
    } else if (currentLevel === "Tier 1") {
      $("#currentLevel").val("Associate");
    } else if (currentLevel === "Tier 2") {
      $("#currentLevel").val("Specialist");
    } else {
      $("#currentLevel").val(currentLevel || "");
    }

    $("#remarks").val("");

    const tiers = ["Tier 0", "Tier 1", "Tier 2", "Tier 3", "Tier 4"];
    const nextLevelSelect = $("#nextLevel");

    // Clear previous options
    nextLevelSelect.empty();
    nextLevelSelect.append(
      `<option value="" disabled selected>Select desired tier</option>`,
    );

    // Populate tiers other than current tier (LOGIC RETAINED)
    let higherTiers = tiers.filter((tier) => tier !== currentLevel);

    // DISPLAY LABELS ONLY
    const tierLabels = {
      "Tier 0": "Super Admin",
      "Tier 1": "Associate",
      "Tier 2": "Specialist",
      "Tier 3": "Super Admin",
      "Tier 4": "Super Admin",
    };

    if (higherTiers.length === 0) {
      nextLevelSelect.prop("disabled", true);
      nextLevelSelect.append(
        `<option value="">No higher tier available</option>`,
      );
    } else {
      nextLevelSelect.prop("disabled", false);
      higherTiers.forEach((tier) => {
        // ✅ value is still Tier X, ONLY text is changed
        nextLevelSelect.append(
          `<option value="${tier}">${tierLabels[tier]} - Admin</option>`,
        );
      });
    }

    $("#levelingModal").modal("show");

    loadPendingRequests();
  });

  // SAVE LEVELING
  $(document).on("click", "#btnSaveLeveling", function () {
    if (!empid) {
      toastFire(
        "Employee ID missing. Please select an employee first.",
        "error",
      );
      return;
    }

    let tier_level = $("#nextLevel").val();
    let remarks = $("#remarks").val().trim();

    if (!tier_level) {
      toastFire("Please select a tier level.", "warning");
      return;
    }

    let require_approval = !superAdmin.includes(employeeName);

    ajax.post(
      "function_leveling.php",
      {
        action: "saveLeveling",
        empid,
        tier_level,
        remarks,
        requested_by: employeeName,
        require_approval,
      },
      function (resp) {
        if (resp.status_code === 200) {
          if (resp.data?.pending) {
            toastFire(
              "Leveling request is for subject approval. Kindly wait for Super Admin approval.",
              "info",
            );
          } else {
            toastFire("The tier level has been updated.", "success");
          }
          $("#levelingModal").modal("hide");
        } else {
          toastFire(resp.status_msg || "Failed to save level.", "error");
        }
      },
    );
  });

  function loadPendingRequests() {
    ajax.post(
      "function_leveling.php",
      { action: "getPendingRequests" },
      function (resp) {
        console.log("Pending Requests Response:", resp);

        const tbody = $("#pendingRequestsBody");
        const alertBox = $("#pendingRequestsTab .alert"); // select the alert inside the tab
        tbody.empty();

        if (resp.status_code !== 200 || !resp.data || resp.data.length === 0) {
          // Show alert, hide table body
          alertBox.removeClass("d-none");
          return;
        } else {
          // Hide alert, show table body
          alertBox.addClass("d-none");
        }

        resp.data.forEach((req, index) => {
          tbody.append(`
                    <tr>
                        <td>${index + 1}</td>
                        <td>${req.requested_by}</td>
                        <td>${req.tier_level}</td>
                        <td>${req.remarks}</td>
                        <td>
                            <span class="badge bg-warning text-dark">${
                              req.status
                            }</span>
                        </td>
                        <td class="text-center">
                            <button class="btn btn-success btn-sm me-1" title="Approve" onclick="approveLevel(${
                              req.id
                            })">
                                <i class="bi bi-check"></i>
                            </button>
                            <button class="btn btn-danger btn-sm" title="Reject" onclick="rejectLevel(${
                              req.id
                            })">
                                <i class="bi bi-x"></i>
                            </button>
                        </td>
                    </tr>
                `);
        });
      },
    );
  }

  // Approve function
  window.approveLevel = function (id) {
    const employeeName = localStorage.getItem("employee_name");
    ajax.post(
      "function_leveling.php",
      { action: "approveLeveling", id, admin: employeeName },
      function (resp) {
        if (resp.status_code === 200) {
          toastFire("Request approved.", "success");
          loadPendingRequests(); // reload table
        } else {
          toastFire(resp.status_msg || "Approval failed.", "error");
        }
      },
    );
  };

  // Reject function
  window.rejectLevel = function (id) {
    const employeeName = localStorage.getItem("employee_name");
    let ajax = new AjaxManager("backend/maintenance/");
    ajax.post(
      "function_leveling.php",
      { action: "rejectLeveling", id, admin: employeeName },
      function (resp) {
        if (resp.status_code === 200) {
          toastFire("Request rejected.", "info");
          loadPendingRequests(); // reload table
        } else {
          toastFire(resp.status_msg || "Reject failed.", "error");
        }
      },
    );
  };

  function checkRequestStatus() {
    ajax.post(
      "function_leveling.php",
      { action: "checkMyRequestStatus", employee: employeeName },
      function (resp) {
        if (resp.status_code !== 200 || !resp.data.length) return;

        resp.data.forEach((req) => {
          // Already handled → ignore
          if (alertedRequests[req.id]) return;

          if (req.requested_by !== employeeName) return;

          alertedRequests[req.id] = true;
          localStorage.setItem(
            "alertedRequests",
            JSON.stringify(alertedRequests),
          );

          let icon = "info";
          let title = "Request Updated";
          let text = `Your tier level request has been ${req.status}.`;

          if (req.status === "approved") {
            icon = "success";
            title = "Request Approved";
            text = `Your tier level request was approved.\nNew tier: ${req.tier_level}`;
          } else if (req.status === "rejected") {
            icon = "warning";
            title = "Request Rejected";
            text = "Your tier level request was rejected.";
          }

          Swal.fire({
            icon,
            title,
            text,
            confirmButtonText: "OK",
            allowOutsideClick: false,
          }).then(() => {
            if (req.status === "approved") {
              // 🛑 stop polling
              clearInterval(requestStatusInterval);

              // clear auth & logout
              localStorage.clear();
              window.location.href =
                "http://127.0.0.1/it-ticketing/login.account";
            }
          });
        });
      },
    );
  }

  // Poll every 10 seconds
  setInterval(checkRequestStatus, 10000);
});
