<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Brainrodle</title>
    <audio id="testSound" src="sounds/bass-only.mp3" preload="auto"></audio>
    <link rel="stylesheet" href="style.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Federant&family=Montserrat:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">
<?php
// db.php
// Charge le fichier .env
$env = parse_ini_file(__DIR__ . '/.env');

// Utilise les variables
$host = $env['DB_HOST'];
$dbname = $env['DB_NAME'];
$user = $env['DB_USER'];
$pass = $env['DB_PASS'];

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Erreur de connexion : " . $e->getMessage());
}


// Creation d'un nombre aleatoire qui def le mot 
$min = 2;
$max = 3620;
$nb_alea = rand($min, $max);

// Récupérer une valeur précise
$sql = "SELECT mot FROM mots WHERE id_mots = :id";
$stmt = $pdo->prepare($sql);
$stmt->execute(['id' => $nb_alea]); 
$result = $stmt->fetch(PDO::FETCH_ASSOC);

if ($result) {
    echo $result['mot'];
} else {
    echo "Aucun résultat trouvé.";
}

?>
</head>
<body>
    <header>
        <div class="button logo">
               <a href="homepage.php"> <img src="./img/Gemini_Generated_Image_h7nxcjh7nxcjh7nx-removebg-preview.png"></a>
        </div>
        <div class="button title">
            BRAINRODLE
        </div>
        <div class="button account">
            <a href="#account">ACCOUNT</a>
        </div>
    </header>
    <div class="dock">
        <div class="content">
            <div class="button">
                <a href="#Leaderboard">Leaderboard</a>
            </div>
            <hr />
            <div class="button">
                <a href="#Stats">Stats</a>
            </div>
            <hr />
            <div class="button">
                <a href="#Games">Games</a>
            </div>
        </div>
    </div>
    <main>
        <div class="card">
            <div class="word">
                <div class="heading">
                    Devine le mot en 5 lettres (pas 6)
                </div>
                <hr />
                <form method="post">
                    <input type="hidden" name="ligne" value="1">
                <div class="grille">
                    <div><input type="text" name="lettres[]" class="case" maxlength="1" required></div>
                    <div><input type="text" name="lettres[]" class="case" maxlength="1" required></div>
                    <div><input type="text" name="lettres[]" class="case" maxlength="1" required></div>
                    <div><input type="text" name="lettres[]" class="case" maxlength="1" required></div>
                    <div><input type="text" name="lettres[]" class="case" maxlength="1" required></div>
                    </form>
                    <form method="post">
                    <input type="hidden" name="ligne" value="2">
                    <div><input type="text" name="lettres[]" class="case" maxlength="1" required></div>
                    <div><input type="text" name="lettres[]" class="case" maxlength="1" required></div>
                    <div><input type="text" name="lettres[]" class="case" maxlength="1" required></div>
                    <div><input type="text" name="lettres[]" class="case" maxlength="1" required></div>
                    <div><input type="text" name="lettres[]" class="case" maxlength="1" required></div>
                    </form>
                    <form method="post">
                    <input type="hidden" name="ligne" value="3">
                    <div><input type="text" name="lettres[]" class="case" maxlength="1" required></div>
                    <div><input type="text" name="lettres[]" class="case" maxlength="1" required></div>
                    <div><input type="text" name="lettres[]" class="case" maxlength="1" required></div>
                    <div><input type="text" name="lettres[]" class="case" maxlength="1" required></div>
                    <div><input type="text" name="lettres[]" class="case" maxlength="1" required></div>
                    </form>
                    <form method="post">
                    <input type="hidden" name="ligne" value="4">
                    <div><input type="text" name="lettres[]" class="case" maxlength="1" required></div>
                    <div><input type="text" name="lettres[]" class="case" maxlength="1" required></div>
                    <div><input type="text" name="lettres[]" class="case" maxlength="1" required></div>
                    <div><input type="text" name="lettres[]" class="case" maxlength="1" required></div>
                    <div><input type="text" name="lettres[]" class="case" maxlength="1" required></div>
                    </form>
                    <form method="post">
                    <input type="hidden" name="ligne" value="5">
                    <div><input type="text" name="lettres[]" class="case" maxlength="1" required></div>
                    <div><input type="text" name="lettres[]" class="case" maxlength="1" required></div>
                    <div><input type="text" name="lettres[]" class="case" maxlength="1" required></div>
                    <div><input type="text" name="lettres[]" class="case" maxlength="1" required></div>
                    <div><input type="text" name="lettres[]" class="case" maxlength="1" required></div>
                    </form>
                </div>
                <button type="submit">validationer</button>
                </div>
            <div class="keyboard_random">
                <div class="row">
                    <button class="keyboard">A</button>
                    <button class="keyboard">Z</button>
                    <button class="keyboard">E</button>
                    <button class="keyboard">R</button>
                    <button class="keyboard">T</button>
                    <button class="keyboard">Y</button>
                    <button class="keyboard">U</button>
                    <button class="keyboard">I</button>
                    <button class="keyboard">O</button>
                    <button class="keyboard">P</button>
                </div>
                <div class="row">
                    <button class="keyboard">Q</button>
                    <button class="keyboard">S</button>
                    <button class="keyboard">D</button>
                    <button class="keyboard">F</button>
                    <button class="keyboard">G</button>
                    <button class="keyboard">H</button>
                    <button class="keyboard">J</button>
                    <button class="keyboard">K</button>
                    <button class="keyboard">L</button>
                    <button class="keyboard">M</button>
                </div>
                <div class="row">
                    <button class="keyboard">ENTER</button>
                    <button class="keyboard">W</button>
                    <button class="keyboard">X</button>
                    <button class="keyboard">C</button>
                    <button class="keyboard">V</button>
                    <button class="keyboard">B</button>
                    <button class="keyboard">N</button>
                    <button class="keyboard">DELETE<?php echo $result['mot'] ?></button>
                </div> 
            </div>
        </div>
    </main>

<script src="script.js"></script> 

</body>
</html>