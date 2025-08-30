// Footer year
document.addEventListener("DOMContentLoaded", () => {
  const y = document.getElementById("year");
  if (y) y.textContent = new Date().getFullYear();
});

// Simple client-side validation with inline messages
document.getElementById("clubForm")?.addEventListener("submit", function (e) {
  let ok = true;

  const name = document.getElementById("name");
  const id = document.getElementById("student_id");
  const club = document.getElementById("club");

  const errName = document.getElementById("err-name");
  const errId   = document.getElementById("err-id");
  const errClub = document.getElementById("err-club");

  // Reset errors
  [errName, errId, errClub].forEach(el => { el.style.display = "none"; el.textContent = ""; });

  if (!name.value.trim()) {
    errName.textContent = "Please enter your full name.";
    errName.style.display = "block";
    ok = false;
  }

  // Basic Student ID check (adjust pattern if your IDs follow a stricter format)
  const idVal = id.value.trim();
  if (!idVal) {
    errId.textContent = "Student ID is required.";
    errId.style.display = "block";
    ok = false;
  } else if (!/^[0-9]{6,12}$/.test(idVal)) {
    errId.textContent = "Enter a valid Student ID (6–12 digits).";
    errId.style.display = "block";
    ok = false;
  }

  if (!club.value) {
    errClub.textContent = "Please select a club.";
    errClub.style.display = "block";
    ok = false;
  }

  if (!ok) e.preventDefault();
});
