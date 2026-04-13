<?php
declare(strict_types=1);

// ========== MAIN - DEMONSTRAÇÃO DO SISTEMA ==========
echo "Sistema de Pedido PHP\n";
echo "========================\n\n";

// Criar clientes (Associação)
$Cliente1 = new Cliente("João Silva", "joao@email.com");
$Cliente2 = new Cliente("Maria Santos", "maria@email.com");

// Criar produtos
$produto1 = new Produto("Notebook", 2500.00);
$produto2 = new Produto("Mouse", 89.90);
$produto3 = new Produto("Teclado", 150.00);
$produto4 = new Produto("Monitor", 899.00);

// Criar pedido (Associação com Cliente)
$pedido1 = new Pedido(1001, $Cliente1);

// Adicionar itens ao pedido (Agregação)
// Dependência - método recebe ItemPedido como parâmetro
$itemPedido1 = new ItemPedido(1, $Produto1);
$itemPedido2 = new ItemPedido(2, $Produto2);
$itemPedido3 = new ItemPedido(1, $Produto3);

$pedido1->adicionarItem($ItemPedido1);
$pedido1->adicionarItem($ItemPedido2);
$pedido1->adicionarItem($ItemPedido3);

// Exibir informações dos pedidos
echo $pedido1 . "\n\n";
echo "------------------------\n\n";
echo $Pedido2 . "\n\n";

echo "========================\n";
echo "Demonstração de Getters e Setters:\n\n";

// Usar getters
echo "Cliente do pedido 1: " . $pedido1->getCliente()->getNome() . "\n";
echo "Número do pedido 1: " . $pedido1->getNumero() . "\n";
echo "Data do pedido 1: " . $pedido1->getData()->format('d/m/Y') . "\n";
echo "Quantidade de itens no pedido 1: " . count($pedido1->getItens()) . "\n";
echo "Total do pedido 1: R$ " . number_format($pedido1->getTotal(), 2, ',', '.') . "\n\n";

// Usar setters
$Cliente1->setEmail("joao.silva@novoemail.com");
echo "Email do cliente atualizado: " . $Cliente1->getEmail() . "\n";

$Produto1->setPreco(2300.00);
echo "Preço do produto atualizado: R$ " . number_format($Produto1->getPreco(), 2, ',', '.') . "\n";