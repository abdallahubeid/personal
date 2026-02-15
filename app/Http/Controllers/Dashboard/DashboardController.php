<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\Message;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Notifications\DatabaseNotification;

class DashboardController extends Controller
{
    public function index()
    {
        return view('dashboard');
    }

    function messages()
    {
        $messages = Message::latest()->paginate(env('PAGE_SIZE'));

        return view('dashboard.messages', compact('messages'));
    }

    public function deleted_message(Message $message)
    {

        $message->delete();
        flash()->error('Message deleted successfully');

        return redirect()->route('dashboard.messages');
    }

    function notifications()
    {
        return view('dashboard.notifications');
    }



    public function deleted_notification(DatabaseNotification $notification)
    {


        $notification->delete();

        flash()->error('Notification deleted successfully');

        return redirect()->route('dashboard.notifications');
    }

    function settings()
    {
        return view('dashboard.settings');
    }


    function settings_update(Request $request)
    {
        $data = $request->except('_token', '_method', 'site_logo', 'image_home');

        if ($request->hasFile('site_logo')) {
            $data['site_logo'] = $request->file('site_logo')->store('uploads/settings', 'custom');
        }
        if ($request->hasFile('image_home')) {
            $data['image_home'] = $request->file('image_home')->store('uploads/settings', 'custom');
        }


        foreach ($data as $key => $value) {
            Setting::updateOrCreate(
                [
                    'key' => $key,
                ],
                [
                    'value' => $value,
                ]
            );
        }

        flash()->success('Settings Updated successfully');

        return redirect()->back();
    }
}
