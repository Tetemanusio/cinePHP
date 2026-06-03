<?php
declare(strict_types=1);
class Ticket {
    readonly Voorstelling $voorstelling;
    readonly string $naam;
    readonly int $ticketnummer;

    function __construct(string $naam, Voorstelling $voorstelling, int $ticketnummer) {
        $this->naam = $naam;
        $this->voorstelling = $voorstelling;
        $this->ticketnummer = $ticketnummer;
    }
    public function getPrijs(): float {
        return $this->voorstelling->ticketprijs;
    }
    public function getBevestiging(): string {
        return "Ticket #{$this->ticketnummer} | {$this->voorstelling->film->titel} | {$this->voorstelling->zaal->getZaalnaam()} | {$this->voorstelling->datum} {$this->voorstelling->tijd} | €" . number_format((float)$this->getPrijs(), 2, '.', '') . " | Op naam van: {$this->naam}";
    }
}
?>