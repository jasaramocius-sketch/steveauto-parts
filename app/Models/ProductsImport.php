<?php

namespace App\Models;

use App\Models\Product;
use App\Models\ProductTranslation;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

// Bulk product import for the catalog schema (see public/download/product_bulk_template.csv).
// Rows are matched on brand_id + part_number (unique in products): an existing
// product gets the given fields updated, otherwise a new product is created.
// Every row is validated on its own; the admin gets a summary of what was
// created, updated and skipped (with row numbers and reasons).
class ProductsImport implements ToCollection, WithHeadingRow
{
    public $created = 0;
    public $updated = 0;
    public $skipped = [];

    public function collection(Collection $rows)
    {
        $brands = Brand::pluck('id')->flip();
        $categories = Category::pluck('id')->flip();
        $lang = env('DEFAULT_LANGUAGE', 'en');

        foreach ($rows as $index => $row) {
            $line = $index + 2; // row 1 is the heading row
            $part_number = trim((string) ($row['part_number'] ?? ''));
            $name = trim((string) ($row['name'] ?? ''));
            $brand_id = (int) ($row['brand_id'] ?? 0);
            $category_id = (int) ($row['category_id'] ?? 0);
            $price = $row['unit_price'] ?? null;

            if ($part_number === '' && $name === '' && !$brand_id) {
                continue; // blank line
            }

            $error = null;
            if ($part_number === '') {
                $error = 'part_number is empty';
            } elseif (!isset($brands[$brand_id])) {
                $error = 'brand_id ' . ($row['brand_id'] ?? '') . ' does not exist';
            } elseif (!is_numeric($price) || $price <= 0) {
                $error = 'unit_price must be a number above 0';
            }
            $existing = $error ? null : Product::withoutGlobalScopes()
                ->where('brand_id', $brand_id)->where('part_number', $part_number)->first();
            if (!$error && !$existing) {
                if ($name === '') {
                    $error = 'name is empty';
                } elseif (!isset($categories[$category_id])) {
                    $error = 'category_id ' . ($row['category_id'] ?? '') . ' does not exist';
                }
            }
            if (!$error && $existing && $category_id && !isset($categories[$category_id])) {
                $error = 'category_id ' . $category_id . ' does not exist';
            }
            if ($error) {
                $this->skipped[] = 'Row ' . $line . ': ' . $error;
                continue;
            }

            try {
                DB::transaction(function () use ($row, $existing, $part_number, $name, $brand_id, $category_id, $price, $lang) {
                    $data = ['unit_price' => $price];
                    if (isset($row['current_stock']) && $row['current_stock'] !== '') {
                        $data['vendor_stock'] = (int) $row['current_stock'];
                    }
                    if ($name !== '') {
                        $data['name'] = $name;
                    }
                    if ($category_id) {
                        $data['category_id'] = $category_id;
                    }
                    if (!empty($row['description'])) {
                        $data['description'] = $row['description'];
                    }
                    if (!empty($row['thumbnail_img'])) {
                        $data['main_image'] = $this->externalImage($row['thumbnail_img']);
                    }
                    if (!empty($row['photos'])) {
                        $ids = [];
                        foreach (explode(',', $row['photos']) as $url) {
                            if (trim($url) !== '') {
                                $ids[] = (string) $this->externalImage(trim($url));
                            }
                        }
                        $data['images_json'] = json_encode($ids);
                    }

                    if ($existing) {
                        $existing->update($data);
                        $product = $existing;
                        $this->updated++;
                    } else {
                        $data += [
                            'brand_id' => $brand_id,
                            'part_number' => $part_number,
                            'slug' => Str::slug($name) . '-' . Str::lower(Str::random(5)),
                            'status' => 1,
                        ];
                        $product = Product::create($data);
                        $this->created++;
                    }

                    $translation = ['name' => $product->name];
                    if (!empty($row['unit'])) {
                        $translation['unit'] = $row['unit'];
                    }
                    if (!empty($row['description'])) {
                        $translation['description'] = $row['description'];
                    }
                    ProductTranslation::updateOrCreate(['product_id' => $product->id, 'lang' => $lang], $translation);
                });
            } catch (\Throwable $e) {
                report($e);
                $this->skipped[] = 'Row ' . $line . ': could not be saved (' . Str::limit($e->getMessage(), 120) . ')';
            }
        }
    }

    // Image given as a URL: stored as an external-link upload, whose ID
    // product_asset() resolves (same as images picked in the admin form).
    protected function externalImage($url)
    {
        if (is_numeric($url)) {
            return (int) $url;
        }
        $upload = new Upload;
        $upload->external_link = $url;
        $upload->type = 'image';
        $upload->save();
        return $upload->id;
    }
}
