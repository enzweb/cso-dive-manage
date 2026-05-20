<?php

namespace App\Services;

class CheckinMessageAnalyzer
{
    /**
     * Mots-clés pour la classification par gravité
     */
    private static $severityKeywords = [
        'critique' => [
            'cassé', 'brisé', 'détruit', 'inutilisable', 'dangereux', 'fuite', 'explosion',
            'défaillance totale', 'ne fonctionne plus', 'hors service', 'accident',
            'détendeur hs', 'gilet percé', 'masque fissuré'
        ],
        'important' => [
            'problème', 'dysfonctionnement', 'défaut', 'anomalie', 'usure importante',
            'réparation nécessaire', 'maintenance urgente', 'vérification requise',
            'étanchéité douteuse', 'pression instable', 'bouton bloqué'
        ],
        'mineur' => [
            'usure légère', 'nettoyage', 'entretien', 'vérification', 'contrôle',
            'rayure', 'salissure', 'maintenance préventive', 'révision',
            'petit défaut esthétique', 'légère usure'
        ]
    ];

    /**
     * Mots-clés pour la classification par type d'équipement plongée
     */
    private static $equipmentTypeKeywords = [
        'respiratoire' => [
            'détendeur', 'octopus', 'embout', 'flexible', 'manomètre', 'bloc',
            'bouteille', 'robinetterie', 'valve', 'air', 'nitrox'
        ],
        'flottabilité' => [
            'gilet', 'stab', 'direct system', 'inflateur', 'purge', 'sanglage',
            'boucle', 'velcro', 'zip', 'fermeture'
        ],
        'vision' => [
            'masque', 'tuba', 'verre', 'jupe', 'sangle', 'boucle masque',
            'anti-buée', 'étanchéité masque'
        ],
        'protection' => [
            'combinaison', 'gants', 'chaussons', 'cagoule', 'néoprène',
            'fermeture éclair', 'couture', 'déchirure'
        ],
        'instrumentation' => [
            'ordinateur', 'profondimètre', 'boussole', 'montre', 'écran',
            'pile', 'batterie', 'capteur', 'alarme'
        ],
        'accessoires' => [
            'palmes', 'couteau', 'lampe', 'parachute', 'mousqueton',
            'plomb', 'ceinture', 'sac étanche'
        ]
    ];

    /**
     * Analyser un message de retour et déterminer sa gravité
     */
    public static function analyzeSeverity(string $message): string
    {
        // Vérifier d'abord si c'est un défaut structuré avec métadonnées
        if (strpos($message, '[DÉFAUT]') === 0) {
            // Extraire la gravité des métadonnées [GRAVITÉ:XXX]
            if (preg_match('/\[GRAVITÉ:([A-Z]+)\]/', $message, $matches)) {
                $severity = strtolower($matches[1]);
                if (in_array($severity, ['critique', 'important', 'mineur'])) {
                    return $severity;
                }
            }
        }
        
        $message = strtolower($message);
        
        // Vérifier les mots-clés critiques en premier
        foreach (self::$severityKeywords['critique'] as $keyword) {
            if (strpos($message, $keyword) !== false) {
                return 'critique';
            }
        }
        
        // Puis les mots-clés importants
        foreach (self::$severityKeywords['important'] as $keyword) {
            if (strpos($message, $keyword) !== false) {
                return 'important';
            }
        }
        
        // Enfin les mots-clés mineurs
        foreach (self::$severityKeywords['mineur'] as $keyword) {
            if (strpos($message, $keyword) !== false) {
                return 'mineur';
            }
        }
        
        // Par défaut, considérer comme important si aucun mot-clé trouvé
        return 'important';
    }

    /**
     * Déterminer le type d'équipement concerné par le message
     */
    public static function analyzeEquipmentType(string $message): string
    {
        // 1) Priorité: si le message est structuré, lire la catégorie explicite
        //    Format: [DÉFAUT] [GRAVITÉ:XXX] [CATÉGORIE:YYY] description
        if (strpos($message, '[DÉFAUT]') === 0) {
            if (preg_match('/\[CATÉGORIE:([A-Z]+)\]/u', $message, $matches)) {
                $raw = strtolower($matches[1] ?? '');
                // Normalisation: mapper les valeurs d'API (sans accents) vers les clés internes (avec accents si besoin)
                // Retourner une des clés attendues par getEquipmentTypeLabel()
                return match($raw) {
                    'respiratoire' => 'respiratoire',
                    'flottabilite' => 'flottabilité',
                    'vision' => 'vision',
                    'protection' => 'protection',
                    'instrumentation' => 'instrumentation',
                    'propulsion' => 'propulsion',
                    'autre' => 'autre',
                    default => 'autre',
                };
            }
        }

        // 2) Fallback: détection par mots-clés dans la description libre
        $message = strtolower($message);

        foreach (self::$equipmentTypeKeywords as $type => $keywords) {
            foreach ($keywords as $keyword) {
                if (strpos($message, $keyword) !== false) {
                    return $type;
                }
            }
        }

        return 'autre';
    }

    /**
     * Obtenir la couleur associée à un niveau de gravité
     */
    public static function getSeverityColor(string $severity): string
    {
        return match($severity) {
            'critique' => 'danger',
            'important' => 'warning',
            'mineur' => 'info',
            default => 'default',
        };
    }

    /**
     * Obtenir l'icône associée à un niveau de gravité
     */
    public static function getSeverityIcon(string $severity): string
    {
        return match($severity) {
            'critique' => 'fa-exclamation-triangle',
            'important' => 'fa-exclamation-circle',
            'mineur' => 'fa-info-circle',
            default => 'fa-question-circle',
        };
    }

    /**
     * Obtenir le libellé d'un niveau de gravité
     */
    public static function getSeverityLabel(string $severity): string
    {
        return match($severity) {
            'critique' => 'Critique',
            'important' => 'Important',
            'mineur' => 'Mineur',
            default => 'Non évalué',
        };
    }

    /**
     * Obtenir le libellé d'un type d'équipement
     */
    public static function getEquipmentTypeLabel(string $type): string
    {
        return match($type) {
            'respiratoire' => 'Respiratoire',
            'flottabilité' => 'Flottabilité',
            'vision' => 'Vision',
            'protection' => 'Protection',
            'instrumentation' => 'Instrumentation',
            'accessoires' => 'Accessoires',
            'propulsion' => 'Propulsion',
            'autre' => 'Autre équipement',
            default => 'Autre équipement',
        };
    }

    /**
     * Extraire la description pure d'un message en retirant les métadonnées
     */
    public static function extractPureDescription(string $message): string
    {
        // Si le message commence par [DÉFAIT], on extrait la partie description
        if (strpos($message, '[DÉFAUT]') === 0) {
            // On cherche la position de la description après les métadonnées
            $descriptionStart = strpos($message, ']', strpos($message, '[DESCRIPTION:')) + 1;
            if ($descriptionStart !== false) {
                return trim(substr($message, $descriptionStart));
            }
        }
        
        // Sinon, on retourne le message tel quel
        return $message;
    }
}
