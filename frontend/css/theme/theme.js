(function () {
  const currentYear = new Date().getFullYear();
  // Theme Configuration
  const themes = {
    christmas: {
      startDate: { month: 12, day: 1 },
      endDate: { month: 12, day: 28 },
      colors: {
        primary: "#c41e3a",
        secondary: "#165b33",
        light: "#dc143c",
        accent: "#ffd700",
        bgStart: "#0f2027",
        bgMid: "#203a43",
        bgEnd: "#2c5364",
      },
      title: " Merry Christmas!",
      icon: "bi-tree-fill",
      message:
        "Season's greetings! May your holidays be filled with joy and your tickets be resolved swiftly.",
      welcome: "🎅 Ho Ho Hello!",
      decorations: "snowflakes",
    },
    newYear: {
      startDate: { month: 12, day: 30 },
      endDate: { month: 1, day: 2 },
      colors: {
        primary: "#ffd700",
        secondary: "#ff6b35",
        light: "#ffb700",
        accent: "#00d4ff",
        bgStart: "#1a1a2e",
        bgMid: "#16213e",
        bgEnd: "#0f3460",
      },
      title: "Happy New Year!",
      icon: "bi-stars",
      message:
        "Ring in the New Year with renewed energy and bright ideas! Our IT team is here to ensure your systems start the year strong and secure.",
      welcome: `✨ Cheers to ${currentYear}!`, // 🎉 auto-updates based on current year
      decorations: "fireworks",
    },
    valentine: {
      startDate: { month: 2, day: 13 },
      endDate: { month: 2, day: 15 },
      colors: {
        primary: "#ff1744",
        secondary: "#f50057",
        light: "#ff4569",
        accent: "#ff80ab",
        bgStart: "#2c1a1d",
        bgMid: "#4a2c2a",
        bgEnd: "#8e2c3a",
      },
      title: "Happy Valentine's Day!",
      icon: "bi-heart-fill",
      message:
        "Show your IT team some love! We're here to support you with care and dedication.",
      welcome: "💖 Love is in the Air!",
      decorations: "hearts",
    },
    halloween: {
      startDate: { month: 10, day: 25 },
      endDate: { month: 11, day: 2 },
      colors: {
        primary: "#ff6b00",
        secondary: "#4a148c",
        light: "#ff8c00",
        accent: "#ffa726",
        bgStart: "#1a0b2e",
        bgMid: "#2d1b3d",
        bgEnd: "#452c63",
      },
      title: "Happy Halloween!",
      icon: "bi-moon-stars-fill",
      message:
        "No tricks, just treats! Our IT support team is here to vanquish your technical demons.",
      welcome: "👻 Boo‑tiful Day!",
      decorations: "spookyEyes",
    },
    easter: {
      startDate: { month: 3, day: 30 },
      endDate: { month: 4, day: 5 },
      colors: {
        primary: "#549c54",
        secondary: "#719371",
        light: "#e3e8d9",
        accent: "#f0b15e",
        bgStart: "#708070",
        bgMid: "#304f30",
        bgEnd: "#75f775",
      },
      title: "✟ He is Risen!",
      icon: "bi-sunrise-fill",
      message:
        "Celebrate hope and renewal. Our team is here to help with care and dedication.",
      welcome: "Happy Easter!",
      decorations: ["crosses", "eggs", "bunnies", "flowers", "sun"],
    },
    default: {
      colors: {
        primary: "#9a1c20",
        secondary: "#cd902a",
        light: "#f3da95",
        accent: "#edae20",
        bgStart: "#2c3038",
        bgMid: "#3a3f48",
        bgEnd: "#9a1c20",
      },
      // title: "Default Theme",
      // icon: "bi-headset",
      message:
        "CBK Hardware, Inc., values its hardworking and dedicated employees, who embody the five core values: Passion, Discipline, Kindness, Honesty and Innovation that empowered them to deliver their best by providing solutions to the needs of their customers.",
      welcome: "Welcome Back",
      decorations: "none",
    },
  };

  function getCurrentTheme() {
    const today = new Date();
    const todayOnly = new Date(
      today.getFullYear(),
      today.getMonth(),
      today.getDate(),
    );

    for (const [key, theme] of Object.entries(themes)) {
      if (key === "default") continue;

      const start = theme.startDate;
      const end = theme.endDate;

      let startDate = new Date(today.getFullYear(), start.month - 1, start.day);
      let endDate = new Date(today.getFullYear(), end.month - 1, end.day);

      // 🔥 Handle cross-year (e.g. Dec 30 → Jan 2)
      if (end.month < start.month) {
        if (today.getMonth() + 1 < start.month) {
          startDate = new Date(
            today.getFullYear() - 1,
            start.month - 1,
            start.day,
          );
        } else {
          endDate = new Date(today.getFullYear() + 1, end.month - 1, end.day);
        }
      }

      if (todayOnly >= startDate && todayOnly <= endDate) {
        return theme;
      }
    }

    return themes.default;
  }

  function applyTheme(themeKey = null) {
    const theme = themeKey ? themes[themeKey] : getCurrentTheme();
    const root = document.documentElement;

    // Apply primary color variables
    Object.entries(theme.colors).forEach(([key, value]) => {
      root.style.setProperty(
        `--${key.replace(/[A-Z]/g, (m) => "-" + m.toLowerCase())}`,
        value,
      );
    });

    // Apply theme-specific accent colors to UI elements
    root.style.setProperty("--accent-color", theme.colors.primary);
    root.style.setProperty("--accent-hover", theme.colors.secondary);

    // Update body background gradient
    document.body.style.background = `linear-gradient(135deg, ${theme.colors.bgStart} 0%, ${theme.colors.bgMid} 50%, ${theme.colors.bgEnd} 100%)`;

    // Apply sidebar gradient with theme colors
    const sidebar = document.querySelector(".sidebar");
    if (sidebar) {
      sidebar.style.background = `linear-gradient(180deg, 
        ${theme.colors.primary}15 0%,
        ${theme.colors.secondary}10 50%,
        ${theme.colors.bgEnd}08 100%)`;
    }

    // Apply navbar background
    const navbar = document.querySelector(".navbar");
    if (navbar) {
      navbar.style.background = `linear-gradient(90deg, 
        ${theme.colors.primary}10, 
        ${theme.colors.secondary}08)`;
      navbar.style.backdropFilter = "blur(1px)";
    }

    // Apply footer background (match navbar)
    // const footer = document.querySelector(".footer");
    // if (footer) {
    //   footer.style.background = `linear-gradient(90deg,
    // ${theme.colors.primary}AA,
    // ${theme.colors.secondary}88)`;
    //   footer.style.backdropFilter = "blur(6px)";
    // }

    // Derived overlays
    root.style.setProperty("--bg-overlay-1", theme.colors.primary + "1a");
    root.style.setProperty("--bg-overlay-2", theme.colors.secondary + "26");

    // Update text content
    const titleEl = document.getElementById("themeTitle");
    if (titleEl)
      titleEl.innerHTML = `<i class="bi ${theme.icon}"></i><span>${theme.title}</span>`;

    // Update navbar brand dynamically
    // const navbarBrand = document.getElementById("navbarBrand");
    // if (navbarBrand) {
    //   if (theme.title !== "Default Theme") {
    //     navbarBrand.innerHTML = `${theme.title} <i class="bi ${theme.icon} ms-1"></i>`;
    //   } else {
    //     navbarBrand.textContent = "IT Ticketing Dashboard";
    //   }
    // }

    const msgEl = document.getElementById("themeMessage");
    if (msgEl) msgEl.textContent = theme.message;

    const welcomeEl = document.getElementById("welcomeText");
    if (welcomeEl) welcomeEl.textContent = theme.welcome;

    // Apply theme colors to buttons
    applyButtonStyles(theme);

    // Apply theme colors to cards
    applyCardStyles(theme);

    // Decorations
    addDecorations(theme.decorations);
  }

  function applyButtonStyles(theme) {
    const buttons = document.querySelectorAll(
      ".btn-primary, .btn-primary-reversed, .btn",
    );
    buttons.forEach((btn) => {
      if (btn.classList.contains("btn-primary")) {
        btn.style.background = `linear-gradient(135deg, ${theme.colors.primary} 0%, ${theme.colors.secondary} 100%)`;
        btn.style.boxShadow = `0 4px 20px ${theme.colors.primary}50`;
      } else if (btn.classList.contains("btn-primary-reversed")) {
        btn.style.background = `linear-gradient(135deg, ${theme.colors.secondary} 0%, ${theme.colors.primary} 100%)`;
        btn.style.boxShadow = `0 4px 20px ${theme.colors.secondary}50`;
      }
    });
  }

  function applyCardStyles(theme) {
    const cards = document.querySelectorAll(".card");
    cards.forEach((card) => {
      card.style.borderColor = `${theme.colors.primary}30`;
    });
  }

  window.applyTheme = applyTheme;

  function addDecorations(type) {
    const container = document.getElementById("themeDecorations");
    if (!container) return;

    container.innerHTML = "";
    const oldCanvas = document.getElementById("fireworksCanvas");
    if (oldCanvas) oldCanvas.remove();
    if (container.fireworkAnimationFrame) {
      cancelAnimationFrame(container.fireworkAnimationFrame);
      container.fireworkAnimationFrame = null;
    }

    const emojisMap = {
      snowflakes: ["❄"],
      hearts: ["❤️", "🍫", "🌹", "💐"],
      spookyEyes: ["🎃", "👻", "🍬"],
    };

    if (type === "snowflakes" || type === "hearts" || type === "spookyEyes") {
      const emojis = emojisMap[type];
      const count = type === "hearts" ? 25 : type === "spookyEyes" ? 30 : 35;
      for (let i = 0; i < count; i++) {
        const d = document.createElement("div");
        d.className =
          type === "snowflakes"
            ? "snowflake"
            : type === "hearts"
              ? "heart"
              : "halloween-deco";
        d.textContent = emojis[Math.floor(Math.random() * emojis.length)];
        d.style.left = Math.random() * 100 + "%";
        d.style.fontSize = Math.random() + 0.7 + "em";
        d.style.animationDuration = Math.random() * 3 + 5 + "s";
        d.style.animationDelay = Math.random() * 5 + "s";
        d.style.opacity = 0.8 + Math.random() * 0.2;

        // 🌨 Make snowflakes white
        if (type === "snowflakes") {
          d.style.color = "#ffffff";
          d.style.textShadow = "0 0 8px rgba(255, 255, 255, 0.8)";
        }

        container.appendChild(d);
      }
    }

    if (Array.isArray(type)) {
      const emojisMap = {
        crosses: ["✝️", "✟", "✞"],
        eggs: ["🥚", "🟠", "🟡", "🟢", "🟣"],
        bunnies: ["🐰"],
        flowers: ["🌸"],
        sun: ["☀️"],
      };

      type.forEach((t) => {
        const emojis = emojisMap[t] || [];
        const count = 5 + Math.floor(Math.random() * 5);
        for (let i = 0; i < count; i++) {
          const d = document.createElement("div");
          d.className = t === "crosses" ? "cross-deco" : "halloween-deco";
          d.textContent = emojis[Math.floor(Math.random() * emojis.length)];
          d.style.left = Math.random() * 100 + "%";
          d.style.fontSize = Math.random() * 1 + 0.8 + "em";
          d.style.animationDuration = Math.random() * 4 + 6 + "s";
          d.style.animationDelay = Math.random() * 5 + "s";
          container.appendChild(d);
        }
      });
    }

    if (type === "fireworks") {
      const canvas = document.createElement("canvas");
      canvas.id = "fireworksCanvas";
      canvas.style.cssText = `
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    z-index: -1;
    pointer-events: none;
    background: transparent;
  `;
      document.body.appendChild(canvas);

      const ctx = canvas.getContext("2d");
      let w = (canvas.width = window.innerWidth);
      let h = (canvas.height = window.innerHeight);

      // === CONFIGURATION ===
      const gravity = 0.02;
      const friction = 0.98;
      const trailOpacity = 0.05;
      const launchInterval = 300; // ms between launches
      const colors = [
        "#ff4d4d", // red
        "#ffd633", // yellow
        "#33ccff", // sky blue
        "#ff66ff", // pink
        "#00ff99", // mint green
        "#ff9933", // orange
        "#66ff66", // light green
        "#9966ff", // purple
        "#0099ff", // deep blue
        "#ff3399", // magenta
        "#ffcc00", // gold
        "#00cc99", // teal
        "#ff6600", // bright orange
        "#cc33ff", // violet
        "#66ffff", // cyan
        "#ff5050", // coral red
        "#99ff33", // lime green
        "#ff6699", // light pink
        "#3399ff", // medium blue
        "#ffcc66", // light orange
      ];

      const rockets = [];
      const particles = [];

      // === HELPERS ===
      const random = (min, max) => Math.random() * (max - min) + min;
      const hexToRgb = (hex) => {
        const bigint = parseInt(hex.replace("#", ""), 16);
        return [(bigint >> 16) & 255, (bigint >> 8) & 255, bigint & 255];
      };

      // === CLASSES ===
      class Rocket {
        constructor() {
          this.x = random(w * 0.2, w * 0.8);
          this.y = h;
          this.vx = random(-1.5, 1.5);
          this.vy = random(-10, -14);
          this.color = colors[Math.floor(Math.random() * colors.length)];
          this.burstHeight = random(h * 0.2, h * 0.5);
          this.trail = [];
        }

        update() {
          this.trail.push({ x: this.x, y: this.y });
          if (this.trail.length > 8) this.trail.shift();

          this.x += this.vx;
          this.y += this.vy;
          this.vy += gravity * 0.3;

          // Explode when reaching burst height
          if (this.vy >= 0 || this.y <= this.burstHeight) {
            this.explode();
            return false;
          }
          return true;
        }

        draw(ctx) {
          ctx.beginPath();
          const [r, g, b] = hexToRgb(this.color);
          for (let i = 0; i < this.trail.length; i++) {
            const t = this.trail[i];
            const alpha = i / this.trail.length;
            ctx.fillStyle = `rgba(${r}, ${g}, ${b}, ${alpha})`;
            ctx.fillRect(t.x, t.y, 2, 2);
          }

          // Draw bright head
          ctx.beginPath();
          ctx.fillStyle = `rgba(${r}, ${g}, ${b}, 1)`;
          ctx.arc(this.x, this.y, 2.5, 0, Math.PI * 2);
          ctx.fill();
        }

        explode() {
          const [r, g, b] = hexToRgb(this.color);
          const particleCount = random(80, 150);
          const baseSpeed = random(2.5, 5);

          for (let i = 0; i < particleCount; i++) {
            const angle = (Math.PI * 2 * i) / particleCount;
            const speed = baseSpeed * (0.5 + Math.random());
            const color =
              Math.random() < 0.3
                ? colors[Math.floor(Math.random() * colors.length)]
                : `rgb(${r}, ${g}, ${b})`;
            particles.push(new Particle(this.x, this.y, color, angle, speed));
          }

          // Add a small smoke puff
          for (let i = 0; i < 30; i++) {
            particles.push(
              new Smoke(this.x, this.y, `rgba(80,80,80,${random(0.2, 0.6)})`),
            );
          }
        }
      }

      class Particle {
        constructor(x, y, color, angle, speed) {
          this.x = x;
          this.y = y;
          this.vx = Math.cos(angle) * speed * random(0.8, 1.2);
          this.vy = Math.sin(angle) * speed * random(0.8, 1.2);
          this.life = random(80, 150);
          this.size = random(1, 3);
          this.color = color;
          this.alpha = 1;
          this.sparkle = Math.random() < 0.3;
        }

        update() {
          this.x += this.vx;
          this.y += this.vy;
          this.vy += gravity;
          this.vx *= friction;
          this.vy *= friction;
          this.life--;
          this.alpha = Math.max(0, this.life / 120);
        }

        draw(ctx) {
          const flicker = this.sparkle ? Math.random() * 0.4 + 0.6 : 1;
          ctx.beginPath();
          ctx.fillStyle = this.color
            .replace("rgb", "rgba")
            .replace(")", `, ${this.alpha * flicker})`);
          ctx.arc(this.x, this.y, this.size, 0, Math.PI * 2);
          ctx.fill();
        }

        get isAlive() {
          return this.life > 0;
        }
      }

      class Smoke {
        constructor(x, y, color) {
          this.x = x + random(-5, 5);
          this.y = y + random(-5, 5);
          this.vx = random(-0.3, 0.3);
          this.vy = random(-0.5, -1);
          this.life = random(60, 100);
          this.alpha = 1;
          this.color = color;
          this.size = random(8, 15);
        }

        update() {
          this.x += this.vx;
          this.y += this.vy;
          this.life--;
          this.alpha = this.life / 100;
        }

        draw(ctx) {
          ctx.beginPath();
          ctx.fillStyle = this.color.replace(
            /[\d.]+\)$/g,
            `${this.alpha.toFixed(2)})`,
          );
          ctx.arc(this.x, this.y, this.size, 0, Math.PI * 2);
          ctx.fill();
        }

        get isAlive() {
          return this.life > 0;
        }
      }

      // === MAIN LOOP ===
      let lastLaunch = 0;
      function animate(timestamp) {
        ctx.fillStyle = `rgba(0, 0, 0, ${trailOpacity})`;
        ctx.fillRect(0, 0, w, h);

        // Launch new rockets periodically
        if (timestamp - lastLaunch > launchInterval) {
          if (Math.random() < 0.6) rockets.push(new Rocket());
          lastLaunch = timestamp;
        }

        // Update & draw rockets
        for (let i = rockets.length - 1; i >= 0; i--) {
          const r = rockets[i];
          if (!r.update()) rockets.splice(i, 1);
          else r.draw(ctx);
        }

        // Update & draw explosion particles
        for (let i = particles.length - 1; i >= 0; i--) {
          const p = particles[i];
          p.update();
          p.draw(ctx);
          if (!p.isAlive) particles.splice(i, 1);
        }

        requestAnimationFrame(animate);
      }

      animate();

      window.addEventListener("resize", () => {
        w = canvas.width = window.innerWidth;
        h = canvas.height = window.innerHeight;
      });
    }
  }

  document.addEventListener("DOMContentLoaded", () => {
    // Theme selector
    const selector = document.getElementById("themeSelector");
    if (selector) {
      selector.addEventListener("change", () => {
        const val = selector.value;
        applyTheme(val || null);
      });
    }

    // Password toggle
    const pass = document.getElementById("txt_password");
    const btn = document.getElementById("togglePassword");
    if (pass && btn) {
      const icon = btn.querySelector("i");
      btn.addEventListener("click", () => {
        if (pass.type === "password") {
          pass.type = "text";
          icon.classList.replace("bi-eye-slash", "bi-eye");
        } else {
          pass.type = "password";
          icon.classList.replace("bi-eye", "bi-eye-slash");
        }
      });
    }

    // Login button loading
    const loginBtn = document.getElementById("btn_login");
    if (loginBtn) {
      const form = loginBtn.closest("form");
      if (form) {
        form.addEventListener("submit", () => {
          loginBtn.innerHTML =
            '<i class="bi bi-hourglass-split me-2"></i>Signing In...';
          loginBtn.disabled = true;
        });
      }
    }
  });

  // Initialize theme safely
  applyTheme();
})();
