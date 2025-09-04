<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Message;
use Illuminate\Support\Facades\Validator;

class PortfolioController extends Controller
{
    public function home()
    {
        return view('portfolio.home', [
            'title' => 'Home - Rohid Arkan',
            'active' => 'home'
        ]);
    }

    public function about()
    {
        return view('portfolio.about', [
            'title' => 'About - Rohid Arkan',
            'active' => 'about'
        ]);
    }

    public function skills()
    {
        return view('portfolio.skills', [
            'title' => 'Skills - Rohid Arkan',
            'active' => 'skills'
        ]);
    }

    public function portfolio()
    {
        return view('portfolio.portfolio', [
            'title' => 'Portfolio - Rohid Arkan',
            'active' => 'portfolio'
        ]);
    }

    public function contact()
    {
        return view('portfolio.contact', [
            'title' => 'Contact - Rohid Arkan',
            'active' => 'contact'
        ]);
    }

    // Method untuk menyimpan pesan ke database
    public function storeMessage(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|max:255',
            'email' => 'required|email|max:255',
            'subject' => 'required|max:255',
            'message' => 'required'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            Message::create([
                'name' => $request->name,
                'email' => $request->email,
                'subject' => $request->subject,
                'message' => $request->message
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Message saved successfully!'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to save message: ' . $e->getMessage()
            ], 500);
        }
    }

    // Method untuk melihat semua pesan (admin)
    public function viewMessages()
    {
        $messages = Message::orderBy('created_at', 'desc')->get();
        
        return view('portfolio.messages', [
            'title' => 'Messages - Admin',
            'active' => 'messages',
            'messages' => $messages
        ]);
    }

    public function deleteMessage($id)
    {
    $message = Message::findOrFail($id);
    $message->delete();

    return redirect()->route('admin.messages')->with('success', 'Pesan berhasil dihapus!');

    }

}