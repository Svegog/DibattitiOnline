<?php
class ChatController {
    private $debates;

    public function __construct($debateRepository) {
        $this->debates = $debateRepository;
    }

    public function show() {
        if (!isset($_SESSION["utente"])) {
            ResponseHelper::error('Devi effettuare il login', 401);
            return;
        }
        ResponseHelper::json($_SESSION['chat'] ?? null);
    }

    public function store() {
        if (!isset($_SESSION["utente"])) {
            ResponseHelper::error('Devi effettuare il login', 401);
            return;
        }
        
        $data = json_decode(file_get_contents('php://input'), true);
        ResponseHelper::json($_SESSION['chat'], 201);
    }

    public function destroy() {
        if (!isset($_SESSION["utente"])) {
            ResponseHelper::error('Devi effettuare il login', 401);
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
        ResponseHelper::error('Non implementato', 501);
    }
}
