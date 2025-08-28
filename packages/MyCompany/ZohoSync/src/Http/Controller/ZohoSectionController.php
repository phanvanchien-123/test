<?php

namespace MyCompany\ZohoSync\Http\Controller;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use MyCompany\ZohoSync\Models\SyncFormZoho;
use MyCompany\ZohoSync\Models\ZohoFormSection;

class ZohoSectionController extends Controller
{
	public function index()
	{
		$forms = SyncFormZoho::all();
		return view('zoho-sync::zoho_sections.index', compact('forms'));
	}
	public function create()
	{
		return view('zoho-sync::zoho_sections.form');
	}

	public function store(Request $request)
	{
		$form = SyncFormZoho::firstOrCreate(
			['form_link_name' => $request->form_link_name],
			[
				'form_zoho_id' => $request->form_zoho_id,
				'display_name' => $request->display_name,
			]
		);

		foreach ($request->sections as $section) {
			$sectionLabel = $section['section_label'];
			$displayName = $section['display_name'];

			ZohoFormSection::updateOrCreate(
				[
					'form_id' => $form->id,
					'section_label' => $sectionLabel,
				],
				[
					'display_name' => $displayName,
					'custom_table' => convert_vietnamese_string($displayName),
				]
			);
		}
		return redirect()->route('zoho.sections.index')->with('success', 'Thêm form và section thành công!');
	}
	public function edit($id)
	{
		$form = SyncFormZoho::with('sections')->findOrFail($id);
		return view('zoho-sync::zoho_sections.form', compact('form'));
	}
	public function update(Request $request, $id)
	{
		$form = SyncFormZoho::findOrFail($id);
		$form->update([
			'form_zoho_id' => $request->form_zoho_id,
			'display_name' => $request->display_name,
			'form_link_name' => $request->form_link_name,
		]);
		foreach ($request->sections as $section) {
			$sectionLabel = $section['section_label'];
			$displayName = $section['display_name'];
			ZohoFormSection::updateOrCreate(
				[
					'form_id' => $form->id,
					'section_label' => $sectionLabel,
				],
				[
					'display_name' => $displayName,
					'custom_table' => convert_vietnamese_string($displayName),
				]
			);
		}
		return redirect()->route('zoho.sections.index')->with('success', 'Cập nhật form và section thành công!');
	}

	public function destroySection($id)
{
    $section = ZohoFormSection::findOrFail($id);
    $section->delete();

    return redirect()->back()->with('success', 'Xóa section thành công!');
}
}
