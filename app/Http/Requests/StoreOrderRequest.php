<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreOrderRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
                'name'              => 'required|regex:/^[A-Za-z -]+$/|max:255',
                "email"             => "required",
                'phone'             => 'required',
                'country'           => 'nullable',
                "paper_topic"       => 'required',
                'type_of_paper'     => 'required',
                "deadline"          => 'required',
                "reference_style"   => 'required',
                "academic"          => 'required',
                "no_of_pages"       => 'required',
                "ppt_slide"         => 'nullable|numeric|min:0|max:100',
                "poster"            => 'nullable|numeric|min:0|max:100',
                "detail"            => 'nullable|string',
    
                "academic_level_id" => "required",
                "deadline_id"       => "required",

                'files.*'    => 'nullable|file|mimes:pdf,ppt,pptx,doc,docx,xls,xlsx,csv,txt,jpeg,jpg,png,webp,gif,sav,sps,spv,spo,mat,zip,rar|max:250000',

        ];
    }
}


