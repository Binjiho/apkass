@extends('layouts.web-layout')

@section('addStyle')
@endsection

@section('contents')
    <article class="sub-contents">
        <div class="sub-conbox inner-layer">
            
            <div class="btn-wrap text-right">
                @if(!empty($reg->sid) && ($reg->payment_status ?? '') == 'C')
                    <a href="{{ route('mypage.receipt', ['sid' => $reg->sid]) }}" class="btn btn-type1 color-type1 call-popup" data-name="registration-receipt" data-width="700" data-height="600">Receipt</a>
                @endif
                <!-- @if(!empty($reg->sid))
                <a href="javascript:alert('Will be Updated.')" class="btn btn-type1 color-type3">Invitation letter</a>
                @endif -->
            </div>

            @if(!empty($reg->sid))
                @include('mypage.form.registration_frm_'.$price_unit)
            @endif

            <div class="btn-wrap text-center">
                @php
                    // 사전등록 마감일 전 까지만 수정 가능
                    $edates = collect([
                        $registrationSetting['edate1'] ?? null,
                        $registrationSetting['edate2'] ?? null,
                        $registrationSetting['edate3'] ?? null,
                    ])->filter(); // null이나 빈 문자열 제거

                    $max_edate = $edates->max();

                    $now = \Carbon\Carbon::now();
                    $limitDate = $max_edate ? \Carbon\Carbon::parse($max_edate)->endOfDay() : null;
                    $is_period = ($limitDate && $now->lte($limitDate)); // lte: less than or equal to
                @endphp
                @if(!empty($reg->sid) && ($reg->payment_status ?? '') != 'C')
                    @if( ($is_period  ))
                        <a href="{{ route('registration.apply',['sid'=>$reg->sid, 'price_unit'=>$reg->price_unit]) }}" class="btn btn-type1 color-type5 btn-line">Modify</a>
                    @endif
                @endif


                @if(empty($reg->sid))
                    <a href="{{ route('registration.apply',['price_unit' => $price_unit]) }}" class="btn btn-type1 color-type2">Go to Registration</a>
                @endif
                <a href="{{ env('APP_URL') }}" class="btn btn-type1 color-type1">Main</a>

            </div>


        </div>
    </article>
@endsection

@section('addScript')

@endsection
