<?php

namespace Ffhs\FfhsUtils\Filament\Components;

use Filament\Infolists\Components\TextEntry;

class PrioritizeEntry extends TextEntry
{
    /**
     * Verarbeitet die priorisierten Antworten und formatiert sie entsprechend
     */
    public function formatPrioritizedState(?array $answer, $stateList, string $translatedSelect): static
    {
        if (!is_array($answer)) {
            $answer = [];
        }

        $cleanedAnswers = [];
        foreach ($answer as $key => $value) {
            if (is_null($value) || !str_contains($key, 'prioritized_')) {
                continue;
            }

            $selectId = str_replace('prioritized_', '', $key);
            $name = $stateList->toArray()[$value] ?? '';
            $selectedIdNormalized = ((int)($selectId) + 1);
            $cleanedAnswers[$selectId] = $selectedIdNormalized . '. ' . $translatedSelect . ': ' . $name;
        }

        ksort($cleanedAnswers, SORT_NUMERIC);

        return $this->state($cleanedAnswers);
    }

    /**
     * Setzt eine benutzerdefinierte Badge-Farbe für priorisierte Einträge
     */
    public function prioritizedBadgeColor(string $color = 'primary'): static
    {
        return $this
            ->badge(true)
            ->color($color);
    }

    /**
     * Aktiviert/deaktiviert die Zeilentrennung für die Anzeige
     */
    public function withLineBreaks(bool $condition = true): static
    {
        return $condition ? $this->listWithLineBreaks() : $this;
    }

    protected function setUp(): void
    {
        parent::setUp();

        // Standardkonfiguration für priorisierte Einträge
        $this->listWithLineBreaks()
            ->columnSpanFull()
            ->inlineLabel()
            ->badge();
    }


}
