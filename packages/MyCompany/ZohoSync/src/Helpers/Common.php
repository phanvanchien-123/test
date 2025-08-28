<?php
use MyCompany\ZohoSync\Models\SyncFormZoho;
use MyCompany\ZohoSync\Models\ZohoFormSection;
if (! function_exists('convertVietnameseToEnglish')) {
	function convert_vietnamese_string($str) {
		$accents = array(
			// a
			'á','à','ả','ã','ạ','ă','ắ','ằ','ẳ','ẵ','ặ','â','ấ','ầ','ẩ','ẫ','ậ',
			// A
			'Á','À','Ả','Ã','Ạ','Ă','Ắ','Ằ','Ẳ','Ẵ','Ặ','Â','Ấ','Ầ','Ẩ','Ẫ','Ậ',
			// e
			'é','è','ẻ','ẽ','ẹ','ê','ế','ề','ể','ễ','ệ',
			// E
			'É','È','Ẻ','Ẽ','Ẹ','Ê','Ế','Ề','Ể','Ễ','Ệ',
			// i
			'í','ì','ỉ','ĩ','ị',
			// I
			'Í','Ì','Ỉ','Ĩ','Ị',
			// o
			'ó','ò','ỏ','õ','ọ','ô','ố','ồ','ổ','ỗ','ộ','ơ','ớ','ờ','ở','ỡ','ợ',
			// O
			'Ó','Ò','Ỏ','Õ','Ọ','Ô','Ố','Ồ','Ổ','Ỗ','Ộ','Ơ','Ớ','Ờ','Ở','Ỡ','Ợ',
			// u
			'ú','ù','ủ','ũ','ụ','ư','ứ','ừ','ử','ữ','ự',
			// U
			'Ú','Ù','Ủ','Ũ','Ụ','Ư','Ứ','Ừ','Ử','Ữ','Ự',
			// y
			'ý','ỳ','ỷ','ỹ','ỵ',
			// Y
			'Ý','Ỳ','Ỷ','Ỹ','Ỵ',
			// d
			'đ', 'Đ'
		);

		$no_accents = array(
			// a
			'a','a','a','a','a','a','a','a','a','a','a','a','a','a','a','a','a',
			// A
			'A','A','A','A','A','A','A','A','A','A','A','A','A','A','A','A','A',
			// e
			'e','e','e','e','e','e','e','e','e','e','e',
			// E
			'E','E','E','E','E','E','E','E','E','E','E',
			// i
			'i','i','i','i','i',
			// I
			'I','I','I','I','I',
			// o
			'o','o','o','o','o','o','o','o','o','o','o','o','o','o','o','o','o',
			// O
			'O','O','O','O','O','O','O','O','O','O','O','O','O','O','O','O','O',
			// u
			'u','u','u','u','u','u','u','u','u','u','u',
			// U
			'U','U','U','U','U','U','U','U','U','U','U',
			// y
			'y','y','y','y','y',
			// Y
			'Y','Y','Y','Y','Y',
			// d
			'd', 'D'
		);

		return strtolower(str_replace(['.', ' ', '-'], '_', str_replace($accents, $no_accents, $str)));
	}
}
if (!function_exists('convertTabularSectionName')) {
    function convertTabularSectionName(string $formInput, string $rawSection): string
    {
        $normalizedKey = strtolower(convert_vietnamese_string($rawSection));
        $form = SyncFormZoho::where('form_link_name', $formInput)->first();
        if (!$form) return $normalizedKey;
        $sections = ZohoFormSection::where('form_id', $form->id)->get();
        foreach ($sections as $section) {
            $sectionKey = strtolower(convert_vietnamese_string($section->section_label));
            if ($sectionKey === $normalizedKey) {
                return $section->custom_table ?? $normalizedKey;
            }
        }

        return $normalizedKey; 
    }
}


