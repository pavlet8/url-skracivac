<?php 

include "baza.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $url = $_POST["url"];
    $ok = true;

    if (empty($url)) {
        $ok = false;
        header("Location: ./index.php?poruka=Niste uneli ispravan URL!");
    }

    if (!str_contains($url, "http://") && !str_contains($url, "https://")) {
        $ok = false;
        header("Location: ./index.php?poruka=Niste uneli ispravan URL!");
    }

    if ($ok) {
        $id = random_int(1000000, 9999999);

        $conn->exec("INSERT INTO urls (`id`, `redirect`) VALUES ('$id', '$url')");
        
        header("Location: ./index.php?kreirano=true&id=$id");
    }

} else {
    die("Error");
}