<?php
    $file = __DIR__ . '/media/users.txt';
file_put_contents("original.txt", "Rad 1: Ursprunglig text.\nRad 2: Mer originaltext.\n");

copy("original.txt", "test_kopia.txt");


    if(file_exists($file)){
        echo readfile($file) . '<br><br>'; //kan enbart läsa

        $filecontainer = fopen($file, 'r'); // r betyder read, se manualen för andra möjligheter
        $content = fread($filecontainer, filesize($file));
        fclose($filecontainer); // viktigt att stänga!
        echo $content;

        echo '<br><br>';
        $toArray = explode("\n", $content);
        sort($toArray);
        print_r($toArray);
    }
    else {
        echo 'Filen hittades inte. Skriver en ny med namnen Anna, Örjan, Sture';
        $filecontainer = fopen($file, 'w');
        $content = 'Anna' . PHP_EOL . 'Örjan' . PHP_EOL . 'Sture' . PHP_EOL . 'i en ny fil!';
        fwrite($filecontainer, $content);
        fclose($filecontainer);



     
    }

        $fil = fopen("test_kopia.txt", "r");
        if ($fil) {
        echo fread($fil, filesize("test_kopia.txt"));
        fclose($fil); 
}

$fil = fopen("test_kopia.txt", "a");
fwrite($fil, "Rad 3: Tillagd med läge 'a'.\n");
fclose($fil);


echo file_get_contents("test_kopia.txt");


?>