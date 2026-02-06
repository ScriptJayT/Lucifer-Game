// custom elements based on: https://www.youtube.com/watch?v=b_x3kzapvcI&t=182s;
import { wait } from "./helpers/time.js";
import { GameActions } from "./game/actions.js";
import { GameVisuals } from "./game/visuals.js";
import { ScrollingHistory } from "./game/history.js";

// -- GAME-FIELD

class LuciferGame extends HTMLElement {
    #endpoint;
    #start_count;
    #allowed_moves;
    #lucifer_asset;
    #serverRes;
    #action_menu;
    #visuals;
    #output;

    constructor() {
        super();
        this.#action_menu = new GameActions();
        this.#visuals = new GameVisuals();
        this.#output = new ScrollingHistory();
        this.append(
            this.#action_menu,
            this.#visuals, this.#output,
        );
    }
    connectedCallback() {
        const start_count = this.getAttribute("start-count");
        const endpoint = this.getAttribute("endpoint");
        const lucifer_asset = this.getAttribute("lucifer-asset");
        const allowed_moves = this.getAttribute("allowed-moves");
        if(!start_count || !endpoint || !lucifer_asset || !allowed_moves) {
            console.error("Invalid attributes for lucifer game");
            return;
        }
        this.#start_count = start_count;
        this.#endpoint = `${endpoint}`;
        this.#lucifer_asset = lucifer_asset;
        this.#allowed_moves = allowed_moves.split(",")
            .map(_move => parseInt(_move.trim()))
            .filter(_move => !isNaN(_move));
        this.removeAttribute("start-count");
        this.removeAttribute("endpoint");
        this.removeAttribute("lucifer-asset");
        this.removeAttribute("allowed-moves");
        this.#initGame();
    }
    async #initGame() {
        console.log("Lucifer Game Present");
        console.log("--");
        this.#action_menu.clear();
        this.#visuals.clear();
        this.#output.clear();
        this.#allowed_moves.forEach(_move => {
            this.#action_menu.add_btn(`Take ${_move}`, () => this.#execute_move_take(_move))
        });
        this.#visuals.set_asset(this.#lucifer_asset).add(this.#start_count);
        await this.#reset_game(false);
    }

    #disable_btns() { this.#action_menu.disable("button"); }
    #enable_btns() { this.#action_menu.enable("button"); }

    #show_player_move() {
        this.#output.add_line(`You took ${this.#serverRes.previousPlayerMove}`);
        this.#visuals.hideAsset(this.#serverRes.previousPlayerMove);
    }
    #show_pc_move() {
        this.#output.add_line(`PC took ${this.#serverRes.pcMove} (${this.#serverRes.lucifersLeft} sticks left)`);
        if(this.#serverRes.pcMove <= 0) return;
        this.#visuals.hideAsset(this.#serverRes.pcMove);
    }
    #show_winner() {
        if(!this.#serverRes.winner) {
            this.#output.add_line(`Something went wrong: unclear winner`);
            return;
        }
        this.#output.add_line(`=> ${this.#serverRes.winner} won`);
        if(this.#serverRes.winner.toLowerCase() === "pc")
            this.#output.add_line(`You've lost *${this.#serverRes.totalPCWins}* times this session. Better luck next time!`);
        else
            this.#output.add_line(`You've won **${this.#serverRes.totalPlayerWins}** times this session. Keep going!`);
    }

    #build_data_to_send(_count) {
        const data = [{ "take": _count }];
        if(this.#serverRes && this.#serverRes.gameRound) {
            data.push(
                { "gameRound": this.#serverRes.gameRound },
                { "lucifersLeft": this.#serverRes.lucifersLeft },
            );
        }
        return data;
    }
    async #connect(_data = []) {
        const form_data = new FormData();
        form_data.append("method", "api");
        _data.forEach((_obj) => {
            const k = Object.keys(_obj);
            const v = Object.values(_obj);
            if( k.length !== 1 && v.length !== 1) return;
            form_data.append(k[0], v[0]);
        });
        try {
            const send = await fetch(this.#endpoint, {
                method: "POST",
                body: form_data,
            });
            if(send.status !== 200 || !send.ok) throw "something went reaching the app";
            if(send.redirected) throw "something went deeply wrong";
            return await send.json();
        } catch (error) {
            console.warn("Fetch failed in Lucifer Game");
            console.log(error);
            return null;
        }
    }

    async #execute_move_take(_count) {
        this.#disable_btns();
        const data_to_send = this.#build_data_to_send(_count);
        const response = await this.#connect(data_to_send);
        if(!response) {
            this.#output.add_line(`> Server: something went wrong; try again`);
            this.#enable_btns();
            return;
        }
        if(response.msg) {
            this.#output.add_line(`> Server: ${response.msg}`);
            this.#enable_btns();
            return;
        }
        this.#serverRes = response;
        this.#output.add_line(`--- Round: ${this.#serverRes.gameRound} ---`);
        this.#show_player_move();
        await wait(0.75);
        this.#show_pc_move();
        await wait(0.3);
        if(this.#serverRes.gameStatus !== "done") {
            // Continue the game
            this.#enable_btns();
            return;
        }
        // Game finished
        this.#show_winner();
        await wait(2);
        this.#output.add_line(`=> Resetting the game`);
        await this.#reset_game();
        this.#enable_btns();
    }
    async #reset_game(_wait = true) {
        this.#serverRes = null;
        this.#visuals.showAllAssets();
        if(_wait) await wait(0.75);
        this.#output.clear();
        if(_wait) await wait(1);
        this.#output.add_line("=== Welcome: click a button to start the game ===", false);
    }
}

customElements.define("game-field", LuciferGame);