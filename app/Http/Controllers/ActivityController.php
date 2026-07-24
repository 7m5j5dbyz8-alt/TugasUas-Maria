<?php

namespace App\Http\Controllers;

use App\Models\Activity;
use App\Models\News;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class ActivityController extends Controller
{
    public function index(Request $request)
    {
        $category = $request->query('kategori', 'Semua');
        $categories = ['Semua', 'Seminar', 'Workshop', 'Lomba', 'Pelatihan'];

        $activities = Activity::query()
            ->when($category !== 'Semua', fn ($q) => $q->where('kategori', $category))
            ->orderByDesc('tanggal')
            ->get();

        $news = News::query()->orderByDesc('tanggal')->take(10)->get();

        return view('home', compact('activities', 'category', 'categories', 'news'));
    }

    public function dashboard()
    {
        $activities = Activity::latest('id')->get();
        $news = News::latest('id')->take(5)->get();

        $totalActivities = $activities->count();
        $totalNews = News::count();
        $upcomingActivities = Activity::whereDate('tanggal', '>=', now()->toDateString())->count();

        $categoryCounts = Activity::query()
            ->select('kategori', DB::raw('count(*) as total'))
            ->groupBy('kategori')
            ->pluck('total', 'kategori')
            ->toArray();

        $activeCategories = ['Seminar', 'Workshop', 'Lomba', 'Pelatihan'];
        $categoryChartData = array_map(fn ($category) => $categoryCounts[$category] ?? 0, $activeCategories);

        $dateExpression = DB::getDriverName() === 'sqlite'
            ? "strftime('%Y-%m', tanggal)"
            : "DATE_FORMAT(tanggal, '%Y-%m')";

        $monthlyData = Activity::query()
            ->selectRaw("{$dateExpression} as month")
            ->selectRaw('count(*) as total')
            ->groupBy('month')
            ->orderBy('month')
            ->get()
            ->pluck('total', 'month')
            ->toArray();

        $monthlyLabels = array_keys($monthlyData);
        $monthlyTotals = array_values($monthlyData);

        $userCount = User::count();
        $recentUsers = User::latest('id')->take(5)->get();

        return view('admin.dashboard', compact(
            'activities',
            'news',
            'totalActivities',
            'totalNews',
            'upcomingActivities',
            'activeCategories',
            'categoryChartData',
            'monthlyLabels',
            'monthlyTotals'
        ));
    }

    public function activities()
    {
        $activities = Activity::latest('id')->get();

        return view('admin.activities-index', compact('activities'));
    }

    public function users()
    {
        $userCount = User::count();
        $recentUsers = User::latest('id')->take(10)->get();

        return view('admin.users-index', compact('userCount', 'recentUsers'));
    }

    public function create()
    {
        return view('admin.activity-form', ['activity' => new Activity(), 'mode' => 'create']);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'judul' => ['required', 'string', 'max:255'],
            'kategori' => ['required', 'string'],
            'tanggal' => ['required', 'date'],
            'lokasi' => ['required', 'string', 'max:255'],
            'deskripsi' => ['required', 'string'],
            'gambar' => ['nullable', 'image', 'mimes:jpg,jpeg,png,gif,jfif', 'max:2048'],
        ]);

        if ($request->hasFile('gambar')) {
            $validated['gambar'] = $request->file('gambar')->store('activities', 'public');
        }

        Activity::create($validated);

        return redirect()->route('admin.dashboard')->with('success', 'Kegiatan berhasil ditambahkan.');
    }

    public function edit(Activity $activity)
    {
        return view('admin.activity-form', ['activity' => $activity, 'mode' => 'edit']);
    }

    public function update(Request $request, Activity $activity)
    {
        $validated = $request->validate([
            'judul' => ['required', 'string', 'max:255'],
            'kategori' => ['required', 'string'],
            'tanggal' => ['required', 'date'],
            'lokasi' => ['required', 'string', 'max:255'],
            'deskripsi' => ['required', 'string'],
            'gambar' => ['nullable', 'image', 'mimes:jpg,jpeg,png,gif,jfif', 'max:2048'],
        ]);

        if ($request->hasFile('gambar')) {
            if ($activity->gambar && Storage::disk('public')->exists($activity->gambar)) {
                Storage::disk('public')->delete($activity->gambar);
            }
            $validated['gambar'] = $request->file('gambar')->store('activities', 'public');
        }

        $activity->update($validated);

        return redirect()->route('admin.dashboard')->with('success', 'Kegiatan berhasil diperbarui.');
    }

    public function destroy(Activity $activity)
    {
        if ($activity->gambar && Storage::disk('public')->exists($activity->gambar)) {
            Storage::disk('public')->delete($activity->gambar);
        }

        $activity->delete();

        return redirect()->route('admin.dashboard')->with('success', 'Kegiatan berhasil dihapus.');
    }
}
