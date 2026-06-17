$(function () {
  window.toastFire = function (message, type = "success") {
    Swal.fire({
      toast: true,
      position: "top-end",
      icon: type,
      title: message,
      showConfirmButton: false,
      timer: 2000,
      timerProgressBar: true,
      background: "#1e1e2f",
      color: "#00ffe0",
      customClass: {
        popup: "animated-toast",
      },
      didOpen: (toast) => {
        toast.addEventListener("mouseenter", Swal.stopTimer);
        toast.addEventListener("mouseleave", Swal.resumeTimer);
      },
    });
  };

  window.confirmFire = function (
    {
      title = "Are you sure?",
      text = "",
      icon = "warning",
      confirmButtonText = "OK",
      cancelButtonText = "Cancel",
    } = {}
  ) {
    return Swal.fire({
      title,
      text,
      icon,
      showCancelButton: true,
      confirmButtonText,
      cancelButtonText,
      reverseButtons: true,
      focusCancel: true,
      background: "#ffffff",
      color: "#ffffff",
      customClass: {
        popup: "animated-toast",
        confirmButton: "swal-confirm-rounded",
        cancelButton: "swal-cancel-rounded",
      },
      didOpen: (popup) => {
        const titleEl = popup.querySelector(".swal2-title");
        const textEl = popup.querySelector(".swal2-html-container");

        if (titleEl) titleEl.style.color = "#ef4444";
        if (textEl) textEl.style.color = "#000000";
      },
    });
  };
});
