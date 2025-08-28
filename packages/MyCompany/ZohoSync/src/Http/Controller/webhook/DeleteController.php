<?php

namespace MyCompany\ZohoSync\Http\Controller\webhook;

use Illuminate\Http\Request;
use MyCompany\ZohoSync\Http\Controller\webhook\BaseController;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class DeleteController extends BaseController
{
	public function index(Request $request)
	{
		$id = $request->input('id');
		$formLinkName = $request->input('form_name');
		if (!$id || !$formLinkName) {
			return response()->json(['error' => 'Thiếu id hoặc form_name'], 400);
		}
		$mainTable = 'zoho_' . convert_vietnamese_string($formLinkName);
		if (Schema::hasTable($mainTable)) {
			DB::table($mainTable)->where('zoho_id', $id)->delete();
		}
		$record = $this->zoho->getRecordByID($formLinkName, $id);
		if (!empty($record['tabularSections'])) {
			$this->deleteTabularSections($formLinkName, $id, $record['tabularSections']);
		}
		return response()->json(['success' => true]);
	}
}
