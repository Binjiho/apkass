@extends('layouts.popup-layout')

@section('addStyle')
@endsection

@section('contents')
    <div class="write-form-wrap" style="font-size:14px;">
        <form action="" method="post" id="register-frm" enctype="multipart/form-data" data-sid="{{ !empty($abs) ? $abs->sid : 0 }}">
            <fieldset>
                @include("abstracts.form.step3")

                <div class="btn-wrap text-center">
                    <a href="javascript:window.close();" class="btn btn-type1 color-type3">Cancel</a>
                </div>
            </fieldset>
        </form>
    </div>
@endsection

@section('addScript')
    <script>
        const form = '#register-frm';
        const dataUrl = '{{ route('abstract.data') }}';

        const boardSubmit = () => {
            let ajaxData = newFormData(form);

            callMultiAjax(dataUrl, ajaxData);
        }
    </script>
@endsection
