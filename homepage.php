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

session_start();
if (isset($_GET['nouveau'])) {
    unset($_SESSION['mot_cible']);
    header('Location: ' . strtok($_SERVER['REQUEST_URI'], '?'));
    exit;
}

if (!isset($_SESSION['mot_cible'])) {
    $stmt = $pdo->query("SELECT mot FROM mots ORDER BY RAND() LIMIT 1");
    $_SESSION['mot_cible'] = strtoupper($stmt->fetchColumn());
}
$result = $_SESSION['mot_cible'];

$mot1 = $mot2 = $mot3 = $mot4 = $mot5 = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $mot1 = strtoupper(implode('', $_POST['lettres1'] ?? []));
    $mot2 = strtoupper(implode('', $_POST['lettres2'] ?? []));
    $mot3 = strtoupper(implode('', $_POST['lettres3'] ?? []));
    $mot4 = strtoupper(implode('', $_POST['lettres4'] ?? []));
    $mot5 = strtoupper(implode('', $_POST['lettres5'] ?? []));
}

function comparerMot(string $saisie, string $cible): array
{
    $saisie = strtoupper($saisie);
    $cible = strtoupper($cible);
    $resultat = array_fill(0, strlen($cible), 'gris');

    $cibleRestante = str_split($cible);

    for ($i = 0; $i < strlen($cible); $i++) {
        if ($saisie[$i] === $cible[$i]) {
            $resultat[$i] = 'vert';
            $cibleRestante[$i] = null;
        }
    }

    for ($i = 0; $i < strlen($cible); $i++) {
        if ($resultat[$i] === 'vert')
            continue;

        $pos = array_search($saisie[$i], $cibleRestante, true);
        if ($pos !== false) {
            $resultat[$i] = 'jaune';
            $cibleRestante[$pos] = null;
        }
    }

    return $resultat;
}

?>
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
    <link
        href="https://fonts.googleapis.com/css2?family=Federant&family=Montserrat:ital,wght@0,100..900;1,100..900&display=swap"
        rel="stylesheet">
    
<?php if ($tentative !== null): ?>
    <div class="tentative-affichee">
        <?php foreach (str_split($tentative['mot']) as $i => $lettre): ?>
            <span class="case-affichee <?= $tentative['resultat'][$i] ?>">
                <?= htmlspecialchars($lettre) ?>
            </span>
        <?php endforeach; ?>
    </div>
<?php endif; ?>
    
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
                <a href="#Games"><?php echo $result;
                if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                    $test = comparerMot($mot1, $result);
                    echo '<pre>' . print_r($test, true) . '</pre>';
                    echo '<pre>Cible : ' . $result . '</pre>';
                } ?></a>
            </div>
            <hr />
            <div class="button">
                <a href="?nouveau=1">Nouveau mot</a>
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
                    <div class="grille">
                        <div><input type="text" name="lettres1[]" class="case" maxlength="1"></div>
                        <div><input type="text" name="lettres1[]" class="case" maxlength="1"></div>
                        <div><input type="text" name="lettres1[]" class="case" maxlength="1"></div>
                        <div><input type="text" name="lettres1[]" class="case" maxlength="1"></div>
                        <div><input type="text" name="lettres1[]" class="case" maxlength="1"></div>
                        <div><input type="text" name="lettres2[]" class="case" maxlength="1"></div>
                        <div><input type="text" name="lettres2[]" class="case" maxlength="1"></div>
                        <div><input type="text" name="lettres2[]" class="case" maxlength="1"></div>
                        <div><input type="text" name="lettres2[]" class="case" maxlength="1"></div>
                        <div><input type="text" name="lettres2[]" class="case" maxlength="1"></div>
                        <div><input type="text" name="lettres3[]" class="case" maxlength="1"></div>
                        <div><input type="text" name="lettres3[]" class="case" maxlength="1"></div>
                        <div><input type="text" name="lettres3[]" class="case" maxlength="1"></div>
                        <div><input type="text" name="lettres3[]" class="case" maxlength="1"></div>
                        <div><input type="text" name="lettres3[]" class="case" maxlength="1"></div>
                        <div><input type="text" name="lettres4[]" class="case" maxlength="1"></div>
                        <div><input type="text" name="lettres4[]" class="case" maxlength="1"></div>
                        <div><input type="text" name="lettres4[]" class="case" maxlength="1"></div>
                        <div><input type="text" name="lettres4[]" class="case" maxlength="1"></div>
                        <div><input type="text" name="lettres4[]" class="case" maxlength="1"></div>
                        <div><input type="text" name="lettres5[]" class="case" maxlength="1"></div>
                        <div><input type="text" name="lettres5[]" class="case" maxlength="1"></div>
                        <div><input type="text" name="lettres5[]" class="case" maxlength="1"></div>
                        <div><input type="text" name="lettres5[]" class="case" maxlength="1"></div>
                        <div><input type="text" name="lettres5[]" class="case" maxlength="1"></div>
                    </div>
                    <hr />
                    <button class="button validation" type="submit">validationer</button>
                </form>
            </div>
            <?php

            $mot1 = strtoupper(implode('', $_POST['lettres1'] ?? []));
            $mot2 = strtoupper(implode('', $_POST['lettres2'] ?? []));
            $mot3 = strtoupper(implode('', $_POST['lettres3'] ?? []));
            $mot4 = strtoupper(implode('', $_POST['lettres4'] ?? []));
            $mot5 = strtoupper(implode('', $_POST['lettres5'] ?? []));
            if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                $sql = "SELECT COUNT(*) FROM mots WHERE mot = :mot";
                $stmt = $pdo->prepare($sql);
                $motsSaisis = [$mot1, $mot2, $mot3, $mot4, $mot5];

                foreach ($motsSaisis as $i => $mot) {
                    if ($mot === '') {
                        continue;
                    }
                    $stmt->execute(['mot' => $mot]);
                    $nombre = $stmt->fetchColumn();
                    $numero = $i + 1;
                    if ($nombre > 0) {
                        echo "$mot existe<br>";
                    } else {
                        echo "$mot n'existe pas<br>";
                    }
                }
            }

            ?>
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
                    <button class="enter">ENTER</button>
                    <button class="keyboard">W</button>
                    <button class="keyboard">X</button>
                    <button class="keyboard">C</button>
                    <button class="keyboard">V</button>
                    <button class="keyboard">B</button>
                    <button class="keyboard">N</button>
                    <button class="delete">DELETE</button>
                </div>
            </div>
        </div>
    </main>

    <script src="script.js"></script>

</body>

</html>