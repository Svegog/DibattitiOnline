<?php
class ChatController {
    private $debates;

    public function __construct($debateRepository) {
        $this->debates = $debateRepository;
    }

    public function show() {
        if (!AccessHelper::requireLogin()) {
            return;
        }
        ResponseHelper::json($_SESSION['chat'] ?? null);
    }

    public function store() {
        if (!AccessHelper::requireLogin()) {
            return;
        }
        
        $data = json_decode(file_get_contents('php://input'), true);

        $posizione = $data['posizione'] ?? null;
        if (!in_array($posizione, ['favore', 'contro'], true)) {
            ResponseHelper::error('Posizione non valida', 400);
            return;
        }
        $tema = $data['tema'] ?? null;
        $dibattito = $data['dibattito'] ?? null;
        if (($tema !== null && $dibattito !== null) || ($tema === null && $dibattito === null)) {
            ResponseHelper::error('Dati inviati errati', 400);
            return;
        } else if ($tema !== null) {
            // uso di mb_strlen perchè multibyte, conta i caratteri e non i singoli 
            // byte che nelle lettere accentate darebbe errore
            if (!is_string($tema) || trim($tema) === '' || 
                mb_strlen($tema) < 10 || mb_strlen($tema) > 255) {
                ResponseHelper::error('Tema errato o non presente', 400);
                return;
            }
            $tema = trim($tema);
            if (mb_strlen($tema) < 10) {
                ResponseHelper::error('Spazi inattesi nel tema', 400);
                return;
            }
        } else {
            if (!is_int($dibattito)) {
                ResponseHelper::error('Dibattito non è un numero intero', 400);
                return;
            }
            $idUtente = $_SESSION['idUtente']['idutente'];
            $datiDibattito = $this->debates->getById($dibattito, $idUtente);
            if ($datiDibattito === null) {
                ResponseHelper::error('Dibattito non presente', 404);
                return;
            }
            if ($datiDibattito['schieramento'] === null && $datiDibattito['idorganizzatore'] !== $idUtente) {
                ResponseHelper::error('Utente non iscritto al dibattito o non proprietario', 403);
                return;
            }
            $tema = $datiDibattito['titolodibattito'];
        }
        $_SESSION['chat'] = [
            'tema' => $tema,
            'posizione' => $posizione,
            'messaggi' => []
        ];
        ResponseHelper::json($_SESSION['chat'], 201);
    }

    public function destroy() {
        if (!AccessHelper::requireLogin()) {
            return;
        }
        unset($_SESSION['chat']);
        http_response_code(204);
    }

    private function systemPrompt($tema, $posizione) {
        $sostituzione = $posizione == 'favore' ? "a favore" : "contro";
        return str_replace(
            ["{tema}", "{posizione}"],
            [$tema, $sostituzione],
            CHAT_SYSTEM_PROMPT
        );
    }

    private function callOpenRouter($messaggi) {
        $curl = curl_init(OPENROUTER_URL);

        curl_setopt($curl, CURLOPT_POST, true);
        curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($curl, CURLOPT_TIMEOUT, 10);
        curl_setopt($curl, CURLOPT_HTTPHEADER, [
            'Authorization: Bearer ' . OPENROUTER_API_KEY,
            'Content-Type: application/json'
        ]);
        curl_setopt($curl, CURLOPT_POSTFIELDS, json_encode([
            'model'    => OPENROUTER_MODEL,
            'messages' => $messaggi
        ]));

        $risposta = curl_exec($curl);
        $codice = curl_getinfo($curl, CURLINFO_HTTP_CODE);

        if ($risposta === false || $codice !== 200) {
            return null;
        }

        $json = json_decode($risposta, true);
        return $json['choices'][0]['message']['content'] ?? null;
    } // realizzata con ricerca online e aiuto AI

    public function sendMessage() {
        if (!AccessHelper::requireLogin()) {
            return;
        }
        if (!isset($_SESSION['chat'])) {
            ResponseHelper::error('Nessuna chat aperta trovata', 409);
            return;
        }

        $data = json_decode(file_get_contents('php://input'), true);
        $testo = $data['testo'] ?? null;
        if (!is_string($testo) || trim($testo) === '' || mb_strlen($testo) > 1000) {
            ResponseHelper::error('Testo della chat non valido', 400);
            return;
        }
        $testo = trim($testo);
        $chat = $_SESSION['chat'];
        $domanda = [['role' => 'system', 'content' => $this->systemPrompt($chat['tema'], $chat['posizione'])]];
        foreach ($chat['messaggi'] as $messaggio) {
            $domanda[] = ['role' => $messaggio['ruolo'], 'content' => $messaggio['testo']];
        }
        $domanda[] = ['role' => 'user', 'content' => $testo];
        $risposta = $this->callOpenRouter($domanda);
        if ($risposta === null) {
            ResponseHelper::error('Errore OpenRouter', 502);
            return;
        }
        $_SESSION['chat']['messaggi'][] = ['ruolo' => 'user', 'testo' => $testo];
        $_SESSION['chat']['messaggi'][] = ['ruolo' => 'assistant', 'testo' => $risposta];
        ResponseHelper::json(['ruolo' => 'assistant', 'testo' => $risposta]);
    }
}
