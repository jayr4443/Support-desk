$(function () {
  let empid = localStorage.getItem("empid");
  let ajax = new AjaxManager("backend/user/");

  getProfile();

  $("#btn_upload_profile").on("click", function (e) {
    e.preventDefault();
    $("#profileImage").click();
  });

  $("#profileImage").on("change", function () {
    let file = this.files[0];
    if (!file) return;

    let formData = new FormData();
    formData.append("action", "uploadProfile");
    formData.append("empid", empid);
    formData.append("profile_image", file);

    ajax.request({
      url: "function_upload_profile.php",
      method: "POST",
      data: formData,
      processData: false,
      contentType: false,
      onSuccess: function (data) {
        if (data.status_code === 200) {
          $("#profilePreview").attr(
            "src",
            "frontend/assets/uploads/" + data.data.profile_image
          );

          toastFire("Profile updated successfully!", "success");
        } else {
          toastFire(data.status_msg || "Failed to update profile", "error");
        }
      },
      onError: function (xhr, status, error) {
        console.error("AJAX Error:", error);
        toastFire("AJAX Error: " + error, "error");
      },
    });
  });

  function getProfile() {
    ajax.post(
      "function_upload_profile.php",
      { action: "getProfile", empid: empid },
      function (data) {
        if (data.status_code === 200 && data.data.profile_image) {
          $("#profilePreview").attr(
            "src",
            "frontend/assets/uploads/" + data.data.profile_image
          );
        } else {
          $("#profilePreview").attr(
            "src",
            "frontend/assets/uploads/default.png"
          );
        }
      },
      function (xhr, status, error) {
        console.error("AJAX Error:", error);
      }
    );
  }
});
