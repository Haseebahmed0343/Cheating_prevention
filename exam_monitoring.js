function enterFullscreen() {
  const element = document.documentElement;
  if (element.requestFullscreen) {
    element.requestFullscreen().then(() => {
      loadQuestion();
      monitorFullscreen();
      monitorTabSwitch();
      monitorFocusLoss();
    });
    document.getElementById("fullscreen_button").style.display = "none";
  }
}

function monitorFullscreen() {
  document.addEventListener("fullscreenchange", () => {
    if (!document.fullscreenElement) {
      cancelExam("You exited fullscreen mode.");
    }
  });
}
function monitorTabSwitch() {
  document.addEventListener("visibilitychange", () => {
    if (document.visibilityState === "hidden") {
      cancelExam("You switched tabs or minimized the window.");
    }
  });
}
function monitorFocusLoss() {
  window.addEventListener("blur", () => {
    cancelExam("You switched windows");
  });
}
function cancelExam(reason) {
  document.body.innerHTML = `
    <div
        class="min-h-screen flex items-center justify-center bg-linear-to-br from-blue-100 via-purple-100 to-pink-100 text-center">
        <div class="bg-white p-8 rounded-xl shadow-xl w-1/2">
            <div class="flex justify-center gap-3">
                <img src="./assests/cancelled.png" alt="cancel" class="w-10 h-10 mb-4" />
                <h1 class="text-2xl font-bold text-red-600 mb-4">Exam Cancelled</h1>
            </div>
            <p class="text-gray-700 font-bold text-lg">${reason}</p>
            <div class="mt-6">
                <a href="home.php"
                    class="w-auto bg-white text-[rgb(36,29,69)] font-bold py-3 px-6 rounded-full border hover:bg-[rgb(36,29,69)] hover:text-white hover:-translate-y-1 transition duration-300">
                    Return Home
                </a>
            </div>
        </div>
    </div>
  `;
}