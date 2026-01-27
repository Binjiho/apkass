<?php

namespace App\Services\Admin\Abstracts;

use App\Models\AbstractSetting;
use App\Models\AbstractApply;
use App\Models\Country;
use App\Exports\AbstractExcel;
use App\Models\Affiliations;
use App\Models\Authors;

use App\Services\MailRealSendServices;
use Illuminate\Support\Facades\File;
use PhpOffice\PhpWord\PhpWord;
use PhpOffice\PhpWord\IOFactory;
use App\Services\AppServices;
use App\Services\CommonServices;
use Illuminate\Http\Request;
use ZipArchive;


/**
 * Class AbstractServices
 * @package App\Services
 */
class AbstractsServices extends AppServices
{
    private $abstractConfig;
    private $webAbstractServices;

    public function __construct()
    {
        $this->abstractConfig = config("site.abstracts");
        $this->workshopSetting = AbstractSetting::first();
        $this->webAbstractServices = "App\\Services\\Abstracts\\AbstractsServices";
    }

    public function indexService(Request $request)
    {
        $this->data['abstractSetting'] = $this->workshopSetting;
        
        $li_page = $request->li_page ?? 20;
        $abstractCase = $request->case ?? '';

        $reg_num = $request->reg_num;
        $title = $request->title;

        $type = $request->type;
        $presenter = $request->presenter;

        $affi = $request->affi;
        $author = $request->author;

        $email = $request->email;
        $phone = $request->phone;


        $query = AbstractApply::orderByDesc('sid');

        switch ($abstractCase) {
            case 'elimination' :
                $query->where('del','Y');
                $excelName = 'Cancel_List';
                $query = $query->onlyTrashed();
                break;

            default:
                $query->where('del','N');
                $excelName = 'All_Abstracts_List';
                break;
        }

        if ($reg_num) {
            $query->where('reg_num', 'like', "%{$reg_num}%");
        }
        if ($title) {
            $query->where('title', 'like', "%{$title}%");
        }

        if ($type) {
            $query->where('type', 'like', "%{$type}%");
        }
        if ($presenter) {
            $query->whereHas('authors', function($q) use ($presenter) {
                $q->where('presenter_yn', 'Y');
                $q->where(function($subQ) use ($presenter) {
                    $subQ->where('first_name', 'like', "%{$presenter}%")
                        ->orWhere('last_name', 'like', "%{$presenter}%");
                });
            });
        }

        if ($affi) {
            $query->whereHas('affiliations', function($q) use ($affi) {
                $q->where('affi', 'like', "%{$affi}%");
            });
        }
        if ($author) {
            $query->whereHas('authors', function($q) use ($author) {
                $q->where('c_author_yn', 'Y');
                $q->where(function($subQ) use ($author) {
                    $subQ->where('first_name', 'like', "%{$author}%")
                        ->orWhere('last_name', 'like', "%{$author}%");
                });
            });
        }
        if ($email) {
            $query->where('email', 'like', "%{$email}%");
        }
        if ($phone) {
            $query->where('phone', 'like', "%{$phone}%");
        }

        // 워드 다운로드
        if ($request->wordIndividual) {
            // 1. 해당 SID의 데이터 한 건만 가져오기
            $word_query = clone $query;
            $row = $word_query->where('complete', 'Y')->where('sid', $request->sid)->first();

            if (!$row) {
                return response()->json(['error' => '데이터를 찾을 수 없습니다.'], 404);
            }

            // 2. [핵심] 파일명 설정 (접수번호가 없으면 sid 사용)
            $fileName = 'Abstract_' . ($row->reg_num ?? $row->sid) . '.docx';

            // 워드 파일 생성 로직
            $phpWord = $this->makeWordFile2($row);
            $temp_file = tempnam(sys_get_temp_dir(), 'word_');

            $writer = IOFactory::createWriter($phpWord, 'Word2007');
            $writer->save($temp_file);

            // 3. 설정한 $fileName으로 다운로드 실행
            return response()->download($temp_file, $fileName)->deleteFileAfterSend(true);
        }

        // 워드 다운로드
        if ($request->word) {
            $word_query = clone $query;
            $word_query->where('complete','Y');
            $phpWord = $this->makeWordFile($word_query);

            // 파일명을 설정하고 파일을 서버에 저장하지 않고 직접 다운로드하도록 설정
            $fileName = $excelName . '.docx';
            $temp_file = tempnam(sys_get_temp_dir(), $fileName);

            // 파일 작성
            $writer = IOFactory::createWriter($phpWord, 'Word2007');
            $writer->save($temp_file);

            // 파일 다운로드
            return response()->download($temp_file, $fileName)->deleteFileAfterSend(true);
        }

        //fileZip 파일
        if ($request->fileZip) {
            $addedFilesCount = 0; // 실제 압축에 추가된 파일 개수 카운트

            // 워드 백업 시 제출상태가 최종제출인 초록만 다운되도록 수정 부탁드립니다.
            $word_query = clone $query;
            $word_query->where('complete','Y');

            $zipFileName = 'AbstractWorldFile.zip';
            $zipFilePath = storage_path('app/' . $zipFileName);

            $zip = new ZipArchive;
            if ($zip->open($zipFilePath, ZipArchive::CREATE | ZipArchive::OVERWRITE) === TRUE) {

                foreach ($word_query->lazy() as $row) {
                    $fileField = 'realfile4';

                    if (!empty($row->realfile4)) {
                        // 서버상의 실제 파일 경로 (저장 경로에 맞춰 수정 필요)
                        $filePath = public_path($row->realfile4);

                        if (file_exists($filePath)) {
                            $ext = pathinfo($row->realfile4, PATHINFO_EXTENSION);
                            $zipInternalName = $row->reg_num . '_Abstract_word.' . $ext;

                            $zip->addFile($filePath, $zipInternalName);
                            $addedFilesCount++;
                        } else {
                            // 파일이 왜 없는지 로그를 찍어서 확인해볼 수 있습니다. (storage/logs/laravel.log)
                            \Log::info("파일 없음: " . $filePath);
                        }
                    }
                }
                $zip->close();
            } else {
                return response()->json(['error' => '압축 파일 생성 실패'], 500);
            }

            // [중요] 추가된 파일이 하나도 없으면 ZIP 파일 자체가 생성되지 않아 에러가 납니다.
            if ($addedFilesCount === 0) {
                return response()->json(['error' => '압축 파일 갯수 없음'], 500);
            }

            // 압축 파일 다운로드
            return response()->download($zipFilePath, $zipFileName)->deleteFileAfterSend(true);
        }

        //figureZip 파일
        if ($request->figureZip) {
            $addedFilesCount = 0; // 실제 압축에 추가된 파일 개수 카운트

            // 워드 백업 시 제출상태가 최종제출인 초록만 다운되도록 수정 부탁드립니다.
            $word_query = clone $query;
            $word_query->where('complete','Y');

            $zipFileName = 'Figures&Tables.zip';
            $zipFilePath = storage_path('app/' . $zipFileName);

            $zip = new ZipArchive;
            if ($zip->open($zipFilePath, ZipArchive::CREATE | ZipArchive::OVERWRITE) === TRUE) {

                foreach ($word_query->lazy() as $row) {
                    // 각 초록(row)마다 Figure/Table 번호를 1번부터 다시 매깁니다.
                    $f_idx = 0;
                    $t_idx = 0;

                    for ($i = 1; $i <= 3; $i++) {
                        $fileField = 'realfile' . $i;
                        $typeField = 'filetype' . $i;

                        if (!empty($row->$fileField)) {

                            $filePath = public_path( $row->$fileField);

                            if (file_exists($filePath)) {
                                // 2. 타입별 번호 계산 (이전 요청하셨던 규칙 적용)
                                $fileType = (strtoupper(trim($row->$typeField)) == 'F') ? 'Figure' : 'Table';
                                if ($fileType == 'Figure') { $f_idx++; $num = $f_idx; }
                                else { $t_idx++; $num = $t_idx; }

                                $ext = pathinfo($row->$fileField, PATHINFO_EXTENSION);

                                // 3. ZIP 내부 파일명 생성 (예: reg123_Figure1.jpg)
                                $zipInternalName = $row->reg_num . '_' . $fileType . $num . '.' . $ext;

                                // ZIP에 실제 파일 추가
                                $zip->addFile($filePath, $zipInternalName);

                                $addedFilesCount++;
                            }
                        }
                    }
                }
                $zip->close();
            } else {
                return response()->json(['error' => '압축 파일 생성 실패'], 500);
            }

            // [중요] 추가된 파일이 하나도 없으면 ZIP 파일 자체가 생성되지 않아 에러가 납니다.
            if ($addedFilesCount === 0) {
                return response()->json(['error' => '압축 파일 갯수 없음'], 500);
            }

            // 압축 파일 다운로드
            return response()->download($zipFilePath, $zipFileName)->deleteFileAfterSend(true);
        }

        // 워드 zip파일
        if ($request->wordZip) {

            // 워드 백업 시 제출상태가 최종제출인 초록만 다운되도록 수정 부탁드립니다.
            $word_query = clone $query;
            $word_query->where('complete','Y');

            $zipFileName = '일괄워드백업.zip';
            $zipFilePath = storage_path('app/' . $zipFileName);

            $zip = new ZipArchive;
            if ($zip->open($zipFilePath, ZipArchive::CREATE | ZipArchive::OVERWRITE) === TRUE) {
                foreach ($word_query->lazy() as $key => $row) {
                    // 워드 파일 생성
                    $phpWord = $this->makeWordFile2($row);

                    $fileName = 'Abstract_'.$row->reg_num. '.docx';
                    $temp_file = tempnam(sys_get_temp_dir(), 'word_');

                    $writer = IOFactory::createWriter($phpWord, 'Word2007');
                    $writer->save($temp_file);

                    // ZIP에 추가
                    $zip->addFile($temp_file, $fileName);
                }
                $zip->close();
            } else {
                return response()->json(['error' => '압축 파일 생성 실패'], 500);
            }

            // 압축 파일 다운로드
            return response()->download($zipFilePath, $zipFileName)->deleteFileAfterSend(true);
        }

        // 엑셀 다운로드 할때
        if ($request->excel) {
            $this->data['total'] = $query->count();
            $this->data['collection'] = $query->lazy();
            $this->data['abstractConfig'] = $this->abstractConfig;
            $this->data['country_list'] = Country::orderBy('sid')->get()->keyBy('sid');
            return (new CommonServices())->excelDownload(new AbstractExcel($this->data), date('Y-m-d')."_{$excelName}");
        }

        // 전체 카운트
        $this->data['total_cnt'] = $query->count();
        $this->data['domestic_cnt'] = (clone $query)->whereHas('user', function($q) {
            $q->where('country', 1); // user 테이블의 country 컬럼 기준
        })->count();
        $this->data['overseas_cnt'] = $this->data['total_cnt'] - $this->data['domestic_cnt'];

        $this->data['typeCnt'] = AbstractApply::where('del','N')->get('type')->groupBy('type')
            ->map(function ($group) {
                return $group->count();
            });

        $list = $query->paginate($li_page)->appends($request->query());

        $this->data['list'] = setListSeq($list);
        $this->data['li_page'] = $li_page;

        $this->data['abstractCase'] =  ['case' => $abstractCase];


        return $this->data;
    }

