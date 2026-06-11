<div class="form-box mt-110" style={{$step == 1 ? '' : 'background-color:whitesmoke'}}>
    @if ($step == 1)
        <div id="stepFormPersonalData">
            <div class="form-header" style="margin-bottom: 75px">
                <h2 class="registration-badge">REGISTRATION FORM</h2>
            </div>
            <form id="addNewRegistration" wire:submit.prevent="submitFormRegister">
                @csrf
                <div class="mb-3">
                    <label for="namaLengkap" class="form-label"><b>Name</b></label>
                    <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name"
                        value="{{ old('name') }}" wire:model.defer="formData.name" required>
                    @error('formData.name')
                        <div class="alert alert-danger d-flex align-items-center" role="alert">
                            <svg class="bi flex-shrink-0 me-2" width="24" height="24" role="img" aria-label="Danger:">
                                <use xlink:href="#exclamation-triangle-fill" />
                            </svg>
                            <div>
                                {{ $message }}
                            </div>
                        </div>
                    @enderror
                </div>
                <div class="mb-3">
                    <label for="email" class="form-label"><b>Email</b></label>
                    <input type="email" class="form-control @error('email') is-invalid @enderror" id="email" name="email"
                        value="{{ old('email') }}" required placeholder="Example : example@gmail.com"
                        wire:model.defer="formData.email">
                    @error('formData.email')
                        <div class="alert alert-danger d-flex align-items-center mt-3" role="alert">
                            <svg class="bi flex-shrink-0 me-2" width="24" height="24" role="img" aria-label="Danger:">
                                <use xlink:href="#exclamation-triangle-fill" />
                            </svg>
                            <div>
                                {{ $message }}
                            </div>
                        </div>
                    @enderror
                </div>
                <div class="mb-3">
                    <label for="email_retype" class="form-label"><b>Re-Enter Email</b></label>
                    <input type="email_retype" class="form-control @error('emailRetype') is-invalid @enderror" id="email_retype" name="email_retype"
                        value="{{old('email_retype')}}" required placeholder="Re-enter your email"
                        wire:model.defer="formData.email_retype">
                    @error('formData.email_retype')
                        <div class="alert alert-danger d-flex align-items-center mt-3" role="alert">
                            <svg class="bi flex-shrink-0 me-2" width="24" height="24" role="img" aria-label="Danger:">
                                <use xlink:href="#exclamation-triangle-fill" />
                            </svg>
                            <div>
                                {{ $message }}
                            </div>
                        </div>
                    @enderror
                </div>
                <div class="mb-3">
                    <div style="display: flex; flex-direction: row; gap: 10px;">
                        <div style="width: 45%">
                            <label for="country_code" class="form-label"><b>Country Code</b></label>
                            <select class="form-control" name="country_phone_code_id" id="country_phone_code_id"
                                wire:key="country_select" wire:focus="loadCountries" wire:model="selectedCountryInPhoneCode"
                                wire:change="selectCountryInPhoneCode">
                                <option value="">Select Country</option>
                                @foreach($countries as $country)
                                    <option value="{{ $country->id }}">+{{ $country->phone_code }} - {{ $country->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div style="width: 55%">
                            <label for="noTelepon" class="form-label"><b>Phone Number</b></label>
                            <input type="tel" class="form-control @error('phone_number') is-invalid @enderror"
                                id="phone_number" name="phone_number" value="{{ old('phone_number') }}" required
                                oninvalid="this.setCustomValidity('Pastikan nomor WhatsApp diisi dengan benar')"
                                oninput="this.setCustomValidity(''); if(this.value.length > 13) this.value = this.value.slice(0,13);"
                                pattern="\d{10,13}" title="Pastikan nomor WhatsApp diisi dengan benar"
                                onkeypress="return event.charCode >= 48 && event.charCode <= 57"
                                wire:model.defer="formData.phone_number">
                        </div>
                    </div>
                    @error('formData.phone_number')
                        <div class="alert alert-danger d-flex align-items-center mt-3" role="alert">
                            <svg class="bi flex-shrink-0 me-2" width="24" height="24" role="img" aria-label="Danger:">
                                <use xlink:href="#exclamation-triangle-fill" />
                            </svg>
                            <div>
                                {{ $message }}
                            </div>
                        </div>
                    @enderror
                    @error('formData.country_code')
                        <div class="alert alert-danger d-flex align-items-center mt-3" role="alert">
                            <svg class="bi flex-shrink-0 me-2" width="24" height="24" role="img" aria-label="Danger:">
                                <use xlink:href="#exclamation-triangle-fill" />
                            </svg>
                            <div>
                                {{ $message }}
                            </div>
                        </div>
                    @enderror
                </div>

                <div class="mb-3">
                    <div style="padding: 10px; text-align: center;">
                        <img class="my-1" src={{route('captcha.get-captcha', ['captchaPath' => $captcha])}} alt="captcha">
                        <input type="text" name="captcha" class="form-control @error('captcha') is-invalid @enderror mt-3"
                            placeholder="Enter Captcha" required wire:model.defer="formData.entered_captcha">
                        @error('formData.captcha')
                            <div class="alert alert-danger d-flex align-items-center mt-3" role="alert">
                                <svg class="bi flex-shrink-0 me-2" width="24" height="24" role="img" aria-label="Danger:">
                                    <use xlink:href="#exclamation-triangle-fill" />
                                </svg>
                                <div>
                                    {{ $message }}
                                </div>
                            </div>
                        @enderror
                        @error('captcha')
                            <div class="alert alert-danger d-flex align-items-center mt-3" role="alert">
                                <svg class="bi flex-shrink-0 me-2" width="24" height="24" role="img" aria-label="Danger:">
                                    <use xlink:href="#exclamation-triangle-fill" />
                                </svg>
                                <div>
                                    {{ $message }}
                                </div>
                            </div>
                        @enderror
                    </div>

                </div>
                @error('general_error')
                    <div class="alert alert-danger d-flex align-items-center mt-3" role="alert">
                        <svg class="bi flex-shrink-0 me-2" width="24" height="24" role="img" aria-label="Danger:">
                            <use xlink:href="#exclamation-triangle-fill" />
                        </svg>
                        <div>
                            {{ $message }}
                        </div>
                    </div>
                @enderror
                <div class="text-center">
                    <button type="submit" class="btn btn-kirim " data-scroll-top>NEXT</button>
                </div>
            </form>
        </div>

    @endif
    @if ($step == 2)
        <div id="stepFormTicket">
            <div>
                <button class="btn btn-outline-success " wire:click="previousStep" data-scroll-top>
                    Back
                </button>
            </div>
            <div class="form-header mb-4">
                <span class="badge bg-dark mb-2 px-3 py-1">SELECT TICKET</span>
                <h3>Wellnest Festival 2026 2025 </h3>
                <br>
            </div>
            @if ($orders != null)
                <div class="mb-3">
                    <h5 style="margin-block: 0px">Welcome Back! <span class="fw-bold"> {{$visitor->name}} </span></h5>
                    <p class="fw-bold">Your previous order:</p>
                    <div class="card p-3 mb-3">
                        <h5 class="mb-2 fw-bold">
                            <i class="bi bi-info-circle-fill text-primary me-2"></i> Notes
                        </h5>

                        <p class="mb-1 text-muted">
                            <span class="fw-bold mb-3 text-primary"><i class="bi bi-envelope"></i>&nbsp;&nbsp; Scan This Ticket According to the Day </span><br>
                            If you book <span class="fw-bold">more than one ticket</span>, a <span class="fw-bold">single QR
                                code</span> will only be valid for <span class="fw-bold">the date</span> on the tickets you
                                booked.
                        </p>
                    </div>

                    @foreach ($orders as $order)
                        <div class="order-card mb-3">
                            <div class="d-flex justify-content-between">
                                <div>
                                    <p class="text-dark fw-bold mb-0 mt-0">Book on:</p>
                                    <p class="text-muted mt-0">{{ date("d-m-Y \\a\\t H:i:s", strtotime($order->created_at)) }}</p>
                                </div>
                                <div>
                                    <p class="text-dark fw-bold mb-0 mt-0">Reg. number:</p>
                                    <!-- Bisa tambahkan nomor registrasinya di sini -->
                                    <p class="text-muted mt-0 text-end">{{ $order->registration_number ?? 'N/A' }}</p>
                                </div>
                            </div>
                            @foreach ($order->visitorOrderDetails as $orderDetail)
                                <div class="d-flex justify-content-between align-items-center">
                                    <div>
                                        <h5 class="fw-bolder text-uppercase fs-3" style="margin-block: 0px">
                                            {{$orderDetail->visitorProduct->name}}</h5>
                                        <p class="text-muted small mb-1" style="margin-block: 0px ">
                                            {{$orderDetail->visitorProduct->description}}</p>
                                        <p class="text-muted">
                                            {{$orderDetail->visitorVisitorQr->is_ots ? 'OTS Registration' : 'Online Registration'}}
                                        </p>
                                    </div>
                                    <div>
                                        <button type="button" class="btn btn-outline-primary" data-bs-toggle="modal"
                                            data-bs-target="#ticket-{{$orderDetail->id}}">
                                            Show QR
                                        </button>
                                        <!-- Modal -->
                                          <div class="modal fade" id="ticket-{{$orderDetail->id}}" tabindex="-1" aria-labelledby="exampleModalLabel"
                                            aria-hidden="true">
                                            <div class="modal-dialog">
                                                <div class="modal-content">
                                                    <div class="modal-header">
                                                        <h5 class="modal-title" id="exampleModalLabel">Ticket QR</h5>
                                                        <button type="button" class="btn-close" data-bs-dismiss="modal"
                                                            aria-label="Close"></button>
                                                    </div>
                                                    <div class="modal-body text-center">
                                                        <div class="card p-2 mt-0 text-start" >
                                                            <h5 class="mb-0 fw-bold">
                                                                <i class="bi bi-info-circle-fill text-primary me-2"></i> Notes
                                                            </h5>

                                                            <p class="mb-1 text-muted">
                                                                Please download or take a screenshot of this QR code
                                                            </p>

                                                            <hr class="my-1">

                                                            <p class="mb-0 text-muted mt-0">
                                                                Silakan unduh atau tangkap layar (screenshot) QR code ini
                                                            </p>
                                                        </div>

                                                        <img
                                                            class="img-fluid mb-3"
                                                            style="max-width: 400px;"
                                                            src="{{ route('visitor.getVisitorQr', ['registrationNumber' => $order->registration_number, 'visitorOrderDetailId' => $orderDetail->id]) }}"
                                                            alt="QR Code">
                                                        <br>
                                                        <a href="{{ route('visitor.getVisitorQr', ['registrationNumber' => $order->registration_number, 'visitorOrderDetailId' => $orderDetail->id, 'download' => 1]) }}"
                                                           class="btn btn-outline-primary mb-3"
                                                           download="QR_{{$orderDetail->visitorProduct->name ."_".$order->visitor->name ."_". $order->registration_number }}.png">
                                                            Download QR
                                                        </a>

                                                        <div>
                                                            <h5 class="fw-bold text-uppercase fs-1 mb-0">
                                                                {{ $orderDetail->visitorProduct->name }}
                                                            </h5>
                                                            <p class="text-muted small mb-0 mt-0">
                                                                {{ $orderDetail->visitorProduct->description }}
                                                            </p>
                                                            <h5 class="fs-6">
                                                                {{ $order->visitor->name }}
                                                            </h5>
                                                        </div>

                                                        <p class="text-muted mb-0 ">
                                                            Reg. Number: {{ $order->registration_number }}
                                                        </p>
                                                        <p class="text-muted mb-0 mt-0">
                                                            QR Number: {{ $orderDetail->visitorVisitorQr->visitorQr->index }}
                                                        </p>
                                                    </div>


                                                    <div class="modal-footer">
                                                        <button type="button" class="btn btn-secondary"
                                                            data-bs-dismiss="modal">Close</button>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        {{-- End of modal --}}
                                    </div>
                                </div>
                                @if (count($order->visitorOrderDetails) > 1)
                                    <hr>
                                @endif
                            @endforeach
                        </div>
                    @endforeach
                </div>
            @endif
            @if (count($visitorTicketIds) < 3)
                <form id="addTicket" wire:submit.prevent="submitFormTicket">
                    @if($orders != null)
                        <h3>You can book another ticket!</h3>
                    @endif
                    <h2 class="text-body text-uppercase fw-6 mb-3">Select Tickets :</h2>
                    <div class="d-flex flex-column gap-3">
                        @foreach ($tickets as $ticket)
                            @if (!in_array($ticket->id, $visitorTicketIds))
                                <label class="ticket-card d-flex justify-content-between align-items-center">
                                    <div>
                                        <h5 class="fw-bold text-uppercase fs-3">{{ $ticket->name }}</h5>
                                        <p class="text-muted small mb-1">{{ $ticket->description }}</p>
                                    </div>
                                    <input type="checkbox" class="d-none" wire:model="formData.ticket_ids" value="{{ $ticket->id }}">
                                    <div class="checkbox-indicator"></div>
                                </label>
                            @endif
                        @endforeach

                    </div>
                    <div class="checkout-container mt-3">
                        <div class="checkout-total">
                            <h4 class="fs-6">Total:</h4>
                            {{count($formData['ticket_ids'])}} ticket
                        </div>
                        <button id="checkout-button" class="primary-btn-fill " data-scroll-top type="submit">Book Now</button>
                        <div id="checkout-loading" class="spinner-border text-secondary" role="status" style="display: none">
                            <span class="visually-hidden">Loading...</span>
                        </div>
                    </div>
                    @error('formData.ticket_ids')
                        <div class="alert alert-danger d-flex align-items-center mt-3" role="alert">
                            <svg class="bi flex-shrink-0 me-2" width="24" height="24" role="img" aria-label="Danger:">
                                <use xlink:href="#exclamation-triangle-fill" />
                            </svg>
                            <div>
                                {{ $message }}
                            </div>
                        </div>
                    @enderror
                    @error('checkout_error')
                    <div class="alert alert-danger d-flex align-items-center mt-3" role="alert">
                        <svg class="bi flex-shrink-0 me-2" width="24" height="24" role="img" aria-label="Danger:">
                            <use xlink:href="#exclamation-triangle-fill" />
                        </svg>
                        <div>
                            {{ $message }}
                        </div>
                    </div>
                @enderror
                </form>
            @endif
        </div>
    @endif
    @if ($step == 3)
        <div id="stepPayment">
            <div class="form-header mb-4">
                <span class="badge bg-dark mb-2 px-3 py-1">Booking Success</span>
                <h3>Wellnest Festival 2026 2025 </h3>
                <br>
            </div>
            <h2 class="fw-bold text-success">Thank You for Your Booking!</h2>
            <p class="fs-5 text-muted">Your ticket reservation has been successfully placed. Check your booking to get your
                <strong>Ticket QR</strong>.</p>
            {{-- <p class="fs-6">Our team will contact you via WhatsApp to provide payment instructions.</p>
            <div class="mt-4 mb-4">
                <i class="bi bi-whatsapp text-success" style="font-size: 3rem;"></i>
            </div> --}}

            <button class="primary-btn-fill " data-scroll-top type="submit" wire:click="createNewOrder" data-scroll-top>Your Booking</button>
        </div>
    @endif
    <script src={{asset('js/visitor/index.js')}}></script>
</div>
