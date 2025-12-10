<?php
$products = [];
if (file_exists("products.json")) {
    $jsonData = file_get_contents("products.json");
    $products = json_decode($jsonData, true);
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Application</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f4f4;
            padding: 20px;
        }
        .box {
            background: #fff;
            padding: 20px;
            margin-bottom: 25px;
            border-radius: 8px;
            box-shadow: 0 0 8px #ccc;
        }
        input, select {
            padding: 6px;
            margin-top: 3px;
            width: 220px;
        }
        button {
            padding: 6px 12px;
            cursor: pointer;
        }
    </style>
</head>
<body>

<div class="box">
<?php
echo "Your Name: John Doe<br>";
echo "Today's Date: " . date("Y-m-d") . "<br>";

$hour = date("H");
echo ($hour < 12) ? "Morning<br>" : (($hour < 18) ? "Afternoon<br>" : "Evening<br>");
?>
</div>

<div class="box">
<?php
$temp = 27;
echo ($temp < 15) ? "Cold" : (($temp <= 30) ? "Warm" : "Hot");
?>
</div>

<div class="box">
<form method="post">
    <input type="number" name="t3num">
    <button>Generate</button>
</form>
<?php
$n = filter_input(INPUT_POST, 't3num', FILTER_VALIDATE_INT);
if ($n !== null && $n !== false) {
    for ($i = 1; $i <= 10; $i++) {
        echo "$n × $i = " . ($n * $i) . "<br>";
    }
}
?>
</div>

<div class="box">
<form method="post">
    <input type="text" name="t4word">
    <button>Reverse</button>
</form>
<?php
$word = filter_input(INPUT_POST, 't4word');
if ($word !== null) {
    echo "Reversed: " . strrev(htmlspecialchars($word));
}
?>
</div>

<div class="box">
<form method="post">
    <input type="text" name="t5sent">
    <button>Count</button>
</form>
<?php
$sentence = filter_input(INPUT_POST, 't5sent');
if ($sentence !== null) {
    $lower = strtolower($sentence);
    $vowels = substr_count($lower, 'a') +
              substr_count($lower, 'e') +
              substr_count($lower, 'i') +
              substr_count($lower, 'o') +
              substr_count($lower, 'u');
    echo "Vowels: $vowels";
}
?>
</div>

<div class="box">
<form method="post">
    Name: <input name="t6name"><br><br>
    Age: <input name="t6age"><br><br>
    Language: <input name="t6lang"><br><br>
    <button>Preview</button>
</form>
<?php
$n = filter_input(INPUT_POST, 't6name');
$a = filter_input(INPUT_POST, 't6age');
$l = filter_input(INPUT_POST, 't6lang');

if ($n !== null) {
    if (!$n || !$a || !$l) echo "All fields required";
    else {
        echo "Name: " . htmlspecialchars($n) . "<br>";
        echo "Age: " . htmlspecialchars($a) . "<br>";
        echo "Language: " . htmlspecialchars($l);
    }
}
?>
</div>

<div class="box">
<form method="post">
    Full Name: <input name="t7name"><br><br>
    Email: <input name="t7email"><br><br>
    <button>Submit</button>
</form>
<?php
$n7 = filter_input(INPUT_POST, 't7name');
$e7 = filter_input(INPUT_POST, 't7email');

if ($n7 !== null) {
    echo (!$n7 || !$e7)
        ? "<span style='color:red;'>Error: Required fields missing</span>"
        : "<span style='color:green;'>All good!</span>";
}
?>
</div>

<div class="box">
<form method="post">
    <input name="t8email">
    <button>Check</button>
</form>
<?php
$e8 = filter_input(INPUT_POST, 't8email');
if ($e8 !== null) {
    echo (!strpos($e8, "@") || !strpos($e8, "."))
        ? "Email incorrect"
        : "Email OK";
}
?>
</div>

<div class="box">
<form method="post">
    <input type="password" name="t9pass">
    <button>Validate</button>
