@extends('layouts.app')
@section('title')
Wellnest Festival 2026
@endsection


@section('styles')

@endsection


@section('content')

<div class="contact-wrapper  overflow-hidden">
    <div class="container pt-100 position-relative">
            <div class="section-head text-start ms-3">
                <h3 class="text-white">Contact</h3>
            </div>
            <div class="row">
                <div class="col-lg-12">
                    <div class="contact-wrapper bg-theme rounded">

                    <!-- Location -->
                    <div class="contact-card d-flex mb-2">
                        <div class="contact-icon me-3">
                        <i class="bi bi-geo-alt-fill"></i>
                        </div>
                        <div class="contact-info">
                        <h5 class="contact-title">Event Locations</h5>
                        <p class="mb-0">
                           South Quarter
                        </p>
                        <p class="mb-0">
                            Jl. R.A. Kartini No.Kav. 8, Cilandak Bar,<br>
                            Kec. Cilandak, Kota Jakarta Selatan,<br>
                            Daerah Khusus Ibukota Jakarta 12430
                        </p>
                        </div>
                    </div>

                    <!-- Phone -->
                    <div class="contact-card d-flex mb-2">
                        <div class="contact-icon me-3">
                        <i class="bi bi-telephone-fill"></i>
                        </div>
                        <div class="contact-info">
                        <h5 class="contact-title">Phone</h5>
                        <p class="mb-1">Sheila 62 823 0823 6757</p>
                        </div>
                    </div>

                    <!-- Email -->
                    <div class="contact-card d-flex mb-2">
                        <div class="contact-icon me-3">
                        <i class="bi bi-envelope-fill"></i>
                        </div>
                        <div class="contact-info">
                        <h5 class="contact-title">Email</h5>
                        <p class="mb-0">Wellnestfestival@cnn.id</p>
                        </div>
                    </div>

                    </div>
                </div>
            </div>
    </div>

    <div class="row">
        <div class="col-lg-12">
            <div class="contact-map-wrap mt-70">
                <div class="mapouter">
                    <div class="gmap_canvas">
                        <iframe id="gmap_canvas" src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3965.7669198336!2d106.78211377326416!3d-6.294332261601835!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e69f1459c0783e7%3A0x2a7c89b9fce0bb90!2sSouth%20Quarter!5e0!3m2!1sen!2sid!4v1767076835709!5m2!1sen!2sid" width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .contact-wrapper {
        background: #36AFB2 !important;
    }

    .contact-wrapper::before,
    .contact-wrapper::after {
        display: none !important;
    }

    .contact-icon i {
    font-size: 40px;
    color: #fff;
    }

    .contact-info p {
    color: #fff;
    font-size: 20px;
    line-height: 1.5;
    }

</style>

@endsection
