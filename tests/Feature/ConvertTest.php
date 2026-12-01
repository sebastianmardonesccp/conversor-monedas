<?php

namespace Tests\Feature;

use Tests\TestCase;

class ConvertTest extends TestCase
{
    public function test_exchange_rate(): void
    {
        $this->getJson('/api/exchange-rate')
            ->assertStatus(200)
            ->assertJson(['success' => true, 'exchange_rate' => 950]);
    }

    public function test_conversiones_validas(): void
    {
        $casos = [
            [19000, 20],
            [1000, 1.05],
            [950, 1],
        ];

        foreach ($casos as [$clp, $usd]) {
            $this->postJson('/api/convert', ['amount' => $clp])
                ->assertStatus(200)
                ->assertJson([
                    'success' => true,
                    'amount_clp' => $clp,
                    'amount_usd' => $usd,
                    'exchange_rate' => 950,
                ]);
        }
    }

    public function test_montos_invalidos(): void
    {
        $casos = [
            [0, 'El monto debe ser mayor a cero.'],
            [-5000, 'El monto debe ser mayor a cero.'],
            ['hola', 'El monto debe ser numérico.'],
            [1500.50, 'El monto debe ser un número entero de pesos chilenos.'],
            [100000001, 'El monto no puede superar los $100.000.000 CLP.'],
        ];

        foreach ($casos as [$monto, $mensaje]) {
            $this->postJson('/api/convert', ['amount' => $monto])
                ->assertStatus(422)
                ->assertExactJson(['success' => false, 'message' => $mensaje]);
        }
    }

    public function test_campo_ausente(): void
    {
        $this->postJson('/api/convert', [])
            ->assertStatus(422)
            ->assertExactJson(['success' => false, 'message' => 'El monto es obligatorio.']);
    }
}
