<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;
use App\Models\Event;

class EventSeeder extends Seeder {
    /**
     * Run the database seeds.
     */
    public function run(): void {
        //
        $listData = [
            [
                "thumbnail" => "hero.jpg",
            ],
        ];

        $publicPath = public_path("asset-thrift/herosection/");
        $uploadPath = "uploads/thumbnails/";

        foreach ($listData as $data) {
            $sourcePath = $publicPath . $data["thumbnail"];
            $destinationPath = $uploadPath . $data["thumbnail"];

            if (Storage::disk('public')->put($destinationPath, file_get_contents($sourcePath))) {
                Event::create([
                    "judul" => "<#1C3879>Poly</#1C3879> <#5CA3E6>Thrift</#5CA3E6>",
                    "subjudul" => "Platform Thrift Online Terpercaya",
                    "foto" => $destinationPath,
                ]);
            }
        }
    }
}