<?php

namespace Tests\Feature;

use App\Mail\FacturaMail;
use App\Models\Cliente;
use App\Models\Empresa;
use App\Models\Factura;
use App\Models\User;
use App\Services\FacturaService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

/**
 * Envío de la factura al correo del cliente.
 */
class EnvioFacturaCorreoTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Sin correo registrado no se envía nada y el servicio devuelve false.
     */
    public function test_no_envia_si_el_cliente_no_tiene_correo(): void
    {
        Mail::fake();
        Empresa::factory()->create();

        $factura = $this->crearFactura(Cliente::factory()->create(['email' => null]));

        $resultado = app(FacturaService::class)->enviarPorCorreo($factura);

        $this->assertFalse($resultado);
        Mail::assertNothingQueued();
    }

    /**
     * Con correo registrado se envía FacturaMail al destinatario correcto.
     */
    public function test_envia_la_factura_al_correo_del_cliente(): void
    {
        Mail::fake();
        Empresa::factory()->create();

        $cliente = Cliente::factory()->create(['email' => 'cliente@example.com']);
        $factura = $this->crearFactura($cliente);

        $resultado = app(FacturaService::class)->enviarPorCorreo($factura);

        $this->assertTrue($resultado);
        Mail::assertQueued(
            FacturaMail::class,
            fn (FacturaMail $mail) => $mail->hasTo('cliente@example.com') && $mail->factura->is($factura)
        );
    }

    private function crearFactura(Cliente $cliente): Factura
    {
        return app(FacturaService::class)->crear([
            'cliente_id' => $cliente->id,
            'vendedor_id' => User::factory()->create()->id,
            'fecha_emision' => '2026-08-19',
            'descuento_porcentaje' => 0,
            'items' => [
                [
                    'descripcion' => 'Servicio',
                    'cantidad' => 1,
                    'precio_unitario' => 100,
                    'descuento_porcentaje' => 0,
                    'impuesto_porcentaje' => 7,
                    'impuesto_nombre' => 'ITBMS',
                ],
            ],
        ]);
    }
}
