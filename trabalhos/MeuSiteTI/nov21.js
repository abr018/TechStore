class Jogo {
    constructor(jogador, montante) {
        this.Jogador = jogador;
        this.Montante = montante;
    }

    ver() {
        console.log(`${this.Jogador} Montante:${this.Montante}`);
    }
}

class JogoDados extends Jogo {
    constructor(jogador, montante) {
        super(jogador, montante);
        this.Dados = [2, 3];
    }

    jogar(aposta) {
        if (this.Montante >= aposta) {
            this.Montante -= aposta;
        } else if (this.Montante > 0) {
            aposta = this.Montante;
            this.Montante = 0;
        } else {
            aposta = 0;
        }

        if (aposta > 0) {
            this.Dados[0] = Math.floor(Math.random() * 6) + 1;
            this.Dados[1] = Math.floor(Math.random() * 6) + 1;

            if (this.Dados[0] === this.Dados[1]) {
                this.oniguais(this, aposta);
            }

            console.log(
                `O ${this.Jogador} rolou os dados [ ${this.Dados[0]} | ${this.Dados[1]} ] Montante:${this.Montante}`
            );
        }
    }

    oniguais(Sender, Aposta) {
        const meuevento = new CustomEvent("oniguais", {
            detail: { sender: Sender, aposta: Aposta },
            bubbles: true,
            cancelable: true
        });

        document.dispatchEvent(meuevento);
    }
}

// Cliente
document.addEventListener("oniguais", (evt) => {
    let premio = evt.detail.sender.Dados[0] * 2 * evt.detail.aposta;
    evt.detail.sender.Montante += premio;

    console.log(
        `Parabéns ${evt.detail.sender.Jogador} ganhou ${premio}`
    );
});

const ze = new JogoDados("Zé da Batota", 3000);

const faces = ["⚀", "⚁", "⚂", "⚃", "⚄", "⚅"];

const botao = document.getElementById("jogar");

botao.addEventListener("click", () => {

    const aposta = Number(document.getElementById("aposta").value);
    const resultado = document.getElementById("resultado");

    if (!Number.isInteger(aposta) || aposta <= 0) {
        resultado.textContent = "Introduz uma aposta válida!";
        return;
    }

    if (aposta > ze.Montante) {
        resultado.textContent = "Saldo insuficiente!";
        return;
    }

    ze.jogar(aposta);

    document.getElementById("dado1").textContent =
        faces[ze.Dados[0] - 1];

    document.getElementById("dado2").textContent =
        faces[ze.Dados[1] - 1];

    document.getElementById("montante").textContent =
        ze.Montante;

    if (ze.Dados[0] === ze.Dados[1]) {
        const premio = ze.Dados[0] * 2 * aposta;
        resultado.textContent = `Parabéns! Ganhaste ${premio} créditos!`;
    } else {
        resultado.textContent = `Perdeste ${aposta} créditos!`;
    }
});