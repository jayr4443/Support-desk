window.filterFromDate = "";
window.filterToDate = "";

function normalizeDateInput(raw) {
  // Handles empty values and common date placeholders.
  const v = (raw ?? "").trim();
  if (!v) return "";
  if (v.toLowerCase() === "none") return "";
  if (v.toLowerCase() === "mm/dd/yyyy") return "";
  return v;
}

$(function () {
  const now = new Date();
  const yyyy = now.getFullYear();
  const mm = String(now.getMonth() + 1).padStart(2, "0");
  const dd = String(now.getDate()).padStart(2, "0");

  const firstDayOfMonth = `${yyyy}-${mm}-01`;
  const today = `${yyyy}-${mm}-${dd}`;

  $("#fromDate").val(firstDayOfMonth);
  $("#toDate").val(today);

  // Default range: start of month to end of today
  window.filterFromDate = firstDayOfMonth + " 00:00:00";
  window.filterToDate = today + " 23:59:59";

  $("#filterBtn").click(function () {
    const today = new Date().toISOString().split("T")[0]; // "YYYY-MM-DD"
    const fromRaw = normalizeDateInput($("#fromDate").val()); // "YYYY-MM-DD" or ""
    const toRaw = normalizeDateInput($("#toDate").val()); // "YYYY-MM-DD" or ""

    // Block future dates
    if (fromRaw && fromRaw > today) {
      toastFire("From date cannot be set in the future.", "warning");
      $("#fromDate").focus();
      return;
    }
    if (toRaw && toRaw > today) {
      toastFire("To date cannot be set in the future.", "warning");
      $("#toDate").focus();
      return;
    }

    // Block invalid range
    if (fromRaw && toRaw) {
      const from = new Date(fromRaw + "T00:00:00");
      const to = new Date(toRaw + "T00:00:00");
      if (from > to) {
        toastFire("From date cannot be later than To date.", "warning");
        $("#fromDate").focus();
        return;
      }
    }

    // If From is unset/placeholder, treat it as the start of the day.
    // (Time-only string is expected by the dashboard counters.)
    window.filterFromDate = fromRaw ? fromRaw + " 00:00:00" : "00:00:00";
    window.filterToDate = toRaw ? toRaw + " 23:59:59" : "";

    console.log(
      "📅 Updated global filter:",
      window.filterFromDate,
      "→",
      window.filterToDate
    );

    $(document).trigger("filter:updated", {
      fromDate: window.filterFromDate,
      toDate: window.filterToDate,
    });
  });
});
