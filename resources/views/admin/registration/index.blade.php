@extends('admin.layouts.admin-layout')

@section('addStyle')
    <style>
    </style>
@endsection

@section('contents')
    <section id="container" class="inner-layer">
    <div class="sub-contents">

        <h2>- Registration List</h2>

        <div class="sub-tab-wrap">
            <ul class="sub-tab-menu cf">
                <li class="{{ request()->case == '' ? 'on' : '' }}">
                    <a href="{{ route('registration') }}">All Registration</a>
                </li>
                <li class="{{ request()->case == 'domestic' ? 'on' : '' }}">
                    <a href="{{ route('registration', ['case' => 'domestic']) }}">Korean</a>
                </li>
                <li class="{{ request()->case == 'overseas' ? 'on' : '' }}">
                    <a href="{{ route('registration', ['case' => 'overseas']) }}">Overseas</a>
                </li>
                <li class="{{ request()->case == 'elimination' ? 'on' : '' }}">
                    <a href="{{ route('registration', ['case' => 'elimination']) }}">Cancel list</a>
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
                    <th><div class="form-tit">Early Registration 시작 일시</div></th>
                    <td>
                        <div class="form-con">
                            <div class="form-group form-group-text n3">
                                <input type="text" name="sdate1" id="sdate1" class="form-item" value="{{ $registrationSetting->sdate1 ?? '' }}" datetimepicker readonly>
                                <a href="javascript:void(0);" class="btn btn-small color-type4 save" style="margin-top:2px" data-field="sdate1">저장</a>
                                <a href="javascript:void(0);" class="btn btn-small color-type10 reset" style="margin-top:2px" data-field="sdate1">Reset</a>
                            </div>
                        </div>
                    </td>
                    <th><div class="form-tit">Early Registration 마감 일시</div></th>
                    <td>
                        <div class="form-con">
                            <div class="form-group form-group-text n3">
                                <input type="text" name="edate1" id="edate1" class="form-item" value="{{ $registrationSetting->edate1 ?? '' }}" datetimepicker readonly>
                                <a href="javascript:void(0);" class="btn btn-small color-type4 save" style="margin-top:2px" data-field="edate1">저장</a>
                                <a href="javascript:void(0);" class="btn btn-small color-type10 reset" style="margin-top:2px" data-field="edate1">Reset</a>
                            </div>
                        </div>
                    </td>
                </tr>
                <tr>
                    <th><div class="form-tit">Regular Registration 시작 일시</div></th>
                    <td>
                        <div class="form-con">
                            <div class="form-group form-group-text n3">
                                <input type="text" name="sdate2" id="sdate2" class="form-item" value="{{ $registrationSetting->sdate2 ?? '' }}" datetimepicker readonly>
                                <a href="javascript:void(0);" class="btn btn-small color-type4 save" style="margin-top:2px" data-field="sdate2">저장</a>
                                <a href="javascript:void(0);" class="btn btn-small color-type10 reset" style="margin-top:2px" data-field="sdate2">Reset</a>
                            </div>
                        </div>
                    </td>
                    <th><div class="form-tit">Regular Registration 마감 일시</div></th>
                    <td>
                        <div class="form-con">
                            <div class="form-group form-group-text n3">
                                <input type="text" name="edate2" id="edate2" class="form-item" value="{{ $registrationSetting->edate2 ?? '' }}" datetimepicker readonly>
                                <a href="javascript:void(0);" class="btn btn-small color-type4 save" style="margin-top:2px" data-field="edate2">저장</a>
                                <a href="javascript:void(0);" class="btn btn-small color-type10 reset" style="margin-top:2px" data-field="edate2">Reset</a>
                            </div>
                        </div>
                    </td>
                </tr>
                </tbody>
            </table>
        </div>

        <form id="searchF" name="searchF" action="{{ route('registration', ['work_code'=>request()->work_code, 'case' => request()->case]) }}" class="sch-form-wrap">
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
                            <th scope="row">Country</th>
                            <td class="text-left">
                                <select name="country" id="country" class="form-item">
                                    <option value="">Country choice</option>
                                    @foreach($country_list as $key => $val)
                                        <option value="{{ $key }}" {{ ((request()->country ?? '') == $key) ? 'selected' : '' }}>{{ $val['name'] }}</option>
                                    @endforeach
                                </select>
                            </td>

                            <th scope="row">접수번호</th>
                            <td class="text-left">
                                <input type="text" name="reg_num" value="{{ request()->reg_num ?? '' }}" class="form-item">
                            </td>
                        </tr>

                        <tr>
                            <th scope="row">E-Mail (ID)</th>
                            <td class="text-left">
                                <input type="email" name="email" value="{{ request()->email ?? '' }}" class="form-item">
                            </td>

                            <th scope="row">등록자 이름</th>
                            <td class="text-left">
                                <input type="text" name="name_kr" value="{{ request()->name_kr ?? '' }}" class="form-item">
                            </td>

                        </tr>

                        <tr>
                            <th scope="row">등록상태</th>
                            <td class="text-left">
                                <select name="complete" id="complete" class="form-item">
                                    <option value="">All</option>
                                    @foreach($registrationConfig['complete'] as $key => $val)
                                        <option value="{{ $key }}" {{ ((request()->complete ?? '') == $key) ? 'selected' : '' }}>{{ $val }}</option>
                                    @endforeach
                                </select>
                            </td>

                            <th scope="row">등록구분</th>
                            <td class="text-left">
                                <select name="round" id="round" class="form-item">
                                    <option value="">All</option>
                                    @foreach($registrationConfig['round'] as $key => $val)
                                        <option value="{{ $key }}" {{ ((request()->round ?? '') == $key) ? 'selected' : '' }}>{{ $val }}</option>
                                    @endforeach
                                </select>
                            </td>
                        </tr>

                        <tr>
                            <th scope="row">Category</th>
                            <td class="text-left">
                                <select name="category" id="category" class="form-item">
                                    <option value="">All</option>
                                    @foreach($registrationConfig['category'] as $key => $val)
                                        <option value="{{ $key }}" {{ ((request()->category ?? '') == $key) ? 'selected' : '' }}>{{ $val }}</option>
                                    @endforeach
                                </select>
                            </td>

                            <th scope="row">결제방법</th>
                            <td class="text-left">
                                <select name="payment_method" id="payment_method" class="form-item">
                                    <option value="">All</option>
                                    @foreach($registrationConfig['payment_method'] as $key => $val)
                                        <option value="{{ $key }}" {{ ((request()->payment_method ?? '') == $key) ? 'selected' : '' }}>{{ $val }}</option>
                                    @endforeach
                                </select>
                            </td>
                        </tr>

                        <tr>
                            <th scope="row">입금상태</th>
                            <td class="text-left">
                                <select name="payment_status" id="payment_status" class="form-item">
                                    <option value="">All</option>
                                    @foreach($registrationConfig['payment_status'] as $key => $val)
                                        <option value="{{ $key }}" {{ ((request()->payment_status ?? '') == $key) ? 'selected' : '' }}>{{ $val }}</option>
                                    @endforeach
                                </select>
                            </td>

                            <th scope="row"></th>
                            <td class="text-left">
                            </td>
                        </tr>


                        </tbody>
                    </table>
                </div>

                <input type="hidden" name="li_page" value="{{ $li_page }}" readonly>

                <div class="btn-wrap text-center">
                    <button type="submit" class="btn btn-type1 color-type17">검색</button>
                    <a href="{{ route('registration', ['case' => request()->case]) }}" class="btn btn-type1 color-type18">검색 초기화</a>
                    <a href="{{ route('registration.excel', request()->except(['page']) + ['case' => request()->case]) }}" class="btn btn-type1 color-type19">데이터 엑셀 백업</a>
                    <a href="{{ route('registration.fileZip', request()->except(['page']) + ['case' => request()->case]) }}" class="btn btn-type1 color-type3">업로드 파일 일괄 다운로드</a>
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
                    <td>Status</td>
                    <td style="text-align: left;">
                        @foreach(collect($registrationConfig['payment_status'])->except(['F']) as $key => $val)
                            {{ $val }} : {{ number_format($statusCnt[$key] ?? 0) }}건
                            @unless($loop->last) | @endunless
                        @endforeach
                    </td>
                </tr>
                <tr>
                    <td>Country</td>
                    <td style="text-align: left;">
                        @foreach($country_list as $sid => $country)
                            {{ $country->name }} : {{ $countryCnt[$sid] ?? 0 }}건

                            @if(!$loop->last)
                                |
                            @endif

                            @if(($loop->iteration % 6) === 0)
                                <br>
                            @endif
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
                @include('admin.registration.include.elimination-list')
                @break

            @default
                @include('admin.registration.include.default-list')
                @break
        @endswitch

        {{ $list->links('pagination::custom') }}
    </div>
    </section>
@endsection

@section('addScript')
    <script>
        const dataUrl = '{{ route('registration.data') }}';

        const getPK = (_this) => {
            return $(_this).closest('tr').data('sid');
        }

        $(function () {
            $(".toggleArea").hide();
            $(".trigger").text('열기');
        });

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
