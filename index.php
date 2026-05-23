<?php

$host = "localhost";
$porta = "5432";
$database = "formularios_com_sql";
$usuario = "postgres";
$senha = "postgres";

$dsn = "pgsql:host=$host;port=$porta;dbname=$database";
$conexao = new PDO($dsn, $usuario, $senha);

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST['cadastrarLivro'])) {
        $titulo = $_POST['titulo'];
        $autor = $_POST['autor'];
        $isbn = $_POST['isbn'];

        if (!empty($titulo) && !empty($autor) && !empty($isbn)) {
            $insertLivros = "INSERT INTO livro(titulo, autor, isbn) VALUES (?, ?, ?)";
            $stmt = $conexao->prepare($insertLivros);
            $stmt->execute([$titulo, $autor, $isbn]);
        }
    }

    if (isset($_POST['registrarVeiculo'])) {
        $placa = $_POST['placa'];
        $modelo = $_POST['modelo'];
        $marca = $_POST['marca'];

        if (!empty($placa) && !empty($modelo) && !empty($marca)) {
            $insertVeiculos = "INSERT INTO veiculo(placa, modelo, marca) VALUES (?, ?, ?)";
            $stmt = $conexao->prepare($insertVeiculos);
            $stmt->execute([$placa, $modelo, $marca]);
        }
    }

    if (isset($_POST['listarPaciente'])) {
        $nmcompleto = $_POST['nmcompleto'];
        $numprontuario = $_POST['numprontuario'];
        $tiposanguineo = $_POST['tiposanguineo'];

        if (!empty($nmcompleto) && !empty($numprontuario) && !empty($tiposanguineo)) {
            $insertPacientes = "INSERT INTO paciente(nmcompleto, numprontuario, tiposanguineo) VALUES (?, ?, ?)";
            $stmt = $conexao->prepare($insertPacientes);
            $stmt->execute([$nmcompleto, $numprontuario, $tiposanguineo]);
        }
    }

    if (isset($_POST['listarEvento'])) {
        $nmevento = $_POST['nmevento'];
        $dtevento = $_POST['dtevento'];
        $localevento = $_POST['localevento'];

        if (!empty($nmevento) && !empty($dtevento) && !empty($localevento)) {
            $insertEventos = "INSERT INTO evento(nmevento, dtevento, localevento) VALUES (?, ?, ?)";
            $stmt = $conexao->prepare($insertEventos);
            $stmt->execute([$nmevento, $dtevento, $localevento]);
        }
    }

    if (isset($_POST['listarCurso'])) {
        $nmcurso = $_POST['nmcurso'];
        $cargahoraria = $_POST['cargahoraria'];
        $categoria = $_POST['categoria'];

        if (!empty($nmcurso) && !empty($cargahoraria) && !empty($categoria)) {
            $insertCursos = "INSERT INTO curso(nmcurso, cargahoraria, categoria) VALUES (?, ?, ?)";
            $stmt = $conexao->prepare($insertCursos);
            $stmt->execute([$nmcurso, $cargahoraria, $categoria]);
        }
    }
}

$selectLivros = "SELECT * FROM livro";
$listaLivros = $conexao->query($selectLivros);
$livros = $listaLivros->fetchAll(PDO::FETCH_ASSOC);

$selectVeiculos = "SELECT * FROM veiculo";
$listaVeiculos = $conexao->query($selectVeiculos);
$veiculos = $listaVeiculos->fetchAll(PDO::FETCH_ASSOC);

$selectPacientes = "SELECT * FROM paciente";
$listaPacientes = $conexao->query($selectPacientes);
$pacientes = $listaPacientes->fetchAll(PDO::FETCH_ASSOC);

$selectEventos = "SELECT * FROM evento";
$listaEventos = $conexao->query($selectEventos);
$eventos = $listaEventos->fetchAll(PDO::FETCH_ASSOC);

$selectCursos = "SELECT * FROM curso";
$listaCursos = $conexao->query($selectCursos);
$cursos = $listaCursos->fetchAll(PDO::FETCH_ASSOC);

?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="styles.css">
    <title>Formulários com Banco de Dados SQL</title>
</head>

