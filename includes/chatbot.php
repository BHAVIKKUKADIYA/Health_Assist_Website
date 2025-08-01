<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Health Assist Bot</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <!-- Bootstrap 5 CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Inter&display=swap" rel="stylesheet">
  <style>
    body {
      font-family: 'Inter', sans-serif;
      background: #fef3f7;
       background-color: var(--pink-light);
       background-color: #ffe9f0;
      margin: 0;
      padding: 0;
      height: 100vh;
    }

    .chatbot-container {
      max-width: 800px;
      margin: 2rem auto;
      background: #fff;
      box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
      display: flex;
      flex-direction: column;
      border-radius: 8px;
      overflow: hidden;
      height: 74vh;
    }

    .chatbot-header {
      background-color: #f691b6ff;
      color: white;
      padding: 1rem;
      font-weight: bold;
      font-size: 1.2rem;
      display: flex;
      justify-content: space-between;
      align-items: center;
    }

    .chatbot-header .status {
      font-size: 0.75rem;
      font-weight: normal;
      color: #02ff5bff;
    }

    .chat-window {
      padding: 1rem;
      overflow-y: auto;
      flex: 1;
      background-color: #f9f9f9;
      display: flex;
      flex-direction: column;
      gap: 12px;
    }

    .message {
      padding: 0.75rem;
      border: 1px solid #ccc;
      border-radius: 6px;
      max-width: 70%;
      white-space: pre-line;
    }

    .message.bot {
      background: #ffffff;
      align-self: flex-start;
    }

    .message.user {
      background: #ffe6ec;
      border-color: #ffb6c1;
      align-self: flex-end;
    }

    .references {
      font-size: 0.8rem;
      color: #444;
      margin-top: 4px;
    }

    .quick-replies {
      padding: 0.5rem 1rem;
      background-color: #f0f0f0;
    }

    .quick-replies button {
      margin: 0.25rem;
    }

    .chat-input-area {
      display: flex;
      align-items: center;
      padding: 0.75rem;
      border-top: 1px solid #eee;
      background: #fff;
    }

    .chat-input-area input {
      flex: 1;
    }

    @media (max-width: 768px) {
      .chatbot-container {
        height: 95vh;
        width: 95%;
      }
    }
  </style>
</head>
<body>

<div class="chatbot-container d-flex flex-column">
  <div class="chatbot-header">
    Health Assist Bot
    <span class="status">● Online</span>
  </div>

  <div class="chat-window" id="chatWindow">
    <div class="message bot">
      Hi there! How can I assist you with your health today?
      <div class="references">
        <strong>2 references</strong><br>
        1️⃣ How to use our service<br>
        2️⃣ Contact support
      </div>
    </div>
  </div>

  <div class="quick-replies d-flex flex-wrap">
    <button class="btn btn-outline-secondary btn-sm" onclick="sendQuickReply('What are your services?')">What are your services?</button>
    <button class="btn btn-outline-secondary btn-sm" onclick="sendQuickReply('Book appointment')">Book appointment</button>
    <button class="btn btn-outline-secondary btn-sm" onclick="sendQuickReply('Show lab tests')">Show lab tests</button>
  </div>

  <div class="chat-input-area">
    <input type="text" class="form-control" id="userInput" placeholder="Type your message..." onkeydown="handleKey(event)">
    <button class="btn btn-link fs-4 text-primary" onclick="sendMessage()">➤</button>
  </div>
</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

<script>
  function sendMessage() {
    const input = document.getElementById('userInput');
    const msg = input.value.trim();
    if (msg === "") return;

    appendMessage(msg, 'user');
    input.value = "";

    setTimeout(() => {
      const reply = generateBotReply(msg);
      appendMessage(reply.text, 'bot', reply.references);
    }, 600);
  }

  function sendQuickReply(text) {
    appendMessage(text, 'user');
    setTimeout(() => {
      const reply = generateBotReply(text);
      appendMessage(reply.text, 'bot', reply.references);
    }, 600);
  }

  function appendMessage(text, sender, references = null) {
    const msgDiv = document.createElement('div');
    msgDiv.className = `message ${sender}`;
    msgDiv.textContent = text;

    if (sender === 'bot' && references) {
      const refDiv = document.createElement('div');
      refDiv.className = 'references';
      refDiv.innerHTML = `<strong>${references.title}</strong><br>${references.items.map((item, i) => `${i + 1}️⃣ ${item}`).join('<br>')}`;
      msgDiv.appendChild(refDiv);
    }

    const chatWindow = document.getElementById('chatWindow');
    chatWindow.appendChild(msgDiv);
    msgDiv.scrollIntoView({ behavior: "smooth" });
  }

  function handleKey(e) {
    if (e.key === 'Enter') {
      sendMessage();
    }
  }

  function generateBotReply(input) {
    input = input.toLowerCase();
    if (input.includes('service')) {
      return {
        text: "We offer online doctor consultations, medicine delivery, and lab testing services.",
        references: {
          title: "2 references",
          items: ["Doctor services info", "Online consultations help"]
        }
      };
    }
    if (input.includes('appointment')) {
      return {
        text: "Sure! Please go to the appointment section to book a slot.",
        references: {
          title: "2 references",
          items: ["Booking guide", "Appointment policy"]
        }
      };
    }
    if (input.includes('lab')) {
      return {
        text: "You can view all available lab tests under the Lab Testing section.",
        references: {
          title: "2 references",
          items: ["Lab test list", "Test instructions"]
        }
      };
    }
    return {
      text: "I'm here to assist you with your health. Please tell me how I can help!",
      references: {
        title: "2 references",
        items: ["General help", "Contact support"]
      }
    };
  }
</script>

</body>
</html>
