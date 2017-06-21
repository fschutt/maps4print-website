<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Codedge\Fpdf\Fpdf\Fpdf;

class InvoicePdfController extends Controller
{
    // create invoice for the logged in user
    // todo
    public function createInvoice($id, Fpdf $fpdf) {
        // todo: check if the id belongs to the currently logged in user
        define('EURO',chr(128));
        $fpdf->AddPage();
        $fpdf->SetFont('Courier', 'B', 18);
        $fpdf->Cell(50, 25, 'Hello World!');
        $fpdf->Output('hello.pdf', 'D');
    }
}
