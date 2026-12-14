<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\ProgramProfile;
use Illuminate\Support\Facades\Schema;

class MapController extends Controller
{
    public function index()
    {
        $programs = collect();

        try {
            if (Schema::hasTable('program_profiles')) {
                $desiredColumns = [
                    'id',
                    'program_name',
                    'issue_title',
                    'issue_image',
                    'main_photo',
                    'village',
                    'district',
                    'city_regency',
                    'province',
                    'address',
                    'coordinator_name',
                    'latitude',
                    'longitude',
                ];

                $existingColumns = Schema::getColumnListing('program_profiles');
                $selectColumns = array_values(array_intersect($desiredColumns, $existingColumns));

                if (in_array('latitude', $selectColumns, true) && in_array('longitude', $selectColumns, true)) {
                    $programs = ProgramProfile::query()
                        ->select($selectColumns)
                        ->whereNotNull('latitude')
                        ->whereNotNull('longitude')
                        ->get();
                }
            }
        } catch (\Throwable $e) {
            report($e);
        }

        return view('pages.public.map-index', compact('programs'));
    }

    /**
     * Menampilkan detail profil saat marker di peta diklik (Redirect).
     */
    public function show($id)
    {
        // Mencari data berdasarkan ID atau throw 404 jika tidak ditemukan
        $program = ProgramProfile::with('user')->findOrFail($id);

        // Mengembalikan tampilan detail (Tampilan Baru)
        return view('public.profiles.show', compact('program'));
    }
}
