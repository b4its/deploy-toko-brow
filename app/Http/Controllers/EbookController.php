<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Ebook;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Storage;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class EbookController extends Controller
{
    public function index(Request $request)
    {
        $ebooks = Ebook::getActiveEbooksCached(
            perPage: 8,
            search: $request->input('search'),
            category: $request->input('category')
        );

        $categories = Category::has('ebooks')
            ->orderBy('name')
            ->get(['id', 'name', 'slug']);

        return view('e-book', compact('ebooks', 'categories'));
    }

    public function read(string $token, Request $request)
    {
        $ebook = Ebook::with('categoryRelation')->where('read_token', $token)->firstOrFail();

        abort_unless($ebook->is_active, 404);

        $watermark = [
            'ip'    => $request->ip(),
            'time'  => now()->format('d/m/Y H:i') . ' WIB',
            'title' => \Illuminate\Support\Str::limit($ebook->title, 30),
        ];

        return view('ebook.read', compact('ebook', 'watermark'));
    }

    public function downloadQr(Ebook $ebook): Response
    {
        if (empty($ebook->read_token)) {
            $ebook->update([
                'read_token' => Ebook::generateUniqueToken(),
            ]);
        }

        $png = QrCode::format('png')
            ->size(512)
            ->margin(2)
            ->errorCorrection('H')
            ->generate($ebook->read_url);

        $filename = 'qrcode-' . \Illuminate\Support\Str::slug($ebook->title) . '.png';

        return response($png, 200, [
            'Content-Type'        => 'image/png',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
            'Cache-Control'       => 'no-store',
        ]);
    }

    public function stream(string $token)
    {
        $ebook = Ebook::where('read_token', $token)->firstOrFail();

        abort_unless($ebook->is_active, 404);
        abort_unless(Storage::disk('private')->exists($ebook->file_path), 404);

        $content = Storage::disk('private')->get($ebook->file_path);

        return response($content, 200, [
            'Content-Type'           => 'application/pdf',
            'Content-Disposition'    => 'inline',
            'X-Content-Type-Options' => 'nosniff',
            'X-Frame-Options'        => 'SAMEORIGIN',
            'Cache-Control'          => 'no-store, no-cache, must-revalidate, private',
            'Pragma'                 => 'no-cache',
        ]);
    }
}
