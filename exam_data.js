document.getElementById("exam-form").addEventListener("submit", handleSubmit);

function handleSubmit(e) {
  e.preventDefault();
  const formData = new FormData(e.target);
  fetch("submit_answer.php", {
    method: "POST",
    body: formData,
  })
    .then((res) => res.json())
    .then((data) => {
      if (data.status === "ok") {
        loadQuestion();
      } else {
        cancelExam(data.message);
      }
    });
}

count = 1;
let timerInterval;
function loadQuestion() {
  clearInterval(timerInterval);
  fetch("get_question.php")
    .then((res) => res.json())
    .then((data) => {
      if (data.done) {
        document.getElementById("question").innerHTML = 
      `<div class="flex items-center justify-center gap-4 mt-6">
      <img src="./assests/check-mark.png" alt="Check mark" class="w-10 h-10" />
      <div class="text-xl font-semibold text-gray-700">
        Exam Completed!
      </div>
    </div>
    <div class="mt-6">
       <a href="home.php"
          class="w-auto bg-white text-[rgb(36,29,69)] font-bold py-3 px-6 rounded-full border hover:bg-[rgb(36,29,69)] hover:text-white hover:-translate-y-1 transition duration-300">
          Return Home
        </a>
        </div>`;
        document.getElementById("ques").style.display = "none";
        document.getElementById("exam-form").style.display = "none";
        return;
      }
      if (!data || !data.question) {
        document.getElementById("question").textContent = "No question found.";
        return;
      }
      document.getElementById("q_number").textContent = `Question ` + count;
      document.getElementById("question").textContent = data.question;
      count++;
      const options = [data.op1, data.op2, data.op3, data.op4];
      const formContent = document.getElementById("form-content");
      formContent.innerHTML =
        options
          .map(
            (opt, i) => `
        <label class="flex items-center gap-4 bg-white border border-gray-300 rounded-lg px-4 py-3 hover:bg-blue-50 transition cursor-pointer">
          <input type="radio" name="answer" value="${opt}" class="accent-blue-600 w-5 h-5" />
          <span class="text-gray-800 font-medium">${opt}</span>
        </label>
      `
          )
          .join("") +
        `<div class="flex justify-center">
          <button type="submit"
            class="mt-6 w-1/3 bg-white text-[rgb(36,29,69)] font-bold py-3 px-6 rounded-full border hover:bg-[rgb(36,29,69)] hover:text-white hover:-translate-y-1 transition duration-300">
            Submit Answer
          </button>
        </div>`;
      startTimer(45);
    });
}
function startTimer(seconds) {
  let timeLeft = seconds;
  document.getElementById("timer").innerHTML = timeLeft + "s";

  timerInterval = setInterval(() => {
    timeLeft--;
    document.getElementById("timer").innerHTML = timeLeft + "s";

    if (timeLeft <= 0) {
      clearInterval(timerInterval);
      loadQuestion();
    }
  }, 1000);
}