    private function makeWordFile($query)
    {
        $country_list = Country::orderBy('sid')->get()->keyBy('sid');
        // 새로운 PHPWord 객체 생성
        $phpWord = new PhpWord();
        $allowedExtensions = ['jpg', 'jpeg', 'png', 'gif'];  // 허용되는 이미지 확장자 목록
        $pregReplace = '/<[^a-zA-Z_]/'; // XML 에러 발생해서 추가

        foreach ($query->lazy() as $row) {
            // 1. 루프 시작 전 또는 섹션 상단에 카운터 변수 초기화
            $figureCount = 0;
            $tableCount = 0;

            // 새로운 섹션 추가
            $section = $phpWord->addSection();

            \PhpOffice\PhpWord\Settings::setOutputEscapingEnabled(true); // < 등의 태그 사용

            $section->addText(
                '['.$row->reg_num.'] '.($this->abstractConfig['topic'][$row->topic] ?? '').' - '.($this->abstractConfig['subtopic'][$row->subtopic] ?? ''),
                array('name' => 'Arial', 'size' => 11, 'bold' => true),
                array('alignment' => 'left')
            );

            // 제목(영문)
            $section->addText(
                $row->title,
                ['name' => 'Arial', 'size' => 20, 'bold' => true],
                ['alignment' => 'center']
            );

            // 저자 및 소속 개수 파악
            $authors = $row->authors()->get();
            $affiliations = $row->affiliations()->get();
            $authorCount = $authors->count();
            $affiliationCount = $affiliations->count();

            // 💡 저자 1명, 소속 1개인 경우 체크
            $isSingle = ($authorCount <= 1 && $affiliationCount <= 1);

            // 저자 정보
            $textRun = $section->addTextRun(array('alignment' => 'center'));
            $authors = $row->authors()->get();
            //저자(국문)
            foreach ($authors as $index => $author) {
                // 텍스트 스타일
                $textStyle = array('name' => 'Arial', 'size' => 10);

                // 발표자 여부에 따라 밑줄과 굵게 스타일 추가
                if ($author->presenter_yn == 'Y') {
                    $textStyle['bold'] = true;
                    $textStyle['underline'] = 'single';
                }

                $textRun->addText($author->first_name.' '.$author->last_name, $textStyle);

                // 💡 저자 1명 & 소속 1개일 때는 소속 번호(위첨자)를 추가하지 않음
                if (!$isSingle && !empty($author->affiliation)) {
                    $textRun->addText(' ');  // 이름과 위첨자 사이에 공백 추가
                    $textRun->addText(implode(',', $author->affiliation ?? []), array('superScript' => true, 'name' => 'Arial', 'size' => 7));
                }

                // 교신저자 여부에 따라
                if ($author->c_author_yn == 'Y') {
                    $textRun->addText('', array('superScript' => true, 'name' => 'Arial', 'size' => 7));
                }

                if (count($authors) > ($index + 1)) {
                    $textRun->addText(',');  // 저자들 사이에 쉼표 추가
                }
            }

            $section->addTextBreak(); // 줄바꿈

            // 소속 정보
            $textRun = $section->addTextRun(array('alignment' => 'center'));
            $affiliations = $row->affiliations()->get();

            foreach ($affiliations as $index => $affiliation) {
                // 💡 루프 돌 때마다 새로운 TextRun(문단)을 생성합니다.
                $textRun = $section->addTextRun(['alignment' => 'center', 'spaceAfter' => 0]);

                if (!$isSingle) {
                    $textRun->addText(($index + 1), ['superScript' => true, 'name' => 'Arial', 'size' => 7]);
                }

                $fullText = " " . ($affiliation->department ?? '') . ", " . ($affiliation->affi ?? '') . ", " . ($country_list[$affiliation->country]->name ?? '');
                $textRun->addText($fullText, ['name' => 'Arial', 'size' => 10, 'alignment' => 'center']);

                // 여기서 addBR()이나 addTextBreak()를 쓸 필요가 없습니다.
                // 다음 루프에서 새로운 TextRun을 생성하면 자동으로 다음 줄로 넘어갑니다.
            }

            $section->addTextBreak(); // 줄바꿈

            // Abstract (초록)
            $section->addText(
                'Purpose :',
                array('name' => 'Arial', 'size' => 11, 'bold' => true),
                array('alignment' => 'left')
            );

            $contents = strip_tags($row->purpose ?? '','<p><br><sup><sub>'); // 허용되는 태그 제외 나머지 태그 지우기
           $contents = preg_replace('/[\x00-\x08\x0B\x0C\x0E-\x1F\x7F]/', '', $contents);

           // 2. 내용이 비어있지 않은 경우에만 보정 및 추가 진행
            if (trim($contents) !== '') {
                $dom = new \DOMDocument();
                libxml_use_internal_errors(true);

                $html_fragment = mb_convert_encoding($contents, 'HTML-ENTITIES', 'UTF-8');

                // <div>로 감싸서 로드
                $dom->loadHTML('<div>' . $html_fragment . '</div>', LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NODEFDTD);

                // [핵심] documentElement(루트 노드)가 존재하는지 반드시 확인
                if ($dom->documentElement !== null) {
                    $contents = $dom->saveHTML($dom->documentElement);
                    $contents = str_replace(['<div>', '</div>'], '', $contents);

                    // 최종적으로 내용이 있을 때만 PHPWord에 추가
                    if (trim($contents) !== '') {
                        try {
                            \PhpOffice\PhpWord\Shared\Html::addHtml($section, $contents, false, false);
                        } catch (\Exception $e) {
                            // 만약 HTML 파싱 에러가 나면 텍스트로라도 안전하게 추가
                            $section->addText(strip_tags($contents));
                        }
                    }
                }
                libxml_clear_errors();
            } else {
                // 내용이 아예 없는 경우 줄바꿈만 하거나 생략
                // $section->addText('');
            }

            $section->addTextBreak(); // 줄바꿈

            // Abstract (초록)
            $section->addText(
                'Methods :',
                array('name' => 'Arial', 'size' => 11, 'bold' => true),
                array('alignment' => 'left')
            );

            $contents = strip_tags($row->methods ?? '','<p><br><sup><sub>'); // 허용되는 태그 제외 나머지 태그 지우기
           $contents = preg_replace('/[\x00-\x08\x0B\x0C\x0E-\x1F\x7F]/', '', $contents);
            // 2. 내용이 비어있지 않은 경우에만 보정 및 추가 진행
            if (trim($contents) !== '') {
                $dom = new \DOMDocument();
                libxml_use_internal_errors(true);

                $html_fragment = mb_convert_encoding($contents, 'HTML-ENTITIES', 'UTF-8');

                // <div>로 감싸서 로드
                $dom->loadHTML('<div>' . $html_fragment . '</div>', LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NODEFDTD);

                // [핵심] documentElement(루트 노드)가 존재하는지 반드시 확인
                if ($dom->documentElement !== null) {
                    $contents = $dom->saveHTML($dom->documentElement);
                    $contents = str_replace(['<div>', '</div>'], '', $contents);

                    // 최종적으로 내용이 있을 때만 PHPWord에 추가
                    if (trim($contents) !== '') {
                        try {
                            \PhpOffice\PhpWord\Shared\Html::addHtml($section, $contents, false, false);
                        } catch (\Exception $e) {
                            // 만약 HTML 파싱 에러가 나면 텍스트로라도 안전하게 추가
                            $section->addText(strip_tags($contents));
                        }
                    }
                }
                libxml_clear_errors();
            } else {
                // 내용이 아예 없는 경우 줄바꿈만 하거나 생략
                // $section->addText('');
            }

            $section->addTextBreak(); // 줄바꿈

            // Abstract (초록)
            $section->addText(
                'Results :',
                array('name' => 'Arial', 'size' => 11, 'bold' => true),
                array('alignment' => 'left')
            );

            $contents = strip_tags($row->results ?? '' ,'<p><br><sup><sub>'); // 허용되는 태그 제외 나머지 태그 지우기
           $contents = preg_replace('/[\x00-\x08\x0B\x0C\x0E-\x1F\x7F]/', '', $contents);
            // 2. 내용이 비어있지 않은 경우에만 보정 및 추가 진행
            if (trim($contents) !== '') {
                $dom = new \DOMDocument();
                libxml_use_internal_errors(true);

                $html_fragment = mb_convert_encoding($contents, 'HTML-ENTITIES', 'UTF-8');

                // <div>로 감싸서 로드
                $dom->loadHTML('<div>' . $html_fragment . '</div>', LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NODEFDTD);

                // [핵심] documentElement(루트 노드)가 존재하는지 반드시 확인
                if ($dom->documentElement !== null) {
                    $contents = $dom->saveHTML($dom->documentElement);
                    $contents = str_replace(['<div>', '</div>'], '', $contents);

                    // 최종적으로 내용이 있을 때만 PHPWord에 추가
                    if (trim($contents) !== '') {
                        try {
                            \PhpOffice\PhpWord\Shared\Html::addHtml($section, $contents, false, false);
                        } catch (\Exception $e) {
                            // 만약 HTML 파싱 에러가 나면 텍스트로라도 안전하게 추가
                            $section->addText(strip_tags($contents));
                        }
                    }
                }
                libxml_clear_errors();
            } else {
                // 내용이 아예 없는 경우 줄바꿈만 하거나 생략
                // $section->addText('');
            }

            $section->addTextBreak(); // 줄바꿈

            // Abstract (초록)
            $section->addText(
                'Conclusion :',
                array('name' => 'Arial', 'size' => 11, 'bold' => true),
                array('alignment' => 'left')
            );

            $contents = strip_tags($row->conclusion ?? '' ,'<p><br><sup><sub>'); // 허용되는 태그 제외 나머지 태그 지우기
           $contents = preg_replace('/[\x00-\x08\x0B\x0C\x0E-\x1F\x7F]/', '', $contents);
            // 2. 내용이 비어있지 않은 경우에만 보정 및 추가 진행
            if (trim($contents) !== '') {
                $dom = new \DOMDocument();
                libxml_use_internal_errors(true);

                $html_fragment = mb_convert_encoding($contents, 'HTML-ENTITIES', 'UTF-8');

                // <div>로 감싸서 로드
                $dom->loadHTML('<div>' . $html_fragment . '</div>', LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NODEFDTD);

                // [핵심] documentElement(루트 노드)가 존재하는지 반드시 확인
                if ($dom->documentElement !== null) {
                    $contents = $dom->saveHTML($dom->documentElement);
                    $contents = str_replace(['<div>', '</div>'], '', $contents);

                    // 최종적으로 내용이 있을 때만 PHPWord에 추가
                    if (trim($contents) !== '') {
                        try {
                            \PhpOffice\PhpWord\Shared\Html::addHtml($section, $contents, false, false);
                        } catch (\Exception $e) {
                            // 만약 HTML 파싱 에러가 나면 텍스트로라도 안전하게 추가
                            $section->addText(strip_tags($contents));
                        }
                    }
                }
                libxml_clear_errors();
            } else {
                // 내용이 아예 없는 경우 줄바꿈만 하거나 생략
                // $section->addText('');
            }

            $section->addTextBreak(); // 줄바꿈

            // Keywords (주제어)
            $section->addText(
                'Keywords :',
                array('name' => 'Arial', 'size' => 11, 'bold' => true),
                array('alignment' => 'left')
            );

            $section->addText(
                $row->keyword1.($row->keyword2 ? ', '.$row->keyword2 : '').($row->keyword3 ? ', '.$row->keyword3 : '').($row->keyword4 ? ', '.$row->keyword4 : '').($row->keyword5 ? ', '.$row->keyword5 : ''),
                array('name' => 'Arial', 'size' => 10),
                array('alignment' => 'left')
            );
            $section->addTextBreak(); // 줄바꿈

            if(!empty($row->filetype1)) {
                //Figure
                $fileType = ($row->filetype1 == 'F') ? 'Figure' : 'Table';

                // 타입에 따라 해당 카운터 증가 및 번호 생성
                if ($fileType == 'Figure') {
                    $figureCount++;
                    $displayTitle = "Figure " . $figureCount;
                } else {
                    $tableCount++;
                    $displayTitle = "Table " . $tableCount;
                }

                $section->addText(
                    $displayTitle,
                    array('name' => 'Arial', 'size' => 11, 'bold' => true),
                    array('alignment' => 'left')
                );
            }

            $rowPath = $row->realfile1 ?? '';
            $imagePath = public_path($rowPath);

            if (!empty($rowPath) && file_exists($imagePath)) {
                // 이미지 삽입
                $section->addImage($imagePath, array(
                    'width' => 300,           // 가로 너비 (pixel 단위 또는 비율)
                    'height' => 200,           // 세로 높이
                    'marginTop' => 10,
                    'marginLeft' => 10,
                    'preserveAspectRatio' => true, // 가로세로 비율 유지
                    'alignment' => \PhpOffice\PhpWord\SimpleType\Jc::CENTER
                ));
            }
            $section->addTextBreak(); // 줄바꿈

            if(!empty($row->filetype2)) {
                //Figure
                $fileType = ($row->filetype2 == 'F') ? 'Figure' : 'Table';

                // 타입에 따라 해당 카운터 증가 및 번호 생성
                if ($fileType == 'Figure') {
                    $figureCount++;
                    $displayTitle = "Figure " . $figureCount;
                } else {
                    $tableCount++;
                    $displayTitle = "Table " . $tableCount;
                }

                $section->addText(
                    $displayTitle,
                    array('name' => 'Arial', 'size' => 11, 'bold' => true),
                    array('alignment' => 'left')
                );
            }

            $rowPath = $row->realfile2 ?? '';
            $imagePath = public_path($rowPath);

            if (!empty($rowPath) && file_exists($imagePath)) {
                // 이미지 삽입
                $section->addImage($imagePath, array(
                    'width' => 300,           // 가로 너비 (pixel 단위 또는 비율)
                    'height' => 200,           // 세로 높이
                    'marginTop' => 10,
                    'marginLeft' => 10,
                    'preserveAspectRatio' => true, // 가로세로 비율 유지
                    'alignment' => \PhpOffice\PhpWord\SimpleType\Jc::CENTER
                ));
            }
            $section->addTextBreak(); // 줄바꿈

            if(!empty($row->filetype3)) {
                //Figure
                $fileType = ($row->filetype3 == 'F') ? 'Figure' : 'Table';

                // 타입에 따라 해당 카운터 증가 및 번호 생성
                if ($fileType == 'Figure') {
                    $figureCount++;
                    $displayTitle = "Figure " . $figureCount;
                } else {
                    $tableCount++;
                    $displayTitle = "Table " . $tableCount;
                }

                $section->addText(
                    $displayTitle,
                    array('name' => 'Arial', 'size' => 11, 'bold' => true),
                    array('alignment' => 'left')
                );
            }

            $rowPath = $row->realfile3 ?? '';
            $imagePath = public_path($rowPath);

            if (!empty($rowPath) && file_exists($imagePath)) {
                // 이미지 삽입
                $section->addImage($imagePath, array(
                    'width' => 300,           // 가로 너비 (pixel 단위 또는 비율)
                    'height' => 200,           // 세로 높이
                    'marginTop' => 10,
                    'marginLeft' => 10,
                    'preserveAspectRatio' => true, // 가로세로 비율 유지
                    'alignment' => \PhpOffice\PhpWord\SimpleType\Jc::CENTER
                ));
            }
            $section->addTextBreak(); // 줄바꿈
        }

        // 파일 작성
        return $phpWord;
    }

