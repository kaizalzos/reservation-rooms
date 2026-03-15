document.addEventListener("DOMContentLoaded", function() {

  // ---------- Elements ----------
  const nameInput = document.getElementById("studentName");
  const dateInput = document.getElementById("dateInput");
  const timeInput = document.getElementById("timeInput");

  const summaryName = document.getElementById("summaryName");
  const summaryDate = document.getElementById("summaryDate");
  const summaryTime = document.getElementById("summaryTime");

  const form = document.getElementById("reservationForm");
  const modal = document.getElementById("confirmModal");
  const confirmYes = document.getElementById("confirmYes");
  const confirmNo = document.getElementById("confirmNo");
  const errorMsg = document.getElementById("errorMsg");

  // ---------- Live Summary ----------
  nameInput.addEventListener("input", () => {
    summaryName.textContent = nameInput.value || "—";
  });

  dateInput.addEventListener("change", () => {
    summaryDate.textContent = dateInput.value || "—";
  });

  timeInput.addEventListener("change", () => {
    summaryTime.textContent = timeInput.value || "—";
  });

  // ---------- Minimum Date = Tomorrow, Max Date = Next 7 Days ----------
  const today = new Date();
  const tomorrow = new Date(today);
  tomorrow.setDate(today.getDate() + 1);

  const yyyy = tomorrow.getFullYear();
  const mm = String(tomorrow.getMonth() + 1).padStart(2, '0');
  const dd = String(tomorrow.getDate()).padStart(2, '0');
  const minDate = `${yyyy}-${mm}-${dd}`;
  dateInput.min = minDate;
  dateInput.value = minDate;

  // Max date = 7 days from today
  const maxDay = new Date(today);
  maxDay.setDate(today.getDate() + 7);
  const yyyyMax = maxDay.getFullYear();
  const mmMax = String(maxDay.getMonth() + 1).padStart(2, '0');
  const ddMax = String(maxDay.getDate()).padStart(2, '0');
  const maxDate = `${yyyyMax}-${mmMax}-${ddMax}`;
  dateInput.max = maxDate;

  summaryDate.textContent = minDate;

  // ---------- Form Submission ----------
  form.addEventListener("submit", function(e) {
    e.preventDefault();

    if (nameInput.value.trim() === "" || dateInput.value === "" || timeInput.value === "") {
      errorMsg.textContent = "Please fill in all fields.";
      errorMsg.style.color = "red";
      return;
    }

    // Clear error
    errorMsg.textContent = "";

    // Show confirmation modal
    modal.style.display = "flex";
  });

  // ---------- Modal Buttons ----------
  confirmNo.addEventListener("click", () => {
    modal.style.display = "none";
  });

  confirmYes.addEventListener("click", function(){
    // Submit the form normally to submit_reservation.php
    form.submit();
});

  // ---------- Close modal on outside click ----------
  window.addEventListener("click", (e) => {
    if (e.target === modal) modal.style.display = "none";
  });

});