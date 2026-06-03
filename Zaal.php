<?php
declare(strict_types=1);
class Zaal {
    readonly int $nummer;
    readonly int $aantalStoelen;
    readonly bool $isIMAX;

    function __construct(int $nummer, int $aantalStoelen, bool $isIMAX = false) {
        $this->nummer = $nummer;
        $this->aantalStoelen = $aantalStoelen;
        $this->isIMAX = $isIMAX;
    }
    public function getZaalnaam(): string {
        return ($this->isIMAX ? "IMAX" : "") . " Zaal {$this->nummer}";
    }
}
?>