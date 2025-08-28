<?php 
namespace MyCompany\ZohoSync\Models;
use Illuminate\Database\Eloquent\Model;

class SyncFormZoho extends Model
{
    protected $table = 'sync_forms_zoho';

    protected $fillable = ['form_zoho_id', 'display_name', 'form_link_name'];

    public function sections()
    {
        return $this->hasMany(ZohoFormSection::class, 'form_id');
    }
}
