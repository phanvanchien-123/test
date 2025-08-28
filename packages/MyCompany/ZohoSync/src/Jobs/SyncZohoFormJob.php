<?php

namespace MyCompany\ZohoSync\Jobs;

use App\Traits\Token;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use MyCompany\ZohoSync\ZohoPeopleSDK\RecordOperation;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;

class SyncZohoFormJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels ,Token ;

    public string $formInput;
    protected $zoho;

    public function __construct(string $formInput)
    {
        $this->formInput = $formInput;
        $this->zoho = new RecordOperation();
    }

    public function handle()
    {
        $formInput = $this->formInput;
        $mainTable = 'zoho_' . strtolower($formInput);
        $limit = 200;
        $i = 0;
        $allRecords = [];
        while (true) {
            $res = $this->zoho->getRecords($formInput, $sIndex = $i * $limit + 1, $limit);
            if (array_key_exists('errors', $res)) break;

            $allRecords = array_merge($allRecords, $res);
            if (count($res) < $limit) break;
            $i++;
        }
        if (empty($allRecords)) return;
        //dd($allRecords);
        $record=$allRecords[0];
        $this->createTableFromComponents($mainTable, $formInput);
        $this->insertDataFromRecords($mainTable, $formInput, $allRecords);
    }
    private function createTableFromComponents(string $mainTable, string $formInput)
    {
        $res = $this->zoho->fetchComponents($formInput);
        $fields = $res['response']['result'] ?? [];
        $tabularSections = [];
        if (!Schema::hasTable($mainTable)) {
            Schema::create($mainTable, function (Blueprint $table) use ($fields) {
                $table->id();
                $table->string('zoho_id')->nullable()->unique();
                foreach ($fields as $field) {
                    if (isset($field['tabularSections'])) {
                        continue; // bỏ qua tabular sections
                    }

                    $label = $this->normalizeKey($field['labelname']);
                    if (!$label) continue;

                    if (($field['comptype'] ?? '') === 'Lookup') {
                        $table->text($label)->nullable();
                        $table->text($label . '_id')->nullable();
                    } else {
                        $table->text($label)->nullable();
                    }
                }
                $table->string('approvalstatus')->nullable();
                $table->timestamps();
            });
        }

        foreach ($fields as $field) {
            if (isset($field['tabularSections']) && is_array($field['tabularSections'])) {
                $tabularSections = $field['tabularSections'];
                break;
            }
        } 
        foreach ($tabularSections as $section) {
            foreach ($section as $sectionName => $fieldList) {
                if ($sectionName === 'sectionId') continue;
                $tableName = strtolower($formInput) . '_' . convertTabularSectionName($formInput, $sectionName);
                $foreignKey = strtolower($formInput) . '_id';
                if (!Schema::hasTable($tableName)) {
                    Schema::create($tableName, function (Blueprint $table) use ($fieldList, $foreignKey, $tableName) {
                        $table->id();
                        $table->unsignedBigInteger($foreignKey)->nullable();
                        $indexName = substr("idx_{$tableName}_{$foreignKey}", 0, 64);
                        $table->index($foreignKey, $indexName);
                        foreach ($fieldList as $field) {
                            $label = $field['labelname'] ?? '';
                            if (!$label) continue;

                            $colName = strtolower(str_replace([' ', '.', '-'], '_', $label));
                            $table->text($colName)->nullable();

                            // Nếu là Lookup thì thêm cột _id
                            if (($field['comptype'] ?? '') === 'Lookup') {
                                $table->string($colName . '_id')->nullable();
                            }
                        }
                        $table->string('zoho_id')->nullable();
                        $table->string('tabular_rowid')->nullable();
                    });
                }
            }
        }
    }

    private function insertDataFromRecords(string $mainTable, string $formInput, array $records)
    {
        foreach ($records as $record) {
            $mainData = [];
            $zohoId = $record['Zoho_ID'] ?? null;
            if (!$zohoId) continue;
            $existingColumns = Schema::getColumnListing($mainTable);
            foreach ($record as $key => $value) {
                if (in_array($key, ['tabularSections', 'CreatedTime', 'ModifiedTime'])) continue;

                $column = $this->normalizeKey($key);
                if (!in_array($column, $existingColumns)) continue;
                $mainData[$column] = $this->normalizeValue($value);
            }
            $mainData['zoho_id'] = $zohoId;
            DB::table($mainTable)->updateOrInsert(
                ['zoho_id' => "$zohoId"],
                $mainData
            );
            $mainLocalId = DB::table($mainTable)
                ->where('zoho_id', $zohoId)
                ->value('id');
            if (!$mainLocalId) continue;
            if (!isset($record['tabularSections']) || !is_array($record['tabularSections'])) continue;
            foreach ($record['tabularSections'] as $sectionName => $rows) {
                $tableName = strtolower($formInput) . '_' . convertTabularSectionName($formInput, $sectionName);
                if (!Schema::hasTable($tableName)) continue;
                $existingColumns = Schema::getColumnListing($tableName);
                $foreignKey = strtolower($formInput) . '_id';
                foreach ($rows as $row) {
                    if (empty(array_filter($row))) continue;
                    $rowData = [];
                    foreach ($row as $key => $value) {
                        $column = $this->normalizeKey($key);
                        if (!in_array($column, $existingColumns)) continue;

                        $rowData[$column] = $this->normalizeValue($value);
                    }
                    $rowData['zoho_id'] = $zohoId;
                    $rowData[$foreignKey] = $mainLocalId;
                    if (!empty($rowData['tabular_rowid'])) {
                        DB::table($tableName)->updateOrInsert(
                            [
                                'zoho_id' => "$zohoId",
                                'tabular_rowid' => $rowData['tabular_rowid'],
                            ],
                            $rowData
                        );
                    } else {
                        DB::table($tableName)->insert($rowData);
                    }
                }
            }
        }
    }
    private function normalizeKey(string $key): string
    {
        $normalized = strtolower(str_replace(['.', ' ', '-'], '_', $key));
        if (str_contains($normalized, 'rowid')) {
            return 'tabular_rowid';
        }
        return $normalized;
    }

    private function normalizeValue($value)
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
}
