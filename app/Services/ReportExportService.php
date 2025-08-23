<?php

namespace App\Services;

use App\Models\Product;
use App\Models\Sale;
use App\Models\Purchase;
use App\Models\SaleDetail;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Support\Collection;
use Carbon\Carbon;

class ReportExportService
{
    public function exportInventoryReport($filters = [])
    {
        $query = Product::query()
            ->where('cooperation_id', auth()->user()->cooperation_id)
            ->with('category');

        // Apply filters
        if (isset($filters['category_id']) && $filters['category_id']) {
            $query->where('product_category_id', $filters['category_id']);
        }

        if (isset($filters['stock_status'])) {
            switch ($filters['stock_status']) {
                case 'low':
                    $query->whereColumn('current_stock', '<=', 'min_stock')->where('current_stock', '>', 0);
                    break;
                case 'out':
                    $query->where('current_stock', '<=', 0);
                    break;
                case 'normal':
                    $query->whereColumn('current_stock', '>', 'min_stock');
                    break;
            }
        }

        $products = $query->get();

        $data = [
            ['Laporan Inventaris - ' . now()->format('d/m/Y H:i')],
            [''],
            ['Kode Produk', 'Nama Produk', 'Kategori', 'Satuan', 'Stok Tersedia', 'Stok Minimum', 'Harga Beli', 'Harga Jual', 'Nilai Stok', 'Status Stok']
        ];

        foreach ($products as $product) {
            $stockValue = $product->current_stock * $product->purchase_price;
            $stockStatus = $this->getStockStatus($product);

            $data[] = [
                $product->code,
                $product->name,
                $product->category?->name ?? '-',
                $product->unit,
                $product->current_stock,
                $product->min_stock,
                $product->purchase_price,
                $product->selling_price,
                $stockValue,
                $stockStatus
            ];
        }

        return $data;
    }

    public function exportSalesReport($filters = [])
    {
        $query = Sale::query()
            ->where('cooperation_id', auth()->user()->cooperation_id)
            ->with('details');

        // Apply date filters
        if (isset($filters['from']) && $filters['from']) {
            $query->whereDate('sale_date', '>=', $filters['from']);
        }
        if (isset($filters['until']) && $filters['until']) {
            $query->whereDate('sale_date', '<=', $filters['until']);
        }

        $sales = $query->orderBy('sale_date', 'desc')->get();

        $data = [
            ['Laporan Penjualan - ' . now()->format('d/m/Y H:i')],
            [''],
            ['No. Penjualan', 'Tanggal', 'Pelanggan', 'Jumlah Item', 'Subtotal', 'Diskon', 'Pajak', 'Total', 'Metode Pembayaran', 'Status']
        ];

        foreach ($sales as $sale) {
            $itemCount = $sale->details->sum('quantity');
            
            $data[] = [
                $sale->sale_number,
                $sale->sale_date->format('d/m/Y H:i'),
                $sale->customer_name ?? 'Umum',
                $itemCount,
                $sale->subtotal,
                $sale->discount_amount,
                $sale->tax_amount,
                $sale->total_amount,
                $sale->payment_method === 'cash' ? 'Tunai' : 'Kredit',
                $this->getSaleStatus($sale->status)
            ];
        }

        return $data;
    }

    public function exportPurchaseReport($filters = [])
    {
        $query = Purchase::query()
            ->where('cooperation_id', auth()->user()->cooperation_id)
            ->with(['details', 'supplier']);

        // Apply date filters
        if (isset($filters['from']) && $filters['from']) {
            $query->whereDate('purchase_date', '>=', $filters['from']);
        }
        if (isset($filters['until']) && $filters['until']) {
            $query->whereDate('purchase_date', '<=', $filters['until']);
        }

        $purchases = $query->orderBy('purchase_date', 'desc')->get();

        $data = [
            ['Laporan Pembelian - ' . now()->format('d/m/Y H:i')],
            [''],
            ['No. Pembelian', 'No. Invoice', 'Tanggal', 'Supplier', 'Jumlah Item', 'Subtotal', 'Pajak', 'Diskon', 'Total', 'Status']
        ];

        foreach ($purchases as $purchase) {
            $itemCount = $purchase->details->sum('quantity');
            
            $data[] = [
                $purchase->purchase_number,
                $purchase->invoice_number ?? '-',
                $purchase->purchase_date->format('d/m/Y'),
                $purchase->supplier?->name ?? '-',
                $itemCount,
                $purchase->total_amount,
                $purchase->tax_amount,
                $purchase->discount_amount,
                $purchase->grand_total,
                $this->getPurchaseStatus($purchase->status)
            ];
        }

        return $data;
    }

    public function exportProfitLossReport($filters = [])
    {
        $query = SaleDetail::query()
            ->join('sales', 'sale_details.sale_id', '=', 'sales.id')
            ->join('products', 'sale_details.product_id', '=', 'products.id')
            ->where('sales.cooperation_id', auth()->user()->cooperation_id)
            ->where('sales.status', 'completed')
            ->select([
                'sale_details.*',
                'sales.sale_number',
                'sales.sale_date',
                'sales.customer_name',
                'products.name as product_name',
                'products.purchase_price',
                'products.code as product_code'
            ]);

        // Apply date filters
        if (isset($filters['from']) && $filters['from']) {
            $query->whereDate('sales.sale_date', '>=', $filters['from']);
        }
        if (isset($filters['until']) && $filters['until']) {
            $query->whereDate('sales.sale_date', '<=', $filters['until']);
        }

        $saleDetails = $query->orderBy('sales.sale_date', 'desc')->get();

        $data = [
            ['Laporan Laba Rugi Penjualan - ' . now()->format('d/m/Y H:i')],
            [''],
            ['No. Penjualan', 'Tanggal', 'Kode Produk', 'Nama Produk', 'Pelanggan', 'Qty', 'HPP', 'Harga Jual', 'Total Penjualan', 'Total HPP', 'Laba Kotor', 'Margin (%)']
        ];

        foreach ($saleDetails as $detail) {
            $totalCost = $detail->purchase_price * $detail->quantity;
            $grossProfit = $detail->total_price - $totalCost;
            $marginPercent = $detail->total_price > 0 ? ($grossProfit / $detail->total_price) * 100 : 0;
            
            $data[] = [
                $detail->sale_number,
                Carbon::parse($detail->sale_date)->format('d/m/Y'),
                $detail->product_code,
                $detail->product_name,
                $detail->customer_name ?? 'Umum',
                $detail->quantity,
                $detail->purchase_price,
                $detail->unit_price,
                $detail->total_price,
                $totalCost,
                $grossProfit,
                number_format($marginPercent, 2) . '%'
            ];
        }

        return $data;
    }

    private function getStockStatus($product)
    {
        if ($product->current_stock <= 0) {
            return 'Habis';
        } elseif ($product->current_stock <= $product->min_stock) {
            return 'Rendah';
        } else {
            return 'Normal';
        }
    }

    private function getSaleStatus($status)
    {
        return match($status) {
            'pending' => 'Pending',
            'completed' => 'Selesai',
            'cancelled' => 'Dibatalkan',
            default => $status,
        };
    }

    private function getPurchaseStatus($status)
    {
        return match($status) {
            'pending' => 'Pending',
            'received' => 'Diterima',
            'cancelled' => 'Dibatalkan',
            default => $status,
        };
    }
}
