<!DOCTYPE html>
<html>
<head>
  <title>Aayug AI Notes</title>
  <link rel="stylesheet" href="notes-style.css">
</head>
<body>

<div class="notes-container">
  <h2>📝 AI Notes Generator</h2>
  <p>Enter any topic or question. AI will generate clean notes.</p>

  <textarea id="topic" placeholder="Enter any topic (any class, any subject)..."></textarea>

  <button onclick="generateNotes()">Generate Notes</button>

 <div id="result"></div>

<button id="pdfBtn" style="display:none;" onclick="downloadPDF()">
  ⬇️ Download PDF
</button>


<script src="notes.js"></script>
</body>
</html>
