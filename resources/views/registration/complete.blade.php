@extends('layouts.web-layout')

@section('addStyle')
@endsection

@section('contents')
    <article class="sub-contents">
        <div class="sub-conbox inner-layer">

            @include('registration.form.complete_frm_'.$price_unit)

        </div>
    </article>
@endsection

@section('addScript')

@endsection
