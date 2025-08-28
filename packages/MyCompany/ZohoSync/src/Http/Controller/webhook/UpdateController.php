<?php

namespace MyCompany\ZohoSync\Http\Controller\webhook;

use Illuminate\Http\Request;
use MyCompany\ZohoSync\Http\Controller\webhook\BaseController;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class UpdateController extends BaseController
{
	public function index(Request $request)
	{
		$id = $request->input('id');
		$formLinkName = $request->input('form_name');
		$record = $this->zoho->getRecordByID($formLinkName, $id);

		if (!$record || isset($record['error'])) {
			return response()->json(['error' => 'Không lấy được dữ liệu từ Zoho'], 400);
		}
		$mainTable = 'zoho_' . convert_vietnamese_string($formLinkName);
		$mainZohoId = $id;
		$updateData = [];
		if (!Schema::hasTable($mainTable)) {
			return response()->json(['error' => 'Table không tồn tại: ' . $mainTable], 400);
		}
		$existingColumns = Schema::getColumnListing($mainTable);
		foreach ($record as $key => $value) {
			if (in_array($key, ['tabularSections', 'CreatedTime', 'ModifiedTime'])) continue;

			$column = $this->normalizeKey($key);
			if (in_array($column, $existingColumns)) {
				$updateData[$column] = $this->normalizeValue($value);
			}
		}
		$updateData['zoho_id'] = $mainZohoId;
		$exists = DB::table($mainTable)->where('zoho_id', "$mainZohoId")->exists();
		if ($exists) {
			DB::table($mainTable)->where('zoho_id', "$mainZohoId")->update($updateData);
		} else {
			DB::table($mainTable)->insert($updateData);
		}
		if (!empty($record['tabularSections'])) {
			$this->upsertTabularSections($formLinkName, $mainZohoId, $record['tabularSections'], 'update');
		}

		return response()->json(['success' => true]);
	}
}
