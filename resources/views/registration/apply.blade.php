@extends('layouts.web-layout')

@section('addStyle')
@endsection

@section('contents')
    <article class="sub-contents">
        <div class="sub-conbox inner-layer">

            <div class="page-tit-wrap mt-0">
                <h3 class="page-tit">Online Registration</h3>
            </div>

            <form id="register-frm" action="" method="post" onsubmit="" data-sid="{{ !empty($reg->sid) ? $reg->sid : '' }}" data-case="registration-{{ !empty($reg->sid) ? 'modify' : 'create' }}">
                <input type="hidden" name="user_sid" id="user_sid" value="{{ thisUser()->sid ?? 0 }}" readonly>
                <input type="hidden" name="round" id="round" value="{{ $round ?? 0 }}" readonly>
                <input type="hidden" name="price_unit" id="price_unit" value="{{ $price_unit ?? '' }}" readonly>
                <input type="hidden" name="tot_price" id="tot_price" value="{{ $reg->tot_price ?? 0 }}" readonly>

                @include('registration.form.frm_'.$price_unit)

                @if(checkUrl() != 'admin')
                    <div class="con-tit-wrap">
                        <h4 class="con-tit">Security Check</h4>
                    </div>
                    <ul class="write-wrap">
                        <li>
                            <div class="form-con">
                                @include('components.captcha')
                                <p class="text-blue mt-10">* For information security, you can register as a member after entering the text written above.</p>
                            </div>
                        </li>
                    </ul>
                @endif

                <div class="btn-wrap text-center">
                    <a href="#n" class="btn btn-type1 color-type4 btn-line btn-cancle">Cancel</a>
                    <button type="submit" class="btn btn-type1 color-type2">Next</button>
                </div>
            </form>

        </div>
    </article>
@endsection

@section('addScript')
    <script>
        const form = '#register-frm';
        const dataUrl = '{{ route('registration.data') }}';

        //캡챠
        $(document).on('keyup', '#captcha_input', function() {
            const _captcha_input = $(this).val();
            callNoneSpinnerAjax(dataUrl, {
                'case': 'captcha-compare',
                'captcha_input': _captcha_input,
            });
        });



        const boardSubmit = () => {

            let ajaxData = newFormData(form);

            if( $(".tinymce").length > 0 ){
                ajaxData.append('purpose', tinymce.get('purpose').getContent());
            }
            callMultiAjax(dataUrl, ajaxData);
        }
    </script>

    @yield('reg-script')
@endsection
