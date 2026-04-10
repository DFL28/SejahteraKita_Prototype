<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Submission;
use Illuminate\Support\Str;

class SubmissionController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'author_name' => 'required|string|max:255',
            'title' => 'required|string|max:255',
            'category' => 'required|string',
            'manuscript' => 'required|file|mimes:pdf,docx|max:10240', // 10MB
        ]);

        $trackingCode = 'SK-' . date('Y') . '-' . strtoupper(Str::random(6));

        $path = $request->file('manuscript')->store('manuscripts');

        $submission = Submission::create([
            'tracking_code' => $trackingCode,
            'author_name' => $request->author_name,
            'title' => $request->title,
            'category' => $request->category,
            'manuscript_path' => $path,
            'status' => 'pending',
        ]);

        return back()->with('success', 'Naskah berhasil dikirim! Kode Tracking Anda: ' . $trackingCode);
    }

    public function track($code)
    {
        $submission = Submission::where('tracking_code', $code)->first();
        
        if (!$submission) {
            return redirect('/#tracking')->with('error', 'Kode tracking tidak ditemukan. Silakan periksa kembali.');
        }

        return view('tracking.show', compact('submission'));
    }

    public function reviewPortal($code)
    {
        $submission = Submission::where('tracking_code', $code)->firstOrFail();
        if ($submission->status != 'design_approval') {
            return redirect('/track/' . $code)->with('error', 'Portal review belum tersedia.');
        }
        return view('portal.review', compact('submission'));
    }

    public function approveDesign($code)
    {
        $submission = Submission::where('tracking_code', $code)->firstOrFail();
        $submission->update(['status' => 'printing']);
        return redirect('/track/' . $code)->with('success', 'Desain disetujui! Buku Anda kini masuk ke antrean cetak.');
    }

    public function requestRevision(Request $request, $code)
    {
        $submission = Submission::where('tracking_code', $code)->firstOrFail();
        // Here you would normally save the revision notes
        // For simplicity, we just change status back to reviewing
        $submission->update(['status' => 'reviewing']);
        return redirect('/track/' . $code)->with('success', 'Permintaan revisi telah dikirim ke tim desainer.');
    }
}
