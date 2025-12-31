let lastNotes = "";

function generateNotes() {
  let topic = document.getElementById("topic").value.trim();
  if (!topic) return;

  document.getElementById("result").innerText = "Generating notes...";
  document.getElementById("pdfBtn").style.display = "none";

  fetch("ai-notes-handler.php", {
    method: "POST",
    headers: { "Content-Type": "application/json" },
    body: JSON.stringify({ topic: topic })
  })
  .then(res => res.json())
  .then(data => {
    lastNotes = data.notes;
document.getElementById("result").innerHTML =
  data.notes.replace(/\n/g, "<br>");

    document.getElementById("pdfBtn").style.display = "inline-block";
  })
  .catch(() => {
    document.getElementById("result").innerText = "Error generating notes.";
  });
}

function downloadPDF() {
  fetch("notes-pdf.php", {
    method: "POST",
    headers: { "Content-Type": "application/json" },
    body: JSON.stringify({ notes: lastNotes })
  })
  .then(res => res.blob())
  .then(blob => {
    let url = window.URL.createObjectURL(blob);
    let a = document.createElement("a");
    a.href = url;
    a.download = "Aayug_AI_Notes.pdf";
    a.click();
  });
}
