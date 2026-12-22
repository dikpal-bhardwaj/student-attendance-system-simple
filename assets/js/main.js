document.addEventListener("DOMContentLoaded", () => {
  initPasswordToggles();
  initLoginForm();
  initSignupForm();
});

function initPasswordToggles() {
  const buttons = document.querySelectorAll("[data-toggle-password]");
  buttons.forEach((btn) => {
    btn.addEventListener("click", () => {
      const targetId = btn.getAttribute("data-toggle-password");
      const input = document.getElementById(targetId);
      if (!input) return;

      const showing = input.type === "text";
      input.type = showing ? "password" : "text";
      btn.textContent = showing ? "Show" : "Hide";
    });
  });
}

function initLoginForm() {
  const form = document.getElementById("login-form");
  if (!form) return;

  const roleInput = document.getElementById("login-role");
  const usernameInput = document.getElementById("login-username");
  const passwordInput = document.getElementById("login-password");
  const submitBtn = document.getElementById("login-submit");
  const roleButtons = form.querySelectorAll("[data-role-option]");
  const demoButtons = document.querySelectorAll("[data-demo-role]");

  function setRole(role) {
    if (roleInput) roleInput.value = role;
    if (submitBtn) submitBtn.textContent = `Sign In as ${role}`;
    roleButtons.forEach((btn) => {
      const active = btn.getAttribute("data-role-option") === role;
      btn.classList.toggle("active", active);
      btn.setAttribute("aria-pressed", String(active));
    });
  }

  roleButtons.forEach((btn) => {
    btn.addEventListener("click", () => {
      setRole(btn.getAttribute("data-role-option"));
    });
  });

  demoButtons.forEach((btn) => {
    btn.addEventListener("click", () => {
      const role = btn.getAttribute("data-demo-role");
      const user = btn.getAttribute("data-demo-user");
      const pass = btn.getAttribute("data-demo-pass");
      setRole(role);
      if (usernameInput) usernameInput.value = user;
      if (passwordInput) passwordInput.value = pass;
    });
  });
}

function initSignupForm() {
  const form = document.getElementById("signup-form");
  if (!form) return;

  const roleInput = document.getElementById("signup-role");
  const idLabel = document.getElementById("signup-id-label");
  const idInput = document.getElementById("signup-account-id");
  const idHint = document.getElementById("signup-id-hint");
  const studentFields = document.getElementById("student-only-fields");
  const rollInput = document.getElementById("signup-roll-no");
  const classInput = document.getElementById("signup-class");
  const passwordInput = document.getElementById("signup-password");
  const confirmInput = document.getElementById("signup-confirm-password");
  const clientError = document.getElementById("signup-client-error");
  const submitBtn = document.getElementById("signup-submit");
  const roleButtons = form.querySelectorAll("[data-role-option]");

  const ID_CONFIG = {
    Admin: {
      label: "Admin ID",
      placeholder: "e.g., ADM-02",
      hint: "Unique administrator identifier (stored as Admin_ID).",
    },
    Teacher: {
      label: "Teacher ID",
      placeholder: "e.g., TCH-CS-04",
      hint: "Unique faculty identifier (stored as Teacher_ID).",
    },
    Student: {
      label: "Student ID",
      placeholder: "e.g., PS-251-811-0021",
      hint: "Gauhati University registration ID (stored as Student_ID).",
    },
  };

  function setSignupRole(role) {
    if (roleInput) roleInput.value = role;
    if (submitBtn) submitBtn.textContent = `Create ${role} Account`;

    roleButtons.forEach((btn) => {
      const active = btn.getAttribute("data-role-option") === role;
      btn.classList.toggle("active", active);
      btn.setAttribute("aria-pressed", String(active));
    });

    const cfg = ID_CONFIG[role] || ID_CONFIG.Student;
    if (idLabel) idLabel.textContent = cfg.label;
    if (idInput) idInput.placeholder = cfg.placeholder;
    if (idHint) idHint.textContent = cfg.hint;

    const isStudent = role === "Student";
    if (studentFields) {
      studentFields.hidden = !isStudent;
    }
    if (rollInput) rollInput.disabled = !isStudent;
    if (classInput) classInput.disabled = !isStudent;
  }

  roleButtons.forEach((btn) => {
    btn.addEventListener("click", () => {
      setSignupRole(btn.getAttribute("data-role-option"));
    });
  });

  setSignupRole(roleInput?.value || "Student");

  form.addEventListener("submit", (event) => {
    if (!passwordInput || !confirmInput || !clientError) return;
    clientError.hidden = true;
    clientError.textContent = "";

    if (passwordInput.value.length < 6) {
      event.preventDefault();
      clientError.textContent = "Password must be at least 6 characters long.";
      clientError.hidden = false;
      return;
    }

    if (passwordInput.value !== confirmInput.value) {
      event.preventDefault();
      clientError.textContent = "Password and Confirm Password do not match.";
      clientError.hidden = false;
    }
  });
}