<body>
    <header class="cabecalho">
        <h1>Formulários com Banco de Dados SQL</h1>
    </header>

    <section class="secoes">
        <h2>Cadastro de Livros</h2>
        <form method="post" action="">
            <div class="campos">
                <label>Título do Livro</label>
                <input type="text" name="titulo" maxlength="150">
                <label>Autor</label>
                <input type="text" name="autor" maxlength="150">
                <label>ISBN</label>
                <input type="text" name="isbn" placeholder="Ex.: XXX-XX-XXXXX-XX-X" maxlength="17">
            </div>
            <p>Antes de cadastrar, veja se todos os campos estão preenchidos</p>
            <button type="submit" name="cadastrarLivro">Cadastrar novo livro</button>
        </form>

        <hr>

        <h2>Livros Cadastrados</h2>
        <table>
            <tr>
                <th>Título do Livro</th>
                <th>Autor</th>
                <th>ISBN</th>
            </tr>
            <?php foreach ($livros as $livro): ?>
                <tr>
                    <td><?= $livro['titulo'] ?></td>
                    <td><?= $livro['autor'] ?></td>
                    <td><?= $livro['isbn'] ?></td>
                </tr>
            <?php endforeach; ?>
        </table>
    </section>

    <section class="secoes">
        <h2>Registro de Veículos</h2>
        <form method="post" action="">
            <div class="campos">
                <label>Placa do Veículo</label>
                <input type="text" name="placa" placeholder="Ex.: XXXXXXX" maxlength="7">
                <label>Modelo</label>
                <input type="text" name="modelo" maxlength="150">
                <label>Marca</label>
                <input type="text" name="marca" maxlength="150">
            </div>
            <p>Antes de registrar, veja se todos os campos estão preenchidos</p>
            <button type="submit" name="registrarVeiculo">Registrar novo veículo</button>
        </form>

        <hr>

        <h2>Veículos Registrados</h2>
        <table>
            <tr>
                <th>Placa</th>
                <th>Modelo</th>
                <th>Marca</th>
            </tr>
            <?php foreach ($veiculos as $veiculo): ?>
                <tr>
                    <td><?= $veiculo['placa'] ?></td>
                    <td><?= $veiculo['modelo'] ?></td>
                    <td><?= $veiculo['marca'] ?></td>
                </tr>
            <?php endforeach; ?>
        </table>
    </section>

    <section class="secoes">
        <h2>Listagem de Pacientes</h2>
        <form method="post" action="">
            <div class="campos">
                <label>Nome Completo</label>
                <input type="text" name="nmcompleto" maxlength="150">
                <label>Número do Prontuário</label>
                <input type="number" name="numprontuario">
                <label>Tipo Sanguíneo</label>
                <input type="text" name="tiposanguineo" maxlength="3">
            </div>
            <p>Antes de listar, veja se todos os campos estão preenchidos</p>
            <button type="submit" name="listarPaciente">Listar novo paciente</button>
        </form>

        <hr>

        <h2>Pacientes Listados</h2>
        <table>
            <tr>
                <th>Nome Completo</th>
                <th>Número do Prontuário</th>
                <th>Tipo Sanguíneo</th>
            </tr>
            <?php foreach ($pacientes as $paciente): ?>
                <tr>
                    <td><?= $paciente['nmcompleto'] ?></td>
                    <td><?= $paciente['numprontuario'] ?></td>
                    <td><?= $paciente['tiposanguineo'] ?></td>
                </tr>
            <?php endforeach; ?>
        </table>
    </section>

    <section class="secoes">
        <h2>Listagem de Eventos</h2>
        <form method="post" action="">
            <div class="campos">
                <label>Nome do Evento</label>
                <input type="text" name="nmevento" maxlength="150">
                <label>Data</label>
                <input type="date" name="dtevento">
                <label>Local</label>
                <input type="text" name="localevento" maxlength="150">
            </div>
            <p>Antes de listar, veja se todos os campos estão preenchidos</p>
            <button type="submit" name="listarEvento">Listar novo evento</button>
        </form>

        <hr>

        <h2>Eventos Listados</h2>
        <table>
            <tr>
                <th>Nome do Evento</th>
                <th>Data</th>
                <th>Local</th>
            </tr>
            <?php foreach ($eventos as $evento): ?>
                <tr>
                    <td><?= $evento['nmevento'] ?></td>
                    <td><?= $evento['dtevento'] ?></td>
                    <td><?= $evento['localevento'] ?></td>
                </tr>
            <?php endforeach; ?>
        </table>
    </section>

    <section class="secoes">
        <h2>Listagem de Cursos</h2>
        <form method="post" action="">
            <div class="campos">
                <label>Nome do Curso</label>
                <input type="text" name="nmcurso" maxlength="150">
                <label>Carga Horária (Em horas)</label>
                <input type="number" name="cargahoraria">
                <label>Categoria</label>
                <input type="text" name="categoria" maxlength="150" placeholder="Ex.: Programação, Design, Negócios">
            </div>
            <p>Antes de listar, veja se todos os campos estão preenchidos</p>
            <button type="submit" name="listarCurso">Listar novo curso</button>
        </form>

        <hr>

        <h2>Cursos Listados</h2>
        <table>
            <tr>
                <th>Nome do Curso</th>
                <th>Carga Horária (Em horas)</th>
                <th>Categoria</th>
            </tr>
            <?php foreach ($cursos as $curso): ?>
                <tr>
                    <td><?= $curso['nmcurso'] ?></td>
                    <td><?= $curso['cargahoraria'] ?></td>
                    <td><?= $curso['categoria'] ?></td>
                </tr>
            <?php endforeach; ?>
        </table>
    </section>

    <footer class="rodape">
        <p>Créditos: Guilherme Luvison Freitas.</p>
        <div class="circulo">
            <a href="https://github.com/GuiLuvison37510">
                <img src="images/icone_github.png" />
            </a>
        </div>
        </div>
    </footer>
</body>

</html>