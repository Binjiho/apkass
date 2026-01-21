<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Events\AfterSheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Cell\Coordinate;


class AbstractExcel implements FromCollection, WithHeadings, ShouldAutoSize, WithEvents, WithMapping
{
    private $userConfig;
    private $abstractConfig;
    private $collection;
    private $total;
    private $row = 0;
    private $country_list;

    public function __construct($data)
    {

        $this->userConfig = getConfig('user');
        $this->abstractConfig = getConfig('abstracts');
        $this->collection = $data['collection'];
        $this->total = $data['total'];
        $this->country_list = $data['country_list'];
    }

    /**
     * @return \Illuminate\Support\Collection
     */
    public function collection()
    {
        return $this->collection;
    }

    private function superscript($num) {
        $map = ['0'=>'⁰','1'=>'¹','2'=>'²','3'=>'³','4'=>'⁴','5'=>'⁵','6'=>'⁶','7'=>'⁷','8'=>'⁸','9'=>'⁹'];
        return collect(str_split($num))->map(fn($d) => $map[$d] ?? $d)->implode('');
    }

    // 💡 Figure 파일명 생성을 위한 헬퍼 함수도 클래스 안에 추가해 주세요.
    private function getFigureName($data, $targetIdx) {
        $f_idx = 0; $t_idx = 0;
        for ($i = 1; $i <= 3; $i++) {
            $real = $data->{'realfile'.$i};
            if (!$real) continue;

            $type = strtoupper($data->{'filetype'.$i} ?? 'F');
            if ($type == 'F') $f_idx++; else $t_idx++;

            if ($i == $targetIdx) {
                $typeName = ($type == 'F') ? 'Figure' : 'Table';
                $num = ($type == 'F') ? $f_idx : $t_idx;
                $ext = pathinfo($real, PATHINFO_EXTENSION);
                return "{$data->reg_num}_{$typeName}{$num}.{$ext}";
            }
        }
        return '';
    }

    private function setLink($sheet, $addr, $url) {
        $sheet->getCell($addr)->getHyperlink()->setUrl($url);
        $sheet->getStyle($addr)->getFont()->getColor()->setARGB('FF0000FF');
        $sheet->getStyle($addr)->getFont()->setUnderline(true);
    }

    public function headings(): array
    {
        # 첫번째
        $head = [
            'No',
            '최초 등록일',
            '사전등록여부',
            '초록번호',
            'Presentation Type',
            '1st Topic',
            '2nd Topic',

            'Presenting Name',
            'Presenting Country',
            'Presenting Department',
            'Presenting Affiliation',
            'Presenting E-mail',
            'Presenting Mobile',

            'Corresponding Author Name',
            'Corresponding Author Country',
            'Corresponding Author Department',
            'Corresponding Author Affiliation',
            'Corresponding Author E-mail',
            'Corresponding Author Mobile',

            'Abstract Title',
            'Purpose',
            'Methods',
            'Results',
            'Conclusion',
            'Keyword1',
            'Keyword2',
            'Keyword3',
            'Keyword4',
            'Keyword5',

            'Figure & Table 1',
            'Figure & Table 2',
            'Figure & Table 3',
            'Upload Abstract Word file',

            '* Do you have any conflicts of interest to disclose?',
            '* Disclosure statement',
            'Copyright Agreement',

            'Authors',
            'Affiliations',
        ];

        // 2. Affiliation 1~20 (39번 컬럼부터 시작)
        for ($i = 1; $i <= 20; $i++) {
            $head[] = "Affiliation{$i} Country";
            $head[] = "Affiliation{$i} Department";
            $head[] = "Affiliation{$i} Affiliation";
        }

        // 3. Author 1~20
        for ($i = 1; $i <= 20; $i++) {
            $head[] = "Author{$i} Name";
            $head[] = "Author{$i} E-mail";
            $head[] = "Author{$i} Phone Number";
            $head[] = "Author{$i} Country";
            $head[] = "Author{$i} Department";
            $head[] = "Author{$i} Affiliation";
            $head[] = "Author{$i} Presenting Author";
            $head[] = "Author{$i} Corresponding Author";
        }

        $head[] = '메모'; // 마지막 컬럼

        return $head; // 1단 헤더이므로 배열 하나만 반환
    }


