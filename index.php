<?php
session_start();

if (isset($_POST["reset"])) {
    session_destroy();
    header("Location: index.php");
    exit;
}

require "Pet.php";

if (!isset($_SESSION["pet"])) {
    $_SESSION["pet"] = [
        "name" => "Mochi",
        "hunger" => 50,
        "happiness" => 50,
        "energy" => 50,
	"isAlive" => true
    ];
}


$data = $_SESSION["pet"];

// Membuat object dari data session
$pet = new Pet($data["name"]);
$pet->hunger = $data["hunger"];
$pet->happiness = $data["happiness"];
$pet->energy = $data["energy"];
$pet->isAlive = $data["isAlive"];

if (isset($_POST["action"]) && $pet->isAlive) {

    if ($_POST["action"] == "feed") {
        $pet->feed();
    }

    if ($_POST["action"] == "play") {
        $pet->play();
    }

    if ($_POST["action"] == "sleep") {
        $pet->sleep();
    }




	

}

    // Simpan lagi ke session
    $_SESSION["pet"] = [
        "name" => $pet->name,
        "hunger" => $pet->hunger,
        "happiness" => $pet->happiness,
        "energy" => $pet->energy,
	"isAlive" => $pet->isAlive
    ];

?>


<!DOCTYPE html>
<html>
<head>
    <title>Tamagotchi</title>

    <style>

        body{
            background:#e0e0e0;
            font-family:Arial;
        }

        .kotak{

            width:350px;
            margin:50px auto;

            border:3px solid black;

            padding:20px;

            background:white;

            text-align:center;
        }

        button{

            width:200px;
            padding:10px;

            margin:5px;

            font-size:16px;
        }

    </style>

</head>

<body>

<div class="kotak">

<h1>Tamagotchi</h1>

<hr>

<h2><?php echo $pet->name; ?></h2>

<?php if ($pet->isAlive) { ?>
    <h3> Status: Hidup</h3>
<?php } else { ?>
    <h3> Status: Mati</h3>
<?php } ?>

<p>Lapar : <?php echo $pet->hunger; ?></p>

<p>Bahagia : <?php echo $pet->happiness; ?></p>

<p>Energi : <?php echo $pet->energy; ?></p>




<hr>

<?php if ($pet->isAlive) { ?>

<form method="post">

    <button name="action" value="feed">
         Beri Makan
    </button>

    <br>

    <button name="action" value="play">
         Ajak Main
    </button>

    <br>

    <button name="action" value="sleep">
         Tidur
    </button>

</form>

<?php } else { ?>

<form method="post">

    <button name="reset">
         Main Lagi
    </button>

</form>

<?php } ?>
</div>

</body>
</html>
