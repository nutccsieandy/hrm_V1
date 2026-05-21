document.addEventListener("DOMContentLoaded", function () {
  const nowEl = document.getElementById("nowTime");
  function updateClock() {
    if (!nowEl) return;
    const now = new Date();
    nowEl.textContent = now.toLocaleTimeString("zh-TW", { hour12: false });
  }
  updateClock();
  setInterval(updateClock, 1000);

  const start = document.querySelector("input[name='start_date']");
  const end = document.querySelector("input[name='end_date']");
  const days = document.querySelector("#leaveDays");
  function calcDays() {
    if (!start || !end || !days || !start.value || !end.value) return;
    const s = new Date(start.value);
    const e = new Date(end.value);
    const diff = Math.floor((e - s) / (1000 * 60 * 60 * 24)) + 1;
    days.value = diff > 0 ? diff : 0;
  }
  if (start && end) {
    start.addEventListener("change", calcDays);
    end.addEventListener("change", calcDays);
  }
});