    private function makeWordFile2($row)
    {
        $country_list = Country::orderBy('sid')->get()->keyBy('sid');
        // 새로운 PHPWord 객체 생성
        $phpWord = new PhpWord();
        $allowedExtensions = ['jpg', 'jpeg', 'png', 'gif'];  // 허용되는 이미지 확장자 목록
        $pregReplace = '/<[^a-zA-Z_]/'; // XML 에러 발생해서 추가

        // 1. 루프 시작 전 또는 섹션 상단에 카운터 변수 초기화
        $figureCount = 0;
        $tableCount = 0;



            // 새로운 섹션 추가
            $section = $phpWord->addSection();

            \PhpOffice\PhpWord\Settings::setOutputEscapingEnabled(true); // < 등의 태그 사용

            $section->addText(
                '['.$row->reg_num.'] '.($this->abstractConfig['topic'][$row->topic] ?? '').' - '.($this->abstractConfig['subtopic'][$row->subtopic] ?? ''),
                array('name' => 'Arial', 'size' => 11, 'bold' => true),
                array('alignment' => 'left')
            );

            // 제목(영문)
            $section->addText(
                $row->title,
                ['name' => 'Arial', 'size' => 20, 'bold' => true],
                ['alignment' => 'center']
            );

            // 저자 및 소속 개수 파악
            $authors = $row->authors()->get();
            $affiliations = $row->affiliations()->get();
            $authorCount = $authors->count();
            $affiliationCount = $affiliations->count();

            // 💡 저자 1명, 소속 1개인 경우 체크
            $isSingle = ($authorCount <= 1 && $affiliationCount <= 1);

            // 저자 정보
            $textRun = $section->addTextRun(array('alignment' => 'center'));
            $authors = $row->authors()->get();
            //저자(국문)
            foreach ($authors as $index => $author) {
                // 텍스트 스타일
                $textStyle = array('name' => 'Arial', 'size' => 10);

                // 발표자 여부에 따라 밑줄과 굵게 스타일 추가
                if ($author->presenter_yn == 'Y') {
                    $textStyle['bold'] = true;
                    $textStyle['underline'] = 'single';
                }

                $textRun->addText($author->first_name.' '.$author->last_name, $textStyle);

                // 💡 저자 1명 & 소속 1개일 때는 소속 번호(위첨자)를 추가하지 않음
                if (!$isSingle && !empty($author->affiliation)) {
                    $textRun->addText(' ');  // 이름과 위첨자 사이에 공백 추가
                    $textRun->addText(implode(',', $author->affiliation ?? []), array('superScript' => true, 'name' => 'Arial', 'size' => 7));
                }

                // 교신저자 여부에 따라
                if ($author->c_author_yn == 'Y') {
                    $textRun->addText('', array('superScript' => true, 'name' => 'Arial', 'size' => 7));
                }

                if (count($authors) > ($index + 1)) {
                    $textRun->addText(',');  // 저자들 사이에 쉼표 추가
                }
            }

            $section->addTextBreak(); // 줄바꿈

            // 소속 정보
            $textRun = $section->addTextRun(array('alignment' => 'center'));
            $affiliations = $row->affiliations()->get();

            foreach ($affiliations as $index => $affiliation) {
                // 💡 루프 돌 때마다 새로운 TextRun(문단)을 생성합니다.
                $textRun = $section->addTextRun(['alignment' => 'center', 'spaceAfter' => 0]);

                if (!$isSingle) {
                    $textRun->addText(($index + 1), ['superScript' => true, 'name' => 'Arial', 'size' => 7]);
                }

                $fullText = " " . ($affiliation->department ?? '') . ", " . ($affiliation->affi ?? '') . ", " . ($country_list[$affiliation->country]->name ?? '');
                $textRun->addText($fullText, ['name' => 'Arial', 'size' => 10, 'alignment' => 'center']);

                // 여기서 addBR()이나 addTextBreak()를 쓸 필요가 없습니다.
                // 다음 루프에서 새로운 TextRun을 생성하면 자동으로 다음 줄로 넘어갑니다.
            }

            $section->addTextBreak(); // 줄바꿈

            // Abstract (초록)
            $section->addText(
                'Purpose :',
                array('name' => 'Arial', 'size' => 11, 'bold' => true),
                array('alignment' => 'left')
            );

            $contents = strip_tags($row->purpose ?? '','<p><br><sup><sub>'); // 허용되는 태그 제외 나머지 태그 지우기
           $contents = preg_replace('/[\x00-\x08\x0B\x0C\x0E-\x1F\x7F]/', '', $contents);
        // 2. 내용이 비어있지 않은 경우에만 보정 및 추가 진행
        if (trim($contents) !== '') {
            $dom = new \DOMDocument();
            libxml_use_internal_errors(true);

            $html_fragment = mb_convert_encoding($contents, 'HTML-ENTITIES', 'UTF-8');

            // <div>로 감싸서 로드
            $dom->loadHTML('<div>' . $html_fragment . '</div>', LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NODEFDTD);

            // [핵심] documentElement(루트 노드)가 존재하는지 반드시 확인
            if ($dom->documentElement !== null) {
                $contents = $dom->saveHTML($dom->documentElement);
                $contents = str_replace(['<div>', '</div>'], '', $contents);

                // 최종적으로 내용이 있을 때만 PHPWord에 추가
                if (trim($contents) !== '') {
                    try {
                        \PhpOffice\PhpWord\Shared\Html::addHtml($section, $contents, false, false);
                    } catch (\Exception $e) {
                        // 만약 HTML 파싱 에러가 나면 텍스트로라도 안전하게 추가
                        $section->addText(strip_tags($contents));
                    }
                }
            }
            libxml_clear_errors();
        } else {
            // 내용이 아예 없는 경우 줄바꿈만 하거나 생략
            // $section->addText('');
        }

            $section->addTextBreak(); // 줄바꿈

            // Abstract (초록)
            $section->addText(
                'Methods :',
                array('name' => 'Arial', 'size' => 11, 'bold' => true),
                array('alignment' => 'left')
            );

            $contents = strip_tags($row->methods ?? '','<p><br><sup><sub>'); // 허용되는 태그 제외 나머지 태그 지우기
           $contents = preg_replace('/[\x00-\x08\x0B\x0C\x0E-\x1F\x7F]/', '', $contents);
        // 2. 내용이 비어있지 않은 경우에만 보정 및 추가 진행
        if (trim($contents) !== '') {
            $dom = new \DOMDocument();
            libxml_use_internal_errors(true);

            $html_fragment = mb_convert_encoding($contents, 'HTML-ENTITIES', 'UTF-8');

            // <div>로 감싸서 로드
            $dom->loadHTML('<div>' . $html_fragment . '</div>', LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NODEFDTD);

            // [핵심] documentElement(루트 노드)가 존재하는지 반드시 확인
            if ($dom->documentElement !== null) {
                $contents = $dom->saveHTML($dom->documentElement);
                $contents = str_replace(['<div>', '</div>'], '', $contents);

                // 최종적으로 내용이 있을 때만 PHPWord에 추가
                if (trim($contents) !== '') {
                    try {
                        \PhpOffice\PhpWord\Shared\Html::addHtml($section, $contents, false, false);
                    } catch (\Exception $e) {
                        // 만약 HTML 파싱 에러가 나면 텍스트로라도 안전하게 추가
                        $section->addText(strip_tags($contents));
                    }
                }
            }
            libxml_clear_errors();
        } else {
            // 내용이 아예 없는 경우 줄바꿈만 하거나 생략
            // $section->addText('');
        }

            $section->addTextBreak(); // 줄바꿈

            // Abstract (초록)
            $section->addText(
                'Results :',
                array('name' => 'Arial', 'size' => 11, 'bold' => true),
                array('alignment' => 'left')
            );

            $contents = strip_tags($row->results ?? '','<p><br><sup><sub>'); // 허용되는 태그 제외 나머지 태그 지우기
           $contents = preg_replace('/[\x00-\x08\x0B\x0C\x0E-\x1F\x7F]/', '', $contents);
        // 2. 내용이 비어있지 않은 경우에만 보정 및 추가 진행
        if (trim($contents) !== '') {
            $dom = new \DOMDocument();
            libxml_use_internal_errors(true);

            $html_fragment = mb_convert_encoding($contents, 'HTML-ENTITIES', 'UTF-8');

            // <div>로 감싸서 로드
            $dom->loadHTML('<div>' . $html_fragment . '</div>', LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NODEFDTD);

            // [핵심] documentElement(루트 노드)가 존재하는지 반드시 확인
            if ($dom->documentElement !== null) {
                $contents = $dom->saveHTML($dom->documentElement);
                $contents = str_replace(['<div>', '</div>'], '', $contents);

                // 최종적으로 내용이 있을 때만 PHPWord에 추가
                if (trim($contents) !== '') {
                    try {
                        \PhpOffice\PhpWord\Shared\Html::addHtml($section, $contents, false, false);
                    } catch (\Exception $e) {
                        // 만약 HTML 파싱 에러가 나면 텍스트로라도 안전하게 추가
                        $section->addText(strip_tags($contents));
                    }
                }
            }
            libxml_clear_errors();
        } else {
            // 내용이 아예 없는 경우 줄바꿈만 하거나 생략
            // $section->addText('');
        }

            $section->addTextBreak(); // 줄바꿈

            // Abstract (초록)
            $section->addText(
                'Conclusion :',
                array('name' => 'Arial', 'size' => 11, 'bold' => true),
                array('alignment' => 'left')
            );

            $contents = strip_tags($row->conclusion ?? '','<p><br><sup><sub>'); // 허용되는 태그 제외 나머지 태그 지우기
           $contents = preg_replace('/[\x00-\x08\x0B\x0C\x0E-\x1F\x7F]/', '', $contents);
        // 2. 내용이 비어있지 않은 경우에만 보정 및 추가 진행
        if (trim($contents) !== '') {
            $dom = new \DOMDocument();
            libxml_use_internal_errors(true);

            $html_fragment = mb_convert_encoding($contents, 'HTML-ENTITIES', 'UTF-8');

            // <div>로 감싸서 로드
            $dom->loadHTML('<div>' . $html_fragment . '</div>', LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NODEFDTD);

            // [핵심] documentElement(루트 노드)가 존재하는지 반드시 확인
            if ($dom->documentElement !== null) {
                $contents = $dom->saveHTML($dom->documentElement);
                $contents = str_replace(['<div>', '</div>'], '', $contents);

                // 최종적으로 내용이 있을 때만 PHPWord에 추가
                if (trim($contents) !== '') {
                    try {
                        \PhpOffice\PhpWord\Shared\Html::addHtml($section, $contents, false, false);
                    } catch (\Exception $e) {
                        // 만약 HTML 파싱 에러가 나면 텍스트로라도 안전하게 추가
                        $section->addText(strip_tags($contents));
                    }
                }
            }
            libxml_clear_errors();
        } else {
            // 내용이 아예 없는 경우 줄바꿈만 하거나 생략
            // $section->addText('');
        }

            $section->addTextBreak(); // 줄바꿈

            // Keywords (주제어)
            $section->addText(
                'Keywords :',
                array('name' => 'Arial', 'size' => 11, 'bold' => true),
                array('alignment' => 'left')
            );

            $section->addText(
                $row->keyword1.($row->keyword2 ? ', '.$row->keyword2 : '').($row->keyword3 ? ', '.$row->keyword3 : '').($row->keyword4 ? ', '.$row->keyword4 : '').($row->keyword5 ? ', '.$row->keyword5 : ''),
                array('name' => 'Arial', 'size' => 10),
                array('alignment' => 'left')
            );
            $section->addTextBreak(); // 줄바꿈

        if(!empty($row->filetype1)) {
            //Figure
            $fileType = ($row->filetype1 == 'F') ? 'Figure' : 'Table';

            // 타입에 따라 해당 카운터 증가 및 번호 생성
            if ($fileType == 'Figure') {
                $figureCount++;
                $displayTitle = "Figure " . $figureCount;
            } else {
                $tableCount++;
                $displayTitle = "Table " . $tableCount;
            }

            $section->addText(
                $displayTitle,
                array('name' => 'Arial', 'size' => 11, 'bold' => true),
                array('alignment' => 'left')
            );
        }

            $rowPath = $row->realfile1 ?? '';
            $imagePath = public_path($rowPath);

            if (!empty($rowPath) && file_exists($imagePath)) {
                // 이미지 삽입
                $section->addImage($imagePath, array(
                    'width' => 300,           // 가로 너비 (pixel 단위 또는 비율)
                    'height' => 200,           // 세로 높이
                    'marginTop' => 10,
                    'marginLeft' => 10,
                    'preserveAspectRatio' => true, // 가로세로 비율 유지
                    'alignment' => \PhpOffice\PhpWord\SimpleType\Jc::CENTER
                ));
            }
            $section->addTextBreak(); // 줄바꿈

            if(!empty($row->filetype2)){

                //Figure
                $fileType = ($row->filetype2 == 'F') ? 'Figure' : 'Table';

                // 타입에 따라 해당 카운터 증가 및 번호 생성
                if ($fileType == 'Figure') {
                    $figureCount++;
                    $displayTitle = "Figure " . $figureCount;
                } else {
                    $tableCount++;
                    $displayTitle = "Table " . $tableCount;
                }

                $section->addText(
                    $displayTitle,
                    array('name' => 'Arial', 'size' => 11, 'bold' => true),
                    array('alignment' => 'left')
                );
            }

            $rowPath = $row->realfile2 ?? '';
            $imagePath = public_path($rowPath);

            if (!empty($rowPath) && file_exists($imagePath)) {
                // 이미지 삽입
                $section->addImage($imagePath, array(
                    'width' => 300,           // 가로 너비 (pixel 단위 또는 비율)
                    'height' => 200,           // 세로 높이
                    'marginTop' => 10,
                    'marginLeft' => 10,
                    'preserveAspectRatio' => true, // 가로세로 비율 유지
                    'alignment' => \PhpOffice\PhpWord\SimpleType\Jc::CENTER
                ));
            }
            $section->addTextBreak(); // 줄바꿈

        if(!empty($row->filetype3)) {
            //Figure
            $fileType = ($row->filetype3 == 'F') ? 'Figure' : 'Table';

            // 타입에 따라 해당 카운터 증가 및 번호 생성
            if ($fileType == 'Figure') {
                $figureCount++;
                $displayTitle = "Figure " . $figureCount;
            } else {
                $tableCount++;
                $displayTitle = "Table " . $tableCount;
            }

            $section->addText(
                $displayTitle,
                array('name' => 'Arial', 'size' => 11, 'bold' => true),
                array('alignment' => 'left')
            );
        }

            $rowPath = $row->realfile3 ?? '';
            $imagePath = public_path($rowPath);

            if (!empty($rowPath) && file_exists($imagePath)) {
                // 이미지 삽입
                $section->addImage($imagePath, array(
                    'width' => 300,           // 가로 너비 (pixel 단위 또는 비율)
                    'height' => 200,           // 세로 높이
                    'marginTop' => 10,
                    'marginLeft' => 10,
                    'preserveAspectRatio' => true, // 가로세로 비율 유지
                    'alignment' => \PhpOffice\PhpWord\SimpleType\Jc::CENTER
                ));
            }
            $section->addTextBreak(); // 줄바꿈


        // 파일 작성
        return $phpWord;
    }

