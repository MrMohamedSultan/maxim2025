<?php

namespace App\Imports;

use App\Models\Product;
use App\Models\ProductFirstInventory;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class ProductsImport implements ToModel ,WithHeadingRow
{
    /**
    * @param array $row
    *
    * @return \Illuminate\Database\Eloquent\Model|null
    */
    public function model(array $row)
    {
        $old_product = Product::where('code',$row['code'])->first();
        if ($old_product == '' && $row['title'] != '' && $row['code'] != '' && $row['category_id'] != '' && $row['supplier'] != '') {
            $product = Product::create([
                'title' => $row['title'],
                'code' => $row['code'],
                'WholeSale' => $row['wholesale'],
                'price' => $row['price'],
                'stock' => $row['stock'],
                'available' => $row['stock'],
                'category_id' => $row['category_id']
            ]);

            if ($product) {
                createProductCode($product->id,$row['branch_id']);
                increaseProductAmount($product->id,$row['branch_id'],$row['stock']);
                $first_inventory = ProductFirstInventory::create([
                    'product_id' => $product->id,
                    'year' => date('Y'),
                    'first_inventory' => $row['stock'],
                    'first_inventory_cost' => $product['wholesale'] != '' ? $product['wholesale']*$row['stock'] : 0
                ]);
            }
            $product_accountTree = $product != '' ? $product->inventoryAccount()->where('branch_id',$row['branch_id'])->first() : '';
            if ($product_accountTree != '') {
                $debitAccounts[] = $product_accountTree['id'];
                $debitAmounts[] = $row['wholesale'] * $row['stock'];
                $creditAccounts[] = preg_replace('/\s+/', '', $row['supplier']);
                $creditAmounts[] = $row['wholesale'];

                $date = date('Y-m-d');
                $comment = 'تسجيل المخزون الاولي من المنتج: '.$row['title'].' كود: '.$row['code'];
                $operationId = submitEntry($date, $comment,$product->id,'first_inventory', $debitAccounts, $debitAmounts, $creditAccounts, $creditAmounts,null,null,'0');
            }
            return $product;
        }
    }

    public function headingRow(): int
    {
        return 1;
    }
}
