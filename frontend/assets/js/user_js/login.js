$(function () {
  let ajax = new AjaxManager("backend/");

  function formatEmpName(name) {
    // Split name by spaces
    let parts = name.trim().split(" ");

    // Regex to detect Roman numerals (I, II, III, IV, etc.)
    const romanRegex = /^(I|II|III|IV|V|VI|VII|VIII|IX|X)$/i;

    for (let i = 0; i < parts.length; i++) {
      if (i === parts.length - 1 && romanRegex.test(parts[i])) {
        // Last part is Roman numeral, keep uppercase
        parts[i] = parts[i].toUpperCase();
      } else if (parts[i].length > 0) {
        // Normal capitalization for other parts
        parts[i] =
          parts[i][0].toUpperCase() + parts[i].substring(1).toLowerCase();
      }
    }

    return parts.join(" ");
  }

  function getCurrentThemeKey() {
    const today = new Date();
    const month = today.getMonth() + 1;
    const day = today.getDate();

    if (month === 2 && day >= 13 && day <= 15) return "valentine";
    if (month === 12 && day >= 1 && day <= 28) return "christmas";
    if ((month === 12 && day >= 30) || (month === 1 && day <= 2))
      return "newYear";
    if ((month === 3 && day >= 30) || (month === 4 && day <= 5))
      return "easter";
    if ((month === 10 && day >= 25) || (month === 11 && day <= 2))
      return "halloween";

    return "default";
  }

  $("#btn_login").on("click", function (e) {
    e.preventDefault();

    let username = $("#txt_username").val().trim();
    let password = $("#txt_password").val().trim();

    let selectedTheme = $("#themeSelector").val();

    if (!username || !password) {
      window.toastFire("Please enter both username and password.", "warning");
      return;
    }

    ajax.post(
      "user/function_login.php",
      {
        action: "ldapAndLogin",
        un: username,
        up: password,
        selectedTheme: selectedTheme,
      },
      function (data) {
        console.log("Login Failed:", data);

        if (data.status_code == 404) {
          window.toastFire(data.status_msg || "Login attempt failed.", "error");
          return;
        }

        const emp = data.data[0];
        const role = emp.tier_level;

        console.log("Login Success:", emp);

        // Save user info
        const formattedName = formatEmpName(emp.empname);
        localStorage.setItem("employee_name", formattedName);
        localStorage.setItem("deptid", emp.deptid);
        localStorage.setItem("uid", emp.id);
        localStorage.setItem("empid", emp.empid);
        localStorage.setItem("email", emp.email);
        localStorage.setItem("tier_level", role);
        localStorage.setItem("department", emp.department);
        localStorage.setItem("position", emp.position);

        // Decide theme
        let finalTheme = getCurrentThemeKey(); // default: date-based

        if (role !== "USER" && selectedTheme && selectedTheme !== "") {
          // ADMIN or SUPER ADMIN can override
          finalTheme = selectedTheme;
        }

        localStorage.setItem("theme_type", finalTheme);

        // Redirect
        location.replace("structure.php?page=announcement.view");
      },
      function (xhr, status, error) {
        console.error("Login Error:", status, error);
        window.toastFire("Something went wrong. Please try again.", "error");
      },
    );
  });
});

// $(function () {
//   let ajax = new AjaxManager("backend/");

//   $("#btn_login").on("click", function (e) {
//     e.preventDefault();
//     console.log("Login button clicked");

//     let username = $("#txt_username").val().trim();
//     let password = $("#txt_password").val().trim();

//     if (!username || !password) {
//       window.toastFire("Please enter both username and password.", "warning");
//       return;
//     }

//     ajax.post(
//       "user/function_login.php",
//       {
//         action: "ldapAndLogin",
//         un: username,
//         up: password,
//       },
//       function (data) {
//         console.log("Response:", data);

//         if (data.status_code == "200") {
//           const emp = data.data[0];
//           localStorage.setItem("employee_name", emp.empname);
//           localStorage.setItem("deptid", emp.deptid);
//           localStorage.setItem("uid", emp.id);
//           localStorage.setItem("empid", emp.empid);
//           localStorage.setItem("email", emp.email);
//           localStorage.setItem("tier_level", emp.tier_level);
//           localStorage.setItem("department", emp.department);

//           location.replace("structure.php?page=dashboard");
//         } else {
//           window.toastFire(data.status_msg || "Login attempt failed.", "error");
//         }
//       },
//       function (xhr, status, error) {
//         console.error("Login Error:", status, error);
//         window.toastFire("Something went wrong. Please try again.", "error");
//       }
//     );
//   });
// });

// $(function () {
//   let ajax = new AjaxManager("backend/");

//   // Helper: Set cookie
//   function setCookie(name, value, days) {
//     let expires = "";
//     if (days) {
//       let date = new Date();
//       date.setTime(date.getTime() + days * 24 * 60 * 60 * 1000);
//       expires = "; expires=" + date.toUTCString();
//     }
//     document.cookie =
//       name + "=" + encodeURIComponent(value) + expires + "; path=/";
//   }

//   $("#btn_login").on("click", function (e) {
//     e.preventDefault();
//     console.log("Login button clicked");

//     let username = $("#txt_username").val().trim();
//     let password = $("#txt_password").val().trim();

//     if (!username || !password) {
//       alert("Please enter both username and password.");
//       return;
//     }

//     ajax.post(
//       "user/login_query.php",
//       {
//         action: "ldapAndLogin",
//         un: username,
//         up: password,
//       },
//       function (data) {
//         console.log("Response:", data);

//         if (data.status_code == "200") {
//           const emp = data.data[0];

//           // ✅ Store in cookies (valid for 7 days)
//           setCookie("employee_name", emp.empname, 7);
//           setCookie("deptid", emp.deptid, 7);
//           setCookie("uid", emp.id, 7);
//           setCookie("empid", emp.empid, 7);
//           setCookie("email", emp.email, 7);
//           setCookie("tier_level", emp.tier_level, 7);

//           location.replace("structure.php?page=dashboard");
//         } else {
//           alert(data.status_msg || "Login attempt failed.");
//         }
//       },
//       function (xhr, status, error) {
//         console.error("Login Error:", status, error);
//         alert("Something went wrong. Please try again.");
//       }
//     );
//   });
// });