    public function map($data): array
    {
        $row = [];
        $this->row++; // 여기서 한 번만 증가시킵니다.

        $affMap = [];
        foreach ($data->affiliations as $i => $aff) {
            $affMap[$i + 1] = $aff;
        }

        // 국가 번호를 가져오는 헬퍼 클로저
        $getPhoneWithCode = function($phone, $affiliations) use ($affMap) {
            if (empty($phone)) return '';

            $ccode = '';
            // 첫 번째 선택된 소속의 국가 정보를 기준으로 국가 번호를 찾음
            if (!empty($affiliations) && isset($affMap[$affiliations[0]])) {
                $countryId = $affMap[$affiliations[0]]->country;
                // $this->country_list 내에 code 컬럼이 있다고 가정
                $ccode = $this->country_list[$countryId]->code ?? '';
            }

            return trim(($ccode ? '+'.$ccode : '') . ' ' . $phone);
        };

        // [1-7] 기본 정보
        $row[] = $this->total - ($this->row - 1); // 현재 번호 계산
        $row[] = $data->created_at ?? '';
        $row[] = 'X';
        $row[] = $data->reg_num ?? '';
        $row[] = $this->abstractConfig['type'][$data->type] ?? '';
        $row[] = $this->abstractConfig['topic'][$data->topic] ?? '';
        $row[] = $this->abstractConfig['subtopic'][$data->subtopic] ?? '';

        // [8-13] Presenting Author 정보
        $pC = []; $pD = []; $pA = [];
        foreach ($data->presenter->affiliation ?? [] as $affNo) {
            if (isset($affMap[$affNo])) {
                $aff = $affMap[$affNo];
                $pC[] = $this->country_list[$aff->country]->name ?? '';
                $pD[] = $aff->department ?? '';
                $pA[] = $aff->affi ?? '';
            }
        }
        $row[] = trim(($data->presenter->first_name ?? '').' '.($data->presenter->last_name ?? ''));
        $row[] = implode(', ', array_unique($pC));
        $row[] = implode(', ', array_unique($pD));
        $row[] = implode(', ', array_unique($pA));
        $row[] = $data->presenter->email ?? '';
        $row[] = $getPhoneWithCode($data->presenter->phone ?? '', $data->presenter->affiliation ?? []);
//        $row[] = $data->presenter->phone ?? '';

        // [14-19] Corresponding Author 정보
        $corNames = []; $corCountries = []; $corDepts = []; $corAffs = []; $corEmails = []; $corPhones = [];
        foreach ($data->corresponders as $cor) {
            $corNames[] = trim(($cor->first_name ?? '').' '.($cor->last_name ?? ''));
            $corEmails[] = $cor->email ?? '';
            $corPhones[] = $getPhoneWithCode($cor->phone ?? '', $cor->affiliation ?? []);
            foreach ($cor->affiliation ?? [] as $affNo) {
                if (isset($affMap[$affNo])) {
                    $aff = $affMap[$affNo];
                    $corCountries[] = $this->country_list[$aff->country]->name ?? '';
                    $corDepts[] = $aff->department ?? '';
                    $corAffs[] = $aff->affi ?? '';
                }
            }
        }
        $row[] = implode(', ', array_filter(array_unique($corNames)));
        $row[] = implode(', ', array_filter(array_unique($corCountries)));
        $row[] = implode(', ', array_filter(array_unique($corDepts)));
        $row[] = implode(', ', array_filter(array_unique($corAffs)));
        $row[] = implode(', ', array_filter(array_unique($corEmails)));
        $row[] = implode(', ', array_filter(array_unique($corPhones)));

        // [20-29] 제목, 본문, 키워드
        $row[] = $data->title ?? '';
        $row[] = strip_tags($data->purpose ?? '');
        $row[] = strip_tags($data->methods ?? '');
        $row[] = strip_tags($data->results ?? '');
        $row[] = strip_tags($data->conclusion ?? '');
        $row[] = $data->keyword1 ?? '';
        $row[] = $data->keyword2 ?? '';
        $row[] = $data->keyword3 ?? '';
        $row[] = $data->keyword4 ?? '';
        $row[] = $data->keyword5 ?? '';

        // [30-33] 파일명 (가공된 이름 사용)
        $row[] = $this->getFigureName($data, 1); // Figure 1 (AD열)
        $row[] = $this->getFigureName($data, 2); // Figure 2 (AE열)
        $row[] = $this->getFigureName($data, 3); // Figure 3 (AF열)
        $row[] = $data->filename4 ?? '';         // Word File (AG열)

        // [34-36] Disclosure 및 Agreement
        $row[] = $this->abstractConfig['disclose'][$data->disclose] ?? '';
        $row[] = $data->disclose_etc ?? '';
        $row[] = ($data->agree ?? '') == 'Y' ? 'I agree' : 'I do not agree';

        // [37] Authors 요약 (위첨자 적용)
        $authorsSummary = [];
        foreach ($data->authors as $author) {
            $sup = $this->superscript(implode(',', $author->affiliation ?? []));
            $authorsSummary[] = trim(($author->first_name ?? '').' '.($author->last_name ?? '')).$sup;
        }
        $row[] = implode(', ', $authorsSummary);

        // [38] Affiliations 요약 (위첨자 적용)
        $affSummary = [];
        foreach ($affMap as $no => $aff) {
            $affSummary[] = $this->superscript((string)$no).' '.$aff->affi;
        }
        $row[] = implode("\n", $affSummary);

        // 💡 여기서부터 빠졌던 상세 데이터 루프입니다!

        // [39~98] Affiliation 상세 1~20 (3컬럼씩)
        for ($i = 1; $i <= 20; $i++) {
            if (isset($affMap[$i])) {
                $aff = $affMap[$i];
                $row[] = $this->country_list[$aff->country]->name ?? '';
                $row[] = $aff->department ?? '';
                $row[] = $aff->affi ?? '';
            } else {
                $row[] = ''; $row[] = ''; $row[] = '';
            }
        }

        // [99~258] Author 상세 1~20 (8컬럼씩)
        for ($i = 0; $i < 20; $i++) {
            if (isset($data->authors[$i])) {
                $author = $data->authors[$i];
                $aC = []; $aD = []; $aA = [];
                foreach ($author->affiliation ?? [] as $aNo) {
                    if (isset($affMap[$aNo])) {
                        $aff = $affMap[$aNo];
                        $aC[] = $this->country_list[$aff->country]->name ?? '';
                        $aD[] = $aff->department ?? '';
                        $aA[] = $aff->affi ?? '';
                    }
                }
                $row[] = trim(($author->first_name ?? '').' '.($author->last_name ?? ''));
                $row[] = $author->email ?? '';
                $row[] = $getPhoneWithCode($author->phone ?? '', $author->affiliation ?? []);
                $row[] = implode(', ', array_unique($aC));
                $row[] = implode(', ', array_unique($aD));
                $row[] = implode(', ', array_unique($aA));
                $row[] = ($author->presenter_yn ?? 'N') == 'Y' ? 'Y' : 'N';
                $row[] = ($author->corresponding_yn ?? 'N') == 'Y' ? 'Y' : 'N';
            } else {
                for ($j = 0; $j < 8; $j++) $row[] = '';
            }
        }

        // [259] 마지막 메모
        $row[] = $data->memo ?? '';

        return $row;
    }



    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function (AfterSheet $event) {
                $sheet = $event->sheet->getDelegate();
                $highestCol = $sheet->getHighestColumn();
                $highestRow = $sheet->getHighestRow();

                // 1단 헤더 스타일 설정
                $sheet->getStyle("A1:{$highestCol}1")->getFont()->setBold(true);
                $sheet->getStyle("A1:{$highestCol}1")->getFill()
                    ->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)
                    ->getStartColor()->setARGB('FFE9F1F8');

                // 💡 [수정됨] for 문 대신 foreach 사용 (LazyCollection 에러 해결)
                foreach ($this->collection as $idx => $row) {
                    // $idx는 0부터 시작하므로, 1단 헤더 다음인 2행부터 시작하려면 +2
                    $line = $idx + 2;

                    // 하이퍼링크 주입 (AD~AG 컬럼)
                    if (!empty($row->realfile1)) $this->setLink($sheet, "AD{$line}", $row->excelDownload1());
                    if (!empty($row->realfile2)) $this->setLink($sheet, "AE{$line}", $row->excelDownload2());
                    if (!empty($row->realfile3)) $this->setLink($sheet, "AF{$line}", $row->excelDownload3());
                    if (!empty($row->realfile4)) $this->setLink($sheet, "AG{$line}", $row->excelDownload4());
                }

                // 전체 중앙 정렬 및 테두리
                $sheet->getStyle("A1:{$highestCol}{$highestRow}")->getAlignment()
                    ->setHorizontal(Alignment::HORIZONTAL_CENTER)
                    ->setVertical(Alignment::VERTICAL_CENTER)
                    ->setWrapText(true);
            },
        ];
    }
}
