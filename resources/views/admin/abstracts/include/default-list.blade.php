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
            <col style="width: 6%;">
            <col style="width: 5%;">
        </colgroup>

        <thead>
        <tr>
            <th scope="col">No</th>
            <th scope="col">Abstract No</th>
            <th scope="col">Abstract Type</th>
            <th scope="col">ID</th>
            <th scope="col">Name<br>(Kor)</th>

            <th scope="col">Affiliation<br>(Kor)</th>
            <th scope="col">Presenting<br>Author</th>
            <th scope="col">Corresponding<br>Author</th>
            <th scope="col">Phone Number</th>
            <th scope="col">Abstract Title</th>

            <th scope="col">최초 등록일</th>
            <th scope="col">최종 수정일</th>
            <th scope="col">초록메일<br>재발송</th>
            <th scope="col">Word</th>
            <th scope="col">메모</th>

            <th scope="col">관리</th>
        </tr>
        </thead>

        <tbody>
        @forelse($list as $row)
            <tr data-sid="{{ $row->sid }}">
                <td>{{ $row->seq }}</td>
                <td>
                    <a href="{{ route('abstract.modify', ['sid' => $row->sid, 'step'=>'1']) }}" class="btn-admin call-popup" data-name="abstract-upsert" data-width="1100" data-height="900" style="color: #5a5ad7;">
                        {{ $row->reg_num ?? '' }}
                    </a>
                </td>
                <td>{{ $abstractConfig['type'][$row->type] ?? '' }}</td>
                <td>{{ $row->user->uid ?? '' }}</td>
                <td>{{ $row->user->first_name ?? '' }} {{ $row->user->last_name ?? '' }}<br>{{ $row->user->name_kr ?? '' }}</td>

                <td>{{ $row->user->affi ?? '' }}<br>{{ $row->user->sosok_kr ?? '' }}</td>
                <td>{{ $row->presenter->first_name ?? '' }} {{ $row->presenter->last_name ?? '' }}</td>

                @php
                    $corresponders = $row->corresponders;
                    $co_name = array();
                    foreach($corresponders as $co){
                        $co_name[] = $co['first_name'].' '.$co['last_name'];
                    }
                @endphp
                <td>{{ implode(', ', $co_name) }}</td>
                <td>{{ $row->presenter->phone ?? '' }}</td>
                <td>{{ $row->title ?? '' }}</td>


                <td>{{ !empty($row->created_at) ? $row->created_at->format('Y-m-d') : '' }}</td>
                <td>{{ !empty($row->updated_at) ? $row->updated_at->format('Y-m-d') : '' }}</td>
                <td>
                    @if(($row->complete ?? '') == 'Y')
                        <a href="{{ route('abstract.resend-mail', ['sid' => $row->sid]) }}" class="btn btn-small color-type1 call-popup" data-width="750" data-height="850" data-popup_name="resend-mail">
                            재발송
                        </a>
                    @endif
                </td>
                <td>
                    @if(($row->complete ?? '') == 'Y')
                    <a href="{{ route('abstract.wordIndividual', ['sid' => $row->sid]) }}" class="btn btn-small color-type2" >
                        다운로드
                    </a>
                    @endif
                </td>
                <td>
                    <a href="{{ route('abstract.memo', ['sid' => $row->sid]) }}" class="btn btn-small {{ empty($row->memo) ? 'color-type3' : 'color-type5' }} call-popup" data-name="registration-memo" data-width="600" data-height="470">
                        메모
                    </a>
                </td>

                <td>
                    <a href="{{ route('abstract.modify', ['sid' => $row->sid, 'step'=>1]) }}" class="btn-admin call-popup" data-name="abstract-upsert" data-width="1100" data-height="900">
                        <img src="/assets_admin/image/ic_modify.png" alt="수정">
                    </a>
                    <a href="javascript:void(0);" class="btn-admin btn-del">
                        <img src="/assets_admin/image/ic_del.png" alt="삭제">
                    </a>
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="14">등록정보가 없습니다.</td>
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
                    'case': 'abstract-delete',
                    'sid': getPK(this),
                });
            }
        });
    </script>
@endsection