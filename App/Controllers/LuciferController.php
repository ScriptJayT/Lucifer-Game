<?php namespace Lucifer\Controllers;

use \Twig\Loader\FilesystemLoader;
use \Twig\Environment;

use Lucifer\Http\ApiResponse;
use Lucifer\Entities\LuciferGameEntity;

class LuciferController {
    private LuciferGameEntity $game;
    private Environment $twig;

    public function __construct()
    {
        $this->game = new LuciferGameEntity();

        $loader = new FilesystemLoader("App/Views/");
        $this->twig = new Environment($loader, [
            "auto_reload" => true,
            "autoescape" => "html",
        ]);
    }

    public function view(): void
    {
        $template = $this->twig->load("game.html.twig");
        echo $template->render([
            "lucifers" => $this->game->getInitialCount(),
            "wins" => $this->game->getWins(),
            "allowedMoves" => join(",",$this->game->getAllowedMoves()),
            "smartBotThresholds" => $this->game->getSmartBotThresholds(),
            "asset" => "assets/images/matche.svg",
            "assetRoot" => "assets",
        ]);
    }
    public function api(array $_params): void
    {
        $response = new ApiResponse();

        $playerMove = abs($_params["take"] ?? 0);
        $lucifersLeft = abs($_params["lucifersLeft"] ?? $this->game->getInitialCount());
        $gameRound = abs($_params["gameRound"] ?? 0);
        if(!$this->game->isValidInput($playerMove, $lucifersLeft)) {
            $response
                ->addJson("msg", "Invalid data")
                ->send(500);
            return;
        }
        if(!$this->game->isValidPlayerMove($playerMove, $lucifersLeft)) {
            $response
                ->addJson("msg", "Illegal move")
                ->send();
            return;
        }

        $gameRound += 1;
        $lucifersLeft -= $playerMove;
        $playerWon = $lucifersLeft === 0;
        // skip pc if player won
        $pcTakes = $playerWon ? 0 : $this->game->pcMoves($lucifersLeft, true);
        $lucifersLeft -= $pcTakes;
        $gameStatus = $this->game->getStatus($playerWon, $lucifersLeft);
        if($gameStatus === "done") {
            if($playerWon) $this->game->recordWin();
            else $this->game->recordLoss();
            $response->addJson("winner", $playerWon ? "You" : "PC");
        }
        $response
            ->addJson("gameStatus", $gameStatus)
            ->addJson("gameRound", $gameRound)
            ->addJson("lucifersLeft", $lucifersLeft)
            ->addJson("previousPlayerMove", $playerMove)
            ->addJson("pcMove", $pcTakes)
            ->addJson("totalPlayerWins", $this->game->getWins())
            ->addJson("totalPCWins", $this->game->getLosses())
            ->send();
    }
}