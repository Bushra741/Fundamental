
<?php
    function aGoodName($phoneNo, $street){
        $age = 7777;
        $number = 12;
        $ses = $age * $number;

        echo 'Hello, några variabler: ' .
             ($age + $phoneNo) .
             '<br>' . $street .
             ' Och resultatet: ' . $ses;
    }

    // $age fungerar inte här eftersom den är lokal i funktionen.

    $phone = 123456;
    $street = "Home 12";

    aGoodName($phone, $street);

    // Vanlig anonym funktion
    $sum = function($phone){
        $sum = $phone * 3;
        return $sum;
    };

    echo '<br>' . $sum($phone);

    // Arrow function
    $sum = fn($phone) => $phone * pi();

    echo '<br>' . $sum($phone);

      function myCounter(){
        static $count = 0;
        $count++;

        return $count;
    }

    echo '<br>Counter: ' . myCounter();
    echo '<br>Counter: ' . myCounter();
    echo '<br>Counter: ' . myCounter();

     $numbers = [1, 2, 3, 4, 5];

    $squared = array_map(
        fn($n) => $n * $n,
        $numbers
    );

    print_r($squared);
    
    $filtered = array_filter(
        $numbers,
        fn($n) => $n > 2
    );

    print_r($filtered);

?>
