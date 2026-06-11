<?php

namespace App\Http\Livewire\Admin;

use App\Models\VisitorProduct;
use App\Models\VisitorVisitorQr;
use Artisan;
use Livewire\Component;

class Visitor extends Component
{
    public $visitors = [];

    public $successMessage = null;

    public $totalMailNotSend = 0;

    public function mount()
    {
        $this->setVisitorData();
    }

    public function setVisitorData()
    {
        $visitors = \App\Models\Visitor::with(['visitorVisitorQrs.visitorOrderDetail'])->get();

        $visitors->each(function ($visitor) {
            $visitor->setRelation('visitorVisitorQrs', $visitor->visitorVisitorQrs->sortBy(function ($qr) {
                return optional($qr->visitorOrderDetail)->visitor_product_id;
            })->values());
        });

        $this->visitors = $visitors;

    }

    public function setTotalMailNotSend()
    {
        $this->totalMailNotSend = VisitorVisitorQr::whereNull('email_sent_at')->count();
    }


    public function resendAllMail()
    {
        Artisan::call('queue:retry', ['id' => 'all']);
        $this->successMessage = 'Semua email gagal sedang diproses ulang.';
    }

    public function dismissSuccessMessage()
    {
        $this->successMessage = null;
    }
    public function render()
    {
        $this->setVisitorData();
        $this->setTotalMailNotSend();
        return view('admin.visitor.livewire.visitor');
    }
}
