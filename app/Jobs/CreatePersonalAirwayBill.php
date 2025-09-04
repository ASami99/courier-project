<?php

namespace App\Jobs;

use App\Models\Shipment;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class CreatePersonalAirwayBill implements ShouldQueue
{
    use Queueable;

    /**
     * Create a new job instance.
     */
    public function __construct(protected Shipment $shipment)
    {
        //
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {

        $fileName = 'shipments/' . Str::uuid() . '.pdf';

        $pdf = Pdf::loadView('pdf.airwaybills.personal.airwaybill', [
            "shipment" => $this->shipment
        ]);
        $pdf->setOptions(['isRemoteEnabled' => true]);
        $pdf->setPaper('A4', 'portrait');


        Storage::disk('local')->put($fileName, $pdf->output());

        $this->shipment->updateQuietly([
            "slip_link" => $fileName
        ]);
    }
}
