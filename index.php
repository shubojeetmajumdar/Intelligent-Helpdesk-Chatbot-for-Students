<!DOCTYPE html>
<html>
<head>
    <title>College AI Chatbot</title>

    <style>
        body {
            font-family: Arial;
            background: linear-gradient(135deg, #4facfe, #00f2fe);
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }

        .chat-container {
            width: 400px;
            height: 600px;
            background: #fff;
            border-radius: 15px;
            display: flex;
            flex-direction: column;
            box-shadow: 0 10px 25px rgba(0,0,0,0.2);
            overflow: hidden;
        }

        .header {
            background: #007bff;
            color: white;
            padding: 15px;
            text-align: center;
            font-size: 18px;
        }

        .chatbox {
            flex: 1;
            padding: 10px;
            overflow-y: auto;
        }

        .message {
            margin: 10px 0;
            max-width: 75%;
            padding: 10px;
            border-radius: 10px;
        }

        .user {
            background: #007bff;
            color: white;
            margin-left: auto;
            text-align: right;
        }

        .bot {
            background: #eaeaea;
        }

        .input-area {
            display: flex;
            border-top: 1px solid #ccc;
        }

        .input-area input {
            flex: 1;
            padding: 10px;
            border: none;
            outline: none;
        }

        .input-area button {
            padding: 10px 15px;
            border: none;
            background: #007bff;
            color: white;
            cursor: pointer;
        }

        .input-area button:hover {
            background: #0056b3;
        }
    </style>
</head>

<body>

<div class="chat-container">

    <div class="header">
        🎓 College Helpdesk AI
    </div>

    <div id="chatbox" class="chatbox"></div>

    <div class="input-area">
        <input type="text" id="msg" placeholder="Ask about fees, exams, admission...">
        <button onclick="sendMessage()">Send</button>
    </div>

</div>

<script>
function sendMessage() {
    let msg = document.getElementById("msg").value;
    if(msg.trim() === "") return;

    let chatbox = document.getElementById("chatbox");

    chatbox.innerHTML += `<div class="message user">${msg}</div>`;

    fetch("chat.php", {
        method: "POST",
        headers: {
            "Content-Type": "application/x-www-form-urlencoded"
        },
        body: "message=" + encodeURIComponent(msg)
    })
    .then(res => res.text())
    .then(data => {
        chatbox.innerHTML += `<div class="message bot">${data}</div>`;
        chatbox.scrollTop = chatbox.scrollHeight;
    });

    document.getElementById("msg").value = "";
}
</script>

</body>
</html>