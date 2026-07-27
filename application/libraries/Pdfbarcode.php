<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

require_once dirname(__FILE__) . '/tcpdf/tcpdf_barcodes_2d.php';

class PdfBarcode
{
    public function __construct()
    {
        // Debugging untuk memastikan konstruktor dipanggil
        // echo "Konstruktor PdfBarcode dipanggil<br>";
    }

    public function generateQRCode($text)
    {
        $barcodeobj = new TCPDF2DBarcode($text, 'QRCODE,H');
        $pngData = $barcodeobj->getBarcodePngData(5, 5, array(0, 0, 0));
        $base64 = base64_encode($pngData);
        $dataUrl = 'data:image/png;base64,' . $base64;
        return $dataUrl;
    }
    

    
}
