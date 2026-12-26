<?php
class ChatController {
    private $debates;

    public function __construct($debateRepository) {
        $this->debates = $debateRepository;
    }

    public function show() {
        ResponseHelper::error('Non implementato', 501);
    }

    public function store() {
        ResponseHelper::error('Non implementato', 501);
    }

    public function destroy() {
        ResponseHelper::error('Non implementato', 501);
    }

    private function systemPrompt($tema, $posizione) {
        $sostituzione = $posizione == 'favore' ? "a favore" : "contro";
        return str_replace(
            ["{tema}", "{posizione}"],
            [$tema, $sostituzione],
            CHAT_SYSTEM_PROMPT
        );
    }

    public function sendMessage() {
        ResponseHelper::error('Non implementato', 501);
    }
}
