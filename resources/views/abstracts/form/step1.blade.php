<fieldset>
    <legend class="hide">Online Submission</legend>

    <div class="sub-tit-wrap">
        <h4 class="sub-tit">Affiliation(s)</h4>
    </div>
    <ul class="list-type list-type-dot">
        <li>Please enter all affiliation information on this page.</li>
        <li>To add author affiliation information, please click the <span class="btn btn-small color-type3" id="btn-addAffiliation">+ Add Affiliation</span> button below to enter the affiliation.</li>
        <li>Affiliation number will be assigned in the order of entry.</li>
		
    </ul>
    <div class="btn-wrap text-right mb-10 mt-10">
        <a href="javascript:setAffiliation()" class="btn btn-small color-type8">Use My Affiliation</a>
        <a href="javascript:addAffiliation()" class="btn btn-small color-type3">+ Add Affiliation</a>
    </div>
    <ul class="write-wrap">
        @include('abstracts.include.affiliation')
    </ul>

    <div class="sub-tit-wrap">
        <h4 class="sub-tit">Author’s Information</h4>
    </div>
    <ul class="list-type list-type-dot">
        <li>To add author information, please click the <span class="btn btn-small color-type3" id="btn-addAuthor">+ Add Author(s)</span> button below and enter the author details.</li>
        <li>Authors will be printed in the order of your input.</li>
		<li>The Presenter and all Corresponding Authors are required to provide their [E-mail] address and [Phone Number].</li>
		<li>For all other authors, providing their [E-mail] address and [Phone Number] is optional.</li>
    </ul>
    <div class="btn-wrap text-right mb-10 mt-10">
        <a href="javascript:setAuthor()" class="btn btn-small color-type8">I am a presenter</a>
        <a href="javascript:addAuthor()" class="btn btn-small color-type3">+ Add Author(s)</a>
    </div>
    <div class="table-wrap write-wrap">
        <table class="cst-table">
            <caption class="hide">Author’s Information</caption>
            <colgroup>
                <col style="width:5%;">
                <col style="width:8%;">
                <col style="width:10%;">
                <col>
                <col>
                <col style="width:18%;">
                <col style="width:14%;">
                <col style="width:8%;">
                <col style="width:80px;">
                <col style="width:92px;">
            </colgroup>
            <thead>
            <tr>
                <th>NO</th>
                <th>Presenter</th>
                <th>Corresponding Author</th>
                <th>First Name</th>
                <th>Last Name</th>
                <th>E-mail</th>
                <th>Phone Number</th>
                <th>Affiliation</th>
                <th>Order</th>
                <th>Del</th>
            </tr>
            </thead>
            <tbody>

            @include('abstracts.include.author')

            </tbody>
        </table>
    </div>
</fieldset>

