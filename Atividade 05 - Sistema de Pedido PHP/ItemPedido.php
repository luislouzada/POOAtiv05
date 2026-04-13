<?php

declare(strict_types=1);
// ========== CLASSE PEDIDO (Associação e Agregação) ==========
class ItemPedido
{
    private int $numero;
    private DateTime $data;
    private Cliente $cliente; // Associação
    private array $itens = []; // Agregação

    public function __construct(int $numero, Cliente $cliente)
    {
        $this->numero = $numero;
        $this->data = new DateTime();
        $this->cliente = $cliente;
    }

    public function getNumero(): int
    {
        return $this->numero;
    }

    public function setNumero(int $numero): void
    {
        $this->numero = $numero;
    }

    public function getData(): DateTime
    {
        return $this->data;
    }

    public function getCliente(): Cliente
    {
        return $this->cliente;
    }

    // Dependência: método recebe ItemPedido como parâmetro
    public function adicionarItem(ItemPedido $item): void
    {
        $this->itens[] = $item; 
    }

    public function getItens(): array
    {
        return $this->itens;
    }

    public function getTotal(): float
    {
        $total = 0;
        foreach ($this->itens as $item) {
            $total += $item->getSubtotal();
        }
        return $total;
    }

    public function __toString(): string
    {
        $itensStr = "";
        foreach ($this->itens as $item) {
            $itensStr .= "  - {$item}\n";
        }
        return "Pedido #{$this->numero}\n" .
               "Data: {$this->data->format('d/m/Y H:i:s')}\n" .
               "{$this->cliente}\n" .
               "Itens:\n{$itensStr}" .
               "Total: R$ " . number_format($this->getTotal(), 2, ',', '.');
    }
}