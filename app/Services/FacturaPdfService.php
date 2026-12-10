<?php

namespace App\Services;

use App\Models\Empresa;
use App\Models\Factura;
use Spatie\Browsershot\Browsershot;

class FacturaPdfService
{
    /**
     * Renderiza la vista de factura en HTML.
     */
    public function renderizarHtml(Factura $factura, ?Empresa $empresa = null): string
    {
        $empresa = $empresa ?? Empresa::actual();
        $factura->loadMissing(['cliente', 'vendedor', 'items']);

        return view('factura-pdf', compact('factura', 'empresa'))->render();
    }

    /**
     * Genera el contenido binario del PDF utilizando Browsershot.
     */
    public function generarPdfBinario(Factura $factura, ?Empresa $empresa = null): string
    {
        $html = $this->renderizarHtml($factura, $empresa);

        $shot = Browsershot::html($html)
            ->noSandbox()
            ->format('A4')
            ->margins(0, 0, 0, 0)
            ->showBackground();

        // En Docker Puppeteer encuentra Chromium y Node solo. En local se
        // pueden indicar rutas explícitas desde el .env.
        if ($chrome = config('services.browsershot.chrome_path')) {
            $shot->setChromePath($chrome);
        }
        if ($node = config('services.browsershot.node_binary')) {
            $shot->setNodeBinary($node);
        }
        if ($npm = config('services.browsershot.npm_binary')) {
            $shot->setNpmBinary($npm);
        }

        return $shot->pdf();
    }
}