    public function upsertService(Request $request)
    {
        $this->data['step'] = $request->step ?? '1';
        $this->data['country_list'] = Country::orderBy('sid')->get()->keyBy('sid');
        $this->data['maxAddCnt'] = $this->abstractConfig['maxAddCnt'];

        $this->data['abs'] = AbstractApply::withTrashed()->findOrFail($request->sid);

        $this->data['abstractSetting'] = $this->workshopSetting;
        $this->data['captcha'] = (new CommonServices())->captchaMakeService();

        return $this->data;
    }

    public function remailService(Request $request)
    {
        $this->data['abs'] = AbstractApply::withTrashed()->findOrFail($request->sid);

        return $this->data;
    }

    public function memoService(Request $request)
    {
        $abs = AbstractApply::findOrFail($request->sid);

        $this->data['abs'] = $abs;

        return $this->data;
    }

    public function dataAction(Request $request)
    {
        switch ($request->case) {
            case 'time-save':
                return $this->timeSave($request);

            case 'abstract-step1':
                return $this->step1Services($request);
            case 'abstract-step2':
                return $this->step2Services($request);
            case 'abstract-step3':
                return $this->step3Services($request);

            case 'abstract-delete':
                return $this->abstractDelete($request);
            case 'abstract-restore':
                return $this->abstractRestore($request);

            case 'resend-mail':
                return $this->resendMail($request);
            case 'memo-write':
                return $this->memoWrite($request);


            case 'add-affiliation':
            case 'add-author':
//            case 'change-topic':
            case 'captcha-compare':
                return (new $this->webAbstractServices())->dataAction($request);

            default:
                return notFoundRedirect();
        }
    }

