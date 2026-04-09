<?php
require_once __DIR__ . '/../../includes/funcoes.php';
redirect_if_not_logged();

require_once __DIR__ . '/../../includes/validacoes.php';

if (!in_array($_SERVER['REQUEST_METHOD'], ['GET', 'POST'])) {
    header('Location: ' . BASE_URL . '/public/login.php');
    exit;
}

$idClientEncrypted = $_GET['id_cliente'] ?? null;
$idClient = aes_decrypt($idClientEncrypted);

if (!$idClient || !is_numeric($idClient)) {
    header('Location: ' . BASE_URL . '/private/views/clientes/lista.php');
    exit;
}

$erros = [];
$erro_sistema = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $novoNome     = $_POST['nome']           ?? '';
    $novoEmail    = $_POST['email_cliente']  ?? '';
    $novaMorada   = $_POST['morada_cliente'] ?? '';
    $novoTelefone = $_POST['tel_cliente']    ?? '';

    $erros = array_merge(
        validar_nome($novoNome),
        validar_email($novoEmail),
        validar_morada($novaMorada),
        validar_telefone($novoTelefone)
    );

    if (empty($erros)) {
        try {
            $ligacao = new PDO(
                "mysql:host=" . MYSQL_HOST . ";dbname=" . MYSQL_DATABASE . ";charset=utf8",
                MYSQL_USERNAME,
                MYSQL_PASSWORD
            );
            $ligacao->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

            $stmt = $ligacao->prepare("
                UPDATE clientes
                SET nome     = :nome,
                    email    = :email,
                    morada   = :morada,
                    telefone = :telefone
                WHERE id = :id
            ");
            $stmt->bindParam(':nome',     $novoNome,     PDO::PARAM_STR);
            $stmt->bindParam(':email',    $novoEmail,    PDO::PARAM_STR);
            $stmt->bindParam(':morada',   $novaMorada,   PDO::PARAM_STR);
            $stmt->bindParam(':telefone', $novoTelefone, PDO::PARAM_STR);
            $stmt->bindParam(':id',       $idClient,     PDO::PARAM_INT);
            $stmt->execute();

            header('Location: lista.php');
            exit;
        } catch (PDOException $err) {
            $erro_sistema = "Erro ao atualizar os dados: " . $err->getMessage();
        }

        $ligacao = null;
    }
}

$cliente = null;
try {
    $ligacao = new PDO(
        "mysql:host=" . MYSQL_HOST . ";dbname=" . MYSQL_DATABASE . ";charset=utf8",
        MYSQL_USERNAME,
        MYSQL_PASSWORD
    );
    $ligacao->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $stmt = $ligacao->prepare("SELECT * FROM clientes WHERE id = :id");
    $stmt->bindParam(':id', $idClient, PDO::PARAM_INT);
    $stmt->execute();
    $cliente = $stmt->fetch(PDO::FETCH_OBJ);

    if (!$cliente) {
        header('Location: ' . BASE_URL . '/private/views/clientes/lista.php');
        exit;
    }
} catch (PDOException $err) {
    $erro_sistema = "Erro na ligação à base de dados.";
    $cliente = null;
}

$ligacao = null;
?>

<?php include '../../includes/header.php'; ?>
<?php include '../../includes/nav.php'; ?>

