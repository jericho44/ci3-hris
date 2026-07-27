<?php if (! defined('BASEPATH')) exit('No direct script access allowed');

require_once dirname(__FILE__) . '/tcpdf/tcpdf.php';

class Pdf extends TCPDF
{
    public $periode = '';
    function __construct($orientation = 'P', $unit = 'mm', $format = 'A4', $unicode = true, $encoding = 'UTF-8', $diskcache = false, $pdfa = false)
    {
        parent::__construct($orientation, $unit, $format, $unicode, $encoding, $diskcache, $pdfa);
    }

    public function Header()
    {
        $logo = 'assets/img/wjc.png'; // Gambar lokal
        // print_r($logo);
        // die;
        $html = <<<EOD
<table>
    <tr><td colspan="10"></td></tr>
    <tr>
        <td rowspan="3" colspan="1"><img src="$logo" width="60"></td>
        <td colspan="4" style="font-size:15px;">WONOKOYO GROUP</td>
        <td colspan="6" rowspan="2" style="font-size:25px; text-align:right;">REKAP REALISASI</td>
    </tr>
    <tr>
        <td colspan="6">PT. TIRTO DEWI SEJAHTERA</td>
    </tr>
    <tr>
        <td colspan="6">DIVISI MANAJEMEN PROPERTI</td>
        <td colspan="4" style="font-size:11px; text-align:right;">{$this->periode}</td>
    </tr>
    <tr><td colspan="10"></td></tr>
</table>
EOD;

        $this->writeHTML($html, true, false, false, false, '');
    }
}
