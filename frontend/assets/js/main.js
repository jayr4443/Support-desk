$(function () {
  // ✅ Display logged-in user's name
  const employeeName = localStorage.getItem("employee_name");
  if (employeeName) {
    $(".profile_name").text(employeeName);
  }

  let position = localStorage.getItem("position");
  if (position) {
    $(".profile_position").text(position);
  }

  // let level_access = localStorage.getItem("tier_level");

  // let superAdmin = [
  //   "Andriah Geine P. Roperos",
  //   "Soriel E. Clemete III",
  //   "Princess C. Solis",
  // ];

  // if (level_access) {
  //   if (level_access === "Tier 0" || superAdmin.includes(employeeName)) {
  //     $(".level_access").text("Super Admin");
  //   } else if (level_access === "Developer Admin") {
  //     $(".level_access").text("Developer Admin");
  //   } else if (level_access === "USER") {
  //     $(".level_access").text("USER");
  //   } else {
  //     $(".level_access").text("ADMIN");
  //     $("#pending-requests-tab").hide(); // Tier 1 - Tier 5
  //   }
  // }

  let level_access = localStorage.getItem("tier_level");

  let superAdmin = [
    "Andriah Geine P. Roperos",
    "Soriel E. Clemete III",
    "Princess C. Solis",
  ];

  if (level_access) {
    if (level_access === "Tier 0" || level_access === "Tier 3" || level_access === "Tier 4" || superAdmin.includes(employeeName)) {
      $(".level_access").text("Super Admin");
    } else if (level_access === "USER") {
      $(".level_access").text("USER");
    } else {
      $(".level_access").text("ADMIN");
      $("#pending-requests-tab").hide(); // Tier 1 - Tier 2
    }
  }

  // ✅ Get tier level
  const tierLevel = (localStorage.getItem("tier_level") || "").toUpperCase();

  // ✅ Hide restricted links for USER
  if (tierLevel === "USER") {
    // Sidebar restrictions
    $("a[href*='page=dashboard']").hide();
    $("a[href*='page=knowledge_base']").hide();

    // Navbar restrictions
    $(".btn_content").hide();
    $(".btn_leveling").hide();
  }

  // ✅ Optional: Redirect to login if not logged in
  if (
    !localStorage.getItem("employee_name") ||
    !localStorage.getItem("tier_level")
  ) {
    window.location.replace("index.php");
  }

  // ✅ Logout handler
  $("#logoutBtn").on("click", function (e) {
    e.preventDefault();
    localStorage.clear();
    window.location.replace("index.php");
  });
});
