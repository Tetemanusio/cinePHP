<?php
declare(strict_types=1);
class Film {
    readonly string $titel;
    readonly string $regisseur;
    readonly int $duurInMinuten;
    readonly int $leeftijdsgrens;

    function __construct(string $titel, string $regisseur, int $duurInMinuten, int $leeftijdsgrens = 0) {
        $this->titel = $titel;
        $this->regisseur = $regisseur;
        $this->duurInMinuten = $duurInMinuten;
        $this->leeftijdsgrens = $leeftijdsgrens;
    }
    public function getDuurAlsString(): string {
        $uren = floor($this->duurInMinuten / 60);
        $minuten = $this->duurInMinuten % 60;
        if ($uren === 0) {
            return "{$minuten} minuten";
        } else if ($minuten === 1) {
            return "{$uren} uur en {$minuten} minuut";
        }
        return "{$uren} uur en {$minuten} minuten";
    }
    public function isGeschiktVoor(int $leeftijd): bool {
        return $leeftijd >= $this->leeftijdsgrens;
    }
    public function getSamenvatting(): string {
        return "{$this->titel} (regisseur: {$this->regisseur}) | {$this->duurInMinuten} | Leeftijd: {$this->leeftijdsgrens}+";
    }
}
?>