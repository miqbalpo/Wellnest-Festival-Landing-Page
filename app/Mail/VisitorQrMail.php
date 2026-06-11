<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;
use Log;
use Storage;
use Symfony\Component\Mime\Email;
use Symfony\Component\Mime\Part\DataPart;
use Symfony\Component\Mime\Part\TextPart;
use Symfony\Component\Mime\Part\HtmlPart;
use Symfony\Component\Mime\Part\Multipart\RelatedPart;
use Symfony\Component\Mime\Part\File;


class VisitorQrMail extends Mailable
{
    use Queueable, SerializesModels;

    public $visitorVisitorQr;
    public $qrCid;

    public function __construct($visitorVisitorQr)
    {
        $this->visitorVisitorQr = $visitorVisitorQr;
    }

    public function build()
    {
        $filename = $this->visitorVisitorQr->visitorQr->index . '.png';
        $path = storage_path("app/private/visitor/qrcode/filename_by_index/{$filename}");

        if (!file_exists($path)) {
            return $this->view('emails.visitor.qr')
                ->with([
                    'visitorVisitorQr' => $this->visitorVisitorQr,
                    'qrCid' => null,
                ])
                ->subject('QR Code - Wellnest Festival 2026');
        }

        $cid = 'qr_' . $this->visitorVisitorQr->visitorQr->index . '@halalexpo.id';
        $this->qrCid = "cid:$cid";

        // QR File title
        $safeProduct = preg_replace('/[^A-Za-z0-9_\-]/', '_', $this->visitorVisitorQr->visitorOrderDetail->visitorProduct->name ?? 'Product');
        $safeName = preg_replace('/[^A-Za-z0-9_\-]/', '_', $this->visitorVisitorQr->visitorOrder->visitor->name ?? 'Visitor');
        $visitorQrNumber = $this->visitorVisitorQr->visitorQr->index;
        $downloadName = 'QR_' . $safeProduct . '_' . $safeName . '_' . $this->visitorVisitorQr->visitorOrder->registration_number . '_'. $visitorQrNumber. '.png';

        return $this->view('emails.visitor.qr')
            ->with([
                'visitorVisitorQr' => $this->visitorVisitorQr,
                'qrCid' => $this->qrCid,
            ])
            ->withSymfonyMessage(function (Email $message) use ($path, $cid, $downloadName) {
                $image = new DataPart(fopen($path, 'r'), $downloadName, 'image/png'); // Set 'qr_code.png' di sini
                $image->asInline();
                $image->setContentId($cid);
                $message->addPart($image);
            })
            ->subject('QR Code - Wellnest Festival 2026 2025');
    }

}
