<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Services\WatermarkFpdi;

class EbookController extends Controller
{
    /**
     * Muestra la página "Mi Ebook" con información del ebook y botón de descarga.
     */
    public function index()
    {
        $user = Auth::user();

        return view('ebooks.mi-ebook', [
            'user' => $user,
            'ebook' => [
                'title'       => 'Magnesio: Duerme Mejor Sin Fármacos',
                'description' => 'Aprende los secretos del magnesio para mejorar tu calidad de sueño de forma natural.',
                'author'      => 'Dr. Aldo Ferrer',
                'pages'       => 'Varia',
                'version'     => '1.0',
                'updated_at'  => date('Y-m-d'),
            ],
        ]);
    }

    /**
     * Genera y descarga el PDF personalizado con watermark del usuario usando un PDF existente.
     */
    public function download()
    {
        $user = Auth::user();
        
        // Ruta al PDF original proporcionada por el usuario
        $sourcePdfPath = 'c:\laragon\www\gigitals\Magnesio_Duerme_Mejor_Sin_Farmacos_DrAldoFerrer.pdf';

        if (!file_exists($sourcePdfPath)) {
            abort(404, 'El archivo PDF original no se encuentra en la ruta especificada.');
        }

        $pdf = new WatermarkFpdi();
        $pageCount = $pdf->setSourceFile($sourcePdfPath);

        // Configuración de fuentes y colores
        // FPDF usa fuentes core como Arial o Helvetica
        $email = $user->email;
        $watermarkText = 'Uso personal - ' . $email;
        
        for ($pageNo = 1; $pageNo <= $pageCount; $pageNo++) {
            // Importar página
            $templateId = $pdf->importPage($pageNo);
            
            // Obtener el tamaño de la página importada
            $size = $pdf->getTemplateSize($templateId);
            
            // Añadir plano (A4, adaptando orientation a width/height)
            $orientation = $size['width'] > $size['height'] ? 'L' : 'P';
            $pdf->AddPage($orientation, [$size['width'], $size['height']]);
            $pdf->useTemplate($templateId);
            
            // ----------------------------------------------------
            // LA MARCA DE AGUA DIAGONAL HA SIDO DESACTIVADA A PETICIÓN
            // ----------------------------------------------------
            // (Si alguna vez quieres volver a ponerla, el código estaba aquí)

            // ----------------------------------------------------
            // 1. PIE DE PÁGINA CON EMAIL (Parte inferior)
            // ----------------------------------------------------
            $pdf->SetFont('Arial', '', 10);
            $pdf->SetTextColor(80, 80, 80);
            
            $footerY = $size['height'] - 10;
            
            $footerText = iconv('UTF-8', 'windows-1252', "Documento generado exclusivamente para $email - Prohibida su redistribución");
            $pdf->SetXY(0, $footerY);
            $pdf->Cell($size['width'], 10, $footerText, 0, 0, 'C');
        }

        $filename = 'Magnesio_' . str_replace(['@', '.'], ['-', '-'], $user->email) . '.pdf';

        // Enviar al navegador sin guardar en disco
        $pdf->Output('I', $filename);
        exit;
    }
}
