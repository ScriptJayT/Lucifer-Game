<?php namespace Lucifer\Entities;

use Lucifer\Services\SessionService;

class LuciferGameEntity {
    private $smartBotLowerThreshold = 5;
    private $smartBotThreshold = 10;
    private $initialStickCount = 7;
    private $allowedMoves = [1,2];

    public function __construct()
    {
        $session = SessionService::getInstance();
        if(
            !$session->existsGlobal("luciferGame")
            || "array" !== gettype($session->get("luciferGame"))
        ) {
            $session->set("luciferGame", [ "wins" => 0, "losses" => 0 ]);
        }
    }

    public function getInitialCount(): int
    {
        return $this->initialStickCount;
    }
    public function getSmartBotThresholds(): array
    {
        return [
            "low" => $this->smartBotLowerThreshold,
            "high" => $this->smartBotThreshold
        ];
    }
    public function getAllowedMoves(): array
    {
        return $this->allowedMoves;
    }

    public function isValidInput($_playerMove, $_lucifersLeft)
    {
        return (
            is_numeric($_playerMove)
            && is_numeric($_lucifersLeft)
            && in_array($_playerMove, $this->allowedMoves)
            && $_lucifersLeft <= $this->initialStickCount
        );
    }
    public function isValidPlayerMove($_playerMove, $_lucifersLeft)
    {
        return ($_lucifersLeft - $_playerMove) >= 0;
    }

    private function takeToWin($_lucifersLeft): int
    {
        // winning algo n % 4 != 0 - https://algo.monster/liteproblems/292
        foreach($this->allowedMoves as $_move) {
            $tmpResult = $_lucifersLeft - $_move;
            if( ($tmpResult % 4) === 0 ) return $_move;
        }
        return $this->takeToLeaveUneven($_lucifersLeft);
    }
    private function takeToLeaveUneven($_lucifersLeft): int
    {
        $remainingIsEven = $_lucifersLeft % 2 === 0;
        return $remainingIsEven ? 1 : 2;
    }
    private function takeRandom(): int
    {
        $key = array_rand($this->allowedMoves);
        return $this->allowedMoves[$key];
    }
    public function pcMoves(int $_lucifersLeft, bool $_smartBot = false): int
    {
        // will always take for a win, if possible
        if( ($_lucifersLeft - 2) < 0) $pcShouldTake = 1;
        else if( ($_lucifersLeft - 2) == 0) $pcShouldTake = 2;
        else {
            if($_smartBot) {
                if($this->getWins() < $this->smartBotLowerThreshold) // less than x; take random
                    $pcShouldTake = $this->takeRandom();
                else if($this->getWins() < $this->smartBotThreshold) // tween x-y; leave uneven
                    $pcShouldTake = $this->takeToLeaveUneven($_lucifersLeft);
                else // more than y; destroy?
                    $pcShouldTake = $this->takeToWin($_lucifersLeft);
            } else {
                $pcShouldTake = $this->takeRandom();
            }
        }
        return $pcShouldTake;
    }
    /**
     * @return string "done" | "playing"
     */
    public function getStatus($_playerWon, $_lucifersLeft): string
    {
        return ($_playerWon || ($_lucifersLeft === 0)) ? "done" : "playing";
    }

    public function getWins(): int
    {
        $session = SessionService::getInstance();
        if(!$session->existsGlobal("luciferGame")) return 0;
        return $session->get("luciferGame.wins") ?? 0;
    }
    public function recordWin(): void
    {
        $session = SessionService::getInstance();
        $wins = $this->getWins();
        $wins += 1;
        $session->set("luciferGame.wins", $wins);
    }
    public function getLosses(): int
    {
        $session = SessionService::getInstance();
        if(!$session->existsGlobal("luciferGame")) return 0;
        return $session->get("luciferGame.losses") ?? 0;
    }
    public function recordLoss(): void
    {
        $session = SessionService::getInstance();
        $losses = $this->getLosses();
        $losses += 1;
        $session->set("luciferGame.losses", $losses);
    }
}