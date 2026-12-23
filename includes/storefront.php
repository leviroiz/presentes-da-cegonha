<?php

declare(strict_types=1);

require_once dirname(__DIR__) . '/config/database.php';

/**
 * Foto de cada produto, pelo id. Fica no código porque as fotos são arquivos
 * versionados em produtos/ e o painel administrativo não envia imagem.
 * Produto sem foto aparece com a logo.
 */
const PRODUCT_PHOTOS = [
    1 => 'produtos/kit3meias.webp',
    2 => 'produtos/kit3meiasf.webp',
    3 => 'produtos/sapato_baby_feminino.jpg',
    4 => 'produtos/urso1.jpg',
    5 => 'produtos/mamadeira.jpg',
    6 => 'produtos/carrinhodebebe.jpg',
    7 => 'produtos/camisaF.jpg',
    8 => 'produtos/urso2.jpg',
    9 => 'produtos/camisaM.jpg',
    10 => 'produtos/berco.jpg',
    11 => 'produtos/sapato_baby_feminino.png',
    12 => 'produtos/mamadeiramenina.png',
];

function storefront_products(): array
{
    return db()->query(
        'SELECT id_produto, nome, preco FROM tb_produtos ORDER BY id_produto'
    )->fetch_all(MYSQLI_ASSOC);
}

/** O id do produto é acrescentado ao final de $buyUrl. */
function render_product_cards(array $products, string $buyUrl): void
{
    foreach (array_chunk($products, 4) as $row): ?>
    <div id="org2" class="row container">
      <?php foreach ($row as $product): ?>
      <div id="produto2" class="card">
        <div id="borda" class="col s12 m7 14">
          <div class="card-image">
            <img src="./<?php echo e(PRODUCT_PHOTOS[$product['id_produto']] ?? 'img/logosite.png'); ?>" alt="" class="responsive-img materialboxed" style="height: 200px; width: 200px;">
          </div>

          <div class="card-content">
            <span class="card-title"><?php echo e($product['nome']); ?></span>
            <p id="preços">R$ <?php echo e(number_format((float) $product['preco'], 2, ',', '.')); ?></p>
          </div>

          <div class="card-content">
            <a href="<?php echo e($buyUrl . $product['id_produto']); ?>" class="btn indigo lighten-3">Comprar</a>
          </div>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
    <?php endforeach;
}
