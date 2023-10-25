const body = document.querySelector('body'),
sidebar = body.querySelector('nav'),
toggle = body.querySelector(".toggle"),
modeSwitch = body.querySelector(".toggle-switch"),
modeText = body.querySelector(".mode-text");

// Read dark mode preference from cookie and apply it if it exists
const darkModeEnabled = getCookie("darkModeEnabled");
if (darkModeEnabled === "true") {
  body.classList.add("dark");
  modeText.innerText = "Light mode";
}

toggle.addEventListener("click", () => {
  sidebar.classList.toggle("close");
});

modeSwitch.addEventListener("click", () => {
  body.classList.toggle("dark");
  if (body.classList.contains("dark")) {
    modeText.innerText = "Light mode";
    // Store dark mode preference in cookie
    setCookie("darkModeEnabled", "true", 365);
  } else {
    modeText.innerText = "Dark mode";
    // Remove dark mode preference from cookie
    setCookie("darkModeEnabled", "false", -1);
  }
});

function setCookie(name, value, days) {
  const expires = new Date();
  expires.setTime(expires.getTime() + days * 24 * 60 * 60 * 1000);
  document.cookie = `${name}=${value};expires=${expires.toUTCString()};path=/`;
}

function getCookie(name) {
  const cookies = document.cookie.split("; ");
  for (let i = 0; i < cookies.length; i++) {
    const cookie = cookies[i].split("=");
    if (cookie[0] === name) {
      return cookie[1];
    }
  }
  return "";
}
