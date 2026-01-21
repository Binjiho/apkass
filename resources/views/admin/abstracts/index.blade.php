@extends('admin.layouts.admin-layout')

@section('addStyle')
    <style>
    </style>
@endsection

@section('contents')
    <section id="container" class="inner-layer">
    <div class="sub-contents">

        <h2>{{ $workshop->subject ?? '' }} - 초록접수 list</h2>

        <div class="sub-tab-wrap">
            <ul class="sub-tab-menu cf">
                <li class="{{ request()->case == '' ? 'on' : '' }}">
                    <a href="{{ route('abstract') }}">전체 list</a>
                </li>
                <li class="{{ request()->case == 'elimination' ? 'on' : '' }}">
                    <a href="{{ route('abstract', ['case' => 'elimination']) }}">삭제 list</a>
                </li>
            </ul>
        </div>

        <div class="table-wrap mb-40">
            <table class="cst-table">
                <colgroup>
                    <col style="width: 10%;">
                    <col style="width: 40%;">
                    <col style="width: 10%;">
                    <col style="width: 40%;">
                </colgroup>

                <tbody>
                <tr>
                    <th><div class="form-tit">초록 등록 시작 일시</div></th>
                    <td>
                        <div class="form-con">
                            <div class="form-group form-group-text n3">
                                <input type="text" name="sdate" id="sdate" class="form-item" value="{{ $abstractSetting->sdate ?? '' }}" datetimepicker readonly>
                                <a href="javascript:void(0);" class="btn btn-small color-type4 save" style="margin-top:2px" data-field="sdate">저장</a>
                                <a href="javascript:void(0);" class="btn btn-small color-type10 reset" style="margin-top:2px" data-field="sdate">Reset</a>
                            </div>
                        </div>
                    </td>
                    <th><div class="form-tit">초록 등록 마감 일시</div></th>
                    <td>
                        <div class="form-con">
                            <div class="form-group form-group-text n3">
                                <input type="text" name="edate" id="edate" class="form-item" value="{{ $abstractSetting->edate ?? '' }}" datetimepicker readonly>
                                <a href="javascript:void(0);" class="btn btn-small color-type4 save" style="margin-top:2px" data-field="edate">저장</a>
                                <a href="javascript:void(0);" class="btn btn-small color-type10 reset" style="margin-top:2px" data-field="edate">Reset</a>
                            </div>
                        </div>
                    </td>
                </tr>
                </tbody>
            </table>
        </div>

        <form id="searchF" name="searchF" action="{{ route('abstract', ['work_code'=>request()->work_code, 'case' => request()->case]) }}" class="sch-form-wrap">
            <fieldset>
                <legend class="hide">검색</legend>
                <div class="table-wrap">
                    <table class="cst-table">
                        <colgroup>
                            <col style="width: 20%;">
                            <col style="width: 30%;">
                            <col style="width: 20%;">
                            <col style="width: 30%;">
                        </colgroup>

                        <tbody>
                        <tr>
                            <th scope="row">Abstract No</th>
                            <td class="text-left">
                                <input type="text" name="reg_num" value="{{ request()->reg_num ?? '' }}" class="form-item">
                            </td>

                            <th scope="row">Abstract Title</th>
                            <td class="text-left">
                                <input type="text" name="title" value="{{ request()->title ?? '' }}" class="form-item">
                            </td>
                        </tr>

                        <tr>
                            <th scope="row">Abstract Type</th>
                            <td class="text-left">
                                <select name="type" class="form-item">
                                    <option value="">ALL</option>
                                    @foreach($abstractConfig['type'] as $key => $val)
                                        <option value="{{ $key }}" {{ (request()->type ?? '') == $key ? 'selected' : '' }}>{{ $val }}</option>
                                    @endforeach
                                </select>
                            </td>

                            <th scope="row">Presenter</th>
                            <td class="text-left">
                                <input type="text" name="presenter" value="{{ request()->presenter ?? '' }}" class="form-item">
                            </td>

                        </tr>

                        <tr>
                            <th scope="row">Affiliation</th>
                            <td class="text-left">
                                <input type="text" name="affi" value="{{ request()->affi ?? '' }}" class="form-item">
                            </td>

                            <th scope="row">Corresponding Author</th>
                            <td class="text-left">
                                <input type="text" name="author" value="{{ request()->author ?? '' }}" class="form-item">
                            </td>
                        </tr>

                        <tr>
                            <th scope="row">E-mail</th>
                            <td class="text-left">
                                <input type="text" name="email" value="{{ request()->email ?? '' }}" class="form-item">
                            </td>

                            <th scope="row">Phone Number</th>
                            <td class="text-left">
                                <input type="text" name="phone" value="{{ request()->phone ?? '' }}" class="form-item">
                            </td>
                        </tr>


                        </tbody>
                    </table>
                </div>

                <input type="hidden" name="li_page" value="{{ $li_page }}" readonly>

                <div class="btn-wrap text-center">
                    <button type="submit" class="btn btn-type1 color-type17">검색</button>
                    <a href="{{ route('abstract', ['case' => request()->case]) }}" class="btn btn-type1 color-type18">검색 초기화</a>
                    <a href="{{ route('abstract.excel', request()->except(['page']) + ['case' => request()->case]) }}" class="btn btn-type1 color-type19">데이터 엑셀 백업</a>
                    <a href="{{ route('abstract.word', request()->except(['page']) + ['case' => request()->case]) }}" class="btn btn-type1 color-type20">워드 백업</a>
                    <a href="{{ route('abstract.wordZip', request()->except(['page']) + ['case' => request()->case]) }}" class="btn btn-type1 color-type21">일괄 워드 백업</a>

                    <a href="{{ route('abstract.fileZip', request()->except(['page']) + ['case' => request()->case]) }}" class="btn btn-type1 color-type3">Abstract Word File</a>
                    <a href="{{ route('abstract.figureZip', request()->except(['page']) + ['case' => request()->case]) }}" class="btn btn-type1 color-type4">Figures & Tables</a>
                </div>
            </fieldset>
        </form>

        <div class="table-wrap mb-50 ">
            <table class="cst-table abs-info-table">
                <colgroup>
                    <col style="width: 20%;">
                    <col style="width: 80%;">

                </colgroup>

                <thead>
                <tr>
                    <th colspan="2">
                        통계현황 <a href="javascript:;" class="btn btn-small color-type1 trigger">닫기</a>
                    </th>
                </tr>
                </thead>

                <tbody class="toggleArea">
                <tr>
                    <td>접수현황</td>
                    <td style="text-align: left;">
                        전체 : {{ $total_cnt ? number_format($total_cnt) : 0 }}건 |
                        Domestic : {{ $domestic_cnt ? number_format($domestic_cnt) : 0 }}건 |
                        Overseas : {{ $overseas_cnt ? number_format($overseas_cnt) : 0 }}건
                    </td>
                </tr>
                <tr>
                    <td>Abstract Type</td>
                    <td style="text-align: left;">
                        @foreach($abstractConfig['type'] as $key => $val)
                            {{ $val }} : {{ $typeCnt[$key] ?? 0 }}건 @unless($loop->last) | @endunless
                        @endforeach
                    </td>
                </tr>
                </tbody>
            </table>
        </div>

        <div class="list-contop text-right cf">
            <span class="cnt full-left">
                [총 <strong>{{ number_format($list->total()) }}</strong>명]
            </span>

            @include('admin.layouts.include.li_page')
        </div>

        @switch(request()->case)
            @case('elimination' /* 삭제 회원 */)
                @include('admin.abstracts.include.elimination-list')
                @break

            @default
                @include('admin.abstracts.include.default-list')
                @break
        @endswitch

        {{ $list->links('pagination::custom') }}
    </div>
    </section>
