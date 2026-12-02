<?php
include("include/functions.php");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Vonatösszeállítás tervező</title>
    <link rel="icon" type="image/x-icon" href="./MÁV.png">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>    

    <style>
        .logo
        {
            height: 50px;
        }
        #vonat
        {
            margin-left:20px;
        }
        #adatokUrlap
        {
            margin-left: 10px;
        }

        .forgatott
        {
            transform: scaleX(-1);
        }
        .nemForgatott
        {
            transform: scaleX(1);
        }

        header
        {
            background-image: url("kepek/DSC_1830.JPG");
            background-size: cover;
            background-repeat: no-repeat;
            height:585px;
            background-position: center 40%;
        }

        

    </style>

<body>
    <div id="container-fluid">
        <nav class="row bg-dark text-white">
            <div class="col-9">
                <h2>Vonatösszeállítás tervező</h2>
            </div>
            <div class="col-1 p-2">
                <a class="nav-link" href="<?php echo uri(1);?>">Járműösszeállítás</a>
            </div>
            <div class="col-1 p-2">
                <a class="nav-link" aria-current="page" href="<?php echo uri(2);?>">Mentett vonatok</a>
            </div>
            <div class="col-1 p-2">
                <a class="nav-link" href="<?php echo uri(3);?>">Admin felület</a>
            </div></nav>
        <header class="bg-dark p-2 text-white row">

            </header>

                <main class="row mb-5">
                    <?php require("include/vizsgal.php");?>
                </main>



                <!--<img src="./MÁV.png" alt="" class="logo">
                <img src="./GYSEV_logo.svg.webp" alt="" class="logo">
                <img src="./Logo_ÖBB.svg.webp" alt="" class="logo">
                <img src="./ČD_logo.svg" alt="" class="logo">-->

                <footer class="row bg-dark text-white p-5"><?php include("include/footer.php")?></footer>

            </div>

    
</body>
</html>
<?php

if(isset($_POST["vonatBekuld"]))
{
    header("Location: ".uri(1));
    exit;
}
else if(isset($_POST["tarsasagHozzaad"]))
{
    header("Location: ".uri(3));
    exit;
}
else if(isset($_POST["hozzaadas"]))
{
    header("Location: ".uri(3));
    exit;
}

?>