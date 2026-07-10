<?php

namespace App\Services\Chatbot;

class ConversationMemory
{
    private const SESSION_KEY = 'chatbot.history';

    public function getHistory(): array
    {
        return session(self::SESSION_KEY, []);
    }

    public function append(string $role, string $content): void
    {
        $history = $this->getHistory();
        $history[] = ['role' => $role, 'content' => $content];

        $maxTurns = (int) config('chatbot.memory.max_turns', 6);
        if (count($history) > $maxTurns) {
            $history = array_slice($history, -$maxTurns);
        }

        session([self::SESSION_KEY => $history]);
    }

    public function getMessagesForApi(): array
    {
        return $this->getHistory();
    }

    public function clear(): void
    {
        session()->forget(self::SESSION_KEY);
    }
}