@endsection

@section('addScript')
    <script>
        const dataUrl = '{{ route('abstract.data') }}';

        const getPK = (_this) => {
            return $(_this).closest('tr').data('sid');
        }

        $(document).on('click', '.save', function () {
            const _field = $(this).data('field');
            const _val = $(`#${_field}`).val();

            // if(isEmpty(_val)){
            //     alert("시간을 입력해주세요.");
            //     return false;
            // }

            callAjax(dataUrl, {
                'case': 'time-save',
                'field': _field,
                'value': _val,
            });
        });

        $(document).on('click', '.reset', function () {
            const _field = $(this).data('field');
            const $input = document.querySelector(`#${_field}`);
            $input._flatpickr.clear();
            $(`#${_field}`).val('');
        });

        $(document).on('click', '.trigger', function(){
            const _isVisible = $(".toggleArea").is(":visible");
            if(_isVisible === true){
                $(".toggleArea").hide();
                $(this).text('열기');
            }else{
                $(".toggleArea").show();
                $(this).text('닫기');
            }
        });

        $(document).on('change', '.db-change', function () {
            callAjax(dataUrl, {
                'case': 'db-change',
                'sid': getPK(this),
                'field': $(this).data('field'),
                'value': $(this).val(),
            });
        });

    </script>

    @yield('regScript')
@endsection
