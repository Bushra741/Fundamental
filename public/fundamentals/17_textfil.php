<?php
$filnamn = "data.txt";

// Skapa en exempelfil automatiskt om den inte redan finns (bra för test!)
if (!file_exists($filnamn)) {
    file_put_contents($filnamn, "Första raden i textfilen.\nAndra raden med lite mer text.\nTredje raden & specialtecken <test>.");
}
?>
<!DOCTYPE html>
<html lang="sv">
<head>
    <meta charset="UTF-8">
    <title>Läs textfil i PHP</title>
    <style>
        body { font-family: sans-serif; margin: 2rem; line-height: 1.6; }
        .box { background: #f4f4f4; padding: 15px; border-radius: 5px; }
    </style>
</head>
<body>

    <h1>Innehåll från textfilen</h1>

    <div class="box">
        <?php
        // Kontrollera att filen finns och går att öppna i läsläge ('r')
        if (file_exists($filnamn) && ($fil = fopen($filnamn, "r"))) {
            
            // Läs filen rad för rad tills slutet (End Of File) nås
            while (!feof($fil)) {
                $rad = fgets($fil);
                
                // Skriv ut raden som en HTML-paragraf (om raden inte är helt tom)
                if ($rad !== false) {
                    echo "<p>" . htmlspecialchars($rad, ENT_QUOTES, 'UTF-8') . "</p>\n";
                }
            }
            
            // Stäng alltid filen efteråt
            fclose($fil);
            
        } else {
            echo "<p><strong>Fel:</strong> Kunde inte hitta eller öppna filen.</p>";
        }
        ?>
    </div>

</body>
</html>