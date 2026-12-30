<?php

// Classe responsável pela gestão de eventos
class EventModel
{
    public static $eventos = [];

    // Registar um evento
    public static function listen($evento, $callback): void
    {
        self::$eventos[$evento][] = $callback;
    }

    // Executar os callbacks associados ao evento
    public static function trigger($evento, $arguments = null): void
    {
        if (!isset(self::$eventos[$evento])) {
            return;
        }

        foreach (self::$eventos[$evento] as $callback) {

            if (is_array($arguments)) {
                call_user_func_array($callback, $arguments);
            } elseif ($arguments !== null) {
                call_user_func($callback, $arguments);
            } else {
                call_user_func($callback);
            }
        }
    }
}

// Classe principal
class Jogo
{
    public $Jogador;
    public $Montante;

    public static $total = 0;

    // Construtor da classe
    public function __construct($jogador, $montante)
    {
        $this->Jogador = $jogador;
        $this->Montante = $montante;

        self::$total++;
    }

    // Apresentar os dados do jogador
    public function ver(): void
    {
        echo htmlspecialchars($this->Jogador);
        echo " | Créditos: " . $this->Montante;
        echo " | Objetos: " . self::$total;
    }
}

// Classe derivada através de herança
class JogoDados extends Jogo
{
    public $eventos;
    public $Dados = [1, 2];

    // Construtor da classe derivada
    public function __construct($jogador, $montante)
    {
        parent::__construct($jogador, $montante);

        $this->Dados = [rand(1, 6), rand(1, 6)];
        $this->eventos = new EventModel();
    }

    // Apresentar os dados do jogador e dos dados
    public function ver(): void
    {
        parent::ver();

        echo " | Dados: ["
            . $this->Dados[0]
            . " | "
            . $this->Dados[1]
            . "]";
    }

    // Executar uma ronda da simulação
    public function jogar($aposta)
    {
        if ($this->Montante <= 0 || $aposta <= 0) {
            return null;
        }

        // Limitar os créditos ao montante disponível
        $aposta = min($aposta, $this->Montante);

        $this->Montante -= $aposta;

        // Gerar valores aleatórios
        $this->Dados = [rand(1, 6), rand(1, 6)];

        $saldoAnterior = $this->Montante;

        // Executar o evento quando os dados são iguais
        if ($this->Dados[0] === $this->Dados[1]) {

            $this->eventos::trigger(
                "oniguais",
                [$this, $aposta]
            );
        }

        // Guardar o resultado da ronda
        return [
            "dado1" => $this->Dados[0],
            "dado2" => $this->Dados[1],
            "creditos" => $aposta,
            "premio" => $this->Montante - $saldoAnterior,
            "saldo" => $this->Montante
        ];
    }
}

// Callback executado quando os dados são iguais
function OnIguais_Handler($sender, $aposta): void
{
    $premio = $sender->Dados[0] * 2 * $aposta;

    $sender->Montante += $premio;
}

// Configuração inicial da simulação
$saldoInicial = 1000;

$ze = new JogoDados("Zé Carioca", $saldoInicial);

// Registar o evento
$ze->eventos::listen(
    "oniguais",
    "OnIguais_Handler"
);

// Guardar os dados iniciais
$dadosIniciais = $ze->Dados;

// Histórico das rondas
$historico = [];

// Executar até dez rondas
for ($i = 1; $i <= 10; $i++) {

    $ronda = $ze->jogar(200);

    if ($ronda === null) {
        break;
    }

    $ronda["numero"] = $i;

    $historico[] = $ronda;
}

// Representação visual dos dados
$faces = [
    1 => "⚀",
    2 => "⚁",
    3 => "⚂",
    4 => "⚃",
    5 => "⚄",
    6 => "⚅"
];

?>

