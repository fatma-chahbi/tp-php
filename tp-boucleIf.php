<?php
$num=$_POST['num'];
if ($num % 2 == 0) {
    echo "Le nombre $num est pair.";
} else {
    echo "Le nombre $num est impair.";
    echo "<br>";
}

/*$nm=$_POST['num'];
if ($nm > 0) {
    echo "<br>Le nombre $nm est positif.";
} elseif ($nm < 0) {
    echo "<br>Le nombre $nm est négatif.";
} else {
    echo "<br>Le nombre est zéro.";
}*/
$num=$_POST['num'];
$i=0;
for ($i=1; $i <= $num; $i++) {
    echo ($i."*".$num."=".$i*$num."<br>");
}
?>