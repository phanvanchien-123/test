<?php

namespace MyCompany\ZohoSync\Http\Controller\webhook;

use Illuminate\Http\Request;
use MyCompany\ZohoSync\Http\Controller\webhook\BaseController;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class InsertController extends BaseController
{
	public function index(Request $request)
	{
		$id = $request->input('id');
		$formLinkName = $request->input('form_name');
		$record = $this->zoho->getRecordByID($formLinkName, $id);
		dd($record);
		if (!$record || isset($record['error'])) {
			return response()->json(['error' => 'Không lấy được dữ liệu từ Zoho'], 400);
		}
		$mainTable = 'zoho_' . convert_vietnamese_string($formLinkName);
		$mainZohoId = $id;
		$insertData = [];
		$existingColumns = Schema::hasTable($mainTable) ? Schema::getColumnListing($mainTable) : [];
		foreach ($record as $key => $value) {
			if (in_array($key, ['tabularSections', 'CreatedTime', 'ModifiedTime'])) continue;
			$column = $this->normalizeKey($key);
			if (in_array($column, $existingColumns)) {
				$insertData[$column] = $this->normalizeValue($value);
			}
		}
		$insertData['zoho_id'] = "$mainZohoId";
		DB::table($mainTable)->insert($insertData);
		if (!empty($record['tabularSections'])) {
			$this->upsertTabularSections($formLinkName, $mainZohoId, $record['tabularSections'], 'insert');
		}
	}
}
