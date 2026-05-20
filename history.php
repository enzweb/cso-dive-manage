<?php

$reportFile = 'asset_movements_analysis_' . date('Ymd_His') . '.txt';

function searchInFiles($directory, $patterns) {
    $results = [];
    $files = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($directory));
    
    foreach ($files as $file) {
        if ($file->isDir()) continue;
        if (str_ends_with($file->getPathname(), '.php') || str_ends_with($file->getPathname(), '.blade.php')) {
            $content = file_get_contents($file->getPathname());
            foreach ($patterns as $pattern) {
                if (preg_match($pattern, $content)) {
                    $results[] = $file->getPathname();
                    break;
                }
            }
        }
    }
    return $results;
}

// Recherche dans les contrôleurs
$controllers = searchInFiles('app/Http/Controllers', [
    '/checkin|checkout|emprunt|restitution/i',
    '/function\s+(checkin|checkout|emprunter|restituer)/i'
]);

// Recherche dans les modèles
$models = searchInFiles('app/Models', [
    '/checkin|checkout|emprunt|restitution|movement|history/i'
]);

// Recherche dans les vues
$views = searchInFiles('resources/views', [
    '/history|historique|checkin|checkout|emprunt|restitution/i'
]);

// Écriture du rapport
file_put_contents($reportFile, "=== FICHIERS PERTINENTS POUR LES MOUVEMENTS D'ACTIFS ===\n\n");

file_put_contents($reportFile, "CONTROLEURS :\n" . implode("\n", $controllers) . "\n\n", FILE_APPEND);
file_put_contents($reportFile, "MODELES :\n" . implode("\n", $models) . "\n\n", FILE_APPEND);
file_put_contents($reportFile, "VUES :\n" . implode("\n", $views) . "\n", FILE_APPEND);

echo "Analyse terminée. Résultats dans : $reportFile\n";