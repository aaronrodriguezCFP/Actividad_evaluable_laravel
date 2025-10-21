<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ProductosARASeeder extends Seeder
{
    public function run(): void
    {
        DB::table('productos_ara')->insert([
            ['nombre'=>'Ratón','descripcion'=>'Ratón óptico','precio'=>12.90,'stock'=>30,'created_at'=>now(),'updated_at'=>now()],
            ['nombre'=>'Teclado','descripcion'=>'Mecánico','precio'=>39.99,'stock'=>15,'created_at'=>now(),'updated_at'=>now()],
            ['nombre'=>'Monitor','descripcion'=>'24 pulgadas','precio'=>129.00,'stock'=>8,'created_at'=>now(),'updated_at'=>now()],
        ]);
    }
}
