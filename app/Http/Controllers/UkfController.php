<?php

namespace App\Http\Controllers;

use App\Models\Activity;
use App\Models\Achievement;
use App\Models\ContactMessage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use App\Mail\ContactMessageMail;

class UkfController extends Controller
{
    public function index()
    {
        $activities = Activity::limit(6)->get();
        $achievements = Achievement::limit(6)->get();
        return view('ukf.index', compact('activities', 'achievements'));
    }

    public function kegiatan()
    {
        $activities = Activity::all();
        return view('ukf.kegiatan', compact('activities'));
    }

    public function prestasi()
    {
        $achievements = Achievement::all();
        return view('ukf.prestasi', compact('achievements'));
    }

    public function about()
    {
        return view('ukf.about');
    }

    public function discord()
    {
        return view('ukf.discord');
    }

    public function contact()
    {
        return view('ukf.contact');
    }

    public function storeContact(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email',
            'phone' => 'nullable|string|max:20',
            'message' => 'required|string',
        ]);

        $contact = ContactMessage::create($validated);

        Mail::to('admin@ukmfotografi.com')->send(new ContactMessageMail($validated));

        return redirect()->back()->with('success', 'Pesan Anda telah terkirim!');
    }
}