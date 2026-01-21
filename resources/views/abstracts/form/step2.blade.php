<fieldset>
    <legend class="hide">Online Submission</legend>

    <div class="sub-tit-wrap">
        <h4 class="sub-tit">Abstract Details</h4>
    </div>
    <ul class="write-wrap">
        <li>
            <div class="form-tit"><strong class="required">*</strong> Abstract Type</div>
            <div class="form-con">
                <div class="radio-wrap cst">
                    @foreach($abstractConfig['type'] as $key => $row)
                        <label class="radio-group">
                            <input type="radio" name="type" id="type_{{ $key }}" value="{{ $key }}" {{ ($abs->type ?? '') == $key ? 'checked' : '' }}>{{ $row }}
                        </label>
                    @endforeach
                </div>
            </div>
        </li>
        <li>
            <div class="form-tit">Format</div>
            <div class="form-con">
                Original Research (Purpose/Methods/Results/Conclusion)
            </div>
        </li>
        <li>
            <div class="form-tit"><strong class="required">*</strong> 1<sup>st</sup> Topic</div>
            <div class="form-con">
                <select name="topic" id="topic" class="form-item">
                    <option value="">Select</option>
                    @foreach($abstractConfig['topic'] as $key => $val)
                        <option value="{{ $key }}" {{ ($abs->topic ?? '') == $key ? 'selected' : '' }}>{{ $val ?? '' }}</option>
                    @endforeach
                </select>
            </div>
        </li>
        <li>
            <div class="form-tit"><strong class="required">*</strong> 2<sup>nd</sup> Topic</div>
            <div class="form-con">
                <select name="subtopic" id="subtopic" class="form-item">
                    <option value="">Select</option>
                    @foreach($abstractConfig['subtopic'] as $key => $val)
                        <option value="{{ $key }}" {{ ($abs->subtopic ?? '') == $key ? 'selected' : '' }}>{{ $val ?? '' }}</option>
                    @endforeach
                </select>
            </div>
        </li>
        <li>
            <div class="form-tit"><strong class="required">*</strong> Abstract Title</div>
            <div class="form-con">
                <input type="text" class="form-item" name="title" id="title" value="{{ $abs->title ?? '' }}" noneKo upperCase>
                <input type="hidden" name="title_word" value="{{ $abs->title_word ?? '' }}" readonly>
                <p class="mt-10">
                    (<span class="text-red"><bb id="title_word">{{ $abs->title_word ?? 0 }}</bb></span>/250) 
                    minimum 25 / maximum 250 characters <br>
                    <span class="text-red">*Only the first letter of the title should start with a capital letter, except for proper nouns.</span>
                </p>
            </div>
        </li>
    </ul>
    <p class="text-right mt-40">
        <strong>
            <span class="text-skyblue" id="editor_word">{{ $abs->editor_word ?? 0 }}</span> / Up to 500 words
            <input type="hidden" class="form-item" name="editor_word" value="{{ $abs->editor_word ?? 0 }}" readonly>
        </strong>
    </p>
    <ul class="write-wrap">
        <li>
            <div class="form-tit bg-white"><strong class="required">*</strong> Purpose</div>
            <div class="form-con">
                <input type="hidden" value="0" class="tiny-word" readonly>
                <textarea name="purpose" id="purpose" class="form-item tinymce">{!! $abs->purpose ?? '' !!}</textarea>
            </div>
        </li>
        <li>
            <div class="form-tit bg-white"><strong class="required">*</strong> Methods</div>
            <div class="form-con">
                <input type="hidden" value="0" class="tiny-word" readonly>
                <textarea name="methods" id="methods" class="form-item tinymce">{!! $abs->methods ?? '' !!}</textarea>
            </div>
        </li>
        <li>
            <div class="form-tit bg-white"><strong class="required">*</strong> Results</div>
            <div class="form-con">
                <input type="hidden" value="0" class="tiny-word" readonly>
                <textarea name="results" id="results" class="form-item tinymce">{!! $abs->results ?? '' !!}</textarea>
            </div>
        </li>
        <li>
            <div class="form-tit bg-white"><strong class="required">*</strong> Conclusion</div>
            <div class="form-con">
                <input type="hidden" value="0" class="tiny-word" readonly>
                <textarea name="conclusion" id="conclusion" class="form-item tinymce">{!! $abs->conclusion ?? '' !!}</textarea>
            </div>
        </li>
        <li>
            <div class="form-tit bg-white"><strong class="required">*</strong> Keywords <br>(Up to 5 keywords)</div>
            <div class="form-con">
                <div class="form-group-text">
                    <input type="text" name="keyword1" id="keyword1" value="{{ $abs->keyword1 ?? '' }}" class="form-item">
                    <input type="text" name="keyword2" id="keyword2" value="{{ $abs->keyword2 ?? '' }}" class="form-item">
                    <input type="text" name="keyword3" id="keyword3" value="{{ $abs->keyword3 ?? '' }}" class="form-item">
                    <input type="text" name="keyword4" id="keyword4" value="{{ $abs->keyword4 ?? '' }}" class="form-item">
                    <input type="text" name="keyword5" id="keyword5" value="{{ $abs->keyword5 ?? '' }}" class="form-item">
                </div>
            </div>
        </li>
        <li>
            <div class="form-tit text-center">
                Upload Figure & Table (jpeg, jpg, png only) <span class="text-red">(Optional)</span> <br>
                <span class="text-red">*Up to 3 files.</span>
            </div>
        </li>
        <li>
            <div class="form-tit bg-white">Figure & Table 1</div>
            <div class="form-con">
                <div class="radio-wrap cst">
                    @foreach($abstractConfig['filetype'] as $key => $val)
                        <label class="radio-group">
                            <input type="radio" name="filetype1" id="filetype1_{{ $key }}" value="{{ $key }}" {{ ($abs->filetype1 ?? '') == $key ? 'checked' : '' }}>
                            {{ $val }}
                        </label>
                    @endforeach
                </div>
                <div class="filebox mt-10">
                    <input type="text" class="upload-name form-item" name="file1Name" id="file1Name" value="{{ $abs->filename1 ?? '' }}" placeholder="Select File" readonly="readonly">
                    <label for="file1" class="figure_label">Attach File</label>
                    <input type="file" name="file1" id="file1" class="file-upload" accept=".jpg, .jpeg, .png" data-accept="jpeg|jpg|png" {{ ($abs->filetype1 ?? '') == '' ? 'disabled' : '' }}>
                    <input type="hidden" name="file1_del" id="file1_del" value="" readonly="">

                    @if (!empty($abs->filename1))
                        <div class="attach-file">
                            <a href="{{ $abs->downloadUrl(1) }}" target="_blank" class="link">
                                {{ $abs->filename1 }}
                            </a>
                            <a href="javascript:;" class="btn-file-delete text-red">X</a>
                        </div>
                    @endif

                </div>
            </div>
        </li>
        <li>
            <div class="form-tit bg-white">Figure & Table 2</div>
            <div class="form-con">
                <div class="radio-wrap cst">
                    @foreach($abstractConfig['filetype'] as $key => $val)
                        <label class="radio-group">
                            <input type="radio" name="filetype2" id="filetype2_{{ $key }}" value="{{ $key }}" {{ ($abs->filetype2 ?? '') == $key ? 'checked' : '' }}>
                            {{ $val }}
                        </label>
                    @endforeach
                </div>
                <div class="filebox mt-10">
                    <input type="text" class="upload-name form-item" name="file2Name" id="file2Name" value="{{ $abs->filename2 ?? '' }}" placeholder="Select File" readonly="readonly">
                    <label for="file2" class="figure_label">Attach File</label>
                    <input type="file" name="file2" id="file2" class="file-upload" accept=".jpg, .jpeg, .png" data-accept="jpeg|jpg|png"
                           {{ ($abs->filetype2 ?? '') == '' ? 'disabled' : '' }}>
                    <input type="hidden" name="file2_del" id="file2_del" value="" readonly="">

                    @if (!empty($abs->filename2))
                        <div class="attach-file">
                            <a href="{{ $abs->downloadUrl(2) }}" target="_blank" class="link">
                                {{ $abs->filename2 }}
                            </a>
                            <a href="javascript:;" class="btn-file-delete text-red">X</a>
                        </div>
                    @endif
                </div>
            </div>
        </li>
        <li>
            <div class="form-tit bg-white">Figure & Table 3</div>
            <div class="form-con">
                <div class="radio-wrap cst">
                    @foreach($abstractConfig['filetype'] as $key => $val)
                        <label class="radio-group">
                            <input type="radio" name="filetype3" id="filetype3_{{ $key }}" value="{{ $key }}" {{ ($abs->filetype3 ?? '') == $key ? 'checked' : '' }}>
                            {{ $val }}
                        </label>
                    @endforeach
                </div>
                <div class="filebox mt-10">
                    <input type="text" class="upload-name form-item" name="file3Name" id="file3Name" value="{{ $abs->filename3 ?? '' }}" placeholder="Select File" readonly="readonly">
                    <label for="file3" class="figure_label">Attach File</label>
                    <input type="file" name="file3" id="file3" class="file-upload" accept=".jpg, .jpeg, .png" data-accept="jpeg|jpg|png" {{ ($abs->filetype3 ?? '') == '' ? 'disabled' : '' }}>
                    <input type="hidden" name="file3_del" id="file3_del" value="" readonly="">

                    @if (!empty($abs->filename3))
                        <div class="attach-file">
                            <a href="{{ $abs->downloadUrl(3) }}" target="_blank" class="link">
                                {{ $abs->filename3 }}
                            </a>
                            <a href="javascript:;" class="btn-file-delete text-red">X</a>
                        </div>
                    @endif
                </div>
            </div>
        </li>
        <li>
            <div class="form-tit text-center">
                Upload Abstract Word File <span class="text-red">(Optional)</span><br>
                <span class="text-red">*Please upload your abstract in a Word file so that the secretariat can refer to it.</span>
            </div>
        </li>
		
        <li>
            <div class="form-tit bg-white"> Abstract Word File</div>
            <div class="form-con">
                <div class="filebox">
                    <input type="text" class="upload-name form-item" name="file4Name" id="file4Name" value="{{ $abs->filename4 ?? '' }}" placeholder="Select File" readonly="readonly">
                    <label for="file4">Attach File</label>
                    <input type="file" name="file4" id="file4" class="file-upload" accept=".docx, .doc" data-accept="docx|doc">
                    <input type="hidden" name="file4_del" id="file4_del" value="" readonly="">

                    @if (!empty($abs->filename4))
                        <div class="attach-file">
                            <a href="{{ $abs->downloadUrl(4) }}" target="_blank" class="link">
                                {{ $abs->filename4 }}
                            </a>
                            <a href="javascript:;" class="btn-file-delete text-red">X</a>
                        </div>
                    @endif

                </div>
            </div>
        </li>
        <li>
            <div class="form-tit text-center">
                <strong class="required">*</strong> Do You Have Any Conflicts of Interest to Disclose? 
            </div>
        </li>
		<li>
            <div class="form-con">
                A conflict of interest occurs when an individual’s objectivity may be potentially compromised by a desire for financial gain, prominence, professional advancement, or a successful outcome. The APKASS 2026 Korea & ICKAS 2026 Organizing Committee strives to ensure that all content associated with the meeting is as balanced, objective, and evidence-based as possible. Since it can be difficult to distinguish between an actual conflict of interest and a perceived conflict of interest, authors are required to disclose any and all potential conflicts of interest.
            </div>
		</li>
        <li>
            <div class="form-con">
                <div class="radio-wrap cst full">
                    @foreach($abstractConfig['disclose'] as $key => $val)
                        <label class="radio-group">
                            <input type="radio" name="disclose" id="disclose_{{ $key }}" value="{{ $key }}" {{ ($abs->disclose ?? '') == $key ? 'checked' : '' }}>{{ $val }}
                        </label>
                    @endforeach

                    <div class="form-group-text mt-10 statement" id="disclose_etc_wrap" {{ ($abs->disclose ?? '') == 'N' ? 'disabled' : '' }} @if(($abs->disclose ?? 'N') == 'N') style="display: none;" @endif">
                        <p>
                            <strong>*Disclosure statement </strong><br>
                            Please disclose any conflicts of interest (COI) or financial support related to the presentation.
                            (ex. The business(es) or commercial enterprise(s) concerned, funding etc.)
                        </p>

                        <textarea name="disclose_etc" class="form-item" id="disclose_etc">{{ $abs->disclose_etc }}</textarea>
                    </div>
                </div>
            </div>
        </li>
        <li>
            <div class="form-tit text-center">
                <strong class="required">*</strong> Copyright Agreement
            </div>
        </li>
        <li>
            <div class="form-con">
                The Abstract Submitter grants the Organizers a royalty-free, perpetual, irrevocable, non-exclusive license to use, reproduce, publish, translate, distribute, and display the submitted abstract and related materials(including figures and tables), in print and electronic formats, for conference-related purposes.

            </div>
        </li>
        <li>
            <div class="form-con">
                <div class="radio-wrap cst">
                    @foreach($abstractConfig['agree'] as $key => $val)
                        <label class="radio-group">
                            <input type="radio" name="agree" id="agree_{{ $key }}" value="{{ $key }}" {{ ($abs->agree ?? '') == $key ? 'checked' : '' }}>{{ $val }}
                        </label>
                    @endforeach
                </div>
            </div>
        </li>
    </ul>
    
    @if(checkUrl() != 'admin')
    <ul class="write-wrap">
        <li>
            <div class="form-tit"><strong class="required">*</strong> Security Code</div>
            <div class="form-con">
                @include('components.captcha')
                <p class="text-blue mt-10">* For prevention of automatic program entry, please type the text on the left.</p>
            </div>
        </li>
    </ul>
    @endif

