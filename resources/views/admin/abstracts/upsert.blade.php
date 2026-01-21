@extends('layouts.popup-layout')

@section('addStyle')
@endsection

@section('contents')
    <div class="write-form-wrap" style="font-size:14px;">
        <form id="register-frm" action="" method="post" onsubmit="" data-sid="{{ !empty($abs->sid) ? $abs->sid : '' }}" data-case="abstract-step{{ ($step) ?? '1' }}">
            <fieldset>
                @include("abstracts.form.step".$step)

                @if($step == '1')
                    <div class="btn-wrap text-center">
                        <a href="javascript:window.close();" class="btn btn-type1 color-type4">Cancel</a>
                        <a href="javascript:$('#register-frm').submit();" class="btn btn-type1 color-type2">Next</a>
                    </div>
                @elseif($step == '2')
                    <div class="btn-wrap text-center">
                        <a href="javascript:window.close();" class="btn btn-type1 color-type4">Cancel</a>
                        <a href="{{ route('abstract.modify',['step'=>'1', 'sid'=>$abs->sid ]) }}" class="btn btn-type1 color-type1 btn-line">Previous</a>
                        <a href="javascript:$('#register-frm').submit();" class="btn btn-type1 color-type2">Next</a>
                    </div>
                @else
                    <div class="btn-wrap text-center">
                        <a href="javascript:$('#register-frm').submit();" class="btn btn-type1 color-type5 btn-line">Modify</a>
                        <a href="javascript:window.close();" class="btn btn-type1 color-type4">Cancel</a>
                    </div>
                @endif
            </fieldset>
        </form>
    </div>
@endsection

@section('addScript')
    <script>
        const form = '#register-frm';
        const dataUrl = '{{ route('abstract.data') }}';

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
                ajaxData.append('methods', tinymce.get('methods').getContent());
                ajaxData.append('results', tinymce.get('results').getContent());
                ajaxData.append('conclusion', tinymce.get('conclusion').getContent());
            }
            callMultiAjax(dataUrl, ajaxData);
        }
    </script>

    @if($step == '1')
        @yield('step1-script')
    @elseif($step == '2')
        @yield('step2-script')
    @else
        @yield('step3-script')
    @endif
@endsection
