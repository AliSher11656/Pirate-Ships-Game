<?php
session_start();
//if (isset($_SESSION["username"])){
//    $loginuser = $_SESSION["username"];
//}

if (isset($_GET['username'])){
    $user = $_GET['username'];
}
//if (isset($_SESSION['color'])){
//    $color = $_SESSION['color'];`
//}
if (isset($_GET['color'])){
    $color = $_GET['color'];
}

?>
<html>

<head>
    <script src="https://code.jquery.com/jquery-3.6.3.min.js" integrity="sha256-pvPw+upLPUjgMXY0G+8O0xUf+/Im1MZjXxxgOcBQBXU=" crossorigin="anonymous"></script>

    <style>

        #layout{
            margin:  10px;
            width: 50%;
            height: 60vh;
            float: left;
            display: grid;
            grid-template-columns: 1fr 1fr 1fr 1fr 1fr 1fr 1fr 1fr 1fr 1fr;
            grid-template-rows: 1fr 1fr 1fr 1fr 1fr 1fr 1fr 1fr 1fr 1fr;
            gap: 0px 0px;
            color: #00fafa;
        }

        .cell{background-color: skyblue;
            border: 1px solid black;
        }

        #info{
            padding: 1%;
            margin:  5px;
            width: 20%;
            height: 60vh;
            float: left;
            border: 1px solid black;
        }
        #chatbox{width: 20%;
            margin: 5px;
            position: relative;
            padding: 1%;
            height: 60vh;
            float: left;
            border: 1px solid black;
        }

        #logeduser{
            position:relative;
            left:95%; top:2px;
            color: <?php echo $color?>;
        }
        #logouttag{
            position:relative;
            left:95%;
        }
        .visited {
            background-color: <?php echo $color?>;
        }
        .box {
            width: 30%;
            height: 30%;
            background-color: purple;
            border: 1px solid black;
            margin: 2px;
        }


    </style>
</head>
<body>
<?php  echo "<p id='logeduser'>$user</p>"?>
<p id="logouttag"><a href="logout.php">Logout</a></p>

<div id="layout">
    <?php
    if (!isset($_SESSION['x']) || !isset($_SESSION['y'])) {
        $_SESSION['x'] = -1;
        $_SESSION['y'] = -1;
    }
    ?>
    <?php for ($y = 0; $y < 10; $y++){ ?>
        <?php for ($x = 0; $x < 10; $x++){ ?>
            <div id="cell-<?php echo $x; ?>-<?php echo $y; ?>" class="cell" onclick="move(<?php echo $x; ?>, <?php echo $y; ?>)">
                <div id="box-<?php echo $x; ?>-<?php echo $y; ?>" class="box" style="display: none;"></div>
            </div>
        <?php } ?>
    <?php } ?>
</div>

<div id=info >
    Your location is<span id="loc"></span><br>
    <h3>Territory Leaderboard</h3>
    <div id="territory"></div>
</div>

<div id="chatbox">
    <div id="messages"></div>
    <input type="text" id="message" onkeydown="sendMessage(this)">
</div>

<script>

    function move(x, y) {
        var request = new XMLHttpRequest();
        request.onreadystatechange = function() {
            if (request.readyState === 4 && request.status === 200) {
                updateGrid(request.responseText);
            }
        };
        request.open("POST", "move.php", true);
        request.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");
        request.send("x=" + x + "&y=" + y);
    }


    function updateGrid(response) {
        var data = JSON.parse(response);
        for (var y = 0; y < 10; y++) {
            for (var x = 0; x < 10; x++) {
                var cell = document.getElementById("cell-" + x + "-" + y);
                var box = document.getElementById("box-" + x + "-" + y);
                box.style.display = "none";
                if (x === data.x && y ===data.y) {
                    box.style.display = "block";
                    cell.style.backgroundColor = "orange";
                    document.getElementById("loc").innerText = (x +","+ y);

                }
                else if (data.visited.includes(x + "," + y)) {
                    cell.classList.add("visited");
                }
            }
        }
    }



    // function sendMessage(element) {
    //     element.addEventListener('keydown', (event) => {
    //             if (event.key === 'Enter') {
    //                 var message = document.getElementById("message").value;
    //                 var request = new XMLHttpRequest();
    //                 request.onreadystatechange = function() {
    //                     if (request.readyState == 4 && request.status == 200) {
    //                         updateChatbox(request.responseText);
    //                     }
    //                 };
    //                 request.open("POST", "messages.php", true);
    //                 request.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");
    //                 request.send("message=" + message);
    //                 document.getElementById("message").value = "";
    //             }
    //         }
    //     );
    // }
    //
    // function updateChatbox(response) {
    //     var data = JSON.parse(response);
    //     var chatbox = document.getElementById("messages");
    //     chatbox.innerHTML = "";
    //     for (var i = 0; i < data.messages.length; i++) {
    //         chatbox.innerHTML += data.messages[i] + "<br>";
    //     }
    //     chatbox.scrollTop = chatbox.scrollHeight;
    // }

</script>
</body>
</html>

