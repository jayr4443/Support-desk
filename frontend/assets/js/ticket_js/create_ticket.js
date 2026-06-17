$(function () {
  let allowSubmitAfterSuggestionAck = false;
  let bypassSuggestionPrompt = false;
  let currentSuggestionModalReason = "";

  function continueSubmitAfterSuggestion() {
    if (!allowSubmitAfterSuggestionAck) return;
    allowSubmitAfterSuggestionAck = false;
    bypassSuggestionPrompt = true;
    $("#btn_submit_ticket").trigger("click");
  }

  function showOthersLimitSuggestionModal(payload = {}) {
    const escapeHtml = (value) =>
      String(value ?? "")
        .replace(/&/g, "&amp;")
        .replace(/</g, "&lt;")
        .replace(/>/g, "&gt;")
        .replace(/\"/g, "&quot;")
        .replace(/'/g, "&#39;");

    const modalEl = document.getElementById("othersSuggestionModal");
    const titleEl = document.getElementById("othersSuggestionModalLabel");
    const messageEl = document.getElementById("othersSuggestionMessage");
    const listEl = document.getElementById("othersSuggestionList");
    const acknowledgeBtn = document.getElementById(
      "othersSuggestionAcknowledgeBtn",
    );
    const closeBtn = document.getElementById("othersSuggestionCloseBtn");

    if (!modalEl || !messageEl || !listEl) {
      toastFire("Suggestion is available before ticket submission.", "info");
      return;
    }

    const reason = (payload.reason || "").toString();
    currentSuggestionModalReason = reason;
    const isLimitReached = reason === "others_limit_reached";
    allowSubmitAfterSuggestionAck = reason === "others_suggestion_prompt";

    const category = payload.support_category || "-";
    const selectedIssueType = payload.selected_issue_type || "Others";
    const maxAllowed = Number(payload.max_allowed || 3);
    const currentCount = Number(
      payload.current_count || (isLimitReached ? maxAllowed : 0),
    );
    const suggestions = Array.isArray(payload.suggestions)
      ? payload.suggestions.filter((item) => String(item || "").trim() !== "")
      : [];

    if (isLimitReached) {
      if (titleEl) titleEl.textContent = "Others Ticket Limit Reached";
      if (acknowledgeBtn) {
        acknowledgeBtn.textContent = "Close";
      }
      if (closeBtn) {
        closeBtn.classList.add("d-none");
      }

      messageEl.innerHTML = `
        <div class="fw-semibold mb-2">You already reached the maximum of ${maxAllowed} active Others tickets for ${category}.</div>
        <div class="small text-muted mb-2"><b>Selected Issue Type:</b> ${selectedIssueType}</div>
        <div class="small text-muted">Active Others tickets: ${currentCount}</div>
        <div class="mt-3">Choose one of these available issue types instead:</div>
      `;
    } else {
      if (titleEl) titleEl.textContent = "Suggested Issue Types";
      if (acknowledgeBtn) {
        acknowledgeBtn.textContent = "Continue";
      }
      if (closeBtn) {
        closeBtn.textContent = "Close";
        closeBtn.classList.remove("d-none");
      }

      messageEl.innerHTML = `
        <div class="fw-semibold mb-2">Suggested Issue Types before creating your ${category} ticket</div>
        <div class="small text-muted mb-2"><b>Selected Issue Type:</b> ${selectedIssueType}</div>
        <div class="small text-muted">Active Others tickets: ${currentCount} / ${maxAllowed}</div>
        <div class="mt-3">You may choose from all available issue types below or continue as-is.</div>
      `;
    }

    if (suggestions.length === 0) {
      listEl.innerHTML = `<div class="text-muted small">No close matches found. Please choose a non-Others issue type.</div>`;
    } else {
      const buttons = suggestions
        .map(
          (name) =>
            `<button type="button" class="btn btn-outline-primary btn-sm me-2 mb-2 others-suggestion-item" data-issue-type="${escapeHtml(
              name,
            )}">${escapeHtml(name)}</button>`,
        )
        .join("");

      listEl.innerHTML = `
        <div class="small text-muted mb-2">Available suggestions: <b>${suggestions.length}</b></div>
        <div style="max-height:220px; overflow-y:auto; padding-right:4px;">${buttons}</div>
      `;
    }

    const modal = bootstrap.Modal.getOrCreateInstance(modalEl);
    modal.show();
  }

  $(document).on("click", "#othersSuggestionAcknowledgeBtn", function () {
    const modalEl = document.getElementById("othersSuggestionModal");
    if (!modalEl) return;
    const modal = bootstrap.Modal.getOrCreateInstance(modalEl);
    modal.hide();
    continueSubmitAfterSuggestion();
  });

  $(document).on("click", "#othersSuggestionCloseBtn", function () {
    const modalEl = document.getElementById("othersSuggestionModal");
    if (!modalEl) return;
    const modal = bootstrap.Modal.getOrCreateInstance(modalEl);
    modal.hide();
  });

  $(document).on("click", ".others-suggestion-item", function () {
    const selected = ($(this).data("issue-type") || "").toString().trim();
    if (!selected) return;

    const $ticketContent = $("#ticketContent");
    const hasOption =
      $ticketContent.find(`option[value="${selected}"]`).length > 0;

    if (!hasOption) {
      $ticketContent.append(`<option value="${selected}">${selected}</option>`);
    }

    $ticketContent.val(selected).trigger("change");
    toastFire(`Suggested issue type selected: ${selected}`, "info");

    const modalEl = document.getElementById("othersSuggestionModal");
    if (modalEl) {
      bootstrap.Modal.getOrCreateInstance(modalEl).hide();
    }

    if (currentSuggestionModalReason === "others_limit_reached") {
      toastFire(
        "Suggestion selected. Click Submit Ticket to continue.",
        "info",
      );
    }

    continueSubmitAfterSuggestion();
  });

  function updateTicketCharCount() {
    const $content = $("#ticketAdditionalInformation");
    const $counter = $("#ticketCharCount");
    if (!$content.length || !$counter.length) return;

    let max = parseInt($content.attr("maxlength"), 10);
    if (!Number.isFinite(max) || max <= 0) {
      max = 5000;
      $content.attr("maxlength", String(max));
    }

    const used = ($content.val() || "").length;
    const left = Math.max(0, max - used);
    $counter.text(`Characters left: ${left}`);
  }

  // Live update (delegated so it keeps working even if DOM changes)
  $(document).on(
    "input keyup change",
    "#ticketAdditionalInformation",
    updateTicketCharCount,
  );

  // Update when the Create Ticket offcanvas opens
  $(document).on(
    "shown.bs.offcanvas",
    "#createTicketForm",
    updateTicketCharCount,
  );

  // Initial value
  updateTicketCharCount();

  let ajax = new AjaxManager("backend/tickets/");

  $("#contentWrapper").hide();

  window.loadContentOptions = function (
    category,
    targetSelectId = "#ticketContent",
    wrapperId = "#contentWrapper",
    callback = null,
    preselectedValue = null,
  ) {
    const contentSelect = $(targetSelectId);
    const wrapper = $(wrapperId);
    const supportIssueBox = $("#ticketSupportIssueWrapper"); // <<< ADDED

    // --- SHOW/HIDE ticketSupportIssue based on category ---
    if (category === "Development" || category === "Infrastructure") {
      $("#ticketSupportIssueWrapper").hide();
      $("#ticketSupportIssue").prop("required", false).val("");
    } else {
      $("#ticketSupportIssueWrapper").show();
      $("#ticketSupportIssue").prop("required", true);
    }

    // Hide content wrapper if category is missing or "Other"
    if (!category || category === "Others") {
      wrapper.hide();
      contentSelect.empty().prop("required", false);
      if (callback) callback();
      return;
    }

    ajax.post(
      "function_ticket_list.php",
      { action: "getContentOptions", category: category },
      function (response) {
        console.log("✅ AJAX Response:", response);

        let res =
          typeof response === "string" ? JSON.parse(response) : response;

        if (!res || !Array.isArray(res.data) || res.data.length === 0) {
          console.warn("⚠️ No content data found for category:", category);
          contentSelect
            .empty()
            .append(
              `<option value="" disabled selected>No content available</option>`,
            );
          wrapper.show();
          if (callback) callback();
          return;
        }

        contentSelect
          .empty()
          .append(
            `<option value="" disabled selected>Select Content...</option>`,
          );

        res.data.forEach((option) => {
          const name = option.name || option;
          const level = option.level || "";
          const selectedAttr =
            preselectedValue && name === preselectedValue ? "selected" : "";

          contentSelect.append(
            `<option value="${name}" data-level="${level}" ${selectedAttr}>${name}
            </option>`,
          );
        });

        wrapper.show();
        contentSelect.prop("required", true);

        if (callback) callback();
      },
      function (xhr, status, error) {
        console.error("❌ Failed to load content options:", error);
        toastFire("❌ Failed to load content options", "error");
        wrapper.hide();
        if (callback) callback();
      },
    );
  };

  // CATEGORY CHANGE HANDLER
  $("#ticketCategory").on("change", function () {
    let selectedCategory = $(this).val();
    loadContentOptions(selectedCategory, "#ticketContent", "#contentWrapper");
  });

  $("#txt_employee_name").autocomplete({
    source: function (request, response) {
      let field = this.element.attr("id");

      ajax.request({
        url: "function_create_ticket.php",
        method: "POST",
        data: { action: "getSubjectEmail", term: request.term, field: field },
        onSuccess: function (data) {
          response(data);
        },
        onError: function () {
          response([]);
        },
      });
    },
    minLength: 2,
    select: function (event, ui) {
      if (ui.item.empid) {
        $("#hidden_empid").val(ui.item.empid);
      }

      if (this.id === "txt_employee_name") {
        $(this).val(ui.item.value);
        $("#hidden_emp_email").val(ui.item.email || "");
      }

      // if (this.id === "ccEmail") {
      //   $(this).val(ui.item.value);
      // }

      return false;
    },
  });

  $(document).ready(function () {
    let fileInput = $("#ticketFile");
    let dropZone = fileInput.closest(".mb-3");
    let previewContainer = $("<div id='filePreview' class='mt-2'></div>");
    dropZone.append(previewContainer);

    // --- DRAG & DROP ---
    dropZone.on("dragover", function (e) {
      e.preventDefault();
      $(this).addClass("border border-primary bg-light");
    });

    dropZone.on("dragleave", function (e) {
      e.preventDefault();
      $(this).removeClass("border border-primary bg-light");
    });

    dropZone.on("drop", function (e) {
      e.preventDefault();
      $(this).removeClass("border border-primary bg-light");
      let files = e.originalEvent.dataTransfer.files;
      handleFiles(files);
    });

    // --- CTRL + V SCREENSHOT ---
    $(document).on("paste", function (e) {
      let items = (e.originalEvent.clipboardData || e.clipboardData).items;
      for (let i = 0; i < items.length; i++) {
        let item = items[i];
        if (item.kind === "file") {
          let blob = item.getAsFile();
          handleFiles([blob]);
        }
      }
    });

    // --- FILE INPUT CHANGE ---
    fileInput.on("change", function () {
      handleFiles(this.files);
    });

    // --- HANDLE FILES + PREVIEW + REMOVE ---
    function handleFiles(files) {
      if (!files || files.length === 0) return;
      let file = files[0];

      // Preview container reset
      previewContainer.empty();

      let reader = new FileReader();
      reader.onload = function (e) {
        let previewHTML = "";

        if (file.type.startsWith("image/")) {
          previewHTML = `
          <div class="border rounded p-2 bg-white text-center position-relative d-inline-block">
            <button type="button" class="btn btn-sm btn-danger position-absolute top-0 end-0 m-1 remove-file">
              <i class="bi bi-x-lg"></i>
            </button>
            <img src="${
              e.target.result
            }" class="img-fluid rounded" style="max-height:150px;">
            <p class="mt-2 small text-muted">${
              file.name || "screenshot.png"
            }</p>
          </div>
        `;
        } else {
          previewHTML = `
          <div class="border rounded p-2 bg-white text-center position-relative d-inline-block">
            <button type="button" class="btn btn-sm btn-danger position-absolute top-0 end-0 m-1 remove-file">
              <i class="bi bi-x-lg"></i>
            </button>
            <i class="bi bi-file-earmark-text fs-3"></i>
            <p class="mt-2 small text-muted">${file.name}</p>
          </div>
        `;
        }

        previewContainer.html(previewHTML);
      };

      reader.readAsDataURL(file);

      // Attach to input for FormData
      let dt = new DataTransfer();
      dt.items.add(file);
      fileInput[0].files = dt.files;
    }

    // --- REMOVE FILE HANDLER ---
    $(document).on("click", ".remove-file", function () {
      previewContainer.empty();
      fileInput.val("");
      toastFire("ℹ️ Attachment removed", "info");
    });

    // --- SUBMIT BUTTON ---
    $("#btn_submit_ticket").on("click", function (e) {
      e.preventDefault();

      // Get employee ID
      let empid =
        $("#hidden_empid").val()?.trim() || localStorage.getItem("empid");

      // Get category & support issue values
      let category = $("#ticketCategory").val();
      let contentSelect = $("#ticketContent option:selected");
      let content = contentSelect.val();
      let level = contentSelect.data("level") || "";
      let supportIssue = $("#ticketSupportIssue").val().trim();
      let additionalInfo = $("#ticketAdditionalInformation").val().trim();

      // Validate category
      if (!category) {
        toastFire("Please select a Category.", "warning");
        $("#ticketCategory").focus();
        return;
      }

      // =====================================================
      // IF CATEGORY IS SOFTWARE OR HARDWARE → REQUIRE CONTENT
      // =====================================================
      if (category === "Development" || category === "Infrastructure") {
        if (!content) {
          toastFire("Please select Content.", "warning");
          $("#ticketContent").focus();
          return;
        }
        supportIssue = ""; // not required
      }

      // =====================================================
      // IF CATEGORY IS NOT SOFTWARE/HARDWARE → REQUIRE SUPPORT ISSUE
      // =====================================================
      else {
        if (!supportIssue) {
          toastFire("Support Issue is required for this category.", "warning");
          $("#ticketSupportIssue").focus();
          return;
        }
      }

      // =====================================================
      // Additional information always required
      // =====================================================
      if (!additionalInfo) {
        toastFire(
          "Please input information before you submit the ticket.",
          "warning",
        );
        $("#ticketAdditionalInformation").focus();
        return;
      }

      // =====================================================
      // ✅ CAPTCHA VALIDATION (ONLY FOR OTHER CATEGORY)
      // =====================================================
      // if (category === "Others") {
      //   let userInput = $("#captchaInput").val().trim();

      //   if (!userInput) {
      //     toastFire("⚠️ Please solve the CAPTCHA.", "warning");
      //     return;
      //   }

      //   if (parseInt(userInput) !== captchaAnswer) {
      //     toastFire("❌ Incorrect CAPTCHA. Try again.", "error");
      //     captchaAnswer = generateCaptcha(); // refresh
      //     return;
      //   }
      // }

      // =====================================================
      // ✅ CAPTCHA VALIDATION (ONLY FOR OTHER CATEGORY)
      // =====================================================
      if (category === "Others") {
        if (!captchaVerified) {
          toastFire("⚠️ Please verify you're not a robot.", "warning");
          return;
        }
      }

      // =====================================================
      // PREPARE FORMDATA
      // =====================================================
      let formData = new FormData();
      formData.append("empid", empid);
      formData.append("category", category);
      formData.append("content", content || "");
      formData.append("level", level);
      formData.append("support_issue", supportIssue);
      formData.append("additional_information", additionalInfo);
      formData.append("confirm_suggestion", bypassSuggestionPrompt ? "1" : "0");
      bypassSuggestionPrompt = false;
      // formData.append("priority", $("#ticketPriority").val());
      formData.append("action", "createTicket");

      let fileInputVal = fileInput[0].files[0];
      if (fileInputVal) formData.append("attachment", fileInputVal);
      for (let pair of formData.entries()) {
        console.log(pair[0] + ":", pair[1]);
      }
      // =====================================================
      // SUBMIT REQUEST
      // =====================================================
      ajax.request({
        url: "function_create_ticket.php",
        method: "POST",
        data: formData,
        processData: false,
        contentType: false,

        onSuccess: function (parsed) {
          console.log("✅ Ticket creation response:", parsed);

          if (parsed.status_code === 200) {
            let ticketData = parsed.data || {};
            let ticket_no = ticketData.ticket_no || "UNKNOWN";
            let attachment = ticketData.attachmentFileName;

            // CAPTURE VALUES BEFORE CLEARING FORM
            let emailData = {
              category: $("#ticketCategory").val(),
              content: $("#ticketContent option:selected").text(),
              supportIssue: $("#ticketSupportIssue").val(),
              additionalInfo: $("#ticketAdditionalInformation").val(),
              // priority: $("#ticketPriority").val(),
            };

            // CLOSE & RESET
            $("#createTicketForm").offcanvas("hide");
            $("#txt_employee_name").val("");
            $("#ticketAdditionalInformation").val("");
            $("#ticketCategory").val("");
            $("#ticketContent").empty();
            $("#contentWrapper").hide();
            $("#ticketSupportIssue").val("");
            $("#captchaInput").val("");
            fileInput.val("");
            updateTicketCharCount();

            Swal.fire({
              title: "🎟️ Ticket Created Successfully!",
              html: `
            <div style="font-size:22px;margin-top:10px;">
                <b>Your Ticket Number:</b><br>
                <span id="ticketNoCopy" 
                      style="font-size:32px;color:#007bff;font-weight:bold;cursor:pointer;">
                    ${ticket_no}
                </span><br><br>

                <button id="copyBtn" 
                        style="padding:8px 15px;background-color:#007bff;color:white;border:none;border-radius:5px;cursor:pointer;">
                    📋 Copy
                </button><br><br>
                <span style="font-size:16px;color:#444;">
                    Make sure to mark your ticket as Resolved.
                </span>
                <br>
                <span style="font-size:16px;color:#444;">
                    Please save this ticket number for follow-ups.
                </span>
            </div>
          `,
              icon: "success",
              confirmButtonText: "OK",
              didOpen: () => {
                const copyBtn = document.getElementById("copyBtn");
                const ticketText = document.getElementById("ticketNoCopy");

                function copyAction() {
                  navigator.clipboard.writeText(ticket_no).then(() => {
                    copyBtn.innerText = "✅ Copied!";
                    copyBtn.style.backgroundColor = "#28a745";
                    ticketText.style.color = "#28a745";
                    copyBtn.disabled = true;
                    ticketText.style.pointerEvents = "none";
                  });
                }

                copyBtn.addEventListener("click", copyAction);
                ticketText.addEventListener("click", copyAction);
              },
            });

            // Send email notification
            sendTicketEmail(
              `Ticket # ${ticket_no}`,
              attachment,
              ticket_no,
              emailData,
            );

            $("");

            loadTickets();
          } else {
            if (
              parsed.status_code === 100 &&
              parsed.data &&
              (parsed.data.reason === "others_limit_reached" ||
                parsed.data.reason === "others_suggestion_prompt")
            ) {
              showOthersLimitSuggestionModal(parsed.data);
              return;
            }

            toastFire(
              parsed.status_msg || "❌ Failed to create ticket",
              "error",
            );
          }
        },

        onError: function (xhr, status, error) {
          console.log("STATUS:", status);
          console.log("ERROR:", error);

          console.log("===== RAW RESPONSE =====");
          console.log(xhr.responseText);
          console.log("========================");

          toastFire("❌ Ticket creation failed", "error");
        },
      });
    });
  });

  // =====================================================
  // SEND EMAIL FUNCTION
  // =====================================================
  function sendTicketEmail(
    subject,
    attachment,
    ticket_no = "",
    emailData = {},
  ) {
    let category = emailData.category || "-";
    let content = emailData.content || "-";
    let supportIssueEmail = emailData.supportIssue || "-";
    let additionalInfo = emailData.additionalInfo || "-";
    // let priority = emailData.priority || "Unclassified";

    let baseUrl = `${window.location.origin}/it-ticketing/frontend/assets/attach/`;
    let fileUrl = attachment ? baseUrl + attachment : null;

    // URL FIXED — moved here for safety
    let ticketViewURL = `http://127.0.0.1/it-ticketing/structure.php?page=tickets.view`;

    let message = `
  <div style="margin:0;padding:0;background:#f1f4f9;width:100%;font-family:Arial,Helvetica,sans-serif;">
    <table role="presentation" cellpadding="0" cellspacing="0" width="100%" style="background:#f1f4f9;padding:20px 0;">
      <tr>
        <td align="center">

          <table role="presentation" cellpadding="0" cellspacing="0" width="100%" 
                 style="max-width:600px;background:#ffffff;border-radius:10px;overflow:hidden;">

            <!-- HEADER -->
            <tr>
              <td style="background:#004aad;color:white;text-align:center;
                         padding:20px;font-size:20px;font-weight:bold;">
                IT Helpdesk Ticket Notification
              </td>
            </tr>

            <!-- CONTENT -->
            <tr>
              <td style="padding:25px;">

                <!-- GRID INFORMATION -->
                <table role="presentation" width="100%" cellpadding="0" cellspacing="0" 
                       style="font-size:15px;color:#333;border-collapse:collapse;">

                  <tr style="border-bottom:1px solid #ddd;">
                    <td style="padding:10px 5px;"><strong>Category:</strong></td>
                    <td style="padding:10px 5px;">${category}</td>
                  </tr>

                  <tr style="border-bottom:1px solid #ddd;">
                    <td style="padding:10px 5px;"><strong>Content:</strong></td>
                    <td style="padding:10px 5px;">${content}</td>
                  </tr>

                  <tr style="border-bottom:1px solid #ddd;">
                    <td style="padding:10px 5px;"><strong>Support Issue:</strong></td>
                    <td style="padding:10px 5px;">${supportIssueEmail}</td>
                  </tr>

                  <tr style="border-bottom:1px solid #ddd;">
                    <td style="padding:10px 5px;"><strong>Additional Info:</strong></td>
                    <td style="padding:10px 5px;">${additionalInfo}</td>
                  </tr>

                  <tr style="border-bottom:1px solid #ddd;">
                    <td style="padding:10px 5px;"><strong>Attachment:</strong></td>
                    <td style="padding:10px 5px;">
                      ${
                        fileUrl
                          ? `<a href="${fileUrl}" target="_blank" style="color:#004aad;text-decoration:underline;">View Attachment</a>`
                          : "No attachment"
                      }
                    </td>
                  </tr>

                </table>

                <!-- TICKET NUMBER BOX -->
                ${
                  ticket_no
                    ? `
                      <div style="margin-top:25px;padding:15px;
                                  border-left:4px solid #004aad;background:#eef4ff;">
                        <div style="font-size:16px;color:#004aad;font-weight:bold;">
                          Your CBK Ticket Number:
                        </div>
                        <div style="font-size:22px;font-weight:bold;margin-top:5px;color:#003a8c;">
                          ${ticket_no}
                        </div>
                        <div style="font-size:13px;margin-top:8px;color:#555;">
                          Please include this ticket number when following up.
                        </div>
                      </div>

                      <!-- FIXED: ALWAYS VISIBLE TICKET LINK -->
                      <div style="margin-top:20px;padding:12px;background:#f9fbff;border:1px solid #dce6ff;border-radius:6px;">
                        <strong style="color:#004aad;">View Your Ticket:</strong><br>
                        <a href="${ticketViewURL}" target="_blank" style="font-size:14px;color:#004aad;text-decoration:underline;">
                          Open Ticket Page
                        </a>
                      </div>
                    `
                    : ""
                }

              </td>
            </tr>

            <!-- FOOTER -->
            <tr>
              <td style="background:#fafafa;text-align:center;padding:15px;
                         font-size:12px;color:#777;line-height:18px;">
                CBK IT Helpdesk ${new Date().getFullYear()} <br>
                <span style="color:#999;font-size:11px;">
                  Please do not reply to this email.
                </span>
              </td>
            </tr>

          </table>

        </td>
      </tr>
    </table>
  </div>
`;

    // let cc_email = "it-helpdesk@cobankiat.com.ph";
    let cc_email = "joshua.rolloque@cobankiat.com.ph";

    let hiddenEmail = $("#hidden_emp_email").val().trim();
    let recipient =
      hiddenEmail !== "" ? hiddenEmail : localStorage.getItem("email");

    if (!recipient) {
      console.error("❌ No recipient email found, skipping email.");
      return;
    }

    $.ajax({
      url: "mailer/ticketmailer.php",
      type: "POST",
      data: {
        subject: subject,
        message: message,
        recipient: recipient,
        cc_email: cc_email,
      },
      success: function (response) {
        console.log("✅ Email sent:", response);
      },
      error: function (xhr, status, error) {
        console.error("❌ Email failed:", error);
      },
    });
  }

  // function generateCaptcha() {
  //   // Random numbers (medium difficulty)
  //   let a = Math.floor(Math.random() * 20) + 1;
  //   let b = Math.floor(Math.random() * 15) + 1;
  //   let c = Math.floor(Math.random() * 10) + 1;

  //   // Choose random operators
  //   let operators = ["+", "-", "*"];
  //   let op1 = operators[Math.floor(Math.random() * operators.length)];
  //   let op2 = operators[Math.floor(Math.random() * operators.length)];

  //   // Build expression text for user
  //   let expression = `${a} ${op1} ${b} ${op2} ${c}`;

  //   // Evaluate actual answer safely
  //   let answer = eval(expression);

  //   // Display equation
  //   $("#generatedCaptcha").text(expression + " = ?");
  //   $("#captchaInput").val(""); // reset

  //   return answer;
  // }

  // let captchaAnswer = null;

  // $("#ticketCategory").on("change", function () {
  //   let cat = $(this).val();

  //   if (cat === "Others") {
  //     $("#captchaWrapper").show();
  //     captchaAnswer = generateCaptcha();
  //   } else {
  //     $("#captchaWrapper").hide();
  //     captchaAnswer = null;
  //   }
  // });

  function generateCaptcha() {
    $("#robotCheck").prop("checked", false);
    $("#captchaLabel").text("I'm not a robot");
    $("#captchaLoading").hide();
    return false; // not verified yet
  }

  let captchaVerified = false;

  $(document).on("change", "#robotCheck", function () {
    if ($(this).is(":checked")) {
      $("#captchaLoading").show();
      $("#captchaLabel").text("Checking...");

      // simulate verification delay
      setTimeout(() => {
        captchaVerified = true;
        $("#captchaLoading").hide();
        $("#captchaLabel").text("Verified ✔️");
      }, 1500);
    } else {
      captchaVerified = false;
      $("#captchaLabel").text("I'm not a robot");
    }
  });

  $("#ticketCategory").on("change", function () {
    let cat = $(this).val();

    if (cat === "Others") {
      $("#captchaWrapper").show();
      captchaVerified = generateCaptcha();
    } else {
      $("#captchaWrapper").hide();
      captchaVerified = false;
    }
  });
  // tinymce.init({
  //   selector: "#ticketAdditionalInformation",
  //   height: 200,
  //   menubar: false,
  //   plugins: "lists link table code",
  //   toolbar:
  //     "undo redo | bold italic underline | bullist numlist | link table | code",
  //   branding: false,
  // });
});