@section('step1-script')
    <script>
        const maxAddCnt = {{ $maxAddCnt }};

        $(document).on('click', "#btn-addAffiliation", function() {
            addAffiliation();
        });

        $(document).on('click', "#btn-addAuthor", function() {
            addAuthor();
        });

        // $(document).on('click', "[name='presenter_yn']", function() {
        //     $("[name='phone[]']").val('');
        //     $("[name='phone[]']").prop("disabled",true);
        //
        //     $(this).closest('tr').find("[name='phone[]']").prop("disabled",false);
        // });

        const setAffiliation = () => {
            const target = $(".target-affiliation").eq(0);
            target.find("[name='country[]']").val( '{{ thisUser()->country ?? '1' }}' );
            target.find("[name='department[]']").val( '' );
            target.find("[name='affi[]']").val( '{{ thisUser()->affi ?? '' }}' );
        }

        const setAuthor = () => {
            const target = $(".target-author").eq(0);
            // const _val = target.find("[name='author_ord[]']").val();
            $("[name='presenter_yn']").prop('checked',false);
            target.find("[name='presenter_yn']").prop('checked',true);
            target.find("[name='first_name[]']").val( '{{ thisUser()->first_name ?? '' }}' );
            target.find("[name='last_name[]']").val( '{{ thisUser()->last_name ?? '' }}' );
            target.find("[name='email[]']").val( '{{ thisUser()->uid ?? '' }}' );
            target.find("[name='phone[]']").val( '{{ thisUser()->mobile ?? '' }}' );
        }

        const addAffiliation = () => {
            const target = $('.target-affiliation');
            const length = target.length;

            if (length < maxAddCnt) {
                // 체크박스
                $('.target-author').each(function (key, author) {
                    $(author).find('.affiliation-checkbox').each(function (index, item) {
                        (index < (length + 1))
                            ? $(item).show()
                            : $(item).hide();
                    });
                });

                callAjax(dataUrl, {
                    'case': 'add-affiliation',
                    'eq': (length + 1),
                });
            }
        }

        const addAuthor = () => {
            const target = $('.target-author').not( '.presenter' );
            const length = target.length;

            if (length < maxAddCnt) {
                callAjax(dataUrl, {
                    'case': 'add-author',
                    'eq': ($('.target-author').length + 1),
                    'affiliations_count': $('.target-affiliation').length,
                });
            }
        }

        //순서 변경
        function move_order(el,mode){
            const _target = $(el).closest("tr");
            if (mode === "down") {
                const _next = _target.next();
                if (_next.length) {
                    _target.insertAfter(_next);
                }
            } else {
                const _prev = _target.prev();
                if (_prev.length) {
                    _target.insertBefore(_prev);
                }
            }

            $('.affiliation-eq').each(function(index, item) {
                const eq = (index + 1);
                const affi_eq = "Affiliation #"+eq;
                $(item).html(affi_eq);
            });

            $('.author-eq').each(function(index, item) {
                const eq = (index + 1);
                $(item).html(eq);
            });
        }

        $(document).on('click', '.affiliation-delete', function() {
            const deleteIndex = $('.affiliation-delete').index(this) + 1; // Affiliation 1은 delete 버튼없어서 +1

            $(this).closest('div').remove();

            $('.affiliation-eq').each(function(index, item) {
                const eq = (index + 1);
                const affi_eq = "Affiliation #"+eq;
                $(item).html(affi_eq);
            });

            // affiliation 삭제시 author 체크박스 체크상태 변경
            $('.target-author').each(function(key, author) {
                const $author = $(author);
                const $affiliationCheckboxes = $author.find('.affiliation-checkbox');

                $affiliationCheckboxes.each(function(eq) {
                    const $currentCheckbox = $(this).find('input[type=checkbox]');
                    const $nextCheckbox = $affiliationCheckboxes.eq(eq + 1).find('input[type=checkbox]');

                    if (eq >= deleteIndex) {
                        $currentCheckbox.prop('checked', false);

                        if ($nextCheckbox.prop('checked')) {
                            $currentCheckbox.prop('checked', true);
                        }
                    }

                });
            });

            authorListChange();
        });

        $(document).on('click', '.author-delete', function() {
            $(this).closest('tr').remove();

            $('.author-eq').each(function(index, item) {
                const eq = (index + 1);
                $(item).html(eq);
            });

        });

        const authorListChange = () => {
            const target = $('.target-author');

            target.each(function(key, author) {
                const eq = (key + 1);

                // No 변경
                $(author).find('.author-eq').html(eq);

                // Order Display 변경
                (key == 0)
                    ? $(author).find('.btn-arrow.up').hide()
                    : $(author).find('.btn-arrow.up').show();


                // Corresponding Author 라디오 버튼 수정
                $(author).find('input[name=c_author_yn]').val(eq);
                $(author).find('input[name=c_author_yn]').attr('id', 'c_author_yn_' + eq);
                $(author).find('.radio-group label').attr('for', 'c_author_yn_' + eq);

                // Affiliation  체크박스 수정
                $(author).find('.affiliation-checkbox').each(function(i, checkbox) {
                    const checkbox_name = ('affiliation_check_' + eq + '[]');
                    const checkbox_id = ('affiliation_check_' + eq + '_' + (i + 1));

                    $(checkbox).find('input[type=checkbox]').attr('name', checkbox_name);
                    $(checkbox).find('input[type=checkbox]').attr('id', checkbox_id);
                    $(checkbox).find('label').attr('for', checkbox_id);

                    if (i < $('.target-affiliation').length) {
                        $(checkbox).show();
                    } else {
                        $(checkbox).hide();
                        $(checkbox).find('input[type=checkbox]').prop('checked', false);
                    }
                });
            });
        }


        $(document).on('submit', form, function () {
            let countryCheck = true;
            $("[name='country[]']").each(function(index, item) {
                if (isEmpty($(item).val())) {
                    countryCheck = false;
                    return false;
                }
            });
            if (!countryCheck) {
                alert('Please select Country.');
                $("[name='country[]']").focus();
                return false;
            }

            let departmentCheck = true;
            $("[name='department[]']").each(function(index, item) {
                if (isEmpty($(item).val())) {
                    departmentCheck = false;
                    return false;
                }
            });
            if (!departmentCheck) {
                alert('Please enter Department.');
                $("input[name='department[]']").focus();
                return false;
            }

            let affiCheck = true;
            $("[name='affi[]']").each(function(index, item) {
                if (isEmpty($(item).val())) {
                    affiCheck = false;
                    return false;
                }
            });
            if (!affiCheck) {
                alert('Please enter Affiliation.');
                $("input[name='affi[]']").focus();
                return false;
            }

            if( $("input[name^='presenter_yn']:visible").is(":checked") !== true ){
                alert('Please check Presenter.');
                return false;
            }
            if( $("input[name^='c_author_yn']:visible").is(":checked") !== true ){
                alert('Please check Corresponding Author.');
                return false;
            }

            let validationCheck = true;

            $("[name='first_name[]']").each(function(index, item) {
                // 1. 해당 행의 체크 여부 확인 (발표자 또는 교신저자)
                let isPresenter = $("input[name^='presenter_yn']").eq(index).is(":checked");
                let isCAuthor = $("input[name^='c_author_yn']").eq(index).is(":checked");

                // 2. 체크된 경우에만 모든 필드(이름, 이메일, 휴대폰)를 필수 검사
                if (isPresenter || isCAuthor) {
                    let $fname = $("input[name='first_name[]']").eq(index);
                    let $lname = $("input[name='last_name[]']").eq(index);
                    let $email = $("input[name='email[]']").eq(index);
                    let $phone = $("input[name='phone[]']").eq(index);

                    // First Name 체크
                    if (isEmpty($fname.val())) {
                        alert('Please enter First Name.');
                        $fname.focus();
                        validationCheck = false;
                        return false;
                    }

                    // Last Name 체크
                    if (isEmpty($lname.val())) {
                        alert('Please enter Last Name.');
                        $lname.focus();
                        validationCheck = false;
                        return false;
                    }

                    // E-mail 체크
                    if (isEmpty($email.val())) {
                        alert('Please enter E-mail.');
                        $email.focus();
                        validationCheck = false;
                        return false;
                    }

                    // Phone Number 체크
                    if (isEmpty($phone.val())) {
                        alert('Please enter Phone Number.');
                        $phone.focus();
                        validationCheck = false;
                        return false;
                    }
                }
            });

            if (!validationCheck) {
                return false;
            }

            // let phoneValidation = true; // 유효성 통과 여부
            //
            // $("[name='phone[]']").each(function(index, item) {
            //     // 해당 행의 Presenter 또는 Corresponding Author 체크 여부 확인
            //     let isPresenter = $("input[name^='presenter_yn']").eq(index).is(":checked");
            //     let isCAuthor = $("input[name^='c_author_yn']").eq(index).is(":checked");
            //
            //     // 둘 중 하나라도 체크되어 있다면 (필수 작성 대상)
            //     if (isPresenter || isCAuthor) {
            //         if (isEmpty($(item).val())) {
            //             alert('Presenter and Corresponding Author must enter a Phone Number.');
            //             $(item).focus();
            //             phoneValidation = false; // 검증 실패
            //             return false; // 루프 종료 (break)
            //         }
            //     }
            // });
            //
            // if (!phoneValidation) {
            //     alert('Please enter at least one Phone Number.');
            //     $("[name='phone[]']").eq(0).focus(); // 첫 번째 필드에 포커스
            //     return false;
            // }

            let affiliationCheck = 0;
            const _affiLength = $(".target-author").length;

            for (let i = 1; i <= _affiLength; i++) {
                let isChecked = $(`input[name^='affiliation_check_${i}']`).is(":checked");

                if (isChecked) {
                    affiliationCheck++;
                }
            }
            if( affiliationCheck < _affiLength ){
                alert('Please check Affiliation');
                return false;
            }

            boardSubmit();
        });
    </script>
@endsection