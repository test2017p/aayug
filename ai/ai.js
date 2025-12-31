document.addEventListener("DOMContentLoaded", function () {

  /* =======================
     TAB SYSTEM (FIXED)
  ======================= */
  document.querySelectorAll(".tab").forEach(btn => {
    btn.addEventListener("click", function () {
      let tab = this.dataset.tab;

      document.querySelectorAll(".tab").forEach(t => t.classList.remove("active"));
      document.querySelectorAll(".tab-content").forEach(c => c.classList.remove("active"));

      this.classList.add("active");
      document.getElementById(tab).classList.add("active");

      if (tab === "history") {
        loadHistory();
      }
    });
  });

  /* =======================
     CHAT
  ======================= */
  window.sendMessage = function () {
    let input = document.getElementById("userInput");
    let msg = input.value.trim();
    if (!msg) return;

    appendMessage(msg, "user");
    input.value = "";

    fetch("ai-handler.php", {
      method: "POST",
      headers: { "Content-Type": "application/json" },
      body: JSON.stringify({ question: msg })
    })
    .then(res => res.json())
    .then(data => appendMessage(data.answer, "ai"));
  };

  function appendMessage(text, type) {
    let box = document.getElementById("chat-box");
    let div = document.createElement("div");
    div.className = "msg " + type;
    div.innerText = text;
    box.appendChild(div);
    box.scrollTop = box.scrollHeight;
  }

  /* =======================
     NOTES
  ======================= */
  window.generateNotes = function () {
    let topic = document.getElementById("noteTopic").value.trim();
    if (!topic) return;

    document.getElementById("notesResult").innerText = "Generating notes...";
    document.getElementById("downloadPdfBtn").style.display = "none";

    fetch("ai-notes-handler.php", {
      method: "POST",
      headers: { "Content-Type": "application/json" },
      body: JSON.stringify({ topic })
    })
    .then(res => res.json())
    .then(data => {
      window.lastGeneratedNotes = data.notes;
      document.getElementById("notesResult").innerHTML =
        data.notes.replace(/\n/g, "<br>");
      document.getElementById("downloadPdfBtn").style.display = "inline-block";
    });
  };

  /* =======================
     MCQ
  ======================= */
  window.generateMCQ = function () {
    let topic = document.getElementById("mcqTopic").value.trim();
    if (!topic) return;

    document.getElementById("mcqResult").innerHTML = "Generating MCQs...";

    fetch("ai-mcq-handler.php", {
      method: "POST",
      headers: { "Content-Type": "application/json" },
      body: JSON.stringify({ topic })
    })
    .then(res => res.json())
    .then(data => renderMCQs(data.mcq));
  };

});

/* =======================
   NOTES PDF
======================= */
window.downloadNotesPDF = function () {
  fetch("notes-pdf.php", {
    method: "POST",
    headers: { "Content-Type": "application/json" },
    body: JSON.stringify({ notes: window.lastGeneratedNotes })
  })
  .then(res => res.blob())
  .then(blob => {
    let url = URL.createObjectURL(blob);
    let a = document.createElement("a");
    a.href = url;
    a.download = "Aayug_AI_Notes.pdf";
    a.click();
  });
};

/* =======================
   MCQ LOGIC
======================= */
let score = 0;

function renderMCQs(text) {
  score = 0;
  let blocks = text.split(/\n(?=\d+\.)/);
  let html = "";

  blocks.forEach(block => {
    let lines = block.trim().split("\n");
    if (lines.length < 6) return;

    let question = lines[0];
    let options = lines.slice(1, 5);
    let correctLine = lines.find(l => l.startsWith("Correct Answer"));
    if (!correctLine) return;

    let correct = correctLine.split(":")[1].trim();

    html += `<div class="mcq-box"><b>${question}</b><br>`;

    options.forEach(opt => {
      let key = opt.charAt(0);
      html += `
        <div class="option" onclick="checkAnswer(this, '${key}')">
          ${opt}
        </div>`;
    });

    html += `<input type="hidden" class="correct" value="${correct}"></div>`;
  });

  html += `<button onclick="showScore()">Show Score</button>
           <div id="score"></div>`;

  document.getElementById("mcqResult").innerHTML = html;
}

function checkAnswer(el, selected) {
  let box = el.closest(".mcq-box");
  if (box.classList.contains("answered")) return;
  box.classList.add("answered");

  let correct = box.querySelector(".correct").value;

  if (selected === correct) {
    el.style.background = "#bbf7d0";
    score++;
  } else {
    el.style.background = "#fecaca";
  }

  box.querySelectorAll(".option").forEach(o => o.style.pointerEvents = "none");
}

function showScore() {
  document.getElementById("score").innerHTML =
    `<h3>✅ Your Score: ${score}</h3>`;
}

/* =======================
   HISTORY (FIXED)
======================= */
function loadHistory() {
  fetch("ai-history.php")
    .then(res => res.json())
    .then(data => {
      let html = "";

      if (data.chats.length > 0) {
        html += "<h4>💬 Tutor History</h4>";
        data.chats.forEach(c => {
          html += `
            <div class="history-box">
              <b>You:</b> ${c.user_message}<br>
              <b>AI:</b> ${c.ai_reply}
            </div>`;
        });
      }

      if (data.notes.length > 0) {
        html += "<h4>📝 Notes History</h4>";
        data.notes.forEach(n => {
          html += `
            <div class="history-box">
              <b>Topic:</b> ${n.topic}<br>
              ${n.notes.substring(0, 250)}...
            </div>`;
        });
      }

      document.getElementById("historyContent").innerHTML =
        html || "No history available yet.";
    });
}