    private function timeSave(Request $request)
    {
        $this->transaction();

        try {
            $abstractSetting = AbstractSetting::first();
            $abstractSetting->{$request->field} = $request->value;
            $abstractSetting->update();

            $this->dbCommit('관리자 - 초록세팅 시간변경');

            return $this->returnJsonData('alert', [
                'case' => true,
                'msg' => '저장 되었습니다.',
                'location' => $this->ajaxActionLocation('reload'),
            ]);
        } catch (\Exception $e) {
            return $this->dbRollback($e);
        }
    }

    private function step1Services(Request $request)
    {
        $this->transaction();

        try {
            $abs = AbstractApply::findOrFail($request->sid);

            $this->affiDeleteRestore($request, $abs->sid);

            $this->dbCommit( ( checkUrl() == 'admin' ? '관리자 ' : '사용자' ).' - 초록 step1 수정');

            return $this->returnJsonData('location', $this->ajaxActionLocation('replace', route('abstract.modify',['step'=>'2','sid'=>$abs->sid]) ));

        } catch (\Exception $e) {
            return $this->dbRollback($e);
        }
    }

    private function step2Services(Request $request)
    {
        $this->transaction();

        try {
            $abs = AbstractApply::findOrFail($request->sid);

            $abs->setByStep2($request);
            $abs->update();

            $this->dbCommit( ( checkUrl() == 'admin' ? '관리자 ' : '사용자' ).' - 초록 step2 수정');

            return $this->returnJsonData('location', $this->ajaxActionLocation('replace', route('abstract.modify',['step'=>'3','sid'=>$abs->sid]) ));

        } catch (\Exception $e) {
            return $this->dbRollback($e);
        }
    }

