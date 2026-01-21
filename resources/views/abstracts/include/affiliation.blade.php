@if(empty($abs->sid))
    <div class="table-wrap write-wrap target-affiliation">
        <table class="cst-table">
            <caption class="hide">Affiliation(s)</caption>
            <colgroup>
                <col style="width:220px;">
                <col>
            </colgroup>
            <tbody>

            <input type="hidden" name="affiliation_ord[]" value="{{ $eq ?? 1 }}">
            <tr>
                <th colspan="2" class="text-left bg-skyblue2">
                    <bb class="affiliation-eq">Affiliation #{{ $eq ?? 1 }}</bb>
                @if(($eq ?? 1) != 1)
                    <a href="javascript:;" class="btn btn-small color-type8 affiliation-delete">Delete</a>
                @endif
                </th>
            </tr>
            <tr>
                <th class="bg-skyblue text-left"><strong class="required">*</strong> Country</th>
                <td class="form-con">
                    <select name="country[]" id="country_{{ $eq ?? 1 }}" class="form-item">
                        <option value="">Select</option>
                        @foreach($country_list as $key => $val)
                            <option value="{{ $val['sid'] }}" >{{ $val['name'] }}</option>
                        @endforeach
                    </select>
                </td>
            </tr>
            <tr>
                <th class="bg-skyblue text-left"><strong class="required">*</strong> Department</th>
                <td>
                    <input type="text" class="form-item" name="department[]" id="department_{{ $eq ?? 1 }}" noneKo>
                </td>
            </tr>
            <tr>
                <th class="bg-skyblue text-left"><strong class="required">*</strong> Affiliation</th>
                <td>
                    <input type="text" class="form-item" name="affi[]" id="affi_{{ $eq ?? 1 }}" noneKo>
                </td>
            </tr>
            </tbody>
        </table>
    </div>
@else
    @forelse($abs->affiliations as $key => $row)

        <div class="table-wrap write-wrap target-affiliation">
            <table class="cst-table">
                <caption class="hide">Affiliation(s)</caption>
                <colgroup>
                    <col style="width:220px;">
                    <col>
                </colgroup>
                <tbody>

                    <input type="hidden" name="affiliation_ord[]" value="{{ $eq ?? 1 }}">
                    <tr>
                        <th colspan="2" class="text-left bg-skyblue2 affiliation-eq">
                            <bb class="affiliation-eq">Affiliation #{{ $key+1 ?? ($eq ?? 1) }}</bb>
                            @if( $key ?? ($eq ?? 1) != 1)
                                <a href="javascript:;" class="btn btn-small color-type8 affiliation-delete">Delete</a>
                            @endif
                        </th>
                    </tr>

                    <tr>
                        <th class="bg-skyblue text-left"><strong class="required">*</strong> Country</th>
                        <td class="form-con">
                            <select name="country[]" id="country_{{ $key ?? 1 }}" class="form-item">
                                <option value="">Select</option>
                                @foreach($country_list as $ckey => $val)
                                    <option value="{{ $val['sid'] }}" {{ ($row->country ?? '') == $val['sid'] ? 'selected' : '' }}>{{ $val['name'] }}</option>
                                @endforeach
                            </select>
                        </td>
                    </tr>
                    <tr>
                        <th class="bg-skyblue text-left"><strong class="required">*</strong> Department</th>
                        <td class="form-con">
                            <input type="text" class="form-item" name="department[]" id="department_{{ $key ?? 1 }}" value="{{ $row->department ?? '' }}" noneKo>
                        </td>
                    </tr>
                    <tr>
                        <th class="bg-skyblue text-left"><strong class="required">*</strong> Affiliation</th>
                        <td class="form-con">
                            <input type="text" class="form-item" name="affi[]" id="affi_{{ $key ?? 1 }}" value="{{ $row->affi ?? '' }}" noneKo>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    @empty
    @endforelse
@endif