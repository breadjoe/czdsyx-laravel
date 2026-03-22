<?php

namespace App\Http\Controllers;

use App\Models\ContactMessage;
use Illuminate\Http\Request;

class ContactController extends Controller
{
    public function submit(Request $request)
    {
        $validated = $request->validate([
            'name' => 'nullable|string|max:50',
            'phone' => 'required|string|max:20',
            'car_brand' => 'nullable|string|max:50',
            'content' => 'required|string|max:1000',
        ], [
            'phone.required' => '请填写联系电话',
            'content.required' => '请填写留言内容',
        ]);

        ContactMessage::create([
            'name' => $validated['name'] ?? '',
            'phone' => $validated['phone'],
            'car_brand' => $validated['car_brand'] ?? '',
            'content' => $validated['content'],
            'ip' => $request->ip(),
        ]);

        return back()->with('success', '留言提交成功！我们会尽快联系您。');
    }
}
