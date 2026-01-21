@if(empty($abs->sid))
    <tr class="target-author" data-sid="">
        <input type="hidden" name="author_ord[]" value="{{ ($eq ?? 1) }}">
        <td class="author-eq">{{ ($eq ?? 1) }}</td>
        <td>
{{--            <div class="checkbox-wrap cst text-center">--}}
{{--                <label class="checkbox-group">--}}
{{--                    <input type="checkbox" name="" id="" checked>--}}
{{--                </label>--}}
{{--            </div>--}}
            <div class="radio-wrap cst text-center">
                <label for="presenter_yn_{{ ($eq ?? 1) }}" class="radio-group">
                    <input type="radio" name="presenter_yn" id="presenter_yn_{{ ($eq ?? 1) }}" value="{{ ($eq ?? 1) }}" >
                </label>
            </div>
        </td>
        <td>
            <div class="checkbox-wrap cst text-center">
                <label for="c_author_yn_{{ ($eq ?? 1) }}" class="checkbox-group">
                    <input type="checkbox" name="c_author_yn[]" id="c_author_yn_{{ ($eq ?? 1) }}" value="{{ ($eq ?? 1) }}" >
                </label>
            </div>
        </td>
        <td>
            <input type="text" name="first_name[]" id="" class="form-item" noneKo upperCase>
        </td>
        <td>
            <input type="text" name="last_name[]" id="" class="form-item" noneKo upperCase>
        </td>
        <td>
            <input type="text" name="email[]" id="" class="form-item" emailOnly>
        </td>
        <td>
            <input type="text" name="phone[]" id="" class="form-item" onlyNumber >
        </td>
        <td>
            <div class="checkbox-wrap cst">
                @for($i = 1; $i <= $maxAddCnt; $i++)
                    <div class="checkbox-wrap cst affiliation-checkbox" style="display: {{ ($affiliations_count ?? 1) >= $i ? 'inline-block' : 'none' }}">
                        <label for="affiliation_check_{{ ($eq ?? 1) }}_{{ $i }}" class="checkbox-group">
                            <input type="checkbox" name="affiliation_check_{{ ($eq ?? 1) }}[]" id="affiliation_check_{{ ($eq ?? 1) }}_{{ $i }}" value="{{ $i }}" >{{ $i }}
                        </label>
                    </div>
                @endfor
            </div>
        </td>
        <td>
            <div class="btn-wrap mt-0 text-center">
                <a href="javascript:;" onclick="move_order(this,'up');" class="btn btn-small color-type1 btn-line font-suit">▲</a>
                <a href="javascript:;" onclick="move_order(this,'down');" class="btn btn-small color-type1 btn-line font-suit">▼</a>
            </div>
        </td>
        <td>
            <div class="btn-wrap mt-0 text-center">
                @if(($eq ?? 1) != 1)
                    <a href="#n" class="btn btn-small color-type2 author-delete">Delete</a>
                @endif
            </div>
        </td>
    </tr>
@else
    @forelse($abs->authors as $key => $row)
        <tr class="target-author">
            <input type="hidden" name="author_ord[]" value="{{ $key+1 ?? ($eq ?? 1) }}">
            <td class="author-eq">{{ $key+1 ?? ($eq ?? 1) }}</td>
            <td>
                <div class="radio-wrap cst text-center">
                    <label for="presenter_yn_{{ $key+1 ?? ($eq ?? 1) }}" class="radio-group">
                        <input type="radio" name="presenter_yn" id="presenter_yn_{{ $key+1 ?? ($eq ?? 1) }}" value="{{ $key+1 ?? ($eq ?? 1) }}" {{ ($row->presenter_yn ?? 'N') == 'Y' ? 'checked' : '' }} >
                    </label>
                </div>
            </td>
            <td>
                <div class="checkbox-wrap cst text-center">
                    <label for="c_author_yn_{{ $key+1 ?? ($eq ?? 1) }}" class="checkbox-group">
                        <input type="checkbox" name="c_author_yn[]" id="c_author_yn_{{ $key+1 ?? ($eq ?? 1) }}" value="{{ $key+1 ?? ($eq ?? 1) }}" {{ ($row->c_author_yn ?? 'N') == 'Y' ? 'checked' : '' }} >
                    </label>
                </div>
            </td>
            <td>
                <input type="text" name="first_name[]" id="" value="{{ $row->first_name ?? '' }}" class="form-item" noneKo upperCase>
            </td>
            <td>
                <input type="text" name="last_name[]" id="" value="{{ $row->last_name ?? '' }}" class="form-item" noneKo upperCase>
            </td>
            <td>
                <input type="text" name="email[]" id="" value="{{ $row->email ?? '' }}" class="form-item" emailOnly>
            </td>
            <td>
                <input type="text" name="phone[]" id="" value="{{ $row->phone ?? '' }}" class="form-item" onlyNumber >
{{--                <input type="text" name="phone[]" id="" value="{{ $row->phone ?? '' }}" class="form-item" onlyNumber {{ ($row->presenter_yn ?? 'N') == 'Y' ? '' : 'disabled' }}>--}}
            </td>
            <td>
                <div class="checkbox-wrap cst">
                    @for($i = 1; $i <= $maxAddCnt; $i++)
                        <div class="checkbox-wrap cst affiliation-checkbox" style="display: {{ ($abs->affiliations->count() ?? 1) >= $i ? 'inline-block' : 'none' }}">
                            <label for="affiliation_check_{{ $key+1 ?? ($eq ?? 1) }}_{{ $i }}" class="checkbox-group">
                                <input type="checkbox" name="affiliation_check_{{ $key+1 ?? ($eq ?? 1) }}[]" id="affiliation_check_{{ $key+1 ?? ($eq ?? 1) }}_{{ $i }}" value="{{ $i }}" {{ in_array($i, ($row->affiliation ?? [])) ? 'checked' : '' }} >{{ $i }}
                            </label>
                        </div>
                    @endfor
                </div>
            </td>
            <td>
                <div class="btn-wrap mt-0 text-center">
                    <a href="javascript:;" onclick="move_order(this,'up');" class="btn btn-small color-type1 btn-line font-suit">▲</a>
                    <a href="javascript:;" onclick="move_order(this,'down');" class="btn btn-small color-type1 btn-line font-suit">▼</a>
                </div>
            </td>
            <td>
                <div class="btn-wrap mt-0 text-center">
                    @if( $key ?? ($eq ?? 1) != 1)
                        <a href="#n" class="btn btn-small color-type2 author-delete">Delete</a>
                    @endif
                </div>
            </td>
        </tr>
    @empty
    @endforelse
@endif