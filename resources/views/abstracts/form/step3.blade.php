<fieldset>
    <legend class="hide">Online Submission</legend>

    <div class="sub-tit-wrap">
        <h4 class="sub-tit">Author’s Information</h4>
    </div>
    <div class="table-wrap scroll-x touch-help">
        <table class="cst-table">
            <caption class="hide">테이블</caption>
            <colgroup>
                <col style="width: 6%;">
                <col style="width: 10%;">
                <col style="width: 10%;">
                <col style="width: 10%;">
                <col style="width: 20%;">
                <col style="width: 15%;">
                <col>
            </colgroup>
            <thead>
            <tr>
                <th>No. </th>
                <th>Role </th>
                <th>First Name </th>
                <th>Last Name </th>
                <th>E-mail </th>
                <th>Phone Number </th>
                <th>Department / Affiliation / Country</th>
            </tr>
            </thead>
            <tbody>
            @foreach($abs->authors as $key => $val)
                <tr>
                    <td>{{ $key+1 }} </td>
                    <td>
                        @if( ($val->presenter_yn ?? '') == 'Y' )
                            Presenter
                        @endif
                        @if( ($val->c_author_yn ?? '') == 'Y' )
                            Corresponding Author
                        @endif
                    </td>
                    <td>{{ $val->first_name ?? '' }} </td>
                    <td>{{ $val->last_name ?? '' }} </td>
                    <td>{{ $val->email ?? '' }} </td>
                    <td>{{ $val->phone ?? '' }} </td>
                    <td>
                        @if(!empty($val->affiliation))
                            @foreach($val->affiliation as $aff_key => $aff_val)
                                {{ $aff_val }}.{{ $abs->affiliations[$aff_val-1]->department ?? '' }}, {{ $abs->affiliations[$aff_val-1]->affi ?? '' }}, {{ $country_list[$abs->affiliations[$aff_val-1]->country]->name ?? '' }}
                                <br>
                            @endforeach
                        @endif
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>


    <div class="sub-tit-wrap">
        <h4 class="sub-tit">Abstract Details</h4>
    </div>
    <ul class="write-wrap">
        <li>
            <div class="form-tit"><strong class="required">*</strong> Abstract Type</div>
            <div class="form-con">{{ $abstractConfig['type'][$abs->type] ?? '' }}</div>
        </li>
        <li>
            <div class="form-tit"><strong class="required">*</strong> 1<sup>st</sup> Topic</div>
            <div class="form-con">{{ $abstractConfig['topic'][$abs->topic] ?? '' }}</div>
        </li>
        <li>
            <div class="form-tit"><strong class="required">*</strong> 2<sup>nd</sup> Topic</div>
            <div class="form-con">{{ $abstractConfig['subtopic'][$abs->subtopic] ?? '' }}</div>
        </li>
        <li>
            <div class="form-tit"><strong class="required">*</strong> Abstract Title</div>
            <div class="form-con">{!! $abs->title ?? '' !!}</div>
        </li>
        <li>
            <div class="form-tit"><strong class="required">*</strong> Purpose</div>
            <div class="form-con">{!! strip_tags($abs->purpose ?? '', "<p><br><sup><sub>") !!}</div>
        </li>
        <li>
            <div class="form-tit"><strong class="required">*</strong> Methods</div>
            <div class="form-con">{!! strip_tags($abs->methods ?? '', "<p><br><sup><sub>") !!}</div>
        </li>
        <li>
            <div class="form-tit"><strong class="required">*</strong> Results</div>
            <div class="form-con">{!! strip_tags($abs->results ?? '', "<p><br><sup><sub>") !!}</div>
        </li>
        <li>
            <div class="form-tit"><strong class="required">*</strong> Conclusion</div>
            <div class="form-con">{!! strip_tags($abs->conclusion ?? '', "<p><br><sup><sub>") !!}</div>
        </li>
        <li>
            <div class="form-tit"><strong class="required">*</strong> Keywords</div>
            <div class="form-con">{{ $abs->keyword1 ?? '' }} {{ $abs->keyword2 ? ','.$abs->keyword2 : '' }} {{ $abs->keyword3 ? ','.$abs->keyword3 : '' }} {{ $abs->keyword4 ? ','.$abs->keyword4 : '' }} {{ $abs->keyword5 ? ','.$abs->keyword5 : '' }}</div>
        </li>
        <li>
            <div class="form-tit">Figure & Table 1</div>
            <div class="form-con">
                @if(!empty($abs->filetype1) && !empty($abs->realfile1))
                    <a href="{{ $abs->downloadUrl(1) }}">{{ $abstractConfig['filetype'][$abs->filetype1] }} - {{ $abs->filename1 ?? '' }}</a>
                @endif
            </div>
        </li>
        <li>
            <div class="form-tit">Figure & Table 2</div>
            <div class="form-con">
                @if(!empty($abs->filetype2) && !empty($abs->realfile2) )
                    <a href="{{ $abs->downloadUrl(2) }}">{{ $abstractConfig['filetype'][$abs->filetype2] }} - {{ $abs->filename2 ?? '' }}</a>
                @endif
            </div>
        </li>
        <li>
            <div class="form-tit">Figure & Table 3</div>
            <div class="form-con">
                @if(!empty($abs->filetype3) && !empty($abs->realfile3))
                    <a href="{{ $abs->downloadUrl(3) }}">{{ $abstractConfig['filetype'][$abs->filetype3] }} - {{ $abs->filename3 ?? '' }}</a>
                @endif
            </div>
        </li>
        <li>
            <div class="form-tit">Abstract Word File</div>
            <div class="form-con"><a href="{{ $abs->downloadUrl(4) }}">{{ $abs->filename4 ?? '' }}</a></div>
        </li>
        <li>
            <div class="form-tit"><strong class="required">*</strong> Do you have any conflicts of interest to disclose?</div>
            <div class="form-con">
                {{ $abstractConfig['disclose'][$abs->disclose] ?? '' }}
                @if(!empty($abs->disclose_etc))
                    <br>
                    {!! $abs->disclose_etc ?? '' !!}
                @endif
            </div>
        </li>
        <li>
            <div class="form-tit"><strong class="required">*</strong> Copyright Agreement</div>
            <div class="form-con">{{ $abstractConfig['agree'][$abs->agree] ?? '' }}</div>
        </li>
    </ul>

    <ul class="write-wrap">
        <li>
            <div class="form-tit">Preview</div>
        </li>
        <li>
            <div class="form-con bg-grey">
                <ul class="list-type list-type-dot">
                    <li>This is the Preview page where you can review your abstract in full.</li>
                    <li>Please carefully check all content, especially special characters, symbols, superscripts, and subscripts, to ensure they are displayed correctly.</li>
                </ul>
            </div>
        </li>
    </ul>
    <div class="preview-wrap">
        <div class="preview-conbox">
            @if(strpos(request()->url(), 'mypage') !== false || checkUrl() == 'admin')
            <p class="subject">[{{ $abs->reg_num ?? '' }}]</p>
            @endif
            <p class="subject">[{{ $abstractConfig['topic'][$abs->topic] ?? '' }} {{ $abstractConfig['subtopic'][$abs->subtopic] ?? '' }}]</p>
            <p class="subject">[{{ $abstractConfig['type'][$abs->type] ?? '' }}]</p>
            <p class="title">{!! $abs->title ?? '' !!}</p>
            <p class="author">
                @foreach($abs->authors as $key => $val)
                    @php
                        // 1. 기초 데이터 준비
                        $isSingle = ($abs->authors->count() <= 1 && $abs->affiliations->count() <= 1);
                        $name = ($val->first_name ?? '') . ' ' . ($val->last_name ?? '');
                        $affi = (!empty($val->affiliation) && !$isSingle) ? '<sup>' . implode(',', $val->affiliation) . '</sup>' : '';
                        $isPresenter = (($val->presenter_yn ?? '') == 'Y');

                        // 2. HTML 조립 (공백 없이 밀착)
                        $html = '';
                        if ($isPresenter) $html .= '<u>';
                        $html .= $name;
                        if ($isPresenter) $html .= '</u>';
                        $html .= $affi;
                    @endphp

                    {!! $html !!}@if(!$loop->last), @endif
                @endforeach
            </p>
            <p class="author">
                @foreach($abs->affiliations as $key => $val)
                    @if(!$isSingle)
                        <sup>{{ $key + 1 }}</sup>
                    @endif
                    {{ $val->department ?? '' }}, {{ $val->affi ?? '' }}, {{ $country_list[$val->country]->name ?? '' }}

                    @if(!$loop->last)<br>@endif
                @endforeach
            </p>
            <div class="contents">
                <dl>
                    <dt>Purpose : </dt>
                    <dd>
                        <div>{!! strip_tags($abs->purpose ?? '', "<p><br><sup><sub>") !!}</div>
                    </dd>
                </dl>
                <dl>
                    <dt>Methods : </dt>
                    <dd>
                        <div>{!! strip_tags($abs->methods ?? '', "<p><br><sup><sub>") !!}</div>
                    </dd>
                </dl>
                <dl>
                    <dt>Results : </dt>
                    <dd>
                        <div>{!! strip_tags($abs->results ?? '', "<p><br><sup><sub>") !!}</div>
                    </dd>
                </dl>
                <dl>
                    <dt>Conclusion : </dt>
                    <dd>
                        <div>{!! strip_tags($abs->conclusion ?? '', "<p><br><sup><sub>") !!}</div>
                    </dd>
                </dl>
                <dl>
                    <dt>Keyword : </dt>
                    <dd>
                        <div>{{ $abs->keyword1 ?? '' }}{{ $abs->keyword2 ? ', '.$abs->keyword2 : '' }}{{ $abs->keyword3 ? ', '.$abs->keyword3 : '' }}{{ $abs->keyword4 ? ', '.$abs->keyword4 : '' }}{{ $abs->keyword5 ? ', '.$abs->keyword5 : '' }}</div>
                    </dd>
                </dl>
            </div>
        </div>
    </div>

</fieldset>

@section('step3-script')
    <script>
        $(document).on('submit', form, function () {
            boardSubmit();
        });
    </script>
@endsection