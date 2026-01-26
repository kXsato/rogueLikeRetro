<?php
require_once __DIR__ . '/../vendor/autoload.php';

echo "==========================================\n";
echo "🚀 SUITE DE TESTS : ROGUE-PHP\n";
echo "==========================================\n";

$testFiles = glob(__DIR__ . '/*Test.php');
$passedClasses = 0;
$failedClasses = 0;

foreach ($testFiles as $file) {
    if (basename($file) === 'TestRunner.php') continue;

    require_once $file;
    $className = basename($file, '.php');

    echo "\n📂 CLASSE : $className\n";
    echo str_repeat("-", strlen($className) + 11) . "\n";

    try {
        if (!class_exists($className)) {
            throw new Exception("Erreur : Classe [$className] introuvable.");
        }

        $testSuite = new $className();
        $testSuite->run();

        $passedClasses++;
    } catch (Throwable $e) {
        echo "\n  ❌ CRITICAL FAILURE in $className\n";
        echo "     > " . $e->getMessage() . "\n";
        $failedClasses++;
    }
}

echo "\n==========================================\n";
echo "BILAN : $passedClasses Succès | $failedClasses Échecs\n";
echo "==========================================\n";
exit($failedClasses > 0 ? 1 : 0);