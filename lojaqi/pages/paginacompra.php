<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" href="../logo2.png" type="image/x-icon">
    <title>Formulário de Dados de Compra</title>
    <link rel="stylesheet" href="../css/estilo.css">
    <style>
        /* Use site theme variables where possible */
        body {
            font-family: Arial, sans-serif;
            background: var(--cor-fundo, #212121);
            color: var(--cor-secundaria, #f5eadd);
            padding: 40px 20px;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
        }
        .container {
            background: rgba(255,255,255,0.03);
            border: 1px solid rgba(255,255,255,0.06);
            padding: 28px;
            border-radius: 8px;
            width: 100%;
            max-width: 720px;
            box-shadow: 0 6px 18px rgba(0,0,0,0.5);
        }
        h1 { margin: 0 0 16px 0; color: var(--cor-secundaria); }
        .form-group { margin-bottom: 12px; }
        label { display:block; margin-bottom:6px; font-weight:600; color:var(--cor-secundaria); }
        input[type="text"],
        input[type="number"],
        input[type="email"],
        select, textarea {
            width:100%;
            padding:8px 10px;
            border:1px solid rgba(255,255,255,0.08);
            border-radius:4px;
            box-sizing: border-box;
            font-size:14px;
            background: rgba(0,0,0,0.35);
            color: var(--cor-secundaria);
        }
        .half-width { display:flex; gap:12px; }
        .half-width > div { flex:1 }
        .btn-submit {
            display:inline-block;
            background: var(--cor-primaria, #a91a1a);
            color: #fff;
            padding: 10px 16px;
            border-radius:6px;
            border:none;
            cursor:pointer;
            font-weight:600;
        }
        .btn-back {
            display:inline-block;
            background: transparent;
            color: var(--cor-secundaria);
            padding: 10px 12px;
            border-radius:6px;
            border:1px solid rgba(255,255,255,0.08);
            margin-right:8px;
            text-decoration:none;
        }
        .btn-submit:hover { opacity:0.95 }
        .small-note { font-size:13px; color:rgba(245,234,221,0.8); margin-top:8px }
    </style>
</head>
<body>

    <div class="container">
        <h1>Finalizar Compra</h1>

        <form action="#" method="POST">
            <div class="form-group">
                <label for="nome">Nome completo</label>
                <input id="nome" name="nome" required type="text" placeholder="Seu nome">
            </div>

            <div class="half-width">
                <div class="form-group">
                    <label for="email">E-mail</label>
                    <input id="email" name="email" required type="email" placeholder="seu@exemplo.com">
                </div>
                <div class="form-group">
                    <label for="telefone">Telefone</label>
                    <input id="telefone" name="telefone" type="text" placeholder="(00) 90000-0000">
                </div>
            </div>

            <div class="form-group">
                <label for="endereco">Endereço</label>
                <input id="endereco" name="endereco" type="text" placeholder="Rua, número, complemento">
            </div>

            <div class="half-width">
                <div class="form-group">
                    <label for="cidade">Cidade</label>
                    <input id="cidade" name="cidade" type="text">
                </div>
                <div class="form-group">
                    <label for="cep">CEP</label>
                    <input id="cep" name="cep" type="text">
                </div>
            </div>

            <div class="form-group">
                <label for="observacoes">Observações (opcional)</label>
                <textarea id="observacoes" name="observacoes" rows="3" placeholder="Observações sobre entrega, montagem, etc."></textarea>
            </div>

            <div style="text-align:right;margin-top:14px">
                <a class="btn-back" href="cart.php">&larr; Voltar ao carrinho</a>
                <button type="submit" class="btn-submit">Enviar pedido</button>
            </div>
            <p class="small-note">Após o envio, você receberá um e-mail de confirmação.</p>
        </form>
    </div>

</body>
</html>