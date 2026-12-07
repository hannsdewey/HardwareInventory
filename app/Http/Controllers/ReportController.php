<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ReportController extends Controller
{
    public function lowStock()
    {
        $products = Product::with('category')
            ->whereColumn('stock', '<=', 'reorder_level')
            ->orderBy('stock', 'asc')
            ->paginate(20);

        return view('reports.index', compact('products'));
    }


     // Export low stock report to CSV //

    public function exportLowStockCsv(): StreamedResponse
    {
        $fileName = 'low-stock-reorder-' . now()->format('Y-m-d') . '.csv';

        $products = Product::with('category')
            ->whereColumn('stock', '<=', 'reorder_level')
            ->orderBy('stock', 'asc')
            ->get();

        $headers = [
            'Content-Type'        => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"{$fileName}\"",
        ];

        return response()->streamDownload(function () use ($products) {
            $handle = fopen('php://output', 'w');

            // UTF-8 BOM so Excel opens special characters and currency/symbols cleanly
            fwrite($handle, "\xEF\xBB\xBF");

            // Column headers row
            fputcsv($handle, [
                'SKU',
                'Product Name',
                'Category',
                'Current Stock',
                'Reorder Level',
                'Suggested Restock (2x Min)',
                'Unit Price',
                'Estimated Restock Cost',
            ]);

            foreach ($products as $item) {
                $suggested = max(0, ($item->reorder_level * 2) - $item->stock);
                $estimatedCost = $suggested * (float) $item->price;

                fputcsv($handle, [
                    $item->sku,
                    $item->name,
                    $item->category?->name ?? 'Uncategorized',
                    $item->stock,
                    $item->reorder_level,
                    $suggested,
                    number_format((float) $item->price, 2, '.', ''),
                    number_format($estimatedCost, 2, '.', ''),
                ]);
            }

            fclose($handle);
        }, $fileName, $headers);
    }
}