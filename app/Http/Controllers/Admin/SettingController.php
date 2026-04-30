<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class SettingController extends Controller
{
    public function index()
    {
        $settings = Setting::pluck('value', 'key')->toArray();
        return view('admin.settings.index', compact('settings'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'logo_file' => 'nullable|image|mimes:jpg,png,jpeg,gif,svg|max:2048'
        ]);

        // Logo Upload
        if ($request->hasFile('logo_file')) {

            // পুরানো logo delete (optional কিন্তু ভালো practice)
            $oldLogo = Setting::where('key', 'logo')->first();
            if ($oldLogo && $oldLogo->value) {
                Storage::disk('public')->delete($oldLogo->value);
            }

            $file = $request->file('logo_file');
            $filename = 'logo_' . time() . '.' . $file->getClientOriginalExtension();

            // ✅ এখানে path store করা হচ্ছে
            $path = $file->storeAs('uploads', $filename, 'public');
          

            Setting::updateOrCreate(
                ['key' => 'logo'],
                ['value' => $path]
            );
        }

        // Other Settings
        $fields = ['site_name', 'phone', 'email', 'address'];

        foreach ($fields as $field) {
            if ($request->filled($field)) {
                Setting::updateOrCreate(
                    ['key' => $field],
                    ['value' => $request->$field]
                );
            }
        }

        return redirect()->back()->with('success', 'Settings updated successfully');
    }

    public function deleteLogo()
    {
        $logo = Setting::where('key', 'logo')->first();

        if ($logo && $logo->value) {
            // ✅ Storage থেকে delete
            Storage::disk('public')->delete($logo->value);

            // DB থেকে delete
            $logo->delete();
        }

        return redirect()->back()->with('success', 'Logo deleted successfully');
    }
}