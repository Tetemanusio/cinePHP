<?php
declare(strict_types=1);
class Voorstelling {
    readonly Film $film;
    readonly Zaal $zaal;
    readonly string $datum;
    readonly string $tijd;
    readonly float $ticketprijs;
    private array $tickets = [];


    function __construct(Film $film, Zaal $zaal, string $datum, string $tijd, float $ticketprijs) {
        $this->film = $film;
        $this->zaal = $zaal;
        $this->datum = $datum;
        $this->tijd = $tijd;
        $this->ticketprijs = $ticketprijs;
    }
    public function verkoopTicket(string $naam): Ticket {
        if (count($this->tickets) < $this->zaal->aantalStoelen) {
            $this->tickets[] = $naam;
            return new Ticket($naam, $this, count($this->tickets) + 1);
        } else {
            throw new Exception("Geen stoelen meer beschikbaar");
        }
    }
    public function getResterendePlaatsen(): int {
        return $this->zaal->aantalStoelen - count($this->tickets);
    }
    public function isVol(): bool {
        return count($this->tickets) >= $this->zaal->aantalStoelen;
    }
    public function getInkomsten(): float {
        return count($this->tickets) * $this->ticketprijs;
    }
    public function getTicketAantal(): int {
        return count($this->tickets);
    }
}
