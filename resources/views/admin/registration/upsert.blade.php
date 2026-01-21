@extends('layouts.popup-layout')

@section('addStyle')
    <link type="text/css" rel="stylesheet"
          href="{{ asset('plugins/plupload/2.3.6/jquery.plupload.queue/css/jquery.plupload.queue.css') }}"/>
@endsection

@section('contents')
    <section id="container" class="sub" style="margin-top:0;">
        <article class="sub-contents">
            <div class="sub-conbox inner-layer">
                <form id="register-frm" action="" method="post" onsubmit="" data-sid="{{ !empty($reg->sid) ? $reg->sid : '' }}" data-case="registration-modify">
                    <input type="hidden" name="user_sid" id="user_sid" value="{{ thisUser()->sid ?? 0 }}" readonly>
                    <input type="hidden" name="round" id="round" value="{{ $round ?? 0 }}" readonly>
                    <input type="hidden" name="price_unit" id="price_unit" value="{{ $price_unit ?? '' }}" readonly>
                    <input type="hidden" name="tot_price" id="tot_price" value="{{ $reg->tot_price ?? 0 }}" readonly>

                    @include('registration.form.frm_'.$price_unit)

                    <div class="btn-wrap text-center">
                        <a href="javascript:self.close();" class="btn btn-type1 color-type4 btn-line btn-cancle">Cancel</a>
                        <button type="submit" class="btn btn-type1 color-type2">Modify</button>
                    </div>
                </form>
            </div>
        </article>
    </section>
@endsection

@section('addScript')
    <script>
        const form = '#register-frm';
        const dataUrl = '{{ route('registration.data') }}';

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
