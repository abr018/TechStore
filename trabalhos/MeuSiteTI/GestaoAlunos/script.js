// Obter os elementos do HTML
const listaAlunos = document.getElementById("listaAlunos");
const mensagem = document.getElementById("mensagem");

// Controlar se estamos a adicionar ou a editar um aluno
let modoEdicao = false;

// Função para listar todos os alunos
async function carregarAlunos() {

    try {

        // Enviar um pedido GET ao backend PHP
        const response = await fetch("getAlunos.php");

        // Verificar se o pedido foi bem-sucedido
        if (!response.ok) {
            throw new Error("Erro ao obter os alunos");
        }

        // Converter a resposta JSON num array JavaScript
        const alunos = await response.json();

        // Limpar a tabela antes de apresentar os dados
        listaAlunos.innerHTML = "";

        // Percorrer todos os alunos do array
        alunos.forEach(aluno => {

            // Criar uma linha da tabela
            const linha = document.createElement("tr");

            // Criar as células com os dados do aluno
            linha.insertCell().textContent = aluno.num;
            linha.insertCell().textContent = aluno.nome;
            linha.insertCell().textContent = aluno.turma;

            // Criar a célula dos botões de ação
            linha.insertCell().innerHTML = `
                <button class="btnEditar">Editar</button>
                <button class="btnEliminar">Eliminar</button>
            `;

            // Detetar o clique no botão Editar
linha.querySelector(".btnEditar").addEventListener("click", function () {

    // Preencher o formulário com os dados do aluno
    document.getElementById("num").value = aluno.num;
    document.getElementById("nome").value = aluno.nome;
    document.getElementById("turma").value = aluno.turma;

    // Bloquear a alteração do número do aluno
    document.getElementById("num").readOnly = true;

    // Ativar o modo de edição
    modoEdicao = true;

    // Alterar o texto do botão
    document.getElementById("btnGuardar").textContent =
        "Guardar alterações";

});

        // Detetar o clique no botão Eliminar
        linha.querySelector(".btnEliminar").addEventListener("click", function () {

            eliminarAluno(aluno.num, aluno.nome);

});

            // Adicionar a linha à tabela
            listaAlunos.appendChild(linha);

        });

    } catch (error) {

        // Apresentar uma mensagem caso ocorra um erro
        mensagem.textContent = "Erro ao carregar os alunos.";
        mensagem.style.color = "red";

        console.error(error);
    }
}

// Carregar os alunos quando a página é aberta
carregarAlunos();

// Obter o formulário do HTML
const formAluno = document.getElementById("formAluno");

// Executar quando o formulário é submetido
formAluno.addEventListener("submit", async function (event) {

    // Impedir que a página seja recarregada
    event.preventDefault();

    try {

        // Recolher os dados preenchidos no formulário
        const dados = new URLSearchParams(new FormData(formAluno));

        // Enviar os dados ao backend através do método POST
      // Escolher o ficheiro PHP conforme a operação
        const url = modoEdicao ? "editAluno.php" : "insertAluno.php";

        // Escolher o método HTTP conforme a operação
        const metodo = modoEdicao ? "PUT" : "POST";

        // Enviar os dados ao backend
        const response = await fetch(url, {
            method: metodo,
            body: dados
        });

        // Verificar se o pedido foi bem-sucedido
        if (!response.ok) {
            throw new Error("Erro no pedido POST");
        }

        // Converter a resposta do PHP em dados JavaScript
        const resultado = await response.json();

        // Verificar se o aluno foi registado
        if (resultado.success) {

    // Apresentar a mensagem conforme a operação
    mensagem.textContent = modoEdicao
        ? "Aluno editado com sucesso!"
        : "Aluno registado com sucesso!";

    mensagem.style.color = "green";

    // Limpar os campos do formulário
    formAluno.reset();

    // Desativar o modo de edição
    modoEdicao = false;

    // Desbloquear o número do aluno
    document.getElementById("num").readOnly = false;

    // Repor o texto original do botão
    document.getElementById("btnGuardar").textContent =
        "Adicionar aluno";

    // Atualizar a tabela
    await carregarAlunos();

        } else {

            mensagem.textContent = "Não foi possível registar o aluno.";
            mensagem.style.color = "red";

        }

    } catch (error) {

        // Apresentar uma mensagem caso ocorra um erro
        mensagem.textContent = "Erro ao registar o aluno.";
        mensagem.style.color = "red";

        console.error(error);
    }

});

// Função para eliminar um aluno
async function eliminarAluno(num, nome) {

    
    // Apresentar a janela de confirmação personalizada
const confirmar = await confirmarEliminacao(nome);

    // Cancelar a operação se o utilizador não confirmar
    if (!confirmar) {
        return;
    }

    try {

        // Preparar o número do aluno para enviar ao PHP
        const dados = new URLSearchParams({
            num: num
        });

        // Enviar um pedido DELETE ao backend
        const response = await fetch("deleteAlunos.php", {
            method: "DELETE",
            body: dados
        });

        // Verificar se o pedido foi bem-sucedido
        if (!response.ok) {
            throw new Error("Erro no pedido DELETE");
        }

        // Converter a resposta JSON
        const resultado = await response.json();

        // Verificar se o aluno foi eliminado
        if (resultado.success) {

            mensagem.textContent = "Aluno eliminado com sucesso!";
            mensagem.style.color = "green";

            // Limpar o formulário se estivermos a editar o aluno eliminado
            if (modoEdicao && document.getElementById("num").value === String(num)) {

                formAluno.reset();
                modoEdicao = false;

                document.getElementById("num").readOnly = false;
                document.getElementById("btnGuardar").textContent =
                    "Adicionar aluno";
            }

            // Atualizar a tabela de alunos
            await carregarAlunos();

        } else {

            mensagem.textContent = "Não foi possível eliminar o aluno.";
            mensagem.style.color = "red";

        }

    } catch (error) {

        // Tratar possíveis erros
        mensagem.textContent = "Erro ao eliminar o aluno.";
        mensagem.style.color = "red";

        console.error(error);
    }
}

// Função para apresentar a janela de confirmação
function confirmarEliminacao(nome) {

    // Obter os elementos da janela
    const modal = document.getElementById("modalEliminar");
    const texto = document.getElementById("textoEliminar");

    // Apresentar o nome do aluno
    texto.textContent =
        "Tem a certeza de que pretende eliminar o aluno " + nome + "?";

    // Limpar o resultado da confirmação anterior
    modal.returnValue = "";

    // Aguardar pela decisão do utilizador
    return new Promise(resolve => {

        // Verificar qual foi o botão escolhido
        modal.addEventListener("close", function () {

            resolve(modal.returnValue === "eliminar");

        }, { once: true });

        // Abrir a janela modal
        modal.showModal();

    });
}