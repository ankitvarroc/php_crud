<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Survey;
use SimpleSoftwareIO\QrCode\Facades\QrCode;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Mail;
use App\Mail\ReceiptMail;


class PaymentController extends Controller
{
    public function pay(Request $req)
    {
        // ✅ save data
        $survey = Survey::create($req->all());

        // ✅ redirect (dummy payment)
        return redirect('/payment-success?id=' . $survey->id . '&transactionId=TXN123');
    }

   public function success(Request $request)
{
    $survey = Survey::find($request->id);

    if (!$survey) {
        return "Survey not found";
    }

    // Payment update
    $survey->update([
        'status' => 'success',
        'payment_id' => $request->transactionId
    ]);

    // QR URL
    $url = url('/record/' . $survey->id);

    // Save QR (as text or image path)
    $survey->update([
        'qr_code' => $url
    ]);

    // PDF generate
    $pdf = Pdf::loadView('pdf.receipt', compact('survey'));
    $pdf->save(public_path('receipts/' . $survey->id . '.pdf'));

    // Email send
    Mail::to($survey->email)->send(new ReceiptMail($survey));

    return "All Done ✅";
}
}