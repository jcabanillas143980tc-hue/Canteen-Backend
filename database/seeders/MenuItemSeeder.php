<?php
namespace Database\Seeders;

use App\Models\MenuItem;
use App\Models\Category;
use Illuminate\Database\Seeder;

class MenuItemSeeder extends Seeder {
    public function run(): void {
        $items = [
            // Meals (cat 1)
            ['name'=>'Chicken Adobo Rice','description'=>'Classic Filipino chicken adobo served with steamed rice','price'=>75,'category'=>'Meals','stock'=>50],
            ['name'=>'Pork Sinigang','description'=>'Sour tamarind soup with pork and vegetables','price'=>85,'category'=>'Meals','stock'=>40],
            ['name'=>'Beef Mechado','description'=>'Braised beef in tomato sauce with potatoes','price'=>95,'category'=>'Meals','stock'=>35],
            ['name'=>'Pinakbet','description'=>'Mixed vegetables in shrimp paste','price'=>65,'category'=>'Meals','stock'=>45],
            ['name'=>'Fried Tilapia','description'=>'Crispy deep-fried tilapia with rice','price'=>80,'category'=>'Meals','stock'=>30],
            ['name'=>'Pork Lechon Kawali','description'=>'Crispy deep-fried pork belly','price'=>90,'category'=>'Meals','stock'=>25],
            ['name'=>'Chicken Inasal','description'=>'Grilled chicken marinated in calamansi and annatto','price'=>85,'category'=>'Meals','stock'=>40],
            ['name'=>'Bangus Daing','description'=>'Marinated milkfish fried to golden perfection','price'=>80,'category'=>'Meals','stock'=>30],

            // Snacks (cat 2)
            ['name'=>'Banana Cue','description'=>'Caramelized banana skewers','price'=>15,'category'=>'Snacks','stock'=>80],
            ['name'=>'Fishball','description'=>'Fried fishballs with sweet-spicy sauce','price'=>10,'category'=>'Snacks','stock'=>100],
            ['name'=>'Kikiam','description'=>'Fried kikiam with vinegar dip','price'=>10,'category'=>'Snacks','stock'=>100],
            ['name'=>'Turon','description'=>'Banana and jackfruit spring rolls','price'=>20,'category'=>'Snacks','stock'=>60],
            ['name'=>'Hotdog on Stick','description'=>'Skewered hotdog with ketchup','price'=>25,'category'=>'Snacks','stock'=>70],
            ['name'=>'Kwek Kwek','description'=>'Battered and deep-fried quail eggs','price'=>15,'category'=>'Snacks','stock'=>90],
            ['name'=>'Camote Cue','description'=>'Caramelized sweet potato skewers','price'=>15,'category'=>'Snacks','stock'=>75],

            // Beverages (cat 3)
            ['name'=>'Iced Coffee','description'=>'Cold brew coffee with milk and syrup','price'=>45,'category'=>'Beverages','stock'=>60],
            ['name'=>'Fresh Buko Juice','description'=>'Refreshing young coconut juice','price'=>35,'category'=>'Beverages','stock'=>40],
            ['name'=>'Mango Shake','description'=>'Blended fresh mango with milk','price'=>55,'category'=>'Beverages','stock'=>30],
            ['name'=>'Calamansi Juice','description'=>'Fresh squeezed calamansi juice','price'=>30,'category'=>'Beverages','stock'=>50],
            ['name'=>'Bottled Water','description'=>'500ml purified water','price'=>15,'category'=>'Beverages','stock'=>150],
            ['name'=>'Softdrink Can','description'=>'330ml can of your choice','price'=>35,'category'=>'Beverages','stock'=>100],
            ['name'=>'Chocolate Milk','description'=>'Cold chocolate milk drink','price'=>40,'category'=>'Beverages','stock'=>45],

            // Desserts (cat 4)
            ['name'=>'Halo Halo','description'=>'Classic Filipino shaved ice with mixed toppings','price'=>65,'category'=>'Desserts','stock'=>25],
            ['name'=>'Leche Flan','description'=>'Creamy caramel custard','price'=>45,'category'=>'Desserts','stock'=>30],
            ['name'=>'Biko','description'=>'Sticky rice cake with latik','price'=>35,'category'=>'Desserts','stock'=>40],
            ['name'=>'Maja Blanca','description'=>'Coconut milk pudding with corn','price'=>30,'category'=>'Desserts','stock'=>35],
            ['name'=>'Puto','description'=>'Steamed rice cake with cheese','price'=>15,'category'=>'Desserts','stock'=>60],
            ['name'=>'Sapin Sapin','description'=>'Layered sticky rice cake','price'=>25,'category'=>'Desserts','stock'=>40],

            // Combos (cat 5)
            ['name'=>'Adobo Meal Deal','description'=>'Chicken adobo rice + softdrink','price'=>100,'category'=>'Combos','stock'=>30],
            ['name'=>'Snack Pack A','description'=>'Fishball + Kikiam + Calamansi juice','price'=>40,'category'=>'Combos','stock'=>50],
            ['name'=>'Student Bundle','description'=>'Any meal + bottled water + dessert','price'=>110,'category'=>'Combos','stock'=>25],
            ['name'=>'Beverage Duo','description'=>'Iced coffee + mango shake','price'=>90,'category'=>'Combos','stock'=>20],
        ];

        foreach ($items as $item) {
            $cat = Category::where('name', $item['category'])->first();
            MenuItem::create([
                'category_id'   => $cat->id,
                'name'          => $item['name'],
                'description'   => $item['description'],
                'price'         => $item['price'],
                'stock_quantity'=> $item['stock'],
                'is_available'  => true,
            ]);
        }
    }
}