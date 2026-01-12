<?php
session_start();
?>
<!DOCTYPE html>
<html lang="hu">
<head>
    <meta charset="UTF-8">
    <title>Iskolai névsor</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<?php

const DATA = [
    'lastnames' => [
        'Major','Riz','Kard','Pum','Víz','Kandisz','Patta','Para','Pop','Remek','Ének','Szalmon','Ultra','Dil','Git',
        'Har','Külö','Harm','Zsíros B.','Virra','Kasza','Budipa','Bekre','Fejet','Minden','Bármi','Lapos','Bor',
        'Mikorka','Szikla','Fekete','Rabsz','Kalim','Békés','Szenyo',
    ],
    'firstnames' => [
        'men' => ['Ottó','Pál','Elek','Simon','Ödön','Kálmán','Áron','Elemér','Szilárd','Csaba'],
        'women' => ['Anna','Virág','Nóra','Zita','Ella','Viola','Emma','Áron','Mónika','Dóra','Blanka','Piroska',
                    'Lenke','Mercédesz','Olga','Rita']
    ],
    'classes' => ['11a','11b','11c','12a','12b','12c'],
    'subjects' => ['math','history','biology','chemistry','physics','informatics','alchemy','astrology'],
];

function generateStudent($class) {
    $gender = array_rand(DATA['firstnames']);
    $firstname = DATA['firstnames'][$gender][array_rand(DATA['firstnames'][$gender])];
    $lastname = DATA['lastnames'][array_rand(DATA['lastnames'])];

    $grades = [];
    foreach (DATA['subjects'] as $subject) {
        $count = rand(0, 5);
        $grades[$subject] = [];
        for ($i = 0; $i < $count; $i++) {
            $grades[$subject][] = rand(1, 5);
        }
    }

    return [
        'name' => "$lastname $firstname",
        'gender' => $gender,
        'class' => $class,
        'grades' => $grades
    ];
}

function generateSchool() {
    $school = [];
    foreach (DATA['classes'] as $class) {
        $count = rand(10, 15);
        for ($i = 0; $i < $count; $i++) {
            $school[] = generateStudent($class);
        }
    }
    return $school;
}

if (!isset($_SESSION['school'])) {
    $_SESSION['school'] = generateSchool();
}

$school = $_SESSION['school'];

echo "<h1>Iskolai névsor</h1>";

echo "<a href='?view=all'>Teljes névsor</a> | ";
echo "<a href='?view=classes'>Osztályok</a><br><br>";

$view = $_GET['view'] ?? null;

if ($view === 'all') {
    echo "<h2>Teljes iskolanévsor</h2>";
    foreach ($school as $id => $student) {
        echo "<a href='?view=student&id=$id'>{$student['name']} ({$student['class']})</a><br>";
    }
}

if ($view === 'classes') {
    echo "<h2>Osztályok</h2>";
    foreach (DATA['classes'] as $class) {
        echo "<h3>$class</h3>";
        foreach ($school as $id => $student) {
            if ($student['class'] === $class) {
                echo "<a href='?view=student&id=$id'>{$student['name']}</a><br>";
            }
        }
    }
}

if ($view === 'student' && isset($_GET['id'])) {
    $id = $_GET['id'];
    $student = $school[$id];

    echo "<h2>{$student['name']} ({$student['class']})</h2>";
    echo "<p>Nem: " . ($student['gender'] === 'men' ? 'Fiú' : 'Lány') . "</p>";

    echo "<h3>Jegyek</h3>";
    foreach ($student['grades'] as $subject => $grades) {
        $gradeList = empty($grades) ? "nincs jegy" : implode(", ", $grades);
        echo "<b>$subject:</b> $gradeList<br>";
    }
}

?>
</body>
</html>
