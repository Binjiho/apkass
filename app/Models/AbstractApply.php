<?php

namespace App\Models;

use App\Services\CommonServices;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class AbstractApply extends Model
{
    use HasFactory, SoftDeletes;

    public $table = 'abstracts_apply';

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
    ];

    protected static function booted()
    {
        parent::boot();

        static::creating(function ($model) {
            $model->timestamps = false; // updated_at 자동 생성 비활성화
            $model->created_at = date('Y-m-d H:i:s'); // created_at 강제 생성
        });
    }

    public function setByStep1($data)
    {
        if(empty($this->sid)) {
            $this->user_sid = $data->user_sid ?? thisPK();
        }

        $this->del = $data->del ?? 'N';
        $this->complete = 'N';
    }

    public function setByStep2($data)
    {
        $this->type = $data->type ?? null;
        $this->topic = $data->topic ?? null;
        $this->subtopic = $data->subtopic ?? null;
        $this->title = $data->title ?? null;
        $this->title_word = $data->title_word ?? 0;

        $this->editor_word = $data->editor_word ?? 0;
        $this->purpose = $data->purpose ?? null;
        $this->methods = $data->methods ?? null;
        $this->results = $data->results ?? null;
        $this->conclusion = $data->conclusion ?? null;

        $this->keyword1 = $data->keyword1 ?? null;
        $this->keyword2 = $data->keyword2 ?? null;
        $this->keyword3 = $data->keyword3 ?? null;
        $this->keyword4 = $data->keyword4 ?? null;
        $this->keyword5 = $data->keyword5 ?? null;

        $this->filetype1 = $data->filetype1 ?? null;
        $this->filetype2 = $data->filetype2 ?? null;
        $this->filetype3 = $data->filetype3 ?? null;
        $this->disclose = $data->disclose ?? null;
        $this->disclose_etc = $data->disclose_etc ?? null;
        $this->agree = $data->agree ?? null;

        /* 첨부파일 업로드 or 삭제 */
        if ($data instanceof \Illuminate\Http\Request) { // $data 가 Request 객체일때만.
            for ($i = 1; $i <= 4; $i++) {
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
                    $directory = 'abstracts';
                    $uploadFile = (new CommonServices())->fileUploadService($file, $directory);
                    $this->{$pathField} = $uploadFile['realfile'];
                    $this->{$nameField} = $uploadFile['filename'];
                }
            }
        }
    }

    public function setByStep3($data)
    {
        if(!empty($data->reg_num)){
            $this->reg_num = $data->reg_num;
        }
        $this->updated_at = date('Y-m-d H:i:s');
    }

    public function downloadUrl($field) // 게시판 첨부 파일 다운로드
    {
        return route('download', [
            'type' => 'only',
            'tbl' => 'abstracts_apply',
            'sid' => enCryptString($this->sid),
            'field' => $field,
        ]);
    }

    public function user()
    {
        return $this->hasOne(User::class, 'sid', 'user_sid');
    }

    public function abstractSetting()
    {
        return AbstractSetting::first();
    }

    public function authors()
    {
        return $this->hasMany(Authors::class, 'abs_sid')->withTrashed()->orderByRaw("CASE WHEN presenter_yn = 'Y' THEN 0 ELSE 1 END")
            ->orderByRaw("CASE WHEN c_author_yn = 'Y' THEN 0 ELSE 1 END")
            ->orderBy('sid');
    }

    public function presenter()
    {
        return $this->hasOne(Authors::class, 'abs_sid', 'sid')
            ->where('presenter_yn', 'Y');
    }

    public function corresponders()
    {
        return $this->hasMany(Authors::class, 'abs_sid', 'sid')
            ->where('c_author_yn', 'Y');
    }

    public function affiliations()
    {
        return $this->hasMany(Affiliations::class, 'abs_sid')->withTrashed()->orderBy('sid');
    }

    public function excelDownload1()
    {
        return url('common/fileDownload/only/excel1/' . enCryptString($this->sid));
    }

    public function excelDownload2()
    {
        return url('common/fileDownload/only/excel2/' . enCryptString($this->sid));
    }

    public function excelDownload3()
    {
        return url('common/fileDownload/only/excel3/' . enCryptString($this->sid));
    }

    public function excelDownload4()
    {
        return url('common/fileDownload/only/excel4/' . enCryptString($this->sid));
    }

    // AbstractApply 모델 내부
    public function getFriendlyFileName($num)
    {
        $realFile = $this->{"realfile{$num}"};
        if (!$realFile) return null;

        // 4번 파일은 보통 초록 워드 파일이므로 원본 명칭 사용
        if ($num == 4) return $this->filename4;

        // F=Figure, T=Table 구분
        $fileType = strtoupper($this->{"filetype{$num}"} ?? '');
        $typeName = ($fileType == 'F') ? 'Figure' : 'Table';

        // 1번부터 해당 번호까지 루프를 돌며 순번(idx)을 계산
        $idx = 0;
        for ($i = 1; $i <= $num; $i++) {
            if (strtoupper($this->{"filetype{$i}"}) === $fileType && !empty($this->{"realfile{$i}"})) {
                $idx++;
            }
        }

        $ext = pathinfo($realFile, PATHINFO_EXTENSION);
        // 예: KAAACI2026-001_Figure1.jpg
        return "{$this->reg_num}_{$typeName}{$idx}.{$ext}";
    }

}
