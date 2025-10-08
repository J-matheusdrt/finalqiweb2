<?php
session_start();
require_once __DIR__ . '/../src/models/Product.php';
require_once __DIR__ . '/../src/models/Cart.php';
require_once __DIR__ . '/../src/models/CartItem.php';

$productModel = new Product();
$stmt = $productModel->read();
$products = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Ensure session cart exists
$cartModel = new Cart();
$cartItemModel = new CartItem();
$cart_id = $_SESSION['cart_id'] ?? null;
if (!$cart_id) {
    $cart_id = $cartModel->create(null);
    $_SESSION['cart_id'] = $cart_id;
}

// Auto-add by product id
if (isset($_GET['add'])) {
    $prodId = (int) $_GET['add'];
    $prod = $productModel->find($prodId);
    if ($prod) {
        $res = $cartItemModel->add($cart_id, $prod['id'], 1, $prod['price']);
        if ($res === 'updated') {
            $_SESSION['flash_message'] = 'Quantidade atualizada';
        } elseif ($res === 'inserted') {
            $_SESSION['flash_message'] = 'Produto adicionado ao carrinho';
        }
    }
    header('Location: cart.php');
    exit;
}

// Auto-add by image path (if product pages provide image rather than id)
if (isset($_GET['add_image'])) {
    $img = $_GET['add_image'];
    $prod = $productModel->findByImage($img);
    if ($prod) {
        $res = $cartItemModel->add($cart_id, $prod['id'], 1, $prod['price']);
        if ($res === 'updated') {
            $_SESSION['flash_message'] = 'Quantidade atualizada';
        } elseif ($res === 'inserted') {
            $_SESSION['flash_message'] = 'Produto adicionado ao carrinho';
        }
    }
    header('Location: cart.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Carrinho — Taeky Móveis</title>
    <link rel="shortcut icon" href="imagens/logo2.png" type="image/x-icon">
    <link rel="stylesheet" href="../css/estilo.css">
    <link rel="stylesheet" href="../css/form-style.css">
    <style>
        .produtos-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(220px,1fr)); gap: 1rem; }
        .card-produto { padding: 0.5rem; background: var(--cor-secundaria); color: var(--cor-acento); border-radius:8px; }
        .card-produto img { width:100%; height:140px; object-fit:cover; border-radius:6px; }
        .cart-panel { margin-top: 2rem; background:#fff;padding:1rem;border-radius:8px;color:#111 }
        .cart-table { width:100%; border-collapse: collapse; }
        .cart-table th, .cart-table td { padding:8px; border-bottom:1px solid #eee; }
        .cart-actions button { margin-right:6px }
    </style>
</head>
<body>
    <?php include 'header.php'; ?>

    <main style="max-width:1100px;margin:2rem auto;padding:0 1rem;">
        <h1 class="text-center">Produtos</h1>

        <!--<section class="produtos-grid">
            <?php foreach($products as $p): ?>
                <div class="card-produto">
                    <img src="../<?php echo htmlspecialchars($p['image_url'] ?? 'imagem/banheiro1.png'); ?>" alt="<?php echo htmlspecialchars($p['name']); ?>">
                    <h3><?php echo htmlspecialchars($p['name']); ?></h3>
                    <p><?php echo htmlspecialchars($p['description']); ?></p>
                    <p class="preco">R$ <?php echo number_format($p['price'], 2, ',', '.'); ?></p>
                    <button class="btn-comprar" onclick="adicionarCarrinho(<?php echo $p['id']; ?>)">Adicionar ao carrinho</button>
                </div> 
            <?php endforeach; ?>
        </section>-->

        <section class="cart-panel">
            <h2>Seu Carrinho</h2>
                <div id="mensagem" style="margin-bottom:12px;">
                    <?php if (!empty($_SESSION['flash_message'])): ?>
                        <div class="alert alert-success"><?php echo htmlspecialchars($_SESSION['flash_message']); unset($_SESSION['flash_message']); ?></div>
                    <?php endif; ?>
                </div>
            <table class="cart-table" id="cart-table">
                <thead>
                    <tr>
                        <th>Produto</th>
                        <th>Preço</th>
                        <th>Quantidade</th>
                        <th>Subtotal</th>
                        <th>Ações</th>
                    </tr>
                </thead>
                <tbody id="cart-body">
                    <tr><td colspan="5">Carregando...</td></tr>
                </tbody>
            </table>
            <div style="margin-top:12px;text-align:right;">
                <button class="btn-submit" onclick="location.href='paginacompra.php'">Finalizar Compra</button>
            </div>
        </section>
    </main>

    <?php include 'footer.php'; ?>

    <script>
    const api = '../api/cart.php';

    async function carregarCarrinho() {
        const res = await fetch(api + '?action=items');
        const data = await res.json();
        const body = document.getElementById('cart-body');
        body.innerHTML = '';
        if (!data.success) {
            body.innerHTML = '<tr><td colspan="5">Erro ao carregar o carrinho</td></tr>';
            return;
        }
        const items = data.items;
        if (items.length === 0) {
            body.innerHTML = '<tr><td colspan="5">Seu carrinho está vazio.</td></tr>';
            return;
        }
        let total = 0;
        items.forEach(item => {
            const subtotal = parseFloat(item.price) * parseInt(item.quantity);
            total += subtotal;
            const tr = document.createElement('tr');
            tr.innerHTML = `
                <td>${item.name}</td>
                <td>R$ ${parseFloat(item.price).toFixed(2).replace('.',',')}</td>
                <td><input type="number" min="1" value="${item.quantity}" id="q_${item.id}" style="width:70px"></td>
                <td>R$ ${subtotal.toFixed(2).replace('.',',')}</td>
                <td class="cart-actions">
                    <button onclick="atualizarItem(${item.id})">Atualizar</button>
                    <button onclick="removerItem(${item.id})">Remover</button>
                </td>
            `;
            body.appendChild(tr);
        });
        const trTotal = document.createElement('tr');
        trTotal.innerHTML = `<td colspan="3" style="text-align:right;font-weight:bold">Total:</td><td colspan="2">R$ ${total.toFixed(2).replace('.',',')}</td>`;
        body.appendChild(trTotal);
    }

    async function adicionarCarrinho(productId) {
        try {
            const res = await fetch(api + '?action=add', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ product_id: productId, quantity: 1 })
            });
            const data = await res.json();
            if (data.success) {
                const msg = data.message || (data.action === 'updated' ? 'Quantidade atualizada' : 'Produto adicionado ao carrinho');
                mostrarMensagem(msg, true);
                carregarCarrinho();
            } else {
                mostrarMensagem('Erro: ' + (data.error || 'não foi possível adicionar'), false);
            }
        } catch (e) {
            mostrarMensagem('Erro de rede', false);
        }
    }

    async function atualizarItem(id) {
        const q = document.getElementById('q_' + id).value;
        const body = `id=${encodeURIComponent(id)}&quantity=${encodeURIComponent(q)}`;
        const res = await fetch(api + '?action=update', { method: 'PUT', headers: {'Content-Type':'application/x-www-form-urlencoded'}, body });
        const data = await res.json();
        if (data.success) {
            mostrarMensagem('Quantidade atualizada', true);
            carregarCarrinho();
        } else {
            mostrarMensagem('Erro ao atualizar', false);
        }
    }

    async function removerItem(id) {
        const body = `id=${encodeURIComponent(id)}`;
        const res = await fetch(api + '?action=delete', { method: 'DELETE', headers: {'Content-Type':'application/x-www-form-urlencoded'}, body });
        const data = await res.json();
        if (data.success) {
            mostrarMensagem('Item removido', true);
            carregarCarrinho();
        } else {
            mostrarMensagem('Erro ao remover', false);
        }
    }

    function mostrarMensagem(msg, ok=true) {
        const el = document.getElementById('mensagem');
        el.innerHTML = `<div class="alert ${ok? 'alert-success':'alert-danger'}">${msg}</div>`;
        setTimeout(()=> el.innerHTML = '', 3000);
    }

    // inicializa
    carregarCarrinho();
    </script>
</body>
</html>
