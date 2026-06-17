$(function () {
  function showTicketModal(title, content) {
    $("#ticketModalTitle").text(title);
    $("#ticketModalBody").html(content);
    $("#ticketModalCard").modal("show");
  }

  $(".btn_total_tickets").on("click", function () {
    showTicketModal(
      "Total Tickets",
      "<p>Showing all total tickets here...</p>"
    );
  });

  $(".btn_open_tickets").on("click", function () {
    showTicketModal("Open Tickets", "<p>Showing open tickets here...</p>");
  });

  $(".btn_inprogress_tickets").on("click", function () {
    showTicketModal(
      "In Progress Tickets",
      "<p>Showing in-progress tickets here...</p>"
    );
  });

  $(".btn_pending_tickets").on("click", function () {
    showTicketModal(
      "Pending Tickets",
      "<p>Showing pending tickets here...</p>"
    );
  });

  $(".btn_resolved_tickets").on("click", function () {
    showTicketModal(
      "Resolved Tickets",
      "<p>Showing resolved tickets here...</p>"
    );
  });

  $(".btn_overdue_tickets").on("click", function () {
    showTicketModal(
      "Overdue Tickets",
      "<p>Showing overdue tickets here...</p>"
    );
  });
});
