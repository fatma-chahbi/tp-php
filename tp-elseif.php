<?php
$age=$_POST['age'];
if ($age < 12) {
    echo("tarif enfant: 10€");
} elseif ($age >= 12 && $age < 18) {
    echo("tarif adolescent: 15€");
} elseif ($age >= 18 && $age < 60) {
    echo("tarif adulte: 20€");
} else {
    echo("tarif senior: 12€");
}
?>