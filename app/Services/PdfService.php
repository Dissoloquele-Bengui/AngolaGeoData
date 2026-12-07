<?php

namespace App\Services;

use Mpdf\Mpdf;
use Mpdf\Config\ConfigVariables;
use Mpdf\Config\FontVariables;
use Illuminate\Http\Response;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

/**
 * Gera PDFs a partir de views Blade usando mPDF.
 * Gerado automaticamente — não editar manualmente.
 */
class PdfService
{
    /**
     * Configuração base do mPDF.
     */
    private function makeMpdf(): Mpdf
    {
        return new Mpdf([
            'mode'              => 'utf-8',
            'format'            => 'A4',
            'margin_top'        => 15,
            'margin_right'      => 15,
            'margin_bottom'     => 15,
            'margin_left'       => 15,
            'margin_header'     => 9,
            'margin_footer'     => 9,
            'default_font_size' => 10,
            'default_font'      => 'dejavusans',
        ]);
    }

    /**
     * Gera o PDF e força o download.
     *
     * @param  string  $view      View Blade  ex: 'reports.monthly'
     * @param  array   $data      Dados passados à view
     * @param  string  $filename  Nome do ficheiro sem extensão
     */
    public function generate(string $view, array $data, string $filename): BinaryFileResponse
    {
        $html = view($view, $data)->render();
        $mpdf = $this->makeMpdf();

        $mpdf->WriteHTML($html);

        $path = tempnam(sys_get_temp_dir(), 'pdf_') . '.pdf';
        $mpdf->Output($path, \Mpdf\Output\Destination::FILE);

        return response()->download($path, $filename . '.pdf')->deleteFileAfterSend(true);
    }

    /**
     * Gera o PDF e faz stream directo para o browser (visualização inline).
     *
     * @param  string  $view      View Blade  ex: 'reports.monthly'
     * @param  array   $data      Dados passados à view
     * @param  string  $filename  Nome do ficheiro sem extensão
     */
    public function stream(string $view, array $data, string $filename): Response
    {
        $html = view($view, $data)->render();
        $mpdf = $this->makeMpdf();

        $mpdf->WriteHTML($html);

        $content = $mpdf->Output('', \Mpdf\Output\Destination::STRING_RETURN);

        return response($content, 200, [
            'Content-Type'        => 'application/pdf',
            'Content-Disposition' => 'inline; filename="' . $filename . '.pdf"',
        ]);
    }
}