<?php
//============================================================+
// File name   : example_006.php
// Begin       : 2008-03-04
// Last Update : 2013-05-14
//
// Description : Example 006 for TCPDF class
//               WriteHTML and RTL support
//
// Author: Nicola Asuni
//
// (c) Copyright:
//               Nicola Asuni
//               Tecnick.com LTD
//               www.tecnick.com
//               info@tecnick.com
//============================================================+

/**
 * Creates an example PDF TEST document using TCPDF
 * @package com.tecnick.tcpdf
 * @abstract TCPDF - Example: WriteHTML and RTL support
 * @author Nicola Asuni
 * @since 2008-03-04
 */

// Include the main TCPDF library (search for installation path).
require_once('tcpdf_include.php');

// create new PDF document
$pdf = new TCPDF('P', 'mm', 'A4', true, 'UTF-8', false);
mb_internal_encoding('UTF-8');
// set document information
$pdf->SetCreator(PDF_CREATOR);
$pdf->SetAuthor('');
$pdf->SetTitle('');
$pdf->SetSubject('');
$pdf->SetKeywords('');

// set default header data
//$pdf->SetHeaderData(PDF_HEADER_LOGO, PDF_HEADER_LOGO_WIDTH, PDF_HEADER_TITLE.' 006', PDF_HEADER_STRING);

// set header and footer fonts
$pdf->setHeaderFont(Array(PDF_FONT_NAME_MAIN, '', PDF_FONT_SIZE_MAIN));
$pdf->setFooterFont(Array(PDF_FONT_NAME_DATA, '', PDF_FONT_SIZE_DATA));

// set default monospaced font
//$pdf->SetDefaultMonospacedFont(PDF_FONT_MONOSPACED);

// set margins
//$pdf->SetMargins(PDF_MARGIN_LEFT, PDF_MARGIN_TOP, PDF_MARGIN_RIGHT);
$pdf->SetHeaderMargin(PDF_MARGIN_HEADER);
$pdf->SetFooterMargin(PDF_MARGIN_FOOTER);

// set auto page breaks
$pdf->SetAutoPageBreak(TRUE, PDF_MARGIN_BOTTOM);

// set image scale factor
$pdf->setImageScale(PDF_IMAGE_SCALE_RATIO);

// set some language-dependent strings (optional)
if (@file_exists(dirname(__FILE__).'/lang/eng.php')) {
	require_once(dirname(__FILE__).'/lang/eng.php');
	$pdf->setLanguageArray($l);
}

// ---------------------------------------------------------

// set font
$pdf->SetFont('dejavusans', '', 10);

// add a page
$pdf->AddPage();

// writeHTML($html, $ln=true, $fill=false, $reseth=false, $cell=false, $align='')
// writeHTMLCell($w, $h, $x, $y, $html='', $border=0, $ln=0, $fill=0, $reseth=true, $align='', $autopadding=true)

// create some HTML content
$html = '<table class="table zredstyle job_info_tbl" style="border:1px solid #ccc; font-family:arial; font-size:14px;">
  <tbody><tr>
   <th style="padding:0;" align="center">Job Info</th> 
   <th style="padding:0;" align="center">Rep Info</th>
   <th style="padding:0;" align="center">Insurance Info</th>  </tr>
  <tr>
   <td style="padding:0;">
    <div style="border-bottom: 1px solid #ccc" class="divrow">20 Dundas  </div>
    <div class="divrow" style="border-bottom: 1px solid #ccc">
    toronto, AK M5G 2H1  </div>
  <div class="divrow">&nbsp;</div><div class="divrow">&nbsp;</div><div class="divrow">&nbsp;</div>  
   </td>
  
   <td style="padding:0;">
   <div class="divrow" style="border-bottom: 1px solid #ccc">Rep:Myrick Prince</div>  
   <div class="divrow" style="border-bottom: 1px solid #ccc">Overhead: 10.00%</div>   
   <div class="divrow" style="border-bottom: 1px solid #ccc">% of Profit: 37.00%</div> 
  </td>
     <td style="padding:0;">
     <div class="divrow" style="border-bottom: 1px solid #ccc">Claim #: 201510385</div>
  <div class="divrow" style="border-bottom: 1px solid #ccc">Adjuster: Amanda Bentley</div><div class="divrow">Carrier: Big Tex Insurance</div>    
 </td>
   </tr>
</tbody></table>';

// output the HTML content
$pdf->writeHTML($html, true, false, true, false, '');




// - - - - - - - - - - - - - - - - - - - - - - - - - - - - -

// reset pointer to the last page
$pdf->lastPage();

// ---------------------------------------------------------

//Close and output PDF document
$pdf->Output('test.pdf', 'I');

//============================================================+
// END OF FILE
//============================================================+