</fieldset>

@section('step2-script')
<script src="{{ asset('plugins/tinymce/tinymce.min.js') }}"></script>
{{--<script src="{{ asset('script/app/plupload-tinymce.common.js') }}?v={{ config('site.app.asset_version') }}"></script>--}}

<script>
    $(function () {
        tinyInit(500);
    });

    function tinyInit(max_word = null) {
        let _max_word = 500;
        if (max_word != null) {
            _max_word = max_word;
        }

        tinymce.init({
            promotion: false,
            selector: '.tinymce',
            menubar: false,
            plugins: [
                'advlist', 'autolink', 'lists', 'link', 'charmap', 'preview',
                'anchor', 'searchreplace', 'visualblocks', 'code', 'fullscreen',
                'insertdatetime', 'media', 'table', 'help', 'wordcount'
            ],
            // 툴바 커스텀: 위첨자, 아래첨자, 글머리 기호 추가
            // superscript: 위첨자, subscript: 아래첨자
            // bullist: 원형 글머리 기호, numlist: 숫자형 글머리 기호
            toolbar: 'undo redo | superscript subscript | bullist numlist | bold italic backcolor | removeformat | help',
            relative_urls: false,
            remove_script_host: false,
            images_upload_handler: function (blobInfo, success, failure) {
                failure('Image upload is disabled.');
            },
            file_picker_types: 'file',
            setup: function (editor) {
                // 1. 단어 수가 찼을 때 차단 (keydown)
                editor.on('keydown', function (e) {
                    // 제어 키 (백스페이스, 삭제, 화살표 등)는 항상 허용
                    const allowedKeys = [8, 46, 37, 38, 39, 40];
                    if (allowedKeys.includes(e.keyCode)) return;

                    // Ctrl/Cmd 조합키 허용 (복사, 전체선택 등)
                    if (e.ctrlKey || e.metaKey) return;

                    const maxWord = _max_word;
                    // 실시간으로 화면의 최신 합계 값을 가져옴
                    const currentTotal = parseInt($("[name='editor_word']").val()) || 0;

                    if (currentTotal >= maxWord) {
                        // 💡 여기서 한 번 더 체크: 공백을 입력하려 할 때 단어 수가 늘어날 것을 대비
                        e.preventDefault();
                        e.stopPropagation();
                        return false;
                    }
                });

                // 2. 글자가 써진 후 즉시 체크 및 초과분 삭제 (input)
                editor.on('input keyup paste change', function (e) {
                    // 유니코드 공백(\u00a0)과 &nbsp;를 일반 공백으로 치환하여 정확도 높임
                    let textContent = editor.getContent({format: 'text'}).replace(/\u00a0/g, ' ').replace(/\&nbsp;/g, ' ');

                    // [영어 전용 체크]
                    if (/[ㄱ-힣]/.test(textContent)) {
                        alert('Please enter English only.');
                        editor.setContent(textContent.replace(/[ㄱ-힣]/g, ''));
                        return;
                    }

                    const editorName = editor.getElement().getAttribute('name');
                    const lengthCheckEditor = ['purpose', 'methods', 'results', 'conclusion'];

                    if (lengthCheckEditor.includes(editorName)) {
                        // 단어 카운트 (공백 제외 순수 단어)
                        const wordsArray = textContent.match(/\S+/g) || [];
                        const currentWordCount = wordsArray.length;

                        const $editorEl = $(editor.getElement());
                        const targetTinyWord = $editorEl.closest('.form-con').find('.tiny-word');

                        // 현재 에디터 값 업데이트
                        targetTinyWord.val(currentWordCount);

                        // 전체 합계 계산
                        let totalCnt = 0;
                        $('.tiny-word').each(function () {
                            totalCnt += parseInt($(this).val()) || 0;
                        });

                        // 🚨 초과 시 강제 삭제 로직
                        if (totalCnt > _max_word) {
                            alert(`The abstract body must not exceed ${_max_word} words`);

                            const allowedInThisEditor = currentWordCount - (totalCnt - _max_word);

                            const body = editor.getBody();
                            const walker = editor.getDoc().createTreeWalker(body, NodeFilter.SHOW_TEXT, null, false);
                            let wordsAccumulated = 0;

                            while (walker.nextNode()) {
                                const node = walker.currentNode;
                                const nodeWords = node.nodeValue.match(/\S+/g) || [];

                                if (wordsAccumulated + nodeWords.length <= allowedInThisEditor) {
                                    wordsAccumulated += nodeWords.length;
                                } else {
                                    const keepCount = allowedInThisEditor - wordsAccumulated;
                                    // 단어 단위로 정확히 잘라내기
                                    if (keepCount > 0) {
                                        node.nodeValue = nodeWords.slice(0, keepCount).join(' ') + ' ';
                                    } else {
                                        node.nodeValue = '';
                                    }

                                    while (walker.nextNode()) {
                                        walker.currentNode.nodeValue = '';
                                    }
                                    break;
                                }
                            }

                            // 변경 사항 강제 반영 및 커서 위치 조정
                            editor.undoManager.add();
                            editor.save();

                            // 텍스트가 삭제되었으므로 합계를 max로 고정
                            totalCnt = _max_word;
                        }

                        // UI 업데이트
                        $('#editor_word').html(totalCnt);
                        $("[name='editor_word']").val(totalCnt);
                    }
                });
            }
        });
    }


    // $(document).on('change', '#topic', function() {
    //     const _val = $(this).val();
    //
    //     let ajaxData = {
    //         'case' : 'change-topic',
    //         'topic' : _val,
    //     };
    //
    //     callbackAjax(dataUrl, ajaxData, function(data, error) {
    //         if (data && data.result['res'] != 'NOT') {
    //             var items = data.result.items;
    //             var $sub_category = $("[name='subtopic']");
    //             $sub_category.empty();
    //             $sub_category.append('<option value="">Select</option>');
    //
    //             items.forEach(function(item) {
    //                 $sub_category.append('<option value="' + item.key + '">' + item.name + '</option>');
    //             });
    //         } else if (data) {
    //             // alert(data.result['msg']);
    //         }
    //     }, true);
    // });

    $(document).on('change', 'input[type=file]', function (e) {
        const name = $(this).attr('name');
        fileCheck(this, `#${name}_name`);
    });

    $(document).on('input', 'input[name=title]', function (e) {
        const $this = $(this);
        const maxLength = 250; // 최대 글자 수 제한
        let currentVal = $this.val();

        // 1. 공백, 특수문자 포함 전체 글자 수 계산
        let currentLength = currentVal.length;

        // 2. 화면 카운트 표시 업데이트
        $("#title_word").html(currentLength);
        $("[name='title_word']").val(currentLength);

        // 3. 250자가 넘는 순간 처리
        if (currentLength > maxLength) {
            // 즉시 알림 창 띄우기
            alert("The title should be less than 250 characters.");

            // 4. 251자부터는 강제로 잘라내기
            const truncatedVal = currentVal.substring(0, maxLength);
            $this.val(truncatedVal);

            // 잘라낸 후의 글자 수(250)를 다시 화면에 표시
            $("#title_word").html(maxLength);
            $("[name='title_word']").val(maxLength);

            return false;
        }
    });

    // $(document).on('keyup', 'input[name=title]', function (e) {
    //     const maxLength = 250;
    //     const length = $(this).val().length;
    //
    //     $("#title_word").html(length);
    //     $("[name='title_word']").val(length);
    //     if(length >= 250){
    //         alert("The title should be less than 250 words.");
    //         const truncatedVal = $(this).val().substring(0, maxLength);
    //         $(this).val(truncatedVal);
    //         return false;
    //     }
    // });

    $(document).on('click', '.btn-file-delete', function () {
        const name = $(this).closest('.filebox').find('input[type=file]').attr('name');
        const target = $(this).closest('.filebox').find('.attach-file');

        $(this).closest('.filebox').find('input[type=text]').val('');
        target.remove();
        $(`#${name}_del`).val('Y');
    });

    $(document).on('click', "[name^='filetype']", function() {
        const $container = $(this).closest('.form-con');
        $container.find('.file-upload').prop('disabled', false);
    });

    $(document).on('click', '.figure_label', function(e) {
        // 방법 1: 바로 옆에 있는 형제 요소 중에서 .file-upload를 찾음
        const $fileInput = $(this).siblings('.file-upload');

        // 만약 인풋이 disabled 상태라면
        if ($fileInput.is(':disabled')) {
            alert("Please select either “Figure” or “Table” before attaching a file.");

            // 라벨 클릭 시 파일창이 뜨는 기본 동작을 완전히 막으려면 아래 두 줄이 필요합니다.
            e.preventDefault();
            return false;
        }
    });

    $(document).on('change', "[name='disclose']", function() {
        const _val = $(this).val();

        if(_val == 'N'){
            $("#disclose_etc_wrap").hide();
            $("#disclose_etc").val('');
            $("#disclose_etc").prop('disabled',true);
        }else{
            $("#disclose_etc_wrap").show();
            $("#disclose_etc").prop('disabled',false);
        }
    });

    $(document).on('submit', form, function () {
        if ( !$("[name='type']").is(":checked") ) {
            alert('Please check Abstract Type.');
            $("[name='type']").focus();
            return false;
        }
        if ( isEmpty($("[name='topic']").val()) ) {
            alert('Please check 1st Topic.');
            $("[name='topic']").focus();
            return false;
        }
        if ( isEmpty($("[name='subtopic']").val()) ) {
            alert('Please check 2nd Topic.');
            $("[name='subtopic']").focus();
            return false;
        }
        if ( isEmpty($("[name='title']").val()) ) {
            alert('Please enter Abstract Title.');
            $("[name='title']").focus();
            return false;
        }

        //글자 수 체크 (25자 미만 또는 250자 초과 시)
        const titleVal = $("[name='title']").val().trim(); // 공백 제거 후 길이 측정
        const titleLen = titleVal.length;

        if (titleLen < 25 || titleLen > 250) {
            alert('The title should be between 25 and 250 characters.');
            $("[name='title']").focus();
            return false;
        }

        let tinyInvalid = false;
        $('.tinymce').each(function () {
            const id = $(this).attr('id');
            const ed = tinymce.get(id);
            const val = ed.getContent();

            if (isEmpty(val)) {
                tinyInvalid = true;
                alert(`Please enter ${id}.`);
                return false;
            }
        });

        if(tinyInvalid){
            return false;
        }

        if ( isEmpty($("#keyword1").val()) && isEmpty($("#keyword2").val()) && isEmpty($("#keyword3").val()) && isEmpty($("#keyword4").val()) && isEmpty($("#keyword5").val()) ) {
            alert('Please enter at least one keyword.');
            $("#keyword1").focus();
            return false;
        }

        // if ( isEmpty($("[name='file4Name']").val()) ) {
        //     alert('Please enter Abstract Word File.');
        //     $("[name='file4Name']").focus();
        //     return false;
        // }

        if ( !$("[name='disclose']").is(":checked") ) {
            alert('Please check Do you have any conflicts of interest to disclose?');
            $("[name='disclose']").focus();
            return false;
        }
        if ( $("[name='disclose']:checked").val() != 'N' ) {
            if ( isEmpty($("[name='disclose_etc']").val()) ) {
                alert('Please enter disclose.');
                $("[name='disclose']").focus();
                return false;
            }
        }
        if ( !$("[name='agree']").is(":checked") ) {
            alert('Please check Copyright Agreement.');
            $("[name='agree']").focus();
            return false;
        }

        //캡챠
        @if(checkUrl() != 'admin')
        if (isEmpty($("#captcha_input").val())) {
            alert('Please enter Security Check.');
            $("#captcha_input").focus();
            return false;
        }
        if ( $("#captcha_input").data('chk') == 'N' ) {
            alert('Please check Security Check.');
            $("#captcha_input").focus();
            return false;
        }
        @endif

        boardSubmit();
    });
</script>
@endsection