<!DOCTYPE html>
<html>
<head>
  <title>Aayug AI Tutor</title>
  <link rel="stylesheet" href="ai-style.css">
</head>
<body>

<div class="ai-container">

  <!-- Header -->
  <div class="ai-header">
    <span>🤖 Aayug AI</span>
  </div>

  <!-- Tabs -->
 <div class="tabs">
  <button class="tab active" data-tab="tutor">💬 Tutor</button>
  <button class="tab" data-tab="notes">📝 Notes</button>
  <button class="tab" data-tab="mcq">🧪 MCQ</button>
  <button class="tab" data-tab="history">📚 History</button>
</div>


  <!-- Tutor Tab -->
  <div class="tab-content active" id="tutor">
    <div id="chat-box"></div>
    <div class="ai-input">
      <input type="text" id="userInput" placeholder="Ask anything to learn..." />
      <button type="button" onclick="sendMessage()">Send</button>
    </div>
  </div>

  <!-- Notes Tab -->
  <div class="tab-content" id="notes">
  <textarea id="noteTopic" placeholder="Enter any topic for notes..."></textarea>

  <button onclick="generateNotes()">Generate Notes</button>
  <button id="downloadPdfBtn" style="display:block; background:green; color:white;" onclick="downloadNotesPDF()">
  ⬇️ Download PDF
</button>


  <div id="notesResult"></div>
</div>


  <!-- MCQ Tab -->
  <div class="tab-content" id="mcq">
    <textarea id="mcqTopic" placeholder="Enter topic for MCQs..."></textarea>
    <button onclick="generateMCQ()">Generate MCQs</button>
    <div id="mcqResult"></div>
  </div>
  <div class="tab-content" id="history">
  <h3>Your Learning History</h3>
  <div id="historyContent">Loading history...</div>
</div>


</div>

<script src="ai.js"></script>
</body>
</html>
