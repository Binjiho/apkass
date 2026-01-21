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

    public function headings(): array
    {
        # 첫번째
        $row1 = [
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
            '* Do you have any conflicts of interest to disclose?',
            'Copyright Agreement',

            'Authors',
            'Affiliations',
        ];

        // 2. 두 번째 줄 헤더 (빈 값으로 시작)
        $row2 = array_fill(0, count($row1), '');

        # affiliation
        for ($i = 1; $i <= 20; $i++) {
            // 1행
            $row1[] = 'Affiliation ' . $i;
            $row1[] = '';
            $row1[] = '';

            // 2행
            $row2[] = 'Country';
            $row2[] = 'Department';
            $row2[] = 'Affiliation';
        }

        # author
        $authorSub = [
            'Name',
            'E-mail',
            'Phone Number',
            'Country',
            'Department',
            'Affiliation',
            'Presenting Author',
            'Corresponding Author',
        ];

        for ($i = 1; $i <= 20; $i++) {
            $row1[] = 'Author ' . $i;
            for ($j = 1; $j < count($authorSub); $j++) {
                $row1[] = '';
            }

            foreach ($authorSub as $sub) {
                $row2[] = $sub;
            }
        }

        # 나머지
        $tail = [

            '메모',

        ];

        foreach ($tail as $text) {
            $row1[] = $text;
            $row2[] = '';
        }

        return [$row1, $row2];
    }


    public function map($data): array
    {
        $row = [];
        $affMap = [];

        // 1. 루프 시작 전 또는 섹션 상단에 카운터 변수 초기화
        $figureCount = 0;
        $tableCount = 0;

        foreach ($data->affiliations as $i => $aff) {
            $no = $i + 1;
            $affMap[$no] = $aff;
        }

        $row[] = $this->total - ($this->row++);
        $row[] = $data->created_at ?? '';
        $row[] = 'X';
        $row[] = $data->reg_num ?? '';
        $row[] = $this->abstractConfig['type'][$data->type] ?? '';
        $row[] = $this->abstractConfig['topic'][$data->topic] ?? '';

        $row[] = $this->abstractConfig['subtopic'][$data->subtopic] ?? '';

        $authorsText = [];
        foreach ($data->authors as $author) {
            $sup = $this->superscript(implode(',', $author->affiliation ?? []));
            $authorsText[] = trim($author->first_name.' '.$author->last_name).$sup;
        }
        $row[] = implode(', ', $authorsText);

        $affText = [];
        foreach ($affMap as $no => $aff) {
            $affText[] = $this->superscript($no).' '.$aff->affi;
        }
        $row[] = implode("\n", $affText);
        $row[] = $data->title ?? '';

        # affiliation
        for ($i = 1; $i <= 20; $i++) {
            if (isset($affMap[$i])) {
                $aff = $affMap[$i];
                $row[] = $this->country_list[$aff->country]->name ?? '';
                $row[] = $aff->department ?? '';
                $row[] = $aff->affi ?? '';
            } else {
                $row[] = '';
                $row[] = '';
                $row[] = '';
            }
        }

        # author
        for ($i = 0; $i < 20; $i++) {
            if (isset($data->authors[$i])) {

                $author = $data->authors[$i];

                $countries    = [];
                $departments  = [];
                $affiliations = [];

                foreach ($author->affiliation ?? [] as $affNo) {
                    if (isset($affMap[$affNo])) {
                        $aff = $affMap[$affNo];

                        if (!empty($aff->country) && isset($this->country_list[$aff->country])) {
                            $countries[] = $this->country_list[$aff->country]->name;
                        }

                        $departments[]  = $aff->department ?? '';
                        $affiliations[] = $aff->affi ?? '';
                    }
                }

                $row[] = trim($author->first_name.' '.$author->last_name);
                $row[] = $author->email ?? '';
                $row[] = $author->phone ?? '';
                $row[] = implode(', ', array_unique($countries));
                $row[] = implode(', ', array_unique($departments));
                $row[] = implode(', ', array_unique($affiliations));
                $row[] = $author->presenter_yn === 'Y' ? 'Y' : 'N';
                $row[] = $author->corresponding_yn === 'Y' ? 'Y' : 'N';

            } else {
                for ($j = 0; $j < 8; $j++) {
                    $row[] = '';
                }
            }
        }


        # presenter
        $presenterCountries   = [];
        $presenterDepartments  = [];
        $presenterAffiliations = [];

        foreach ($data->presenter->affiliation ?? [] as $affNo) {
            if (isset($data->affiliations[$affNo - 1])) {
                $aff = $data->affiliations[$affNo - 1];

                if (!empty($aff->country) && isset($this->country_list[$aff->country])) {
                    $presenterCountries[] = $this->country_list[$aff->country]->name;
                }

                $presenterDepartments[]  = $aff->department ?? '';
                $presenterAffiliations[] = $aff->affi ?? '';
            }
        }

        $row[] = $data->presenter->first_name.' '.$data->presenter->last_name ?? '';
        $row[] = implode(', ', array_unique($presenterCountries));
        $row[] = implode(', ', array_unique($presenterDepartments));
        $row[] = implode(', ', array_unique($presenterAffiliations));
        $row[] = $data->presenter->email ?? '';
        $row[] = $data->presenter->phone ?? '';

        # corresponder
        // 1. 정보를 담을 임시 배열 초기화
        $corNames = [];
        $corCountries = [];
        $corDepartments = [];
        $corAffs = [];
        $corEmails = [];
        $corPhones = [];

        // 2. 여러 명의 교신저자 루프 돌리기
        foreach ($data->corresponders as $corAuthor) {
            // 이름 추가
            $corNames[] = ($corAuthor->first_name ?? '') . ' ' . ($corAuthor->last_name ?? '');

            // 이메일 및 연락처 추가
            $corEmails[] = $corAuthor->email ?? '';
            $corPhones[] = $corAuthor->phone ?? '';

            // 해당 저자의 소속 정보 처리 (기존 로직 유지)
            foreach ($corAuthor->affiliation ?? [] as $affNo) {
                if (isset($data->affiliations[$affNo - 1])) {
                    $aff = $data->affiliations[$affNo - 1];

                    if (!empty($aff->country) && isset($this->country_list[$aff->country])) {
                        $corCountries[] = $this->country_list[$aff->country]->name;
                    }

                    $corDepartments[]  = $aff->department ?? '';
                    $corAffs[] = $aff->affi ?? '';
                }
            }
        }

        // 3. 엑셀 행($row)에 데이터 추가 (중복 제거 및 쉼표 구분)
        $row[] = implode(', ', array_filter(array_unique($corNames)));      // 교신저자명
        $row[] = implode(', ', array_filter(array_unique($corCountries)));  // 국가
        $row[] = implode(', ', array_filter(array_unique($corDepartments)));// 부서
        $row[] = implode(', ', array_filter(array_unique($corAffs)));       // 소속기관
        $row[] = implode(', ', array_filter(array_unique($corEmails)));     // 이메일
        $row[] = implode(', ', array_filter(array_unique($corPhones)));     // 연락처

        $row[] = strip_tags($data->purpose) ?? '';
        $row[] = strip_tags($data->methods) ?? '';
        $row[] = strip_tags($data->results) ?? '';
        $row[] = strip_tags($data->conclusion) ?? '';

        $row[] = $data->keyword1 ?? '';
        $row[] = $data->keyword2 ?? '';
        $row[] = $data->keyword3 ?? '';
        $row[] = $data->keyword4 ?? '';
        $row[] = $data->keyword5 ?? '';

        # 키워드 다섯개인데 하나로
//        $keywords = [];
//
//        for ($i = 1; $i <= 5; $i++) {
//            $value = trim($data->{'keyword'.$i} ?? '');
//            if ($value !== '') {
//                $keywords[] = $value;
//            }
//        }

        # 파일들 작업
        $figures = [];
        $f_idx = 0; // Figure용 순번 카운터
        $t_idx = 0; // Table용 순번 카운터

        for ($i = 1; $i <= 3; $i++) {
            $realfile = $data->{'realfile'.$i} ?? '';
            $filetype = strtoupper(trim($data->{'filetype'.$i} ?? ''));

            if ($realfile) {
                if ($filetype == 'F') {
                    $f_idx++; // Figure를 만났을 때만 증가
                    $typeName = 'Figure';
                    $num = $f_idx;
                } else if($filetype == 'T') {
                    $t_idx++; // Table을 만났을 때만 증가
                    $typeName = 'Table';
                    $num = $t_idx;
                }

                $ext = pathinfo($realfile, PATHINFO_EXTENSION);
                // $num을 사용하여 타입별 개별 번호 부여
                $figures[$i] = $data->reg_num . "_" . $typeName . $num . "." . $ext;
            } else {
                $figures[$i] = '';
            }
        }

        $figure1 = $figures[1];
        $figure2 = $figures[2];
        $figure3 = $figures[3];

        $row[] = $figure1;
        $row[] = $figure2;
        $row[] = $figure3;
        $row[] = $data->filename4 ?? '';

        $row[] = $this->abstractConfig['disclose'][$data->disclose] ?? '';
        $row[] = $data->disclose_etc ?? '';
        $row[] = $data->agree == 'Y' ? 'I agree' : 'I do not agree';
        $row[] = $data->memo ?? '';


        return $row;
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function (AfterSheet $event) {
                $sheet = $event->sheet->getDelegate();

                $sheet->getStyle('A1:ZZ2')->getAlignment()
                    ->setWrapText(true)
                    ->setHorizontal(Alignment::HORIZONTAL_CENTER)
                    ->setVertical(Alignment::VERTICAL_CENTER);

                $sheet->getStyle('A1:ZZ2')->getFont()
                    ->setBold(true)
                    ->setSize(12);

                $sheet->getRowDimension(1)->setRowHeight(30);
                $sheet->getRowDimension(2)->setRowHeight(30);

                $singleHeaderCols = 9;
                for ($col = 1; $col <= $singleHeaderCols; $col++) {
                    $sheet->mergeCellsByColumnAndRow($col, 1, $col, 2);
                }

                $affiliationStartCol = 10;
                $affiliationCount   = 20;
                $affiliationSpan    = 3;

                for ($i = 0; $i < $affiliationCount; $i++) {
                    $start = $affiliationStartCol + ($i * $affiliationSpan);
                    $end   = $start + ($affiliationSpan - 1);

                    $sheet->mergeCellsByColumnAndRow($start, 1, $end, 1);
                }

                $authorStartCol = $affiliationStartCol + ($affiliationCount * $affiliationSpan);
                $authorCount    = 20;
                $authorSpan     = 8;

                for ($i = 0; $i < $authorCount; $i++) {
                    $start = $authorStartCol + ($i * $authorSpan);
                    $end   = $start + ($authorSpan - 1);

                    $sheet->mergeCellsByColumnAndRow($start, 1, $end, 1);
                }

                $lastCol = $authorStartCol + ($authorCount * $authorSpan) - 1;
                $endSingleCol = $lastCol + 1;
                $totalColumns =  $endSingleCol + 25;

                for ($col = $endSingleCol; $col <= $totalColumns; $col++) {
                    $sheet->mergeCellsByColumnAndRow($col, 1, $col, 2);
                }

                $highestColumn = $sheet->getHighestColumn();
                $highestRow = $sheet->getHighestRow();

                $sheet->getStyle("A1:{$highestColumn}{$highestRow}")->applyFromArray([
                    'alignment' => [
                        'horizontal' => Alignment::HORIZONTAL_CENTER,
                        'vertical'   => Alignment::VERTICAL_CENTER,
                        'wrapText'   => true,
                    ],
                    'borders' => [
                        'allBorders' => [
                            'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
                            'color' => ['argb' => 'FF000000'],
                        ],
                    ],
                ]);

                $wrapColumns = ['IR', 'IS', 'IT', 'IU']; // 원하는 컬럼
                foreach ($wrapColumns as $col) {
                    $sheet->getColumnDimension($col)->setAutoSize(false);
                    $sheet->getColumnDimension($col)->setWidth(28);

                    $sheet->getStyle("{$col}3:{$col}{$highestRow}")
                        ->getAlignment()
                        ->setWrapText(true)
                        ->setVertical(Alignment::VERTICAL_TOP);
                }

                for ($i = 3; $i <= $highestRow; $i++) {
                    $sheet->getRowDimension($i)->setRowHeight(60); // 2~3줄 정도 보이도록
                }

                $startRow = 3; // 데이터 시작 행
                foreach ($this->collection as $index => $row) {
                    $currentRow = $startRow + $index;

                    // 1. 카운터를 0으로 초기화
                    $f_idx = 0;
                    $t_idx = 0;

// --- 첫 번째 파일 처리 ---
                    $figure1 = '';
                    if (!empty($row->realfile1)) {
                        $file_type = ($row->filetype1 == 'F') ? 'Figure' : 'Table';

                        // 타입별 번호 부여
                        if ($file_type == 'Figure') { $f_idx++; $num = $f_idx; }
                        else { $t_idx++; $num = $t_idx; }

                        $ext = pathinfo($row->realfile1, PATHINFO_EXTENSION);
                        // 점(.)을 명시적으로 연결
                        $figure1 = $row->reg_num . '_' . $file_type . $num . '.' . $ext;
                    }

// --- 두 번째 파일 처리 ---
                    $figure2 = '';
                    if (!empty($row->realfile2)) {
                        $file_type = ($row->filetype2 == 'F') ? 'Figure' : 'Table';

                        if ($file_type == 'Figure') { $f_idx++; $num = $f_idx; }
                        else { $t_idx++; $num = $t_idx; }

                        $ext = pathinfo($row->realfile2, PATHINFO_EXTENSION);
                        $figure2 = $row->reg_num . '_' . $file_type . $num . '.' . $ext;
                    }

// --- 세 번째 파일 처리 ---
                    $figure3 = '';
                    if (!empty($row->realfile3)) {
                        $file_type = ($row->filetype3 == 'F') ? 'Figure' : 'Table';

                        if ($file_type == 'Figure') { $f_idx++; $num = $f_idx; }
                        else { $t_idx++; $num = $t_idx; }

                        $ext = pathinfo($row->realfile3, PATHINFO_EXTENSION);
                        $figure3 = $row->reg_num . '_' . $file_type . $num . '.' . $ext;
                    }

                    #abstract file
                    $abstrat_file = !empty($row->realfile4) ? $row->filename4 : '';

                    if (!empty($row->realfile1)) {
                        $sheet->getCell("IR{$currentRow}")
                            ->setValue($figure1 ?? '파일1')
                            ->getHyperlink()
                            ->setUrl($row->excelDownload1());
                    }

                    if (!empty($row->realfile2)) {
                        $sheet->getCell("IS{$currentRow}")
                            ->setValue($figure2 ?? '파일2')
                            ->getHyperlink()
                            ->setUrl($row->excelDownload2());
                    }

                    if (!empty($row->realfile3)) {
                        $sheet->getCell("IT{$currentRow}")
                            ->setValue($figure3 ?? '파일3')
                            ->getHyperlink()
                            ->setUrl($row->excelDownload3());
                    }

                    if (!empty($row->realfile4)) {
                        $sheet->getCell("IU{$currentRow}")
                            ->setValue($abstrat_file ?? '파일4')
                            ->getHyperlink()
                            ->setUrl($row->excelDownload4());
                    }
                }
            },
        ];
    }
}
