<?php

namespace Database\Seeders;

use App\Models\CarBrand;
use App\Models\CarModel;
use Illuminate\Database\Seeder;

class CarLibrarySeeder extends Seeder
{
    public function run(): void
    {
        $library = config('car_library', []);
        if (empty($library)) {
            $this->command->warn('config/car_library.php is empty, skipping.');
            return;
        }

        $regions = [
            'toyota' => '日系', 'lexus' => '日系', 'honda' => '日系', 'nissan' => '日系',
            'mazda' => '日系', 'subaru' => '日系', 'mitsubishi' => '日系',
            'bmw' => '德系', 'mercedes' => '德系', 'audi' => '德系', 'volkswagen' => '德系', 'porsche' => '德系',
            'buick' => '美系', 'chevrolet' => '美系', 'ford' => '美系', 'cadillac' => '美系',
            'jeep' => '美系', 'lincoln' => '美系', 'tesla' => '美系',
            'hyundai' => '韩系', 'kia' => '韩系',
            'byd' => '国产', 'geely' => '国产', 'lynkco' => '国产', 'zeekr' => '国产',
            'haval' => '国产', 'wey' => '国产', 'tank' => '国产', 'changan' => '国产',
            'gac' => '国产', 'aion' => '国产', 'nio' => '国产', 'xpeng' => '国产',
            'lixiang' => '国产', 'aito' => '国产', 'xiaomi' => '国产', 'chery' => '国产',
            'landrover' => '英系', 'mini' => '英系',
            'volvo' => '瑞典',
            'maserati' => '意大利',
        ];

        $sortOrder = 0;
        $brandCount = 0;
        $modelCount = 0;

        foreach ($library as $brandKey => $brandData) {
            $brand = CarBrand::updateOrCreate(
                ['key' => $brandKey],
                [
                    'name' => $brandData['label'],
                    'region' => $regions[$brandKey] ?? '其他',
                    'sort_order' => $sortOrder++,
                ]
            );
            $brandCount++;

            $modelSort = 0;
            foreach ($brandData['models'] as $modelKey => $modelName) {
                $imagePath = "car-library/{$brandKey}/{$modelKey}.jpg";
                CarModel::updateOrCreate(
                    ['car_brand_id' => $brand->id, 'key' => $modelKey],
                    [
                        'name' => $modelName,
                        'image' => $imagePath,
                        'sort_order' => $modelSort++,
                    ]
                );
                $modelCount++;
            }
        }

        $this->command->info("Imported {$brandCount} brands, {$modelCount} models.");
    }
}