    private function step3Services(Request $request)
    {
        $this->transaction();

        try {
            $abs = AbstractApply::findOrFail($request->sid);

            $abs->updated_at = date('Y-m-d H:i:s');
            $abs->update(); // created_at만 생성됨

            $this->dbCommit( ( checkUrl() == 'admin' ? '관리자 ' : '사용자' ).' - 초록 step3 수정');

            return $this->returnJsonData('alert', [
                'case' => true,
                'msg' => '수정 되었습니다.',
                'winClose' => $this->ajaxActionWinClose(true),
            ]);

        } catch (\Exception $e) {
            return $this->dbRollback($e);
        }
    }

    private function affiDeleteRestore(Request $request, $abs_sid){

// ====================================== affiliation (affiliation 등록 및 수정) ================================================================================
        // Affiliation 제거
        if( isset($abs_sid) ){
            Affiliations::where('abs_sid', $abs_sid)->forceDelete();

            foreach ($request->affiliation_ord ?? [] as $key => $val) {
                $setData = [
                    'abs_sid' => $abs_sid,
                    'country' => $request->country[$key] ?? null,
                    'department' => $request->department[$key] ?? null,
                    'affi' => $request->affi[$key] ?? null,
                ];

                $abstractAffiliation = new Affiliations();
                $abstractAffiliation->setByData($setData);
                $abstractAffiliation->save();
            }
        }
// ====================================== //affiliation (affiliation 등록 및 수정) ===============================================================================

// ====================================== author (author 등록 및 수정) ================================================================================
        // Author 삭제
        if( isset($abs_sid) ) {
            Authors::where('abs_sid', $abs_sid)->forceDelete();

            foreach ($request->author_ord ?? [] as $key => $val) {
                $eq = $val;

                $setData = [
                    'abs_sid' => $abs_sid,
                    'presenter_yn' => ($request->input("presenter_yn") == $eq ? 'Y' : 'N'),
                    'c_author_yn' => (in_array($eq, $request->input("c_author_yn") ) ? 'Y' : 'N'),
                    'first_name' => $request->first_name[$key],
                    'last_name' => $request->last_name[$key],
                    'email' => $request->email[$key],
                    'phone' => $request->phone[$key] ?? null,
                    'affiliation' => $request->input("affiliation_check_{$eq}"),
                ];

                $abstractAuthor = new Authors();
                $abstractAuthor->setByData($setData);
                $abstractAuthor->save();
            }
        }
// ====================================== //author (author 등록 및 수정) ===============================================================================
    }

