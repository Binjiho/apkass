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
            'Cell Phone',
            'Special Dietary',
            'Category',
            'Golf Competition',
            'Welcome Reception',
            'Gala Dinner',
            'Registration of Accompanying Person',
            'Golf Accompanying Person',
            'Welcome Reception Accompanying Person',
            'Gala Dinner Accompanying Person',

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
        $reg_num = "S-".str_pad($data->sid ?? 1, 4, '0', STR_PAD_LEFT);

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
            $mobile ?? '',
            $registrationConfig['special_diet'][$data->special_diet],
            $registrationConfig['category'][$data->category],
            $data->golf_yn ?? '',
            $data->reception_yn ?? '',
            $data->dinner_yn ?? '',
            $data->registration_accompany ?? 0,
            $data->golf_accompany ?? 0,
            $data->reception_accompany ?? 0 ,
            $data->dinner_accompany ?? 0,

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
                // HTML을 허용할 셀 범위를 지정
                $event->sheet->getStyle("A:ZZ")->getAlignment()->setWrapText(true);

                // 텍스트 높이 가운데로 정렬
                $event->sheet->getStyle('A:ZZ')->getAlignment()->setVertical(Alignment::VERTICAL_CENTER);

                // 텍스트 가운데로 정렬
                $event->sheet->getStyle('A:ZZ')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

                // 폰트 bold & size
                $event->sheet->getDelegate()->getStyle('A1:ZZ1')->getFont()->setBold(true)->setSize(12);
            },
        ];
    }
}
