<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Footer;
use Illuminate\Http\Request;

class FooterController extends Controller
{
    public function index()
    {
        // Use the model helper that returns defaults if no record exists
        $footer = Footer::getData();
        return view('admin-panel.homepage.header-footer.footer', compact('footer'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'address' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'required|string|max:20',
            'address_icon' => 'required|string|max:50',
            'email_icon' => 'required|string|max:50',
            'phone_icon' => 'required|string|max:50',

            'about_title' => 'required|string|max:50',
            'account_title' => 'required|string|max:50',
            'policy_title' => 'required|string|max:50',
            'support_title' => 'required|string|max:50',

            'facebook_url' => 'nullable|string|max:500',
            'instagram_url' => 'nullable|string|max:500',
            'twitter_url' => 'nullable|string|max:500',
            'linkedin_url' => 'nullable|string|max:500',
            'facebook_icon' => 'required|string|max:50',
            'instagram_icon' => 'required|string|max:50',
            'twitter_icon' => 'required|string|max:50',
            'linkedin_icon' => 'required|string|max:50',

            'copyright' => 'required|string|max:255',

            // Links arrays must be present (form will provide defaults), so keep required
            'about_links' => 'required|array|min:1',
            'about_links.*.text' => 'required|string|max:100',
            'about_links.*.url' => 'required|string|max:500',

            'account_links' => 'required|array|min:1',
            'account_links.*.text' => 'required|string|max:100',
            'account_links.*.url' => 'required|string|max:500',

            'policy_links' => 'required|array|min:1',
            'policy_links.*.text' => 'required|string|max:100',
            'policy_links.*.url' => 'required|string|max:500',

            'support_links' => 'required|array|min:1',
            'support_links.*.text' => 'required|string|max:100',
            'support_links.*.url' => 'required|string|max:500',
        ]);

        // Gather clean data
        $data = $request->only([
            'address',
            'email',
            'phone',
            'address_icon',
            'email_icon',
            'phone_icon',
            'about_title',
            'account_title',
            'policy_title',
            'support_title',
            'facebook_url',
            'instagram_url',
            'twitter_url',
            'linkedin_url',
            'facebook_icon',
            'instagram_icon',
            'twitter_icon',
            'linkedin_icon',
            'copyright',
            'about_links',
            'account_links',
            'policy_links',
            'support_links'
        ]);

        // Replace empty social urls with '#'
        foreach (['facebook_url', 'instagram_url', 'twitter_url', 'linkedin_url'] as $key) {
            if (empty($data[$key])) $data[$key] = '#';
        }

        $footer = Footer::first();
        if ($footer) {
            $footer->update($data);
            $msg = 'Footer Updated!';
        } else {
            Footer::create($data);
            $msg = 'Footer Created!';
        }

        return redirect()->route('admin.footer')->with('success', $msg);
    }
}