</form>
<?php
$p9 = filter_input(INPUT_POST, 't9pass');
if ($p9 !== null) {
    $err = [];
    if (strlen($p9) < 8) $err[] = "Min 8 characters";
    if (!preg_match('/[0-9]/', $p9)) $err[] = "Needs number";
    if (!preg_match('/[\W]/', $p9)) $err[] = "Needs special character";

    echo empty($err) ? "Password OK" : implode("<br>", $err);
}
?>
</div>

<div class="box">
<form method="post">
    Number 1: <input name="t10n1"><br><br>
    Number 2: <input name="t10n2"><br><br>
    <select name="t10op">
        <option value="add">Add</option>
        <option value="sub">Subtract</option>
        <option value="mul">Multiply</option>
        <option value="div">Divide</option>
    </select><br><br>
    <button>Calc</button>
</form>
<?php
$a = filter_input(INPUT_POST, 't10n1', FILTER_VALIDATE_FLOAT);
$b = filter_input(INPUT_POST, 't10n2', FILTER_VALIDATE_FLOAT);
$op = filter_input(INPUT_POST, 't10op');

if ($op !== null) {
    if ($a === false || $b === false) {
        echo "Invalid numbers";
    } else {
        switch ($op) {
            case "add": echo $a + $b; break;
            case "sub": echo $a - $b; break;
            case "mul": echo $a * $b; break;
            case "div": echo ($b == 0) ? "Cannot divide" : $a / $b; break;
        }
    }
}
?>
</div>

<div class="box">
<?php
$users = [
    ["email" => "ram@gmail.com"],
    ["email" => "sita@gmail.com"],
    ["email" => "hari@gmail.com"]
];
?>
<form method="post">
    <input name="t11email">
    <button>Check</button>
</form>
<?php
$e11 = filter_input(INPUT_POST, 't11email');
if ($e11 !== null) {
    $exists = false;
    foreach ($users as $u)
        if ($u['email'] === $e11) $exists = true;

    echo $exists ? "Email already exists" : "Email available";
}
?>
</div>

<div class="box">
<?php
if (!empty($products)) {
    foreach ($products as $p) {
        echo htmlspecialchars($p['name']) . " - " . htmlspecialchars($p['price']) . "<br>";
    }
} else {
    echo "products.json missing";
}
?>
</div>

<div class="box">
<form method="post">
    Name: <input name="t13name"><br><br>
    Email: <input name="t13email"><br><br>
    Password: <input type="password" name="t13pass"><br><br>
    Confirm: <input type="password" name="t13cpass"><br><br>
    <button>Preview</button>
</form>
<?php
$n13 = filter_input(INPUT_POST, 't13name');
$e13 = filter_input(INPUT_POST, 't13email');
$p13 = filter_input(INPUT_POST, 't13pass');
$c13 = filter_input(INPUT_POST, 't13cpass');

if ($n13 !== null) {
    if (!$n13 || !$e13 || !$p13 || !$c13)
        echo "All fields required";
    elseif ($p13 !== $c13)
        echo "Passwords mismatch";
    else {
        $strength = strlen($p13) >= 8 ? "Strong" : "Weak";
        echo "Name: " . htmlspecialchars($n13) . "<br>";
        echo "Email: " . htmlspecialchars($e13) . "<br>";
        echo "Password Strength: $strength";
    }
}
?>
</div>

<div class="box">
<?php
$data = ["username" => "student123", "role" => "learner", "active" => true];
echo json_encode($data);
?>
</div>

<div class="box">
<?php echo rand(100000, 999999); ?>
</div>

<div class="box">
<form method="post">
    Username: <input name="t16user"><br><br>
    Password: <input type="password" name="t16pass"><br><br>
    <button>Login</button>
</form>
<?php
$u16 = filter_input(INPUT_POST, 't16user');
$p16 = filter_input(INPUT_POST, 't16pass');

if ($u16 !== null) {
    echo ($u16 === "admin" && $p16 === "1234@admin")
        ? "Welcome Admin"
        : "Invalid Credentials";
}
?>
</div>

</body>
</html>

