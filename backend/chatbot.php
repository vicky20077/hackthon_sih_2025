<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Scholarship Help Assistant</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<style>
body {margin:0;padding:0;font-family: 'Segoe UI', sans-serif;background:#f0f2f5;}
.chat-container {max-width:600px;margin:40px auto;background:#fff;border-radius:10px;box-shadow:0 0 10px rgba(0,0,0,0.1);display:flex;flex-direction:column;height:80vh;}
.chat-header {background:#00416A;color:white;padding:20px;border-top-left-radius:10px;border-top-right-radius:10px;font-size:20px;text-align:center;}
.chat-box {flex:1;overflow-y:auto;padding:20px;}
.message {max-width:80%;padding:10px 15px;margin:10px 0;border-radius:20px;line-height:1.4;display:inline-block;clear:both;}
.user-message {background-color:#dcf8c6;float:right;text-align:right;}
.bot-message {background-color:#e3e3ff;float:left;text-align:left;}
.input-container {display:flex;border-top:1px solid #ddd;}
#userInput {flex:1;padding:15px;font-size:16px;border:none;border-bottom-left-radius:10px;}
#sendBtn {background:#00416A;color:white;border:none;padding:0 20px;cursor:pointer;font-size:16px;border-bottom-right-radius:10px;}
.loading {font-style:italic;opacity:0.7;}
@media (max-width:600px){.chat-container{height:100vh;border-radius:0;margin:0;}}
</style>
</head>
<body>

<div class="chat-container">
    <div class="chat-header">🎓 Scholarship Assistant Bot</div>
    <div class="chat-box" id="chatbox">
        <div class="message bot-message">👋 Hello! Ask me how to fill any field in your scholarship form.</div>
    </div>
    <div class="input-container">
        <input type="text" id="userInput" placeholder="Type your question..." autocomplete="off">
        <button id="sendBtn">Send</button>
    </div>
</div>

<script>
const input = document.getElementById('userInput');
const sendBtn = document.getElementById('sendBtn');
const chatbox = document.getElementById('chatbox');

function addMessage(text,className){const msg=document.createElement('div');msg.className=`message ${className}`;msg.textContent=text;chatbox.appendChild(msg);chatbox.scrollTop=chatbox.scrollHeight;}
function botTyping(){const typing=document.createElement('div');typing.className='message bot-message loading';typing.id='loading';typing.textContent="Typing...";chatbox.appendChild(typing);chatbox.scrollTop=chatbox.scrollHeight;}
function removeBotTyping(){const loading=document.getElementById('loading');if(loading)loading.remove();}
function sendMessage(){
    const message=input.value.trim();
    if(!message)return;
    addMessage(message,'user-message');
    input.value='';
    botTyping();

    fetch('chatbot_bridge.php',{
        method:'POST',
        headers:{'Content-Type':'application/x-www-form-urlencoded'},
        body:new URLSearchParams({message})
    })
    .then(res=>res.json())
    .then(data=>{removeBotTyping();addMessage(data.reply,'bot-message');})
    .catch(()=>{removeBotTyping();addMessage("⚠️ Something went wrong connecting to server.","bot-message");});
}

sendBtn.addEventListener('click',sendMessage);
input.addEventListener('keypress',function(e){if(e.key==='Enter')sendMessage();});
</script>

</body>
</html>