<!DOCTYPE html>
<html lang="pt-PT">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>TechStore - Programação Orientada a Objetos</title>

    <!-- Estilo geral do projeto -->
    <link rel="stylesheet" href="../estilos.css?v=2">

    <style>

        /* Painel de indicadores */
        .indicadores-jogo {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
            gap: 20px;
            margin: 30px 0;
        }

        /* Cartão individual */
        .indicador {
            background: #101114;
            border: 1px solid #35363c;
            border-radius: 15px;
            padding: 25px;
            text-align: center;
        }

        .indicador h3 {
            color: #a1a1aa;
            font-size: 15px;
        }

        .indicador strong {
            color: #6ee7b7;
            font-size: 27px;
        }

        /* Representação dos dados */
        .face-dado {
            color: #c4b5fd;
            font-size: 35px;
            padding: 5px;
        }

        /* Destaque do evento */
        .evento {
            color: #6ee7b7;
            font-weight: bold;
        }

        /* Painel do histórico */
        .historico {
            background: #101114;
            border: 1px solid #35363c;
            border-radius: 15px;
            padding: 25px;
            overflow-x: auto;
        }

        /* Informação técnica */
        .nota {
            color: #a1a1aa;
            font-size: 14px;
            text-align: center;
            margin-top: 25px;
        }

        /* Botão para repetir a demonstração */
        .btn-simular {
            display: block;
            width: fit-content;
            margin: 30px auto;
            padding: 15px 25px;
            border-radius: 10px;
            background: #6ee7b7;
            color: #101114;
            text-decoration: none;
            font-weight: bold;
            transition: 0.2s;
        }

        .btn-simular:hover {
            background: #a7f3d0;
        }

    </style>
</head>

<body>

    <div id="container">

        <h1>Programação Orientada a Objetos em PHP</h1>

        <!-- Menu de navegação -->
        <nav>
            <a href="../index.html">Voltar ao MeuSiteTI</a>
            <a href="Alfa.php">Introdução ao PHP</a>
            <a href="Bravo.php">Fundamentos PHP</a>
            <a href="Charlie.php">Arrays PHP</a>
            <a href="Delta.php">Operações PHP</a>
            <a href="Eco.php">Arrays Associativos</a>
            <a href="Form.php">Formulário PHP</a>
            <a href="Jogo.php" aria-current="page">POO PHP</a>
        </nav>

        <h2>Simulação de Dados</h2>

        <p class="texto">
            Demonstração académica de classes, herança,
            eventos e callbacks através de números aleatórios.
        </p>

        <!-- Indicadores da simulação -->
        <div class="indicadores-jogo">

            <div class="indicador">
                <h3>Jogador</h3>
                <strong><?= htmlspecialchars($ze->Jogador) ?></strong>
            </div>

            <div class="indicador">
                <h3>Créditos iniciais</h3>
                <strong><?= $saldoInicial ?></strong>
            </div>

            <div class="indicador">
                <h3>Rondas executadas</h3>
                <strong><?= count($historico) ?></strong>
            </div>

            <div class="indicador">
                <h3>Créditos finais</h3>
                <strong><?= $ze->Montante ?></strong>
            </div>

        </div>

        <!-- Histórico das rondas -->
        <section class="historico">

            <h2>Histórico da execução</h2>

            <table>

                <thead>
                    <tr>
                        <th>Ronda</th>
                        <th>Dados</th>
                        <th>Créditos usados</th>
                        <th>Evento</th>
                        <th>Créditos recebidos</th>
                        <th>Saldo</th>
                    </tr>
                </thead>

                <tbody>

                    <?php foreach ($historico as $ronda): ?>

                        <tr>

                            <td><?= $ronda["numero"] ?></td>

                            <td>
                                <span class="face-dado">
                                    <?= $faces[$ronda["dado1"]] ?>
                                </span>

                                <span class="face-dado">
                                    <?= $faces[$ronda["dado2"]] ?>
                                </span>
                            </td>

                            <td><?= $ronda["creditos"] ?></td>

                            <td>
                                <?php if ($ronda["premio"] > 0): ?>

                                    <span class="evento">oniguais</span>

                                <?php else: ?>

                                    Sem evento

                                <?php endif; ?>
                            </td>

                            <td><?= $ronda["premio"] ?></td>

                            <td><?= $ronda["saldo"] ?></td>

                        </tr>

                    <?php endforeach; ?>

                </tbody>

            </table>

        </section>

        <!-- Informação sobre o objeto -->
        <p class="nota">
            Objetos instanciados: <?= Jogo::$total ?>
            |
            Dados iniciais:
            <?= implode(" - ", $dadosIniciais) ?>
        </p>

        <a href="Jogo.php" class="btn-simular">
            Repetir simulação
        </a>

        <p class="nota">
            Simulação exclusivamente académica, com créditos
            fictícios e sem valor monetário.
        </p>

    </div>

</body>

</html>