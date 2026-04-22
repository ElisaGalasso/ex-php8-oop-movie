<?php

    class Genre {
        public $name;

        public function __construct($name) {
            $this->name = $name;
        }

    }

    class Movies {
        public $titolo;
        public $anno;
        public $durata;
        public $genres;


        function __construct($titolo, $anno, $durata, $genres) {
            $this->titolo = $titolo;
            $this->anno = $anno;
            $this->durata = $durata;
            $this->genres = $genres;
        }

        public function getGenreString() {
            $names = [];

            foreach($this->genres as $genre) {
                $names [] = $genre->name;
            }

            return implode(", ", $names);
        }

        public function GetInfo() {
            return $this->titolo . " (" . $this->anno . ") - " . $this->durata . "min" .  $this->getGenreString();
        }
    }

    $action = new Genre("Action");
    $sciFi = new Genre("Sci-Fi");
    $drama = new Genre("Drama");
    $crime = new Genre("Crime");

    $Inception= new Movies('Inception', 2010, 148, [$action, $sciFi]);
    $TheDarkKnight = new Movies('The Dark Knight', 2008, 152, [$action, $crime, $drama]);
    $Interstellar = new Movies('Interstellar', 2014, 169, [$sciFi, $drama]);
    $PulpFiction = new Movies('Pulp Fiction', 1994, 154, [$crime, $drama]);
    
    echo $Inception->getInfo() . "<br>";
    echo $TheDarkKnight->getInfo() . "<br>";
    echo $Interstellar->getInfo() . "<br>";
    echo $PulpFiction->getInfo() . "<br>";

?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>

    <h1> OOP MOVIE </h1>
    
</body>
</html>