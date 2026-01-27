<?php

namespace App\Models;

use App\Services\CommonServices;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class RegistrationApply extends Model
{
    use HasFactory, SoftDeletes;

    public $table = 'registration_apply';

    protected $primaryKey = 'sid';

    protected $guarded = [
        'sid',
    ];
    protected $casts = [
//        'phone' => 'array',
    ];
    protected $dates = [
        'created_at',
        'updated_at',
        'deleted_at',
        'complete_at',
        'payment_at',
    ];

    protected static function booted()
    {
        parent::boot();

        static::creating(function ($model) {
            $model->timestamps = false; // updated_at 자동 생성 비활성화
            $model->created_at = date('Y-m-d H:i:s'); // created_at 강제 생성
        });
    }

    public function setByData($data)
    {
        if(empty($this->sid)) {
            // 1. SID 자동 생성 (기존 테이블의 최대값 + 1) 파일에 이름변경해줘야해서 직접 생성함..
            // 삭제된 데이터까지 모두 포함하여 최대값을 구함
            $sid = (self::withTrashed()->max('sid') ?? 0) + 1;
            
            $reg_num ='R-'.sprintf('%04d', $sid);
            $this->sid = $sid;
            $this->reg_num = $reg_num;

            $this->user_sid = $data->user_sid ?? thisPK();
            $this->price_unit = $data->price_unit ?? null; //국내,국외
            $this->round = $data->round ?? null; //차수
            $this->reg_gubun = 'I'; //등록구분
        }

        $this->special_diet = $data->special_diet ?? null;
        $this->category = $data->category ?? null;
        $this->tot_price = $data->tot_price ?? 0;
        $this->payment_method = $data->payment_method ?? null;
        $this->payment_status = $data->payment_status ?? 'N';

        $this->golf_yn = $data->golf_yn ?? 'N';
        $this->reception_yn = $data->reception_yn ?? 'N';
        $this->dinner_yn = $data->dinner_yn ?? 'N';
        $this->registration_accompany = $data->registration_accompany ?? 0;
        $this->golf_accompany = $data->golf_accompany ?? 0;
        
        $this->reception_accompany = $data->reception_accompany ?? 0;
        $this->dinner_accompany = $data->dinner_accompany ?? 0;
        $this->special_diet1_accompany = $data->special_diet1_accompany ?? null;
        $this->special_diet2_accompany = $data->special_diet2_accompany ?? null;
        $this->special_diet3_accompany = $data->special_diet3_accompany ?? null;

        /* 첨부파일 업로드 or 삭제 */
        if ($data instanceof \Illuminate\Http\Request) { // $data 가 Request 객체일때만.
            for ($i = 1; $i <= 3; $i++) {
                $file = $data->file("file" . $i) ?? null; // 첨부파일
                $fileDel = $data->{"file" . $i . '_del'} ?? ''; // 파일삭제
                $pathField = 'realfile' . $i; // 파일 경로 데이터 저장 컬럼
                $nameField = 'filename' . $i; // 파일 이름 데이터 저장 컬럼

                // 파일 삭제이면서 기존 첨부파일 있을경우 경로에 있는 실제 파일 삭제
                if (($fileDel == 'Y') && !is_null($this->{$pathField})) {
                    (new CommonServices())->fileDeleteService($this->{$pathField});

                    // 첨부파일이 없다면 기존 파일경로 및 파일명 초기화
                    if (is_null($file)) {
                        $this->{$pathField} = null;
                        $this->{$nameField} = null;
                    }
                }

                // 첨부파일 있을경우 업로드후 경로 저장
                if ($file) {
                    $directory = 'registration';
                    $uploadFile = (new CommonServices())->fileUploadService($file, $directory);
                    $this->{$pathField} = $uploadFile['realfile'];
//                    $this->{$nameField} = $uploadFile['filename'];

                    // 파일 객체에서 확장자 추출 (예: docx, pdf 등)
                    $extension = $file->getClientOriginalExtension();
                    $formattedSid = sprintf('%04d', $this->sid); // 4자리 숫자로 변환
                    // 파일명 설정: R-0001_1.pdf 형식
                    $this->{$nameField} = "R-{$formattedSid}.{$extension}";
//                    $this->{$nameField} = "R-{$formattedSid}_{$i}.{$extension}";
                }
            }
        }
    }

    public function setByComplete($data)
    {
        $this->payment_method = $data->payment_method ?? null;
        $this->send_name = $data->send_name ?? null;
        $this->send_date = $data->send_date ?? null;
    }


    public function downloadUrl($field) // 게시판 첨부 파일 다운로드
    {
        return route('download', [
            'type' => 'only',
            'tbl' => 'registration_apply',
            'sid' => enCryptString($this->sid),
            'field' => $field,
        ]);
    }

    public function user()
    {
        return $this->hasOne(User::class, 'sid', 'user_sid');
    }

    public function registrationSetting()
    {
        return RegistrationSetting::first();
    }

    public function abs()
    {
        return $this->hasMany(AbstractApply::class, 'user_sid', 'user_sid');
    }

    public static function getOptionCount($option, $excludeSid = null)
    {
        $ynField = $option . '_yn';
        $accompanyField = $option . '_accompany';

        $query = self::where('del', 'N')->where($ynField, 'Y');

        if ($excludeSid) {
            $query->where('user_sid', '!=', $excludeSid);
        }

        // COUNT(*)는 신청서 Row 수(본인들), SUM은 그들이 데려오는 동반인 수
        return (int) $query->selectRaw("COUNT(*) + SUM(IFNULL({$accompanyField}, 0)) as total")
            ->value('total');
    }

    public function getRegConfig()
    {
        return config('site.registration');
    }
    public function getCategoryText()
    {
        $config = $this->getRegConfig(); // 필요할 때만 호출

        $unit = $this->price_unit ?? '';
        $category  = $this->category ?? '';
        $round = $this->round ?? '';

        $categoryText   = $config['category'][$category] ?? '';
        $unitText  = $config['price_unit'][$unit] ?? '';
        $price     = $config['price'][$unit][$category][$round] ?? 0;

        return "{$categoryText}: {$unitText} " . number_format($price);
    }

    private function formatResult($title, $result, $is_raw = false)
    {
        // $is_raw가 true면 결과만, false(기본값)면 "타이틀 : 결과" 리턴
        return $is_raw ? $result : "{$title}: {$result}";
    }
    public function getGolfYnText($is_raw = false)
    {
        $config = $this->getRegConfig();
        $val = $this->golf_yn ?? 'N';
        $res = ($val === 'Y') ? "Y - " . (($config['option_price'][$this->price_unit]['golf'][$this->round][0] ?? 0) > 0 ? ($config['price_unit'][$this->price_unit] . ' ' . number_format($config['option_price'][$this->price_unit]['golf'][$this->round][0])) : 'Free') : $val;
        return $this->formatResult("Golf Competition", $res, $is_raw);
    }

    public function getReceptionYnText($is_raw = false)
    {
        $config = $this->getRegConfig();
        $val = $this->reception_yn ?? 'N';
        $res = ($val === 'Y') ? "Y - " . (($config['option_price'][$this->price_unit]['reception'][$this->round][0] ?? 0) > 0 ? ($config['price_unit'][$this->price_unit] . ' ' . number_format($config['option_price'][$this->price_unit]['reception'][$this->round][0])) : 'Free') : $val;
        return $this->formatResult("Welcome Reception", $res, $is_raw);
    }

    public function getDinnerYnText($is_raw = false)
    {
        $config = $this->getRegConfig();
        $val = $this->dinner_yn ?? 'N';
        $res = ($val === 'Y') ? "Y - " . (($config['option_price'][$this->price_unit]['dinner'][$this->round][0] ?? 0) > 0 ? ($config['price_unit'][$this->price_unit] . ' ' . number_format($config['option_price'][$this->price_unit]['dinner'][$this->round][0])) : 'Free') : $val;
        return $this->formatResult("Gala Dinner", $res, $is_raw);
    }

// --- 동반인 관련

    public function getGolfAccompanyText($is_raw = false)
    {
        $config = $this->getRegConfig();
        $cnt = (int)($this->golf_accompany ?? 0);
        $unit = ($cnt > 1) ? "people" : "person";
        $res = ($cnt <= 0) ? "None" : "{$cnt } {$unit} - ".(($config['option_price'][$this->price_unit]['golf'][$this->round][$cnt] ?? 0) > 0 ? ($config['price_unit'][$this->price_unit].' '.number_format($config['option_price'][$this->price_unit]['golf'][$this->round][$cnt])) : 'Free');
        return $this->formatResult("Accompanying Person - Golf Competition", $res, $is_raw);
    }

    public function getReceptionAccompanyText($is_raw = false)
    {
        $config = $this->getRegConfig();
        $cnt = (int)($this->reception_accompany ?? 0);
        $unit = ($cnt > 1) ? "people" : "person";
        $res = ($cnt <= 0) ? "None" : "{$cnt} {$unit} - ".(($config['option_price'][$this->price_unit]['reception'][$this->round][$cnt] ?? 0) > 0 ? ($config['price_unit'][$this->price_unit].' '.number_format($config['option_price'][$this->price_unit]['reception'][$this->round][$cnt])) : 'Free');
        return $this->formatResult("Accompanying Person - Welcome Reception", $res, $is_raw);
    }

    public function getDinnerAccompanyText($is_raw = false)
    {
        $config = $this->getRegConfig();
        $cnt = (int)($this->dinner_accompany ?? 0);
        $unit = ($cnt > 1) ? "people" : "person";
        $res = ($cnt <= 0) ? "None" : "{$cnt} {$unit} - ".(($config['option_price'][$this->price_unit]['dinner'][$this->round][$cnt] ?? 0) > 0 ? ($config['price_unit'][$this->price_unit].' '.number_format($config['option_price'][$this->price_unit]['dinner'][$this->round][$cnt])) : 'Free');
        return $this->formatResult("Accompanying Person - Gala Dinner", $res, $is_raw);
    }

    public function getRegistrationAccompanyText($is_raw = false)
    {
        $config = $this->getRegConfig();
        $cnt = (int)($this->registration_accompany ?? 0);
        $unit = ($cnt > 1) ? "people" : "person";
        $res = ($cnt <= 0) ? "None" : "{$cnt} {$unit} - ".(($config['option_price'][$this->price_unit]['registration'][$this->round][$cnt] ?? 0) > 0 ? ($config['price_unit'][$this->price_unit].' '.number_format($config['option_price'][$this->price_unit]['registration'][$this->round][$cnt])) : 'Free');
        return $this->formatResult("Accompanying Person - Registration", $res, $is_raw);
    }

    public function excelDownload1()
    {
        return url('common/fileDownload/only/reg_excel1/' . enCryptString($this->sid));
    }
    public function excelDownload2()
    {
        return url('common/fileDownload/only/reg_excel2/' . enCryptString($this->sid));
    }
    public function excelDownload3()
    {
        return url('common/fileDownload/only/reg_excel3/' . enCryptString($this->sid));
    }

}