<div class="container-fluid">
    <div class="row">

        <?php include '../../includes/sidebar.php'; ?>

        <main class="col-md-9 col-lg-10 p-4">

            <div class="d-flex justify-content-center mt-4">
                <div class="card w-100 shadow rounded" style="max-width: 1200px;">
                    <div class="card-body">

                        <h2 class="mb-4">
                            <strong>
                                <i class="fa-solid fa-pen-to-square me-2"></i> Atualização de Dados CLIENTES
                            </strong>
                        </h2>

                        <hr>

                        <?php if (!empty($erros)): ?>
                            <div class="alert alert-danger" role="alert">
                                <strong>Foram encontrados os seguintes erros:</strong>
                                <ul class="mb-0">
                                    <?php foreach ($erros as $erro): ?>
                                        <li><?= htmlspecialchars($erro) ?></li>
                                    <?php endforeach; ?>
                                </ul>
                            </div>
                        <?php endif; ?>

                        <?php if (!empty($erro_sistema)): ?>
                            <div class="alert alert-danger" role="alert">
                                <strong>Erro:</strong>
                                <p><?= htmlspecialchars($erro_sistema) ?></p>
                            </div>
                        <?php endif; ?>

                        <?php if ($cliente): ?>

                            <form action="editar.php?id_cliente=<?= $idClientEncrypted ?>" method="post" novalidate>

                                <div class="row mb-3">
                                    <div class="col-12">
                                        <label for="texto_nome" class="form-label">Nome Completo</label>
                                        <input type="text" class="form-control" id="texto_nome" name="nome"
                                            value="<?= htmlspecialchars($_POST['nome'] ?? $cliente->nome) ?>" required>
                                    </div>
                                </div>

                                <div class="row mb-3">
                                    <div class="col-12">
                                        <label for="texto_endereco" class="form-label">Morada <small>(NºPorta, Andar)</small></label>
                                        <input type="text" class="form-control" id="texto_endereco" name="morada_cliente"
                                            value="<?= htmlspecialchars($_POST['morada_cliente'] ?? $cliente->morada) ?>">
                                    </div>
                                </div>

                                <div class="row mb-3">
                                    <div class="col-md-2">
                                        <label for="texto_cp" class="form-label">Código Postal</label>
                                        <input type="text" class="form-control" id="texto_cp" name="cp_cliente"
                                            value="<?= htmlspecialchars($_POST['cp_cliente'] ?? '') ?>">
                                    </div>
                                    <div class="col-md-3">
                                        <label for="texto_cidade" class="form-label">Cidade</label>
                                        <input type="text" class="form-control" id="texto_cidade" name="cid_cliente"
                                            value="<?= htmlspecialchars($_POST['cid_cliente'] ?? $cliente->cidade) ?>" required>
                                    </div>
                                    <div class="col-md-3">
                                        <label for="texto_cliente" class="form-label">Telefone</label>
                                        <input type="text" class="form-control" id="texto_cliente" name="tel_cliente"
                                            value="<?= htmlspecialchars($_POST['tel_cliente'] ?? $cliente->telefone) ?>" required>
                                    </div>
                                    <div class="col-md-4">
                                        <label for="texto_email" class="form-label">Email</label>
                                        <input type="email" class="form-control" id="texto_email" name="email_cliente"
                                            value="<?= htmlspecialchars($_POST['email_cliente'] ?? $cliente->email) ?>" required>
                                    </div>
                                </div>

                                <div class="row mb-3">
                                    <div class="col-md-4">
                                        <label class="form-label d-block">Sexo</label>
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" type="radio" name="radio_gender" id="radio_m" value="m"
                                                <?= $cliente->sexo == 'm' ? 'checked' : '' ?>>
                                            <label class="form-check-label" for="radio_m">Masculino</label>
                                        </div>
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" type="radio" name="radio_gender" id="radio_f" value="f"
                                                <?= $cliente->sexo == 'f' ? 'checked' : '' ?>>
                                            <label class="form-check-label" for="radio_f">Feminino</label>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <label for="data_nasc" class="form-label">Data de nascimento</label>
                                        <input type="text" class="form-control" id="data_nasc" name="dnasc_cliente"
                                            value="<?= date('Y-m-d', strtotime($cliente->data_nascimento)) ?>" required>
                                    </div>
                                </div>

                                <div class="row mb-3">
                                    <div class="col-md-4">
                                        <label for="texto_estcivil" class="form-label">Estado Civil</label>
                                        <select name="estaciv_cliente" id="texto_estcivil" class="form-select">
                                            <option value="">Escolha uma opção</option>
                                            <option value="solt">Solteiro</option>
                                            <option value="casd">Casado</option>
                                            <option value="ufat">União de Facto</option>
                                        </select>
                                    </div>
                                    <div class="col-md-4">
                                        <label for="texto_SSaude" class="form-label">Sistema de Saúde</label>
                                        <input type="text" class="form-control" id="texto_SSaude" name="campo_opcao"
                                            list="sistemasaude"
                                            value="<?= htmlspecialchars($cliente->sistema_saude) ?>">
                                        <datalist id="sistemasaude">
                                            <option value="SNS">
                                            <option value="ADSE">
                                            <option value="SMAS">
                                            <option value="CTT">
                                            <option value="PSP">
                                        </datalist>
                                    </div>
                                    <div class="col-md-4">
                                        <label for="profissao" class="form-label">Profissão</label>
                                        <input type="text" class="form-control" id="profissao" name="profissao_cliente"
                                            value="<?= htmlspecialchars($_POST['profissao_cliente'] ?? '') ?>">
                                    </div>
                                </div>

                                <div class="mt-3 d-flex justify-content-end">
                                    <a href="lista.php" class="btn btn-secondary me-2">
                                        <i class="fa-solid fa-xmark me-1"></i> Cancelar
                                    </a>
                                    <button type="submit" class="btn btn-warning">
                                        <i class="fa-regular fa-floppy-disk me-1"></i> Guardar
                                    </button>
                                </div>

                            </form>

                        <?php endif; ?>

                    </div>
                </div>
            </div>

        </main>

    </div>
</div>

<script>
    flatpickr("#data_nasc", {
        dateFormat: "Y-m-d"
    });
</script>

<?php include '../../includes/footer.php'; ?>