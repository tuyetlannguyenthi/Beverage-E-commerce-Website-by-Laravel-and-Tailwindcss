<?php

namespace App\Services\Chatbot;

use Illuminate\Support\Facades\File;

class PolicyRagService
{
    private array $chunks = [];

    public function search(string $query, int $limit = 3): array
    {
        $this->loadChunks();

        if (empty($this->chunks)) {
            return [];
        }

        $queryTokens = $this->tokenize($query);
        $scored = [];

        foreach ($this->chunks as $chunk) {
            $score = $this->scoreChunk($queryTokens, $chunk['tokens'], $chunk['text'], $query);
            if ($score > 0) {
                $scored[] = ['score' => $score, 'text' => $chunk['text'], 'source' => $chunk['source']];
            }
        }

        usort($scored, fn ($a, $b) => $b['score'] <=> $a['score']);

        return array_slice($scored, 0, $limit);
    }

    public function buildContext(string $query): string
    {
        $results = $this->search($query, 3);

        if (empty($results)) {
            return '';
        }

        $lines = ["=== CHÍNH SÁCH / FAQ (RAG) ==="];
        foreach ($results as $item) {
            $lines[] = "[Nguồn: {$item['source']}]";
            $lines[] = trim($item['text']);
            $lines[] = '---';
        }

        return implode("\n", $lines);
    }

    private function loadChunks(): void
    {
        if (!empty($this->chunks)) {
            return;
        }

        $path = config('chatbot.policies_path');
        if (!File::isDirectory($path)) {
            return;
        }

        foreach (File::files($path) as $file) {
            if ($file->getExtension() !== 'md') {
                continue;
            }

            $content = File::get($file->getPathname());
            $source = $file->getFilenameWithoutExtension();

            foreach ($this->splitIntoChunks($content) as $chunkText) {
                $this->chunks[] = [
                    'source' => $source,
                    'text' => $chunkText,
                    'tokens' => $this->tokenize($chunkText),
                ];
            }
        }
    }

    private function splitIntoChunks(string $content): array
    {
        $sections = preg_split('/\n(?=##\s)/u', trim($content)) ?: [];
        $chunks = [];

        foreach ($sections as $section) {
            $section = trim($section);
            if ($section === '') {
                continue;
            }

            if (mb_strlen($section) <= 600) {
                $chunks[] = $section;
                continue;
            }

            $paragraphs = preg_split('/\n{2,}/u', $section) ?: [];
            $buffer = '';
            foreach ($paragraphs as $paragraph) {
                if (mb_strlen($buffer . $paragraph) > 500 && $buffer !== '') {
                    $chunks[] = trim($buffer);
                    $buffer = $paragraph;
                } else {
                    $buffer .= ($buffer === '' ? '' : "\n\n") . $paragraph;
                }
            }
            if ($buffer !== '') {
                $chunks[] = trim($buffer);
            }
        }

        return $chunks;
    }

    private function tokenize(string $text): array
    {
        $text = mb_strtolower($text);
        $text = preg_replace('/[^\p{L}\p{N}\s]/u', ' ', $text) ?? $text;
        $parts = preg_split('/\s+/u', trim($text)) ?: [];

        $stopWords = ['của', 'cua', 'và', 'va', 'là', 'la', 'có', 'co', 'cho', 'với', 'voi', 'được', 'duoc', 'trong', 'khi', 'nếu', 'neu', 'theo', 'từ', 'tu', 'một', 'mot', 'các', 'cac'];

        return array_values(array_filter($parts, fn ($w) => mb_strlen($w) > 1 && !in_array($w, $stopWords, true)));
    }

    private function scoreChunk(array $queryTokens, array $chunkTokens, string $chunkText, string $rawQuery): float
    {
        if (empty($queryTokens)) {
            return 0;
        }

        $overlap = count(array_intersect($queryTokens, $chunkTokens));
        $score = $overlap / max(count($queryTokens), 1);

        $rawLower = mb_strtolower($rawQuery);
        $chunkLower = mb_strtolower($chunkText);

        $boostTerms = ['đổi trả', 'doi tra', 'giao hàng', 'giao hang', 'cod', 'ship', 'hotline', 'hoàn tiền', 'hoan tien', 'mua hàng', 'mua hang'];
        foreach ($boostTerms as $term) {
            if (mb_strpos($rawLower, $term) !== false && mb_strpos($chunkLower, $term) !== false) {
                $score += 2;
            }
        }

        return $score;
    }
}
