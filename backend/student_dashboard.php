<?php
session_start();

// SESSION CHECK - redirect if not logged in
if (!isset($_SESSION['student_user'])) {
    header("Location: ../frontend/student_login.html");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Student Corner</title>
<style>
body { font-family: Arial; background:#f0f0f0; }
.container { max-width:600px; margin:40px auto; background:white; padding:30px; border-radius:10px; box-shadow:0 4px 12px rgba(0,0,0,0.2);}
h1{text-align:center;}
.chat-box{border:1px solid #ccc; padding:10px; height:250px; overflow-y:auto; border-radius:8px; background:#fafafa;}
.user-msg{color:#007BFF; margin:5px 0;}
.bot-msg{color:#28a745; margin:5px 0;}
input, select{width:48%; padding:10px; margin:5px 1%; border-radius:5px; border:1px solid #ccc;}
button.main-btn{width:98%; padding:12px; margin:10px 1%; border-radius:5px; border:none; background:#007BFF; color:white; font-size:16px; cursor:pointer;}
button.main-btn:hover{background:#0056b3;}
#noticeBoard { margin-top: 20px; background-color: #f9f9f9; border: 2px solid #007BFF; border-radius: 8px; padding: 15px; min-height: 80px; font-size: 14px; color: #333; overflow-y: auto;}
#noticeBoard h3 { margin-top: 0; color: #007BFF; font-size: 16px;}
#aiBtn { position: fixed; bottom: 20px; right: 20px; width: 60px; height: 60px; border-radius: 50%; border: none; background: #007BFF; color: white; font-size: 24px; cursor: pointer; box-shadow: 0 4px 8px rgba(0,0,0,0.3); transition: 0.3s; display: flex; align-items: center; justify-content: center;}
#aiBtn:hover { background: #0056b3; }
.logout { text-align:right; margin-bottom:10px; }
</style>
</head>
<body>

<div class="container">
<div class="logout"><a href="student_logout.php">Logout</a></div>
<h1>CARE College - Welcome <?php echo htmlspecialchars($_SESSION['student_user']); ?></h1>

<div class="chat-box" id="chatBox"></div>

<select id="info_type">
<option value="Fee">Fee</option>
<option value="Scholarship">Scholarship</option>
<option value="Attendance">Attendance</option>
<option value="All">All</option>
</select>
<input type="text" id="reg_no" placeholder="Enter Register Number">
<button class="main-btn" onclick="fetchDetails()">Fetch Details</button>

<div id="noticeBoard">
<h3>Notice Board</h3>
<p>1. Scholarship applications must be submitted by 30th September.</p>
<p>2. Fee payment deadline is 15th October.</p>
<p>3. College will remain closed on 2nd October for Gandhi Jayanti.</p>
<p>4. Attendance report will be updated every Friday.</p>
</div>
</div>

<button id="aiBtn">Ask</button>

<script>
function addMessage(sender,msg){
    const chat=document.getElementById("chatBox");
    const div=document.createElement("div");
    div.className = sender==="user" ? "user-msg" : "bot-msg";
    div.innerText = msg;
    chat.appendChild(div);
    chat.scrollTop = chat.scrollHeight;
}

function fetchDetails(){
    const info_type=document.getElementById("info_type").value;
    const reg_no=document.getElementById("reg_no").value;

    if(!reg_no){ addMessage("bot","Please enter register number"); return; }

    addMessage("user",`Request: ${info_type}, RegNo: ${reg_no}`);

    fetch("/fetch", {
        method:"POST",
        headers: {"Content-Type":"application/x-www-form-urlencoded"},
        body: `info_type=${encodeURIComponent(info_type)}&reg_no=${encodeURIComponent(reg_no)}`
    })
    .then(res => res.json())
    .then(data => { addMessage("bot", data.result); })
    .catch(err => { addMessage("bot", "Error connecting to server."); });
}

// Optional AI button action
document.getElementById('aiBtn').addEventListener('click', function() {
    alert("AI Chat is not yet implemented"); // Can link to actual AI page later
});
</script>

</body>
</html>
