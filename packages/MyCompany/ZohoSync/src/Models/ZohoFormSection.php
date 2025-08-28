<?php 
namespace MyCompany\ZohoSync\Models;

use Illuminate\Database\Eloquent\Model;

class ZohoFormSection extends Model
{
    protected $table = 'zoho_form_sections';

    protected $fillable = [
        'form_id',
        'display_name',
        'section_label',
        'custom_table',
    ];

    public function form()
    {
        return $this->belongsTo(SyncFormZoho::class, 'form_id');
    }
}
