<?php 
namespace MyCompany\ZohoSync\Http\Controller;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use MyCompany\ZohoSync\Jobs\SyncZohoFormJob;
use App\Traits\Token;
class ZohoSyncController extends Controller
{
    public function index()
    {
       return view('zoho-sync::zoho-sync.index');
    }

    public function sync(Request $request)
    {
        $formInput = $request->formName ?? 'P_L';
            SyncZohoFormJob::dispatch($formInput);
            return redirect()->route('zoho.view.form')->with('success', "Đã gửi Job đồng bộ Zoho Form: $formInput. Đang xử lý nền.");
    }
}