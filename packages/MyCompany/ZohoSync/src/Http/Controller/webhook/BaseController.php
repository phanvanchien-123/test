<?php

namespace MyCompany\ZohoSync\Http\Controller\webhook;

use Illuminate\Routing\Controller;
use MyCompany\ZohoSync\ZohoPeopleSDK\RecordOperation;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class BaseController extends Controller {
	protected $zoho;

    public function __construct()
    {
        $this->zoho = new RecordOperation();
    }
	protected function normalizeKey(string $key): string
	{
		$normalized = strtolower(str_replace(['.', ' ', '-'], '_', $key));
		return str_contains($normalized, 'rowid') ? 'tabular_rowid' : $normalized;
	}

	protected function normalizeValue($value)
	{
		if (is_array($value)) return json_encode($value, JSON_UNESCAPED_UNICODE);
		if ($value === "false") return false;
		if ($value === "true") return true;

		if (is_string($value) && preg_match('/^\d{2}-\d{2}-\d{4}/', $value)) {
			$timestamp = \DateTime::createFromFormat('d-m-Y H:i:s', $value)
				?: \DateTime::createFromFormat('d-m-Y', $value);
			if ($timestamp) return $timestamp->format('Y-m-d H:i:s');
		}

		return $value;
	}
	protected function upsertTabularSections($formLinkName, $zohoId, $tabularSections, $mode = 'insert')
	{
		$mainTable = 'zoho_' . convert_vietnamese_string($formLinkName);
		$foreignKey = convert_vietnamese_string($formLinkName) . '_id';
		$mainLocalId = DB::table($mainTable)->where('zoho_id', $zohoId)->value('id');
		foreach ($tabularSections as $sectionName => $rows) {
			$sectionTable = strtolower($formLinkName) . '_' . convert_vietnamese_string($sectionName);
			if (!Schema::hasTable($sectionTable)) {
				continue;
			}
			$childColumns = Schema::getColumnListing($sectionTable);
			if ($mode === 'update') {
				DB::table($sectionTable)->where('zoho_id', "$zohoId")->delete();
			}

			foreach ($rows as $row) {
				if (empty(array_filter($row))) continue;

				$childData = ['zoho_id' => "$zohoId"];
				$childData[$foreignKey] = $mainLocalId ;
				foreach ($row as $key => $value) {
					$column = $this->normalizeKey($key);
					if (in_array($column, $childColumns)) {
						$childData[$column] = $this->normalizeValue($value);
					}
				}
				DB::table($sectionTable)->insert($childData);
			}
		}
	}
protected function deleteTabularSections($formLinkName, $zohoId, $tabularSections)
	{
		foreach ($tabularSections as $sectionName => $rows) {
			$sectionTable = strtolower($formLinkName) . '_' . convert_vietnamese_string($sectionName);

			if (Schema::hasTable($sectionTable)) {
				DB::table($sectionTable)->where('zoho_id', "$zohoId")->delete();
			}
		}
	}
}
