<?php

include "header.php";

$poruka = $_GET["poruka"] ?? "";

?>

<div class="wrapper">
    <h1 class="naslov">URL Skraćivač</h1>

    <p class="opis">Unesite vas URL u polje ispod da bi ste ga skratili</p>

    <form action="kreiraj-url.php" method="POST">
        <input type="text" name="url">
        <button type="submit">Skrati</button>
    </form>

    <span><?= $poruka ?></span>

    <?php 
        if ($_GET["kreirano"] == "true") {
            $id = $_GET["id"];
            $domen = parse_ini_file("podesavanja.ini")["domen"];
            $url = $domen . "/r.php?u=" . $id;
            
            ?>
            <hr>
                <p class="info">Novi URL kreiran:</p>
                <a target="_blank" href="<?= $url ?>"><?= $url ?></a>
            <?php
        }
    ?>
</div>