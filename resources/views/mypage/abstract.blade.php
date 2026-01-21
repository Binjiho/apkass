@extends('layouts.web-layout')

@section('addStyle')
@endsection

@section('contents')
    <article class="sub-contents">
        <div class="sub-conbox inner-layer">

            <div class="sub-tit-wrap">
                <h4 class="sub-tit">Abstract Submission</h4>
            </div>

            <div class="table-wrap scroll-x touch-help">
                <table class="cst-table">
                    <caption class="hide">테이블</caption>
                    <colgroup>
                        <col style="width: 15%;">
                        <col>
                        <col style="width: 15%;">
                        <col style="width: 15%;">
                        <col style="width: 200px;">
                        <col style="width: 100px;">
                    </colgroup>
                    <thead>
                    <tr>
                        <th>Abstract No.</th>
                        <th>Abstract Title</th>
                        <th>Presentation Type</th>
                        <th>Status</th>
                        <th>Review / Modify</th>
                        <th>Delete</th>
                    </tr>
                    </thead>
                    <tbody>
                    @forelse($list as $row)
                    <tr data-sid="{{ $row->sid }}">
                        <td>{{ $row->reg_num ?? '' }}</td>
                        <td>{!! $row->title ?? '' !!}</td>
                        <td>{{ $abstractConfig['type'][$row->type] ?? '' }}</td>
                        <td>
                            @if(($row->del ?? '') == 'N')
                                <span class="text-blue">Complete</span>
                            @else
                                <span class="text-red">Withdraw</span>
                            @endif
                        </td>
                        <td>
                            @if(($row->del ?? '') == 'N')
                            <div class="btn-wrap mt-0">
                                <a href="{{ route('abstract.preview',['sid'=>$row->sid]) }}" class="btn btn-small color-type3 btn-line call-popup" data-name="abstract-preview" data-width="950" data-height="900">Preview</a>
                                @if( (\Carbon\Carbon::now()->between($abstractSetting['sdate'], $abstractSetting['edate'])) || masterIp() === true )
                                <a href="{{ route('abstract.modify',['sid'=>$row->sid, 'step'=>1]) }}" class="btn btn-small color-type5 btn-line">Modify</a>
                                @endif
                            </div>
                            @endif
                        </td>
                        <td>
                            @if(($row->del ?? '') == 'N')
                            @if( (\Carbon\Carbon::now()->between($abstractSetting['sdate'], $abstractSetting['edate'])) || masterIp() === true )
                            <a href="#n" class="btn btn-small color-type2 btn-del">Delete</a>
                            @endif
                            @endif
                        </td>
                    </tr>
                    @empty
                    @endforelse
                    </tbody>
                </table>
            </div>

        </div>
    </article>
@endsection

@section('addScript')
    <script>
        const dataUrl = '{{ route('mypage.data') }}';

        const getPK = (_this) => {
            return $(_this).closest('tr').data('sid');
        }

        $(document).on('click', '.btn-del', function () {
            if (confirm('Are you sure you want to delete it?')) {
                callAjax(dataUrl, {
                    'case': 'abstract-delete',
                    'sid': getPK(this),
                });
            }
        });
    </script>
@endsection
