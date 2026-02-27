<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreReasonRequest;
use App\Models\Reason;
use App\Models\Setting;
use App\Services\admin\SettingService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Redirect;


class SettingController extends Controller
{
    protected $reasonService;

    public function __construct(SettingService $reasonService)
    {
        $this->reasonService = $reasonService;
    }



    public function showTerms()
    {
        $setting = Setting::first();
        return view('admin.contact.terms-conditions',compact('setting'));
    }

    public function storeTerms(Request $request)
    {
        $request->validate([
            'terms' => 'nullable|string',
        ]);

        Setting::first()->update([
            'terms_conditions' => $request->terms,
        ]);

        return redirect()->route('admin.terms.show')
            ->with('alert', [
                'type' => 'success',
                'message' => 'Terms & Conditions Added Successfully'
            ]);
    }

    public function showPrivacy()
    {
        $setting = Setting::first();
        return view('admin.contact.privacy',compact('setting'));
    }

    public function storePrivacy(Request $request)
    {
        $request->validate([
            'description' => 'nullable|string',
        ]);

        Setting::first()->update([
            'privacy_policy' => $request->description,
        ]);

        return redirect()->route('admin.privacy.show')
            ->with('alert', [
                'type' => 'success',
                'message' => 'Privacy Policy Added Successfully'
            ]);
    }

    public function index()
    {
        $reasons = $this->reasonService->getAllReasons();
        return view('admin.reason.index', compact('reasons'));
    }

    public function store(StoreReasonRequest $request)
    {
        DB::beginTransaction();
        try {
            $alert = $this->reasonService->storeReason($request->validated());
            DB::commit();
        } catch (\Exception $e) {
            DB::rollBack();
            return Redirect::back()->with([
                'alert-type' => 'error',
                'message' => 'Failed to create reason.',
            ]);
        }

        return Redirect::back()->with($alert);
    }

    public function delete(Request $request, $reason_id)
    {
        DB::beginTransaction();
        try {
            $alert = $this->reasonService->deleteReason($reason_id);
            DB::commit();
        } catch (\Exception $e) {
            DB::rollBack();
            return Redirect::back()->with([
                'alert-type' => 'error',
                'message' => 'Failed to delete reason.',
            ]);
        }

        return Redirect::back()->with($alert);
    }



    public function settings()
    {
        // Business logic + view in service
        return $this->reasonService->viewSettings();
    }

    public function update(Request $request)
    {
        DB::beginTransaction();
        try {
            $this->reasonService->updateSettings(
                $request->all(),
                $request->file('logo'),
                $request->file('favicon')
            );
            DB::commit();
            return $this->swalSuccess('Settings updated successfully');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('alert', [
                'type' => 'danger',
                'message' => 'Failed to update settings. Error: ' . $e->getMessage(),
            ]);
        }
    }

}
