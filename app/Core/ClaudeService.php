<?php

namespace App\Core;

/**
 * Petit client de l'API Claude (Anthropic), via cURL natif — sans dépendance.
 * Endpoint Messages : POST https://api.anthropic.com/v1/messages
 *
 * La clé API est lue dans config/claude.php (non versionné).
 */
class ClaudeService
{
    private const ENDPOINT = 'https://api.anthropic.com/v1/messages';
    private const MODELE   = 'claude-opus-4-8';
    private const VERSION  = '2023-06-01';

    private ?string $cleApi = null;

    public function __construct()
    {
        $config = @require __DIR__ . '/../../config/claude.php';
        if (is_array($config) && !empty($config['api_key'])) {
            $this->cleApi = $config['api_key'];
        }
    }

    /** True si une vraie clé API est configurée (pas le placeholder). */
    public function estConfigure(): bool
    {
        return $this->cleApi !== null && $this->cleApi !== 'COLLEZ-VOTRE-CLE-ICI';
    }

    /**
     * Appel générique à l'API Messages. Retourne le texte de la réponse, ou null en cas d'échec.
     */
    public function appeler(string $prompt, int $maxTokens = 1024): ?string
    {
        if (!$this->estConfigure()) {
            return null;
        }

        $corps = json_encode([
            'model'      => self::MODELE,
            'max_tokens' => $maxTokens,
            'messages'   => [
                ['role' => 'user', 'content' => $prompt],
            ],
        ]);

        $ch = curl_init(self::ENDPOINT);
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_POST           => true,
            CURLOPT_POSTFIELDS     => $corps,
            CURLOPT_TIMEOUT        => 30,
            // Bundle CA embarqué (WAMP n'en fournit pas) — la vérification SSL reste ACTIVE
            CURLOPT_CAINFO         => __DIR__ . '/../../config/cacert.pem',
            CURLOPT_HTTPHEADER     => [
                'content-type: application/json',
                'x-api-key: ' . $this->cleApi,
                'anthropic-version: ' . self::VERSION,
            ],
        ]);

        $reponse  = curl_exec($ch);
        $codeHttp = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        if ($reponse === false || $codeHttp !== 200) {
            return null;
        }

        $donnees = json_decode($reponse, true);
        // La réponse Messages renvoie content[0].text
        return $donnees['content'][0]['text'] ?? null;
    }

    /**
     * Suggère l'identifiant d'une catégorie parmi celles fournies, pour une soumission.
     *
     * GARDE-FOU anti-injection : l'id renvoyé est validé contre la liste fournie.
     * Même si un titre malveillant tentait de manipuler le modèle, le résultat
     * ne peut être qu'un id légitime de la liste, ou null.
     *
     * @param array $categories  Liste [['id_categorie'=>int, 'nom'=>string], ...]
     * @return int|null          Id suggéré (garanti dans la liste) ou null
     */
    public function suggererCategorie(string $titre, string $description, array $categories): ?int
    {
        if (empty($categories) || !$this->estConfigure()) {
            return null;
        }

        // Construit la liste pour le prompt + l'ensemble des ids valides (défense)
        $idsValides = [];
        $lignes     = [];
        foreach ($categories as $c) {
            $id = (int) $c['id_categorie'];
            $idsValides[$id] = true;
            $lignes[] = $id . ': ' . $c['nom'];
        }
        $liste = implode("\n", $lignes);

        $prompt = "Tu es un assistant de classification pour une plateforme citoyenne au Niger.\n"
            . "Voici les catégories disponibles (format \"id: nom\") :\n"
            . $liste . "\n\n"
            . "Soumission à classer :\n"
            . "Titre : " . $titre . "\n"
            . "Description : " . $description . "\n\n"
            . "Tu DOIS répondre par un seul nombre : l'identifiant de la catégorie la plus pertinente "
            . "de la liste ci-dessus. N'explique pas, ne refuse pas, n'ajoute aucune ponctuation ni texte. "
            . "Si l'information est limitée, choisis la catégorie la plus plausible.";

        $reponse = $this->appeler($prompt, 16);
        if ($reponse === null) {
            return null;
        }

        // Extrait le premier entier de la réponse
        if (!preg_match('/\d+/', $reponse, $correspondances)) {
            return null;
        }
        $idSuggere = (int) $correspondances[0];

        // GARDE-FOU : doit appartenir à la liste fournie
        return isset($idsValides[$idSuggere]) ? $idSuggere : null;
    }
}