    private function abstractDelete(Request $request)
    {
        $this->transaction();

        try {
            $abstract = AbstractApply::findOrFail($request->sid);
            $abstract->del='Y';
            $abstract->deleted_at=date('Y-m-d H:i:s');
            $abstract->update();

            $this->dbCommit('관리자 - 초록접수 삭제');

            return $this->returnJsonData('alert', [
                'case' => true,
                'msg' => '삭제 되었습니다.',
                'location' => $this->ajaxActionLocation('reload'),
            ]);
        } catch (\Exception $e) {
            return $this->dbRollback($e);
        }
    }

    private function abstractRestore(Request $request)
    {
        $this->transaction();

        try {
            $abstract = AbstractApply::withTrashed()->findOrFail($request->sid);
            $abstract->del='N';
            $abstract->deleted_at=null;
            $abstract->update();

            $this->dbCommit('관리자 - 초록접수 원복');

            return $this->returnJsonData('alert', [
                'case' => true,
                'msg' => '원복 되었습니다.',
                'location' => $this->ajaxActionLocation('reload'),
            ]);
        } catch (\Exception $e) {
            return $this->dbRollback($e);
        }
    }

    private function resendMail(Request $request)
    {
        $abs = AbstractApply::findOrFail($request->sid);
        if(empty($request->email)){
            $email = $abs->user->uid;
        }else{
            $email = $request->email;
        }

        // 메일 발송
        $mailData = [
            'receiver_name' => $abs->user->first_name.' '.$abs->user->last_name,
            'receiver_email' => $email,
            'body' => view("template.abstract-create", ['abs' => $abs])->render(),
        ];

        $mailResult = (new MailRealSendServices())->mailSendService($mailData, 'abstract-create');

        if ($mailResult !== 'suc') {
            return $mailResult;
        }

        return $this->returnJsonData('alert', [
            'case' => true,
            'msg' => '재발송 되었습니다.',
            'winClose' => $this->ajaxActionWinClose(true),
        ]);
    }

    private function dbChange(Request $request)
    {
        $field = $request->field;
        $value = $request->value;

        $this->transaction();

        try {
            $abstract = WorkshopAbstractApply::where('w_sid', $this->workshopSetting->sid)->findOrFail($request->sid);
            $abstract->{$field} = $value;
            $abstract->update();

            $this->dbCommit('관리자 - 초록접수 부분 수정');

            return $this->returnJsonData('alert', [
                'case' => true,
                'msg' => '수정 되었습니다.',
                'location' => $this->ajaxActionLocation('reload'),
            ]);
        } catch (\Exception $e) {
            return $this->dbRollback($e);
        }
    }

    private function memoWrite(Request $request)
    {
        $this->transaction();

        try {
            $registration = AbstractApply::findOrFail($request->sid);
            $registration->memo = $request->memo;
            $registration->update();

            $this->dbCommit('관리자 - 초록접수 메모 수정');

            return $this->returnJsonData('alert', [
                'case' => true,
                'msg' => '수정 되었습니다.',
                'winClose' => $this->ajaxActionWinClose(true),
            ]);
        } catch (\Exception $e) {
            return $this->dbRollback($e);
        }
    }
}
