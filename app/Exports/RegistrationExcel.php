<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Events\AfterSheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;

class RegistrationExcel implements FromCollection, WithHeadings, ShouldAutoSize, WithEvents, WithMapping
{
    private $userConfig;
    private $registrationConfig;
    private $collection;
    private $total;
    private $row = 0;

    public function __construct($data)
    {
        $this->userConfig = getConfig('user');
        $this->registrationConfig = getConfig('registration');
        $this->collection = $data['collection'];
        $this->total = $data['total'];
    }

    /**
     * @return \Illuminate\Support\Collection
     */
    public function collection()
    {
        return $this->collection;
    }

    // 하이퍼링크 스타일 및 연결 헬퍼 함수
    private function setLink($sheet, $addr, $url) {
        $sheet->getCell($addr)->getHyperlink()->setUrl($url);
        $sheet->getStyle($addr)->getFont()->getColor()->setARGB('FF0000FF'); // 파란색
        $sheet->getStyle($addr)->getFont()->setUnderline(true); // 밑줄
    }

    public function headings(): array
    {
        return [
            'No',
            '회원번호',
            '접수번호',
            '등록상태',
            '등록구분',

            'ID',
            'Country',
            'Name(Kor)',
            'Affiliation',
            '의사면허번호',

            'Cell Phone',
            'Special Dietary',
            'Category',
            'File',
            'Golf Competition',

            'Welcome Reception',
            'Gala Dinner',
            'Registration of Accompanying Person',
            'Golf Accompanying Person',
            'Welcome Reception Accompanying Person',
            'Gala Dinner Accompanying Person',

            'Special Dietary - Accompanying Person #1',
            'Special Dietary - Accompanying Person #2',
            'Special Dietary - Accompanying Person #3',

            '등록비',
            '등록일',
            '결제방법',
            '입금상태',
            '입금예정일',
            '입금완료일',
            'memo',
        ];
    }

    public function map($data): array
    {
        $userConfig = $this->userConfig;
        $registrationConfig = $this->registrationConfig;
        $reg_num = "S-".str_pad($data->user->sid ?? 1, 4, '0', STR_PAD_LEFT);

        $name = $data->user->first_name.' '.$data->user->last_name;

        if($data->user->country == '1'){
            $name.= '('.$data->user->name_kr.')';
        }

        $affi = $data->user->affi;

        if($data->user->country == '1'){
            $affi.= '('.$data->user->sosok_kr.')';
        }

        $mobile = ($data->user->ccode ?? '').' '.($data->user->mobile ?? '');
        $won = $data->price_unit == 'domestic' ? 'KRW-' : 'USD-';

        $filename = '';
        if($data->category == 'A'){
            $filename = $data->filename1;
        }else if($data->category == 'C' || $data->category == 'D' || $data->category == 'E' || $data->category == 'F' || $data->category == 'G'){
            $filename = $data->filename2;
        }else if($data->category == 'H' || $data->category == 'I'){
            $filename = $data->filename3;
        }


        return [
            $this->total - ($this->row++),
            $reg_num ?? '',
            $data->reg_num,
            $registrationConfig['complete'][$data->complete] ?? '',
            $registrationConfig['round'][$data->round] ?? '',

            $data->user->uid ?? '',
            $data->user->getCountry() ?? '',
            $name ?? '',
            $affi ?? '',
            $data->user->license_number ?? '',

            $mobile ?? '',
            $registrationConfig['special_diet'][$data->special_diet],
            $registrationConfig['category'][$data->category],
            $filename ?? '',
            $data->golf_yn ?? '',


            $data->reception_yn ?? '',
            $data->dinner_yn ?? '',
            $data->registration_accompany ?? 0,
            $data->golf_accompany ?? 0,
            $data->reception_accompany ?? 0 ,
            $data->dinner_accompany ?? 0,

            $registrationConfig['special_diet'][$data->special_diet1_accompany ?? ''] ?? '' ,
            $registrationConfig['special_diet'][$data->special_diet2_accompany ?? ''] ?? '' ,
            $registrationConfig['special_diet'][$data->special_diet3_accompany ?? ''] ?? '' ,

            $won.number_format($data->tot_price) ?? 0,
            $data->created_at ?? '',
            $registrationConfig['payment_method'][$data->payment_method] ?? '',
            $registrationConfig['payment_status'][$data->payment_status] ?? '',
            $data->send_date ?? '',
            $data->paymnet_at ?? '',
            $data->m2_memo ?? '',
        ];
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function (AfterSheet $event) {
                $sheet = $event->sheet->getDelegate();
                $highestRow = $sheet->getHighestRow();

                // 1행 헤더 스타일
                $sheet->getStyle('A1:AE1')->getFont()->setBold(true)->setSize(12);
                $sheet->getStyle('A1:AE1')->getFill()
                    ->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)
                    ->getStartColor()->setARGB('FFE9F1F8');

                // 데이터 루프하며 N열(File)에 링크 걸기
                // 만약 J열에 넣고 싶으시면 "N{$line}"을 "J{$line}"으로 바꾸세요.
                foreach ($this->collection as $idx => $row) {
                    $line = $idx + 2; // 데이터는 2행부터 시작

                    $fileNum = 0;
                    if($row->category == 'A'){
                        $this->setLink($sheet, "N{$line}", $row->excelDownload1());
                    }else if($row->category == 'C' || $row->category == 'D' || $row->category == 'E' || $row->category == 'F' || $row->category == 'G'){
                        $this->setLink($sheet, "N{$line}", $row->excelDownload2());
                    }else if($row->category == 'H' || $row->category == 'I'){
                        $this->setLink($sheet, "N{$line}", $row->excelDownload3());
                    }
                }

                // 정렬 설정
                $sheet->getStyle("A1:AE{$highestRow}")->getAlignment()
                    ->setWrapText(true)
                    ->setVertical(Alignment::VERTICAL_CENTER)
                    ->setHorizontal(Alignment::HORIZONTAL_CENTER);
            },
        ];
    }
}
