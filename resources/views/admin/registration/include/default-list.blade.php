<div class="table-wrap" style="margin-top: 10px;">
    <table class="cst-table list-table">
        <caption class="hide">목록</caption>

        <colgroup>
            <col style="width: 6%;">
            <col style="width: 6%;">
            <col style="width: 6%;">
            <col style="width: 6%;">
            <col style="width: 6%;">

            <col style="width: 6%;">
            <col style="width: 8%;">
            <col style="width: 10%;">
            <col style="width: 8%;">
            <col style="width: 7%;">

            <col style="width: 6%;">
            <col style="width: 6%;">
            <col style="width: 6%;">
            <col style="width: 6%;">
            <col style="width: 5%;">

            <col style="width: 7%;">
            <col style="width: 5%;">
            <col style="width: 5%;">
        </colgroup>

        <thead>
        <tr>
            <th scope="col">No</th>
            <th scope="col">회원번호</th>
            <th scope="col">접수번호</th>
            <th scope="col">등록상태</th>
            <th scope="col">등록구분</th>

            <th scope="col">ID</th>
            <th scope="col">Name<br>(Kor)</th>
            <th scope="col">Country</th>
            <th scope="col">Category</th>
            <th scope="col">등록비</th>

            <th scope="col">등록일</th>
            <th scope="col">결제방법</th>
            <th scope="col">입금상태</th>
            <th scope="col">입금예정일<br>입금완료일</th>
            <th scope="col">Abstract</th>

            <th scope="col">Mail재발송</th>
            <th scope="col">메모</th>
            <th scope="col">관리</th>
        </tr>
        </thead>

        <tbody>
        @forelse($list as $row)
            <tr data-sid="{{ $row->sid }}">
                <td>{{ $row->seq }}</td>
                <td>
                    <a href="{{ route('member.modify', ['sid' => $row->user_sid]) }}" class="call-popup" data-width="900" data-height="1200" style="color: #5a5ad7;">
                        S-{{ str_pad($row->user->sid ?? 1, 4, '0', STR_PAD_LEFT) }}
                    </a>
                </td>
                <td><a href="{{ route('registration.modify', ['sid' => $row->sid]) }}" class="btn-admin call-popup" data-name="abstract-upsert" data-width="1100" data-height="900">{{ $row->reg_num ?? '' }}</a></td>

                <td>
                    <select name="complete" id="complete" class="form-item select-complete">
                        <option value="">All</option>
                        @foreach($registrationConfig['complete'] as $key => $val)
                            <option value="{{ $key }}" {{ (($row->complete ?? '') == $key) ? 'selected' : '' }}>{{ $val }}</option>
                        @endforeach
                    </select>
                </td>
                <td>
                    <select name="round" id="round" class="form-item select-round">
                        <option value="">All</option>
                        @foreach($registrationConfig['round'] as $key => $val)
                            <option value="{{ $key }}" {{ (($row->round ?? '') == $key) ? 'selected' : '' }}>{{ $val }}</option>
                        @endforeach
                    </select>
                </td>

                <td>{{ $row->user->uid ?? '' }}</td>
                <td>{{ $row->user->first_name ?? '' }}{{ $row->user->last_name ?? '' }}<br>{{ $row->user->name_kr ?? '' }}</td>
                <td>{{ $country->firstWhere('sid', $row->user->country)->name ?? '-' }}</td>
                <td>
                    {{ $registrationConfig['category'][$row->category] ?? '' }}
                    <br>
                    @if($row->category == 'A')
                        <a href="{{ $row->downloadUrl(1) }}" class="btn btn-small color-type11">
                            File Down
                        </a>
                    @endif
                    @if($row->category == 'C' || $row->category == 'D' || $row->category == 'E' || $row->category == 'F' || $row->category == 'G')
                        <a href="{{ $row->downloadUrl(2) }}" class="btn btn-small color-type11">
                            File Down
                        </a>
                    @endif
                    @if($row->category == 'H' || $row->category == 'I')
                        <a href="{{ $row->downloadUrl(3) }}" class="btn btn-small color-type11">
                            File Down
                        </a>
                    @endif
                </td>

                <td>
                    {{ $registrationConfig['price_unit'][$row->price_unit] }} {{  number_format($row->tot_price) ?? '' }}
                </td>
                <td>{{ !empty($row->complete_at) ? substr($row->complete_at,0,10) : '' }}</td>
                <td>
                    <select name="payment_method" id="round" class="form-item select-payment-method">
                        <option value="">All</option>
                        @foreach($registrationConfig['payment_method'] as $key => $val)
                            <option value="{{ $key }}" {{ (($row->payment_method ?? '') == $key) ? 'selected' : '' }}>{{ $val }}</option>
                        @endforeach
                    </select>
                </td>
                <td>
                    <select name="payment_status" id="" class="form-item select-payment-status">
                        @foreach($registrationConfig['payment_status'] as $key => $val)
                            <option value="{{ $key }}" {{ (($row->payment_status ?? '') == $key) ? 'selected' : '' }}>{{ $val }}</option>
                        @endforeach
                    </select>
                    @if( ($row->payment_status ?? '') == 'C')
                        <a href="{{ route('registration.receipt', ['sid' => $row->sid]) }}" class="btn btn-small color-type12 call-popup" data-width="900" data-height="850" data-name="reg-receipt">
                            Receipt
                        </a>
                    @endif
                </td>
                <td>
                    @switch( $row->payment_status)
                        @case('C')
                            {{ $row->payment_at ?? '' }}
                            @break
                        @case('N')
                            {{ $row->send_date ?? '' }}<br>
                            {{ $row->payment_at ?? '' }}
                            @break
                        @case('F')
                            {{ $row->payment_at ?? '' }}
                            @break
                    @endswitch
                </td>
                <td>
                    {{ optional($row->abs)->isNotEmpty() ? 'O' : 'X' }}
                </td>
                <td>
                    <a href="{{ route('registration.resend', ['sid' => $row->sid]) }}" class="btn btn-small color-type10 call-popup" data-width="900" data-height="850" data-name="resend-mail">
                        Resend
                    </a>
                </td>
                <td>
                    <a href="{{ route('registration.memo', ['sid' => $row->sid]) }}" class="btn btn-small {{ empty($row->memo) ? 'color-type3' : 'color-type5' }} call-popup" data-name="registration-memo" data-width="600" data-height="470">
                        메모
                    </a>
                </td>
                <td>
                    <a href="{{ route('registration.modify', ['sid' => $row->sid]) }}" class="btn-admin call-popup" data-name="abstract-upsert" data-width="1100" data-height="900">
                        <img src="/assets_admin/image/ic_modify.png" alt="수정">
                    </a>
                    <a href="javascript:void(0);" class="btn-admin btn-del">
                        <img src="/assets_admin/image/ic_del.png" alt="삭제">
                    </a>
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="18">등록정보가 없습니다.</td>
            </tr>
        @endforelse
        </tbody>
    </table>
