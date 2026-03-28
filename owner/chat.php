<?php
include '../config.php';

// Owner logged in
$owner_id = $_SESSION['user_id'];

// Student ID from URL
$student_id = $_GET['student_id'];
?>

<!DOCTYPE html>
<html>
<head>
<title>Owner Chat</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
.chat-box{
height:400px;
overflow-y:auto;
background:#f5f5f5;
padding:10px;
border-radius:10px;
}

.msg{
padding:8px 12px;
border-radius:15px;
margin:5px 0;
display:inline-block;
max-width:70%;
}

.me{
background:#28a745;
color:#fff;
float:right;
}

.other{
background:#ddd;
float:left;
}

.clear{
clear:both;
}
</style>
</head>

<body>

<div class="container mt-4">

<h4>Chat with Student</h4>

<div id="chat-box" class="chat-box"></div>

<form id="chat-form">
<input type="text" id="msg" class="form-control mt-2" placeholder="Type message..." required>
<button class="btn btn-success mt-2">Send</button>
</form>

</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<script>

// LOAD CHAT
function loadChat(){
    $.get("fetch_chat.php?student_id=<?php echo $student_id; ?>", function(data){
        $("#chat-box").html(data);
        $("#chat-box").scrollTop($("#chat-box")[0].scrollHeight);
    });
}

// SEND MESSAGE
$("#chat-form").submit(function(e){
    e.preventDefault();

    $.post("send_chat.php", {
        msg: $("#msg").val(),
        student_id: <?php echo $student_id; ?>
    }, function(){
        $("#msg").val('');
        loadChat();
    });
});

// AUTO REFRESH
setInterval(loadChat, 2000);
loadChat();

</script>

</body>
</html>