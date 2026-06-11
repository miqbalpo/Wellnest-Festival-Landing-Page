@extends('layouts.app')

@section('title')
Under Construction
@endsection

@section('content')

<div class="error-wrapper mt-120">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <div class="error-content text-center">
                    <div class="error-illustration">
                        <img src={{asset('images/under-construction.jpg')}} alt="" class="img-fluid" style="max-height: 300px">
                    </div>
                    <h3>Coming Soon - Under Construction</h3>

                    <div class="error-back-btn">
                        <a href={{route('home')}} class="primary-btn-fill">GO TO HOME</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