</div>

@section('regScript')
    <script>
        $(document).on('click', '.btn-del', function () {
            if (confirm('데이터 삭제 하시겠습니까?')) {
                callAjax(dataUrl, {
                    'case': 'registration-delete',
                    'sid': getPK(this),
                });
            }
        });

        $(document).on('change', '.select-complete', function () {
            const _this = this;
            const value = $(_this).val();

            callAjax(dataUrl, {
                'case': 'db-change',
                'field': 'complete',
                'value': value,
                'sid': getPK(_this),
            });
        });

        $(document).on('change', '.select-round', function () {
            const _this = this;
            const value = $(_this).val();

            callAjax(dataUrl, {
                'case': 'db-change',
                'field': 'round',
                'value': value,
                'sid': getPK(_this),
            });
        });

        $(document).on('change', '.select-payment-method', function () {
            const _this = this;
            const value = $(_this).val();

            callAjax(dataUrl, {
                'case': 'db-change',
                'field': 'payment_method',
                'value': value,
                'sid': getPK(_this),
            });
        });

        $(document).on('change', '.select-payment-status', function () {
            const _this = this;
            const value = $(_this).val();

            callAjax(dataUrl, {
                'case': 'db-change',
                'field': 'payment_status',
                'value': value,
                'sid': getPK(_this),
            });
        });
    </script>
@endsection