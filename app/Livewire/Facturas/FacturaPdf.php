<?php

namespace App\Livewire\Facturas;

use App\Models\Factura;
use App\Services\FacturaService;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.app')]
class FacturaPdf extends Component
{
    public Factura $factura;

    public function mount(Factura $factura)
    {
        $this->factura = $factura->load(['cliente', 'vendedor']);
    }

    public function enviarPorCorreo()
    {
        if (! $this->factura->cliente?->email) {
            $this->dispatch('toast', message: 'El cliente no tiene correo electrónico registrado.', type: 'error');

            return;
        }

        try {
            app(FacturaService::class)->enviarPorCorreo($this->factura);
        } catch (\Throwable $e) {
            report($e);
            $this->dispatch('toast', message: 'No se pudo enviar el correo. Revisa la configuración SMTP (MAIL_*) en el .env.', type: 'error');

            return;
        }

        $this->dispatch('toast', message: 'Factura programada para envío a '.$this->factura->cliente->email.'.', type: 'success');
    }

    public function render()
    {
        return view('livewire.facturas.factura-pdf');
    }
}
